<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('admin');

$id = (int)($_POST['id'] ?? 0);
$tanggal = $_POST['tanggal'] ?? '';
$jam = $_POST['jam'] ?? '';

if ($id <= 0 || $tanggal === '' || $jam === '') {
    setFlash('error', 'Tanggal dan jam wajib diisi.');
    redirect('../admin/jadwal.php');
}

$stmt = $pdo->prepare("UPDATE bookings SET tanggal = ?, jam = ? WHERE id = ?");
$stmt->execute([$tanggal, $jam, $id]);

setFlash('ok', 'Jadwal booking berhasil diperbarui.');
redirect('../admin/jadwal.php');
