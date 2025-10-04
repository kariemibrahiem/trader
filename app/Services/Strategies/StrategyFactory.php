<?php

// App\Services\Strategies\StrategyFactory.php
namespace App\Services\Strategies;

use App\StrategyInterface;
use App\Models\Bot;

class StrategyFactory
{
    public function make(Bot $bot): StrategyInterface
    {
        return match($bot->strategy) {
            'grid' => new GridStrategy(),
            'dca'  => new DcaStrategy(),
            default => throw new \Exception("Unknown strategy"),
        };
    }
}
