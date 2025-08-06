<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyFaq extends Model
{
    protected $table = 'company_faq_';
    protected $fillable = [
        'company_information_id',
        'question',
        'answer',
    ];
    //
}
