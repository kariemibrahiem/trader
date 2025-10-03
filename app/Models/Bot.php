<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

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
        'order_size',
        'profit',
    ];

    /**
     * تحويل الحقول لتكون Carbon أو النوع المناسب
     */
    protected $casts = [
        'status' => 'boolean',
        'capital' => 'decimal:8',
        'start_price' => 'decimal:8',
        'spread' => 'decimal:8',
        'order_size' => 'decimal:8',
        'profit' => 'decimal:8',
        'grid_levels' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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

    /**
     * Accessor لحساب حالة البوت كنص
     */
    protected function statusText(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status ? 'Active' : 'Inactive'
        );
    }
}
