<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;
use Spatie\Translatable\HasTranslations;

class Question extends Model
{
    use HasTranslations;
    protected $translatable = ['title'];
    protected $table = 'questions';

    protected $fillable = [
        'title',
        'quiz_id',
        'score'
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class, 'question_id');
    }
}
