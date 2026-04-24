<?php
require 'db.php';
header('Content-Type: application/json');

$nik = mysqli_real_escape_string($conn, $_GET['nik'] ?? '');
if (!$nik) { echo 'null'; exit; }

$row = mysqli_fetch_assoc(mysqli_query($conn,
  "SELECT namalgkp_penduduk, alamat_penduduk, tempat_lahir, tgl_lahir, jenis_kelamin, gol_darah, agama, status_perkawinan, pekerjaan, kewarganegaraan, rt, rw, `desa/kelurahan`, kecamatan_kk, `kabupaten/kota`, provinsi FROM kependudukan WHERE nik='$nik'"));

echo json_encode($row ?: null);
