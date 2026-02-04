<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Followup extends Model
{
  protected $fillable = [
    'customer_id',
    'type',
    'status',
    'scheduled_at',
    'note',
    'handled_by',
    'done_at',
  ];

  protected $casts = [
    'scheduled_at' => 'datetime',
    'done_at' => 'datetime',
  ];

  public function customer()
  {
    return $this->belongsTo(Customer::class);
  }
}
