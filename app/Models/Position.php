<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    
    protected $table = 'positions';

    protected $fillable = [
        'bot_id',
        'symbol_id',
        'side',
        'price',
        'quantity',
        'remaining',
    ];

    public $timestamps = true;

    /**
     * علاقة البوزيشن مع البوت
     */
    public function bot()
    {
        return $this->belongsTo(Bot::class);
    }

    /**
     * علاقة البوزيشن مع السيمبل
     */
    public function symbol()
    {
        return $this->belongsTo(Symbol::class);
    }
}
