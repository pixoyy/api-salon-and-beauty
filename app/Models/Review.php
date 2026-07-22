<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    protected $fillable = ['stylist_id', 'customer_id', 'booking_id', 'rating', 'comment'];

    protected $casts = [
        'rating' => 'integer',
        'deleted_at' => 'datetime',
    ];

    use SoftDeletes;

    public function stylist(): BelongsTo
    {
        return $this->belongsTo(Stylist::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
