<?php
namespace App\Services\Strategies;

use App\Models\Bot;

class TradingService
{
    
    protected StrategyFactory $factory;

    public function __construct(StrategyFactory $factory)
    {
        $this->factory = $factory;
    }

    public function run(Bot $bot)
    {
        $strategy = $this->factory->make($bot);
        return $strategy->execute($bot);
    }
}
