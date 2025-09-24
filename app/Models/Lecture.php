<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Lecture extends Model
{
    use HasTranslations;
    protected $translatable = ['title', 'description'];
    protected $table="lectures";

    protected $fillable=["title","description","content_id","deuration","video"];
    
    public function content(){
        return $this->belongsTo(Content::class,"content_id");
    }
}
