@extends('layouts.app')
@section('title',$vehicle->name)
@section('content')
<div class="detail-wrap">
    <a class="back-link" href="{{ route('home') }}#kendaraan">← Kembali ke kendaraan</a>
    <div class="detail-hero"><div class="detail-image image-fallback">@if($vehicle->photo)<img src="{{ Storage::url($vehicle->photo) }}" alt="{{ $vehicle->name }}">@else<span>DRIVE MALANG</span>@endif</div><div class="detail-copy"><span class="eyebrow">{{ $vehicle->type }} · {{ $vehicle->capacity }} penumpang</span><h1>{{ $vehicle->name }}</h1><p>{{ $vehicle->description }}</p><p class="muted">{{ $vehicle->brand }} · {{ $vehicle->transmission }}</p><div class="price large">Rp {{ number_format($vehicle->price_per_day,0,',','.') }} <small>/ hari</small></div><a class="btn btn-primary" href="{{ route('booking.vehicle',$vehicle) }}">Pesan Kendaraan</a></div></div>
</div>
@endsection
