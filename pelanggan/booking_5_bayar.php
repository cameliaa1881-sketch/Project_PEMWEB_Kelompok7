<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('pelanggan');
$user = currentUser();

if (empty($_SESSION['draft']['booking_id'])) redirect('booking_1_layanan.php');
$d = $_SESSION['draft'];
$layanan = fetchLayananById($pdo, $d['layanan_id']);

$metodeList = ['Transfer Bank' => '🏦', 'QRIS' => '🔳', 'E-Wallet' => '📱'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metode = $_POST['metode'] ?? '';
    if (!array_key_exists($metode, $metodeList)) {
        redirect('booking_5_bayar.php?err=' . urlencode('Pilih metode pembayaran.'));
    }
    $_SESSION['draft']['metode'] = $metode;
    redirect('booking_6_bukti.php');
}

$base = '../';
$pageTitle = 'Metode Pembayaran — MeongSpa';
$roleBadge = 'Pelanggan · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Booking Baru — Langkah 5 dari 6 · Sistem</span>
  <h1 style="font-size:24px; margin-bottom:22px">Total Pembayaran</h1>
  <?= renderStepper(5) ?>

  <div class="card card-pad">
    <?php if (!empty($_GET['err'])): ?><div class="error-box"><?= e($_GET['err']) ?></div><?php endif; ?>
    <p class="muted" style="font-size:13.5px; margin-bottom:18px">Data booking sudah tersimpan di sistem. Lanjutkan ke pembayaran.</p>
    <div class="summary" style="margin-bottom:20px">
      <div class="summary-row"><span>Layanan</span><b><?= e($layanan['nama']) ?></b></div>
      <div class="summary-row summary-total"><span>Total Pembayaran</span><span><?= rupiah($layanan['harga']) ?></span></div>
    </div>

    <form method="POST">
      <label>Pilih Metode Pembayaran</label>
      <div class="grid-3" style="margin-bottom:6px">
        <?php foreach ($metodeList as $m => $icon): ?>
          <label class="svc-card <?= ($d['metode'] ?? '') === $m ? 'selected' : '' ?>" data-card style="text-align:center; padding:18px 10px">
            <input type="radio" name="metode" value="<?= e($m) ?>" style="display:none" <?= ($d['metode'] ?? '') === $m ? 'checked' : '' ?>>
            <div style="font-size:22px"><?= $icon ?></div>
            <div style="font-weight:600; margin-top:8px; font-size:13.5px"><?= e($m) ?></div>
          </label>
        <?php endforeach; ?>
      </div>

      <div class="wizard-nav" style="display:flex; justify-content:space-between; margin-top:28px">
        <a href="booking_4_konfirmasi.php" class="btn btn-line">← Kembali</a>
        <button class="btn btn-primary" type="submit">Lanjut →</button>
      </div>
    </form>
  </div>
</main>
<script>
  document.querySelectorAll('[data-card]').forEach(c => {
    c.addEventListener('click', () => {
      document.querySelectorAll('[data-card]').forEach(x => x.classList.remove('selected'));
      c.classList.add('selected');
      c.querySelector('input').checked = true;
    });
  });
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
