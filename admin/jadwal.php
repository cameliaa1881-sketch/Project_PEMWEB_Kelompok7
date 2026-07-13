<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('admin');
$user = currentUser();

$filter = $_GET['status'] ?? 'aktif';
$sql = "SELECT b.*, u.nama AS customer_nama FROM bookings b JOIN users u ON u.id = b.customer_id";
$params = [];
if ($filter === 'aktif') {
    $sql .= " WHERE b.status IN ('dikonfirmasi','proses')";
} elseif ($filter !== 'semua') {
    $sql .= " WHERE b.status = ?";
    $params[] = $filter;
}
$sql .= " ORDER BY b.tanggal ASC, b.jam ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jadwal = $stmt->fetchAll();

$base = '../';
$pageTitle = 'Kelola Jadwal — MeongSpa Admin';
$roleBadge = 'Admin · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Dashboard Admin</span>
  <h1 style="font-size:26px; margin-bottom:18px">Kelola Jadwal Grooming</h1>
  <?php $active = 'jadwal'; include __DIR__ . '/../includes/admin_nav.php'; ?>

  <?= renderFlash() ?>

  <div class="toolbar">
    <p class="muted" style="font-size:13.5px"><?= count($jadwal) ?> jadwal ditampilkan</p>
    <form method="GET" style="display:flex; gap:8px; align-items:center">
      <label style="margin:0; font-size:12.5px" for="status">Filter:</label>
      <select name="status" id="status" onchange="this.form.submit()" style="width:auto; padding:8px 12px">
        <option value="aktif" <?= $filter === 'aktif' ? 'selected' : '' ?>>Aktif (Terjadwal &amp; Proses)</option>
        <option value="menunggu_verifikasi" <?= $filter === 'menunggu_verifikasi' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
        <option value="selesai" <?= $filter === 'selesai' ? 'selected' : '' ?>>Selesai</option>
        <option value="ditolak" <?= $filter === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
        <option value="semua" <?= $filter === 'semua' ? 'selected' : '' ?>>Semua</option>
      </select>
    </form>
  </div>

  <div class="card" style="overflow-x:auto">
    <?php if (!$jadwal): ?>
      <div class="empty-state"><div class="step-paw">🗓</div><b>Tidak ada jadwal untuk filter ini</b></div>
    <?php else: ?>
      <table class="data-table">
        <thead><tr><th>Tanggal</th><th>Jam</th><th>Pelanggan</th><th>Kucing</th><th>Layanan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($jadwal as $b): ?>
            <tr>
              <td><?= date('d M Y', strtotime($b['tanggal'])) ?></td>
              <td class="mono"><?= substr(e($b['jam']), 0, 5) ?></td>
              <td><?= e($b['customer_nama']) ?></td>
              <td><?= e($b['nama_kucing']) ?></td>
              <td><?= e($b['layanan_nama']) ?></td>
              <td><?= badgeHtml($b['status']) ?></td>
              <td>
                <button class="btn btn-line btn-sm" onclick='openModal(<?= json_encode(['id' => $b['id'], 'tanggal' => $b['tanggal'], 'jam' => substr($b['jam'], 0, 5)]) ?>)'>Ubah Jadwal</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</main>

<div class="modal-overlay" id="modal">
  <div class="modal-box">
    <div class="modal-head">
      <h3>Ubah Jadwal</h3>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <form method="POST" action="../proses/admin_jadwal.php">
      <input type="hidden" name="id" id="f-id">
      <div class="field-row">
        <div class="field"><label>Tanggal Baru</label><input type="date" name="tanggal" id="f-tanggal" required></div>
        <div class="field"><label>Jam Baru</label><input type="time" name="jam" id="f-jam" required></div>
      </div>
      <button class="btn btn-primary btn-block" type="submit">Simpan Perubahan</button>
    </form>
  </div>
</div>

<script>
  function openModal(d) {
    document.getElementById('modal').classList.add('show');
    document.getElementById('f-id').value = d.id;
    document.getElementById('f-tanggal').value = d.tanggal;
    document.getElementById('f-jam').value = d.jam;
  }
  function closeModal() { document.getElementById('modal').classList.remove('show'); }
  document.getElementById('modal').addEventListener('click', (e) => { if (e.target.id === 'modal') closeModal(); });
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
