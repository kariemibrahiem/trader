<?php

namespace App\Services\Strategies;

use App\Models\Bot;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;

class DCAStrategy implements \App\StrategyInterface
{
    public function execute(Bot $bot)
    {
        try {
            $levels = $bot->buy_grid_levels; 
            $step = $bot->spread;
            $startPrice = $bot->start_price;
            $totalCost = 0;
            $totalQuantity = 0;

            for ($i = 1; $i <= $levels; $i++) {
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

                $totalCost += $buyPrice * $bot->order_size;
                $totalQuantity += $bot->order_size;
            }

            $avgBuyPrice = $totalQuantity > 0 ? $totalCost / $totalQuantity : 0;

            // سعر السوق الحالي (لو عندك API تقدر تجيب منه)
            $currentPrice = $bot->current_price ?? $bot->start_price;

            $profit = ($currentPrice - $avgBuyPrice) * $totalQuantity;

            $bot->update(['profit' => $profit]);

            return true;
        } catch (Exception $e) {
            logger($e->getMessage());
            Log::error("error order creating " . $e->getMessage());
            return false;
        }
    }
}



























// class DCAStrategy implements \App\StrategyInterface
// {
//     public function execute(Bot $bot)
//     {
//         try{
//             $levels = $bot->grid_levels;
//             $step = $bot->spread;
//             $startPrice = $bot->start_price;

//             for ($i = 1; $i <= $levels; $i++) {
//                 $buyPrice = $startPrice - ($i * $step);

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
//             }
//             return true;
//         }catch(Exception $e){
//             logger($e->getMessage());
//             Log::error("error order createing " . $e->getMessage());
//             return false;
//         }
//     }
// }
