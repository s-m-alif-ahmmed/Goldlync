<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHour extends Model
{
    //
    protected $table = 'business_hours';
    protected $fillable = [
        'day',
        'from',
        'from_ampm',
        'to',
        'to_ampm',
        'is_open',
        'company_information_id', // assuming you have this foreign key in your table
    ];
}
