<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('groomer');
$user = currentUser();

$jobs = $pdo->query("SELECT b.*, u.nama AS customer_nama FROM bookings b
                      JOIN users u ON u.id = b.customer_id
                      WHERE b.status IN ('dikonfirmasi','proses')
                      ORDER BY b.tanggal ASC, b.jam ASC")->fetchAll();

$base = '../';
$pageTitle = 'Jadwal Grooming — MeongSpa Groomer';
$roleBadge = 'Groomer · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<style>
  .job-item{padding:20px; border-bottom:1px solid var(--line)}
  .job-item:last-child{border-bottom:none}
  .job-top{display:flex; justify-content:space-between; align-items:flex-start; gap:14px; flex-wrap:wrap}
  .job-actions{display:flex; gap:8px; margin-top:14px; flex-wrap:wrap; align-items:center}
  .note-inline{display:none; margin-top:14px}
  .note-inline.show{display:block}
  .booking-card-meta{font-size:13px; color:var(--muted); margin-top:3px}
  .catatan-box{background:var(--pine-tint); border-radius:var(--radius-sm); padding:14px; font-size:13.5px; margin-top:10px}
  @media(max-width:700px){ .job-top{flex-direction:column} }
</style>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Dashboard Groomer</span>
  <h1 style="font-size:26px; margin-bottom:24px">Jadwal Grooming</h1>

  <?= renderFlash() ?>

  <div class="card">
    <?php if (!$jobs): ?>
      <div class="empty-state">
        <div class="step-paw">🐾</div>
        <b>Belum ada jadwal</b>
        <p class="muted" style="margin-top:6px">Jadwal baru akan muncul setelah admin mengonfirmasi pembayaran.</p>
      </div>
    <?php else: foreach ($jobs as $b): ?>
      <div class="job-item">
        <div class="job-top">
          <div>
            <div style="font-weight:600; font-family:'Fredoka'; font-size:16px"><?= e($b['nama_kucing']) ?> <span class="muted" style="font-weight:400; font-size:13px">(<?= e($b['jenis_kucing']) ?>)</span></div>
            <div class="booking-card-meta">Pemilik: <?= e($b['customer_nama']) ?> · <?= e($b['layanan_nama']) ?></div>
            <div class="booking-card-meta">🗓 <?= e($b['tanggal']) ?> · <?= substr(e($b['jam']), 0, 5) ?></div>
            <?php if (!empty($b['catatan_kucing'])): ?>
              <div class="catatan-box">🐾 Catatan pelanggan: <?= e($b['catatan_kucing']) ?></div>
            <?php endif; ?>
          </div>
          <?= $b['status'] === 'proses'
              ? '<span class="badge st-proses"><span class="badge-dot"></span>Sedang Grooming</span>'
              : '<span class="badge st-dikonfirmasi"><span class="badge-dot"></span>Terjadwal</span>' ?>
        </div>

        <div class="job-actions">
          <?php if ($b['status'] === 'dikonfirmasi'): ?>
            <form method="POST" action="../proses/groomer_update.php">
              <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
              <input type="hidden" name="aksi" value="mulai">
              <button class="btn btn-primary btn-sm" type="submit">Mulai Grooming</button>
            </form>
          <?php else: ?>
            <button class="btn btn-accent btn-sm" type="button" data-toggle-note="<?= $b['id'] ?>">Selesai Grooming</button>
          <?php endif; ?>
        </div>

        <?php if ($b['status'] === 'proses'): ?>
          <div class="note-inline" id="note-<?= $b['id'] ?>">
            <form method="POST" action="../proses/groomer_update.php">
              <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
              <input type="hidden" name="aksi" value="selesai">
              <textarea name="catatan_groomer" rows="2" placeholder="Catatan hasil grooming untuk pelanggan..."></textarea>
              <button class="btn btn-primary btn-sm" type="submit" style="margin-top:8px">Simpan &amp; Ubah Status: Selesai</button>
            </form>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; endif; ?>
  </div>
</main>
<script>
  document.querySelectorAll('[data-toggle-note]').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('note-' + btn.dataset.toggleNote).classList.add('show');
    });
  });
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
