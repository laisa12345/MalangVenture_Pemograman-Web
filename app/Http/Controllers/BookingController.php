<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TourPackage;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function createPackage(TourPackage $tourPackage)
    {
        abort_unless($tourPackage->is_active, 404);
        return view('booking.create', ['item'=>$tourPackage, 'serviceType'=>'paket_wisata']);
    }

    public function createVehicle(Vehicle $vehicle)
    {
        abort_unless($vehicle->is_active && $vehicle->is_available, 404);
        return view('booking.create', ['item'=>$vehicle, 'serviceType'=>'rental_mobil']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_type' => ['required','in:paket_wisata,rental_mobil'],
            'item_id' => ['required','integer'],
            'start_date' => ['required','date','after_or_equal:today'],
            'end_date' => ['nullable','date','after_or_equal:start_date'],
            'participant_count' => ['required','integer','min:1','max:100'],
            'pickup_location' => ['nullable','string','max:255'],
            'customer_note' => ['nullable','string','max:2000'],
        ]);

        if ($data['service_type'] === 'paket_wisata') {
            $item = TourPackage::where('is_active',true)->findOrFail($data['item_id']);
            if ($data['participant_count'] < $item->min_participants || $data['participant_count'] > $item->max_participants) {
                return back()->withErrors(['participant_count'=>'Jumlah peserta di luar batas paket.'])->withInput();
            }
            $unitPrice = (float) $item->price_per_person;
            $total = $unitPrice * (int) $data['participant_count'];
            $packageId = $item->id;
            $vehicleId = null;
        } else {
            $item = Vehicle::where('is_active',true)->where('is_available',true)->findOrFail($data['item_id']);
            if (!$data['end_date']) {
                return back()->withErrors(['end_date'=>'Tanggal selesai wajib diisi untuk rental kendaraan.'])->withInput();
            }
            $days = max(1, now()->parse($data['start_date'])->diffInDays(now()->parse($data['end_date'])) + 1);
            $unitPrice = (float) $item->price_per_day;
            $total = $unitPrice * $days;
            $packageId = null;
            $vehicleId = $item->id;
        }

        Booking::create([
            'booking_code' => 'MV-' . strtoupper(Str::random(8)),
            'user_id' => $request->user()->id,
            'service_type' => $data['service_type'],
            'tour_package_id' => $packageId,
            'vehicle_id' => $vehicleId,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? null,
            'pickup_location' => $data['pickup_location'] ?? null,
            'participant_count' => $data['participant_count'],
            'customer_note' => $data['customer_note'] ?? null,
            'unit_price' => $unitPrice,
            'total_price' => $total,
            'status' => 'pending',
        ]);

        return redirect()->route('booking.history')->with('success','Booking berhasil dikirim dan menunggu konfirmasi admin.');
    }

    public function history(Request $request)
    {
        $bookings = Booking::with(['tourPackage','vehicle'])
            ->where('user_id',$request->user()->id)->latest()->paginate(10);
        return view('booking.history', compact('bookings'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        if ($booking->status !== 'pending') {
            return back()->with('error','Hanya booking berstatus pending yang dapat dibatalkan.');
        }
        $booking->update(['status'=>'cancelled']);
        return back()->with('success','Booking dibatalkan.');
    }
}
