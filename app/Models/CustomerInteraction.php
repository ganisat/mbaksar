<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerInteraction extends Model
{
    protected $fillable = [
        'customer_id',
        'interaction_at',
        'channel',
        'order_date',
        'order_products',
        'complaint',
        'solution',
        'handled_by',
        'internal_note',
        'reminder_at',
        'reminder_done',
    ];

    protected $casts = [
        'interaction_at' => 'datetime',
        'order_date' => 'date',
        'reminder_at' => 'datetime',
        'reminder_done' => 'boolean',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
