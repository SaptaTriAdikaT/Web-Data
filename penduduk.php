<?php
session_start();
require 'auth.php';
cek_login();
require 'db.php';

// Proses hapus data
if (isset($_GET['hapus']) && is_admin()) {
    $nik = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM kependudukan WHERE nik='$nik'");
    header("Location: penduduk.php"); 
    exit;
}

// Proses simpan / update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_admin()) {
    $nik = trim($_POST['nik']);
    $nama = trim($_POST['namalgkp_penduduk']);
    $jk = trim($_POST['jenis_kelamin']);
    $tl = trim($_POST['tempat_lahir']);
    $tgl = trim($_POST['tgl_lahir']);
    $agama = trim($_POST['agama']);
    $pendidikan = trim($_POST['pendidikan']);
    $pekerjaan = trim($_POST['pekerjaan']);
    $alamat = trim($_POST['alamat_penduduk']);
    $rt = trim($_POST['rt']);
    $rw = trim($_POST['rw']);
    $desa = trim($_POST['desa_kelurahan']);
    $kec = trim($_POST['kecamatan_kk']);
    $kab = trim($_POST['kabupaten_kota']);
    $prov = trim($_POST['provinsi']);
    $status_kawin = trim($_POST['status_perkawinan']);
    $gol_darah = trim($_POST['gol_darah']);
    $kewarganegaraan = trim($_POST['kewarganegaraan']);
    $status_hub = trim($_POST['status_hub_dlmklrg']);
    $anak_ke = trim($_POST['anak_ke']);
    $dari_ke = trim($_POST['dari_ke']);
    $no_paspor = trim($_POST['no_paspor']);
    $no_kitas = trim($_POST['no_kitas_kitap']);
    $kodepos = trim($_POST['kodepos']);
    $nik_ayah = trim($_POST['nik_ayah']);
    $nama_ayah = trim($_POST['nama_ayah']);
    $nik_ibu = trim($_POST['nik_ibu']);
    $nama_ibu = trim($_POST['nama_ibu']);
    $alamat_ortu = trim($_POST['alanat_ortu']);
    $status = trim($_POST['status']);
    $kode_admin = $_SESSION['admin'];

    // Handle foto upload
    $foto_path = null;
    if (isset($_FILES['foto_penduduk']) && $_FILES['foto_penduduk']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto_penduduk']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_filename = $nik . '_' . time() . '.' . $ext;
            $target = 'uploads/penduduk/' . $new_filename;
            if (move_uploaded_file($_FILES['foto_penduduk']['tmp_name'], $target)) {
                $foto_path = $target;
            }
        }
    }

    // Proses insert atau update
    if ($_POST['mode'] === 'tambah') {
        mysqli_query($conn, "INSERT INTO kependudukan
            (nik,kode_admin,namalgkp_penduduk,jenis_kelamin,anak_ke,dari_ke,tempat_lahir,tgl_lahir,agama,pendidikan,pekerjaan,kewarganegaraan,status_perkawinan,status_hub_dlmklrg,no_paspor,`no_kitas/kitap`,alamat_penduduk,rt,rw,`desa/kelurahan`,kecamatan_kk,`kabupaten/kota`,provinsi,kodepos,gol_darah,nik_ayah,nama_ayah,nik_ibu,nama_ibu,alanat_ortu,dikeluarkan_tgl,status,foto_penduduk)
            VALUES ('$nik','$kode_admin','$nama','$jk','$anak_ke','$dari_ke','$tl','$tgl','$agama','$pendidikan','$pekerjaan','$kewarganegaraan','$status_kawin','$status_hub','$no_paspor','$no_kitas','$alamat','$rt','$rw','$desa','$kec','$kab','$prov','$kodepos','$gol_darah','$nik_ayah','$nama_ayah','$nik_ibu','$nama_ibu','$alamat_ortu',NOW(),'$status','" . ($foto_path ? $foto_path : '') . "')");
    } else {
        $update_sql = "UPDATE kependudukan SET
            namalgkp_penduduk='$nama', 
            jenis_kelamin='$jk', 
            anak_ke='$anak_ke',
            dari_ke='$dari_ke',
            tempat_lahir='$tl',
            tgl_lahir='$tgl', 
            agama='$agama', 
            pendidikan='$pendidikan',
            pekerjaan='$pekerjaan', 
            kewarganegaraan='$kewarganegaraan',
            status_perkawinan='$status_kawin', 
            status_hub_dlmklrg='$status_hub',
            no_paspor='$no_paspor',
            `no_kitas/kitap`='$no_kitas',
            alamat_penduduk='$alamat', 
            rt='$rt', 
            rw='$rw',
            `desa/kelurahan`='$desa', 
            kecamatan_kk='$kec', 
            `kabupaten/kota`='$kab',
            provinsi='$prov', 
            kodepos='$kodepos',
            gol_darah='$gol_darah', 
            nik_ayah='$nik_ayah',
            nama_ayah='$nama_ayah',
            nik_ibu='$nik_ibu',
            nama_ibu='$nama_ibu',
            alanat_ortu='$alamat_ortu',
            status='$status'";
        if ($foto_path) {
            $update_sql .= ",foto_penduduk='$foto_path'";
        }
        $update_sql .= " WHERE nik='$nik'";
        mysqli_query($conn, $update_sql);
    }
    
    header("Location: penduduk.php"); 
    exit;
}

