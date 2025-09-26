<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class CourseDiscount extends Model
{
    use HasFactory , HasTranslations;
    protected $translatable = ['title'];

    protected $table = 'course_discounts';
    protected $fillable = ['title', 'discount_value', 'status'];

    protected $guarded = [];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
