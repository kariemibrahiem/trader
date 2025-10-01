<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TelegramAccount extends Model
{
    use HasFactory;

    // الجدول المرتبط بالـ Model
    protected $table = 'telegram_accounts';

    // الحقول اللي ممكن تتعبأ مباشرة (Mass Assignment)
    protected $fillable = [
        'user_id',
        'chat_id',
        'username',
        'status',
    ];

    /**
     * علاقة الـ TelegramAccount بالـ User
     * كل حساب تلجرام تابع لمستخدم واحد
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
