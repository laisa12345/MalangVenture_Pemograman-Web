<?php
declare(strict_types=1);
session_start();

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/koneksi.php';


$autoloadCandidates = [
    __DIR__ . '/dompdf/vendor/autoload.php',
    __DIR__ . '/dompdf/autoload.inc.php',
    __DIR__ . '/vendor/autoload.php',
];

$autoload = null;
foreach ($autoloadCandidates as $candidate) {
    if (is_file($candidate)) {
        $autoload = $candidate;
        break;
    }
}

if ($autoload === null) {
    http_response_code(500);
    exit(
        'Dompdf belum ditemukan. Pastikan folder dompdf berada sejajar dengan admin.php, ' .
        'dan di dalamnya terdapat vendor/autoload.php.'
    );
}
require_once $autoload;

use Dompdf\Dompdf;
use Dompdf\Options;

// Filter tanggal opsional dari URL: report_bookings.php?from=YYYY-MM-DD&to=YYYY-MM-DD
$from = trim($_GET['from'] ?? '');
$to   = trim($_GET['to'] ?? '');

$isValidDate = static function (string $date): bool {
    if ($date === '') return true;
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
};

if (!$isValidDate($from) || !$isValidDate($to)) {
    http_response_code(400);
    exit('Format tanggal tidak valid. Gunakan YYYY-MM-DD.');
}
if ($from !== '' && $to !== '' && $from > $to) {
    http_response_code(400);
    exit('Tanggal awal tidak boleh lebih besar dari tanggal akhir.');
}

$sql = "
    SELECT
        b.booking_code,
        b.booking_date,
        b.start_date,
        b.end_date,
        b.service_type,
        b.participant_count,
        b.total_price,
        b.booking_status,
        u.full_name,
        u.phone,
        COALESCE(tp.package_name, v.vehicle_name, '-') AS service_name
    FROM bookings b
    INNER JOIN users u ON u.user_id = b.user_id
    LEFT JOIN tour_packages tp ON tp.package_id = b.package_id
    LEFT JOIN vehicles v ON v.vehicle_id = b.vehicle_id
    WHERE 1=1
";
$types = '';
$params = [];

if ($from !== '') {
    $sql .= " AND DATE(b.booking_date) >= ?";
    $types .= 's';
    $params[] = $from;
}
if ($to !== '') {
    $sql .= " AND DATE(b.booking_date) <= ?";
    $types .= 's';
    $params[] = $to;
}
$sql .= " ORDER BY b.booking_date DESC";

$stmt = $koneksi->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$escape = static fn($value): string =>
    htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');

$rows = '';
$no = 1;
$totalAll = 0.0;
$totalPaid = 0.0;
$countTour = 0;
$countRental = 0;
$statusCounts = [
    'pending' => 0,
    'confirmed' => 0,
    'paid' => 0,
    'in_progress' => 0,
    'completed' => 0,
    'cancelled' => 0,
];

while ($r = $result->fetch_assoc()) {
    $amount = (float)$r['total_price'];
    $totalAll += $amount;

    if ($r['booking_status'] !== 'cancelled') {
        if (in_array($r['booking_status'], ['paid', 'completed'], true)) {
            $totalPaid += $amount;
        }
    }

    if ($r['service_type'] === 'paket_wisata') {
        $countTour++;
        $serviceType = 'Paket Wisata';
        $quantity = (int)$r['participant_count'] . ' peserta';
    } else {
        $countRental++;
        $serviceType = 'Rental Mobil';
        $quantity = (int)$r['participant_count'] . ' hari';
    }

    if (isset($statusCounts[$r['booking_status']])) {
        $statusCounts[$r['booking_status']]++;
    }

    $rows .= '<tr>'
        . '<td>' . $no++ . '</td>'
        . '<td>' . $escape($r['booking_code']) . '</td>'
        . '<td>' . $escape(date('d-m-Y H:i', strtotime($r['booking_date']))) . '</td>'
        . '<td>' . $escape($r['full_name']) . '<br>' . $escape($r['phone'] ?? '-') . '</td>'
        . '<td>' . $serviceType . '<br><small>' . $escape($r['service_name']) . '</small></td>'
        . '<td>' . $escape(date('d-m-Y', strtotime($r['start_date']))) . '</td>'
        . '<td>' . $quantity . '</td>'
        . '<td>Rp ' . number_format($amount, 0, ',', '.') . '</td>'
        . '<td>' . $escape(str_replace('_', ' ', $r['booking_status'])) . '</td>'
        . '</tr>';
}

