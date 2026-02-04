<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyReward extends Model
{
  protected $fillable = [
    'name',
    'category',
    'points_cost',
    'is_active',
  ];

  protected $casts = [
    'points_cost' => 'integer',
    'is_active' => 'boolean',
  ];
}
