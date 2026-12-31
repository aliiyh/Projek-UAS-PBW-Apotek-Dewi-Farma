-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 04:44 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_apotek_dewi_farma_pulih`
--

-- --------------------------------------------------------

--
-- Table structure for table `batch_produk`
--

CREATE TABLE `batch_produk` (
  `id_batch_produk` bigint(20) UNSIGNED NOT NULL,
  `id_produk` bigint(20) UNSIGNED NOT NULL,
  `id_pemasok` bigint(20) UNSIGNED DEFAULT NULL,
  `jumlah_awal` int(11) NOT NULL,
  `stok_tersedia` int(11) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `tanggal_exp` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `batch_produk`
--

INSERT INTO `batch_produk` (`id_batch_produk`, `id_produk`, `id_pemasok`, `jumlah_awal`, `stok_tersedia`, `tanggal_masuk`, `tanggal_exp`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 5, 0, '2026-12-11', NULL, NULL, '2026-12-11 06:34:46', '2026-12-21 02:59:26'),
(2, 2, 1, 100, 94, '2026-12-12', '2029-07-27', NULL, '2026-12-11 21:06:48', '2026-12-26 14:54:38'),
(3, 1, 4, 3, 3, '2026-12-12', NULL, NULL, '2026-12-12 02:58:53', '2026-12-12 02:58:53'),
(4, 3, 1, 5, 0, '2026-12-12', '2026-12-14', NULL, '2026-12-12 03:06:02', '2026-12-17 05:50:52'),
(5, 4, 4, 17, 10, '2026-12-13', '2027-03-04', NULL, '2026-12-12 20:20:11', '2026-12-18 03:00:07'),
(6, 5, 1, 17, 16, '2026-12-17', '2029-12-17', NULL, '2026-12-17 05:52:48', '2026-12-26 14:54:38'),
(7, 3, 1, 13, 10, '2026-12-17', '2029-12-17', NULL, '2026-12-17 05:53:43', '2026-12-21 02:59:26'),
(8, 6, 4, 25, 0, '2026-12-17', '2028-11-10', NULL, '2026-12-17 05:55:46', '2026-12-21 03:59:47'),
(9, 7, 4, 3, 0, '2026-12-17', '2026-12-18', NULL, '2026-12-17 05:57:07', '2026-12-21 02:56:32'),
(10, 8, 2, 20, 19, '2026-12-20', '2029-05-19', NULL, '2026-12-20 05:12:49', '2026-12-26 15:18:25'),
(11, 3, 1, 17, 17, '2026-12-20', '2030-07-08', NULL, '2026-12-20 05:13:36', '2026-12-20 05:13:36'),
(14, 6, 4, 7, 0, '2026-11-06', '2029-07-25', NULL, '2026-12-20 07:42:45', '2026-12-21 03:59:47'),
(15, 7, 4, 12, 12, '2026-10-15', '2029-10-12', NULL, '2026-12-20 07:44:47', '2026-12-20 07:44:47'),
(16, 9, 1, 20, 0, '2026-12-21', '2026-12-22', NULL, '2026-12-21 02:51:37', '2026-12-21 03:24:59'),
(17, 9, 1, 1, 1, '2026-12-21', NULL, NULL, '2026-12-21 03:29:28', '2026-12-21 03:29:28'),
(18, 6, 4, 3, 0, '2026-12-21', '2026-12-23', NULL, '2026-12-21 03:53:18', '2026-12-21 03:59:13'),
(19, 11, 1, 5, 5, '2026-12-24', '2026-12-30', 'Baru kirim 5, 10 sisanya diantar tanggal 26 Desember', '2026-12-24 08:36:37', '2026-12-24 08:36:37'),
(20, 12, 2, 11, 6, '2026-08-25', '2027-07-29', NULL, '2026-12-24 21:57:05', '2026-12-26 14:54:38'),
(21, 13, 3, 16, 15, '2026-12-26', '2027-09-21', NULL, '2026-12-26 15:16:50', '2026-12-26 15:18:25');

-- --------------------------------------------------------

--
-- Table structure for table `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `id_detail_penjualan` bigint(20) UNSIGNED NOT NULL,
  `id_penjualan` bigint(20) UNSIGNED NOT NULL,
  `id_produk` bigint(20) UNSIGNED NOT NULL,
  `id_batch_produk` bigint(20) UNSIGNED DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`id_detail_penjualan`, `id_penjualan`, `id_produk`, `id_batch_produk`, `jumlah`, `harga_jual`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 2, 35000.00, 70000.00, '2026-12-11 21:00:22', '2026-12-11 21:00:22'),
