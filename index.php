<?php session_start(); ?>
<!DOCTYPE html>

<html class="dark" lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>MalangVenture - Indonesian Tour &amp; Car Rental</title><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"primary-container":"#0c1f3f","on-secondary-fixed-variant":"#0a458f","error":"#ffb4ab","on-tertiary":"#68001a","on-error-container":"#ffdad6","surface":"#0a1324","on-error":"#690005","on-background":"#dae2fb","tertiary-container":"#48000f","background":"#0a1324","on-secondary-fixed":"#001a40","error-container":"#93000a","surface-container-lowest":"#050e1f","on-primary-fixed":"#071b3b","surface-bright":"#31394c","on-surface":"#dae2fb","on-primary-container":"#7687ad","surface-container-low":"#131b2d","on-tertiary-fixed":"#40000d","tertiary-fixed-dim":"#ffb2b6","primary-fixed-dim":"#b5c6ef","surface-variant":"#2c3547","inverse-surface":"#dae2fb","secondary-container":"#0a458f","tertiary":"#ffb2b6","on-primary-fixed-variant":"#364769","surface-container-high":"#212a3c","inverse-on-surface":"#283043","surface-container-highest":"#2c3547","secondary":"#acc7ff","secondary-fixed":"#d7e2ff","on-secondary":"#002f68","on-secondary-container":"#90b5ff","on-tertiary-container":"#fd365b","primary-fixed":"#d8e2ff","surface-container":"#171f31","surface-tint":"#b5c6ef","on-surface-variant":"#c5c6cf","surface-dim":"#0a1324","primary":"#b5c6ef","inverse-primary":"#4e5e82","outline-variant":"#44474e","tertiary-fixed":"#ffdada","outline":"#8f9099","on-primary":"#1f3051","secondary-fixed-dim":"#acc7ff","on-tertiary-fixed-variant":"#920029"},borderRadius:{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},spacing:{"space-lg":"1.5rem","space-md":"1rem","gutter":"1.5rem","space-xl":"2.5rem","margin":"2rem","gutter-mobile":"1rem","space-xs":"0.25rem","space-sm":"0.5rem","margin-mobile":"1rem","margin-admin":"1.5rem"},fontFamily:{"body-md":["Inter"],"display-hero":["Plus Jakarta Sans"],"display-hero-mobile":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"label-md":["Inter"],"label-sm":["Inter"],"body-lg":["Inter"],"headline-lg-mobile":["Plus Jakarta Sans"],"body-sm":["Inter"],"title-md":["Inter"],"headline-sm":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"]},fontSize:{"body-md":["15px",{"lineHeight":"22px","fontWeight":"400"}],"display-hero":["56px",{"lineHeight":"64px","letterSpacing":"-0.02em","fontWeight":"800"}],"display-hero-mobile":["36px",{"lineHeight":"44px","letterSpacing":"-0.02em","fontWeight":"800"}],"headline-md":["24px",{"lineHeight":"32px","letterSpacing":"-0.01em","fontWeight":"600"}],"label-md":["13px",{"lineHeight":"16px","letterSpacing":"0.02em","fontWeight":"600"}],"label-sm":["11px",{"lineHeight":"14px","letterSpacing":"0.04em","fontWeight":"600"}],"body-lg":["18px",{"lineHeight":"28px","fontWeight":"400"}],"headline-lg-mobile":["28px",{"lineHeight":"36px","letterSpacing":"-0.01em","fontWeight":"700"}],"body-sm":["13px",{"lineHeight":"18px","fontWeight":"400"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"headline-sm":["20px",{"lineHeight":"28px","fontWeight":"600"}],"headline-lg":["36px",{"lineHeight":"44px","letterSpacing":"-0.02em","fontWeight":"700"}]}}}};</script>
<style>
#toast-container {
  position: fixed;
  right: 24px;
  bottom: 24px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 10px;
  pointer-events: none;
}
.mv-toast {
  min-width: 280px;
  max-width: 390px;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 13px 14px;
  border-radius: 12px;
  background: #0c1f3f;
  color: #dae2fb;
  border: 1px solid rgba(172, 199, 255, .25);
  box-shadow: 0 12px 32px rgba(0,0,0,.35);
  font: 600 14px/1.4 Inter, Arial, sans-serif;
  opacity: 0;
  transform: translateY(18px);
  transition: opacity .25s ease, transform .25s ease;
  pointer-events: auto;
}
.mv-toast.show { opacity: 1; transform: translateY(0); }
.mv-toast-icon {
  width: 24px; height: 24px; border-radius: 50%;
  display: grid; place-items: center;
  background: #acc7ff; color: #0c1f3f;
  flex: 0 0 24px;
}
.mv-toast-close {
  margin-left: auto; border: 0; background: transparent;
  color: #c5c6cf; font-size: 22px; line-height: 1; cursor: pointer;
}
.mv-nav-active {
  background: #2c3547 !important;
  color: #dae2fb !important;
  font-weight: 700 !important;
}
.mv-title-pulse {
  transform: scale(1.01);
  transition: transform .25s ease;
}
@media (max-width: 640px) {
  #toast-container { left: 16px; right: 16px; bottom: 16px; }
  .mv-toast { min-width: 0; width: 100%; box-sizing: border-box; }
}
</style>
<style>html{scroll-behavior:smooth;scroll-padding-top:6rem}</style></head><body class="bg-surface font-body-md text-body-md text-on-surface">
<?php if (!empty($_SESSION["user_name"])): ?><div style="padding:10px 24px;background:#0c1f3f;color:#fff;display:flex;justify-content:space-between">Selamat datang, <?= htmlspecialchars($_SESSION["user_name"], ENT_QUOTES, "UTF-8") ?><a style="color:#acc7ff" href="logout.php">Logout</a></div><?php endif; ?><header class="fixed top-0 left-0 w-full z-50 bg-primary-container/85 backdrop-blur-xl shadow-[0_12px_32px_-4px_rgba(7,16,33,0.6)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-md shrink-0"><img alt="MalangVenture Logo" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1VbLYPxEpqeoCN8xu4ZhCG1xDmq9T-zQhmarh6XqDMI-qyBYcej-TgP3-6AvY7GHPHWJ5piDV4a8BmAzDnTuPgdtJL1vyJC3aQjU97mwJSGw0MOFPdvnyn7PcE6Y-bsKGxqVWw20LOrtFGN-3K2AEPAEAhu0AMwPYbqZ9wFGDOVoTSPX-IKEGZRM0ejjsM6ggSkNYW1HXnFFMd7m0JCW-X4nLgN3ZLOVOCLesEkrQGpq0I2keXOOAPkIko"/><span class="font-headline-sm text-headline-sm text-on-surface tracking-tight font-bold">Malang<span class="text-secondary">Venture</span></span></div><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-surface-container-high text-on-surface font-semibold rounded-lg"><a aria-current="page" class="px-space-md py-space-sm transition-all bg-surface-container-high text-on-surface font-semibold rounded-lg" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-sm rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all font-body-md text-body-md" data-path="paket-wisata" href="#paket-wisata">Paket Wisata</a><a class="px-space-md py-space-sm rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all font-body-md text-body-md" data-path="rental-mobil" href="#rental-mobil">Rental Mobil</a><a class="px-space-md py-space-sm rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all font-body-md text-body-md" data-path="riwayat-pesanan" href="riwayatpemesanan.php">Riwayat Pesanan</a></nav><div class="flex items-center gap-space-md"><div class="hidden sm:flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container-low text-on-surface-variant font-label-md text-label-md"><span class="w-2 h-2 rounded-full bg-secondary"></span><span>IDR (Rp)</span></div><div class="flex items-center gap-space-sm"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYOUeemrxJViHoTCUbo6FUUHs-mvnf4llDnsFTulSktxn7kKcFIni9kirHTH-l4G680ricrO1HuBdE0mba_Q5o_8rEmG9flKAc-Tkv0BUNNzeYCY-tSpOscPRX_FF0gAmkLiJwlTvadD4rgkLFb6vv7PUg_GisPqasQ9PWT27DZC1q4t-0Rp2yHXs0vJ0jLPT8Eu6LYFhGcmUImsYkcpkz5eEbwukYALGqhMtJocHklojJ0yXcWqv-"/><a class="hidden lg:inline-flex items-center px-space-md py-space-xs rounded-full bg-secondary-container hover:bg-secondary-container/90 text-on-secondary-container font-label-md text-label-md transition-colors" data-path="masuk" href="registrasi.php">Masuk / Daftar</a></div></div></div></header><main class="w-full pt-20 bg-surface min-h-[calc(100vh-20rem)]"><div class="flex flex-col w-full">
<!-- Immersive Hero Section Bleeding Under App Header -->
<section class="relative w-full -mt-20 overflow-hidden bg-surface-container-lowest">
<!-- Atmospheric Visual Layer -->
<div class="absolute inset-0 z-0">
<div class="w-full h-full bg-cover bg-center opacity-40" data-alt="Epic panoramic view of Mount Bromo crater and caldera during dawn in East Java, moody navy blue sky with glowing coral pink and magenta sunrise rays on rolling morning fog, high contrast, cinematic atmosphere, 8k wallpaper" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDVSlVCxaVt0dOBRpGUbj71ClfnLJl3E6z3rbvUeKWK2Nso9HMp0S17eN3TJmi5j7WkTOY3l1DbrbIYl7mFtZ533BD3oUGjYTuD9cqJXmB4Yd9Wnd9ROjOqhlSuyhMxBoGfF8XN3H5eqCj5cKo8p0ObIVCLPH4cZxrhqtphSBpAJEqL4Ufsoak29Uhu3ev393MjCLYrMTmlCqMYr515rB-t4EnK36KHp_9LDp5241H3iWu6rEGBBzM3')">
</div>
<div class="absolute inset-0 bg-gradient-to-b from-surface/80 via-surface/60 to-surface"></div>
<div class="absolute -top-32 right-10 w-96 h-96 rounded-full bg-secondary-container/20 blur-3xl pointer-events-none"></div>
<div class="absolute bottom-10 left-10 w-80 h-80 rounded-full bg-on-tertiary-container/15 blur-3xl pointer-events-none"></div>
</div>
<!-- Hero Content Container -->
<div class="relative z-10 max-w-[1280px] mx-auto px-gutter pt-36 pb-20 flex flex-col items-center">
<!-- High Altitude Pill -->
<div class="inline-flex items-center gap-space-xs px-space-md py-1.5 rounded-full bg-surface-container-high/80 backdrop-blur-md shadow-sm mb-space-lg">
<span class="w-2 h-2 rounded-full bg-secondary animate-ping"></span>
<span class="font-label-md text-label-md text-secondary">Eksplorasi Dataran Tinggi Jawa Timur Terpercaya</span>
<span class="material-symbols-outlined text-secondary text-sm">terrain</span>
</div>
<!-- Main Headline -->
<h1 id="hero-title" class="font-display-hero text-display-hero text-center text-on-surface max-w-4xl tracking-tight mb-space-md">
        Jelajahi Pesona <span class="text-transparent bg-clip-text bg-gradient-to-r from-secondary to-primary-fixed">Malang Raya</span> &amp; Bromo Bersama MalangVenture
      </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant text-center max-w-2xl mb-space-xl">
        Sewa mobil lepas kunci atau dengan sopir berpengalaman, serta paket trip Bromo Sunrise, Tumpak Sewu, dan Batu terlengkap dengan harga transparan.
      </p>
