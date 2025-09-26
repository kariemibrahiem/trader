<?php

namespace App\Models;
use App\Enums\CourseLevelsEnums;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Course extends Model
{
    use HasTranslations;
    protected $translatable = ['title', 'description'];
    protected $table = 'courses';

    protected $fillable = [
        'title',
        'description',
        'sub_category_id',
        'image',
        'price',
        "teacher_id",
        'level',
        "discount_id"
    ];

    // protected function casts()
    // {
    //     return [
    //         "level" => CourseLevelsEnums::class,
    //     ];
    // }

    public function discount()
    {
        return $this->belongsTo(CourseDiscount::class, 'discount_id');
    }
    
    protected $casts = [
        'level' => CourseLevelsEnums::class,
    ];


    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function contents()
    {
        return $this->morphMany(Content::class, 'contentable');
    }

    public function enrollments()
    {
        return $this->morphToMany(Student::class, 'enrollmentable', 'enrollmentables')->withTimestamps();
    }

    public function orders()
    {
        return $this->morphMany(Order::class, "orderable");
    }
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
