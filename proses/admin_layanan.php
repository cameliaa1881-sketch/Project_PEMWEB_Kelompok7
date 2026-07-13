<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('admin');

$aksi = $_POST['aksi'] ?? '';

function slugify($str) {
    $s = strtolower(trim($str));
    $s = preg_replace('/[^a-z0-9]+/', '_', $s);
    return trim($s, '_');
}

if ($aksi === 'tambah') {
    $nama = trim($_POST['nama'] ?? '');
    $harga = (int)($_POST['harga'] ?? 0);
    $durasi = trim($_POST['durasi'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    if ($nama === '' || $harga <= 0 || $durasi === '') {
        setFlash('error', 'Lengkapi nama, harga (lebih dari 0), dan durasi layanan.');
        redirect('../admin/layanan.php');
    }
    $id = slugify($nama);
    if ($id === '') $id = 'layanan_' . time();
    $check = $pdo->prepare("SELECT id FROM layanan WHERE id = ?");
    $check->execute([$id]);
    if ($check->fetch()) $id .= '_' . substr(uniqid(), -4);

    $stmt = $pdo->prepare("INSERT INTO layanan (id, nama, harga, durasi, deskripsi) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$id, $nama, $harga, $durasi, $deskripsi]);
    setFlash('ok', 'Layanan baru berhasil ditambahkan.');
}

if ($aksi === 'edit') {
    $id = $_POST['id'] ?? '';
    $nama = trim($_POST['nama'] ?? '');
    $harga = (int)($_POST['harga'] ?? 0);
    $durasi = trim($_POST['durasi'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    if ($id === '' || $nama === '' || $harga <= 0 || $durasi === '') {
        setFlash('error', 'Lengkapi nama, harga (lebih dari 0), dan durasi layanan.');
        redirect('../admin/layanan.php');
    }
    $stmt = $pdo->prepare("UPDATE layanan SET nama = ?, harga = ?, durasi = ?, deskripsi = ? WHERE id = ?");
    $stmt->execute([$nama, $harga, $durasi, $deskripsi, $id]);
    setFlash('ok', 'Layanan berhasil diperbarui.');
}

if ($aksi === 'hapus') {
    $id = $_POST['id'] ?? '';
    try {
        $stmt = $pdo->prepare("DELETE FROM layanan WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('ok', 'Layanan berhasil dihapus.');
    } catch (PDOException $e) {
        setFlash('error', 'Layanan tidak bisa dihapus karena masih dipakai di riwayat booking pelanggan.');
    }
}

redirect('../admin/layanan.php');
