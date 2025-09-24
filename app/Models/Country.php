<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Country extends Model 
{
    use HasTranslations;

    protected $translatable = ['name'];
    protected $table = 'countries';
    public $timestamps = true;
    protected $fillable = array('name',"code");

    public function educationSystems()
    {
        return $this->hasMany(EducationSystem::class,"country_id");
    }

}