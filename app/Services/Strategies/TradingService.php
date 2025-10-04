<?php
namespace App\Services\Strategies;

use App\StrategyInterface;
use App\Models\Bot;

class TradingService
{
    

    public function __construct(protected StrategyInterface $strategy)
    {
    }

    public function run(Bot $bot)
    {
        return $this->strategy->execute($bot );
    }
}
