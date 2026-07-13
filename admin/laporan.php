<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('admin');
$user = currentUser();

$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to']   ?? date('Y-m-t');

$paidStatuses = "('dikonfirmasi','proses','selesai')";

// ---- ringkasan ----
$stmt = $pdo->prepare("SELECT COUNT(*) total, COALESCE(SUM(harga),0) pendapatan
                        FROM bookings WHERE status IN $paidStatuses AND tanggal BETWEEN ? AND ?");
$stmt->execute([$from, $to]);
$ringkasan = $stmt->fetch();

$stmt = $pdo->prepare("SELECT COUNT(*) c FROM bookings WHERE status = 'selesai' AND tanggal BETWEEN ? AND ?");
$stmt->execute([$from, $to]);
$selesaiCount = $stmt->fetch()['c'];

$stmt = $pdo->prepare("SELECT ROUND(AVG(rating),1) r FROM bookings WHERE rating IS NOT NULL AND tanggal BETWEEN ? AND ?");
$stmt->execute([$from, $to]);
$avgRating = $stmt->fetch()['r'];

// ---- per layanan ----
$stmt = $pdo->prepare("SELECT layanan_nama, COUNT(*) jumlah, COALESCE(SUM(harga),0) pendapatan
                        FROM bookings WHERE status IN $paidStatuses AND tanggal BETWEEN ? AND ?
                        GROUP BY layanan_nama ORDER BY pendapatan DESC");
$stmt->execute([$from, $to]);
$perLayanan = $stmt->fetchAll();

// ---- per status ----
$stmt = $pdo->prepare("SELECT status, COUNT(*) jumlah FROM bookings WHERE tanggal BETWEEN ? AND ? GROUP BY status");
$stmt->execute([$from, $to]);
$perStatusRaw = $stmt->fetchAll();
$perStatus = [];
foreach ($perStatusRaw as $r) $perStatus[$r['status']] = $r['jumlah'];

$base = '../';
$pageTitle = 'Laporan — MeongSpa Admin';
$roleBadge = 'Admin · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Dashboard Admin</span>
  <h1 style="font-size:26px; margin-bottom:18px">Laporan Transaksi &amp; Pendapatan</h1>
  <?php $active = 'laporan'; include __DIR__ . '/../includes/admin_nav.php'; ?>

  <form method="GET" class="toolbar" style="align-items:flex-end">
    <div style="display:flex; gap:10px; flex-wrap:wrap">
      <div class="field" style="margin:0"><label>Dari Tanggal</label><input type="date" name="from" value="<?= e($from) ?>"></div>
      <div class="field" style="margin:0"><label>Sampai Tanggal</label><input type="date" name="to" value="<?= e($to) ?>"></div>
    </div>
    <button class="btn btn-primary btn-sm" type="submit">Terapkan</button>
  </form>

  <div class="report-grid">
    <div class="stat-card2"><div class="stat-num">Rp <?= number_format($ringkasan['pendapatan'], 0, ',', '.') ?></div><div class="stat-lbl">Total Pendapatan (valid)</div></div>
    <div class="stat-card2"><div class="stat-num"><?= (int)$ringkasan['total'] ?></div><div class="stat-lbl">Booking Terbayar</div></div>
    <div class="stat-card2"><div class="stat-num"><?= (int)$selesaiCount ?></div><div class="stat-lbl">Grooming Selesai</div></div>
    <div class="stat-card2"><div class="stat-num">⭐ <?= $avgRating ?? '—' ?></div><div class="stat-lbl">Rata-rata Rating</div></div>
  </div>

  <div class="grid-2" style="align-items:start">
    <div class="card card-pad">
      <h3 style="margin-bottom:16px; font-size:16px">Pendapatan per Layanan</h3>
      <?php if (!$perLayanan): ?>
        <p class="muted" style="font-size:13.5px">Belum ada transaksi pada periode ini.</p>
      <?php else: ?>
        <table class="data-table">
          <thead><tr><th>Layanan</th><th>Jumlah</th><th>Pendapatan</th></tr></thead>
          <tbody>
            <?php foreach ($perLayanan as $r): ?>
              <tr>
                <td><?= e($r['layanan_nama']) ?></td>
                <td><?= (int)$r['jumlah'] ?></td>
                <td><?= rupiah($r['pendapatan']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <div class="card card-pad">
      <h3 style="margin-bottom:16px; font-size:16px">Booking per Status</h3>
      <?php
        $labels = [
          'menunggu_bayar' => 'Menunggu Pembayaran', 'menunggu_verifikasi' => 'Menunggu Verifikasi',
          'ditolak' => 'Ditolak', 'dikonfirmasi' => 'Dikonfirmasi', 'proses' => 'Sedang Grooming', 'selesai' => 'Selesai',
        ];
      ?>
      <?php if (!$perStatus): ?>
        <p class="muted" style="font-size:13.5px">Belum ada booking pada periode ini.</p>
      <?php else: ?>
        <table class="data-table">
          <thead><tr><th>Status</th><th>Jumlah</th></tr></thead>
          <tbody>
            <?php foreach ($labels as $key => $label): if (empty($perStatus[$key])) continue; ?>
              <tr><td><?= badgeHtml($key) ?></td><td><?= (int)$perStatus[$key] ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</main>
<style>.stat-card2{background:var(--paper); border:1px solid var(--line); border-radius:var(--radius); padding:18px 20px}
.stat-card2 .stat-num{font-family:'Fredoka'; font-size:22px; color:var(--pine-dark)}
.stat-card2 .stat-lbl{font-size:12px; color:var(--muted); margin-top:4px}</style>
<?php include __DIR__ . '/../includes/footer.php'; ?>
