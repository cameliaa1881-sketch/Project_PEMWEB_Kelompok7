<?php
require_once __DIR__ . '/../includes/init.php';

$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($nama === '' || strlen($username) < 3 || strlen($password) < 4) {
    redirect('../index.php?err=register&msg=' . urlencode('Lengkapi nama, username (min 3 karakter), dan kata sandi (min 4 karakter).'));
}

$check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$check->execute([$username]);
if ($check->fetch()) {
    redirect('../index.php?err=register&msg=' . urlencode('Username sudah dipakai, coba yang lain.'));
}

$stmt = $pdo->prepare("INSERT INTO users (role, nama, username, password) VALUES ('pelanggan', ?, ?, ?)");
$stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT)]);

$_SESSION['user'] = ['id' => $pdo->lastInsertId(), 'role' => 'pelanggan', 'nama' => $nama];
redirect('../pelanggan/dashboard.php');
