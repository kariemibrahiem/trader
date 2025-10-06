<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Ratchet\Client\connect;
use React\EventLoop\Factory as LoopFactory;
use React\EventLoop\Factory;
use App\Models\Order;
use App\Models\Bot;
use App\Models\Position;
use App\Models\Trade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TradingEngineCommand extends Command
{
    protected $signature = 'trading:engine {symbols*}';
    protected $description = 'Start trading engine listening to Binance websockets for given symbols (e.g. BTCUSDT ETHUSDT)';

    public function handle()
    {
        $symbols = $this->argument('symbols'); // array of symbols like ["BTCUSDT","ETHUSDT"]
        $streams = array_map(fn($s) => strtolower($s).'@trade', $symbols);
        $streamPath = implode('/', $streams);

        $loop = Factory::create();
        $url = "wss://stream.binance.com:9443/stream?streams={$streamPath}";

        $this->info("Connecting to: {$url}");

        connect($url, [], [], $loop)->then(function($conn) use ($loop) {
            $conn->on('message', function($msg) use ($conn) {
                $data = json_decode($msg, true);
                if (!$data) return;

                // Binance combined stream: payload at ['data']
                $payload = isset($data['data']) ? $data['data'] : $data;
                if (!isset($payload['p']) || !isset($payload['s'])) return;

                $symbol = strtolower($payload['s']); // e.g. BTCUSDT
                $price = (float) $payload['p'];

                // call handler
                $this->processPriceTick($symbol, $price);
            });

            $conn->on('close', function($code = null, $reason = null) {
                Log::warning("WS closed: {$code} - {$reason}");
            });
        }, function ($e) {
            Log::error("Could not connect: {$e->getMessage()}");
        });

        $loop->run();
    }

    protected function processPriceTick(string $symbol, float $price)
    {
        // convert symbol to symbol_id (depends on your symbols table)
        $symbolRecord = \App\Models\Symbol::whereRaw('LOWER(code) = ?', [$symbol])->first();
        if (!$symbolRecord) return;

        $symbolId = $symbolRecord->id;

        // get candidate pending orders matching this price (index on symbol_id,status,price)
        // condition: buy -> price <= order.price  (marketPrice <= order_price)  => order.price >= marketPrice
        //            sell -> price >= order.price
        $orders = Order::where('symbol_id', $symbolId)
            ->where('status', 'pending')
            ->where(function($q) use ($price) {
                $q->where(function($q2) use ($price) {
                    $q2->where('type', 'buy')->where('price', '>=', $price);
                })->orWhere(function($q3) use ($price) {
                    $q3->where('type', 'sell')->where('price', '<=', $price);
                });
            })
            ->limit(200) // batch size, tune as needed
            ->get();

        foreach ($orders as $order) {
            $this->attemptFillOrder($order, $price);
        }
    }

    protected function attemptFillOrder(Order $order, float $fillPrice)
    {
        try {
            DB::transaction(function() use ($order, $fillPrice) {

                // re-lock the order row to avoid race conditions
                $dbOrder = Order::lockForUpdate()->find($order->id);
                if (!$dbOrder || $dbOrder->status !== 'pending') {
                    return;
                }

                // double-check the price condition (safety)
                if ($dbOrder->type === 'buy' && !($fillPrice <= (float)$dbOrder->price)) return;
                if ($dbOrder->type === 'sell' && !($fillPrice >= (float)$dbOrder->price)) return;

                // mark filled
                $dbOrder->update([
                    'status' => 'filled',
                    'filled_price' => $fillPrice,
                    'filled_quantity' => $dbOrder->quantity ?? $dbOrder->order_size,
                    'filled_at' => now(),
                ]);

                // create trade record (optional but useful)
                \App\Models\Trade::create([
                    'order_id' => $dbOrder->id,
                    'bot_id' => $dbOrder->bot_id,
                    'symbol_id' => $dbOrder->symbol_id,
                    'type' => $dbOrder->type,
                    'price' => $fillPrice,
                    'quantity' => $dbOrder->filled_quantity,
                ]);

                // update positions & profit
                $this->matchAndCalcProfit($dbOrder, $fillPrice, $dbOrder->filled_quantity);

                // give strategy a hook to react (create/cancel new orders)
                $this->strategyHookAfterFill($dbOrder, $fillPrice, $dbOrder->filled_quantity);
            });
        } catch (\Throwable $e) {
            Log::error("Failed to fill order {$order->id}: ".$e->getMessage());
        }
    }

    protected function matchAndCalcProfit($order, float $price, float $qty)
    {
        $bot = Bot::find($order->bot_id);
        if (!$bot) return;

        // If order is BUY -> create a BUY position (open long)
        if ($order->type === 'buy') {
            \App\Models\Position::create([
                'bot_id' => $bot->id,
                'symbol_id' => $order->symbol_id,
                'side' => 'buy',
                'price' => $price,
                'quantity' => $qty,
                'remaining' => $qty,
            ]);
            return;
        }

        // If order is SELL -> match against BUY positions FIFO (you can change to LIFO)
        if ($order->type === 'sell') {
            $remainingSell = $qty;
            $profit = 0.0;

            $buyPositions = Position::where('bot_id', $bot->id)
                ->where('symbol_id', $order->symbol_id)
                ->where('side', 'buy')
                ->where('remaining', '>', 0)
                ->orderBy('created_at') // FIFO
                ->lockForUpdate()
                ->get();

            foreach ($buyPositions as $pos) {
                if ($remainingSell <= 0) break;

                $match = min($pos->remaining, $remainingSell);
                $profit += ($price - $pos->price) * $match;

                // reduce remaining on position
                $pos->remaining -= $match;
                $pos->save();

                $remainingSell -= $match;
            }

            // if remainingSell > 0 => sold more than available buys: either short or ignore.
            // We'll allow negative position:
            if ($remainingSell > 0) {
                // create a short position with negative remaining (optional)
                Position::create([
                    'bot_id' => $bot->id,
                    'symbol_id' => $order->symbol_id,
                    'side' => 'sell',
                    'price' => $price,
                    'quantity' => $remainingSell,
                    'remaining' => 0,
                ]);
                // For profit calc, if you want to account for shorting, you must handle differently.
            }

            // increment bot profit (realized)
            if ($profit != 0) {
                $bot->increment('profit', $profit);
            }
        }
    }

    protected function strategyHookAfterFill($order, float $fillPrice, float $fillQty)
    {
        // find the bot and its strategy
        $bot = Bot::find($order->bot_id);
        if (!$bot) return;

        // instantiate strategy class (reuse your factory or match)
        $strategyClass = $bot->strategy === 'grid' ? \App\Services\Strategies\GridStrategy::class : \App\Services\Strategies\DCAStrategy::class;
        $strategy = app($strategyClass);

        // call hook if exists
        if (method_exists($strategy, 'onOrderFilled')) {
            try {
                $strategy->onOrderFilled($order, $fillPrice, $fillQty);
            } catch (\Throwable $e) {
                Log::error("strategy hook error: ".$e->getMessage());
            }
        }
    }
}
