<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompanyInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'logo',
        'details',
        'business_duration',
        'team_members',
        'competitive_advantages',
        'work_area',
        'service_radius',
        'license_number',
        'location',
        'longitude',
        'latitude',
        'budget_preferences',
        'referral_sources',
        'warranty',
        'email',     
        'phone',      
        'adress',    
        'bio',
        'payment_method',
        'insurance_number'
    ];


    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'payment_method' => 'array',
        'license_number' => 'array',
    ];


    public function subCategory()
    {
        return $this->belongsTo(ServiceSubCategory::class, 'service_sub_category_id');
    }
    public function attributes()
    {
        return $this->hasMany(Attribute::class, 'company_information_id');
    }

    // In User model
    public function questionnaires()
    {
        return $this->hasMany(Questionnaire::class);
    }
    public function faqs()
    {
        return $this->hasMany(CompanyFaq::class, 'company_information_id');
    }

    public function businessHours()
    {
        return $this->hasMany(BusinessHour::class, 'company_information_id');
    }
    public function languages()
    {
        return $this->hasMany(Language::class, 'company_information_id');
    }

    public function licenses()
    {
        return $this->hasMany(License::class, 'company_information_id');
    }
    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function opportunities()
    {
        return $this->hasMany(Order::class, 'first_pro, second_pro, third_pro');
    }

    public function leads()
    {
        return $this->hasMany(Order::class, 'confirm_pro');
    }
}
