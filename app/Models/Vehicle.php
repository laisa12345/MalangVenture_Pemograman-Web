<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'brand', 'type', 'plate_number', 'capacity', 'price_per_day',
        'transmission', 'photo', 'description', 'is_available', 'is_active'
    ];

    protected $casts = [
        'is_available' => 'boolean', 'is_active' => 'boolean',
        'price_per_day' => 'decimal:2'
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
