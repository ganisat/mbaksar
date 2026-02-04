<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
  protected $fillable = [
    'case_id',
    'customer_id',
    'category',
    'severity',
    'status',
    'product',
    'title',
    'description',
    'analysis',
    'handled_by',
    'opened_at',
    'closed_at',
  ];

  protected $casts = [
    'opened_at' => 'datetime',
    'closed_at' => 'datetime',
  ];

  public function customer()
  {
    return $this->belongsTo(Customer::class);
  }
}
