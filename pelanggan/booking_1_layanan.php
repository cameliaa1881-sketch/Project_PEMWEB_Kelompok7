<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('pelanggan');
$user = currentUser();

// mulai booking baru setiap kali step 1 dibuka langsung (bukan hasil redirect submit gagal)
if (!isset($_GET['keep'])) {
    $_SESSION['draft'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $layananId = $_POST['layanan_id'] ?? '';
    $layanan = fetchLayananById($pdo, $layananId);
    if (!$layanan) {
        redirect('booking_1_layanan.php?keep=1&err=' . urlencode('Pilih salah satu layanan dulu ya.'));
    }
    $_SESSION['draft']['layanan_id'] = $layananId;
    redirect('booking_2_jadwal.php');
}

$layananList = fetchLayanan($pdo);
$selected = $_SESSION['draft']['layanan_id'] ?? null;

$base = '../';
$pageTitle = 'Pilih Layanan — MeongSpa';
$roleBadge = 'Pelanggan · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Booking Baru — Langkah 1 dari 6</span>
  <h1 style="font-size:24px; margin-bottom:22px">Booking Grooming</h1>
  <?= renderStepper(1) ?>

  <div class="card card-pad">
    <?php if (!empty($_GET['err'])): ?><div class="error-box"><?= e($_GET['err']) ?></div><?php endif; ?>
    <h3 style="margin-bottom:4px">Pilih Layanan Grooming</h3>
    <p class="muted" style="font-size:13.5px; margin-bottom:18px">Semua layanan sudah termasuk sisir &amp; pengeringan lembut.</p>

    <form method="POST">
      <div class="grid-2">
        <?php foreach ($layananList as $l): ?>
          <label class="svc-card <?= $selected === $l['id'] ? 'selected' : '' ?>" data-card>
            <input type="radio" name="layanan_id" value="<?= e($l['id']) ?>" style="display:none" <?= $selected === $l['id'] ? 'checked' : '' ?>>
            <div style="font-weight:600; font-family:'Fredoka'"><?= e($l['nama']) ?></div>
            <div class="svc-meta"><?= e($l['deskripsi']) ?></div>
            <div class="svc-price"><?= rupiah($l['harga']) ?></div>
            <div class="svc-meta">⏱ <?= e($l['durasi']) ?></div>
          </label>
        <?php endforeach; ?>
      </div>

      <div class="wizard-nav" style="display:flex; justify-content:flex-end; margin-top:28px">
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
