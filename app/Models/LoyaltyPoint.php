<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyPoint extends Model
{
  protected $fillable = [
    'customer_id',
    'points_balance',
    'last_earned_at',
    'last_redeemed_at',
    'expires_at',
  ];

  protected $casts = [
    'last_earned_at' => 'datetime',
    'last_redeemed_at' => 'datetime',
    'expires_at' => 'datetime',
  ];

  public function customer()
  {
    return $this->belongsTo(Customer::class);
  }
}
