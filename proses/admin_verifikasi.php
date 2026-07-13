<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('admin');

$bookingId = (int)($_POST['booking_id'] ?? 0);
$aksi = $_POST['aksi'] ?? '';

if ($bookingId <= 0 || !in_array($aksi, ['valid', 'tolak'], true)) {
    redirect('../admin/dashboard.php');
}

if ($aksi === 'valid') {
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'dikonfirmasi' WHERE id = ? AND status = 'menunggu_verifikasi'");
    $stmt->execute([$bookingId]);
    setFlash('ok', 'Pembayaran dikonfirmasi — booking diteruskan ke groomer ✓');
} else {
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'ditolak' WHERE id = ? AND status = 'menunggu_verifikasi'");
    $stmt->execute([$bookingId]);
    setFlash('ok', 'Pembayaran ditolak — notifikasi dikirim ke pelanggan.');
}

redirect('../admin/dashboard.php');