<!-- Search & Filter Card Widget -->
<div class="w-full max-w-4xl bg-primary-container/80 backdrop-blur-xl rounded-xl p-space-md shadow-2xl">
<!-- Interactive Tabs -->
<div class="flex items-center gap-space-sm mb-space-md p-1 bg-surface-container-lowest/80 rounded-lg max-w-xs">
<button class="flex-1 py-space-xs px-space-sm rounded-md font-label-md text-label-md text-on-secondary transition-all bg-secondary text-on-secondary shadow-sm flex items-center justify-center gap-1.5" id="tab-tour" onclick="switchHeroTab('tour')">
<span class="material-symbols-outlined text-sm">explore</span>
            Paket Wisata
          </button>
<button class="flex-1 py-space-xs px-space-sm rounded-md font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all flex items-center justify-center gap-1.5" id="tab-rental" onclick="switchHeroTab('rental')">
<span class="material-symbols-outlined text-sm">directions_car</span>
            Rental Mobil
          </button>
</div>
<!-- Form Panels -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-space-md" id="panel-tour">
<div class="flex flex-col gap-1 bg-surface-container-low p-space-sm rounded-lg">
<label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-secondary">pin_drop</span> Destinasi Wisata
            </label>
<select class="bg-transparent font-title-md text-title-md text-on-surface focus:outline-none cursor-pointer">
<option class="bg-surface-container" value="bromo">Bromo Sunrise Jeep</option>
<option class="bg-surface-container" value="tumpak-sewu">Air Terjun Tumpak Sewu</option>
<option class="bg-surface-container" value="batu">Kota Batu Highland</option>
<option class="bg-surface-container" value="pantai">Pantai Malang Selatan</option>
</select>
</div>
<div class="flex flex-col gap-1 bg-surface-container-low p-space-sm rounded-lg">
<label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-secondary">calendar_today</span> Tanggal Tour
            </label>
