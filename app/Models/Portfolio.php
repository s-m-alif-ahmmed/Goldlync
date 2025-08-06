<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'pro_id',
        'name',
        'slug',
        'sub_category_id',
        'description',
        'banner',
        'before_work',
        'after_work',
        'before_work_image',
        'after_work_image',
    ];

    public function serviceSubCategory()
    {
        return $this->belongsTo(ServiceSubCategory::class, 'sub_category_id');
    }

    public function serviceCategory()
    {
        return $this->hasOneThrough(
            ServiceCategory::class,
            ServiceSubCategory::class,
            'id', // Foreign key on ServiceSubCategory
            'id', // Foreign key on ServiceCategory
            'sub_category_id', // Local key on Portfolio
            'category_id' // Local key on ServiceSubCategory
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
