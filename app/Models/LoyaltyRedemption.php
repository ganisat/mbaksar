<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyRedemption extends Model
{
  protected $fillable = [
    'customer_id',
    'reward_id',
    'points_used',
    'handled_by',
    'note',
  ];

  protected $casts = [
    'points_used' => 'integer',
  ];

  public function customer()
  {
    return $this->belongsTo(Customer::class);
  }

  public function reward()
  {
    return $this->belongsTo(LoyaltyReward::class, 'reward_id');
  }
}
