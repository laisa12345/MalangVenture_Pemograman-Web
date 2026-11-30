@extends('admin.layout')
@section('admin_title','Laporan Booking')
@section('admin_content')
<div class="admin-panel report-panel">
    <form method="GET" class="filter-bar report-filter"><label>Dari<input type="date" name="from" value="{{ request('from') }}"></label><label>Sampai<input type="date" name="to" value="{{ request('to') }}"></label><label>Status<select name="status"><option value="">Semua</option>@foreach(['pending','confirmed','paid','in_progress','completed','cancelled'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select></label><button class="btn btn-primary">Terapkan</button><button class="btn btn-outline" type="button" onclick="window.print()">Cetak / PDF</button></form>
    <div class="print-heading"><h2>Laporan Pemesanan Malang Venture</h2><p>Periode {{ request('from') ?: 'Semua tanggal' }} s/d {{ request('to') ?: 'Sekarang' }}</p></div>
    <div class="report-summary"><div><small>Jumlah booking</small><b>{{ $bookings->count() }}</b></div><div><small>Nilai transaksi lunas/proses/selesai</small><b>Rp {{ number_format($totalRevenue,0,',','.') }}</b></div></div>
    <div class="table-wrap"><table><thead><tr><th>No</th><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead><tbody>
    @foreach($bookings as $index=>$booking)<tr><td>{{ $index+1 }}</td><td>{{ $booking->booking_code }}</td><td>{{ $booking->user->name }}</td><td>{{ $booking->tourPackage->name ?? $booking->vehicle->name ?? '-' }}</td><td>{{ $booking->start_date->format('d-m-Y') }}</td><td>Rp {{ number_format($booking->total_price,0,',','.') }}</td><td>{{ $booking->status }}</td></tr>@endforeach
    </tbody></table></div>
    <div class="signature"><span>Mengetahui,<br>Administrator</span></div>
</div>
@endsection
@push('styles')
<style>
@media print {
    @page { size: A4 landscape; margin: 14mm; }
    body { background:#fff!important; color:#111!important; font-size:10pt; }
    .site-header,.site-footer,.admin-side,.admin-top,.report-filter,.alert { display:none!important; }
    .page-shell,.admin-shell,.admin-content,.admin-panel { display:block!important; margin:0!important; padding:0!important; width:100%!important; background:#fff!important; border:0!important; box-shadow:none!important; }
    .print-heading { display:block!important; text-align:center; margin:0 0 18px; }
    .print-heading h2 { color:#111!important; }
    table { color:#111!important; font-size:9pt!important; }
    th,td { color:#111!important; border:1px solid #aaa!important; padding:6px!important; }
    .report-summary { display:flex!important; gap:24px; margin-bottom:16px; }
    .report-summary div { border:1px solid #aaa!important; color:#111!important; padding:8px 14px; }
    .report-summary b,.report-summary small { color:#111!important; }
    .signature { display:flex!important; justify-content:flex-end; margin:40px 50px 0 0; color:#111!important; }
    a { color:#111!important; text-decoration:none!important; }
}
.print-heading,.signature { display:none; }
</style>
@endpush
