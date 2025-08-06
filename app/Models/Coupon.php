<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'title',
        'description',
        'type',
        'min_amount',
        'max_discount_amount',
        'discount',
        'max_users',
        'user_max_use_limit',
        'start_at',
        'end_at',
        'status'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];
}