<input class="bg-transparent font-title-md text-title-md text-on-surface focus:outline-none cursor-pointer" type="date" value="2025-05-15"/>
</div>
<div class="flex flex-col gap-1 bg-surface-container-low p-space-sm rounded-lg">
<label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-secondary">group</span> Jumlah Peserta
            </label>
<select class="bg-transparent font-title-md text-title-md text-on-surface focus:outline-none cursor-pointer">
<option class="bg-surface-container">2 Orang (Private)</option>
<option class="bg-surface-container" selected="">4 - 6 Orang (Jeep 1 Unit)</option>
<option class="bg-surface-container">7 - 12 Orang (Family/Grup)</option>
<option class="bg-surface-container">&gt; 12 Orang (Rombongan)</option>
</select>
</div>
<div class="flex items-end">
<button id="btn-cari-tour" type="button" class="w-full h-[54px] rounded-lg bg-on-tertiary-container hover:bg-on-tertiary-container/90 text-on-surface font-title-md text-title-md shadow-lg transition-transform active:scale-95 flex items-center justify-center gap-space-xs">
<span class="material-symbols-outlined">search</span>
              Cari Sekarang
            </button>
</div>
</div>
<div class="hidden grid-cols-1 md:grid-cols-4 gap-space-md" id="panel-rental">
<div class="flex flex-col gap-1 bg-surface-container-low p-space-sm rounded-lg">
<label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-secondary">location_on</span> Lokasi Antar/Jemput
            </label>
<select class="bg-transparent font-title-md text-title-md text-on-surface focus:outline-none cursor-pointer">
<option class="bg-surface-container">Stasiun Kota Malang (ML)</option>
<option class="bg-surface-container">Bandara Abdulrachman Saleh</option>
<option class="bg-surface-container">Kota Batu Area</option>
<option class="bg-surface-container">Hotel/Alamat Khusus</option>
</select>
</div>
<div class="flex flex-col gap-1 bg-surface-container-low p-space-sm rounded-lg">
<label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-secondary">date_range</span> Tanggal Sewa
            </label>
<input class="bg-transparent font-title-md text-title-md text-on-surface focus:outline-none cursor-pointer" type="date" value="2025-05-16"/>
</div>
<div class="flex flex-col gap-1 bg-surface-container-low p-space-sm rounded-lg">
<label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-secondary">commute</span> Tipe Kendaraan
            </label>
<select class="bg-transparent font-title-md text-title-md text-on-surface focus:outline-none cursor-pointer">
<option class="bg-surface-container">Semua Tipe Kendaraan</option>
<option class="bg-surface-container">MPV (Avanza, Xpander)</option>
<option class="bg-surface-container">SUV Premium (Innova, Fortuner)</option>
<option class="bg-surface-container">Minibus (HiAce 14-Seat)</option>
</select>
</div>
<div class="flex items-end">
<button id="btn-cek-armada" type="button" class="w-full h-[54px] rounded-lg bg-on-tertiary-container hover:bg-on-tertiary-container/90 text-on-surface font-title-md text-title-md shadow-lg transition-transform active:scale-95 flex items-center justify-center gap-space-xs">
<span class="material-symbols-outlined">search</span>
              Cek Armada
            </button>
