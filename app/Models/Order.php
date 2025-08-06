<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'questionnaires_id',
        'order_number',
        'first_pro',
        'second_pro',
        'third_pro',
        'confirm_pro',
        'budget',
        'amount',
        'type',
        'reviewed_at',
        'payment_status',
        'status',
        'is_refunded',
        'note',
    ];

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class, 'questionnaires_id');
    }
    public function serviceSubCategory()
    {
        return $this->belongsTo(ServiceSubCategory::class, 'service_sub_category_id');
    }
    
    public function opportunityUser()
    {
        return $this->belongsTo(User::class, 'first_pro,second_pro,third_pro');
    }

    public function leadUser()
    {
        return $this->belongsTo(User::class, 'confirm_pro');
    }

    public function reviews()
    {
        return $this->hasOne(Review::class,'order_id');
    }

    // for no mismatch data 
    public function review()
    {
        return $this->hasOne(Review::class,'order_id');
    }
}
