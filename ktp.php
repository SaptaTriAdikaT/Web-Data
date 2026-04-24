<?php
session_start();
require 'auth.php';
cek_login();
require 'db.php';

if (isset($_GET['hapus']) && is_admin()) {
    $kode = mysqli_real_escape_string($conn, $_GET['hapus']);
  mysqli_query($conn, "DELETE FROM data_ktp WHERE kode_ktp='$kode'");
    header("Location: ktp.php"); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_admin()) {
    $kode    = mysqli_real_escape_string($conn, trim($_POST['kode_ktp']));
  $nik     = mysqli_real_escape_string($conn, trim($_POST['nik']));
    $jenis   = mysqli_real_escape_string($conn, trim($_POST['jenis_permohonan']));
  $berlaku = mysqli_real_escape_string($conn, trim($_POST['berlakuhingga_ktp']));
    $tgl     = trim($_POST['tgl_pengajuanktp']);
  $nama_kpl = mysqli_real_escape_string($conn, trim($_POST['namakpldesa_ktp']));

    if ($_POST['mode'] === 'tambah') {
      mysqli_query($conn, "INSERT INTO data_ktp (kode_ktp,nik,jenis_permohonan,berlakuhingga_ktp,tgl_pengajuanktp,namakpldesa_ktp)
        VALUES ('$kode','$nik','$jenis','$berlaku','$tgl','$nama_kpl')");
  } else {
        mysqli_query($conn, "UPDATE data_ktp SET nik='$nik', jenis_permohonan='$jenis', berlakuhingga_ktp='$berlaku', tgl_pengajuanktp='$tgl', namakpldesa_ktp='$nama_kpl' WHERE kode_ktp='$kode'");
  }
    header("Location: ktp.php"); exit;
}

$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$where = "WHERE 1=1";
if ($search) $where .= " AND (dt.kode_ktp LIKE '%$search%' OR k.namalgkp_penduduk LIKE '%$search%' OR dt.nik LIKE '%$search%')";

$per_page = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;
$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM data_ktp dt LEFT JOIN kependudukan k ON dt.nik=k.nik $where"))[0];
$total_pages = ceil($total / $per_page);
$data = mysqli_query($conn, "SELECT dt.*, k.namalgkp_penduduk, k.tempat_lahir, k.tgl_lahir, k.jenis_kelamin FROM data_ktp dt LEFT JOIN kependudukan k ON dt.nik=k.nik $where ORDER BY dt.tgl_pengajuanktp DESC LIMIT $per_page OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data KTP</title>
<?php include 'style.php'; ?>
<?php include 'modal_style.php'; ?>
</head>
<body>
<?php include 'sidebar.php'; ?>
<main class="main">
  <div class="topbar">
    <h1>Data KTP</h1>
      <div class="user-info">Halo, <strong><?= htmlspecialchars($_SESSION['nama_admin']) ?></strong></div>
  </div>

  <?php if (is_admin()): ?>
  <div style="margin-bottom:16px">
      <button class="btn-primary" onclick="bukaModal('modal-form')">+ Tambah KTP</button>
  </div>
  <?php endif; ?>

  <div class="section">
    <div class="section-header">
        <h3>Daftar KTP</h3>
      <span class="total-info">Total: <?= number_format($total) ?> data</span>
    </div>
    <form method="GET" class="filter-bar">
        <input type="text" name="q" placeholder="Cari kode, NIK, nama..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn-filter">Cari</button>
        <a href="ktp.php" class="btn-reset">Reset</a>
    </form>
    <div style="overflow-x:auto">
      <table>
        <thead>
          <tr>
              <th>No</th><th>Kode KTP</th><th>NIK</th><th>Nama</th>
            <th>Tempat/Tgl Lahir</th><th>Jenis Permohonan</th><th>Berlaku Hingga</th><th>Tgl Pengajuan</th>
              <?php if (is_admin()): ?><th>Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($data) > 0): $no=$offset+1; while ($r = mysqli_fetch_assoc($data)): ?>
          <tr>
              <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($r['kode_ktp']) ?></td>
              <td style="font-family:monospace;font-size:12px"><?= htmlspecialchars($r['nik']) ?></td>
            <td><strong><?= htmlspecialchars($r['namalgkp_penduduk'] ?? '-') ?></strong></td>
              <td><?= htmlspecialchars($r['tempat_lahir'] ?? '-') ?>,<br><small><?= $r['tgl_lahir'] ?? '-' ?></small></td>
            <td><?= htmlspecialchars($r['jenis_permohonan']) ?></td>
              <td><?= htmlspecialchars($r['berlakuhingga_ktp']) ?></td>
            <td><?= $r['tgl_pengajuanktp'] ?></td>
              <?php if (is_admin()): ?>
              <td style="white-space:nowrap">
                  <a href="#" class="aksi-edit" onclick="bukaDetail(<?= htmlspecialchars(json_encode($r)) ?>)">Detail</a>
                <a href="#" class="aksi-edit" onclick="bukaEdit(<?= htmlspecialchars(json_encode($r)) ?>)">Edit</a>
                  <a href="ktp.php?hapus=<?= urlencode($r['kode_ktp']) ?>" class="aksi-hapus" onclick="return confirm('Hapus?')">Hapus</a>
              </td>
              <?php endif; ?>
          </tr>
          <?php endwhile; else: ?>
          <tr><td colspan="<?= is_admin() ? 9 : 8 ?>" style="text-align:center;color:#aaa;padding:28px">Tidak ada data</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <?php if ($total_pages > 1): ?>
    <div class="pagination">
        <a href="?q=<?= urlencode($search) ?>&page=<?= max(1,$page-1) ?>">&#8592; Prev</a>
      <?php for($i=1;$i<=$total_pages;$i++): if($i==1||$i==$total_pages||abs($i-$page)<=1): ?>
          <?php if($i==$page): ?><span class="active"><?= $i ?></span>
          <?php else: ?><a href="?q=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a><?php endif; ?>
        <?php elseif(abs($i-$page)==2): ?><span class="dots">...</span><?php endif; endfor; ?>
        <a href="?q=<?= urlencode($search) ?>&page=<?= min($total_pages,$page+1) ?>">Next &#8594;</a>
    </div>
    <?php endif; ?>
  </div>
</main>

<!-- Modal Form -->
<div class="modal-overlay" id="modal-form">
  <div class="modal">
    <button class="modal-close" onclick="tutupModal('modal-form')">&#x2715;</button>
      <h3 id="modal-form-title">Tambah KTP</h3>
    <form method="POST">
        <input type="hidden" name="mode" id="form-mode" value="tambah">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px 20px">
          <div class="field"><label>Kode KTP</label><input type="text" name="kode_ktp" id="f-kode" required></div>
        <div class="field"><label>Penduduk (NIK)</label>
            <select name="nik" id="f-nik" required><option value="">-- Pilih --</option>
            <?php $tmp=mysqli_query($conn,"SELECT nik,namalgkp_penduduk FROM kependudukan ORDER BY namalgkp_penduduk"); while($p=mysqli_fetch_assoc($tmp)): ?>
              <option value="<?= $p['nik'] ?>"><?= htmlspecialchars($p['nik'].' - '.$p['namalgkp_penduduk']) ?></option>
            <?php endwhile; ?></select>
        </div>
          <div class="field"><label>Jenis Permohonan</label>
          <select name="jenis_permohonan" id="f-jenis">
              <option>Baru</option><option>Perpanjangan</option>
            <option>Penggantian Rusak</option><option>Penggantian Hilang</option>
          </select></div>
          <div class="field"><label>Berlaku Hingga</label>
          <select name="berlakuhingga_ktp" id="f-berlaku">
              <option>Seumur Hidup</option><option>5 Tahun</option>
          </select></div>
          <div class="field"><label>Tgl Pengajuan</label><input type="date" name="tgl_pengajuanktp" id="f-tgl"></div>
        <div class="field"><label>Nama Kepala Desa</label><input type="text" name="namakpldesa_ktp" id="f-kpl"></div>
          <div style="grid-column:span 2;display:flex;gap:10px;margin-top:4px">
          <button type="submit" class="btn-primary" id="btn-simpan">Tambah Data</button>
            <button type="button" class="btn-secondary" onclick="tutupModal('modal-form')">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Detail -->
<div class="modal-overlay" id="modal-detail">
  <div class="modal">
    <button class="modal-close" onclick="tutupModal('modal-detail')">&#x2715;</button>
      <h3>Detail KTP</h3>
    <div class="detail-grid" id="detail-content"></div>
  </div>
</div>

<script>
function bukaModal(id){document.getElementById(id).classList.add('open');}
function tutupModal(id){document.getElementById(id).classList.remove('open');}
function bukaEdit(d){
    document.getElementById('modal-form-title').textContent='Edit KTP';
    document.getElementById('form-mode').value='edit';
    document.getElementById('btn-simpan').textContent='Simpan Perubahan';
    document.getElementById('f-kode').value=d.kode_ktp; document.getElementById('f-kode').readOnly=true;
    document.getElementById('f-nik').value=d.nik;
    document.getElementById('f-jenis').value=d.jenis_permohonan;
    document.getElementById('f-berlaku').value=d.berlakuhingga_ktp;
    document.getElementById('f-tgl').value=d.tgl_pengajuanktp;
    document.getElementById('f-kpl').value=d.namakpldesa_ktp;
    bukaModal('modal-form');
}
function bukaDetail(d){
    document.getElementById('detail-content').innerHTML=`
      <div class="detail-item"><label>Kode KTP</label><span>${d.kode_ktp}</span></div>
      <div class="detail-item"><label>NIK</label><span>${d.nik}</span></div>
      <div class="detail-item" style="grid-column:span 2"><label>Nama</label><span>${d.namalgkp_penduduk||'-'}</span></div>
      <div class="detail-item"><label>Tempat Lahir</label><span>${d.tempat_lahir||'-'}</span></div>
      <div class="detail-item"><label>Tgl Lahir</label><span>${d.tgl_lahir||'-'}</span></div>
      <div class="detail-item"><label>Jenis Kelamin</label><span>${d.jenis_kelamin||'-'}</span></div>
      <hr class="detail-divider">
      <div class="detail-item"><label>Jenis Permohonan</label><span>${d.jenis_permohonan}</span></div>
      <div class="detail-item"><label>Berlaku Hingga</label><span>${d.berlakuhingga_ktp}</span></div>
      <div class="detail-item"><label>Tgl Pengajuan</label><span>${d.tgl_pengajuanktp}</span></div>
      <div class="detail-item"><label>Nama Kepala Desa</label><span>${d.namakpldesa_ktp}</span></div>
    `;
    bukaModal('modal-detail');
}
document.querySelector('[onclick="bukaModal(\'modal-form\')"]')?.addEventListener('click',function(){
    document.getElementById('modal-form-title').textContent='Tambah KTP';
    document.getElementById('form-mode').value='tambah';
    document.getElementById('btn-simpan').textContent='Tambah Data';
    document.getElementById('f-kode').readOnly=false;
    document.querySelector('#modal-form form').reset();
});
document.querySelectorAll('.modal-overlay').forEach(function(el){
    el.addEventListener('click',function(e){if(e.target===el)el.classList.remove('open');});
});
</script>
</body>
</html>
