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
        $data = $request->validate([
            'api_key' => 'required|string',
            'api_secret' => 'required|string',
            'account_name' => 'required|string',
            'account_type' => 'required|string',
            'balance' => 'nullable|numeric',
            'status' => 'nullable|boolean',
            'last_sync' => 'nullable|date',
        ]);

        try{
            $data['user_id'] = auth("user-api")->id();
            $account = $this->tradingAccountModel->create($data);

            return $this->successResponse($account , "trading account created successfully" , 201);
        }catch(Exception $e){
            \Log::error("trading account create error " . $e->getMessage());
            return $this->errorResponse([], "trading account create error" . $e->getMessage());
        }
    }


    public function update(Request $request){
        $data = $request->validate([
            'id' => 'required|integer|exists:trading_accounts,id',
            'api_key' => 'nullable|string',
            'api_secret' => 'nullable|string',
            'account_name' => 'nullable|string',
            'account_type' => 'nullable|string',
            'balance' => 'nullable|numeric',
            'status' => 'nullable|boolean',
            'last_sync' => 'nullable|date',
        ]);
        try{
            $account = $this->tradingAccountModel->where("id" , $data['id'])->where("user_id" , auth("user-api")->id())->first();

            if(!$account){
                return $this->errorResponse([], "trading account not found" , 404);
            }

            $account->update($data);

            return $this->successResponse($account , "trading account updated successfully" );
        }catch(Exception $e){
            \Log::error("trading account update error " . $e->getMessage());
            return $this->errorResponse([], "trading account update error");
        }
    }

    public function destroy($id){
        try{
            $account = $this->tradingAccountModel->where("id" , $id)->where("user_id" , auth("user-api")->id())->first();

            if(!$account){
                return $this->errorResponse([], "trading account not found" , 404);
            }

            if($account->bots()->count() > 0){
                return $this->errorResponse([], "Cannot delete trading account with associated bots please delete bots first" , 400);
            }

            $account->delete();

            return $this->successResponse([], "trading account deleted successfully" );
        }catch(Exception $e){
            \Log::error("trading account delete error " . $e->getMessage());
            return $this->errorResponse([], "trading account delete error" . $e->getMessage());
        }
    }
}
