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
        try {
            $step = $bot->spread;
            $startPrice = $bot->start_price;

            $buyCost = 0;
            $buyQty = 0;
            $sellRevenue = 0;

            // أوامر الشراء
            for ($i = 1; $i <= $bot->buy_grid_levels; $i++) {
                $buyPrice = $startPrice - ($i * $step);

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

                $buyCost += $buyPrice * $bot->order_size;
                $buyQty += $bot->order_size;
            }

            // أوامر البيع
            for ($i = 1; $i <= $bot->sell_grid_levels; $i++) {
                $sellPrice = $startPrice + ($i * $step);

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

                $sellRevenue += $sellPrice * $bot->order_size;
            }

            // نحسب الربح
            $profit = $sellRevenue - $buyCost;

            $bot->update(['profit' => $profit]);

            return true;
        } catch (Exception $e) {
            logger($e->getMessage());
            Log::error("error order creating " . $e->getMessage());
            return false;
        }
    }


    public function onOrderFilled($order, $fillPrice, $fillQty)
    {
        $bot = $order->bot;

        if ($order->type === 'sell') {
            $newBuyPrice = $fillPrice - $bot->spread;

            Order::create([
                'user_id' => $bot->user_id,
                'bot_id' => $bot->id,
                'trading_account_id' => $bot->trading_account_id,
                'symbol_id' => $bot->symbol_id,
                'type' => 'buy',
                'price' => $newBuyPrice,
                'quantity' => $bot->order_size,
                'status' => 'pending',
            ]);
        }

        if ($order->type === 'buy') {
            $newSellPrice = $fillPrice + $bot->spread;

            Order::create([
                'user_id' => $bot->user_id,
                'bot_id' => $bot->id,
                'trading_account_id' => $bot->trading_account_id,
                'symbol_id' => $bot->symbol_id,
                'type' => 'sell',
                'price' => $newSellPrice,
                'quantity' => $bot->order_size,
                'status' => 'pending',
            ]);
        }
    }


}



























// class GridStrategy implements \App\StrategyInterface
// {
//     public function execute(Bot $bot)
//     {
//         try{

//             $step = $bot->spread;
//             $levels = $bot->grid_levels;
//             $startPrice = $bot->start_price;

//             for ($i = 1; $i <= $levels; $i++) {
//                 $buyPrice = $startPrice - ($i * $step);
//                 $sellPrice = $startPrice + ($i * $step);

//                 Order::create([
//                     'user_id' => $bot->user_id,
//                     'bot_id' => $bot->id,
//                     'trading_account_id' => $bot->trading_account_id,
//                     'symbol_id' => $bot->symbol_id,
//                     'type' => 'buy',
//                     'price' => $buyPrice,
//                     'quantity' => $bot->order_size,
//                     'status' => 'pending',
//                 ]);

//                 Order::create([
//                     'user_id' => $bot->user_id,
//                     'bot_id' => $bot->id,
//                     'trading_account_id' => $bot->trading_account_id,
//                     'symbol_id' => $bot->symbol_id,
//                     'type' => 'sell',
//                     'price' => $sellPrice,
//                     'quantity' => $bot->order_size,
//                     'status' => 'pending',
//                 ]);
//             }
//            return true;
//         }catch(Exception $e){
//             logger($e->getMessage());
//             Log::error("error order createing " . $e->getMessage());
//             return false;
//         }
//     }
// }
