<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoinPackage extends Model
{
    use HasFactory;

    protected $fillable =[
        'name',
        'thumbnail',
        'dollar',
        'coin',
        'first_purchase_bonus_coin',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

}
