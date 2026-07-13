<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('pelanggan');
$user = currentUser();

$stmt = $pdo->prepare("SELECT * FROM bookings WHERE customer_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$bookings = $stmt->fetchAll();

$base = '../';
$pageTitle = 'Booking Saya — MeongSpa';
$roleBadge = 'Pelanggan · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<style>
  .catatan-box{background:var(--pine-tint); border-radius:var(--radius-sm); padding:14px; font-size:13.5px; margin-top:10px}
  .booking-card-meta{font-size:13px; color:var(--muted); margin-top:3px}
  .star-row{display:flex; gap:6px; font-size:28px}
  .star-radio{display:none}
  .star-label{color:var(--line); cursor:pointer; transition:.1s}
  .star-row:hover .star-label{color:var(--line)}
  .star-row .star-label:hover, .star-row .star-label:hover ~ .star-label{}
</style>
<main class="shell" style="padding:34px 0 80px">
  <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:26px; flex-wrap:wrap; gap:14px">
    <div>
      <span class="eyebrow">Dashboard Pelanggan</span>
      <h1 style="font-size:26px">Halo, <?= e(explode(' ', $user['nama'])[0]) ?> 👋</h1>
    </div>
    <a href="booking_1_layanan.php" class="btn btn-accent">+ Booking Baru</a>
  </div>

  <?= renderFlash() ?>

  <div class="card">
    <?php if (!$bookings): ?>
      <div class="empty-state">
        <div class="step-paw">🐾</div>
        <b>Belum ada booking</b>
        <p class="muted" style="margin-top:6px">Yuk buat booking pertama untuk kucingmu.</p>
      </div>
    <?php else: foreach ($bookings as $b): [$cls, $label] = statusMeta($b['status']); ?>
      <div class="row-item">
        <div>
          <div style="font-weight:600; font-family:'Fredoka'"><?= e($b['layanan_nama']) ?> — <?= e($b['nama_kucing']) ?></div>
          <div class="booking-card-meta"><?= e($b['tanggal']) ?> · <?= substr(e($b['jam']), 0, 5) ?> · <?= rupiah($b['harga']) ?></div>

          <?php if ($b['status'] === 'ditolak'): ?>
            <div class="catatan-box" style="background:var(--danger-tint); color:var(--danger)">Bukti pembayaran tidak valid. Silakan booking ulang dengan bukti yang benar.</div>
          <?php endif; ?>

          <?php if (!empty($b['catatan_groomer'])): ?>
            <div class="catatan-box">📝 Catatan Groomer: <?= e($b['catatan_groomer']) ?></div>
          <?php endif; ?>

          <?php if ($b['status'] === 'selesai' && $b['rating'] === null): ?>
            <div class="catatan-box">
              <b>Beri rating &amp; ulasan:</b>
              <form method="POST" action="../proses/rating.php" style="margin-top:10px">
                <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                <div class="star-row" id="stars-<?= $b['id'] ?>" style="margin-bottom:10px">
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <span class="star-label" data-v="<?= $i ?>">★</span>
                  <?php endfor; ?>
                </div>
                <input type="hidden" name="rating" id="rating-<?= $b['id'] ?>" value="0">
                <textarea name="ulasan" rows="2" placeholder="Tulis ulasanmu..." style="margin-bottom:8px"></textarea>
                <button class="btn btn-accent btn-sm" type="submit">Kirim Ulasan</button>
              </form>
            </div>
          <?php elseif ($b['rating'] !== null): ?>
            <div class="catatan-box">⭐ <?= (int)$b['rating'] ?>/5 — "<?= e($b['ulasan']) ?>"</div>
          <?php endif; ?>
        </div>
        <span class="badge <?= $cls ?>"><span class="badge-dot"></span><?= e($label) ?></span>
      </div>
    <?php endforeach; endif; ?>
  </div>
</main>
<script>
  document.querySelectorAll('.star-row').forEach(row => {
    const id = row.id.replace('stars-', '');
    const hidden = document.getElementById('rating-' + id);
    row.querySelectorAll('.star-label').forEach(star => {
      star.addEventListener('click', () => {
        const v = +star.dataset.v;
        hidden.value = v;
        row.querySelectorAll('.star-label').forEach((s, i) => s.style.color = i < v ? 'var(--amber)' : 'var(--line)');
      });
    });
  });
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
