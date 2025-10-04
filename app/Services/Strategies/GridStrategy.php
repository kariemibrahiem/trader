<?php

namespace App\Services\Strategies;

use App\Models\Bot;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;

class GridStrategy implements \App\StrategyInterface
{
    public function execute(Bot $bot)
    {
        try{

            $step = $bot->spread;
            $levels = $bot->grid_levels;
            $startPrice = $bot->start_price;

            for ($i = 1; $i <= $levels; $i++) {
                $buyPrice = $startPrice - ($i * $step);
                $sellPrice = $startPrice + ($i * $step);

                Order::create([
                    'user_id' => $bot->user_id,
                    'bot_id' => $bot->id,
                    'trading_account_id' => $bot->trading_account_id,
                    'symbol_id' => $bot->symbol_id,
                    'type' => 'buy',
                    'price' => $buyPrice,
                    'quantity' => $bot->order_size,
                    'status' => 'pending',
                ]);

                Order::create([
                    'user_id' => $bot->user_id,
                    'bot_id' => $bot->id,
                    'trading_account_id' => $bot->trading_account_id,
                    'symbol_id' => $bot->symbol_id,
                    'type' => 'sell',
                    'price' => $sellPrice,
                    'quantity' => $bot->order_size,
                    'status' => 'pending',
                ]);
            }
           return true;
        }catch(Exception $e){
            logger($e->getMessage());
            Log::error("error order createing " . $e->getMessage());
            return false;
        }
    }
}
