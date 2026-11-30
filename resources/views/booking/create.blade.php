@extends('layouts.app')
@section('title','Form Booking')
@section('content')
<div class="form-page">
    <a class="back-link" href="{{ url()->previous() }}">← Kembali</a>
    <div class="form-card">
        <span class="eyebrow">BOOK YOUR EXPERIENCE</span><h1>Formulir <span class="text-blue">Pemesanan</span></h1>
        <p class="muted">{{ $item->name }}</p>
        <form method="POST" action="{{ route('booking.store') }}" class="stack-form">
            @csrf
            <input type="hidden" name="service_type" value="{{ $serviceType }}">
            <input type="hidden" name="item_id" value="{{ $item->id }}">
            <label>Tanggal mulai<input type="date" name="start_date" min="{{ now()->toDateString() }}" value="{{ old('start_date') }}" required></label>
            <label>Tanggal selesai @if($serviceType==='rental_mobil')<span class="required">*</span>@else<small>(opsional)</small>@endif<input type="date" name="end_date" min="{{ now()->toDateString() }}" value="{{ old('end_date') }}" @required($serviceType==='rental_mobil')></label>
            <label>{{ $serviceType==='paket_wisata' ? 'Jumlah peserta' : 'Jumlah penumpang' }}<input type="number" name="participant_count" min="1" max="100" value="{{ old('participant_count',1) }}" required></label>
            <label>Lokasi penjemputan<input type="text" name="pickup_location" value="{{ old('pickup_location') }}" placeholder="Contoh: Stasiun Malang"></label>
            <label>Catatan<textarea name="customer_note" rows="4" placeholder="Permintaan atau informasi tambahan...">{{ old('customer_note') }}</textarea></label>
            <button class="btn btn-primary full" type="submit">Kirim Booking <span>→</span></button>
        </form>
        <p class="form-hint">Booking akan berstatus <b>Pending</b> sampai dikonfirmasi admin.</p>
    </div>
</div>
@endsection
