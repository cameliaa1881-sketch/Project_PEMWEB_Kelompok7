<?php
require_once __DIR__ . '/../includes/init.php';

$role = $_POST['role'] ?? '';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$errSlug = $role === 'admin' ? 'login-admin' : ($role === 'groomer' ? 'login-groomer' : 'login');

if (!in_array($role, ['pelanggan', 'admin', 'groomer'], true) || $username === '' || $password === '') {
    redirect("../index.php?err={$errSlug}&msg=" . urlencode('Lengkapi username dan kata sandi.'));
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE role = ? AND username = ?");
$stmt->execute([$role, $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    redirect("../index.php?err={$errSlug}&msg=" . urlencode('Username atau kata sandi salah.'));
}

$_SESSION['user'] = ['id' => $user['id'], 'role' => $user['role'], 'nama' => $user['nama']];

$map = ['pelanggan' => '../pelanggan/dashboard.php', 'admin' => '../admin/dashboard.php', 'groomer' => '../groomer/dashboard.php'];
redirect($map[$role]);
