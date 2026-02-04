<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyLedger extends Model
{
  protected $fillable = [
    'customer_id',
    'type',
    'points',
    'order_id',
    'note',
    'handled_by',
  ];

  public function customer()
  {
    return $this->belongsTo(Customer::class);
  }
}
