<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Symbol extends Model
{
    use HasFactory;

    // الجدول المرتبط بالـ Model
    protected $table = 'symbols';

    // الحقول اللي ممكن تتعبأ مباشرة (Mass Assignment)
    protected $fillable = [
        'name',
        'quoteAsset',
        'baseAsset',
        "BinanceStatus",
        'status',
        'baseAssetPrecision',
        'quotePrecision',
        'quoteAssetPrecision',
        'baseCommissionPrecision',
        'quoteCommissionPrecision',
        'orderTypes',
        'icebergAllowed',
        'ocoAllowed',
        'otoAllowed',
        'quoteOrderQtyMarketAllowed',
        'allowTrailingStop',
        'cancelReplaceAllowed',
        'amendAllowed',
        'pegInstructionsAllowed',
        'isSpotTradingAllowed',
        'isMarginTradingAllowed',
        'filters',
        
    ];

    /**
     * مثال لعلاقة محتملة مع Orders لو هنعمل نظام تداول
     * كل Symbol ممكن يكون لها أكثر من Order
     */
    // public function orders()
    // {
    //     return $this->hasMany(Order::class, 'symbol_id');
    // }
}
