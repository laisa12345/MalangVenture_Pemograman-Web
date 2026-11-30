<?php
require_once __DIR__ . '/koneksi.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: registrasi.php?mode=login');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formpemesanan.php');
    exit;
}

$type = $_POST['service_type'] ?? '';
$start = trim($_POST['start_date'] ?? '');
$pickup = trim($_POST['pickup_location'] ?? '');
$note = trim($_POST['customer_note'] ?? '');
$userId = (int) $_SESSION['user_id'];

$date = DateTime::createFromFormat('Y-m-d', $start);
$today = new DateTime('today');
if (!$date || $date->format('Y-m-d') !== $start || $date < $today) {
    exit('Tanggal mulai tidak valid atau sudah lewat. <a href="javascript:history.back()">Kembali</a>');
}
if ($pickup === '' || !in_array($type, ['paket_wisata', 'rental_mobil'], true)) {
    exit('Data pemesanan belum lengkap. <a href="javascript:history.back()">Kembali</a>');
}

try {
    $koneksi->begin_transaction();

    $packageId = null;
    $vehicleId = null;
    $endDate = null;
    $quantity = 1;
    $unitPrice = 0.0;
    $serviceName = '';

    if ($type === 'paket_wisata') {
        $packageId = filter_input(INPUT_POST, 'package_id', FILTER_VALIDATE_INT);
        $quantity = filter_input(INPUT_POST, 'participant_count', FILTER_VALIDATE_INT);
        if (!$packageId || !$quantity || $quantity < 1) {
            throw new RuntimeException('Paket atau jumlah peserta tidak valid.');
        }

        $stmt = $koneksi->prepare("SELECT package_name, duration_days, price_per_person, min_participants, max_participants
            FROM tour_packages WHERE package_id=? AND package_status='active' FOR UPDATE");
        $stmt->bind_param('i', $packageId);
        $stmt->execute();
        $item = $stmt->get_result()->fetch_assoc();
        if (!$item) throw new RuntimeException('Paket wisata tidak tersedia.');
        if ($quantity < (int)$item['min_participants'] ||
            ($item['max_participants'] !== null && $quantity > (int)$item['max_participants'])) {
            throw new RuntimeException('Jumlah peserta di luar batas paket.');
        }
        $unitPrice = (float)$item['price_per_person'];
        $serviceName = $item['package_name'];
        $end = clone $date;
        $end->modify('+' . max(1, (int)$item['duration_days'] - 1) . ' days');
        $endDate = $end->format('Y-m-d') . ' 23:59:59';
    } else {
        $vehicleId = filter_input(INPUT_POST, 'vehicle_id', FILTER_VALIDATE_INT);
        $days = filter_input(INPUT_POST, 'rental_days', FILTER_VALIDATE_INT);
        if (!$vehicleId || !$days || $days < 1 || $days > 90) {
            throw new RuntimeException('Kendaraan atau durasi sewa tidak valid (maksimal 90 hari).');
        }
        $stmt = $koneksi->prepare("SELECT vehicle_name, price_per_day FROM vehicles
            WHERE vehicle_id=? AND vehicle_status='available' FOR UPDATE");
        $stmt->bind_param('i', $vehicleId);
        $stmt->execute();
        $item = $stmt->get_result()->fetch_assoc();
        if (!$item) throw new RuntimeException('Kendaraan tidak tersedia.');
        $serviceName = $item['vehicle_name'];
        $unitPrice = (float)$item['price_per_day'];
        $quantity = $days;
        $end = clone $date;
        $end->modify('+' . $days . ' days');
        $endDate = $end->format('Y-m-d') . ' 00:00:00';

        // Tolak jadwal yang bertabrakan dengan pemesanan kendaraan yang belum dibatalkan.
        $check = $koneksi->prepare("SELECT COUNT(*) AS total FROM bookings
            WHERE vehicle_id=? AND booking_status NOT IN ('cancelled')
            AND start_date < ? AND COALESCE(end_date, start_date) > ?");
        $startDt = $date->format('Y-m-d') . ' 00:00:00';
        $check->bind_param('iss', $vehicleId, $endDate, $startDt);
        $check->execute();
        if ((int)$check->get_result()->fetch_assoc()['total'] > 0) {
            throw new RuntimeException('Kendaraan sudah memiliki pemesanan pada rentang tanggal tersebut. Silakan pilih tanggal lain.');
        }
    }

    $totalPrice = $unitPrice * $quantity;
    $bookingCode = 'MV' . date('ymd') . strtoupper(bin2hex(random_bytes(4)));
    $startDateTime = $date->format('Y-m-d') . ' 00:00:00';

    $stmt = $koneksi->prepare("INSERT INTO bookings
        (booking_code,user_id,service_type,package_id,vehicle_id,start_date,end_date,
         pickup_location,participant_count,customer_note,unit_price,total_price,booking_status)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,'pending')");
    $stmt->bind_param(
        'sisiisssisdd',
        $bookingCode, $userId, $type, $packageId, $vehicleId,
        $startDateTime, $endDate, $pickup, $quantity, $note, $unitPrice, $totalPrice
    );
    $stmt->execute();
    $koneksi->commit();

    header('Location: riwayatpemesanan.php?booking=' . urlencode($bookingCode) . '&success=1');
    exit;
} catch (Throwable $e) {
    $koneksi->rollback();
    http_response_code(400);
    $message = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    echo '<!doctype html><html lang="id"><meta charset="utf-8"><title>Pemesanan gagal</title>
    <body style="font-family:Arial;background:#0a1324;color:#dae2fb;padding:40px">
    <h2>Pemesanan belum berhasil</h2><p>' . $message . '</p>
    <p><a style="color:#acc7ff" href="javascript:history.back()">Kembali ke formulir pemesanan</a></p></body></html>';
}
