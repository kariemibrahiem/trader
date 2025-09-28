<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceToken extends Model
{



    protected $fillable = ['token', 'device_type', 'user_id' , "user_type"];

    use HasFactory;
}
