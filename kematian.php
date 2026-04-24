<?php
session_start();
require 'auth.php';
cek_login();
require 'db.php';

// Proses hapus data
if (isset($_GET['hapus']) && is_admin()) {
    $no = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM data_kematian WHERE no_surat_kematian='$no'");
    header("Location: kematian.php"); 
    exit;
}

// Proses tambah/edit data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_admin()) {
    $no = $_POST['no_surat_kematian'];
    $nik = $_POST['nik'];
    $tempat = $_POST['tempat_meninggal'];
    $hari = $_POST['hari_meninggal'];
    $tgl = $_POST['tgl_meninggal'];
    $usia = $_POST['usia_meninggal'];
    $sebab = $_POST['penyebab_meninggal'];
    $tgl_req = $_POST['tglpengajuan_kematian'];
    $nama_kpl = $_POST['namakpldesa_mt'];
    $nip_kpl = $_POST['nipkpldesa_mt'];
    
    // Escape semua input
    foreach(['no','nik','tempat','hari','tgl','usia','sebab','tgl_req','nama_kpl','nip_kpl'] as $v) {
        $$v = mysqli_real_escape_string($conn, trim($$v));
    }
    
    // Proses insert atau update
    if ($_POST['mode'] === 'tambah') {
        mysqli_query($conn, "INSERT INTO data_kematian (no_surat_kematian,nik,tempat_meninggal,hari_meninggal,tgl_meninggal,usia_meninggal,penyebab_meninggal,tglpengajuan_kematian,namakpldesa_mt,nipkpldesa_mt)
            VALUES ('$no','$nik','$tempat','$hari','$tgl','$usia','$sebab','$tgl_req','$nama_kpl','$nip_kpl')");
    } else {
        mysqli_query($conn, "UPDATE data_kematian SET nik='$nik',tempat_meninggal='$tempat',hari_meninggal='$hari',tgl_meninggal='$tgl',usia_meninggal='$usia',penyebab_meninggal='$sebab',tglpengajuan_kematian='$tgl_req',namakpldesa_mt='$nama_kpl',nipkpldesa_mt='$nip_kpl' WHERE no_surat_kematian='$no'");
    }
    
    header("Location: kematian.php"); 
    exit;
}

// Proses pencarian dan pagination
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$where = "WHERE 1=1";

if ($search) {
    $where .= " AND (dm.no_surat_kematian LIKE '%$search%' OR k.namalgkp_penduduk LIKE '%$search%' OR dm.nik LIKE '%$search%')";
}

