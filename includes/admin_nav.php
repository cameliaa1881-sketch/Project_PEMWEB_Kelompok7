<?php
/** Variabel yang diharapkan: $active -> slug tab aktif */
$active = $active ?? 'verifikasi';
$tabs = [
    'verifikasi' => ['dashboard.php', '✅ Verifikasi Bayar'],
    'pelanggan'  => ['pelanggan.php', '🐱 Data Pelanggan'],
    'groomer'    => ['groomer.php', '✂️ Data Groomer'],
    'layanan'    => ['layanan.php', '🧴 Layanan Grooming'],
    'jadwal'     => ['jadwal.php', '🗓 Jadwal'],
    'laporan'    => ['laporan.php', '📊 Laporan'],
];
?>
<div class="admin-nav">
  <?php foreach ($tabs as $slug => [$href, $label]): ?>
    <a href="<?= $href ?>" class="admin-nav-tab <?= $active === $slug ? 'active' : '' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>
<style>
  .admin-nav{display:flex; gap:6px; margin-bottom:24px; flex-wrap:wrap; border-bottom:1px solid var(--line); padding-bottom:0}
  .admin-nav-tab{
    padding:10px 16px; border-radius:10px 10px 0 0; font-size:13.5px; font-weight:600; color:var(--muted);
    text-decoration:none; border:1px solid transparent; border-bottom:none; margin-bottom:-1px;
  }
  .admin-nav-tab:hover{color:var(--pine-dark)}
  .admin-nav-tab.active{color:var(--pine-dark); background:var(--paper); border-color:var(--line); border-bottom-color:var(--paper)}
</style>
