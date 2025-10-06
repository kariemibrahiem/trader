<?php

namespace App;

use App\Models\Bot;
use App\Models\Order;

interface StrategyInterface
{
    public function execute(Bot $bot);

    public function onOrderFilled(Order $order, float $fillPrice, float $fillQuantity);

}
