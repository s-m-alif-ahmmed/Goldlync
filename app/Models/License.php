<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    use HasFactory;
    protected $fillable = [
        'company_information_id' ,
        'photo'
    ];

    public function companyInformation()
    {
        return $this->belongsTo(CompanyInformation::class);
    }
}
