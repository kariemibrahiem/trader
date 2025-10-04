<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiTrait;
use App\Models\TradingAccount;
use Exception;
use Illuminate\Http\Request;

class TradingAccountController extends Controller
{
    use ApiTrait;
    public function __construct(protected TradingAccount $tradingAccountModel)
    {
        
    }

    public function getData(){
        try{
            $user_id = auth("user-api")->id();

            $accounts = $this->tradingAccountModel->where("user_id" , $user_id)->get();

            return $this->successResponse($accounts , "trading accounts getted successfully" );
        }catch(Exception $e){
            \Log::error("trading account get error " . $e->getMessage());
            return $this->errorResponse([]);
        }
    }

    public function store(Request $request){
        
    }
}
