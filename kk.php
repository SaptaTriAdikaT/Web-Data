<?php
session_start();
require 'auth.php';
cek_login();
require 'db.php';

// Proses hapus data
if (isset($_GET['hapus']) && is_admin()) {
    $kode = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM data_kk WHERE kode_kk='$kode'");
    header("Location: kk.php"); 
    exit;
}

// Proses tambah/edit data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_admin()) {
    $kode = trim($_POST['kode_kk']);
    $nik = trim($_POST['nik']);
    $alamat = trim($_POST['alamat_kk']);
    $rtrw = trim($_POST['rt_rw_kk']);
    $desa = trim($_POST['desa_kk']);
    $kec = trim($_POST['kecamatan_kk']);
    $kab = trim($_POST['kabupaten_kk']);
    $kodepos = trim($_POST['kodepos_kk']);
    $prov = trim($_POST['provinsi_kk']);
    $ttd_nama = trim($_POST['ttd_nama']);
    $ttd_nip = trim($_POST['ttd_nip']);
    $tgl_req = trim($_POST['tgl_permohonankk']);
    $tgl_kel = trim($_POST['dikeluarkan_tgl']);

    // Proses insert atau update
    if ($_POST['mode'] === 'tambah') {
        mysqli_query($conn, "INSERT INTO data_kk (kode_kk,nik,alamat_kk,rt_rw_kk,desa_kk,kecamatan_kk,kabupaten_kk,kodepos_kk,provinsi_kk,ttd_nama,ttd_nip,tgl_permohonankk,dikeluarkan_tgl)
            VALUES ('$kode','$nik','$alamat','$rtrw','$desa','$kec','$kab','$kodepos','$prov','$ttd_nama','$ttd_nip','$tgl_req','$tgl_kel')");
    } else {
        mysqli_query($conn, "UPDATE data_kk SET nik='$nik',alamat_kk='$alamat',rt_rw_kk='$rtrw',desa_kk='$desa',kecamatan_kk='$kec',kabupaten_kk='$kab',kodepos_kk='$kodepos',provinsi_kk='$prov',ttd_nama='$ttd_nama',ttd_nip='$ttd_nip',tgl_permohonankk='$tgl_req',dikeluarkan_tgl='$tgl_kel' 
            WHERE kode_kk='$kode'");
    }
    
    header("Location: kk.php"); 
    exit;
}

// Proses pencarian dan pagination
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$where = "WHERE 1=1";

if ($search) {
    $where .= " AND (dk.kode_kk LIKE '%$search%' OR k.namalgkp_penduduk LIKE '%$search%' OR dk.desa_kk LIKE '%$search%')";
}

$per_page = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM data_kk dk LEFT JOIN kependudukan k ON dk.nik=k.nik $where"))[0];
$total_pages = ceil($total / $per_page);

$data = mysqli_query($conn, "SELECT dk.*, k.namalgkp_penduduk FROM data_kk dk LEFT JOIN kependudukan k ON dk.nik=k.nik $where ORDER BY dk.dikeluarkan_tgl DESC LIMIT $per_page OFFSET $offset");

$penduduk_list = mysqli_query($conn, "SELECT nik, namalgkp_penduduk FROM kependudukan ORDER BY namalgkp_penduduk ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Keluarga</title>
    <?php include 'style.php'; ?>
    <?php include 'modal_style.php'; ?>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main">
        <div class="topbar">
            <h1>Kartu Keluarga</h1>
            <div class="user-info">Halo, <strong><?= htmlspecialchars($_SESSION['nama_admin']) ?></strong></div>
        </div>

        <?php if (is_admin()): ?>
        <div style="margin-bottom:16px">
            <button class="btn-primary" onclick="bukaModal('modal-form')">+ Tambah KK</button>
        </div>
        <?php endif; ?>

        <div class="section">
            <div class="section-header">
                <h3>Daftar Kartu Keluarga</h3>
                <span class="total-info">Total: <?= number_format($total) ?> KK</span>
            </div>
            
            <form method="GET" class="filter-bar">
                <input type="text" name="q" placeholder="Cari kode KK, nama, desa..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn-filter">Cari</button>
                <a href="kk.php" class="btn-reset">Reset</a>
            </form>
            
            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode KK</th>
                            <th>NIK</th>
                            <th>Nama Kepala Keluarga</th>
                            <th>Alamat</th>
                            <th>Desa</th>
                            <th>Kecamatan</th>
                            <th>Tgl Dikeluarkan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($data) > 0): 
                            $no = $offset + 1; 
                            while ($r = mysqli_fetch_assoc($data)): 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($r['kode_kk']) ?></td>
                            <td style="font-family:monospace;font-size:12px"><?= htmlspecialchars($r['nik']) ?></td>
                            <td><strong><?= htmlspecialchars($r['namalgkp_penduduk'] ?? '-') ?></strong></td>
                            <td><?= htmlspecialchars($r['alamat_kk']) ?></td>
                            <td><?= htmlspecialchars($r['desa_kk']) ?></td>
                            <td><?= htmlspecialchars($r['kecamatan_kk']) ?></td>
                            <td><?= $r['dikeluarkan_tgl'] ?></td>
                            <td style="white-space:nowrap">
                                <a href="#" class="aksi-edit" onclick="bukaDetail(<?= htmlspecialchars(json_encode($r)) ?>)">Detail</a>
                                <?php if (is_admin()): ?>
                                <a href="#" class="aksi-edit" onclick="bukaEdit(<?= htmlspecialchars(json_encode($r)) ?>)">Edit</a>
                                <a href="kk.php?hapus=<?= urlencode($r['kode_kk']) ?>" class="aksi-hapus" onclick="return confirm('Hapus KK ini?')">Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="9" style="text-align:center;color:#aaa;padding:28px">Tidak ada data</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <a href="?q=<?= urlencode($search) ?>&page=<?= max(1, $page-1) ?>">&#8592; Prev</a>
                <?php for ($i = 1; $i <= $total_pages; $i++): 
                    if($i == 1 || $i == $total_pages || abs($i - $page) <= 1): 
                ?>
                    <?php if($i == $page): ?>
                    <span class="active"><?= $i ?></span>
                    <?php else: ?>
                    <a href="?q=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php elseif(abs($i - $page) == 2): ?>
                    <span class="dots">...</span>
                <?php endif; 
                endfor; ?>
                <a href="?q=<?= urlencode($search) ?>&page=<?= min($total_pages, $page+1) ?>">Next &#8594;</a>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal Form -->
    <div class="modal-overlay" id="modal-form">
        <div class="modal">
            <button class="modal-close" onclick="tutupModal('modal-form')">&#x2715;</button>
            <h3 id="modal-form-title">Tambah KK</h3>
            
            <form method="POST">
                <input type="hidden" name="mode" id="form-mode" value="tambah">
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px 20px">
                    <div class="field">
                        <label>Kode KK</label>
                        <input type="text" name="kode_kk" id="f-kode" required>
                    </div>
                    
                    <div class="field">
                        <label>Kepala Keluarga (NIK)</label>
                        <select name="nik" id="f-nik" required>
                            <option value="">-- Pilih --</option>
                            <?php while ($p = mysqli_fetch_assoc($penduduk_list)): ?>
                            <option value="<?= $p['nik'] ?>"><?= htmlspecialchars($p['nik'].' - '.$p['namalgkp_penduduk']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="field" style="grid-column:span 2">
                        <label>Alamat</label>
                        <input type="text" name="alamat_kk" id="f-alamat">
                    </div>
                    
                    <div class="field">
                        <label>RT/RW</label>
                        <input type="text" name="rt_rw_kk" id="f-rtrw" placeholder="001/002">
                    </div>
                    
                    <div class="field">
                        <label>Desa/Kelurahan</label>
                        <input type="text" name="desa_kk" id="f-desa">
                    </div>
                    
                    <div class="field">
                        <label>Kecamatan</label>
                        <input type="text" name="kecamatan_kk" id="f-kec">
                    </div>
                    
                    <div class="field">
                        <label>Kabupaten/Kota</label>
                        <input type="text" name="kabupaten_kk" id="f-kab">
                    </div>
                    
                    <div class="field">
                        <label>Provinsi</label>
                        <input type="text" name="provinsi_kk" id="f-prov">
                    </div>
                    
                    <div class="field">
                        <label>Kode Pos</label>
                        <input type="text" name="kodepos_kk" id="f-kodepos">
                    </div>
                    
                    <div class="field">
                        <label>Nama Penandatangan</label>
                        <input type="text" name="ttd_nama" id="f-ttdnama">
                    </div>
                    
                    <div class="field">
                        <label>NIP Penandatangan</label>
                        <input type="text" name="ttd_nip" id="f-ttdnip">
                    </div>
                    
                    <div class="field">
                        <label>Tgl Permohonan</label>
                        <input type="date" name="tgl_permohonankk" id="f-tglreq">
                    </div>
                    
                    <div class="field">
                        <label>Tgl Dikeluarkan</label>
                        <input type="date" name="dikeluarkan_tgl" id="f-tglkel">
                    </div>
                    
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
            <h3>Detail Kartu Keluarga</h3>
            <div class="detail-grid" id="detail-content"></div>
        </div>
    </div>

    <script>
    function bukaModal(id) {
        document.getElementById(id).classList.add('open');
    }

    function tutupModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    function bukaEdit(d) {
        document.getElementById('modal-form-title').textContent = 'Edit KK';
        document.getElementById('form-mode').value = 'edit';
        document.getElementById('btn-simpan').textContent = 'Simpan Perubahan';
        document.getElementById('f-kode').value = d.kode_kk;
        document.getElementById('f-kode').readOnly = true;
        document.getElementById('f-nik').value = d.nik;
        document.getElementById('f-alamat').value = d.alamat_kk;
        document.getElementById('f-rtrw').value = d.rt_rw_kk;
        document.getElementById('f-desa').value = d.desa_kk;
        document.getElementById('f-kec').value = d.kecamatan_kk;
        document.getElementById('f-kab').value = d.kabupaten_kk;
        document.getElementById('f-prov').value = d.provinsi_kk;
        document.getElementById('f-kodepos').value = d.kodepos_kk;
        document.getElementById('f-ttdnama').value = d.ttd_nama;
        document.getElementById('f-ttdnip').value = d.ttd_nip;
        document.getElementById('f-tglreq').value = d.tgl_permohonankk;
        document.getElementById('f-tglkel').value = d.dikeluarkan_tgl;
        bukaModal('modal-form');
    }

    function bukaDetail(d) {
        document.getElementById('detail-content').innerHTML = `
            <div class="detail-item"><label>Kode KK</label><span>${d.kode_kk}</span></div>
            <div class="detail-item"><label>NIK Kepala Keluarga</label><span>${d.nik}</span></div>
            <div class="detail-item" style="grid-column:span 2"><label>Nama Kepala Keluarga</label><span>${d.namalgkp_penduduk || '-'}</span></div>
            <hr class="detail-divider">
            <div class="detail-item" style="grid-column:span 2"><label>Alamat</label><span>${d.alamat_kk}, RT/RW ${d.rt_rw_kk}</span></div>
            <div class="detail-item"><label>Desa/Kelurahan</label><span>${d.desa_kk}</span></div>
            <div class="detail-item"><label>Kecamatan</label><span>${d.kecamatan_kk}</span></div>
            <div class="detail-item"><label>Kabupaten/Kota</label><span>${d.kabupaten_kk}</span></div>
            <div class="detail-item"><label>Provinsi</label><span>${d.provinsi_kk}</span></div>
            <div class="detail-item"><label>Kode Pos</label><span>${d.kodepos_kk}</span></div>
            <hr class="detail-divider">
            <div class="detail-item"><label>Nama Penandatangan</label><span>${d.ttd_nama}</span></div>
            <div class="detail-item"><label>NIP Penandatangan</label><span>${d.ttd_nip}</span></div>
            <div class="detail-item"><label>Tgl Permohonan</label><span>${d.tgl_permohonankk}</span></div>
            <div class="detail-item"><label>Tgl Dikeluarkan</label><span>${d.dikeluarkan_tgl}</span></div>
        `;
        bukaModal('modal-detail');
    }

    // Reset form saat membuka modal tambah
    document.querySelector('[onclick="bukaModal(\'modal-form\')"]')?.addEventListener('click', function() {
        document.getElementById('modal-form-title').textContent = 'Tambah KK';
        document.getElementById('form-mode').value = 'tambah';
        document.getElementById('btn-simpan').textContent = 'Tambah Data';
        document.getElementById('f-kode').readOnly = false;
        document.querySelector('#modal-form form').reset();
    });

    // Tutup modal saat klik overlay
    document.querySelectorAll('.modal-overlay').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (e.target === el) {
                el.classList.remove('open');
            }
        });
    });
    </script>
</body>
</html>