$per_page = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM data_kematian dm LEFT JOIN kependudukan k ON dm.nik=k.nik $where"))[0];
$total_pages = ceil($total / $per_page);
$data = mysqli_query($conn, "SELECT dm.*, k.namalgkp_penduduk, k.tempat_lahir, k.tgl_lahir FROM data_kematian dm LEFT JOIN kependudukan k ON dm.nik=k.nik $where ORDER BY dm.tglpengajuan_kematian DESC LIMIT $per_page OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kematian</title>
    <?php include 'style.php'; ?>
    <?php include 'modal_style.php'; ?>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main">
        <div class="topbar">
            <h1>Data Kematian</h1>
            <div class="user-info">Halo, <strong><?= htmlspecialchars($_SESSION['nama_admin']) ?></strong></div>
        </div>
        
        <?php if (is_admin()): ?>
        <div style="margin-bottom:16px">
            <button class="btn-primary" onclick="bukaModal('modal-form')">+ Tambah Kematian</button>
        </div>
        <?php endif; ?>
        
        <div class="section">
            <div class="section-header">
                <h3>Daftar Kematian</h3>
                <span class="total-info">Total: <?= number_format($total) ?> data</span>
            </div>
            
            <form method="GET" class="filter-bar">
                <input type="text" name="q" placeholder="Cari no surat, NIK, nama..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn-filter">Cari</button>
                <a href="kematian.php" class="btn-reset">Reset</a>
            </form>
            
            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Surat</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Tempat/Tgl Lahir</th>
                            <th>Tempat Meninggal</th>
                            <th>Tgl Meninggal</th>
                            <th>Usia</th>
                            <th>Penyebab</th>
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
                            <td><?= htmlspecialchars($r['no_surat_kematian']) ?></td>
                            <td style="font-family:monospace;font-size:12px"><?= htmlspecialchars($r['nik']) ?></td>
                            <td><strong><?= htmlspecialchars($r['namalgkp_penduduk'] ?? '-') ?></strong></td>
                            <td>
                                <?= htmlspecialchars($r['tempat_lahir'] ?? '-') ?>,<br>
                                <small><?= $r['tgl_lahir'] ?? '-' ?></small>
                            </td>
                            <td><?= htmlspecialchars($r['tempat_meninggal']) ?></td>
                            <td><?= $r['tgl_meninggal'] ?></td>
                            <td><?= htmlspecialchars($r['usia_meninggal']) ?> thn</td>
                            <td><?= htmlspecialchars($r['penyebab_meninggal']) ?></td>
                            <td style="white-space:nowrap">
                                <a href="#" class="aksi-edit" onclick="bukaDetail(<?= htmlspecialchars(json_encode($r)) ?>)">Detail</a>
                                <?php if(is_admin()): ?>
                                <a href="#" class="aksi-edit" onclick="bukaEdit(<?= htmlspecialchars(json_encode($r)) ?>)">Edit</a>
                                <a href="kematian.php?hapus=<?= urlencode($r['no_surat_kematian']) ?>" class="aksi-hapus" onclick="return confirm('Hapus?')">Hapus</a>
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
            <h3 id="modal-form-title">Tambah Kematian</h3>
            
            <form method="POST">
                <input type="hidden" name="mode" id="form-mode" value="tambah">
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px 20px">
                    <div class="field">
                        <label>No Surat Kematian</label>
                        <input type="text" name="no_surat_kematian" id="f-no" required>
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
                    
                    <div class="field">
                        <label>Tempat Meninggal</label>
                        <input type="text" name="tempat_meninggal" id="f-tempat">
                    </div>
                    
                    <div class="field">
                        <label>Hari Meninggal</label>
                        <select name="hari_meninggal" id="f-hari">
                            <?php foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h): ?>
                            <option><?= $h ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="field">
                        <label>Tgl Meninggal</label>
                        <input type="date" name="tgl_meninggal" id="f-tgl">
                    </div>
                    
                    <div class="field">
                        <label>Usia (tahun)</label>
                        <input type="text" name="usia_meninggal" id="f-usia">
                    </div>
                    
                    <div class="field" style="grid-column:span 2">
                        <label>Penyebab Meninggal</label>
                        <input type="text" name="penyebab_meninggal" id="f-sebab">
                    </div>
                    
                    <div class="field">
                        <label>Tgl Pengajuan</label>
                        <input type="date" name="tglpengajuan_kematian" id="f-tglreq">
                    </div>
                    
                    <div class="field">
                        <label>Nama Kepala Desa</label>
                        <input type="text" name="namakpldesa_mt" id="f-kpl">
                    </div>
                    
                    <div class="field">
                        <label>NIP Kepala Desa</label>
                        <input type="text" name="nipkpldesa_mt" id="f-nip">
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
            <h3>Detail Kematian</h3>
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
        document.getElementById('modal-form-title').textContent = 'Edit Kematian';
        document.getElementById('form-mode').value = 'edit';
        document.getElementById('btn-simpan').textContent = 'Simpan Perubahan';
        document.getElementById('f-no').value = d.no_surat_kematian;
        document.getElementById('f-no').readOnly = true;
        document.getElementById('f-nik').value = d.nik;
        document.getElementById('f-tempat').value = d.tempat_meninggal;
        document.getElementById('f-hari').value = d.hari_meninggal;
        document.getElementById('f-tgl').value = d.tgl_meninggal;
        document.getElementById('f-usia').value = d.usia_meninggal;
        document.getElementById('f-sebab').value = d.penyebab_meninggal;
        document.getElementById('f-tglreq').value = d.tglpengajuan_kematian;
        document.getElementById('f-kpl').value = d.namakpldesa_mt;
        document.getElementById('f-nip').value = d.nipkpldesa_mt;
        bukaModal('modal-form');
    }

    function bukaDetail(d) {
        document.getElementById('detail-content').innerHTML = `
            <div class="detail-item"><label>No Surat</label><span>${d.no_surat_kematian}</span></div>
            <div class="detail-item"><label>Tgl Pengajuan</label><span>${d.tglpengajuan_kematian}</span></div>
            <div class="detail-item"><label>NIK</label><span>${d.nik}</span></div>
            <div class="detail-item"><label>Nama</label><span>${d.namalgkp_penduduk || '-'}</span></div>
            <div class="detail-item"><label>Tempat Lahir</label><span>${d.tempat_lahir || '-'}</span></div>
            <div class="detail-item"><label>Tgl Lahir</label><span>${d.tgl_lahir || '-'}</span></div>
            <hr class="detail-divider">
            <div class="detail-item"><label>Tempat Meninggal</label><span>${d.tempat_meninggal}</span></div>
            <div class="detail-item"><label>Hari Meninggal</label><span>${d.hari_meninggal}</span></div>
            <div class="detail-item"><label>Tgl Meninggal</label><span>${d.tgl_meninggal}</span></div>
            <div class="detail-item"><label>Usia</label><span>${d.usia_meninggal} tahun</span></div>
            <div class="detail-item" style="grid-column:span 2"><label>Penyebab</label><span>${d.penyebab_meninggal}</span></div>
            <hr class="detail-divider">
            <div class="detail-item"><label>Nama Kepala Desa</label><span>${d.namakpldesa_mt}</span></div>
            <div class="detail-item"><label>NIP Kepala Desa</label><span>${d.nipkpldesa_mt}</span></div>
        `;
        bukaModal('modal-detail');
    }

    // Reset form saat membuka modal tambah
    document.querySelector('[onclick="bukaModal(\'modal-form\')"]')?.addEventListener('click', function() {
        document.getElementById('modal-form-title').textContent = 'Tambah Kematian';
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