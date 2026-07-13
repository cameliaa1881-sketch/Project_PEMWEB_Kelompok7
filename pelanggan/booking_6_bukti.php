<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('pelanggan');
$user = currentUser();

if (empty($_SESSION['draft']['metode'])) redirect('booking_5_bayar.php');
$d = $_SESSION['draft'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_FILES['bukti']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK) {
        redirect('booking_6_bukti.php?err=' . urlencode('Unggah bukti pembayaran dulu.'));
    }
    $file = $_FILES['bukti'];
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowed, true)) {
        redirect('booking_6_bukti.php?err=' . urlencode('File harus berupa gambar (JPG/PNG/WEBP).'));
    }
    if ($file['size'] > 3 * 1024 * 1024) {
        redirect('booking_6_bukti.php?err=' . urlencode('Ukuran file maksimal 3MB.'));
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'bukti_' . $d['booking_id'] . '_' . time() . '.' . $ext;
    $dest = __DIR__ . '/../uploads/bukti/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        redirect('booking_6_bukti.php?err=' . urlencode('Gagal menyimpan file, coba lagi.'));
    }

    // ---- Sistem: status menjadi "Menunggu Verifikasi" ----
    $stmt = $pdo->prepare("UPDATE bookings SET metode_bayar = ?, bukti_bayar = ?, status = 'menunggu_verifikasi' WHERE id = ? AND customer_id = ?");
    $stmt->execute([$d['metode'], 'uploads/bukti/' . $filename, $d['booking_id'], $user['id']]);

    redirect('booking_7_selesai.php');
}

$base = '../';
$pageTitle = 'Upload Bukti Bayar — MeongSpa';
$roleBadge = 'Pelanggan · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Booking Baru — Langkah 6 dari 6 · Sistem</span>
  <h1 style="font-size:24px; margin-bottom:22px">Upload Bukti Bayar</h1>
  <?= renderStepper(6) ?>

  <div class="card card-pad">
    <?php if (!empty($_GET['err'])): ?><div class="error-box"><?= e($_GET['err']) ?></div><?php endif; ?>
    <h3 style="margin-bottom:4px">Upload Bukti Bayar</h3>
    <p class="muted" style="font-size:13.5px; margin-bottom:18px">Unggah screenshot atau foto bukti transfer/pembayaran ke Admin untuk diperiksa.</p>

    <form method="POST" enctype="multipart/form-data">
      <label class="upload-box" id="upload-box" for="f-bukti" style="cursor:pointer; display:block">
        <div style="font-size:26px; margin-bottom:8px">📤</div>
        <div id="upload-label" style="font-weight:600">Klik untuk pilih file bukti pembayaran</div>
        <div class="hint" id="upload-hint">PNG, JPG, WEBP — maks 3MB</div>
      </label>
      <input type="file" name="bukti" id="f-bukti" accept="image/*" style="display:none" required>

      <div class="wizard-nav" style="display:flex; justify-content:space-between; margin-top:28px">
        <a href="booking_5_bayar.php" class="btn btn-line">← Kembali</a>
        <button class="btn btn-primary" type="submit">Kirim Bukti Pembayaran →</button>
      </div>
    </form>
  </div>
</main>
<script>
  document.getElementById('f-bukti').addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (!file) return;
    document.getElementById('upload-box').classList.add('has-file');
    document.getElementById('upload-label').textContent = '✓ ' + file.name;
    document.getElementById('upload-hint').textContent = 'Klik untuk ganti file';
  });
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
