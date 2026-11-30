@extends('layouts.app')
@section('title',$tourPackage->name)
@section('content')
<div class="detail-wrap">
    <a class="back-link" href="{{ route('home') }}#paket">← Kembali ke paket</a>
    <div class="detail-hero"><div class="detail-image image-fallback">@if($tourPackage->photo)<img src="{{ Storage::url($tourPackage->photo) }}" alt="{{ $tourPackage->name }}">@else<span>YOUR TRIP</span>@endif</div><div class="detail-copy"><span class="eyebrow">PAKET PERJALANAN · {{ $tourPackage->duration_days }} HARI</span><h1>{{ $tourPackage->name }}</h1><p>{{ $tourPackage->description }}</p><div class="price large">Rp {{ number_format($tourPackage->price_per_person,0,',','.') }} <small>/ orang</small></div><p class="muted">Peserta {{ $tourPackage->min_participants }}–{{ $tourPackage->max_participants }} orang</p><h3>Destinasi dalam paket</h3><ul class="detail-list">@forelse($tourPackage->destinations as $destination)<li>{{ $destination->name }} — {{ $destination->city }}</li>@empty<li>Rute akan diinformasikan admin.</li>@endforelse</ul><a class="btn btn-primary" href="{{ route('booking.package',$tourPackage) }}">Pesan Paket</a></div></div>
</div>
@endsection
