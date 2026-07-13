<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('pelanggan');
$user = currentUser();

unset($_SESSION['draft']);

$base = '../';
$pageTitle = 'Menunggu Verifikasi — MeongSpa';
$roleBadge = 'Pelanggan · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Booking Baru — Selesai</span>
  <h1 style="font-size:24px; margin-bottom:22px">Booking Grooming</h1>
  <?= renderStepper(7) ?>

  <div class="card card-pad" style="text-align:center; padding:44px 20px">
    <div class="step-paw" style="margin:0 auto 18px; width:64px; height:64px; font-size:28px; background:#FCF3DE; border-color:var(--amber); color:#8A6A12">⏳</div>
    <h3>Status: Menunggu Verifikasi</h3>
    <p class="muted" style="max-width:380px; margin:10px auto 24px; font-size:14px">
      Bukti pembayaranmu sudah dikirim ke Admin. Kamu akan lihat statusnya berubah begitu diverifikasi — cek di halaman "Booking Saya".
    </p>
    <a href="dashboard.php?tab=status" class="btn btn-primary">Lihat Booking Saya</a>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
