<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'questionnaire_id',
        'question_id',
        'answer',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function user()
    {
        return $this->hasOneThrough(User::class, Questionnaire::class, 'id', 'id', 'questionnaire_id', 'user_id');
    }
    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }


}
