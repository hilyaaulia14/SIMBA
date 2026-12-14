-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 01:41 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simba`
--

-- --------------------------------------------------------

--
-- Table structure for table `atur_jadwal`
--

CREATE TABLE `atur_jadwal` (
  `id_atur_jadwal` bigint UNSIGNED NOT NULL,
  `id_klien` bigint UNSIGNED NOT NULL,
  `hari` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_mulai` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `atur_jadwal`
--

INSERT INTO `atur_jadwal` (`id_atur_jadwal`, `id_klien`, `hari`, `jam_mulai`, `created_at`, `updated_at`) VALUES
(6, 3, 'Senin', '10:30:00', '2026-11-18 02:43:16', '2026-12-05 02:15:38'),
(7, 8, 'Jumat', '10:45:00', '2026-11-18 02:44:01', '2026-12-03 03:17:02'),
(8, 9, 'Jumat', '11:20:00', '2026-11-19 01:29:49', '2026-11-19 01:29:49'),
(9, 1, 'Rabu', '11:00:00', '2026-11-19 01:52:24', '2026-11-19 01:52:30'),
(10, 5, 'Kamis', '09:00:00', '2026-11-20 01:49:05', '2026-11-30 02:07:28'),
(11, 6, 'Selasa', '09:00:00', '2026-12-01 00:36:54', '2026-12-01 00:36:54'),
(12, 57, 'Senin', '09:00:00', '2026-12-12 06:11:40', '2026-12-12 06:24:34');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_bimbingan`
--

CREATE TABLE `jadwal_bimbingan` (
  `id_jadwal_bimbingan` bigint UNSIGNED NOT NULL,
  `id_pegawai` bigint UNSIGNED NOT NULL,
  `id_klien` bigint UNSIGNED NOT NULL,
  `id_status_bimbingan` bigint UNSIGNED NOT NULL,
  `tgl_bimbingan` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal_bimbingan`
--

INSERT INTO `jadwal_bimbingan` (`id_jadwal_bimbingan`, `id_pegawai`, `id_klien`, `id_status_bimbingan`, `tgl_bimbingan`, `jam_mulai`, `keterangan`, `created_at`, `updated_at`) VALUES
(64, 2, 9, 2, '2026-11-19', '11:20:00', 'Bimbingan rutin klien pemasyarakatan', '2026-11-19 01:29:49', '2026-12-05 02:32:19'),
(137, 2, 1, 2, '2026-11-20', '16:26:00', 'Bimbingan rutin klien pemasyarakatan', '2026-11-20 08:27:07', '2026-12-01 00:17:16'),
(138, 2, 5, 3, '2026-12-03', '09:00:00', 'Bimbingan rutin klien pemasyarakatan', '2026-11-30 02:07:28', '2026-12-03 03:20:15'),
(139, 2, 6, 4, '2026-12-01', '09:00:00', 'Bimbingan rutin klien pemasyarakatan', '2026-12-01 00:36:54', '2026-12-01 00:36:54'),
(170, 2, 10, 2, '2026-12-02', '14:03:00', 'Bimbingan rutin klien pemasyarakatan', '2026-12-02 06:04:13', '2026-12-02 06:04:13'),
(171, 2, 8, 4, '2026-12-04', '10:45:00', 'Bimbingan rutin klien pemasyarakatan', '2026-12-03 03:17:02', '2026-12-03 03:17:02');

-- --------------------------------------------------------

--
-- Table structure for table `kehadiran_klien`
--

