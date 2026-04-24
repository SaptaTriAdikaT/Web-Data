<?php
session_start();
require 'auth.php';
cek_login();
require 'db.php';

// Proses hapus data
if (isset($_GET['hapus']) && is_admin()) {
    $no = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM data_pindah WHERE no_surat_pindah='$no'");
    header("Location: pindah.php"); 
    exit;
}

// Proses tambah/edit data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_admin()) {
    $no = $_POST['no_surat_pindah'];
    $nik = $_POST['nik'];
    $alasan = $_POST['alasan_pindah'];
    $alamat = $_POST['alamat_pindah'];
    $rtrw = $_POST['rtrw_pindah'];
    $desa = $_POST['desa_pindah'];
    $kec = $_POST['kecamatan_pindah'];
    $kab = $_POST['kabupaten_pindah'];
    $prov = $_POST['provinsi_pindah'];
    $tgl = $_POST['tgl_pindah'];
    $nama_kpl = $_POST['namakpldesa_pindah'];
    $nip_kpl = $_POST['nipkpldesa_pindah'];
    
    // Escape semua input
    foreach(['no','nik','alasan','alamat','rtrw','desa','kec','kab','prov','tgl','nama_kpl','nip_kpl'] as $v) {
        $$v = mysqli_real_escape_string($conn, trim($$v));
    }
    
    // Proses insert atau update
    if ($_POST['mode'] === 'tambah') {
        mysqli_query($conn, "INSERT INTO data_pindah (no_surat_pindah,nik,alasan_pindah,alamat_pindah,`rt/rw_pindah`,desa_pindah,kecamatan_pindah,kabupaten_pindah,provinsi_pindah,tgl_pindah,namakpldesa_pindah,nipkpldesa_pindah)
            VALUES ('$no','$nik','$alasan','$alamat','$rtrw','$desa','$kec','$kab','$prov','$tgl','$nama_kpl','$nip_kpl')");
    } else {
        mysqli_query($conn, "UPDATE data_pindah SET nik='$nik',alasan_pindah='$alasan',alamat_pindah='$alamat',`rt/rw_pindah`='$rtrw',desa_pindah='$desa',kecamatan_pindah='$kec',kabupaten_pindah='$kab',provinsi_pindah='$prov',tgl_pindah='$tgl',namakpldesa_pindah='$nama_kpl',nipkpldesa_pindah='$nip_kpl' WHERE no_surat_pindah='$no'");
    }
    
    header("Location: pindah.php"); 
    exit;
}

// Proses pencarian dan pagination
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$where = "WHERE 1=1";

if ($search) {
    $where .= " AND (dp.no_surat_pindah LIKE '%$search%' OR k.namalgkp_penduduk LIKE '%$search%' OR dp.desa_pindah LIKE '%$search%')";
}

