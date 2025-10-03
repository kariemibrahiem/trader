<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'transaction',
        'routeApi',
        'transaction_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
