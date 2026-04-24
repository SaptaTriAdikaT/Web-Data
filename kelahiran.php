    <?php
session_start();
require 'auth.php';
cek_login();
require 'db.php';

// Proses hapus data
if (isset($_GET['hapus']) && is_admin()) {
    $no = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM data_kelahiran WHERE no_surat_kelahiran='$no'");
    header("Location: kelahiran.php"); 
    exit;
}

// Proses tambah/edit data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_admin()) {
    $no = $_POST['no_surat_kelahiran'];
    $nik = $_POST['nik'];
    $nama_b = $_POST['nama_bayi'];
    $jk = $_POST['jeniskelamin_bayi'];
    $tl = $_POST['tempatlahir_bayi'];
    $hari = $_POST['harilahir_bayi'];
    $tgl = $_POST['tgllahir_bayi'];
    $jam = $_POST['jamlahir_bayi'];
    $tgl_req = $_POST['tgl_pengajuanlahir'];
    $nik_ayah = $_POST['nikayah'];
    $nama_ayah = $_POST['namaayah'];
    $umur_ayah = $_POST['umur_ayah'];
    $nama_ibu = $_POST['namaibu'];
    $umur_ibu = $_POST['umur_ibu'];
    $alamat_ibu = $_POST['alamat_ibu'];
    $alamat_ayah = $_POST['alamat_ayah'];
    $nama_kpl = $_POST['namakpldesa_lhr'];
    $nip_kpl = $_POST['nipkpldesa_lhr'];
    
    // Escape semua input
    foreach(['no','nik','nama_b','jk','tl','hari','tgl','jam','tgl_req','nik_ayah','nama_ayah','umur_ayah','nama_ibu','umur_ibu','alamat_ibu','alamat_ayah','nama_kpl','nip_kpl'] as $v) {
        $$v = mysqli_real_escape_string($conn, trim($$v));
    }
    
    // Proses insert atau update
    if ($_POST['mode'] === 'tambah') {
        mysqli_query($conn, "INSERT INTO data_kelahiran (no_surat_kelahiran,nik,jeniskelamin_bayi,tempatlahir_bayi,harilahir_bayi,tgllahir_bayi,jamlahir_bayi,tgl_pengajuanlahir,nikayah,namaayah,umur_ayah,nikibu,namaibu,umur_ibu,alamat_ibu,namakpldesa_lhr,nipkpldesa_lhr,nama_bayi,alamat_ayah)
            VALUES ('$no','$nik','$jk','$tl','$hari','$tgl','$jam','$tgl_req','$nik_ayah','$nama_ayah','$umur_ayah','$nik','$nama_ibu','$umur_ibu','$alamat_ibu','$nama_kpl','$nip_kpl','$nama_b','$alamat_ayah')");
    } else {
        mysqli_query($conn, "UPDATE data_kelahiran SET nik='$nik',nama_bayi='$nama_b',jeniskelamin_bayi='$jk',tempatlahir_bayi='$tl',harilahir_bayi='$hari',tgllahir_bayi='$tgl',jamlahir_bayi='$jam',tgl_pengajuanlahir='$tgl_req',nikayah='$nik_ayah',namaayah='$nama_ayah',umur_ayah='$umur_ayah',namaibu='$nama_ibu',umur_ibu='$umur_ibu',alamat_ibu='$alamat_ibu',alamat_ayah='$alamat_ayah',namakpldesa_lhr='$nama_kpl',nipkpldesa_lhr='$nip_kpl' WHERE no_surat_kelahiran='$no'");
    }
    
    header("Location: kelahiran.php"); 
    exit;
}

// Proses pencarian dan pagination
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$where = "WHERE 1=1";

if ($search) {
    $where .= " AND (dl.no_surat_kelahiran LIKE '%$search%' OR dl.nama_bayi LIKE '%$search%' OR dl.namaayah LIKE '%$search%' OR dl.namaibu LIKE '%$search%')";
}

