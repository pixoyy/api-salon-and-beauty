<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stylist extends Model
{
    protected $fillable = ['id', 'name', 'specialization', 'rating', 'review_count', 'experience_years', 'photo_url', 'skills', 'bio'];

    protected $casts = [
        'rating' => 'decimal:1',
        'skills' => 'array',
        'review_count' => 'integer',
        'deleted_at' => 'datetime',
    ];

    public $incrementing = false;

    use SoftDeletes;

    protected $keyType = 'string';

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
