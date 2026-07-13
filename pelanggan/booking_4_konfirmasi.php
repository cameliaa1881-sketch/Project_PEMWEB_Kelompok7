<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('pelanggan');
$user = currentUser();

if (empty($_SESSION['draft']['nama_kucing'])) redirect('booking_3_kucing.php');
$d = $_SESSION['draft'];
$layanan = fetchLayananById($pdo, $d['layanan_id']);
if (!$layanan) redirect('booking_1_layanan.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ---- Sistem: simpan data booking ----
    $stmt = $pdo->prepare("INSERT INTO bookings
        (customer_id, layanan_id, layanan_nama, harga, tanggal, jam, nama_kucing, jenis_kucing, catatan_kucing, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'menunggu_bayar')");
    $stmt->execute([
        $user['id'], $layanan['id'], $layanan['nama'], $layanan['harga'],
        $d['tanggal'], $d['jam'], $d['nama_kucing'], $d['jenis_kucing'], $d['catatan_kucing'] ?? '',
    ]);
    $_SESSION['draft']['booking_id'] = $pdo->lastInsertId();
    redirect('booking_5_bayar.php');
}

$base = '../';
$pageTitle = 'Konfirmasi Booking — MeongSpa';
$roleBadge = 'Pelanggan · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Booking Baru — Langkah 4 dari 6</span>
  <h1 style="font-size:24px; margin-bottom:22px">Booking Grooming</h1>
  <?= renderStepper(4) ?>

  <div class="card card-pad">
    <h3 style="margin-bottom:18px">Konfirmasi Booking</h3>
    <div class="summary">
      <div class="summary-row"><span>Layanan</span><b><?= e($layanan['nama']) ?></b></div>
      <div class="summary-row"><span>Tanggal &amp; Jam</span><b><?= e($d['tanggal']) ?> · <?= e($d['jam']) ?></b></div>
      <div class="summary-row"><span>Nama Kucing</span><b><?= e($d['nama_kucing']) ?> (<?= e($d['jenis_kucing']) ?>)</b></div>
      <?php if (!empty($d['catatan_kucing'])): ?>
        <div class="summary-row"><span>Catatan</span><b><?= e($d['catatan_kucing']) ?></b></div>
      <?php endif; ?>
      <div class="summary-row summary-total"><span>Total</span><span><?= rupiah($layanan['harga']) ?></span></div>
    </div>

    <form method="POST">
      <div class="wizard-nav" style="display:flex; justify-content:space-between; margin-top:28px">
        <a href="booking_3_kucing.php" class="btn btn-line">← Kembali</a>
        <button class="btn btn-primary" type="submit">Konfirmasi Booking →</button>
      </div>
    </form>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
