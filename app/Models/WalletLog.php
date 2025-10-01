<?php

namespace App\Models;

use App\Enums\WalletTransactionEnums;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WalletLog extends Model
{
    use HasFactory;

    // الجدول المرتبط بالـ Model
    protected $table = 'wallet_logs';

    // الحقول اللي ممكن تتعبأ مباشرة (Mass Assignment)
    protected $fillable = [
        'wallet_id',
        'user_id',
        'amount',
        'type',
        "currency"
    ];

    // علاقة الـ WalletLog بالمحفظة
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    // علاقة الـ WalletLog بالمستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor / Mutator لاستخدام Enum بدل string في الـ type
    public function getTypeAttribute($value): WalletTransactionEnums
    {
        return WalletTransactionEnums::from($value);
    }

    public function setTypeAttribute(WalletTransactionEnums|string $value)
    {
        $this->attributes['type'] = $value instanceof WalletTransactionEnums ? $value->value : $value;
    }
}
