<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CostEstimat extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_id' ,
        'price',
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }

        public function serviceSubCategory()
    {
        return $this->belongsTo(ServiceSubCategory::class);
    }
}
