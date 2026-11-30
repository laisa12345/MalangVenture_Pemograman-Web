<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user','tourPackage','vehicle'])->latest();
        if ($request->filled('status')) $query->where('status',$request->status);
        $bookings = $query->paginate(15)->withQueryString();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status'=>['required','in:pending,confirmed,paid,in_progress,completed,cancelled']
        ]);
        $booking->update($data);
        return back()->with('success','Status booking diperbarui.');
    }
}
