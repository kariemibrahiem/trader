<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use App\Models\TradingAccount;
use App\Services\Strategies\BinanceConnectionService;
use Illuminate\Http\Request;

class TradingAccountTransactionController extends Controller
{
    public function __construct(protected TradingAccount $tradingAccount , protected BinanceConnectionService $binanceConnectionService)
    {
        $this->middleware('auth:sanctum');
    }
   
}
