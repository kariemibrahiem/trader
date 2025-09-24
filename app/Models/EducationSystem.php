<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class EducationSystem extends Model
{
    use HasTranslations;
    protected $translatable = ['name'];
    protected $table = 'education_systems';
    public $timestamps = true;
    protected $fillable = array('name', 'country_id');
    public function country()
    {
        return $this->belongsTo(Country::class,"country_id");
    }

    public function educationLevels(){
        return $this->hasMany(EducationLevel::class,"education_system_id");
    }
}