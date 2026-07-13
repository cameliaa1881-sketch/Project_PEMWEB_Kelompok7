<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('admin');

$aksi = $_POST['aksi'] ?? '';

if ($aksi === 'tambah') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nama === '' || strlen($username) < 3 || strlen($password) < 4) {
        setFlash('error', 'Lengkapi nama, username (min 3 karakter), dan kata sandi (min 4 karakter).');
        redirect('../admin/pelanggan.php');
    }
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$username]);
    if ($check->fetch()) {
        setFlash('error', 'Username sudah dipakai.');
        redirect('../admin/pelanggan.php');
    }
    $stmt = $pdo->prepare("INSERT INTO users (role, nama, username, password) VALUES ('pelanggan', ?, ?, ?)");
    $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT)]);
    setFlash('ok', 'Pelanggan baru berhasil ditambahkan.');
}

if ($aksi === 'edit') {
    $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($id <= 0 || $nama === '' || strlen($username) < 3) {
        setFlash('error', 'Lengkapi nama dan username (min 3 karakter).');
        redirect('../admin/pelanggan.php');
    }
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $check->execute([$username, $id]);
    if ($check->fetch()) {
        setFlash('error', 'Username sudah dipakai pelanggan lain.');
        redirect('../admin/pelanggan.php');
    }
    if ($password !== '') {
        if (strlen($password) < 4) {
            setFlash('error', 'Kata sandi baru minimal 4 karakter.');
            redirect('../admin/pelanggan.php');
        }
        $stmt = $pdo->prepare("UPDATE users SET nama = ?, username = ?, password = ? WHERE id = ? AND role = 'pelanggan'");
        $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT), $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET nama = ?, username = ? WHERE id = ? AND role = 'pelanggan'");
        $stmt->execute([$nama, $username, $id]);
    }
    setFlash('ok', 'Data pelanggan berhasil diperbarui.');
}

if ($aksi === 'hapus') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'pelanggan'");
    $stmt->execute([$id]);
    setFlash('ok', 'Data pelanggan (beserta riwayat bookingnya) sudah dihapus.');
}

redirect('../admin/pelanggan.php');
