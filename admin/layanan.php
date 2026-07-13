<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('admin');
$user = currentUser();

$layananList = $pdo->query("SELECT * FROM layanan ORDER BY harga ASC")->fetchAll();

$base = '../';
$pageTitle = 'Layanan Grooming — MeongSpa Admin';
$roleBadge = 'Admin · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Dashboard Admin</span>
  <h1 style="font-size:26px; margin-bottom:18px">Kelola Layanan Grooming</h1>
  <?php $active = 'layanan'; include __DIR__ . '/../includes/admin_nav.php'; ?>

  <?= renderFlash() ?>

  <div class="toolbar">
    <p class="muted" style="font-size:13.5px"><?= count($layananList) ?> layanan tersedia</p>
    <button class="btn btn-accent btn-sm" onclick="openModal('tambah')">+ Tambah Layanan</button>
  </div>

  <div class="card" style="overflow-x:auto">
    <?php if (!$layananList): ?>
      <div class="empty-state"><div class="step-paw">🧴</div><b>Belum ada layanan</b></div>
    <?php else: ?>
      <table class="data-table">
        <thead><tr><th>Layanan</th><th>Harga</th><th>Durasi</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($layananList as $l): ?>
            <tr>
              <td style="font-weight:600"><?= e($l['nama']) ?></td>
              <td><?= rupiah($l['harga']) ?></td>
              <td><?= e($l['durasi']) ?></td>
              <td class="muted" style="max-width:260px"><?= e($l['deskripsi']) ?></td>
              <td>
                <div class="table-actions">
                  <button class="btn btn-line btn-sm" onclick='openModal("edit", <?= json_encode($l) ?>)'>Edit</button>
                  <form method="POST" action="../proses/admin_layanan.php" onsubmit="return confirm('Hapus layanan ini?')">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= e($l['id']) ?>">
                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                  </form>
                </div>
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
      <h3 id="modal-title">Tambah Layanan</h3>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <form method="POST" action="../proses/admin_layanan.php" id="modal-form">
      <input type="hidden" name="aksi" id="f-aksi" value="tambah">
      <input type="hidden" name="id" id="f-id" value="">
      <div class="field"><label>Nama Layanan</label><input type="text" name="nama" id="f-nama" required></div>
      <div class="field-row">
        <div class="field"><label>Harga (Rp)</label><input type="number" name="harga" id="f-harga" min="1000" step="1000" required></div>
        <div class="field"><label>Durasi</label><input type="text" name="durasi" id="f-durasi" placeholder="mis. 60 menit" required></div>
      </div>
      <div class="field"><label>Deskripsi</label><textarea name="deskripsi" id="f-deskripsi" rows="2"></textarea></div>
      <button class="btn btn-primary btn-block" type="submit">Simpan</button>
    </form>
  </div>
</div>

<script>
  function openModal(mode, data) {
    document.getElementById('modal').classList.add('show');
    document.getElementById('f-aksi').value = mode;
    if (mode === 'edit') {
      document.getElementById('modal-title').textContent = 'Edit Layanan';
      document.getElementById('f-id').value = data.id;
      document.getElementById('f-nama').value = data.nama;
      document.getElementById('f-harga').value = data.harga;
      document.getElementById('f-durasi').value = data.durasi;
      document.getElementById('f-deskripsi').value = data.deskripsi;
    } else {
      document.getElementById('modal-title').textContent = 'Tambah Layanan';
      document.getElementById('modal-form').reset();
      document.getElementById('f-id').value = '';
    }
  }
  function closeModal() { document.getElementById('modal').classList.remove('show'); }
  document.getElementById('modal').addEventListener('click', (e) => { if (e.target.id === 'modal') closeModal(); });
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
