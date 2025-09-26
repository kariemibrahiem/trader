<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'title',
        'message',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d',
        'updated_at' => 'datetime:Y-m-d',
    ];

    // Polymorphic Many-to-Many relation
    public function models($type)
    {
        return $this->morphedByMany(
            $type,
            'model',                   // morph name
            'model_has_notifications',  // pivot table
            'notification_id',          // foreign key on pivot for this model
            'model_id'                  // foreign key on pivot for related model
        )->withTimestamps();
    }
}