</div>
</div>
</div>
<!-- Trust Metrics Bar -->
<div class="w-full max-w-4xl mt-space-lg grid grid-cols-2 md:grid-cols-4 gap-space-md">
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-low/60 backdrop-blur-sm">
<div class="w-10 h-10 rounded-full bg-secondary-container/40 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<div>
<div class="font-title-md text-title-md text-on-surface font-bold">4.9 / 5.0</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">Rating Wisatawan</div>
</div>
</div>
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-low/60 backdrop-blur-sm">
<div class="w-10 h-10 rounded-full bg-secondary-container/40 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-xl">garage</span>
</div>
<div>
<div class="font-title-md text-title-md text-on-surface font-bold">100+ Armada</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">Terawat &amp; Prima</div>
</div>
</div>
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-low/60 backdrop-blur-sm">
<div class="w-10 h-10 rounded-full bg-secondary-container/40 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-xl">verified</span>
</div>
<div>
<div class="font-title-md text-title-md text-on-surface font-bold">Official Tour</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">Operator Malang</div>
</div>
</div>
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-low/60 backdrop-blur-sm">
<div class="w-10 h-10 rounded-full bg-secondary-container/40 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-xl">support_agent</span>
</div>
<div>
<div class="font-title-md text-title-md text-on-surface font-bold">Layanan 24/7</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">CS Siaga Penuh</div>
</div>
</div>
</div>
</div>
</section>
<!-- Section: Paket Wisata Favorit -->
<section id="paket-wisata" class="w-full py-space-xl bg-surface scroll-mt-24">
<div class="max-w-[1280px] mx-auto px-gutter">
<!-- Section Header with Typographic Contrast -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div>
<div class="font-label-md text-label-md text-secondary tracking-widest uppercase mb-1">Eksplorasi Ikonik</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Paket Wisata Favorit</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Perjalanan eksklusif dengan rute terencana, pemandu berlisensi, dan dokumentasi menawan.</p>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary hover:text-primary transition-colors" href="formpemesanan.php">
          Lihat Semua Paket Wisata
          <span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
<!-- 3-Column Tour Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<!-- Tour Card 1: Bromo -->
<div class="group flex flex-col rounded-xl overflow-hidden bg-primary-container shadow-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
<div class="relative h-60 w-full overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Four-wheel drive retro Toyota Land Cruiser FJ40 parked on the sea of sand in front of Mount Bromo crater at golden sunrise, volcanic mist glowing under coral sun, authentic adventure travel vibe" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDonWbpHLom4K7FhgcoLhLA7NhNh0o4i5DgY0dR6FCHU9ch0LRcQwDZF9CIvlr7ndgO2sNxOEqy02VB4HLRRlGUM9OR7KXJ_xR4n5t-L2ZW0aCs_fPH0qnmcQeTfdQe0iLC1neH7T2GlXJoOdoHlHAMwzVz9e3xYwkKSMK0y2QlSaiXgIYq-LX458_FkE88hqhacHer0bT-GEuyI5ilLqcscZsN30HS_TVk3ZhgA9kQKYRlN-Ty7qBm"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container via-transparent to-black/30"></div>
<div class="absolute top-space-sm left-space-sm px-space-sm py-1 rounded-full bg-on-tertiary-container text-on-surface font-label-sm text-label-sm flex items-center gap-1 shadow-md">
<span class="material-symbols-outlined text-xs">local_fire_department</span>
              Paling Populer
            </div>
<div class="absolute top-space-sm right-space-sm px-space-sm py-1 rounded-full bg-surface-container-lowest/80 backdrop-blur-md text-on-surface font-label-sm text-label-sm">
              12 Jam (Midnight)
            </div>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-secondary font-label-sm text-label-sm mb-1">
<span class="material-symbols-outlined text-xs">location_on</span>
                Bromo Tengger Semeru
              </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">
                Bromo Midnight Sunrise Adventure
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Eksplorasi kawah legendaris, matahari terbit di Penanjakan, lautan pasir, dan savana Teletubbies via Jeep 4x4.
              </p>
<!-- Inclusions tags -->
<div class="flex flex-wrap gap-1.5 mb-space-lg">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Jeep 4x4 Khusus</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Tiket Masuk TNBTS</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Kawah Bromo</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Bukit Teletubbies</span>
</div>
</div>
<div class="pt-space-md mt-auto flex items-center justify-between bg-surface-container-lowest/50 p-space-sm rounded-lg">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">Mulai dari</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">Rp 350.000</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">/ pax</span>
</div>
<a href="formpemesanan.php?package=bromo" class="inline-flex px-space-md py-space-xs rounded-lg bg-on-tertiary-container hover:bg-on-tertiary-container/90 text-on-surface font-title-md text-title-md transition-all shadow-md">
                Pesan Sekarang
              </a>
</div>
</div>
</div>
<!-- Tour Card 2: Tumpak Sewu -->
<div class="group flex flex-col rounded-xl overflow-hidden bg-primary-container shadow-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
<div class="relative h-60 w-full overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Spectacular tiered circular waterfall of Tumpak Sewu viewed from above in East Java, lush tropical green vegetation, dramatic ravine mist, crystal blue water, morning sunlight filtered through rainforest canopy" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB4hDQhiP-NJcc_0nyRaf_XxwivYNz41vfj6hKYJeynRG1hnYExdApc534AFvPoeKIIJLBZcAw4fz-j1Za48jrz3E8Y1QVJMMRl9F-2_P3WjzbEyGveiJ7rizH7inr-T4ByrfQ87whhbNHq3QVjGlC_LJ-X8hUsfJCyvBTo5jxuVSHsSK4Ndrub7Y3Co1b3mU3uwxAS0LmVZ8d1SgUCWMop2UfCKJPWZYTPSwYGHpsSxek9FbQQ4hYN"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container via-transparent to-black/30"></div>
<div class="absolute top-space-sm left-space-sm px-space-sm py-1 rounded-full bg-secondary-container text-on-secondary font-label-sm text-label-sm flex items-center gap-1 shadow-md">
<span class="material-symbols-outlined text-xs">water_drop</span>
              Wisata Alam
            </div>
