<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_sub_category_id',
        'title',
        'thumbnail',
        'content',
    ];

    protected $hidden = [
      'created_at',
      'updated_at',
    ];


    public function subCategory()
    {
        return $this->belongsTo(ServiceSubCategory::class, 'service_sub_category_id');
    }
    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }
}
