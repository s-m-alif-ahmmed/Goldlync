<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Option extends Model
{
    use HasFactory;

    protected $fillable = [
        // 'service_sub_category_id',  // Ensure this is included
        'question_id',
        'option',
    ];

    // public function subCategory()
    // {
    //     return $this->belongsTo(ServiceSubCategory::class, 'service_sub_category_id');
    // }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