<div class="absolute top-space-sm right-space-sm px-space-sm py-1 rounded-full bg-surface-container-lowest/80 backdrop-blur-md text-on-surface font-label-sm text-label-sm">
              1 Hari Penuh
            </div>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-secondary font-label-sm text-label-sm mb-1">
<span class="material-symbols-outlined text-xs">location_on</span>
                Pronojiwo, Lumajang - Malang
              </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">
                Explore Tumpak Sewu &amp; Goa Tetes
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Sensasi 'Niagara'-nya Indonesia dengan petualangan trekking dasar lembah dan keajaiban formasi stalaktit Goa Tetes.
              </p>
<!-- Inclusions tags -->
<div class="flex flex-wrap gap-1.5 mb-space-lg">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Guide Lokal Trekking</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Safety Helmet &amp; Gear</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Air Mineral &amp; P3K</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Tiket Masuk All-in</span>
</div>
</div>
<div class="pt-space-md mt-auto flex items-center justify-between bg-surface-container-lowest/50 p-space-sm rounded-lg">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">Mulai dari</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">Rp 450.000</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">/ pax</span>
</div>
<a href="formpemesanan.php?package=tumpak-sewu" class="inline-flex px-space-md py-space-xs rounded-lg bg-on-tertiary-container hover:bg-on-tertiary-container/90 text-on-surface font-title-md text-title-md transition-all shadow-md">
                Pesan Sekarang
              </a>
</div>
</div>
</div>
<!-- Tour Card 3: Batu Highland -->
<div class="group flex flex-col rounded-xl overflow-hidden bg-primary-container shadow-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
<div class="relative h-60 w-full overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Modern family enjoying a theme park scenic overlook in Kota Batu highland against mountains at sunset, cool mountain breeze, vivid evening lighting, amusement park architecture" src="https://lh3.googleusercontent.com/aida-public/AB6AXuArZDqGefFrFfipKgoxKPktOHO0eNHiy4i_PGHcOXL4MjGOU9klCnvuElJAHh90u7U6SibHl4HtvmDu5a5YMXjrbdmaPElYnG9knFi-Z32vn7pqOZpYJGVA-3QN4anDbTY-OfsA1pwCMLQIr4lzxn22S4NVy8CuW4imeKq3_GO5MMfjx19BFvZweD-asnc12ZbsCUJXFyFXhsx0MO-t8eet2Go9OKZLgyV9aOteBtLYXsRcvCe1_OiB"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container via-transparent to-black/30"></div>
<div class="absolute top-space-sm left-space-sm px-space-sm py-1 rounded-full bg-surface-container-high text-secondary font-label-sm text-label-sm flex items-center gap-1 shadow-md">
<span class="material-symbols-outlined text-xs">family_restroom</span>
              Ramah Keluarga
            </div>
<div class="absolute top-space-sm right-space-sm px-space-sm py-1 rounded-full bg-surface-container-lowest/80 backdrop-blur-md text-on-surface font-label-sm text-label-sm">
              10 Jam Fleksibel
            </div>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-secondary font-label-sm text-label-sm mb-1">
<span class="material-symbols-outlined text-xs">location_on</span>
                Kota Wisata Batu
              </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">
                Family Trip Kota Batu (Jatim Park 3 + Angkut)
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Wisata edukasi dan rekreasi terfavorit keluarga melintasi Dino Park dan Museum Angkut kelas dunia dengan mobil sejuk.
              </p>
<!-- Inclusions tags -->
<div class="flex flex-wrap gap-1.5 mb-space-lg">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Tiket Terusan Jatim Park</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Antar Jemput Hotel</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Driver Ramah Anak</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Bebas Parkir &amp; Tol</span>
</div>
</div>
<div class="pt-space-md mt-auto flex items-center justify-between bg-surface-container-lowest/50 p-space-sm rounded-lg">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">Mulai dari</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">Rp 275.000</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">/ pax</span>
</div>
<a href="formpemesanan.php?package=batu" class="inline-flex px-space-md py-space-xs rounded-lg bg-on-tertiary-container hover:bg-on-tertiary-container/90 text-on-surface font-title-md text-title-md transition-all shadow-md">
                Pesan Sekarang
              </a>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Section: Pilihan Rental Mobil Terlaris -->
<section id="rental-mobil" class="w-full py-space-xl bg-surface-container-lowest scroll-mt-24">
<div class="max-w-[1280px] mx-auto px-gutter">
<!-- Section Title & Category Filter Chips -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div>
<div class="font-label-md text-label-md text-secondary tracking-widest uppercase mb-1">Armada Bersih &amp; Siap Jalan</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Pilihan Rental Mobil Terlaris</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Kenyamanan mobilitas dengan opsi lepas kunci atau sopir lokal yang hafal rute pegunungan.</p>
</div>
<!-- Filter Chips -->
<div class="flex items-center gap-space-xs overflow-x-auto pb-2 md:pb-0">
<button class="px-space-md py-1.5 rounded-full bg-secondary text-on-secondary font-label-md text-label-md whitespace-nowrap shadow-sm">
            Semua Armada
          </button>
<button class="px-space-md py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap transition-colors">
            MPV Keluarga
          </button>
<button class="px-space-md py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap transition-colors">
            SUV Tangguh
          </button>
<button class="px-space-md py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap transition-colors">
            Minibus Rombongan
          </button>
