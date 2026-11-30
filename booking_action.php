<?php
require_once __DIR__ . '/koneksi.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['user_id'])) { header('Location: registrasi.php?mode=login'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: riwayatpemesanan.php'); exit; }

$bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
$userId = (int)$_SESSION['user_id'];
if (!$bookingId) { header('Location: riwayatpemesanan.php?error=invalid'); exit; }

$stmt = $koneksi->prepare("UPDATE bookings SET booking_status='cancelled'
    WHERE booking_id=? AND user_id=? AND booking_status='pending'");
$stmt->bind_param('ii', $bookingId, $userId);
$stmt->execute();
if ($stmt->affected_rows > 0) {
    header('Location: riwayatpemesanan.php?cancelled=1');
} else {
    header('Location: riwayatpemesanan.php?error=cancel');
}
exit;
