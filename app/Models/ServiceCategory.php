<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceCategory extends Model
{
    use HasFactory;
    public $fillable = [
        'title',
        'slug',
        'description',
        'photo',
        'thumbnail',
    ];

    public $hidden = [
        'created_at',
        'updated_at',
    ];

    protected static function booted()
    {
        static::saving(function ($serviceCategory) {
            $serviceCategory->slug = Str::slug($serviceCategory->title);
        });
    }
    public function subCategories()
    {
        return $this->hasMany(ServiceSubCategory::class, 'category_id');
    }

    // Define the portfolio relationship
    public function portfolios()
    {
        return $this->hasManyThrough(
            Portfolio::class,
            ServiceSubCategory::class,
            'category_id', // Foreign key on ServiceSubCategory
            'sub_category_id', // Foreign key on Portfolio
            'id', // Local key on ServiceCategory
            'id' // Local key on ServiceSubCategory
        );
    }
}