(2, 2, 2, 2, 4, 4000.00, 16000.00, '2026-12-12 02:53:48', '2026-12-12 02:53:48'),
(3, 3, 3, 4, 2, 17000.00, 34000.00, '2026-12-12 20:18:18', '2026-12-12 20:18:18'),
(4, 4, 7, 9, 1, 4000.00, 4000.00, '2026-12-17 05:59:30', '2026-12-17 05:59:30'),
(5, 4, 6, 8, 2, 2000.00, 4000.00, '2026-12-17 05:59:30', '2026-12-17 05:59:30'),
(6, 4, 3, 7, 1, 17000.00, 17000.00, '2026-12-17 05:59:30', '2026-12-17 05:59:30'),
(7, 5, 4, 5, 7, 25000.00, 175000.00, '2026-12-18 03:00:07', '2026-12-18 03:00:07'),
(8, 6, 1, 1, 2, 35000.00, 70000.00, '2026-12-21 02:59:26', '2026-12-21 02:59:26'),
(9, 6, 3, 7, 1, 17000.00, 17000.00, '2026-12-21 02:59:26', '2026-12-21 02:59:26'),
(10, 7, 9, 16, 20, 7000.00, 140000.00, '2026-12-21 03:24:59', '2026-12-21 03:24:59'),
(11, 8, 6, 18, 3, 2000.00, 6000.00, '2026-12-21 03:59:13', '2026-12-21 03:59:13'),
(12, 8, 6, 8, 20, 2000.00, 40000.00, '2026-12-21 03:59:13', '2026-12-21 03:59:13'),
(13, 9, 6, 8, 3, 2000.00, 6000.00, '2026-12-21 03:59:47', '2026-12-21 03:59:47'),
(14, 9, 6, 14, 7, 2000.00, 14000.00, '2026-12-21 03:59:47', '2026-12-21 03:59:47'),
(15, 10, 12, 20, 2, 15000.00, 30000.00, '2026-12-25 06:19:55', '2026-12-25 06:19:55'),
(16, 11, 12, 20, 3, 15000.00, 45000.00, '2026-12-26 14:54:38', '2026-12-26 14:54:38'),
(17, 11, 2, 2, 1, 4000.00, 4000.00, '2026-12-26 14:54:38', '2026-12-26 14:54:38'),
(18, 11, 5, 6, 1, 4500.00, 4500.00, '2026-12-26 14:54:38', '2026-12-26 14:54:38'),
(19, 12, 13, 21, 1, 28000.00, 28000.00, '2026-12-26 15:18:25', '2026-12-26 15:18:25'),
(20, 12, 8, 10, 1, 18000.00, 18000.00, '2026-12-26 15:18:25', '2026-12-26 15:18:25');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Alat Kesehatan', '2026-12-11 06:28:01', '2026-12-11 06:28:01'),
(2, 'Obat', '2026-12-11 21:01:18', '2026-12-11 21:01:18'),
(3, 'Perawatan', '2026-12-17 05:54:18', '2026-12-17 05:54:18'),
(5, 'Baby Care', '2026-12-26 15:11:53', '2026-12-26 15:11:53');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_12_06_083136_create_kategori_table', 1),
(6, '2026_12_06_083213_create_produk_table', 1),
(7, '2026_12_06_083250_create_batch_produk_table', 1),
(8, '2026_12_06_083314_create_riwayat_stok_table', 1),
(9, '2026_12_06_083328_create_penjualan_table', 1),
(10, '2026_12_06_083344_create_detail_penjualan_table', 1),
(12, '2026_12_10_130647_update_users_table_for_role_and_email', 2),
(13, '2026_12_10_132215_add_email_and_role_to_users_table', 3),
(14, '2026_12_11_000001_normalize_user_roles', 4),
(15, '2026_12_20_133913_create_pengaturan_arsip_table', 5),
(16, '2026_12_24_150101_create_pemasoks_table', 6),
(17, '2026_12_24_150143_add_id_pemasok_to_batch_produk_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemasok`
--

CREATE TABLE `pemasok` (
  `id_pemasok` bigint(20) UNSIGNED NOT NULL,
  `nama_pemasok` varchar(150) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemasok`
--

INSERT INTO `pemasok` (`id_pemasok`, `nama_pemasok`, `no_telepon`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'PT. Obat Jaya', '0812341234', 'Cipaku city', '2026-12-24 08:33:41', '2026-12-24 08:33:41'),
(2, 'PT. Sumber Sehat', NULL, NULL, '2026-12-24 21:47:43', '2026-12-24 21:47:43'),
(3, 'PT. Pikar', NULL, NULL, '2026-12-24 22:55:52', '2026-12-24 22:55:52'),
(4, 'PT. Sehat Sentosa', NULL, NULL, '2026-12-24 22:56:05', '2026-12-24 22:56:05');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan_arsip`
--

CREATE TABLE `pengaturan_arsip` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `periode_bulan` tinyint(3) UNSIGNED NOT NULL DEFAULT 3,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengaturan_arsip`
--

INSERT INTO `pengaturan_arsip` (`id`, `periode_bulan`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-12-20 06:48:47', '2026-12-20 07:50:55');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `nomor_transaksi` varchar(50) NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `total_pembayaran` decimal(12,2) NOT NULL,
  `metode_pembayaran` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `id_user`, `nomor_transaksi`, `tanggal_transaksi`, `total_pembayaran`, `metode_pembayaran`, `created_at`, `updated_at`) VALUES
(1, 2, 'DF-20261212040022-8B60DB', '2026-12-12 04:00:22', 70000.00, 'Tunai', '2026-12-11 21:00:22', '2026-12-11 21:00:22'),
(2, 2, 'DF-20261212095347-A21B28', '2026-12-12 09:53:47', 16000.00, 'QRIS', '2026-12-12 02:53:47', '2026-12-12 02:53:48'),
(3, 2, 'DF-20261213031818-7A31FB', '2026-12-13 03:18:18', 34000.00, 'Tunai', '2026-12-12 20:18:18', '2026-12-12 20:18:18'),
(4, 2, 'DF-20261217125930-7CD382', '2026-12-17 12:59:30', 25000.00, 'Tunai', '2026-12-17 05:59:30', '2026-12-17 05:59:30'),
(5, 2, 'DF-20261218100007-20FD4F', '2026-12-18 10:00:07', 175000.00, 'Tunai', '2026-12-18 03:00:07', '2026-12-18 03:00:07'),
(6, 2, 'DF-20261221095926-1FA06F', '2026-12-21 09:59:26', 87000.00, 'Tunai', '2026-12-21 02:59:26', '2026-12-21 02:59:26'),
(7, 2, 'DF-20261221102459-0DF22B', '2026-12-21 10:24:59', 140000.00, 'Tunai', '2026-12-21 03:24:59', '2026-12-21 03:24:59'),
(8, 2, 'DF-20261221105913-202187', '2026-12-21 10:59:13', 46000.00, 'QRIS', '2026-12-21 03:59:13', '2026-12-21 03:59:13'),
(9, 2, 'DF-20261221105947-D3F575', '2026-12-21 10:59:47', 20000.00, 'Tunai', '2026-12-21 03:59:47', '2026-12-21 03:59:47'),
(10, 2, 'DF-20261225131955-12D212', '2026-12-25 13:19:55', 30000.00, 'QRIS', '2026-12-25 06:19:55', '2026-12-25 06:19:55'),
(11, 3, 'DF-20261226215438-09EF3C', '2026-12-26 21:54:38', 53500.00, 'QRIS', '2026-12-26 14:54:38', '2026-12-26 14:54:38'),
(12, 1, 'DF-20261226221825-B6ACD8', '2026-12-26 22:18:25', 46000.00, 'Transfer', '2026-12-26 15:18:25', '2026-12-26 15:18:25');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` bigint(20) UNSIGNED NOT NULL,
  `id_kategori` bigint(20) UNSIGNED NOT NULL,
  `kode_produk` varchar(50) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `satuan` varchar(30) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kategori`, `kode_produk`, `nama_produk`, `satuan`, `harga_jual`, `stok`, `created_at`, `updated_at`) VALUES
(1, 1, 'AK0001', 'Termometer Digital', 'Pcs', 35000.00, 3, '2026-12-11 06:32:55', '2026-12-21 02:59:26'),
(2, 2, 'OB0001', 'Paracetamol', 'Strip', 4000.00, 94, '2026-12-11 21:05:23', '2026-12-26 14:54:38'),
(3, 2, 'OB0002', 'OBH sirup', 'botol', 17000.00, 27, '2026-12-12 03:05:18', '2026-12-21 02:59:26'),
(4, 1, 'AK0002', 'Cairan Infus', 'Botol', 25000.00, 10, '2026-12-12 20:19:24', '2026-12-18 03:00:07'),
(5, 2, 'OB003', 'Flucadex', 'Strip', 4500.00, 16, '2026-12-17 05:52:08', '2026-12-26 14:54:38'),
(6, 3, 'PR0001', 'Koyo', 'Pcs', 2000.00, 0, '2026-12-17 05:55:04', '2026-12-21 03:59:47'),
(7, 2, 'OB004', 'Ranitidine', 'Strip', 4000.00, 12, '2026-12-17 05:56:31', '2026-12-21 02:56:32'),
(8, 3, 'PR002', 'Minyak GPU', 'Botol', 18000.00, 19, '2026-12-20 05:12:02', '2026-12-26 15:18:25'),
(9, 2, 'OB005', 'Oskadon', 'Strip', 7000.00, 1, '2026-12-21 02:47:05', '2026-12-21 03:29:28'),
(11, 2, 'OB006', 'Promag Cair', 'Botol', 18000.00, 5, '2026-12-24 08:29:34', '2026-12-24 08:36:37'),
(12, 1, 'AK003', 'Hansaplast Rol', 'Roll', 15000.00, 6, '2026-12-24 21:56:00', '2026-12-26 14:54:38'),
(13, 5, 'BC0001', 'Baby Care Salep Ruam 20gr', 'Tube', 28000.00, 15, '2026-12-26 15:14:17', '2026-12-26 15:18:25');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_stok`
--

CREATE TABLE `riwayat_stok` (
  `id_riwayat_stok` bigint(20) UNSIGNED NOT NULL,
  `id_produk` bigint(20) UNSIGNED NOT NULL,
  `id_batch_produk` bigint(20) UNSIGNED DEFAULT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `tanggal` datetime NOT NULL,
  `jenis_transaksi` varchar(30) NOT NULL,
  `jumlah_masuk` int(11) NOT NULL DEFAULT 0,
  `jumlah_keluar` int(11) NOT NULL DEFAULT 0,
  `stok_sebelum` int(11) NOT NULL,
  `stok_sesudah` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_stok`
--

INSERT INTO `riwayat_stok` (`id_riwayat_stok`, `id_produk`, `id_batch_produk`, `id_user`, `tanggal`, `jenis_transaksi`, `jumlah_masuk`, `jumlah_keluar`, `stok_sebelum`, `stok_sesudah`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, '2026-12-11 13:34:46', 'barang_masuk', 5, 0, 0, 5, 'PT. Pikar', '2026-12-11 06:34:46', '2026-12-11 06:34:46'),
(2, 1, 1, 2, '2026-12-11 00:00:00', 'barang_rusak', 0, 1, 5, 4, 'Tidak dapat menyala', '2026-12-11 06:37:34', '2026-12-11 06:37:34'),
(3, 1, 1, 2, '2026-12-12 04:00:22', 'penjualan', 0, 2, 4, 2, 'Penjualan DF-20261212040022-8B60DB', '2026-12-11 21:00:22', '2026-12-11 21:00:22'),
(4, 2, 2, 2, '2026-12-12 04:06:48', 'barang_masuk', 100, 0, 0, 100, 'Pt. Obat jaya', '2026-12-11 21:06:48', '2026-12-11 21:06:48'),
(5, 2, 2, 2, '2026-12-12 09:53:48', 'penjualan', 0, 4, 100, 96, 'Penjualan DF-20261212095347-A21B28', '2026-12-12 02:53:48', '2026-12-12 02:53:48'),
(6, 1, 3, 1, '2026-12-12 09:58:53', 'barang_masuk', 3, 0, 2, 5, 'Distrubutor online', '2026-12-12 02:58:53', '2026-12-12 02:58:53'),
(7, 2, 2, 1, '2026-12-12 00:00:00', 'barang_rusak', 0, 1, 96, 95, 'Kemasan terbuka', '2026-12-12 03:02:41', '2026-12-12 03:02:41'),
(8, 3, 4, 1, '2026-12-12 10:06:02', 'barang_masuk', 5, 0, 0, 5, 'PT. Obat jaya', '2026-12-12 03:06:02', '2026-12-12 03:06:02'),
(9, 3, 4, 2, '2026-12-13 03:18:18', 'penjualan', 0, 2, 5, 3, 'Penjualan DF-20261213031818-7A31FB', '2026-12-12 20:18:18', '2026-12-12 20:18:18'),
(10, 4, 5, 2, '2026-12-13 03:20:11', 'barang_masuk', 17, 0, 0, 17, 'Pt. Sehat', '2026-12-12 20:20:11', '2026-12-12 20:20:11'),
(11, 3, 4, 1, '2026-12-17 12:50:52', 'kedaluwarsa', 0, 3, 3, 0, 'Stok ditarik karena telah kedaluwarsa', '2026-12-17 05:50:52', '2026-12-17 05:50:52'),
(12, 5, 6, 1, '2026-12-17 12:52:48', 'barang_masuk', 17, 0, 0, 17, 'PT. Obat Jaya', '2026-12-17 05:52:48', '2026-12-17 05:52:48'),
(13, 3, 7, 1, '2026-12-17 12:53:43', 'barang_masuk', 13, 0, 0, 13, 'PT. Obat Jaya', '2026-12-17 05:53:43', '2026-12-17 05:53:43'),
(14, 6, 8, 1, '2026-12-17 12:55:46', 'barang_masuk', 25, 0, 0, 25, 'Penerimaan stok baru', '2026-12-17 05:55:46', '2026-12-17 05:55:46'),
(15, 7, 9, 1, '2026-12-17 12:57:07', 'barang_masuk', 3, 0, 0, 3, 'PT. Sehat Sentosa', '2026-12-17 05:57:07', '2026-12-17 05:57:07'),
(16, 7, 9, 2, '2026-12-17 12:59:30', 'penjualan', 0, 1, 3, 2, 'Penjualan DF-20261217125930-7CD382', '2026-12-17 05:59:30', '2026-12-17 05:59:30'),
(17, 6, 8, 2, '2026-12-17 12:59:30', 'penjualan', 0, 2, 25, 23, 'Penjualan DF-20261217125930-7CD382', '2026-12-17 05:59:30', '2026-12-17 05:59:30'),
(18, 3, 7, 2, '2026-12-17 12:59:30', 'penjualan', 0, 1, 13, 12, 'Penjualan DF-20261217125930-7CD382', '2026-12-17 05:59:30', '2026-12-17 05:59:30'),
(19, 4, 5, 2, '2026-12-18 10:00:07', 'penjualan', 0, 7, 17, 10, 'Penjualan DF-20261218100007-20FD4F', '2026-12-18 03:00:07', '2026-12-18 03:00:07'),
(20, 8, 10, 1, '2026-12-20 12:12:49', 'barang_masuk', 20, 0, 0, 20, 'Sumber sehat', '2026-12-20 05:12:49', '2026-12-20 05:12:49'),
(21, 3, 11, 1, '2026-12-20 12:13:36', 'barang_masuk', 17, 0, 12, 29, 'Pt. Obat Jaya', '2026-12-20 05:13:36', '2026-12-20 05:13:36'),
(24, 6, 14, 2, '2026-11-06 00:00:00', 'barang_masuk', 7, 0, 23, 30, 'Penerimaan stok baru', '2026-12-20 07:42:45', '2026-12-20 07:42:45'),
(25, 7, 15, 2, '2026-10-15 00:00:00', 'barang_masuk', 12, 0, 2, 14, 'Penerimaan stok baru', '2026-12-20 07:44:47', '2026-12-20 07:44:47'),
(26, 9, 16, 2, '2026-12-21 00:00:00', 'barang_masuk', 20, 0, 0, 20, 'Pt. Obat Jaya', '2026-12-21 02:51:37', '2026-12-21 02:51:37'),
(27, 3, 7, 2, '2026-12-21 00:00:00', 'barang_rusak', 0, 1, 29, 28, 'Botol kemasan bocor', '2026-12-21 02:53:32', '2026-12-21 02:53:32'),
(28, 7, 9, 2, '2026-12-21 09:56:32', 'kedaluwarsa', 0, 2, 14, 12, 'Stok ditarik karena telah kedaluwarsa', '2026-12-21 02:56:32', '2026-12-21 02:56:32'),
(29, 1, 1, 2, '2026-12-21 09:59:26', 'penjualan', 0, 2, 5, 3, 'Penjualan DF-20261221095926-1FA06F', '2026-12-21 02:59:26', '2026-12-21 02:59:26'),
(30, 3, 7, 2, '2026-12-21 09:59:26', 'penjualan', 0, 1, 28, 27, 'Penjualan DF-20261221095926-1FA06F', '2026-12-21 02:59:26', '2026-12-21 02:59:26'),
(31, 9, 16, 2, '2026-12-21 10:24:59', 'penjualan', 0, 20, 20, 0, 'Penjualan DF-20261221102459-0DF22B', '2026-12-21 03:24:59', '2026-12-21 03:24:59'),
(32, 9, 17, 2, '2026-12-21 00:00:00', 'barang_masuk', 1, 0, 0, 1, 'Pt. obat jaya', '2026-12-21 03:29:28', '2026-12-21 03:29:28'),
(33, 6, 18, 2, '2026-12-21 00:00:00', 'barang_masuk', 3, 0, 30, 33, 'Pt. Sehat sentosa', '2026-12-21 03:53:18', '2026-12-21 03:53:18'),
(34, 6, 18, 2, '2026-12-21 10:59:13', 'penjualan', 0, 3, 33, 30, 'Penjualan DF-20261221105913-202187', '2026-12-21 03:59:13', '2026-12-21 03:59:13'),
(35, 6, 8, 2, '2026-12-21 10:59:13', 'penjualan', 0, 20, 30, 10, 'Penjualan DF-20261221105913-202187', '2026-12-21 03:59:13', '2026-12-21 03:59:13'),
(36, 6, 8, 2, '2026-12-21 10:59:47', 'penjualan', 0, 3, 10, 7, 'Penjualan DF-20261221105947-D3F575', '2026-12-21 03:59:47', '2026-12-21 03:59:47'),
(37, 6, 14, 2, '2026-12-21 10:59:47', 'penjualan', 0, 7, 7, 0, 'Penjualan DF-20261221105947-D3F575', '2026-12-21 03:59:47', '2026-12-21 03:59:47'),
(38, 11, 19, 2, '2026-12-24 00:00:00', 'barang_masuk', 5, 0, 0, 5, 'Baru kirim 5, 10 sisanya diantar tanggal 26 Desember', '2026-12-24 08:36:37', '2026-12-24 08:36:37'),
(39, 12, 20, 2, '2026-08-25 00:00:00', 'barang_masuk', 11, 0, 0, 11, 'Penerimaan stok baru', '2026-12-24 21:57:05', '2026-12-24 21:57:05'),
(40, 12, 20, 2, '2026-12-25 13:19:55', 'penjualan', 0, 2, 11, 9, 'Penjualan DF-20261225131955-12D212', '2026-12-25 06:19:55', '2026-12-25 06:19:55'),
(41, 12, 20, 3, '2026-12-26 21:54:38', 'penjualan', 0, 3, 9, 6, 'Penjualan DF-20261226215438-09EF3C', '2026-12-26 14:54:38', '2026-12-26 14:54:38'),
(42, 2, 2, 3, '2026-12-26 21:54:38', 'penjualan', 0, 1, 95, 94, 'Penjualan DF-20261226215438-09EF3C', '2026-12-26 14:54:38', '2026-12-26 14:54:38'),
(43, 5, 6, 3, '2026-12-26 21:54:38', 'penjualan', 0, 1, 17, 16, 'Penjualan DF-20261226215438-09EF3C', '2026-12-26 14:54:38', '2026-12-26 14:54:38'),
(44, 13, 21, 2, '2026-12-26 00:00:00', 'barang_masuk', 16, 0, 0, 16, 'Penerimaan stok baru', '2026-12-26 15:16:50', '2026-12-26 15:16:50'),
(45, 13, 21, 1, '2026-12-26 22:18:25', 'penjualan', 0, 1, 16, 15, 'Penjualan DF-20261226221825-B6ACD8', '2026-12-26 15:18:25', '2026-12-26 15:18:25'),
(46, 8, 10, 1, '2026-12-26 22:18:25', 'penjualan', 0, 1, 20, 19, 'Penjualan DF-20261226221825-B6ACD8', '2026-12-26 15:18:25', '2026-12-26 15:18:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@dewifarma.com', '$2y$10$LaNpPXGerZump/fh7944Xu6zdqcZxz.lrAwBeu0Bi.e1NTZgrifxi', 'admin', '2026-12-10 21:38:19', '2026-12-10 21:38:19'),
(2, 'owner', 'owner@dewifarma.com', '$2y$10$E9IQ6FH0MB1IfcpCQ6Vtvu.tXQRYsjvidT6WGeJk4e1N6uDBQMyZW', 'owner', '2026-12-11 05:52:36', '2026-12-11 05:52:36'),
(3, 'admin2', 'admin2@gmail.com', '$2y$10$J4pppQXZbEv19Gma7Issrek5qL.dmMN7kWlbJMlYJhdFxNDc/YObK', 'admin', '2026-12-21 03:04:02', '2026-12-21 03:04:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `batch_produk`
--
ALTER TABLE `batch_produk`
  ADD PRIMARY KEY (`id_batch_produk`),
  ADD KEY `batch_produk_id_produk_foreign` (`id_produk`),
  ADD KEY `batch_produk_id_pemasok_foreign` (`id_pemasok`);

--
-- Indexes for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`id_detail_penjualan`),
  ADD KEY `detail_penjualan_id_penjualan_foreign` (`id_penjualan`),
  ADD KEY `detail_penjualan_id_produk_foreign` (`id_produk`),
  ADD KEY `detail_penjualan_id_batch_produk_foreign` (`id_batch_produk`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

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
-- Indexes for table `pemasok`
--
ALTER TABLE `pemasok`
  ADD PRIMARY KEY (`id_pemasok`);

--
-- Indexes for table `pengaturan_arsip`
--
ALTER TABLE `pengaturan_arsip`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD UNIQUE KEY `penjualan_nomor_transaksi_unique` (`nomor_transaksi`),
  ADD KEY `penjualan_id_user_foreign` (`id_user`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD UNIQUE KEY `produk_kode_produk_unique` (`kode_produk`),
  ADD KEY `produk_id_kategori_foreign` (`id_kategori`);

--
-- Indexes for table `riwayat_stok`
--
ALTER TABLE `riwayat_stok`
  ADD PRIMARY KEY (`id_riwayat_stok`),
  ADD KEY `riwayat_stok_id_produk_foreign` (`id_produk`),
  ADD KEY `riwayat_stok_id_batch_produk_foreign` (`id_batch_produk`),
  ADD KEY `riwayat_stok_id_user_foreign` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `batch_produk`
--
ALTER TABLE `batch_produk`
  MODIFY `id_batch_produk` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  MODIFY `id_detail_penjualan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `pemasok`
--
ALTER TABLE `pemasok`
  MODIFY `id_pemasok` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengaturan_arsip`
--
ALTER TABLE `pengaturan_arsip`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `riwayat_stok`
--
ALTER TABLE `riwayat_stok`
  MODIFY `id_riwayat_stok` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `batch_produk`
--
ALTER TABLE `batch_produk`
  ADD CONSTRAINT `batch_produk_id_pemasok_foreign` FOREIGN KEY (`id_pemasok`) REFERENCES `pemasok` (`id_pemasok`) ON DELETE SET NULL,
  ADD CONSTRAINT `batch_produk_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Constraints for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `detail_penjualan_id_batch_produk_foreign` FOREIGN KEY (`id_batch_produk`) REFERENCES `batch_produk` (`id_batch_produk`) ON DELETE SET NULL,
  ADD CONSTRAINT `detail_penjualan_id_penjualan_foreign` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan` (`id_penjualan`),
  ADD CONSTRAINT `detail_penjualan_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Constraints for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Constraints for table `riwayat_stok`
--
ALTER TABLE `riwayat_stok`
  ADD CONSTRAINT `riwayat_stok_id_batch_produk_foreign` FOREIGN KEY (`id_batch_produk`) REFERENCES `batch_produk` (`id_batch_produk`) ON DELETE SET NULL,
  ADD CONSTRAINT `riwayat_stok_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`),
  ADD CONSTRAINT `riwayat_stok_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