</div>
</div>
<!-- Cars Showcase Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<!-- Car 1: Avanza -->
<div class="flex flex-col rounded-xl overflow-hidden bg-primary-container shadow-xl">
<div class="relative h-52 w-full overflow-hidden bg-surface-container-high/40 flex items-center justify-center p-space-md">
<img class="w-full h-full object-contain" data-alt="Modern metallic gray Toyota Avanza 2023 MPV car studio dynamic side angle, clean reflective dark navy backdrop, high automotive commercial photography quality" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAS7qXvehGgYxLNBlrnJ4hDwMsMhSib_PdNfkRDtXXMAa0RfJ1MF1MVCsnOJ9tzredW83wmOYc-aqcXwYJoXCeuOgCf3PBS3Pha1JbhZLni4b5xfurtBOZlfr5y7FvWSWgNcr01B2lrT_DaLxdhrEypyduVb-4-IL7upZeXeAvUzCLt-cBV1H4Cm5GskMXwwua3DlnuldVGTFqIgQG80_87_haL48wMWLIpXZM70z6GU2nQ1588GzIa"/>
<span class="absolute top-space-sm left-space-sm px-space-sm py-1 rounded bg-surface-container-low text-secondary font-label-sm text-label-sm font-semibold">
              Tahun 2023
            </span>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">
                All New Avanza 2023
              </h3>
<!-- Vehicle Spec Chips -->
<div class="grid grid-cols-3 gap-2 mb-space-md py-space-sm border-t border-b border-surface-container-high/60">
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base text-secondary">airline_seat_recline_normal</span>
<span>7 Kursi</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base text-secondary">settings</span>
<span>Manual/Matic</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base text-secondary">ac_unit</span>
<span>Double AC</span>
</div>
</div>
<!-- Dual Rate Structure -->
<div class="space-y-space-xs mb-space-md">
<div class="flex justify-between items-center text-body-sm font-body-sm">
<span class="text-on-surface-variant">Lepas Kunci (24 Jam)</span>
<span class="font-title-md text-title-md text-on-surface font-bold">Rp 350.000<span class="text-xs text-on-surface-variant font-normal">/hari</span></span>
</div>
<div class="flex justify-between items-center text-body-sm font-body-sm">
<span class="text-on-surface-variant">Dengan Driver (12 Jam)</span>
<span class="font-title-md text-title-md text-secondary font-bold">Rp 500.000<span class="text-xs text-on-surface-variant font-normal">/hari</span></span>
</div>
</div>
</div>
<a href="rentalmobil.php?vehicle=avanza" class="w-full py-space-xs rounded-lg bg-on-tertiary-container hover:bg-on-tertiary-container/90 text-on-surface font-title-md text-title-md transition-all shadow-md flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-sm">key</span>
              Sewa Mobil
            </a>
</div>
</div>
<!-- Car 2: Innova Reborn -->
<div class="flex flex-col rounded-xl overflow-hidden bg-primary-container shadow-xl">
<div class="relative h-52 w-full overflow-hidden bg-surface-container-high/40 flex items-center justify-center p-space-md">
<img class="w-full h-full object-contain" data-alt="Elegant pearl white Toyota Innova Reborn diesel MPV car front three-quarter view, high-end studio lighting on dark blue floor, prestigious automotive aesthetic" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDviz2ZqZtYXFneumB5GMBoRwEgZsKq5_cl8g9-7JjZ1lk_R3iVkO_MgAn-Yf4FYj8LqocpxE6ymGsenGNn_j1fLqzRK9FlROw4OXzKX_vizsJgLPF-PdmXWQtYmCg72Fdh00hMB9fDkFpIGLW9JYIOdWsoZLahzdHHRxuyM_PDxbuQKX1RElXtZYrAyDDB3W5Hdc045PEn5v9l-IPltzt40ntN_aMRjyRns2bVfxj8HqgPorxi0ypk"/>
<span class="absolute top-space-sm left-space-sm px-space-sm py-1 rounded bg-secondary-container text-on-secondary font-label-sm text-label-sm font-semibold">
              Kenyamanan Eksekutif
            </span>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">
                Toyota Innova Reborn
              </h3>
<!-- Vehicle Spec Chips -->
<div class="grid grid-cols-3 gap-2 mb-space-md py-space-sm border-t border-b border-surface-container-high/60">
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base text-secondary">airline_seat_recline_normal</span>
<span>7 Kursi</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base text-secondary">settings</span>
<span>Automatic</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base text-secondary">local_gas_station</span>
<span>Diesel Irit</span>
</div>
</div>
<!-- Rate Structure -->
<div class="space-y-space-xs mb-space-md">
<div class="flex justify-between items-center text-body-sm font-body-sm">
<span class="text-on-surface-variant">Layanan Sopir + Mobil</span>
<span class="font-title-md text-title-md text-on-surface font-bold">Rp 650.000<span class="text-xs text-on-surface-variant font-normal">/hari</span></span>
</div>
<div class="flex justify-between items-center text-body-sm font-body-sm">
<span class="text-on-surface-variant">Driver + BBM All-in</span>
<span class="font-title-md text-title-md text-secondary font-bold">Rp 800.000<span class="text-xs text-on-surface-variant font-normal">/hari</span></span>
</div>
</div>
</div>
<a href="rentalmobil.php?vehicle=innova" class="w-full py-space-xs rounded-lg bg-on-tertiary-container hover:bg-on-tertiary-container/90 text-on-surface font-title-md text-title-md transition-all shadow-md flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-sm">key</span>
              Sewa Mobil
            </a>
