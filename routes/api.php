<?php

use App\Http\Controllers\v1\AdminController;
use App\Http\Controllers\v1\AuthController;
use App\Http\Controllers\v1\AuthUserController;
use App\Http\Controllers\v1\SymbolController;
use App\Http\Controllers\v1\TradingAccountController;
use App\Http\Controllers\v1\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post("user-login" , [AuthUserController::class, "login"]);
Route::post("user-regist" , [AuthUserController::class, "regist"]);
Route::post("user-checkOtp" , [AuthUserController::class, "checkOtp"]);
// Route::post("login" , [AuthController::class, "login"]);
// Route::post("user-regist" , [AuthController::class, "regist"]);
// Route::post("user-otp" , [AuthController::class, "otpCheck"]);

Route::group(["middleware" => "auth:sanctum"] , function(){
    Route::get("user-show" , [UserController::class, "show"]);
    Route::put("user-update" , [UserController::class, "update"]);
    Route::delete("user-destroy" , [UserController::class, "destroyUser"]);
    Route::post("user-logout" , [AuthController::class, "logout"]);


    // symbol routes
    Route::get("symbols" , [SymbolController::class, "symbols"]);
    

    // trading accounts routes 
    Route::get("trading-accounts-getData" , [TradingAccountController::class , "getData"]);
    Route::post("trading-accounts-store" , [TradingAccountController::class , "store"]);
    Route::put("trading-accounts-update" , [TradingAccountController::class , "update"]);
    Route::delete("trading-accounts-delete/{id}" , [TradingAccountController::class , "destroy"]);


    // trading account login...
    Route::post("trading-accounts-login" , [TradingAccountTransactionController::class , "login"]);

    // bots routes 
    Route::get("bots" , [\App\Http\Controllers\v1\BotController::class , "bots"]);
    Route::post("bots-store" , [\App\Http\Controllers\v1\BotController::class , "store"]);
    Route::put("bots-update" , [\App\Http\Controllers\v1\BotController::class , "update"]);
    Route::delete("bots-delete/{id}" , [\App\Http\Controllers\v1\BotController::class , "destroy"]);
    

});