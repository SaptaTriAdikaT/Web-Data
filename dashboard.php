<?php
session_start();
require 'auth.php';
cek_login();
require 'db.php';

  $total_penduduk  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kependudukan"))[0];
  $total_kk      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM data_kk"))[0];
  $total_kelahiran = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM data_kelahiran"))[0];
  $total_kematian = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM data_kematian"))[0];
  $total_pindah    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM data_pindah"))[0];
  $total_ktp     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM data_ktp"))[0];
  $penduduk_baru = mysqli_query($conn, "SELECT nik, namalgkp_penduduk, jenis_kelamin, alamat_penduduk, status FROM kependudukan ORDER BY dikeluarkan_tgl DESC LIMIT 5");
  ?>
  
<!DOCTYPE html>
  <html lang="id">
    <head>
      <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Dashboard</title>
            <?php include 'style.php'; ?>
          </head>
        <body>
<?php include 'sidebar.php'; ?>
<main class="main">
  <div class="topbar">
      <h1>Dashboard</h1>
    <div class="user-info">Halo, <strong><?= htmlspecialchars($_SESSION['nama_admin']) ?></strong></div>
  </div>

  <div class="stats">
    <div class="stat-card">
        <div class="ico blue">👥</div>
      <div class="info">
          <div class="num"><?= number_format($total_penduduk) ?></div>
        <div class="label">Total Penduduk</div>
      </div>
    </div>
      <div class="stat-card">
        <div class="ico green">🏡</div>
          <div class="info">
            <div class="num"><?= number_format($total_kk) ?></div>
              <div class="label">Kartu Keluarga</div>
            </div>
          </div>
        <div class="stat-card">
      <div class="ico yellow">🪪</div>
        <div class="info">
        <div class="num"><?= number_format($total_ktp) ?></div>
          <div class="label">Data KTP</div>
        </div>
      </div>
        <div class="stat-card">
          <div class="ico green">👶</div>
            <div class="info">
              <div class="num"><?= number_format($total_kelahiran) ?></div>
                <div class="label">Data Kelahiran</div>
              </div>
            </div>
          <div class="stat-card">
        <div class="ico red">🕊️</div>
      <div class="info">
        <div class="num"><?= number_format($total_kematian) ?></div>
          <div class="label">Data Kematian</div>
        </div>
      </div>
        <div class="stat-card">
          <div class="ico orange">🚚</div>
            <div class="info">
              <div class="num"><?= number_format($total_pindah) ?></div>
            <div class="label">Data Pindah</div>
          </div>
        </div>
      </div>


  <div class="section">
      <h3>Penduduk Terbaru</h3>
    <div style="overflow-x:auto;margin-top:14px">
      <table>
        <thead>
            <tr>
            <th>NIK</th><th>Nama Lengkap</th><th>Jenis Kelamin</th><th>Alamat</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($penduduk_baru) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($penduduk_baru)): ?>
              <?php $s = strtolower($row['status']); $b = str_contains($s,'aktif') ? 'aktif' : (str_contains($s,'pindah') ? 'pindah' : (str_contains($s,'meninggal') ? 'meninggal' : 'other')); ?>
              <tr>
                  <td><?= htmlspecialchars($row['nik']) ?></td>
                <td><?= htmlspecialchars($row['namalgkp_penduduk']) ?></td>
                  <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                <td><?= htmlspecialchars($row['alamat_penduduk']) ?></td>
                  <td><span class="badge-status <?= $b ?>"><?= htmlspecialchars($row['status']) ?></span></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
              <tr><td colspan="5" style="text-align:center;color:#aaa;padding:24px">Belum ada data penduduk</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</body>
</html>
