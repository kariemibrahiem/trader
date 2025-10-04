<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TradingAccount extends Model
{
    use HasFactory;

    // الجدول المرتبط بالـ Model
    protected $table = 'trading_accounts';

    // الحقول اللي ممكن تتعبأ مباشرة (Mass Assignment)
    protected $fillable = [
        'user_id',
        'api_key',
        'api_secret',
        "account_name",
        'account_type',
        'balance',
        'status',
        'last_sync',
    ];

    // علاقات الـ Model

    /**
     * علاقة الـ TradingAccount بالـ User
     * كل حساب تداول تابع لمستخدم واحد
     */
    public function user()
    {
        return $this->belongsTo(User::class , 'user_id' , 'id');
    }

    public function bots()
    {
        return $this->hasMany(Bot::class , 'trading_account_id' , 'id');
    }

    // لو حبيت، ممكن تضيف Accessor لتشفير أو فك تشفير الـ api_secret
    /*
    public function getApiSecretAttribute($value)
    {
        return decrypt($value);
    }

    public function setApiSecretAttribute($value)
    {
        $this->attributes['api_secret'] = encrypt($value);
    }
    */
}
