-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Apr 2026 pada 18.46
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `data_penduduk`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `kode_admin` varchar(5) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`kode_admin`, `nama`, `password`) VALUES
('sapta', 'sapta', 'abang123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_kelahiran`
--

CREATE TABLE `data_kelahiran` (
  `no_surat_kelahiran` varchar(30) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `jeniskelamin_bayi` varchar(10) NOT NULL,
  `tempatlahir_bayi` varchar(20) NOT NULL,
  `harilahir_bayi` varchar(15) NOT NULL,
  `tgllahir_bayi` date NOT NULL,
  `jamlahir_bayi` varchar(10) NOT NULL,
  `tgl_pengajuanlahir` date NOT NULL,
  `nikayah` varchar(16) NOT NULL,
  `namaayah` varchar(35) NOT NULL,
  `umur_ayah` int(11) NOT NULL,
  `nikibu` varchar(16) NOT NULL,
  `namaibu` varchar(35) NOT NULL,
  `umur_ibu` int(11) NOT NULL,
  `alamat_ibu` varchar(40) NOT NULL,
  `namakpldesa_lhr` varchar(35) NOT NULL,
  `nipkpldesa_lhr` varchar(18) NOT NULL,
  `nama_bayi` varchar(35) NOT NULL,
  `alamat_ayah` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_kematian`
--

CREATE TABLE `data_kematian` (
  `no_surat_kematian` varchar(30) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `tempat_meninggal` varchar(25) NOT NULL,
  `hari_meninggal` varchar(10) NOT NULL,
  `tgl_meninggal` date NOT NULL,
  `usia_meninggal` varchar(5) NOT NULL,
  `penyebab_meninggal` varchar(20) NOT NULL,
  `tglpengajuan_kematian` date NOT NULL,
  `namakpldesa_mt` varchar(35) NOT NULL,
  `nipkpldesa_mt` varchar(18) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_kk`
--

CREATE TABLE `data_kk` (
  `kode_kk` varchar(25) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `alamat_kk` varchar(30) NOT NULL,
  `rt_rw_kk` varchar(5) NOT NULL,
  `desa_kk` varchar(20) NOT NULL,
  `kecamatan_kk` varchar(20) NOT NULL,
  `kabupaten_kk` varchar(20) NOT NULL,
  `kodepos_kk` int(11) NOT NULL,
  `provinsi_kk` varchar(20) NOT NULL,
  `ttd_nama` varchar(35) NOT NULL,
  `ttd_nip` varchar(18) NOT NULL,
  `tgl_permohonankk` date NOT NULL,
  `dikeluarkan_tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_ktp`
--

CREATE TABLE `data_ktp` (
  `kode_ktp` varchar(20) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `nama` varchar(35) NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `jenis_kelamin` varchar(10) NOT NULL,
  `gol_darah` varchar(2) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `rt_rw` varchar(10) NOT NULL,
  `kel_desa` varchar(25) NOT NULL,
  `kecamatan` varchar(25) NOT NULL,
  `kabupaten_kota` varchar(30) NOT NULL,
  `provinsi` varchar(25) NOT NULL,
  `agama` varchar(15) NOT NULL,
  `status_perkawinan` varchar(20) NOT NULL,
  `pekerjaan` varchar(30) NOT NULL,
  `kewarganegaraan` varchar(5) NOT NULL DEFAULT 'WNI',
  `berlaku_hingga` varchar(20) NOT NULL DEFAULT 'SEUMUR HIDUP',
  `jenis_permohonan` varchar(30) NOT NULL,
  `tgl_pengajuanktp` date NOT NULL,
  `namakpldesa_ktp` varchar(35) NOT NULL,
  `nipkpldesa_ktp` varchar(18) NOT NULL,
  `foto` varchar(100) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_pindah`
--

CREATE TABLE `data_pindah` (
  `no_surat_pindah` varchar(30) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `alasan_pindah` varchar(40) NOT NULL,
  `alamat_pindah` varchar(40) NOT NULL,
  `rt/rw_pindah` varchar(10) NOT NULL,
  `desa_pindah` varchar(20) NOT NULL,
  `kecamatan_pindah` varchar(10) NOT NULL,
  `kabupaten_pindah` varchar(10) NOT NULL,
  `provinsi_pindah` varchar(10) NOT NULL,
  `tgl_pindah` date NOT NULL,
  `namakpldesa_pindah` varchar(35) NOT NULL,
  `nipkpldesa_pindah` varchar(18) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_kk`
--

CREATE TABLE `detail_kk` (
  `no_kk` varchar(20) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `no_hubklrg` varchar(5) NOT NULL,
  `kode_kk` varchar(25) NOT NULL,
  `urutan` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hub_keluarga`
--

CREATE TABLE `hub_keluarga` (
  `no_hubklrg` varchar(5) NOT NULL,
  `nama_hubklrg` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kependudukan`
--

CREATE TABLE `kependudukan` (
  `nik` varchar(16) NOT NULL,
  `kode_admin` varchar(5) NOT NULL,
  `namalgkp_penduduk` varchar(35) NOT NULL,
  `jenis_kelamin` varchar(10) NOT NULL,
  `anak_ke` varchar(10) NOT NULL,
  `dari_ke` varchar(10) NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `agama` varchar(15) NOT NULL,
  `pendidikan` varchar(25) NOT NULL,
  `pekerjaan` varchar(30) NOT NULL,
  `kewarganegaraan` varchar(10) NOT NULL,
  `status_perkawinan` varchar(15) NOT NULL,
  `status_hub_dlmklrg` varchar(15) NOT NULL,
  `no_paspor` varchar(20) NOT NULL,
  `no_kitas/kitap` varchar(30) NOT NULL,
  `alamat_penduduk` varchar(30) NOT NULL,
  `rt` varchar(5) NOT NULL,
  `rw` varchar(5) NOT NULL,
  `desa/kelurahan` varchar(20) NOT NULL,
  `kecamatan_kk` varchar(20) NOT NULL,
  `kabupaten/kota` varchar(20) NOT NULL,
  `provinsi` varchar(20) NOT NULL,
  `kodepos` int(11) NOT NULL,
  `gol_darah` varchar(2) NOT NULL,
  `nik_ayah` varchar(20) NOT NULL,
  `nama_ayah` varchar(35) NOT NULL,
  `nik_ibu` varchar(20) NOT NULL,
  `nama_ibu` varchar(35) NOT NULL,
  `alanat_ortu` varchar(30) NOT NULL,
  `dikeluarkan_tgl` date NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kependudukan`
--

INSERT INTO `kependudukan` (`nik`, `kode_admin`, `namalgkp_penduduk`, `jenis_kelamin`, `anak_ke`, `dari_ke`, `tempat_lahir`, `tgl_lahir`, `agama`, `pendidikan`, `pekerjaan`, `kewarganegaraan`, `status_perkawinan`, `status_hub_dlmklrg`, `no_paspor`, `no_kitas/kitap`, `alamat_penduduk`, `rt`, `rw`, `desa/kelurahan`, `kecamatan_kk`, `kabupaten/kota`, `provinsi`, `kodepos`, `gol_darah`, `nik_ayah`, `nama_ayah`, `nik_ibu`, `nama_ibu`, `alanat_ortu`, `dikeluarkan_tgl`, `status`) VALUES
('1234567891012345', 'sapta', 'dadang', 'Laki-laki', '', '', 'bdgboys', '2002-02-12', '', '', '', 'WNI', '', '', '', '', 'aldi takut sama wanja', '', '', '', '', '', '', 0, '', '', '', '', '', '', '2026-04-09', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `kode_user` varchar(5) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`kode_user`, `nama`, `password`) VALUES
('', 'cevie', 'cevie123');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`kode_admin`);

--
-- Indeks untuk tabel `data_kelahiran`
--
ALTER TABLE `data_kelahiran`
  ADD PRIMARY KEY (`no_surat_kelahiran`),
  ADD KEY `fk_nik` (`nik`);

--
-- Indeks untuk tabel `data_kematian`
--
ALTER TABLE `data_kematian`
  ADD PRIMARY KEY (`no_surat_kematian`),
  ADD KEY `fk_nik_kematian` (`nik`);

--
-- Indeks untuk tabel `data_kk`
--
ALTER TABLE `data_kk`
  ADD PRIMARY KEY (`kode_kk`),
  ADD KEY `nik` (`nik`);

--
-- Indeks untuk tabel `data_ktp`
--
ALTER TABLE `data_ktp`
  ADD PRIMARY KEY (`kode_ktp`),
  ADD KEY `fk_nik_ktp` (`nik`);

--
-- Indeks untuk tabel `data_pindah`
--
ALTER TABLE `data_pindah`
  ADD PRIMARY KEY (`no_surat_pindah`),
  ADD KEY `fk_nik_pindah` (`nik`);

--
-- Indeks untuk tabel `detail_kk`
--
ALTER TABLE `detail_kk`
  ADD PRIMARY KEY (`no_kk`),
  ADD KEY `fk_nik_kk` (`nik`),
  ADD KEY `fk_no_hubklrg` (`no_hubklrg`),
  ADD KEY `fk_kode_kk` (`kode_kk`);

--
-- Indeks untuk tabel `hub_keluarga`
--
ALTER TABLE `hub_keluarga`
  ADD PRIMARY KEY (`no_hubklrg`);

--
-- Indeks untuk tabel `kependudukan`
--
ALTER TABLE `kependudukan`
  ADD PRIMARY KEY (`nik`),
  ADD KEY `fk_kode_admin` (`kode_admin`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`kode_user`),
  ADD KEY `fk_password_user` (`password`),
  ADD KEY `nama` (`nama`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