// Proses edit
$edit = null;
if (isset($_GET['edit']) && is_admin()) {
    $nik = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kependudukan WHERE nik='$nik'"));
}

// Filter & search
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$filter_jk = isset($_GET['jk']) ? mysqli_real_escape_string($conn, $_GET['jk']) : '';
$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

$where = "WHERE 1=1";
if ($search) {
    $where .= " AND (nik LIKE '%$search%' OR namalgkp_penduduk LIKE '%$search%')";
}
if ($filter_jk) {
    $where .= " AND jenis_kelamin='$filter_jk'";
}
if ($filter_status) {
    $where .= " AND status='$filter_status'";
}

// Pagination
$per_page = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kependudukan $where"))[0];
$total_pages = ceil($total / $per_page);

$data = mysqli_query($conn, "SELECT * FROM kependudukan $where ORDER BY namalgkp_penduduk ASC LIMIT $per_page OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penduduk</title>
    <?php include 'style.php'; ?>
    <?php include 'modal_style.php'; ?>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main">
        <div class="topbar">
            <h1>Data Penduduk</h1>
            <div class="user-info">Halo, <strong><?= htmlspecialchars($_SESSION['nama_admin']) ?></strong></div>
        </div>

        <?php if (is_admin()): ?>
        <div style="margin-bottom:16px">
            <button class="btn-primary" onclick="bukaModal('modal-form')">+ Tambah Penduduk</button>
        </div>
        <?php endif; ?>

        <div class="section">
            <div class="section-header">
                <h3>Daftar Penduduk</h3>
                <span class="total-info">Total: <?= number_format($total) ?> penduduk</span>
            </div>

            <!-- Filter Bar -->
            <form method="GET" class="filter-bar">
                <input type="text" name="q" placeholder="Cari NIK atau nama..." value="<?= htmlspecialchars($search) ?>">
                
                <select name="jk">
                    <option value="">Semua JK</option>
                    <option value="Laki-laki" <?= $filter_jk === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= $filter_jk === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                </select>
                
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="Aktif" <?= $filter_status === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Pindah" <?= $filter_status === 'Pindah' ? 'selected' : '' ?>>Pindah</option>
                    <option value="Meninggal" <?= $filter_status === 'Meninggal' ? 'selected' : '' ?>>Meninggal</option>
                </select>
                
                <button type="submit" class="btn-filter">Cari</button>
                <a href="penduduk.php" class="btn-reset">Reset</a>
            </form>

            <!-- Data Table -->
            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama Lengkap</th>
                            <th>JK</th>
                            <th>Tempat/Tgl Lahir</th>
                            <th>Agama</th>
                            <th>Pendidikan</th>
                            <th>Pekerjaan</th>
                            <th>Status Kawin</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($data) > 0):
                            $no = $offset + 1;
                            while ($r = mysqli_fetch_assoc($data)):
                                $s = strtolower($r['status']);
                                $b = str_contains($s, 'aktif') ? 'aktif' : (str_contains($s, 'pindah') ? 'pindah' : (str_contains($s, 'meninggal') ? 'meninggal' : 'other'));
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td style="font-family:monospace;font-size:12px"><?= htmlspecialchars($r['nik']) ?></td>
                            <td><strong><?= htmlspecialchars($r['namalgkp_penduduk']) ?></strong></td>
                            <td><?= htmlspecialchars($r['jenis_kelamin']) ?></td>
                            <td>
                                <?= htmlspecialchars($r['tempat_lahir']) ?>,<br>
                                <small><?= $r['tgl_lahir'] ?></small>
                            </td>
                            <td><?= htmlspecialchars($r['agama']) ?></td>
                            <td><?= htmlspecialchars($r['pendidikan']) ?></td>
                            <td><?= htmlspecialchars($r['pekerjaan']) ?></td>
                            <td><?= htmlspecialchars($r['status_perkawinan']) ?></td>
                            <td><span class="badge-status <?= $b ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                            <td style="white-space:nowrap">
                                <a href="#" class="aksi-edit" onclick="bukaDetail(<?= htmlspecialchars(json_encode($r)) ?>)">Detail</a>
                                <?php if (is_admin()): ?>
                                <a href="#" class="aksi-edit" onclick="bukaEdit(<?= htmlspecialchars(json_encode($r)) ?>)">Edit</a>
                                <a href="penduduk.php?hapus=<?= $r['nik'] ?>" class="aksi-hapus" onclick="return confirm('Hapus penduduk ini?')">Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="11" style="text-align:center;color:#aaa;padding:28px">Tidak ada data ditemukan</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <a href="?q=<?= urlencode($search) ?>&jk=<?= urlencode($filter_jk) ?>&status=<?= urlencode($filter_status) ?>&page=<?= max(1, $page-1) ?>">&#8592; Prev</a>
                
                <?php for ($i = 1; $i <= $total_pages; $i++):
                    if ($i == 1 || $i == $total_pages || abs($i - $page) <= 1): 
                ?>
                    <?php if ($i == $page): ?>
                    <span class="active"><?= $i ?></span>
                    <?php else: ?>
                    <a href="?q=<?= urlencode($search) ?>&jk=<?= urlencode($filter_jk) ?>&status=<?= urlencode($filter_status) ?>&page=<?= $i ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php elseif (abs($i - $page) == 2): ?>
                    <span class="dots">...</span>
                <?php endif; 
                endfor; ?>
                
                <a href="?q=<?= urlencode($search) ?>&jk=<?= urlencode($filter_jk) ?>&status=<?= urlencode($filter_status) ?>&page=<?= min($total_pages, $page+1) ?>">Next &#8594;</a>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal Form Tambah/Edit -->
    <div class="modal-overlay" id="modal-form">
        <div class="modal">
            <button class="modal-close" onclick="tutupModal('modal-form')">&#x2715;</button>
            <h3 id="modal-form-title">Tambah Penduduk</h3>
            
            <form method="POST" id="form-penduduk" enctype="multipart/form-data">
                <input type="hidden" name="mode" id="form-mode" value="tambah">
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px 20px">
                    <!-- Foto -->
                    <div class="field" style="grid-column:span 2">
                        <label>Foto Penduduk</label>
                        <input type="file" name="foto_penduduk" id="f-foto" accept="image/*">
                        <small style="color:#666">Format: JPG, PNG, GIF. Max 2MB</small>
                        <div id="foto-preview" style="margin-top:8px"></div>
                    </div>

                    <!-- Data Pribadi -->
                    <div class="field">
                        <label>NIK</label>
                        <input type="text" name="nik" id="f-nik" maxlength="16" required>
                    </div>
                    
                    <div class="field">
                        <label>Nama Lengkap</label>
                        <input type="text" name="namalgkp_penduduk" id="f-nama" required>
                    </div>

                    <div class="field">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="f-jk">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="field">
                        <label>Golongan Darah</label>
                        <select name="gol_darah" id="f-gol">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="AB">AB</option>
                            <option value="O">O</option>
                            <option value="-">Tidak Tahu</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="f-tl">
                    </div>
                    
                    <div class="field">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" id="f-tgl">
                    </div>

                    <div class="field">
                        <label>Agama</label>
                        <select name="agama" id="f-agama">
                            <option>Islam</option>
                            <option>Kristen</option>
                            <option>Katolik</option>
                            <option>Hindu</option>
                            <option>Buddha</option>
                            <option>Konghucu</option>
                        </select>
                    </div>
                    
                    <div class="field">
                        <label>Status Perkawinan</label>
                        <select name="status_perkawinan" id="f-kawin">
                            <option>Belum Kawin</option>
                            <option>Kawin</option>
                            <option>Cerai Hidup</option>
                            <option>Cerai Mati</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Pendidikan</label>
                        <select name="pendidikan" id="f-pendidikan">
                            <option>Tidak/Belum Sekolah</option>
                            <option>SD/Sederajat</option>
                            <option>SMP/Sederajat</option>
                            <option>SMA/Sederajat</option>
                            <option>D1/D2</option>
                            <option>D3</option>
                            <option>S1</option>
                            <option>S2</option>
                            <option>S3</option>
                        </select>
                    </div>
                    
                    <div class="field">
                        <label>Pekerjaan</label>
                        <input type="text" name="pekerjaan" id="f-pekerjaan">
                    </div>

                    <div class="field">
                        <label>Kewarganegaraan</label>
                        <select name="kewarganegaraan" id="f-kewarganegaraan">
                            <option value="WNI">WNI</option>
                            <option value="WNA">WNA</option>
                        </select>
                    </div>
                    
                    <div class="field">
                        <label>Status Hubungan dalam Keluarga</label>
                        <input type="text" name="status_hub_dlmklrg" id="f-status_hub" placeholder="Kepala Keluarga, Istri, Anak, dll">
                    </div>

                    <div class="field">
                        <label>Anak Ke</label>
                        <input type="number" name="anak_ke" id="f-anak_ke" min="1">
                    </div>
                    
                    <div class="field">
                        <label>Dari Ke</label>
                        <input type="number" name="dari_ke" id="f-dari_ke" min="1">
                    </div>

                    <div class="field">
                        <label>No Paspor</label>
                        <input type="text" name="no_paspor" id="f-no_paspor">
                    </div>
                    
                    <div class="field">
                        <label>No KITAS/KITAP</label>
                        <input type="text" name="no_kitas_kitap" id="f-no_kitas">
                    </div>

                    <div class="field">
                        <label>Kode Pos</label>
                        <input type="text" name="kodepos" id="f-kodepos">
                    </div>

                    <!-- Data Alamat -->
                    <div class="field" style="grid-column:span 2">
                        <label>Alamat</label>
                        <input type="text" name="alamat_penduduk" id="f-alamat">
                    </div>

                    <!-- Data Orang Tua -->
                    <div class="field" style="grid-column:span 2">
                        <label>NIK Ayah</label>
                        <input type="text" name="nik_ayah" id="f-nik_ayah" maxlength="16">
                    </div>

                    <div class="field">
                        <label>Nama Ayah</label>
                        <input type="text" name="nama_ayah" id="f-nama_ayah">
                    </div>

                    <div class="field">
                        <label>NIK Ibu</label>
                        <input type="text" name="nik_ibu" id="f-nik_ibu" maxlength="16">
                    </div>

                    <div class="field">
                        <label>Nama Ibu</label>
                        <input type="text" name="nama_ibu" id="f-nama_ibu">
                    </div>

                    <div class="field" style="grid-column:span 2">
                        <label>Alamat Orang Tua</label>
                        <input type="text" name="alanat_ortu" id="f-alamat_ortu">
                    </div>

                    <div class="field">
                        <label>RT</label>
                        <input type="text" name="rt" id="f-rt" placeholder="001">
                    </div>
                    
                    <div class="field">
                        <label>RW</label>
                        <input type="text" name="rw" id="f-rw" placeholder="001">
                    </div>

                    <div class="field">
                        <label>Desa/Kelurahan</label>
                        <input type="text" name="desa_kelurahan" id="f-desa">
                    </div>
                    
                    <div class="field">
                        <label>Kecamatan</label>
                        <input type="text" name="kecamatan_kk" id="f-kec">
                    </div>

                    <div class="field">
                        <label>Kabupaten/Kota</label>
                        <input type="text" name="kabupaten_kota" id="f-kab">
                    </div>
                    
                    <div class="field">
                        <label>Provinsi</label>
                        <input type="text" name="provinsi" id="f-prov">
                    </div>

                    <!-- Status -->
                    <div class="field">
                        <label>Status</label>
                        <select name="status" id="f-status">
                            <option value="Aktif">Aktif</option>
                            <option value="Pindah">Pindah</option>
                            <option value="Meninggal">Meninggal</option>
                        </select>
                    </div>

                    <!-- Buttons -->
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
            <h3>Detail Penduduk</h3>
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

    function bukaEdit(data) {
        document.getElementById('modal-form-title').textContent = 'Edit Penduduk';
        document.getElementById('form-mode').value = 'edit';
        document.getElementById('btn-simpan').textContent = 'Simpan Perubahan';
        document.getElementById('f-nik').value = data.nik;
        document.getElementById('f-nik').readOnly = true;
        document.getElementById('f-nama').value = data.namalgkp_penduduk;
        document.getElementById('f-jk').value = data.jenis_kelamin;
        document.getElementById('f-tl').value = data.tempat_lahir;
        document.getElementById('f-tgl').value = data.tgl_lahir;
        document.getElementById('f-agama').value = data.agama;
        document.getElementById('f-kawin').value = data.status_perkawinan;
        document.getElementById('f-pendidikan').value = data.pendidikan;
        document.getElementById('f-pekerjaan').value = data.pekerjaan;
        document.getElementById('f-alamat').value = data.alamat_penduduk;
        document.getElementById('f-rt').value = data.rt;
        document.getElementById('f-rw').value = data.rw;
        document.getElementById('f-desa').value = data['desa/kelurahan'] || '';
        document.getElementById('f-kec').value = data.kecamatan_kk;
        document.getElementById('f-kab').value = data['kabupaten/kota'] || '';
        document.getElementById('f-prov').value = data.provinsi;
        document.getElementById('f-gol').value = data.gol_darah;
        document.getElementById('f-kewarganegaraan').value = data.kewarganegaraan;
        document.getElementById('f-status_hub').value = data.status_hub_dlmklrg;
        document.getElementById('f-anak_ke').value = data.anak_ke;
        document.getElementById('f-dari_ke').value = data.dari_ke;
        document.getElementById('f-no_paspor').value = data.no_paspor;
        document.getElementById('f-no_kitas').value = data['no_kitas/kitap'];
        document.getElementById('f-kodepos').value = data.kodepos;
        document.getElementById('f-nik_ayah').value = data.nik_ayah;
        document.getElementById('f-nama_ayah').value = data.nama_ayah;
        document.getElementById('f-nik_ibu').value = data.nik_ibu;
        document.getElementById('f-nama_ibu').value = data.nama_ibu;
        document.getElementById('f-alamat_ortu').value = data.alanat_ortu;
        document.getElementById('f-status').value = data.status;
        // Show current photo
        const preview = document.getElementById('foto-preview');
        if (data.foto_penduduk) {
            preview.innerHTML = `<img src="${data.foto_penduduk}" alt="Foto Penduduk" style="max-width:100px;max-height:75px;border:1px solid #ddd;padding:2px;"><br><small>Foto saat ini</small>`;
        } else {
            preview.innerHTML = '';
        }
        bukaModal('modal-form');
    }

    function bukaDetail(data) {
        var html = `
            <div class="detail-item"><label>NIK</label><span>${data.nik}</span></div>
            <div class="detail-item"><label>Nama Lengkap</label><span>${data.namalgkp_penduduk}</span></div>
            <hr class="detail-divider">
            <div class="detail-item"><label>Jenis Kelamin</label><span>${data.jenis_kelamin}</span></div>
            <div class="detail-item"><label>Gol. Darah</label><span>${data.gol_darah || '-'}</span></div>
            <div class="detail-item"><label>Tempat Lahir</label><span>${data.tempat_lahir}</span></div>
            <div class="detail-item"><label>Tanggal Lahir</label><span>${data.tgl_lahir}</span></div>
            <div class="detail-item"><label>Agama</label><span>${data.agama}</span></div>
            <div class="detail-item"><label>Status Perkawinan</label><span>${data.status_perkawinan}</span></div>
            <div class="detail-item"><label>Kewarganegaraan</label><span>${data.kewarganegaraan}</span></div>
            <div class="detail-item"><label>Status Hub. Keluarga</label><span>${data.status_hub_dlmklrg || '-'}</span></div>
            <div class="detail-item"><label>Anak Ke</label><span>${data.anak_ke || '-'}</span></div>
            <div class="detail-item"><label>Dari Ke</label><span>${data.dari_ke || '-'}</span></div>
            <div class="detail-item"><label>No Paspor</label><span>${data.no_paspor || '-'}</span></div>
            <div class="detail-item"><label>No KITAS/KITAP</label><span>${data['no_kitas/kitap'] || '-'}</span></div>
            <div class="detail-item"><label>Kode Pos</label><span>${data.kodepos || '-'}</span></div>
            <div class="detail-item"><label>Pendidikan</label><span>${data.pendidikan}</span></div>
            <div class="detail-item"><label>Pekerjaan</label><span>${data.pekerjaan}</span></div>
            <hr class="detail-divider">
            <div class="detail-item" style="grid-column:span 2"><label>Alamat</label><span>${data.alamat_penduduk}, RT ${data.rt}/RW ${data.rw}</span></div>
            <div class="detail-item"><label>Desa/Kelurahan</label><span>${data['desa/kelurahan'] || '-'}</span></div>
            <div class="detail-item"><label>Kecamatan</label><span>${data.kecamatan_kk}</span></div>
            <div class="detail-item"><label>Kabupaten/Kota</label><span>${data['kabupaten/kota'] || '-'}</span></div>
            <div class="detail-item"><label>Provinsi</label><span>${data.provinsi}</span></div>
            <hr class="detail-divider">
            <div class="detail-item"><label>NIK Ayah</label><span>${data.nik_ayah || '-'}</span></div>
            <div class="detail-item"><label>Nama Ayah</label><span>${data.nama_ayah || '-'}</span></div>
            <div class="detail-item"><label>NIK Ibu</label><span>${data.nik_ibu || '-'}</span></div>
            <div class="detail-item"><label>Nama Ibu</label><span>${data.nama_ibu || '-'}</span></div>
            <div class="detail-item" style="grid-column:span 2"><label>Alamat Orang Tua</label><span>${data.alanat_ortu || '-'}</span></div>
            <div class="detail-item"><label>Status</label><span>${data.status}</span></div>
            ${data.foto_penduduk ? `<div class="detail-item" style="grid-column:span 2"><label>Foto Penduduk</label><img src="${data.foto_penduduk}" alt="Foto Penduduk" style="max-width:200px;max-height:150px;border:1px solid #ddd;padding:4px;"></div>` : ''}
        `;
        document.getElementById('detail-content').innerHTML = html;
        bukaModal('modal-detail');
    }

    // Reset form saat membuka modal tambah
    document.querySelector('[onclick="bukaModal(\'modal-form\')"]')?.addEventListener('click', function() {
        document.getElementById('modal-form-title').textContent = 'Tambah Penduduk';
        document.getElementById('form-mode').value = 'tambah';
        document.getElementById('btn-simpan').textContent = 'Tambah Data';
        document.getElementById('form-penduduk').reset();
        document.getElementById('f-nik').readOnly = false;
        document.getElementById('foto-preview').innerHTML = '';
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