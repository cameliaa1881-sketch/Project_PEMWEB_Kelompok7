<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('pelanggan');
$user = currentUser();

if (empty($_SESSION['draft']['tanggal'])) redirect('booking_2_jadwal.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kucing'] ?? '');
    $jenis = trim($_POST['jenis_kucing'] ?? '');
    $catatan = trim($_POST['catatan_kucing'] ?? '');
    if ($nama === '' || $jenis === '') {
        redirect('booking_3_kucing.php?err=' . urlencode('Lengkapi data kucing dulu.'));
    }
    $_SESSION['draft']['nama_kucing'] = $nama;
    $_SESSION['draft']['jenis_kucing'] = $jenis;
    $_SESSION['draft']['catatan_kucing'] = $catatan;
    redirect('booking_4_konfirmasi.php');
}

$d = $_SESSION['draft'];
$base = '../';
$pageTitle = 'Data Kucing — MeongSpa';
$roleBadge = 'Pelanggan · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Booking Baru — Langkah 3 dari 6</span>
  <h1 style="font-size:24px; margin-bottom:22px">Booking Grooming</h1>
  <?= renderStepper(3) ?>

  <div class="card card-pad">
    <?php if (!empty($_GET['err'])): ?><div class="error-box"><?= e($_GET['err']) ?></div><?php endif; ?>
    <h3 style="margin-bottom:18px">Isi Data Kucing</h3>
    <form method="POST">
      <div class="field-row">
        <div class="field"><label>Nama Kucing</label><input type="text" name="nama_kucing" value="<?= e($d['nama_kucing'] ?? '') ?>" placeholder="mis. Milo" required></div>
        <div class="field"><label>Jenis / Ras</label><input type="text" name="jenis_kucing" value="<?= e($d['jenis_kucing'] ?? '') ?>" placeholder="mis. Domestik, Persia" required></div>
      </div>
      <div class="field"><label>Catatan untuk Groomer (opsional)</label>
        <textarea name="catatan_kucing" rows="3" placeholder="mis. takut air, sensitif di area perut"><?= e($d['catatan_kucing'] ?? '') ?></textarea>
      </div>

      <div class="wizard-nav" style="display:flex; justify-content:space-between; margin-top:28px">
        <a href="booking_2_jadwal.php" class="btn btn-line">← Kembali</a>
        <button class="btn btn-primary" type="submit">Lanjut →</button>
      </div>
    </form>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
