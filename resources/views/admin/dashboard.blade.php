@extends('admin.layout')
@section('title','Admin Dashboard')
@section('admin_title','Dashboard')
@section('admin_content')
<div class="stats-grid">
    <div class="stat-card"><small>Destinasi</small><b>{{ $stats['destinations'] }}</b><span>Data wisata</span></div>
    <div class="stat-card"><small>Paket Trip</small><b>{{ $stats['packages'] }}</b><span>Produk perjalanan</span></div>
    <div class="stat-card"><small>Kendaraan</small><b>{{ $stats['vehicles'] }}</b><span>Armada terdaftar</span></div>
    <div class="stat-card"><small>Total Booking</small><b>{{ $stats['bookings'] }}</b><span>{{ $stats['pending'] }} menunggu</span></div>
</div>
<div class="admin-panel"><div class="panel-head"><div><h2>Pesanan Terbaru</h2><p>Aktivitas pemesanan pelanggan.</p></div><a class="btn btn-outline" href="{{ route('admin.bookings.index') }}">Semua Pesanan</a></div>
<div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Total</th><th>Status</th></tr></thead><tbody>
@forelse($latestBookings as $booking)<tr><td>{{ $booking->booking_code }}</td><td>{{ $booking->user->name }}</td><td>{{ $booking->tourPackage->name ?? $booking->vehicle->name ?? '-' }}</td><td>Rp {{ number_format($booking->total_price,0,',','.') }}</td><td><span class="status status-{{ $booking->status }}">{{ $booking->status }}</span></td></tr>@empty<tr><td colspan="5" class="empty-state">Belum ada booking.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
