<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo',
        'favicon',
        'site_name',
        'vat_value',
        'phone',
        'email',
        // 'max_capital',
        // 'min_capital',
        // 'min_grid',
        // 'max_grid',
        // 'min_sprade',
        // 'max_sprade',
        'bot_api',
        'lat',
        'long',
    ];

    protected $guarded = [];
}
