<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasTranslations;
    protected $translatable = ['name', 'description'];
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'description',
        "image",
    ];
    

    public function subCategories(){
        return $this->hasMany(SubCategory::class, 'category_id');
    }

}