if ($rows === '') {
    $rows = '<tr><td colspan="9" class="empty">Belum ada transaksi pada periode ini.</td></tr>';
}

$period = 'Semua periode';
if ($from !== '' || $to !== '') {
    $period = ($from !== '' ? date('d-m-Y', strtotime($from)) : 'Awal')
        . ' s.d. '
        . ($to !== '' ? date('d-m-Y', strtotime($to)) : 'Sekarang');
}

$html = '<!doctype html><html lang="id"><head><meta charset="UTF-8">
<style>
@page { margin: 25px 28px; }
body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #172033; }
h1 { text-align:center; color:#102344; font-size:18px; margin:0 0 4px; }
h2 { text-align:center; font-size:11px; margin:0 0 15px; font-weight:normal; }
.meta { margin: 8px 0 12px; line-height:1.6; }
.summary { width:100%; margin-bottom:12px; }
.summary td { border:1px solid #cbd5e1; padding:7px; background:#f3f6fb; }
table.data { border-collapse:collapse; width:100%; }
.data th { background:#102344; color:#fff; padding:7px 5px; text-align:left; }
.data td { border:1px solid #cbd5e1; padding:6px 5px; vertical-align:top; }
.data tr:nth-child(even) td { background:#f7f9fc; }
small { color:#64748b; font-size:8px; }
.total { margin-top:12px; text-align:right; font-weight:bold; font-size:11px; }
.footer { margin-top:22px; text-align:right; font-size:8px; color:#64748b; }
.empty { text-align:center; padding:18px; }
</style></head><body>
<h1>MALANGVENTURE</h1>
<h2>LAPORAN PEMESANAN PAKET WISATA DAN RENTAL MOBIL</h2>
<div class="meta">Periode: ' . $escape($period) . '<br>Dicetak: ' . date('d-m-Y H:i') . '</div>
<table class="summary"><tr>
<td><b>Total Transaksi</b><br>' . ($no - 1) . '</td>
<td><b>Paket Wisata</b><br>' . $countTour . '</td>
<td><b>Rental Mobil</b><br>' . $countRental . '</td>
<td><b>Pendapatan Terbayar/Selesai</b><br>Rp ' . number_format($totalPaid, 0, ',', '.') . '</td>
</tr></table>
<table class="data"><thead><tr>
<th>No</th><th>Kode Booking</th><th>Tanggal Pesan</th><th>Pelanggan</th>
<th>Layanan</th><th>Tanggal Mulai</th><th>Jumlah</th><th>Total</th><th>Status</th>
</tr></thead><tbody>' . $rows . '</tbody></table>
<div class="total">Total nilai seluruh pemesanan: Rp ' . number_format($totalAll, 0, ',', '.') . '</div>
<div class="footer">Dokumen dibuat otomatis oleh Sistem MalangVenture.</div>
</body></html>';

$options = new Options();
$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'DejaVu Sans');

$pdf = new Dompdf($options);
$pdf->loadHtml($html, 'UTF-8');
$pdf->setPaper('A4', 'landscape');
$pdf->render();

$filename = 'Laporan_Pemesanan_MalangVenture_' . date('Ymd_His') . '.pdf';
$pdf->stream($filename, ['Attachment' => true]);
exit;
