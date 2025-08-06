<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_sub_category_id',
        'questionnaire_id',
        'title',
        'type',
    ];

    // Relationship to Sub Category
    public function subCategory()
    {
        return $this->belongsTo(ServiceSubCategory::class, 'service_sub_category_id');
    }
    public function answers()
    {
        return $this->hasMany(Answer::class, 'question_id');
    }

    public function options()
    {
        return $this->hasMany(Option::class);
    }
    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }
}
