<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'bot_id',
        'trading_account_id',
        'symbol_id',
        'type',
        'price',
        'quantity',
        'profit',
        'status',
        'filled_price',
        'filled_quantity',
        'filled_at',
        'executed_at',
    ];

    protected $casts = [
        'price' => 'decimal:8',
        'quantity' => 'decimal:8',
        'profit' => 'decimal:8',
        'filled_price' => 'decimal:8',
        'filled_quantity' => 'decimal:8',
        'filled_at' => 'datetime',
        'executed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * علاقة الأوردر بالمستخدم
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة الأوردر بالبوت (لو موجود)
     */
    public function bot()
    {
        return $this->belongsTo(Bot::class);
    }

    /**
     * علاقة الأوردر بحساب التداول
     */
    public function tradingAccount()
    {
        return $this->belongsTo(TradingAccount::class);
    }

    /**
     * علاقة الأوردر بالعملة/الأداة
     */
    public function symbol()
    {
        return $this->belongsTo(Symbol::class);
    }

    /**
     * هل الأوردر مُنفّذ؟
     */
    public function isFilled(): bool
    {
        return $this->status === 'filled' || ! is_null($this->filled_at);
    }

    /**
     * وسيلة مساعدة لتحويل النوع (buy/sell)
     */
    public function isBuy(): bool
    {
        return $this->type === 'buy';
    }

    public function isSell(): bool
    {
        return $this->type === 'sell';
    }
}