$per_page = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM data_pindah dp LEFT JOIN kependudukan k ON dp.nik=k.nik $where"))[0];
$total_pages = ceil($total / $per_page);
$data = mysqli_query($conn, "SELECT dp.*, k.namalgkp_penduduk, k.alamat_penduduk FROM data_pindah dp LEFT JOIN kependudukan k ON dp.nik=k.nik $where ORDER BY dp.tgl_pindah DESC LIMIT $per_page OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pindah</title>
    <?php include 'style.php'; ?>
    <?php include 'modal_style.php'; ?>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main">
        <div class="topbar">
            <h1>Data Pindah</h1>
            <div class="user-info">Halo, <strong><?= htmlspecialchars($_SESSION['nama_admin']) ?></strong></div>
        </div>
        
        <?php if (is_admin()): ?>
        <div style="margin-bottom:16px">
            <button class="btn-primary" onclick="bukaModal('modal-form')">+ Tambah Pindah</button>
        </div>
        <?php endif; ?>
        
        <div class="section">
            <div class="section-header">
                <h3>Daftar Pindah</h3>
                <span class="total-info">Total: <?= number_format($total) ?> data</span>
            </div>
            
            <form method="GET" class="filter-bar">
                <input type="text" name="q" placeholder="Cari no surat, nama, desa tujuan..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn-filter">Cari</button>
                <a href="pindah.php" class="btn-reset">Reset</a>
            </form>
            
            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Surat</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Alasan</th>
                            <th>Alamat Tujuan</th>
                            <th>Desa</th>
                            <th>Kecamatan</th>
                            <th>Tgl Pindah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($data) > 0): 
                            $no = $offset + 1; 
                            while($r = mysqli_fetch_assoc($data)): 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($r['no_surat_pindah']) ?></td>
                            <td style="font-family:monospace;font-size:12px"><?= htmlspecialchars($r['nik']) ?></td>
                            <td><strong><?= htmlspecialchars($r['namalgkp_penduduk'] ?? '-') ?></strong></td>
                            <td><?= htmlspecialchars($r['alasan_pindah']) ?></td>
                            <td><?= htmlspecialchars($r['alamat_pindah']) ?></td>
                            <td><?= htmlspecialchars($r['desa_pindah']) ?></td>
                            <td><?= htmlspecialchars($r['kecamatan_pindah']) ?></td>
                            <td><?= $r['tgl_pindah'] ?></td>
                            <td style="white-space:nowrap">
                                <a href="#" class="aksi-edit" onclick="bukaDetail(<?= htmlspecialchars(json_encode($r)) ?>)">Detail</a>
                                <?php if(is_admin()): ?>
                                <a href="#" class="aksi-edit" onclick="bukaEdit(<?= htmlspecialchars(json_encode($r)) ?>)">Edit</a>
                                <a href="pindah.php?hapus=<?= urlencode($r['no_surat_pindah']) ?>" class="aksi-hapus" onclick="return confirm('Hapus?')">Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="10" style="text-align:center;color:#aaa;padding:28px">Tidak ada data</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if($total_pages > 1): ?>
            <div class="pagination">
                <a href="?q=<?= urlencode($search) ?>&page=<?= max(1, $page-1) ?>">&#8592; Prev</a>
                <?php for($i = 1; $i <= $total_pages; $i++): 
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
            <h3 id="modal-form-title">Tambah Pindah</h3>
            
            <form method="POST">
                <input type="hidden" name="mode" id="form-mode" value="tambah">
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px 20px">
                    <div class="field">
                        <label>No Surat Pindah</label>
                        <input type="text" name="no_surat_pindah" id="f-no" required>
                    </div>
                    
                    <div class="field">
                        <label>Penduduk (NIK)</label>
                        <select name="nik" id="f-nik" required>
                            <option value="">-- Pilih --</option>
                            <?php 
                            $tmp = mysqli_query($conn, "SELECT nik,namalgkp_penduduk FROM kependudukan WHERE status='Aktif' ORDER BY namalgkp_penduduk"); 
                            while($p = mysqli_fetch_assoc($tmp)): 
                            ?>
                            <option value="<?= $p['nik'] ?>"><?= htmlspecialchars($p['nik'].' - '.$p['namalgkp_penduduk']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="field" style="grid-column:span 2">
                        <label>Alasan Pindah</label>
                        <input type="text" name="alasan_pindah" id="f-alasan">
                    </div>
                    
                    <div class="field" style="grid-column:span 2">
                        <label>Alamat Tujuan</label>
                        <input type="text" name="alamat_pindah" id="f-alamat">
                    </div>
                    
                    <div class="field">
                        <label>RT/RW Tujuan</label>
                        <input type="text" name="rtrw_pindah" id="f-rtrw" placeholder="001/002">
                    </div>
                    
                    <div class="field">
                        <label>Desa Tujuan</label>
                        <input type="text" name="desa_pindah" id="f-desa">
                    </div>
                    
                    <div class="field">
                        <label>Kecamatan</label>
                        <input type="text" name="kecamatan_pindah" id="f-kec">
                    </div>
                    
                    <div class="field">
                        <label>Kabupaten/Kota</label>
                        <input type="text" name="kabupaten_pindah" id="f-kab">
                    </div>
                    
                    <div class="field">
                        <label>Provinsi</label>
                        <input type="text" name="provinsi_pindah" id="f-prov">
                    </div>
                    
                    <div class="field">
                        <label>Tgl Pindah</label>
                        <input type="date" name="tgl_pindah" id="f-tgl">
                    </div>
                    
                    <div class="field">
                        <label>Nama Kepala Desa</label>
                        <input type="text" name="namakpldesa_pindah" id="f-kpl">
                    </div>
                    
                    <div class="field">
                        <label>NIP Kepala Desa</label>
                        <input type="text" name="nipkpldesa_pindah" id="f-nip">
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
            <h3>Detail Pindah</h3>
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
        document.getElementById('modal-form-title').textContent = 'Edit Pindah';
        document.getElementById('form-mode').value = 'edit';
        document.getElementById('btn-simpan').textContent = 'Simpan Perubahan';
        document.getElementById('f-no').value = d.no_surat_pindah;
        document.getElementById('f-no').readOnly = true;
        document.getElementById('f-nik').value = d.nik;
        document.getElementById('f-alasan').value = d.alasan_pindah;
        document.getElementById('f-alamat').value = d.alamat_pindah;
        document.getElementById('f-rtrw').value = d['rt/rw_pindah'] || '';
        document.getElementById('f-desa').value = d.desa_pindah;
        document.getElementById('f-kec').value = d.kecamatan_pindah;
        document.getElementById('f-kab').value = d.kabupaten_pindah;
        document.getElementById('f-prov').value = d.provinsi_pindah;
        document.getElementById('f-tgl').value = d.tgl_pindah;
        document.getElementById('f-kpl').value = d.namakpldesa_pindah;
        document.getElementById('f-nip').value = d.nipkpldesa_pindah;
        bukaModal('modal-form');
    }

    function bukaDetail(d) {
        document.getElementById('detail-content').innerHTML = `
            <div class="detail-item"><label>No Surat</label><span>${d.no_surat_pindah}</span></div>
            <div class="detail-item"><label>Tgl Pindah</label><span>${d.tgl_pindah}</span></div>
            <div class="detail-item"><label>NIK</label><span>${d.nik}</span></div>
            <div class="detail-item"><label>Nama</label><span>${d.namalgkp_penduduk || '-'}</span></div>
            <div class="detail-item" style="grid-column:span 2"><label>Alasan Pindah</label><span>${d.alasan_pindah}</span></div>
            <hr class="detail-divider">
            <div class="detail-item" style="grid-column:span 2"><label>Alamat Tujuan</label><span>${d.alamat_pindah}, RT/RW ${d['rt/rw_pindah'] || '-'}</span></div>
            <div class="detail-item"><label>Desa Tujuan</label><span>${d.desa_pindah}</span></div>
            <div class="detail-item"><label>Kecamatan</label><span>${d.kecamatan_pindah}</span></div>
            <div class="detail-item"><label>Kabupaten/Kota</label><span>${d.kabupaten_pindah}</span></div>
            <div class="detail-item"><label>Provinsi</label><span>${d.provinsi_pindah}</span></div>
            <hr class="detail-divider">
            <div class="detail-item"><label>Nama Kepala Desa</label><span>${d.namakpldesa_pindah}</span></div>
            <div class="detail-item"><label>NIP Kepala Desa</label><span>${d.nipkpldesa_pindah}</span></div>
        `;
        bukaModal('modal-detail');
    }

    // Reset form saat membuka modal tambah
    document.querySelector('[onclick="bukaModal(\'modal-form\')"]')?.addEventListener('click', function() {
        document.getElementById('modal-form-title').textContent = 'Tambah Pindah';
        document.getElementById('form-mode').value = 'tambah';
        document.getElementById('btn-simpan').textContent = 'Tambah Data';
        document.getElementById('f-no').readOnly = false;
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