<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelHasNotification extends Model
{
    protected $table = 'model_has_notifications';

    protected $fillable = [
        'notification_id',
        'model_id',
        'model_type',
    ];
}
