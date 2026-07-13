<?php
/**
 * Variabel yang diharapkan sebelum include:
 * $base        -> '' jika file ada di root, '../' jika di dalam subfolder
 * $pageTitle   -> judul tab browser
 * $brandIcon   -> emoji ikon di kiri atas (opsional)
 * $roleBadge   -> teks kecil di kanan atas, mis. "Pelanggan · Dina Ayu" (opsional)
 * $showLogout  -> true/false tampilkan tombol Keluar
 */
$base = $base ?? '';
$brandIcon = $brandIcon ?? '🐾';
$showLogout = $showLogout ?? false;
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'MeongSpa') ?></title>
<link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body>
<header class="topbar">
  <div class="topbar-inner">
    <a href="<?= $base ?>index.php" class="brand" style="text-decoration:none">
      <span class="brand-mark"><?= $brandIcon ?></span> MeongSpa
    </a>
    <div class="who">
      <?php if (!empty($roleBadge)): ?>
        <span class="pill-role"><?= e($roleBadge) ?></span>
      <?php endif; ?>
      <?php if ($showLogout): ?>
        <a href="<?= $base ?>proses/logout.php" class="btn-ghost-sm" style="text-decoration:none; display:inline-block">Keluar</a>
      <?php endif; ?>
    </div>
  </div>
</header>
