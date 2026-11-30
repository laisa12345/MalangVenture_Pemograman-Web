<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code', 'user_id', 'service_type', 'tour_package_id', 'vehicle_id',
        'start_date', 'end_date', 'pickup_location', 'participant_count',
        'customer_note', 'unit_price', 'total_price', 'status'
    ];

    protected $casts = [
        'start_date' => 'date', 'end_date' => 'date',
        'unit_price' => 'decimal:2', 'total_price' => 'decimal:2'
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function tourPackage(): BelongsTo { return $this->belongsTo(TourPackage::class); }
    public function vehicle(): BelongsTo { return $this->belongsTo(Vehicle::class); }
}
