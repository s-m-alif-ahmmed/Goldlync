<?php

namespace App\Models;

use App\Models\Questionnaire;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Answer_2 extends Model
{
    use HasFactory;

    protected $fillable = [
        'questionnaire_id',
        'question_id',
        'budget',
        'amount',
        'type',
        'details',
        'typeofjob',
        'house_no',
        'state',
        'zip_code',
        'city',
        'phone_no_1',
        'email',
        'longitude',
        'latitude',
    ];
    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }
 public function serviceSubCategory()
    {
        return $this->belongsTo(ServiceSubCategory::class, 'service_sub_category_id');
    }
}
