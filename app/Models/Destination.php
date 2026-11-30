<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'city', 'address', 'description', 'photo', 'category', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function tourPackages(): BelongsToMany
    {
        return $this->belongsToMany(TourPackage::class, 'destination_tour_package')
            ->withPivot('visit_order')->withTimestamps();
    }
}
