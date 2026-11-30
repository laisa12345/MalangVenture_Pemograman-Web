@extends('layouts.app')
@section('title','Pesanan Saya')
@section('content')
<div class="section-block">
    <div class="section-heading"><div><span class="eyebrow">YOUR JOURNEY</span><h1>Riwayat <span class="text-blue">Pemesanan</span></h1><p>Pantau status perjalanan dan sewa kendaraan Anda.</p></div></div>
    <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Layanan</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse($bookings as $booking)
        <tr><td><b>{{ $booking->booking_code }}</b></td><td>{{ $booking->tourPackage->name ?? $booking->vehicle->name ?? '-' }}</td><td>{{ $booking->start_date->format('d M Y') }}@if($booking->end_date) – {{ $booking->end_date->format('d M Y') }}@endif</td><td>Rp {{ number_format($booking->total_price,0,',','.') }}</td><td><span class="status status-{{ $booking->status }}">{{ str_replace('_',' ',$booking->status) }}</span></td><td>@if($booking->status==='pending')<form method="POST" action="{{ route('booking.cancel',$booking) }}" onsubmit="return confirm('Batalkan booking ini?')">@csrf @method('PATCH')<button class="btn btn-small btn-danger" type="submit">Batalkan</button></form>@else—@endif</td></tr>
    @empty<tr><td colspan="6" class="empty-state">Belum ada pemesanan.</td></tr>@endforelse
    </tbody></table></div>
    {{ $bookings->links() }}
</div>
@endsection