</div>
</div>
<!-- Car 3: HiAce Commuter -->
<div class="flex flex-col rounded-xl overflow-hidden bg-primary-container shadow-xl">
<div class="relative h-52 w-full overflow-hidden bg-surface-container-high/40 flex items-center justify-center p-space-md">
<img class="w-full h-full object-contain" data-alt="Silver Toyota HiAce Commuter 14-passenger van parked cleanly, high end corporate tour van, crisp headlights, premium tourist bus vibe on midnight navy surface" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBJk908_1EYqZ4hAOA5w9v4GG0tC_m6izy8p_rG98gYm1Vu2QqOM8xq0_ewQn_-nz6x7GhAk7zuqkF-Uu2-orGUTcHivVHcJyV1uWV2qZoHAnvjqu-BDsMCRZLtZhEfS85wHPFlI5wV5dWyKFAexZyQp8FPuq5lQyUmG4BGVHs9JaqGAUsLaOpzu_t7Ve_y-VUgKTkCK0mXHScSa-ovi56vlG3eOsuapX9xsXollREb0oqaB20xOEkY"/>
<span class="absolute top-space-sm left-space-sm px-space-sm py-1 rounded bg-surface-container-low text-secondary font-label-sm text-label-sm font-semibold">
              Grup &amp; Rombongan
            </span>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">
                Toyota HiAce Commuter 14-Seat
              </h3>
<!-- Vehicle Spec Chips -->
<div class="grid grid-cols-3 gap-2 mb-space-md py-space-sm border-t border-b border-surface-container-high/60">
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base text-secondary">groups</span>
<span>14 Kursi</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base text-secondary">ac_unit</span>
<span>Ducting AC</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base text-secondary">luggage</span>
<span>Bagasi Luas</span>
</div>
</div>
<!-- Rate Structure -->
<div class="space-y-space-xs mb-space-md">
<div class="flex justify-between items-center text-body-sm font-body-sm">
<span class="text-on-surface-variant">Include Driver Profesional</span>
<span class="font-title-md text-title-md text-on-surface font-bold">Rp 1.100.000<span class="text-xs text-on-surface-variant font-normal">/hari</span></span>
</div>
<div class="flex justify-between items-center text-body-sm font-body-sm">
<span class="text-on-surface-variant">Full All-in (BBM + Parkir)</span>
<span class="font-title-md text-title-md text-secondary font-bold">Rp 1.350.000<span class="text-xs text-on-surface-variant font-normal">/hari</span></span>
</div>
</div>
</div>
<a href="rentalmobil.php?vehicle=hiace" class="w-full py-space-xs rounded-lg bg-on-tertiary-container hover:bg-on-tertiary-container/90 text-on-surface font-title-md text-title-md transition-all shadow-md flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-sm">key</span>
              Sewa Mobil
            </a>
</div>
</div>
</div>
</div>
</section>
<!-- Section: Mengapa Memilih MalangVenture? (Bento Pillars) -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-[1280px] mx-auto px-gutter">
<div class="text-center max-w-2xl mx-auto mb-space-xl">
<div class="font-label-md text-label-md text-secondary tracking-widest uppercase mb-1">Standar Layanan Unggul</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Mengapa Memilih MalangVenture?</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Dedikasi kami menghadirkan pengalaman transit dan wisata tanpa cemas dengan standar operasional ketat.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-4 gap-space-lg">
<!-- Pillar 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-lg flex flex-col items-start hover:bg-surface-container transition-colors">
<div class="w-14 h-14 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-3xl">sanitizer</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">Unit Bersih &amp; Terawat</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Setiap unit mobil disanitasi menyeluruh dan menjalani servis rutin di bengkel resmi sebelum diserahkan ke pelanggan.
          </p>
</div>
<!-- Pillar 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-lg flex flex-col items-start hover:bg-surface-container transition-colors">
<div class="w-14 h-14 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-3xl">badge</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">Driver Berpengalaman</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Sopir lokal berlisensi, berseragam rapi, menguasai medan curam Bromo &amp; Batu, serta merangkap pemandu ramah.
          </p>
</div>
<!-- Pillar 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-lg flex flex-col items-start hover:bg-surface-container transition-colors">
<div class="w-14 h-14 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-3xl">schedule</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">Garansi Tepat Waktu</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Penjemputan stasiun &amp; bandara terjamin bebas molor dengan konfirmasi driver H-1 perjalanan Anda.
          </p>
</div>
<!-- Pillar 4 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-lg flex flex-col items-start hover:bg-surface-container transition-colors">
<div class="w-14 h-14 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-3xl">lock_clock</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">Pembayaran Aman &amp; Instan</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Mendukung QRIS, Virtual Account, kartu kredit, dan invoice digital otomatis dengan jaminan tanpa biaya tersembunyi.
          </p>
</div>
</div>
</div>
</section>
<!-- Section: Testimonial Ulasan Wisatawan Nyata -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-[1280px] mx-auto px-gutter">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div>
<div class="font-label-md text-label-md text-secondary tracking-widest uppercase mb-1">Kepuasan Pelanggan</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Ulasan Wisatawan Nyata</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Ribuan wisatawan telah mempercayakan liburan mereka di Malang bersama kami.</p>
</div>
<div class="flex items-center gap-space-sm">
<div class="flex text-amber-400">
<span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold">4.9/5</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">(1,420+ Review)</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<!-- Review 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-lg flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-amber-400 mb-space-sm">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface italic mb-space-md">
              "Trip Bromo Midnight bareng MalangVenture luar biasa memuaskan! Driver jeep sangat lincah, ngerti spot sunrise yang sepi tapi pemandangannya paling cakep. Anak-anak dan orang tua senang banget."
            </p>
</div>
<div class="flex items-center gap-space-sm pt-space-sm border-t border-surface-container-high/60">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center font-bold text-on-secondary">
              AS
            </div>
