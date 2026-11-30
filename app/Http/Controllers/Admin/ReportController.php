<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user','tourPackage','vehicle'])->latest();
        if ($request->filled('from')) $query->whereDate('created_at','>=',$request->from);
        if ($request->filled('to')) $query->whereDate('created_at','<=',$request->to);
        if ($request->filled('status')) $query->where('status',$request->status);
        $bookings = $query->get();
        $totalRevenue = $bookings->whereIn('status',['paid','in_progress','completed'])->sum('total_price');
        return view('admin.reports.index', compact('bookings','totalRevenue'));
    }
}
