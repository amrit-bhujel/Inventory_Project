<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_id',
        'worker_id',
        'booked_hours',
        'total_price',
        'status',
        'scheduled_date',
    ];

    protected $casts = [
        'scheduled_date' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
