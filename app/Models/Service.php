<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    protected $fillable = ['id', 'name', 'category', 'description', 'duration_minutes', 'price', 'is_popular'];

    protected $casts = [
        'price' => 'decimal:2',
        'is_popular' => 'boolean',
        'duration_minutes' => 'integer',
        'deleted_at' => 'datetime',
    ];

    use SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';
}