$per_page = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM data_kelahiran dl $where"))[0];
$total_pages = ceil($total / $per_page);
$data = mysqli_query($conn, "SELECT dl.*, k.namalgkp_penduduk AS nama_ibu_kpd FROM data_kelahiran dl LEFT JOIN kependudukan k ON dl.nik=k.nik $where ORDER BY dl.tgl_pengajuanlahir DESC LIMIT $per_page OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelahiran</title>
    <?php include 'style.php'; ?>
    <?php include 'modal_style.php'; ?>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main">
        <div class="topbar">
            <h1>Data Kelahiran</h1>
            <div class="user-info">Halo, <strong><?= htmlspecialchars($_SESSION['nama_admin']) ?></strong></div>
        </div>
        
        <?php if (is_admin()): ?>
        <div style="margin-bottom:16px">
            <button class="btn-primary" onclick="bukaModal('modal-form')">+ Tambah Kelahiran</button>
        </div>
        <?php endif; ?>
        
        <div class="section">
            <div class="section-header">
                <h3>Daftar Kelahiran</h3>
                <span class="total-info">Total: <?= number_format($total) ?> data</span>
            </div>
            
            <form method="GET" class="filter-bar">
                <input type="text" name="q" placeholder="Cari no surat, nama bayi, ayah, ibu..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn-filter">Cari</button>
                <a href="kelahiran.php" class="btn-reset">Reset</a>
            </form>
            
            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Surat</th>
                            <th>Nama Bayi</th>
                            <th>JK</th>
                            <th>Tempat/Tgl Lahir</th>
                            <th>Nama Ayah</th>
                            <th>Nama Ibu</th>
                            <th>Tgl Pengajuan</th>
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
                            <td><?= htmlspecialchars($r['no_surat_kelahiran']) ?></td>
                            <td><strong><?= htmlspecialchars($r['nama_bayi']) ?></strong></td>
                            <td><?= htmlspecialchars($r['jeniskelamin_bayi']) ?></td>
                            <td>
                                <?= htmlspecialchars($r['tempatlahir_bayi']) ?>,<br>
                                <small><?= $r['tgllahir_bayi'] ?></small>
                            </td>
                            <td><?= htmlspecialchars($r['namaayah']) ?></td>
                            <td><?= htmlspecialchars($r['namaibu']) ?></td>
                            <td><?= $r['tgl_pengajuanlahir'] ?></td>
                            <td style="white-space:nowrap">
                                <a href="#" class="aksi-edit" onclick="bukaDetail(<?= htmlspecialchars(json_encode($r)) ?>)">Detail</a>
                                <?php if(is_admin()): ?>
                                <a href="#" class="aksi-edit" onclick="bukaEdit(<?= htmlspecialchars(json_encode($r)) ?>)">Edit</a>
                                <a href="kelahiran.php?hapus=<?= urlencode($r['no_surat_kelahiran']) ?>" class="aksi-hapus" onclick="return confirm('Hapus?')">Hapus</a>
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
            <h3 id="modal-form-title">Tambah Kelahiran</h3>
            
            <form method="POST">
                <input type="hidden" name="mode" id="form-mode" value="tambah">
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px 20px">
                    <div class="field">
                        <label>No Surat Kelahiran</label>
                        <input type="text" name="no_surat_kelahiran" id="f-no" required>
                    </div>
                    
                    <div class="field">
                        <label>NIK Ibu</label>
                        <select name="nik" id="f-nik" required>
                            <option value="">-- Pilih Ibu --</option>
                            <?php 
                            $tmp = mysqli_query($conn, "SELECT nik,namalgkp_penduduk FROM kependudukan WHERE jenis_kelamin='Perempuan' ORDER BY namalgkp_penduduk"); 
                            while($p = mysqli_fetch_assoc($tmp)): 
                            ?>
                            <option value="<?= $p['nik'] ?>"><?= htmlspecialchars($p['nik'].' - '.$p['namalgkp_penduduk']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="field">
                        <label>Nama Bayi</label>
                        <input type="text" name="nama_bayi" id="f-nama">
                    </div>
                    
                    <div class="field">
                        <label>Jenis Kelamin Bayi</label>
                        <select name="jeniskelamin_bayi" id="f-jk">
                            <option>Laki-laki</option>
                            <option>Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="field">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempatlahir_bayi" id="f-tl">
                    </div>
                    
                    <div class="field">
                        <label>Hari Lahir</label>
                        <select name="harilahir_bayi" id="f-hari">
                            <?php foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h): ?>
                            <option><?= $h ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="field">
                        <label>Tgl Lahir</label>
                        <input type="date" name="tgllahir_bayi" id="f-tgl">
                    </div>
                    
                    <div class="field">
                        <label>Jam Lahir</label>
                        <input type="time" name="jamlahir_bayi" id="f-jam">
                    </div>
                    
                    <div class="field">
                        <label>NIK Ayah</label>
                        <select name="nikayah" id="f-nikayah">
                            <option value="">-- Pilih Ayah --</option>
                            <?php 
                            $tmp = mysqli_query($conn, "SELECT nik,namalgkp_penduduk FROM kependudukan WHERE jenis_kelamin='Laki-laki' ORDER BY namalgkp_penduduk"); 
                            while($p = mysqli_fetch_assoc($tmp)): 
                            ?>
                            <option value="<?= $p['nik'] ?>"><?= htmlspecialchars($p['nik'].' - '.$p['namalgkp_penduduk']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="field">
                        <label>Nama Ayah</label>
                        <input type="text" name="namaayah" id="f-namaayah">
                    </div>
                    
                    <div class="field">
                        <label>Umur Ayah</label>
                        <input type="number" name="umur_ayah" id="f-umur_ayah">
                    </div>
                    
                    <div class="field">
                        <label>Alamat Ayah</label>
                        <input type="text" name="alamat_ayah" id="f-alamat_ayah">
                    </div>
                    
                    <div class="field">
                        <label>Nama Ibu</label>
                        <input type="text" name="namaibu" id="f-namaibu">
                    </div>
                    
                    <div class="field">
                        <label>Umur Ibu</label>
                        <input type="number" name="umur_ibu" id="f-umur_ibu">
                    </div>
                    
                    <div class="field" style="grid-column:span 2">
                        <label>Alamat Ibu</label>
                        <input type="text" name="alamat_ibu" id="f-alamat_ibu">
                    </div>
                    
                    <div class="field">
                        <label>Nama Kepala Desa</label>
                        <input type="text" name="namakpldesa_lhr" id="f-kpl">
                    </div>
                    
                    <div class="field">
                        <label>NIP Kepala Desa</label>
                        <input type="text" name="nipkpldesa_lhr" id="f-nip">
                    </div>
                    
                    <div class="field">
                        <label>Tgl Pengajuan</label>
                        <input type="date" name="tgl_pengajuanlahir" id="f-tglreq">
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
            <h3>Detail Kelahiran</h3>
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
        document.getElementById('modal-form-title').textContent = 'Edit Kelahiran';
        document.getElementById('form-mode').value = 'edit';
        document.getElementById('btn-simpan').textContent = 'Simpan Perubahan';
        document.getElementById('f-no').value = d.no_surat_kelahiran;
        document.getElementById('f-no').readOnly = true;
        document.getElementById('f-nik').value = d.nik;
        document.getElementById('f-nama').value = d.nama_bayi;
        document.getElementById('f-jk').value = d.jeniskelamin_bayi;
        document.getElementById('f-tl').value = d.tempatlahir_bayi;
        document.getElementById('f-hari').value = d.harilahir_bayi;
        document.getElementById('f-tgl').value = d.tgllahir_bayi;
        document.getElementById('f-jam').value = d.jamlahir_bayi;
        document.getElementById('f-nikayah').value = d.nikayah;
        document.getElementById('f-namaayah').value = d.namaayah;
        document.getElementById('f-umur_ayah').value = d.umur_ayah;
        document.getElementById('f-alamat_ayah').value = d.alamat_ayah;
        document.getElementById('f-namaibu').value = d.namaibu;
        document.getElementById('f-umur_ibu').value = d.umur_ibu;
        document.getElementById('f-alamat_ibu').value = d.alamat_ibu;
        document.getElementById('f-kpl').value = d.namakpldesa_lhr;
        document.getElementById('f-nip').value = d.nipkpldesa_lhr;
        document.getElementById('f-tglreq').value = d.tgl_pengajuanlahir;
        bukaModal('modal-form');
    }

    function bukaDetail(d) {
        document.getElementById('detail-content').innerHTML = `
            <div class="detail-item"><label>No Surat</label><span>${d.no_surat_kelahiran}</span></div>
            <div class="detail-item"><label>Tgl Pengajuan</label><span>${d.tgl_pengajuanlahir}</span></div>
            <hr class="detail-divider">
            <div class="detail-item"><label>Nama Bayi</label><span>${d.nama_bayi}</span></div>
            <div class="detail-item"><label>Jenis Kelamin</label><span>${d.jeniskelamin_bayi}</span></div>
            <div class="detail-item"><label>Tempat Lahir</label><span>${d.tempatlahir_bayi}</span></div>
            <div class="detail-item"><label>Tgl Lahir</label><span>${d.harilahir_bayi}, ${d.tgllahir_bayi} ${d.jamlahir_bayi}</span></div>
            <hr class="detail-divider">
            <div class="detail-item"><label>NIK Ayah</label><span>${d.nikayah || '-'}</span></div>
            <div class="detail-item"><label>Nama Ayah</label><span>${d.namaayah}</span></div>
            <div class="detail-item"><label>Umur Ayah</label><span>${d.umur_ayah} tahun</span></div>
            <div class="detail-item"><label>Alamat Ayah</label><span>${d.alamat_ayah}</span></div>
            <div class="detail-item"><label>NIK Ibu</label><span>${d.nik}</span></div>
            <div class="detail-item"><label>Nama Ibu</label><span>${d.namaibu}</span></div>
            <div class="detail-item"><label>Umur Ibu</label><span>${d.umur_ibu} tahun</span></div>
            <div class="detail-item"><label>Alamat Ibu</label><span>${d.alamat_ibu}</span></div>
            <hr class="detail-divider">
            <div class="detail-item"><label>Nama Kepala Desa</label><span>${d.namakpldesa_lhr}</span></div>
            <div class="detail-item"><label>NIP Kepala Desa</label><span>${d.nipkpldesa_lhr}</span></div>
        `;
        bukaModal('modal-detail');
    }

    // Reset form saat membuka modal tambah
    document.querySelector('[onclick="bukaModal(\'modal-form\')"]')?.addEventListener('click', function() {
        document.getElementById('modal-form-title').textContent = 'Tambah Kelahiran';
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