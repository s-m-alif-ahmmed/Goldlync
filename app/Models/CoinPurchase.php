<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoinPurchase extends Model
{
    use HasFactory;

    protected $fillable =[
        'user_id',
        'purchase_id',
        'coin_package_id',
        'type',
        'amount',
        'coin',
        'coupon_code',
        'coupon_discount_amount',
        'total',
        'first_purchase_bonus_coin',
        'stripe_payment_intent_id',
        'payment_status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
