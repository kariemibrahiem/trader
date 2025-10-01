<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bot extends Model
{
    use HasFactory;

    protected $table = 'bots';

    protected $fillable = [
        'user_id',
        'status',
        'capital',
        'strategy',
        'trading_account_id',
        'symbol_id',
        'start_price',
        'grid_levels',
        'spread',
        "profit"
    ];

    /**
     * علاقة البوت مع المستخدم
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة البوت مع حساب التداول
     */
    public function tradingAccount()
    {
        return $this->belongsTo(TradingAccount::class);
    }

    /**
     * علاقة البوت مع العملة/الأداة
     */
    public function symbol()
    {
        return $this->belongsTo(Symbol::class);
    }

    /**
     * علاقة البوت مع الأوردرات اللي بينفذها
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
