<?php
require_once __DIR__ . '/includes/init.php';

// jika sudah login, tawarkan lanjut ke dashboard masing-masing
$already = currentUser();
$dashMap = ['pelanggan' => 'pelanggan/dashboard.php', 'admin' => 'admin/dashboard.php', 'groomer' => 'groomer/dashboard.php'];

$base = '';
$pageTitle = 'MeongSpa — Booking Grooming Kucing';
include __DIR__ . '/includes/header.php';
?>
<style>
  .hero{padding:44px 0 34px}
  .hero-grid{display:grid; grid-template-columns:1.1fr .9fr; gap:48px; align-items:center}
  .hero h1{font-size:40px; line-height:1.1; color:var(--pine-dark); font-family:'Fredoka'; font-weight:600}
  .hero h1 span{color:var(--apricot-dark)}
  .hero-desk{background:var(--paper); border:1px solid var(--line); border-radius:24px; box-shadow:var(--shadow-lg); padding:10px}
  .hero-desk-inner{background:linear-gradient(160deg,var(--pine-tint),#fff 60%); border-radius:18px; padding:32px 24px; text-align:center}
  .flow-mini{display:flex; justify-content:center; gap:10px; margin-top:16px; flex-wrap:wrap}
  .flow-chip{background:#fff; border:1px solid var(--line); border-radius:999px; padding:6px 12px; font-size:11px; font-weight:600; color:var(--pine-dark); font-family:'JetBrains Mono'}
  .roles{padding:6px 0 60px}
  .role-tabs{display:flex; gap:10px; margin-bottom:22px; flex-wrap:wrap}
  .role-tab{flex:1; min-width:150px; border:1.5px solid var(--line); background:var(--paper); border-radius:var(--radius); padding:14px 16px; cursor:pointer; text-align:left; transition:.15s; text-decoration:none; color:var(--ink)}
  .role-tab:hover{border-color:var(--apricot)}
  .role-tab.active{border-color:var(--pine); background:var(--pine-tint); box-shadow:0 0 0 3px rgba(47,93,80,.14)}
  .role-tab .tt{font-family:'Fredoka'; font-weight:600; font-size:15px}
  .role-tab .ds{font-size:12px; color:var(--muted)}
  .panel{display:none}
  .panel.active{display:block}
  .auth-wrap{max-width:420px; margin:0 auto}
  .auth-toggle{display:flex; background:var(--pine-tint); border-radius:999px; padding:4px; margin-bottom:22px}
  .auth-toggle a{flex:1; text-align:center; border:none; background:transparent; padding:9px; border-radius:999px; font-weight:600; font-size:13px; cursor:pointer; color:var(--pine-dark); text-decoration:none}
  .auth-toggle a.active{background:var(--pine); color:#fff}
  .demo-note{font-size:12px; color:var(--muted); text-align:center; margin-top:14px}
  @media(max-width:820px){ .hero-grid{grid-template-columns:1fr} .hero h1{font-size:30px} }
</style>

<?php if ($already): ?>
  <div style="background:var(--pine); color:#fff; text-align:center; padding:10px; font-size:13px; font-weight:600">
    Sedang masuk sebagai <?= e($already['nama']) ?> (<?= e($already['role']) ?>) —
    <a href="<?= e($dashMap[$already['role']]) ?>" style="color:#fff; text-decoration:underline">lanjut ke dashboard</a>
  </div>
<?php endif; ?>

<section class="hero shell">
  <div class="hero-grid">
    <div>
      <span class="eyebrow">Booking · Bayar · Grooming · Selesai</span>
      <h1>Jadwalkan spa kucing kesayangan, <span>tanpa antre telepon.</span></h1>
      <p class="muted" style="margin-top:14px; font-size:16px; max-width:440px">
        Pilih layanan, unggah bukti bayar, dan pantau setiap tahap groomingnya — dari verifikasi admin sampai kucingmu wangi dan rapi.
      </p>
    </div>
    <div class="hero-desk">
      <div class="hero-desk-inner">
        <div class="step-paw" style="margin:0 auto; width:50px; height:50px; font-size:20px; background:var(--apricot); border-color:var(--apricot); color:#3a2210">🐾</div>
        <h3 style="margin-top:14px; font-size:17px; color:var(--pine-dark)">Satu alur, empat peran</h3>
        <p class="muted" style="font-size:13px; margin-top:6px">Pelanggan → Sistem → Admin → Groomer</p>
        <div class="flow-mini">
          <span class="flow-chip">Booking</span>
          <span class="flow-chip">Verifikasi</span>
          <span class="flow-chip">Grooming</span>
          <span class="flow-chip">Rating</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="roles shell">
  <div class="role-tabs" id="role-tabs">
    <a href="#pelanggan" class="role-tab active" data-role="pelanggan">
      <div class="tt">🐱 Pelanggan</div><div class="ds">Booking &amp; pantau status</div>
    </a>
    <a href="#admin" class="role-tab" data-role="admin">
      <div class="tt">🧾 Admin</div><div class="ds">Verifikasi pembayaran</div>
    </a>
    <a href="#groomer" class="role-tab" data-role="groomer">
      <div class="tt">✂️ Groomer</div><div class="ds">Kerjakan jadwal grooming</div>
    </a>
  </div>

  <div class="card card-pad">
    <!-- PELANGGAN -->
    <div class="panel active" id="panel-pelanggan">
      <div class="auth-wrap">
        <div class="auth-toggle">
          <a href="#login" class="active" data-mode="login">Masuk</a>
          <a href="#register" data-mode="register">Daftar Akun</a>
        </div>

        <form method="POST" action="proses/login.php" id="form-login" >
          <input type="hidden" name="role" value="pelanggan">
          <?= (($_GET['err'] ?? '') === 'login') ? '<div class="error-box">' . e($_GET['msg'] ?? 'Login gagal.') . '</div>' : '' ?>
          <div class="field"><label>Username</label><input type="text" name="username" required placeholder="mis. dina"></div>
          <div class="field"><label>Kata Sandi</label><input type="password" name="password" required placeholder="••••••••"></div>
          <button class="btn btn-primary btn-block" type="submit">Masuk &amp; Mulai Booking</button>
        </form>

        <form method="POST" action="proses/register.php" id="form-register" style="display:none">
          <?= (($_GET['err'] ?? '') === 'register') ? '<div class="error-box">' . e($_GET['msg'] ?? 'Registrasi gagal.') . '</div>' : '' ?>
          <div class="field"><label>Nama Lengkap</label><input type="text" name="nama" required placeholder="Nama kamu"></div>
          <div class="field"><label>Username</label><input type="text" name="username" required placeholder="Buat username"></div>
          <div class="field"><label>Kata Sandi</label><input type="password" name="password" required placeholder="Minimal 4 karakter"></div>
          <button class="btn btn-accent btn-block" type="submit">Registrasi &amp; Masuk</button>
        </form>

        
      </div>
    </div>

    <!-- ADMIN -->
    <div class="panel" id="panel-admin">
      <div class="auth-wrap">
        <form method="POST" action="proses/login.php">
          <input type="hidden" name="role" value="admin">
          <?= (($_GET['err'] ?? '') === 'login-admin') ? '<div class="error-box">' . e($_GET['msg'] ?? 'Login gagal.') . '</div>' : '' ?>
          <div class="field"><label>Username Admin</label><input type="text" name="username" required placeholder="admin"></div>
          <div class="field"><label>Kata Sandi</label><input type="password" name="password" required placeholder="••••••••"></div>
          <button class="btn btn-primary btn-block" type="submit">Login sebagai Admin</button>
        </form>
      
      </div>
    </div>

    <!-- GROOMER -->
    <div class="panel" id="panel-groomer">
      <div class="auth-wrap">
        <form method="POST" action="proses/login.php">
          <input type="hidden" name="role" value="groomer">
          <?= (($_GET['err'] ?? '') === 'login-groomer') ? '<div class="error-box">' . e($_GET['msg'] ?? 'Login gagal.') . '</div>' : '' ?>
          <div class="field"><label>Username Groomer</label><input type="text" name="username" required placeholder="rafi"></div>
          <div class="field"><label>Kata Sandi</label><input type="password" name="password" required placeholder="••••••••"></div>
          <button class="btn btn-primary btn-block" type="submit">Login sebagai Groomer</button>
        </form>
        
      </div>
    </div>
  </div>
</section>

<script>
  document.querySelectorAll('#role-tabs .role-tab').forEach(tab => {
    tab.addEventListener('click', (e) => {
      e.preventDefault();
      document.querySelectorAll('#role-tabs .role-tab').forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
      tab.classList.add('active');
      document.getElementById('panel-' + tab.dataset.role).classList.add('active');
    });
  });
  document.querySelectorAll('.auth-toggle a').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      document.querySelectorAll('.auth-toggle a').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const mode = btn.dataset.mode;
      document.getElementById('form-login').style.display = mode === 'login' ? 'block' : 'none';
      document.getElementById('form-register').style.display = mode === 'register' ? 'block' : 'none';
    });
  });
  <?php if (($_GET['err'] ?? '') === 'register'): ?>
    document.querySelector('.auth-toggle a[data-mode="register"]').click();
  <?php endif; ?>
  <?php if (in_array(($_GET['err'] ?? ''), ['login-admin'])): ?>
    document.querySelector('.role-tab[data-role="admin"]').click();
  <?php endif; ?>
  <?php if (in_array(($_GET['err'] ?? ''), ['login-groomer'])): ?>
    document.querySelector('.role-tab[data-role="groomer"]').click();
  <?php endif; ?>
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
