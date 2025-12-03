<?php

namespace App\Services\Strategies;

use App\Models\Bot;
use App\Models\Order;
use App\Models\TradingAccount;
use App\Services\BaseService;
use Exception;
use Illuminate\Support\Facades\Log;

class BinanceConnectionService extends BaseService
{
    use \App\Traits\api\BinanceConnectionTrait;
    public function __construct(protected TradingAccount $tradingAccount)
    {
        // protected $apiKey = 
    }


}



