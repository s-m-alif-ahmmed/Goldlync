<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questionnaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_sub_category_id',
    ];

    public function serviceSubCategory()
    {
        return $this->belongsTo(ServiceSubCategory::class, 'service_sub_category_id');
    }


    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function answer2()
    {
        return $this->hasOne(Answer_2::class);
    }

    public function answerImages()
    {
        return $this->hasMany(AnswerImage::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }


}
