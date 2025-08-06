<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $fillable =[
        'budget',
        'amount',
        'type',
        'status',
    ];

    protected $casts = [
      'budget' => 'string',
      'amount' => 'string',
      'type' => 'string',
    ];

    protected $hidden = [
      'created_at',
      'updated_at',
    ];
}
