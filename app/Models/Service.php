<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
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
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function subCategory()
    {
        return $this->belongsTo(ServiceSubCategory::class, 'service_sub_category_id');
    }

    public function company()
    {
        return $this->belongsTo(CompanyInformation::class);
    }
}
