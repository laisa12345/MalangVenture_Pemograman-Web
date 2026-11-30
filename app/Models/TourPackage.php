<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'duration_days', 'price_per_person',
        'min_participants', 'max_participants', 'photo', 'is_active'
    ];

    protected $casts = ['is_active' => 'boolean', 'price_per_person' => 'decimal:2'];

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class, 'destination_tour_package')
            ->withPivot('visit_order')->withTimestamps()->orderByPivot('visit_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
