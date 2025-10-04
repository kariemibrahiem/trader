<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Bot;
use App\Models\Order;
use App\Models\Symbol;
use App\Models\TradingAccount;
use App\Models\User;
use App\Models\UserMail;
use App\Models\UserTransaction;
use App\Models\Wallet;
use App\Models\WalletLog;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
             

        ]);
     
        Admin::create([
            "user_name" => "admin",
            "email" => "admin@admin.com",
            "password" => "admin",
            "code" => "admin",
            "phone" => "01000000000",
            "image" => "testImage"
        ]);

        $mail = UserMail::create([
            "email" => "user@email.com",
            "otp" => 1,
            "verified_at" => now(),
            "exp_date" => now()->addMinutes(10)
        ]);


        $user = User::create([
            "name" => "user",
            "email" => "user@email.com",
            "password" => "user",
            "code" => "user",
            "phone" => "01111111111",   
            "image" => "testImage",
            "status" => 1,
            "email_id" => $mail->id
        ]);

        $wallet = Wallet::create([
            "user_id" => $user->id,
            "balance" => 1000,
            "currency" => "EGP",
            "status" => 1
        ]);

        WalletLog::create([
            "wallet_id" => $wallet->id,
            "user_id" => $user->id,
            "amount" => 1000,
            "type" => "deposit",
            "currency" => "EGP"
        ]);

        $tradingAccount = TradingAccount::create([
            "user_id" => $user->id,
            "account_name" => "123456789",
            "account_type" => "demo",
            "balance" => 5000,
            "status" => 1,
            "last_sync" => now(),
            "api_key" => "sample_api_key",
            "api_secret" => "sample_api_secret",
        ]);

        UserTransaction::create([
            "user_id" => $user->id,
            "transaction" => "Sample transaction",
            "routeApi" => "/api/sample-route",
            "transaction_date" => now()
        ]);

        // $symbol = Symbol::create([
        //     "name" => "EUR/USD",
        //     "status" => 1,
        //     "code" => "EURUSD",
        //     "type" => "forex",
        // ]);

        // $bot = Bot::create([
        //     'user_id' => $user->id,
        //     'status' => 1,
        //     'capital' => 1000,
        //     'strategy' => 'grid',
        //     'trading_account_id' => $tradingAccount->id,
        //     'symbol_id' => $symbol->id,
        //     'start_price' => 1.2345,
        //     'grid_levels' => 5,
        //     'spread' => 0.5,
        //     "profit" => 0,
        //     "order_size" => 100
        // ]);

        // Order::create([
        //     'user_id' => $user->id,
        //     'bot_id' => $bot->id,
        //     'trading_account_id' => $tradingAccount->id,
        //     'symbol_id' => $symbol->id,
        //     'type' => 'buy',
        //     'price' => 1.2350,
        //     'quantity' => 100,
        //     'status' => 'pending',
        //     'executed_at' => now(),
        //     "profit" => 10,

        // ]);

        Admin::latest()->first()->assignRole("super_admin");
    }
}
