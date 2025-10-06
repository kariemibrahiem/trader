<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trade extends Model
{
    
    protected $table = 'trades';

    protected $fillable = [
        'order_id',
        'bot_id',
        'symbol_id',
        'type',
        'price',
        'quantity',
        'created_at',
    ];

    public $timestamps = false; // since we only have created_at

    /**
     * علاقة التداول مع الأوردر
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * علاقة التداول مع البوت
     */
    public function bot()
    {
        return $this->belongsTo(Bot::class);
    }

    /**
     * علاقة التداول مع السيمبل
     */
    public function symbol()
    {
        return $this->belongsTo(Symbol::class);
    }
}
