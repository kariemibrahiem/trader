<?php

namespace App;

use App\Models\Bot;

interface StrategyInterface
{
    public function execute(Bot $bot);
}
