<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('pelanggan');
$user = currentUser();

$bookingId = (int)($_POST['booking_id'] ?? 0);
$rating = (int)($_POST['rating'] ?? 0);
$ulasan = trim($_POST['ulasan'] ?? '');

if ($bookingId <= 0 || $rating < 1 || $rating > 5) {
    setFlash('error', 'Pilih rating bintang dulu.');
    redirect('../pelanggan/dashboard.php');
}

$stmt = $pdo->prepare("UPDATE bookings SET rating = ?, ulasan = ? WHERE id = ? AND customer_id = ? AND status = 'selesai'");
$stmt->execute([$rating, $ulasan, $bookingId, $user['id']]);

setFlash('ok', 'Terima kasih atas ulasannya! 🐾');
redirect('../pelanggan/dashboard.php');
