<?php

function e($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

function rupiah($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }

function redirect($url) { header("Location: $url"); exit; }

function currentUser() { return $_SESSION['user'] ?? null; }

function requireRole($role) {
    $u = currentUser();
    if (!$u || $u['role'] !== $role) {
        redirect('/index.php');
    }
}

/** Simpan pesan sekali-tampil (flash message) di session */
function setFlash($type, $msg) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }

function popFlash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function renderFlash() {
    $f = popFlash();
    if (!$f) return '';
    $cls = $f['type'] === 'error' ? 'error-box' : 'ok-box';
    return '<div class="' . $cls . '">' . e($f['msg']) . '</div>';
}

/** Peta status booking -> [kelas badge, label tampilan] */
function statusMeta($status) {
    $map = [
        'menunggu_bayar'      => ['st-menunggu', 'Menunggu Pembayaran'],
        'menunggu_verifikasi' => ['st-menunggu', 'Menunggu Verifikasi'],
        'ditolak'             => ['st-ditolak', 'Pembayaran Ditolak'],
        'dikonfirmasi'        => ['st-dikonfirmasi', 'Booking Dikonfirmasi'],
        'proses'              => ['st-proses', 'Sedang Grooming'],
        'selesai'             => ['st-selesai', 'Selesai'],
    ];
    return $map[$status] ?? ['', $status];
}

function badgeHtml($status) {
    [$cls, $label] = statusMeta($status);
    return "<span class=\"badge {$cls}\"><span class=\"badge-dot\"></span>{$label}</span>";
}

/** Tampilkan paw-print stepper untuk wizard booking pelanggan */
function renderStepper($current) {
    $steps = [
        1 => ['🐱', 'Layanan'],
        2 => ['📅', 'Jadwal'],
        3 => ['🐾', 'Data Kucing'],
        4 => ['✅', 'Konfirmasi'],
        5 => ['💳', 'Bayar'],
        6 => ['📤', 'Bukti'],
        7 => ['⏳', 'Verifikasi'],
    ];
    $html = '<div class="stepper">';
    $i = 0; $total = count($steps);
    foreach ($steps as $n => [$icon, $label]) {
        $i++;
        $done = $n < $current ? 'done' : '';
        $active = $n == $current ? 'active' : '';
        $iconOut = $n < $current ? '✓' : $icon;
        $html .= "<div class=\"step {$done} {$active}\"><div class=\"step-paw\">{$iconOut}</div><span class=\"step-label\">{$label}</span></div>";
        if ($i < $total) $html .= "<div class=\"step-track {$done}\"></div>";
    }
    $html .= '</div>';
    return $html;
}

/** Buat akun demo pertama kali aplikasi diakses (password di-hash oleh PHP) */
function seedDemoUsers(PDO $pdo) {
    $count = $pdo->query("SELECT COUNT(*) c FROM users")->fetch()['c'];
    if ($count > 0) return;

    $stmt = $pdo->prepare("INSERT INTO users (role, nama, username, password) VALUES (?, ?, ?, ?)");
    $stmt->execute(['pelanggan', 'Dina Ayu', 'dina', password_hash('dina123', PASSWORD_DEFAULT)]);
    $stmt->execute(['admin', 'Admin MeongSpa', 'admin', password_hash('admin123', PASSWORD_DEFAULT)]);
    $stmt->execute(['groomer', 'Kak Rafi', 'rafi', password_hash('rafi123', PASSWORD_DEFAULT)]);
}

function fetchLayanan(PDO $pdo) {
    return $pdo->query("SELECT * FROM layanan")->fetchAll();
}

function fetchLayananById(PDO $pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM layanan WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
