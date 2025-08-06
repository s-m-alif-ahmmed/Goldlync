<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Language extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_information_id',
        'name',
    ];

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
    ];

    public function companyInformation()
{
    return $this->belongsTo(CompanyInformation::class);
}
}
