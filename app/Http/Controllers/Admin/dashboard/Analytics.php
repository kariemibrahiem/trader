<?php

namespace App\Http\Controllers\Admin\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Family;
use App\Models\Order;
use App\Models\Teacher;
use App\Models\Transaction;
use App\Models\User;
use App\Traits\WeatherTrait;

class Analytics extends Controller
{
        use WeatherTrait;

    protected User $user;
    protected Admin $admin;

    public function __construct(User $user, Admin $admin , protected Teacher $teacher , protected Family $family , protected Order $order , protected Transaction $transaction)
    {
        $this->user = $user;
        $this->admin = $admin;
        $this->teacher = $teacher;
        $this->family = $family;
    }

    public function index()
    {

        // charts
        // cahrts 
        $orders5 = $this->order->with("student")
                    ->limit(5)
                     ->get();

        $data = $this->GetWeather(30.5503, 31.0106);

    // end charts
        $usersCount = $this->user->count();
        $adminsCount = $this->admin->count();
        $teachersCount = $this->teacher->count();
        $familiesCount = $this->family->count();
        $paymentsCount = $this->order->where("status", "success")->sum("amount");
        $ordersCount = $this->order->count();
        $ordersCompletedCount = $this->order->where("status", "success")->count();
        $ordersPendingCount = $this->order->where("status", "pending")->count();
        $ordersRefundedCount = $this->order->where("status", "refunded")->count();
        $ordersCancelledCount = $this->order->where("status", "cancelled")->count();
        $transactionsCount = $this->transaction->sum("total");

        $transaction = $this->transaction->limit(5)->get();


        return view('content.dashboard.dashboards-analytics', compact('usersCount' , "data" , "transaction", 'orders5', 'adminsCount', 'teachersCount' , "ordersCompletedCount" ,'familiesCount', 'paymentsCount', 'transactionsCount', 'ordersCount',  'ordersPendingCount', 'ordersRefundedCount', 'ordersCancelledCount'));
    }
}
