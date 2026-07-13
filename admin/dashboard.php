<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('admin');
$user = currentUser();

$pending = $pdo->query("SELECT * FROM bookings WHERE status = 'menunggu_verifikasi' ORDER BY created_at ASC")->fetchAll();
$statPending = count($pending);
$statOk = $pdo->query("SELECT COUNT(*) c FROM bookings WHERE status IN ('dikonfirmasi','proses','selesai')")->fetch()['c'];
$statReject = $pdo->query("SELECT COUNT(*) c FROM bookings WHERE status = 'ditolak'")->fetch()['c'];

$base = '../';
$pageTitle = 'Verifikasi Pembayaran — MeongSpa Admin';
$roleBadge = 'Admin · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<style>
  .stat-row{display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:28px}
  .stat-card{background:var(--paper); border:1px solid var(--line); border-radius:var(--radius); padding:18px 20px}
  .stat-num{font-family:'Fredoka'; font-size:28px; color:var(--pine-dark)}
  .stat-lbl{font-size:12.5px; color:var(--muted); margin-top:2px}
  .proof-thumb{width:64px; height:64px; border-radius:12px; object-fit:cover; border:1px solid var(--line); cursor:pointer}
  .queue-item{display:grid; grid-template-columns:auto 1fr auto; gap:16px; align-items:center; padding:18px 20px; border-bottom:1px solid var(--line)}
  .queue-item:last-child{border-bottom:none}
  .actions{display:flex; gap:8px}
  .lightbox{position:fixed; inset:0; background:rgba(31,42,36,.8); display:none; align-items:center; justify-content:center; z-index:200; padding:30px}
  .lightbox.show{display:flex}
  .lightbox img{max-width:90vw; max-height:85vh; border-radius:12px}
  .booking-card-meta{font-size:13px; color:var(--muted); margin-top:3px}
  @media(max-width:760px){ .stat-row{grid-template-columns:1fr} .queue-item{grid-template-columns:1fr; text-align:left} }
</style>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Dashboard Admin</span>
  <h1 style="font-size:26px; margin-bottom:18px">Cek &amp; Verifikasi Pembayaran</h1>
  <?php $active = 'verifikasi'; include __DIR__ . '/../includes/admin_nav.php'; ?>

  <?= renderFlash() ?>

  <div class="stat-row">
    <div class="stat-card"><div class="stat-num"><?= $statPending ?></div><div class="stat-lbl">Menunggu Verifikasi</div></div>
    <div class="stat-card"><div class="stat-num"><?= $statOk ?></div><div class="stat-lbl">Sudah Dikonfirmasi</div></div>
    <div class="stat-card"><div class="stat-num"><?= $statReject ?></div><div class="stat-lbl">Ditolak</div></div>
  </div>

  <div class="card">
    <?php if (!$pending): ?>
      <div class="empty-state">
        <div class="step-paw">✅</div>
        <b>Semua pembayaran sudah diperiksa</b>
        <p class="muted" style="margin-top:6px">Antrean verifikasi kosong untuk saat ini.</p>
      </div>
    <?php else: foreach ($pending as $b): ?>
      <div class="queue-item">
        <img class="proof-thumb" src="../<?= e($b['bukti_bayar']) ?>" data-src="../<?= e($b['bukti_bayar']) ?>" title="Lihat bukti pembayaran">
        <div>
          <div style="font-weight:600; font-family:'Fredoka'">
            <?php
              $cust = $pdo->prepare("SELECT nama FROM users WHERE id = ?");
              $cust->execute([$b['customer_id']]);
              echo e($cust->fetch()['nama'] ?? 'Pelanggan');
            ?> — <?= e($b['nama_kucing']) ?> (<?= e($b['jenis_kucing']) ?>)
          </div>
          <div class="booking-card-meta"><?= e($b['layanan_nama']) ?> · <?= rupiah($b['harga']) ?> · via <?= e($b['metode_bayar']) ?></div>
          <div class="booking-card-meta">Jadwal: <?= e($b['tanggal']) ?> · <?= substr(e($b['jam']), 0, 5) ?></div>
        </div>
        <div class="actions">
          <form method="POST" action="../proses/admin_verifikasi.php">
            <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
            <input type="hidden" name="aksi" value="tolak">
            <button class="btn btn-danger btn-sm" type="submit">Tolak</button>
          </form>
          <form method="POST" action="../proses/admin_verifikasi.php">
            <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
            <input type="hidden" name="aksi" value="valid">
            <button class="btn btn-primary btn-sm" type="submit">Konfirmasi Valid</button>
          </form>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</main>

<div class="lightbox" id="lightbox"><img id="lightbox-img" src=""></div>
<script>
  document.querySelectorAll('.proof-thumb').forEach(img => {
    img.addEventListener('click', () => {
      document.getElementById('lightbox-img').src = img.dataset.src;
      document.getElementById('lightbox').classList.add('show');
    });
  });
  document.getElementById('lightbox').addEventListener('click', () => document.getElementById('lightbox').classList.remove('show'));
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
