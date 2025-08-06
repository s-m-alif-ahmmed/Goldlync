<?php

namespace App\Models;

use Illuminate\Support\Str;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceSubCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'thumbnail',
        'description',
        'photo_1',
        'photo_2'
    ];

    protected static function booted()
    {
        static::saving(function ($servicesubCategory) {
            $servicesubCategory->slug = Str::slug($servicesubCategory->title);
        });
    }
    public function questionnaire()
    {
        return $this->hasOne(Questionnaire::class);
    }
  
    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class, 'sub_category_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'service_sub_category_id');
    }
    public function options()
    {
        return $this->hasMany(Option::class, 'question_id');
    }

    public function answers_2()
    {
        return $this->hasMany(Answer_2::class, 'questionnaire_id');
    }

    public function answerimage()
    {
        return $this->hasMany(AnswerImage::class, 'questionnaire_id');
    }

    public function deleteImages()
    {
        if ($this->photo_1) {
            Storage::disk('public')->delete($this->photo_1);
        }

        if ($this->photo_2) {
            Storage::disk('public')->delete($this->photo_2);
        }
    }
}
