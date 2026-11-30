<article class="item-card">
    @if($image ?? null)
        <img class="card-image" src="{{ Storage::url($image) }}" alt="{{ $title }}">
    @else
        <div class="card-image image-fallback"><span>Explore Malang</span></div>
    @endif
    <div class="card-body">
        @if($eyebrow ?? null)<span class="eyebrow">{{ $eyebrow }}</span>@endif
        <h3>{{ $title }}</h3>
        <p>{{ \Illuminate\Support\Str::limit($description, 110) }}</p>
        @if($price ?? null)<div class="price">{{ $price }}</div>@endif
        <a class="btn btn-outline" href="{{ $url }}">Lihat Detail <span>→</span></a>
    </div>
</article>
