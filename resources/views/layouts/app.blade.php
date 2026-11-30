<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Malang Venture') — Malang Venture</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/malangventure.css') }}">
    @stack('styles')
</head>
<body>
<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">M</span><span>Malang<span class="brand-accent">Venture</span></span></a>
        <button class="menu-toggle" type="button" aria-label="Buka menu" onclick="document.querySelector('.main-nav').classList.toggle('open')">☰</button>
        <nav class="main-nav">
            <a href="{{ route('home') }}#destinasi">Destinasi</a>
            <a href="{{ route('home') }}#paket">Paket Trip</a>
            <a href="{{ route('home') }}#kendaraan">Sewa Kendaraan</a>
            @auth
                <a href="{{ route('booking.history') }}">Pesanan Saya</a>
                @if(auth()->user()->isAdmin()) <a href="{{ route('admin.dashboard') }}">Admin</a> @endif
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-login" type="submit">Logout</button></form>
            @else
                <a class="nav-login" href="{{ route('login') }}">Login</a>
            @endauth
        </nav>
    </div>
</header>
<main class="page-shell">
    @if(session('success')) <div class="alert success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert danger">{{ session('error') }}</div> @endif
    @if($errors->any())
        <div class="alert danger"><strong>Periksa kembali input Anda:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>
<footer class="site-footer"><div class="container footer-inner"><strong>Malang<span class="brand-accent">Venture</span></strong><span>Discover Malang. Travel Beyond.</span><small>© {{ date('Y') }} Malang Venture</small></div></footer>
<script>
document.querySelectorAll('a[href*="#"]').forEach(link => {
    link.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href').split('#')[1] ? '#'+this.getAttribute('href').split('#')[1] : '');
        if (target) { e.preventDefault(); target.scrollIntoView({behavior:'smooth',block:'start'}); document.querySelector('.main-nav')?.classList.remove('open'); }
    });
});
</script>
@stack('scripts')
</body>
</html>