CREATE TABLE `kehadiran_klien` (
  `id_kehadiran` bigint UNSIGNED NOT NULL,
  `id_jadwal_bimbingan` bigint UNSIGNED DEFAULT NULL,
  `id_klien` bigint UNSIGNED NOT NULL,
  `tgl_hadir` date NOT NULL,
  `jam_hadir` time NOT NULL,
  `foto_kehadiran` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_kehadiran` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Hadir',
  `catatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kehadiran_klien`
--

INSERT INTO `kehadiran_klien` (`id_kehadiran`, `id_jadwal_bimbingan`, `id_klien`, `tgl_hadir`, `jam_hadir`, `foto_kehadiran`, `status_kehadiran`, `catatan`, `created_at`, `updated_at`) VALUES
(73, NULL, 3, '2026-11-18', '10:30:00', 'kehadiran/kehadiran_1794971457_6afd17419a8fb.jpg', 'Hadir', 'Klien hadir bimbingan tatap muka sesuai jadwal.', '2026-11-18 03:10:57', '2026-11-18 03:10:57'),
(137, 137, 1, '2026-11-20', '16:26:00', 'kehadiran/kehadiran_1795390572_6b037c6c55819.jpg', 'Hadir', NULL, '2026-11-22 23:36:12', '2026-12-01 00:17:16'),
(138, 138, 5, '2026-12-03', '09:00:00', 'kehadiran/kehadiran_1796004487_6b0cda8789939.jpg', 'Hadir', NULL, '2026-11-30 02:08:09', '2026-11-30 02:08:09'),
(163, 170, 10, '2026-12-02', '14:03:00', 'kehadiran/kehadiran_1796191453_6b0fb4dd552ac.jpg', 'Hadir', NULL, '2026-12-02 06:04:13', '2026-12-02 06:04:13'),
(190, 64, 9, '2026-11-19', '11:20:00', 'kehadiran/kehadiran_1796441539_6b1385c31c5e7.png', 'Hadir', NULL, '2026-12-05 02:23:06', '2026-12-05 02:32:19');

-- --------------------------------------------------------

--
-- Table structure for table `klien`
--

CREATE TABLE `klien` (
  `id_klien` bigint UNSIGNED NOT NULL,
  `no_register` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_klien` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asal_upt` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_telepon` char(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kelamin` char(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `tindak_pidana` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_bimbingan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `klien`
--

INSERT INTO `klien` (`id_klien`, `no_register`, `nama_klien`, `asal_upt`, `nomor_telepon`, `jenis_kelamin`, `tgl_lahir`, `jam_mulai`, `tindak_pidana`, `jenis_bimbingan`, `alamat`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, '1976/DW/XI/2026', 'Mokhammad Anhar Sugiarto BIN Harimotohar (ALM)', 'LAPAS KELAS IIB BANJARBARU', '0851-2610-0185', 'Laki-laki', NULL, '11:00:00', 'Narkotika', 'Pembebasan Bersyarat (PB)', 'Jl. A. Yani Km. 57,800 Gg. Balu Rt. 002 Rw. 001 Desa Bawahan Selan Kec. Mataraman Kab. Banjar Kalsel', NULL, '2026-11-18 02:28:35', '2026-12-01 00:13:27'),
(2, '1977/DW/XI/2026', 'Salman BIN Bahtiar', 'LAPAS KELAS IIB BANJARBARU', '0851-2610-0185', 'Laki-laki', NULL, NULL, 'Narkotika', 'Pembebasan Bersyarat (PB)', 'Jl. Pekapuran Raya A Rt. 030 Rw. 002 Kel. Karang Mekar Kec. Banjarmasin Timur Kota Banjarmasin Kalsel', NULL, '2026-11-18 02:28:34', '2026-12-01 00:15:08'),
(3, '1978/DW/XI/2026', 'Darma BIN Imansyah', 'RUTAN KELAS IIB MARABAHAN', '0851-2610-0185', 'Laki-laki', NULL, '10:30:00', 'Korupsi', 'Pembebasan Bersyarat (PB)', 'Jl.Perintis Rt 003/001 Desa Pulau Karya Kecamatan Tabukan Kabupaten Barito Kuala', NULL, '2026-11-18 02:28:33', '2026-12-05 02:15:38'),
(4, '1979/DW/XI/2026', 'Suhaimi ALS Imi BIN Suliyadi (Alm)', 'RUTAN KELAS IIB MARABAHAN', '0851-2610-0185', 'Laki-laki', NULL, NULL, 'Narkotika', 'Pembebasan Bersyarat (PB)', 'Komp. Handil Bakti Jalur Lii No. 08 Rt 018 Rw 002 Kelurahan Berangas Timur Kecamatan Alalak Kabupaten Barito Kuala', NULL, '2026-11-18 02:28:32', '2026-12-01 00:15:18'),
(5, '1980/DW/XI/2026', 'Heriansyah ALS Heri BIN Riduansyah (ALM)', 'LAPAS TANJUNG', '0851-2610-0185', 'Laki-laki', NULL, '09:00:00', 'Narkotika', 'Pembebasan Bersyarat (PB)', 'Jl. Kelayan B Tengah Gg. Gembira Rt. 016 Rw. 002 Kel. Kelayan Tengah Kec. Banjarmasin Selatan Kota Banjarmasin', NULL, '2026-11-18 02:28:31', '2026-11-30 07:26:08'),
(6, '1800/DW/XI/2026', 'Zaenal Abidin BIN Koderi (ALM)', 'LAPAS KELAS IIB BANJARBARU', '0851-2610-0185', 'Laki-laki', NULL, '09:00:00', 'Narkotika', 'Cuti Bersyarat (CB)', 'Jln. Sidomulyo Raya III Komp.Astp Blok B NO.16 RT.07 RW.09 Kel. Landasan Ulin Kota Banjarbaru', NULL, '2026-11-18 02:28:30', '2026-12-01 00:36:54'),
(7, '1070/DW/VIII/2026', 'Rachmat Sandi BIN Ahmad Al Kusasi (ALM)', 'RUTAN KELAS IIB PELAIHARI', '0851-2610-0185', 'Laki-laki', NULL, NULL, 'Narkotika', 'Cuti Bersyarat (CB)', 'Komplek Griya Indah E No. 07 Rt. 004 Rw. 001 Kel. Sungai Paring Kec. Martapura Kab. Banjar Prov. Kalimantan Selatan', NULL, '2026-11-18 02:28:29', '2026-12-01 00:15:43'),
(8, '1972/DW/XI/2026', 'Supi Yadi BIN Syah Yani', 'RUTAN KELAS IIB PELAIHARI', '0851-2610-0185', 'Laki-laki', NULL, '10:45:00', 'Pencurian', 'Cuti Bersyarat (CB)', 'Jl. A. Yani Rt. 005 Rw. 002 Desa Jorong Kec.jorong Kab. Tanah Laut Prov. Kalimantan Selatan', NULL, '2026-11-18 02:28:28', '2026-12-03 03:17:02'),
(9, '1135/DW/IX/2026', 'Putri Agustina BINTI Dikansyah', 'RUTAN KELAS IIB MARABAHAN', '0851-2610-0185', 'Perempuan', NULL, '11:20:00', 'Penggelapan', 'Cuti Bersyarat (CB)', 'Jl. Aes. Nasution Rt 004 Rw 001 Kelurahan Marabahan Kota Kecamatan Marabahan Kabupaten Barito Kuala Provinsi Kalimantan Selatan', NULL, '2026-11-18 02:28:27', '2026-12-01 00:16:11'),
(10, '1136/DW/IX/2026', 'Sifa Rahayu BINTI Mardani (ALM)', 'RUTAN KELAS IIB MARABAHAN', '0851-2610-0185', 'Perempuan', NULL, NULL, 'Penggelapan', 'Cuti Bersyarat (CB)', 'Jl. Jendral Sudirman Rt 015 Rw 001 Kelurahan Marabahan Kota Kecamatan Marabahan Kabupaten Barito Kuala Provinsi Kalimantan Selatan', NULL, '2026-11-18 02:28:26', '2026-12-01 00:16:33'),
(57, '2001/DW/XI/2026', 'Miko Jeje', 'LAPAS TANJUNG', NULL, 'Laki-laki', NULL, '09:00:00', 'Narkotika', 'Cuti Bersyarat (CB)', 'Jl. Balon Hijau', NULL, '2026-12-12 06:11:08', '2026-12-12 06:24:34');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2024_01_01_000001_create_role_table', 1),
(5, '2024_01_01_000002_create_pegawai_table', 1),
(6, '2024_01_01_000003_create_surat_table', 1),
(7, '2024_01_01_000004_create_surat_masuk_table', 1),
(8, '2024_01_01_000005_create_surat_keluar_table', 1),
(9, '2024_01_01_000006_create_klien_table', 1),
(10, '2024_01_01_000007_create_atur_jadwal_table', 1),
(11, '2024_01_01_000008_create_status_bimbingan_table', 1),
(12, '2024_01_01_000009_create_jadwal_bimbingan_table', 1),
(13, '2024_01_01_000010_create_kehadiran_klien_table', 1),
(14, '2024_01_01_000011_add_figma_fields', 2),
(15, '2024_01_01_000012_add_status_kehadiran_to_kehadiran_klien', 3),
(16, '2024_01_01_000013_add_asal_upt_and_jenis_bimbingan_to_klien', 4),
(17, '2024_01_01_000014_replace_klien_with_new_data', 5),
(18, '2024_01_01_000015_deduplicate_kehadiran_klien_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` bigint UNSIGNED NOT NULL,
  `id_role` bigint UNSIGNED NOT NULL,
  `nama_pegawai` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip_usn` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `id_role`, `nama_pegawai`, `nip_usn`, `password`, `jabatan`, `alamat`, `foto`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'Novia Kusuma Pertiwi', '198501152010121001', '$2y$12$JRd0hqLgK/P.x4VxH32TwO2ZHcQK.EIHOFbR5mr7IqB/dBBZrVwRG', 'Bagian Umum', 'Jl. Hasan Basri No. 12 Banjarmasin', NULL, 'PUxeMtysWQLqABELiauj3aKxVwDHyXUoo5GlEZjzrgrf39wvRjfuJG62VBf2', '2026-11-02 16:47:22', '2026-11-19 01:56:13'),
(2, 2, 'Muhammad Iqbal Ramadhan, S.Tr.Pas.', '199003202015031002', '$2y$12$vqAl5zes.PnHlbMAdmTz9OXXjDhlslvzXonxV.Kq/izykAaGuFREK', 'Pembimbing Kemasyarakatan Pertama', 'Kota Banjarmasin', 'foto_pegawai/pk_1796087801.jpeg', 'VsXFTn9fvfHpJKjUpEPyMhsu2hpsIqnBfmP8uo00OAWFbJyjTV8mjovlaRKm', '2026-11-02 16:47:22', '2026-12-01 01:16:41'),
(3, 2, 'Ahmad Fauzi, S.Psi.', '199205122018012003', '$2y$12$qM4/IrSzHahWs1IhLOAHKOxgUZu4JDy05T19yx1cjkxFGP7DCky36', 'Pembimbing Kemasyarakatan Muda', NULL, NULL, NULL, '2026-11-02 16:47:22', '2026-11-02 16:47:22');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id_role` bigint UNSIGNED NOT NULL,
  `nama_role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id_role`, `nama_role`, `created_at`, `updated_at`) VALUES
(1, 'Admin / Bagian Umum', '2026-11-02 16:47:20', '2026-11-02 16:47:20'),
(2, 'Pembimbing Kemasyarakatan', '2026-11-02 16:47:20', '2026-11-02 16:47:20');

-- --------------------------------------------------------

--
-- Table structure for table `status_bimbingan`
--

CREATE TABLE `status_bimbingan` (
  `id_status_bimbingan` bigint UNSIGNED NOT NULL,
  `nama_status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `status_bimbingan`
--

INSERT INTO `status_bimbingan` (`id_status_bimbingan`, `nama_status`, `created_at`, `updated_at`) VALUES
(1, 'Dijadwalkan Ulang', '2026-11-02 16:47:20', '2026-11-03 02:08:02'),
(2, 'Hadir', '2026-11-02 16:47:20', '2026-11-03 02:08:02'),
(3, 'Tidak Hadir', '2026-11-02 16:47:20', '2026-11-03 02:08:02'),
(4, 'Terjadwal', '2026-11-02 16:47:20', '2026-11-03 02:08:02');

-- --------------------------------------------------------

--
-- Table structure for table `surat`
--

CREATE TABLE `surat` (
  `id_surat` bigint UNSIGNED NOT NULL,
  `nama_surat` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_pegawai` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `surat`
--

INSERT INTO `surat` (`id_surat`, `nama_surat`, `created_at`, `updated_at`, `id_pegawai`) VALUES
(1, 'Surat Keputusan (SK)', '2026-11-02 16:47:20', '2026-11-02 16:47:20', NULL),
(2, 'Surat Pengantar Penelitian Kemasyarakatan (Litmas)', '2026-11-02 16:47:20', '2026-11-02 16:47:20', NULL),
(3, 'Surat Panggilan Klien', '2026-11-02 16:47:20', '2026-11-02 16:47:20', NULL),
(4, 'Surat Pemberitahuan Bimbingan', '2026-11-02 16:47:20', '2026-11-02 16:47:20', NULL),
(5, 'Berkas Usulan Integrasi PB/CB/CMB', '2026-11-02 16:47:20', '2026-11-02 16:47:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `surat_keluar`
--

CREATE TABLE `surat_keluar` (
  `id_surat_keluar` bigint UNSIGNED NOT NULL,
  `id_surat` bigint UNSIGNED NOT NULL,
  `no_surat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tujuan_surat` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_keluar` date NOT NULL,
  `perihal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `upload_dokumen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `surat_keluar`
--

INSERT INTO `surat_keluar` (`id_surat_keluar`, `id_surat`, `no_surat`, `tujuan_surat`, `tgl_keluar`, `perihal`, `lampiran`, `keterangan`, `upload_dokumen`, `created_at`, `updated_at`) VALUES
(1, 2, 'W19.PAS.PAS.10-PK.02.01-094', 'Lapas Kelas IIA Banjarmasin', '2026-10-28', 'Penyampaian Laporan Hasil Penelitian Kemasyarakatan (Litmas) Program PB/CB/CMB', NULL, NULL, 'surat/surat_keluar_1796266814_6b10db3e0faa6.pdf', '2026-11-02 16:47:22', '2026-12-03 03:00:14'),
(2, 3, 'W19.PAS.PAS.10-PK.02.02-112', 'Klien Pemasyarakatan & Penjamin', '2026-10-31', 'Surat Pemanggilan Sesi Bimbingan Kepribadian Khusus Tahap Lanjutan', NULL, NULL, 'surat/surat_keluar_1795486633_6b04f3a97252d.docx', '2026-11-02 16:47:22', '2026-11-24 02:17:14'),
(65, 5, 'W19.PAS-UM.01.01-448', 'Bapas Kelas I Banjarmasin', '2026-12-12', 'Surat Usulan Integrasi Pembebasan  Bersyarat (PB)', NULL, NULL, NULL, '2026-12-12 06:03:44', '2026-12-12 06:03:44');

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id_surat_masuk` bigint UNSIGNED NOT NULL,
  `id_surat` bigint UNSIGNED NOT NULL,
  `no_surat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asal_surat` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_masuk` date NOT NULL,
  `tgl_diterima` date DEFAULT NULL,
  `tujuan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perihal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `upload_dokumen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `surat_masuk`
--

INSERT INTO `surat_masuk` (`id_surat_masuk`, `id_surat`, `no_surat`, `asal_surat`, `tgl_masuk`, `tgl_diterima`, `tujuan`, `perihal`, `lampiran`, `keterangan`, `upload_dokumen`, `created_at`, `updated_at`) VALUES
(1, 2, 'W19.PAS.PAS.1-PK.01.04-128', 'Lapas Kelas IIA Banjarmasin', '2026-10-24', '2026-10-24', 'Kasi Bimbingan Klien Anak - Sub Seksi Bimker', 'Pengantar Permohonan Litmas Integrasi Pembebasan Bersyarat WBP', '1 Berkas', NULL, 'surat/surat_masuk_1795051112_6afe4e68d0738.pdf', '2026-11-02 16:47:22', '2026-11-19 01:18:32'),
(2, 1, 'W19.PAS-UM.01.01-445', 'Kantor Wilayah Kemenkumham Kalsel', '2026-10-24', '2026-10-24', 'Kasi Bimbingan Klien Anak - Sub Seksi Registrasi', 'Surat Keputusan Pelaksanaan Monitoring dan Evaluasi Kearsipan Bapas', NULL, NULL, 'surat/surat_masuk_1795051173_6afe4ea5a928f.pdf', '2026-11-02 16:47:22', '2026-12-01 01:14:57'),
(64, 1, 'W19.PAS.PAS.10-PK.02.02-112', 'Kantor Wilayah Kemenkumham Kalsel', '2026-12-01', '2026-12-02', 'Kasi Bimbingan Klien Anak - Sub Seksi Bimker', 'Surat Keputusan Pelaksanaan Monitoring dan Evaluasi Kearsipan Bapas', '1 Berkas', NULL, NULL, '2026-12-03 03:44:47', '2026-12-03 03:04:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `atur_jadwal`
--
ALTER TABLE `atur_jadwal`
  ADD PRIMARY KEY (`id_atur_jadwal`),
  ADD KEY `atur_jadwal_id_klien_foreign` (`id_klien`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jadwal_bimbingan`
--
ALTER TABLE `jadwal_bimbingan`
  ADD PRIMARY KEY (`id_jadwal_bimbingan`),
  ADD KEY `jadwal_bimbingan_id_pegawai_foreign` (`id_pegawai`),
  ADD KEY `jadwal_bimbingan_id_klien_foreign` (`id_klien`),
  ADD KEY `jadwal_bimbingan_id_status_bimbingan_foreign` (`id_status_bimbingan`);

--
-- Indexes for table `kehadiran_klien`
--
ALTER TABLE `kehadiran_klien`
  ADD PRIMARY KEY (`id_kehadiran`),
  ADD KEY `kehadiran_klien_id_jadwal_bimbingan_foreign` (`id_jadwal_bimbingan`),
  ADD KEY `kehadiran_klien_id_klien_foreign` (`id_klien`);

--
-- Indexes for table `klien`
--
ALTER TABLE `klien`
  ADD PRIMARY KEY (`id_klien`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`),
  ADD UNIQUE KEY `pegawai_nip_usn_unique` (`nip_usn`),
  ADD KEY `pegawai_id_role_foreign` (`id_role`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id_role`);

--
-- Indexes for table `status_bimbingan`
--
ALTER TABLE `status_bimbingan`
  ADD PRIMARY KEY (`id_status_bimbingan`);

--
-- Indexes for table `surat`
--
ALTER TABLE `surat`
  ADD PRIMARY KEY (`id_surat`),
  ADD KEY `fk_surat_pegawai` (`id_pegawai`);

--
-- Indexes for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD PRIMARY KEY (`id_surat_keluar`),
  ADD KEY `surat_keluar_id_surat_foreign` (`id_surat`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id_surat_masuk`),
  ADD KEY `surat_masuk_id_surat_foreign` (`id_surat`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `atur_jadwal`
--
ALTER TABLE `atur_jadwal`
  MODIFY `id_atur_jadwal` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal_bimbingan`
--
ALTER TABLE `jadwal_bimbingan`
  MODIFY `id_jadwal_bimbingan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=278;

--
-- AUTO_INCREMENT for table `kehadiran_klien`
--
ALTER TABLE `kehadiran_klien`
  MODIFY `id_kehadiran` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=257;

--
-- AUTO_INCREMENT for table `klien`
--
ALTER TABLE `klien`
  MODIFY `id_klien` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id_pegawai` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id_role` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `status_bimbingan`
--
ALTER TABLE `status_bimbingan`
  MODIFY `id_status_bimbingan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `surat`
--
ALTER TABLE `surat`
  MODIFY `id_surat` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  MODIFY `id_surat_keluar` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id_surat_masuk` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `atur_jadwal`
--
ALTER TABLE `atur_jadwal`
  ADD CONSTRAINT `atur_jadwal_id_klien_foreign` FOREIGN KEY (`id_klien`) REFERENCES `klien` (`id_klien`) ON DELETE CASCADE;

--
-- Constraints for table `jadwal_bimbingan`
--
ALTER TABLE `jadwal_bimbingan`
  ADD CONSTRAINT `jadwal_bimbingan_id_klien_foreign` FOREIGN KEY (`id_klien`) REFERENCES `klien` (`id_klien`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_bimbingan_id_pegawai_foreign` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_bimbingan_id_status_bimbingan_foreign` FOREIGN KEY (`id_status_bimbingan`) REFERENCES `status_bimbingan` (`id_status_bimbingan`) ON DELETE CASCADE;

--
-- Constraints for table `kehadiran_klien`
--
ALTER TABLE `kehadiran_klien`
  ADD CONSTRAINT `kehadiran_klien_id_jadwal_bimbingan_foreign` FOREIGN KEY (`id_jadwal_bimbingan`) REFERENCES `jadwal_bimbingan` (`id_jadwal_bimbingan`) ON DELETE SET NULL,
  ADD CONSTRAINT `kehadiran_klien_id_klien_foreign` FOREIGN KEY (`id_klien`) REFERENCES `klien` (`id_klien`) ON DELETE CASCADE;

--
-- Constraints for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD CONSTRAINT `pegawai_id_role_foreign` FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`) ON DELETE CASCADE;

--
-- Constraints for table `surat`
--
ALTER TABLE `surat`
  ADD CONSTRAINT `fk_surat_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD CONSTRAINT `surat_keluar_id_surat_foreign` FOREIGN KEY (`id_surat`) REFERENCES `surat` (`id_surat`) ON DELETE CASCADE;

--
-- Constraints for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD CONSTRAINT `surat_masuk_id_surat_foreign` FOREIGN KEY (`id_surat`) REFERENCES `surat` (`id_surat`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
