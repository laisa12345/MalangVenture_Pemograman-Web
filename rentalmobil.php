<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
?>
<!DOCTYPE html><html class="dark" lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>MalangVenture - Indonesian Tour &amp; Car Rental</title><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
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
</head><?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/koneksi.php';
$vehicles = [];
$result = $koneksi->query("SELECT * FROM vehicles WHERE vehicle_status='available' ORDER BY vehicle_id DESC");
if ($result) $vehicles = $result->fetch_all(MYSQLI_ASSOC);
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
$selectedVehicleKey = strtolower(trim($_GET['vehicle'] ?? ''));
$selectedVehicleId = filter_input(INPUT_GET, 'vehicle_id', FILTER_VALIDATE_INT);
$vehicleImageByKey = [
 'avanza' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAS7qXvehGgYxLNBlrnJ4hDwMsMhSib_PdNfkRDtXXMAa0RfJ1MF1MVCsnOJ9tzredW83wmOYc-aqcXwYJoXCeuOgCf3PBS3Pha1JbhZLni4b5xfurtBOZlfr5y7FvWSWgNcr01B2lrT_DaLxdhrEypyduVb-4-IL7upZeXeAvUzCLt-cBV1H4Cm5GskMXwwua3DlnuldVGTFqIgQG80_87_haL48wMWLIpXZM70z6GU2nQ1588GzIa',
 'innova' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDviz2ZqZtYXFneumB5GMBoRwEgZsKq5_cl8g9-7JjZ1lk_R3iVkO_MgAn-Yf4FYj8LqocpxE6ymGsenGNn_j1fLqzRK9FlROw4OXzKX_vizsJgLPF-PdmXWQtYmCg72Fdh00hMB9fDkFpIGLW9JYIOdWsoZLahzdHHRxuyM_PDxbuQKX1RElXtZYrAyDDB3W5Hdc045PEn5v9l-IPltzt40ntN_aMRjyRns2bVfxj8HqgPorxi0ypk',
 'hiace' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBJk908_1EYqZ4hAOA5w9v4GG0tC_m6izy8p_rG98gYm1Vu2QqOM8xq0_ewQn_-nz6x7GhAk7zuqkF-Uu2-orGUTcHivVHcJyV1uWV2qZoHAnvjqu-BDsMCRZLtZhEfS85wHPFlI5wV5dWyKFAexZyQp8FPuq5lQyUmG4BGVHs9JaqGAUsLaOpzu_t7Ve_y-VUgKTkCK0mXHScSa-ovi56vlG3eOsuapX9xsXollREb0oqaB20xOEkY'
];
function vehicle_image($name, $images) { $n=strtolower($name); if (str_contains($n,'avanza')) return $images['avanza']; if (str_contains($n,'innova') || str_contains($n,'xpander')) return $images['innova']; if (str_contains($n,'hiace')) return $images['hiace']; return $images['avanza']; }
if ($selectedVehicleId || $selectedVehicleKey) {
  $vehicles = array_values(array_filter($vehicles, function($v) use ($selectedVehicleId,$selectedVehicleKey) {
    $n = strtolower($v['vehicle_name'].' '.$v['brand']);
    if ($selectedVehicleId) return (int)$v['vehicle_id'] === $selectedVehicleId;
    if ($selectedVehicleKey === 'avanza') return str_contains($n,'avanza');
    if ($selectedVehicleKey === 'innova') return str_contains($n,'innova') || str_contains($n,'xpander');
    if ($selectedVehicleKey === 'hiace') return str_contains($n,'hiace');
    return false;
  }));
}
?>
<body class="bg-surface font-body-md text-body-md text-on-surface">
<header class="fixed top-0 left-0 w-full z-50 bg-primary-container/85 backdrop-blur-xl shadow-[0_12px_32px_-4px_rgba(7,16,33,0.6)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-md shrink-0"><img alt="MalangVenture Logo" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1VbLYPxEpqeoCN8xu4ZhCG1xDmq9T-zQhmarh6XqDMI-qyBYcej-TgP3-6AvY7GHPHWJ5piDV4a8BmAzDnTuPgdtJL1vyJC3aQjU97mwJSGw0MOFPdvnyn7PcE6Y-bsKGxqVWw20LOrtFGN-3K2AEPAEAhu0AMwPYbqZ9wFGDOVoTSPX-IKEGZRM0ejjsM6ggSkNYW1HXnFFMd7m0JCW-X4nLgN3ZLOVOCLesEkrQGpq0I2keXOOAPkIko"/><span class="font-headline-sm text-headline-sm text-on-surface tracking-tight font-bold">Malang<span class="text-secondary">Venture</span></span></div><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-surface-container-high text-on-surface font-semibold rounded-lg"><a class="px-space-md py-space-sm rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all font-body-md text-body-md" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-sm rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all font-body-md text-body-md" data-path="paket-wisata" href="formpemesanan.php">Paket Wisata</a><a aria-current="page" class="px-space-md py-space-sm transition-all bg-surface-container-high text-on-surface font-semibold rounded-lg" data-path="rental-mobil" href="rentalmobil.php">Rental Mobil</a><a class="px-space-md py-space-sm rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all font-body-md text-body-md" data-path="riwayat-pesanan" href="riwayatpemesanan.php">Riwayat Pesanan</a></nav><div class="flex items-center gap-space-md"><div class="hidden sm:flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container-low text-on-surface-variant font-label-md text-label-md"><span class="w-2 h-2 rounded-full bg-secondary"></span><span>IDR (Rp)</span></div><div class="flex items-center gap-space-sm"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYOUeemrxJViHoTCUbo6FUUHs-mvnf4llDnsFTulSktxn7kKcFIni9kirHTH-l4G680ricrO1HuBdE0mba_Q5o_8rEmG9flKAc-Tkv0BUNNzeYCY-tSpOscPRX_FF0gAmkLiJwlTvadD4rgkLFb6vv7PUg_GisPqasQ9PWT27DZC1q4t-0Rp2yHXs0vJ0jLPT8Eu6LYFhGcmUImsYkcpkz5eEbwukYALGqhMtJocHklojJ0yXcWqv-"/><?php if (!empty($_SESSION["user_id"])): ?><span class="hidden lg:inline-flex text-on-surface-variant font-label-md"><?= htmlspecialchars($_SESSION["user_name"] ?? "Akun", ENT_QUOTES, "UTF-8") ?></span><a class="hidden lg:inline-flex items-center px-space-md py-space-xs rounded-full bg-secondary-container hover:bg-secondary-container/90 text-on-secondary-container font-label-md text-label-md transition-colors" href="logout.php">Keluar</a><?php else: ?><a class="hidden lg:inline-flex items-center px-space-md py-space-xs rounded-full bg-secondary-container hover:bg-secondary-container/90 text-on-secondary-container font-label-md text-label-md transition-colors" data-path="masuk" href="registrasi.php?mode=login">Masuk / Daftar</a><?php endif; ?></div></div></div></header>
<main class="w-full pt-20 bg-surface min-h-[calc(100vh-20rem)]">
  <section class="relative overflow-hidden bg-surface-container-lowest">
    <div class="absolute inset-0 opacity-30" style="background: radial-gradient(circle at 80% 15%, rgba(10,69,143,.55), transparent 35%), radial-gradient(circle at 10% 70%, rgba(172,199,255,.12), transparent 30%);"></div>
    <div class="relative max-w-[1280px] mx-auto px-gutter py-16 md:py-20">
      <div class="max-w-3xl">
        <div class="inline-flex items-center gap-2 rounded-full bg-secondary-container/40 border border-secondary/20 px-4 py-2 text-secondary font-label-md text-label-md mb-6"><span class="material-symbols-outlined text-base">directions_car</span> ARMADA PILIHAN MALANGVENTURE</div>
        <h1 class="font-display-hero-mobile md:font-display-hero text-on-surface font-extrabold tracking-tight mb-5">Rental Mobil <span class="text-secondary">Malang</span></h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">Temukan kendaraan yang tepat untuk perjalanan Anda. Pilih armada, tentukan jadwal sewa, dan pesan langsung melalui MalangVenture.</p>
        <div class="flex flex-wrap gap-3 mt-8 text-body-sm text-on-surface-variant"><span class="inline-flex items-center gap-2 rounded-full bg-surface-container px-4 py-2"><span class="material-symbols-outlined text-secondary">verified_user</span> Armada terpilih</span><span class="inline-flex items-center gap-2 rounded-full bg-surface-container px-4 py-2"><span class="material-symbols-outlined text-secondary">calendar_month</span> Jadwal fleksibel</span><span class="inline-flex items-center gap-2 rounded-full bg-surface-container px-4 py-2"><span class="material-symbols-outlined text-secondary">support_agent</span> Pemesanan mudah</span></div>
      </div>
    </div>
  </section>
  <section class="max-w-[1280px] mx-auto px-gutter py-space-xl">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
      <div><p class="font-label-sm text-label-sm text-secondary uppercase tracking-widest mb-2">Pilihan kendaraan</p><h2 class="font-headline-lg-mobile md:font-headline-lg text-on-surface font-bold">Jelajahi Armada Kami</h2><p class="text-body-md text-on-surface-variant mt-2">Pilih kendaraan sesuai kebutuhan perjalanan Anda.</p></div>
      <a href="riwayatpemesanan.php" class="inline-flex items-center gap-2 text-secondary hover:text-on-surface font-title-md text-title-md">Lihat riwayat pesanan <span class="material-symbols-outlined">arrow_forward</span></a>
    </div>
    <?php if (empty($_SESSION['user_id'])): ?>
      <div class="mb-8 rounded-xl border border-secondary/30 bg-secondary-container/20 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"><div><p class="font-title-md text-title-md text-on-surface font-semibold">Masuk untuk melakukan pemesanan</p><p class="text-body-sm text-on-surface-variant mt-1">Silakan login terlebih dahulu agar transaksi tersimpan pada riwayat akun Anda.</p></div><a href="registrasi.php?mode=login" class="inline-flex justify-center items-center rounded-lg bg-secondary px-5 py-3 text-on-primary-fixed font-semibold hover:brightness-110">Masuk / Daftar</a></div>
    <?php endif; ?>
    <?php if (!$vehicles): ?><div class="rounded-xl border border-outline-variant/30 bg-surface-container-low p-8 text-center"><span class="material-symbols-outlined text-4xl text-secondary">directions_car</span><h3 class="font-headline-sm text-headline-sm mt-3">Armada belum tersedia</h3><p class="text-on-surface-variant mt-2">Silakan cek kembali beberapa saat lagi.</p></div><?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
      <?php foreach ($vehicles as $i => $v): ?>
      <article class="group flex flex-col overflow-hidden rounded-xl border border-outline-variant/20 bg-primary-container shadow-xl hover:-translate-y-1 hover:shadow-2xl transition-all duration-300">
        <div class="relative h-56 bg-surface-container-high/50 overflow-hidden flex items-center justify-center p-4">
          <img class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105" src="<?= h(vehicle_image($v['vehicle_name'], $vehicleImageByKey)) ?>" alt="<?= h($v['vehicle_name']) ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
          <div class="hidden absolute inset-0 items-center justify-center flex-col text-secondary"><span class="material-symbols-outlined text-7xl">directions_car</span><span class="text-xs mt-2"><?= h($v['vehicle_name']) ?></span></div>
          <span class="absolute top-4 left-4 px-3 py-1 rounded bg-secondary-container text-on-secondary font-label-sm text-label-sm font-semibold">Tersedia</span>
        </div>
        <div class="p-6 flex-1 flex flex-col">
          <div class="flex-1">
            <p class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2"><?= h($v['brand'] ?: 'MalangVenture') ?> · <?= h($v['vehicle_type']) ?></p>
            <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-4"><?= h($v['vehicle_name']) ?></h3>
            <div class="grid grid-cols-3 gap-2 py-3 mb-4 border-y border-surface-container-high/70">
              <div class="flex items-center gap-1.5 text-on-surface-variant text-xs"><span class="material-symbols-outlined text-secondary text-base">groups</span><?= (int)$v['capacity'] ?> kursi</div>
              <div class="flex items-center gap-1.5 text-on-surface-variant text-xs"><span class="material-symbols-outlined text-secondary text-base">settings</span><?= h(ucfirst($v['transmission'] ?: '-')) ?></div>
              <div class="flex items-center gap-1.5 text-on-surface-variant text-xs"><span class="material-symbols-outlined text-secondary text-base">confirmation_number</span><?= h($v['plate_number']) ?></div>
            </div>
            <p class="text-body-sm text-on-surface-variant min-h-10"><?= h($v['description'] ?: 'Armada nyaman untuk perjalanan Anda.') ?></p>
            <div class="flex items-end justify-between gap-3 mt-5 mb-5"><div><p class="text-xs text-on-surface-variant">Mulai dari</p><p class="font-headline-sm text-headline-sm text-secondary font-bold">Rp <?= number_format((float)$v['price_per_day'],0,',','.') ?><span class="text-xs text-on-surface-variant font-normal"> / hari</span></p></div><span class="material-symbols-outlined text-secondary text-3xl">verified</span></div>
          </div>
          <?php if (!empty($_SESSION['user_id'])): ?>
          <form method="post" action="booking_process.php" class="border-t border-surface-container-high pt-5 space-y-4">
            <input type="hidden" name="service_type" value="rental_mobil"><input type="hidden" name="vehicle_id" value="<?= (int)$v['vehicle_id'] ?>">
            <div class="grid grid-cols-2 gap-3">
              <label class="block text-xs text-on-surface-variant">Tanggal mulai<input class="mt-1 w-full rounded-lg border border-outline-variant/50 bg-surface-container-lowest px-3 py-3 text-sm text-on-surface focus:border-secondary focus:outline-none" type="date" name="start_date" min="<?= date('Y-m-d') ?>" required></label>
              <label class="block text-xs text-on-surface-variant">Lama sewa<input class="mt-1 w-full rounded-lg border border-outline-variant/50 bg-surface-container-lowest px-3 py-3 text-sm text-on-surface focus:border-secondary focus:outline-none" type="number" name="rental_days" min="1" max="90" value="1" required></label>
            </div>
            <label class="block text-xs text-on-surface-variant">Lokasi penjemputan<input class="mt-1 w-full rounded-lg border border-outline-variant/50 bg-surface-container-lowest px-3 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/60 focus:border-secondary focus:outline-none" name="pickup_location" placeholder="Masukkan alamat penjemputan" required></label>
            <label class="block text-xs text-on-surface-variant">Catatan (opsional)<textarea class="mt-1 w-full rounded-lg border border-outline-variant/50 bg-surface-container-lowest px-3 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/60 focus:border-secondary focus:outline-none" name="customer_note" rows="2" placeholder="Tambahkan kebutuhan khusus"></textarea></label>
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-on-tertiary-container hover:bg-on-tertiary-container/90 text-white font-title-md text-title-md py-3 transition-all shadow-md"><span class="material-symbols-outlined text-lg">key</span> Pesan Kendaraan</button>
          </form>
          <?php else: ?><a href="registrasi.php?mode=login" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-secondary hover:brightness-110 text-on-primary-fixed font-title-md text-title-md py-3"><span class="material-symbols-outlined">login</span> Login untuk Sewa</a><?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div><?php endif; ?>
  </section>
