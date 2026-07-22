<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookingItem extends Model
{
    protected $fillable = ['booking_id', 'service_id', 'service_name', 'service_price', 'duration_minutes'];

    protected $casts = [
        'service_price' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    use SoftDeletes;

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