<div>
<div class="font-title-md text-title-md text-on-surface font-semibold">Anindya S.</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">Keluarga dari Jakarta • Paket Bromo Midnight</div>
</div>
</div>
</div>
<!-- Review 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-lg flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-amber-400 mb-space-sm">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface italic mb-space-md">
              "Sewa Innova Reborn 3 hari di Malang-Batu. Unitnya wangi, AC dingin banget, dan Mas Sopirnya sopan sekali. Ngebantu banget cari tempat makan rawon legendaris yang enak dan gak jebakan turis."
            </p>
</div>
<div class="flex items-center gap-space-sm pt-space-sm border-t border-surface-container-high/60">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center font-bold text-on-secondary">
              BW
            </div>
<div>
<div class="font-title-md text-title-md text-on-surface font-semibold">Bambang Wijaya</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">Solo Traveler dari Surabaya • Rental Innova Reborn</div>
</div>
</div>
</div>
<!-- Review 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-lg flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-amber-400 mb-space-sm">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface italic mb-space-md">
              "Tour Tumpak Sewu-nya mantap parah! Guide lokalnya sigap banget waktu kita lewat tangga curam, helm safety lengkap disediakan. Pelayanan CS di WhatsApp responsif bahkan malam-malam."
            </p>
</div>
<div class="flex items-center gap-space-sm pt-space-sm border-t border-surface-container-high/60">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center font-bold text-on-secondary">
              FK
            </div>
<div>
<div class="font-title-md text-title-md text-on-surface font-semibold">Fiona Kusuma</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">Rombongan dari Bandung • Trip Tumpak Sewu</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Interactive Script for Tab Switching -->
<script>
    function switchHeroTab(type) {
      const tourTab = document.getElementById('tab-tour');
      const rentalTab = document.getElementById('tab-rental');
      const tourPanel = document.getElementById('panel-tour');
      const rentalPanel = document.getElementById('panel-rental');

      if (type === 'tour') {
        tourTab.className = "flex-1 py-space-xs px-space-sm rounded-md font-label-md text-label-md text-on-secondary transition-all bg-secondary shadow-sm flex items-center justify-center gap-1.5";
        rentalTab.className = "flex-1 py-space-xs px-space-sm rounded-md font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all flex items-center justify-center gap-1.5";
        tourPanel.classList.remove('hidden');
        tourPanel.classList.add('grid');
        rentalPanel.classList.add('hidden');
        rentalPanel.classList.remove('grid');
      } else {
        rentalTab.className = "flex-1 py-space-xs px-space-sm rounded-md font-label-md text-label-md text-on-secondary transition-all bg-secondary shadow-sm flex items-center justify-center gap-1.5";
        tourTab.className = "flex-1 py-space-xs px-space-sm rounded-md font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all flex items-center justify-center gap-1.5";
        rentalPanel.classList.remove('hidden');
        rentalPanel.classList.add('grid');
        tourPanel.classList.add('hidden');
        tourPanel.classList.remove('grid');
      }
    }
  </script>
<script src="js/index.js"></script>
</div><div id="toast-container" aria-live="polite" aria-atomic="true"></div></main><footer class="w-full bg-surface-container-lowest mt-space-xl"><div class="max-w-[1280px] mx-auto px-gutter py-space-xl"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-lg mb-space-xl"><div><div class="flex items-center gap-space-sm mb-space-md"><img alt="MalangVenture Logo" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1VbLYPxEpqeoCN8xu4ZhCG1xDmq9T-zQhmarh6XqDMI-qyBYcej-TgP3-6AvY7GHPHWJ5piDV4a8BmAzDnTuPgdtJL1vyJC3aQjU97mwJSGw0MOFPdvnyn7PcE6Y-bsKGxqVWw20LOrtFGN-3K2AEPAEAhu0AMwPYbqZ9wFGDOVoTSPX-IKEGZRM0ejjsM6ggSkNYW1HXnFFMd7m0JCW-X4nLgN3ZLOVOCLesEkrQGpq0I2keXOOAPkIko"/><span class="font-headline-sm text-headline-sm text-on-surface font-bold">Malang<span class="text-secondary">Venture</span></span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Platform eksplorasi premium &amp; rental armada terpercaya untuk wilayah Malang Raya, Bromo, dan sekitarnya di Jawa Timur.</p></div><div><h4 class="font-title-md text-title-md text-on-surface mb-space-md">Layanan</h4><ul class="space-y-space-sm"><li class="font-body-sm text-body-sm text-on-surface-variant">Sewa Jeep Bromo Sunrise</li><li class="font-body-sm text-body-sm text-on-surface-variant">Rental Mobil Lepas Kunci</li><li class="font-body-sm text-body-sm text-on-surface-variant">Private Driver &amp; Guide</li><li class="font-body-sm text-body-sm text-on-surface-variant">Tour Batu Highland</li></ul></div><div><h4 class="font-title-md text-title-md text-on-surface mb-space-md">Kantor Operasional</h4><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Jl. Ijen No. 42, Klojen, Kota Malang, Jawa Timur 65115</p><p class="font-body-sm text-body-sm text-on-surface-variant">Buka setiap hari: 06.00 - 23.00 WIB</p></div><div><h4 class="font-title-md text-title-md text-on-surface mb-space-md">Hubungi Kami</h4><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-xs">WhatsApp Hotline: +62 812-3456-7890</p><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Email: info@malangventure.id</p><div class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container font-label-sm text-label-sm text-secondary"><span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>Layanan 24 Jam Siaga</div></div></div><div class="pt-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md"><p class="font-body-sm text-body-sm text-on-surface-variant">© 2025 MalangVenture Indonesia. Hak Cipta Dilindungi.</p><p class="font-label-sm text-label-sm text-on-surface-variant">Eksplorasi Dataran Tinggi Jawa Timur Nyaman &amp; Terpercaya</p></div></div></footer></body></html>