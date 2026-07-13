<?php
require_once __DIR__ . '/../includes/init.php';
requireRole('admin');
$user = currentUser();

$groomers = $pdo->query("SELECT * FROM users WHERE role = 'groomer' ORDER BY created_at DESC")->fetchAll();

$base = '../';
$pageTitle = 'Data Groomer — MeongSpa Admin';
$roleBadge = 'Admin · ' . $user['nama'];
$showLogout = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="shell" style="padding:34px 0 80px">
  <span class="eyebrow">Dashboard Admin</span>
  <h1 style="font-size:26px; margin-bottom:18px">Kelola Data Groomer</h1>
  <?php $active = 'groomer'; include __DIR__ . '/../includes/admin_nav.php'; ?>

  <?= renderFlash() ?>

  <div class="toolbar">
    <p class="muted" style="font-size:13.5px"><?= count($groomers) ?> akun groomer terdaftar</p>
    <button class="btn btn-accent btn-sm" onclick="openModal('tambah')">+ Tambah Groomer</button>
  </div>

  <div class="card" style="overflow-x:auto">
    <?php if (!$groomers): ?>
      <div class="empty-state"><div class="step-paw">✂️</div><b>Belum ada groomer</b></div>
    <?php else: ?>
      <table class="data-table">
        <thead><tr><th>Nama</th><th>Username</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($groomers as $g): ?>
            <tr>
              <td style="font-weight:600"><?= e($g['nama']) ?></td>
              <td class="mono"><?= e($g['username']) ?></td>
              <td class="muted"><?= date('d M Y', strtotime($g['created_at'])) ?></td>
              <td>
                <div class="table-actions">
                  <button class="btn btn-line btn-sm" onclick='openModal("edit", <?= json_encode($g) ?>)'>Edit</button>
                  <form method="POST" action="../proses/admin_groomer.php" onsubmit="return confirm('Hapus akun groomer ini?')">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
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
      <h3 id="modal-title">Tambah Groomer</h3>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <form method="POST" action="../proses/admin_groomer.php" id="modal-form">
      <input type="hidden" name="aksi" id="f-aksi" value="tambah">
      <input type="hidden" name="id" id="f-id" value="">
      <div class="field"><label>Nama Lengkap</label><input type="text" name="nama" id="f-nama" required></div>
      <div class="field"><label>Username</label><input type="text" name="username" id="f-username" required></div>
      <div class="field">
        <label>Kata Sandi</label>
        <input type="password" name="password" id="f-password" placeholder="Minimal 4 karakter">
        <p class="hint" id="f-pass-hint" style="display:none">Kosongkan jika tidak ingin mengganti kata sandi.</p>
      </div>
      <button class="btn btn-primary btn-block" type="submit">Simpan</button>
    </form>
  </div>
</div>

<script>
  function openModal(mode, data) {
    document.getElementById('modal').classList.add('show');
    document.getElementById('f-aksi').value = mode;
    document.getElementById('f-password').required = mode === 'tambah';
    document.getElementById('f-pass-hint').style.display = mode === 'edit' ? 'block' : 'none';
    if (mode === 'edit') {
      document.getElementById('modal-title').textContent = 'Edit Groomer';
      document.getElementById('f-id').value = data.id;
      document.getElementById('f-nama').value = data.nama;
      document.getElementById('f-username').value = data.username;
      document.getElementById('f-password').value = '';
    } else {
      document.getElementById('modal-title').textContent = 'Tambah Groomer';
      document.getElementById('modal-form').reset();
      document.getElementById('f-id').value = '';
    }
  }
  function closeModal() { document.getElementById('modal').classList.remove('show'); }
  document.getElementById('modal').addEventListener('click', (e) => { if (e.target.id === 'modal') closeModal(); });
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
