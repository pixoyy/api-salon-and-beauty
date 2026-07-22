<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['id', 'customer_id', 'stylist_id', 'booking_date', 'booking_time', 'notes', 'subtotal', 'discount_amount', 'total_price', 'discount_code', 'status', 'cancelled_at', 'cancellation_reason'];

    protected $casts = [
        'booking_date' => 'date:Y-m-d',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_price' => 'decimal:2',
        'cancelled_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    use SoftDeletes;

    public function getBookingCodeAttribute(): string
    {
        $month = $this->created_at->format('Ym');
        $last = self::where('created_at', 'LIKE', "{$month}%")->count();
        return "BK-{$month}-" . str_pad($last, 3, '0', STR_PAD_LEFT);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function stylist(): BelongsTo
    {
        return $this->belongsTo(Stylist::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class, 'booking_id');
    }
}
