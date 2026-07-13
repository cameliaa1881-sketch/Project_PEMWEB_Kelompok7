<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('groomer');

$bookingId = (int)($_POST['booking_id'] ?? 0);
$aksi = $_POST['aksi'] ?? '';

if ($bookingId <= 0 || !in_array($aksi, ['mulai', 'selesai'], true)) {
    redirect('../groomer/dashboard.php');
}

if ($aksi === 'mulai') {
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'proses' WHERE id = ? AND status = 'dikonfirmasi'");
    $stmt->execute([$bookingId]);
    setFlash('ok', 'Grooming dimulai ✂️');
} else {
    $catatan = trim($_POST['catatan_groomer'] ?? '');
    if ($catatan === '') $catatan = 'Grooming selesai, kucing bersih dan wangi 🐾';
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'selesai', catatan_groomer = ? WHERE id = ? AND status = 'proses'");
    $stmt->execute([$catatan, $bookingId]);
    setFlash('ok', 'Status diubah: Selesai ✓ Pelanggan bisa memberi rating.');
}

redirect('../groomer/dashboard.php');
