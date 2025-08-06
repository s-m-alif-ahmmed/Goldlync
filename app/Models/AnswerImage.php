<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnswerImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'questionnaire_id',
        'photo',
        'status'
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }

}
