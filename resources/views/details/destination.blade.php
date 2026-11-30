@extends('layouts.app')
@section('title',$destination->name)
@section('content')
<div class="detail-wrap">
    <a class="back-link" href="{{ route('home') }}#destinasi">← Kembali ke destinasi</a>
    <div class="detail-hero"><div class="detail-image image-fallback">@if($destination->photo)<img src="{{ Storage::url($destination->photo) }}" alt="{{ $destination->name }}">@else<span>EXPLORE MALANG</span>@endif</div><div class="detail-copy"><span class="eyebrow">{{ $destination->city }} · {{ $destination->category }}</span><h1>{{ $destination->name }}</h1><p>{{ $destination->description }}</p><p class="muted">{{ $destination->address }}</p><a class="btn btn-primary" href="{{ route('home') }}#paket">Lihat Paket Trip</a></div></div>
</div>
@endsection
