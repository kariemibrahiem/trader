<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wallet extends Model
{
    use HasFactory;

    // الجدول المرتبط بالـ Model
    protected $table = 'wallets';

    // الحقول اللي ممكن تتعبأ مباشرة (Mass Assignment)
    protected $fillable = [
        'user_id',
        'currency',
        'balance',
        'status',
    ];

    /**
     * علاقة الـ Wallet بالـ User
     * كل محفظة تابع لمستخدم واحد
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
