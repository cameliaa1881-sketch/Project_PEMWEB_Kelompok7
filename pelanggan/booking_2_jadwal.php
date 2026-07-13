<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('pelanggan');
$user = currentUser();

if (empty($_SESSION['draft']['layanan_id'])) redirect('booking_1_layanan.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'] ?? '';
    $jam = $_POST['jam'] ?? '';
    if ($tanggal === '' || $jam === '') {
        redirect('booking_2_jadwal.php?err=' . urlencode('Isi tanggal dan jam kunjungan.'));
    }
    $_SESSION['draft']['tanggal'] = $tanggal;
    $_SESSION['draft']['jam'] = $jam;
    redirect('booking_3_kucing.php');
}

$d = $_SESSION['draft'];
$base = '../';
$pageTitle = 'Pilih Jadwal — MeongSpa';
$roleBadge = 'Pelanggan · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Booking Baru — Langkah 2 dari 6</span>
  <h1 style="font-size:24px; margin-bottom:22px">Booking Grooming</h1>
  <?= renderStepper(2) ?>

  <div class="card card-pad">
    <?php if (!empty($_GET['err'])): ?><div class="error-box"><?= e($_GET['err']) ?></div><?php endif; ?>
    <h3 style="margin-bottom:18px">Pilih Tanggal &amp; Jam</h3>
    <form method="POST">
      <div class="field-row">
        <div class="field"><label>Tanggal Kunjungan</label><input type="date" name="tanggal" value="<?= e($d['tanggal'] ?? '') ?>" min="<?= date('Y-m-d') ?>" required></div>
        <div class="field"><label>Jam Kunjungan</label><input type="time" name="jam" value="<?= e($d['jam'] ?? '') ?>" required></div>
      </div>
      <p class="hint">Buka setiap hari, 09.00–18.00.</p>

      <div class="wizard-nav" style="display:flex; justify-content:space-between; margin-top:28px">
        <a href="booking_1_layanan.php?keep=1" class="btn btn-line">← Kembali</a>
        <button class="btn btn-primary" type="submit">Lanjut →</button>
      </div>
    </form>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
