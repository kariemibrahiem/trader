<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Content extends Model
{
    use HasTranslations;
    protected $translatable = ['title', 'description'];
    protected $table="contents";

    protected $fillable=["title","description"];

    public function contentable(){
        return $this->morphTo();
    }
    public function lectures(){
        return $this->hasMany(Lecture::class,"content_id");
    }
    public function courses(){
        return $this->hasMany(Course::class,"content_id");
    }
}
