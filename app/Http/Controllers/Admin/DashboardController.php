<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'destinations' => Destination::count(),
            'packages' => TourPackage::count(),
            'vehicles' => Vehicle::count(),
            'bookings' => Booking::count(),
            'pending' => Booking::where('status','pending')->count(),
        ];
        $latestBookings = Booking::with(['user','tourPackage','vehicle'])->latest()->take(8)->get();
        return view('admin.dashboard', compact('stats','latestBookings'));
    }
}
