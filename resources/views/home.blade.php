@extends('layouts.app')
@section('title','Jelajahi Malang')
@section('content')
<section class="hero-section">
    <div class="hero-copy">
        <span class="eyebrow">YOUR NEXT ADVENTURE STARTS HERE</span>
        <h1>Jelajahi Malang,<br><span class="text-blue">Ciptakan Cerita.</span></h1>
        <p>Temukan destinasi terbaik, paket perjalanan pilihan, dan kendaraan nyaman untuk petualangan tanpa batas di Malang Raya.</p>
        <div class="hero-actions"><a class="btn btn-primary" href="#paket">Jelajahi Paket <span>↗</span></a><a class="btn btn-ghost" href="#destinasi">Temukan Destinasi</a></div>
        <div class="hero-meta"><span>✦ Destinasi pilihan</span><span>✦ Trip fleksibel</span><span>✦ Rental terpercaya</span></div>
    </div>
    <div class="hero-visual"><div class="hero-orbit"></div><div class="hero-photo"><span>EXPLORE<br>MALANG</span></div><div class="floating-note"><b>Malang Raya</b><small>One destination, endless stories.</small></div></div>
</section>

<section class="section-block" id="destinasi">
    <div class="section-heading"><div><span class="eyebrow">EXPLORE THE REGION</span><h2>Destinasi <span class="text-blue">Pilihan</span></h2><p>Tempat menarik untuk memulai perjalanan Anda.</p></div></div>
    <form class="filter-bar" method="GET" action="{{ route('home') }}">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari destinasi atau kota...">
        <select name="category"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category }}" @selected(request('category')===$category)>{{ $category }}</option>@endforeach</select>
        <button class="btn btn-primary" type="submit">Cari</button>
        @if(request()->hasAny(['q','category']))<a class="btn btn-ghost" href="{{ route('home') }}#destinasi">Reset</a>@endif
    </form>
    <div class="card-grid">
        @forelse($destinations as $destination)
            @include('partials.card', ['image'=>$destination->photo,'title'=>$destination->name,'eyebrow'=>$destination->city.' · '.$destination->category,'description'=>$destination->description,'url'=>route('destinations.show',$destination->slug)])
        @empty <p class="empty-state">Destinasi tidak ditemukan. Coba kata kunci lain.</p> @endforelse
    </div>
</section>

<section class="section-block section-muted" id="paket">
    <div class="section-heading"><div><span class="eyebrow">CURATED JOURNEYS</span><h2>Paket <span class="text-blue">Perjalanan</span></h2><p>Rencana perjalanan praktis untuk pengalaman yang lebih berkesan.</p></div></div>
    <div class="card-grid">
        @forelse($packages as $package)
            @include('partials.card', ['image'=>$package->photo,'title'=>$package->name,'eyebrow'=>$package->duration_days.' hari · '.($package->destinations->count()).' destinasi','description'=>$package->description,'price'=>'Mulai Rp '.number_format($package->price_per_person,0,',','.' ).' / orang','url'=>route('packages.show',$package->slug)])
        @empty <p class="empty-state">Belum ada paket perjalanan aktif.</p> @endforelse
    </div>
</section>

<section class="section-block" id="kendaraan">
    <div class="section-heading"><div><span class="eyebrow">MOVE YOUR WAY</span><h2>Sewa <span class="text-blue">Kendaraan</span></h2><p>Pilih armada yang sesuai dengan kebutuhan perjalanan.</p></div></div>
    <div class="card-grid">
        @forelse($vehicles as $vehicle)
            @include('partials.card', ['image'=>$vehicle->photo,'title'=>$vehicle->name,'eyebrow'=>$vehicle->type.' · '.$vehicle->capacity.' penumpang','description'=>$vehicle->description ?? 'Kendaraan nyaman untuk perjalanan wisata.','price'=>'Rp '.number_format($vehicle->price_per_day,0,',','.').' / hari','url'=>route('vehicles.show',$vehicle)])
        @empty <p class="empty-state">Belum ada kendaraan tersedia.</p> @endforelse
    </div>
</section>
<section class="cta-band"><div><span class="eyebrow">READY TO GO?</span><h2>Petualangan berikutnya<br>dimulai dari sini.</h2></div><a class="btn btn-primary" href="#paket">Rencanakan Trip <span>↗</span></a></section>
@endsection