</main>
<footer class="w-full bg-surface-container-lowest mt-space-xl"><div class="max-w-[1280px] mx-auto px-gutter py-space-xl"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-lg mb-space-xl"><div><div class="flex items-center gap-space-sm mb-space-md"><img alt="MalangVenture Logo" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1VbLYPxEpqeoCN8xu4ZhCG1xDmq9T-zQhmarh6XqDMI-qyBYcej-TgP3-6AvY7GHPHWJ5piDV4a8BmAzDnTuPgdtJL1vyJC3aQjU97mwJSGw0MOFPdvnyn7PcE6Y-bsKGxqVWw20LOrtFGN-3K2AEPAEAhu0AMwPYbqZ9wFGDOVoTSPX-IKEGZRM0ejjsM6ggSkNYW1HXnFFMd7m0JCW-X4nLgN3ZLOVOCLesEkrQGpq0I2keXOOAPkIko"/><span class="font-headline-sm text-headline-sm text-on-surface font-bold">Malang<span class="text-secondary">Venture</span></span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Platform eksplorasi premium &amp; rental armada terpercaya untuk wilayah Malang Raya, Bromo, dan sekitarnya di Jawa Timur.</p></div><div><h4 class="font-title-md text-title-md text-on-surface mb-space-md">Layanan</h4><ul class="space-y-space-sm"><li class="font-body-sm text-body-sm text-on-surface-variant">Sewa Jeep Bromo Sunrise</li><li class="font-body-sm text-body-sm text-on-surface-variant">Rental Mobil Lepas Kunci</li><li class="font-body-sm text-body-sm text-on-surface-variant">Private Driver &amp; Guide</li><li class="font-body-sm text-body-sm text-on-surface-variant">Tour Batu Highland</li></ul></div><div><h4 class="font-title-md text-title-md text-on-surface mb-space-md">Kantor Operasional</h4><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Jl. Ijen No. 42, Klojen, Kota Malang, Jawa Timur 65115</p><p class="font-body-sm text-body-sm text-on-surface-variant">Buka setiap hari: 06.00 - 23.00 WIB</p></div><div><h4 class="font-title-md text-title-md text-on-surface mb-space-md">Hubungi Kami</h4><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-xs">WhatsApp Hotline: +62 812-3456-7890</p><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Email: info@malangventure.id</p><div class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container font-label-sm text-label-sm text-secondary"><span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>Layanan 24 Jam Siaga</div></div></div><div class="pt-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md"><p class="font-body-sm text-body-sm text-on-surface-variant">© 2025 MalangVenture Indonesia. Hak Cipta Dilindungi.</p><p class="font-label-sm text-label-sm text-on-surface-variant">Eksplorasi Dataran Tinggi Jawa Timur Nyaman &amp; Terpercaya</p></div></div></footer></body></html>
