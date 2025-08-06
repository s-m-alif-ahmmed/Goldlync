<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_information_id',
        'name'
    ];

    public function companyInformation()
    {
        return $this->belongsTo(CompanyInformation::class);
    }
}
