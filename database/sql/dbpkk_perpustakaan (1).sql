-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 03:41 AM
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
-- Database: `dbpkk_perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_buku` varchar(20) NOT NULL,
  `judul_buku` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `tingkat` tinyint(3) UNSIGNED DEFAULT NULL,
  `jenis_peminjaman` enum('paket','umum') NOT NULL DEFAULT 'umum',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `kode_buku`, `judul_buku`, `penulis`, `penerbit`, `tahun_terbit`, `kategori`, `tingkat`, `jenis_peminjaman`, `created_at`, `updated_at`) VALUES
(1, 'BK001', 'Dia Aurora', 'Nurwina Sarii', 'Romancious', '2023', 'Fiksi', NULL, 'umum', '2026-11-04 06:10:37', '2026-11-22 11:36:59'),
(2, 'BK002', 'Matematika', 'Airlangga', 'Airlangga', '2015', 'Pelajaran', 7, 'paket', '2026-11-04 06:28:32', '2026-11-04 09:34:59'),
(3, 'BK003', 'Matematika', 'Airlangga', 'Airlangga', '2013', 'Pelajaran', 8, 'paket', '2026-11-04 06:29:15', '2026-11-04 09:31:25'),
(4, 'BK004', 'Matematika', 'Airlangga', 'Airlangga', '2013', 'Pelajaran', 9, 'paket', '2026-11-09 00:32:27', '2026-11-09 00:32:27'),
(5, 'BK00005', 'Bahasa Indonesia-7', 'Airlangga', 'Airlangga', '2010', 'Pelajaran', 7, 'paket', '2026-11-21 23:28:39', '2026-11-21 23:28:39'),
(6, 'BK00006', 'Bahasa Indonesia-8', 'Airlangga', 'Airlangga', '2010', 'Pelajaran', 8, 'paket', '2026-11-21 23:28:39', '2026-11-21 23:28:39'),
(7, 'BK00007', 'Bahasa Indonesia-9', 'Airlangga', 'Airlangga', '2010', 'Pelajaran', 9, 'paket', '2026-11-21 23:28:39', '2026-11-21 23:28:39'),
(9, 'BK00008', 'Bahasa Inggris-7', 'Airlangga', 'Airlangga', '2011', 'Pelajaran', 7, 'paket', '2026-11-25 11:31:57', '2026-11-25 11:31:57'),
(10, 'BK00009', 'Bahasa Inggris-8', 'Airlangga', 'Airlangga', '2011', 'Pelajaran', 8, 'paket', '2026-11-25 11:31:57', '2026-11-25 11:31:57'),
(11, 'BK00010', 'Bahasa Inggris-9', 'Airlangga', 'Airlangga', '2011', 'Pelajaran', 9, 'paket', '2026-11-25 11:31:57', '2026-11-25 11:31:57');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `peminjaman_id` bigint(20) UNSIGNED NOT NULL,
  `eksemplar_buku_id` bigint(20) UNSIGNED NOT NULL,
  `tahun_ajaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `tanggal_dikembalikan` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan','hilang') NOT NULL DEFAULT 'dipinjam',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_peminjaman`
--

INSERT INTO `detail_peminjaman` (`id`, `peminjaman_id`, `eksemplar_buku_id`, `tahun_ajaran_id`, `tanggal_jatuh_tempo`, `tanggal_dikembalikan`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, '2027-11-02', '2026-11-09', 'dikembalikan', '2026-11-09 22:25:17', '2026-11-10 00:16:03'),
(2, 2, 3, 1, '2027-11-02', '2026-11-13', 'dikembalikan', '2026-11-11 23:59:22', '2026-11-14 01:59:10'),
(7, 7, 3, 1, '2027-11-02', '2026-11-15', 'dikembalikan', '2026-11-16 02:51:59', '2026-11-16 05:21:33'),
(8, 8, 3, 1, '2027-11-02', '2026-11-15', 'dikembalikan', '2026-11-16 05:21:53', '2026-11-16 05:25:00'),
(9, 9, 14, 1, '2027-11-02', '2026-11-22', 'dikembalikan', '2026-11-21 21:06:53', '2026-11-22 09:53:28'),
(10, 10, 15, 1, '2027-11-02', '2026-11-21', 'dikembalikan', '2026-11-22 02:55:30', '2026-11-21 17:03:22'),
(11, 11, 15, 1, '2027-11-02', '2026-11-21', 'dikembalikan', '2026-11-21 17:07:18', '2026-11-21 17:25:10'),
(12, 12, 15, 1, '2027-11-02', '2026-11-21', 'dikembalikan', '2026-11-21 18:15:16', '2026-11-21 18:15:54'),
(13, 13, 15, 1, '2027-11-02', '2026-11-22', 'dikembalikan', '2026-11-21 21:02:13', '2026-11-22 09:54:23'),
(14, 14, 15, 1, '2027-11-02', '2026-11-22', 'dikembalikan', '2026-11-22 12:25:04', '2026-11-22 15:01:49'),
(15, 15, 24, 1, '2027-11-02', '2026-11-22', 'dikembalikan', '2026-11-22 13:33:43', '2026-11-22 14:24:51'),
(16, 16, 21, 1, '2027-11-21', '2026-11-23', 'dikembalikan', '2026-11-22 13:51:20', '2026-11-23 15:37:52'),
(17, 17, 24, 1, '2026-11-21', '2026-11-23', 'dikembalikan', '2026-11-23 14:58:06', '2026-11-23 15:53:32'),
(18, 18, 24, 1, '2027-11-02', '2026-11-26', 'dikembalikan', '2026-11-24 01:58:26', '2026-11-25 21:09:49'),
(19, 19, 25, NULL, '2026-11-21', '2026-11-24', 'dikembalikan', '2026-11-24 13:24:38', '2026-11-24 13:26:44'),
(20, 20, 21, 1, '2027-11-02', '2026-11-25', 'dikembalikan', '2026-11-25 11:42:10', '2026-11-25 11:57:20'),
(21, 20, 27, 1, '2027-11-02', '2026-11-25', 'dikembalikan', '2026-11-25 11:42:10', '2026-11-25 12:11:03'),
(22, 21, 21, 1, '2027-11-02', '2026-11-26', 'dikembalikan', '2026-11-25 12:20:48', '2026-11-26 00:49:40'),
(23, 21, 27, 1, '2027-11-02', '2026-11-26', 'dikembalikan', '2026-11-25 12:20:48', '2026-11-26 00:49:40'),
(24, 22, 24, 1, '2027-11-02', NULL, 'dipinjam', '2026-11-25 21:18:38', '2026-11-25 21:18:38'),
(25, 23, 21, 1, '2027-11-02', '2026-11-26', 'dikembalikan', '2026-11-26 00:59:53', '2026-11-26 01:35:53'),
(26, 23, 27, 1, '2027-11-02', '2026-11-26', 'dikembalikan', '2026-11-26 00:59:53', '2026-11-26 01:35:53'),
(27, 24, 25, NULL, '2026-12-03', '2026-11-26', 'dikembalikan', '2026-11-26 01:30:31', '2026-11-26 01:31:04'),
(28, 25, 25, NULL, '2026-11-25', '2026-11-26', 'dikembalikan', '2026-11-26 01:31:41', '2026-11-26 04:52:16'),
(29, 26, 27, 1, '2027-11-02', '2026-11-28', 'dikembalikan', '2026-11-26 02:54:30', '2026-11-28 11:36:01'),
(30, 27, 21, 1, '2027-11-02', '2026-11-26', 'dikembalikan', '2026-11-26 03:06:43', '2026-11-26 03:07:38'),
(31, 28, 21, 1, '2027-11-02', '2026-11-26', 'dikembalikan', '2026-11-26 04:48:06', '2026-11-26 04:51:16');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pengembalian`
--

CREATE TABLE `detail_pengembalian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengembalian_id` bigint(20) UNSIGNED NOT NULL,
  `detail_peminjaman_id` bigint(20) UNSIGNED NOT NULL,
  `status_pengembalian` enum('sesuai','hilang') NOT NULL DEFAULT 'sesuai',
  `denda` int(11) NOT NULL DEFAULT 0,
  `status_denda` enum('belum_lunas','lunas','tidak_ada') NOT NULL DEFAULT 'tidak_ada',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_pengembalian`
--

INSERT INTO `detail_pengembalian` (`id`, `pengembalian_id`, `detail_peminjaman_id`, `status_pengembalian`, `denda`, `status_denda`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-10 00:16:03', '2026-11-10 00:16:03'),
(2, 2, 2, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-14 01:59:10', '2026-11-14 01:59:10'),
(3, 3, 7, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-16 05:21:33', '2026-11-16 05:21:33'),
(4, 4, 8, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-16 05:25:00', '2026-11-16 05:25:00'),
(5, 5, 10, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-21 17:03:22', '2026-11-21 17:03:22'),
(6, 6, 11, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-21 17:25:10', '2026-11-21 17:25:10'),
(7, 7, 12, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-21 18:15:54', '2026-11-21 18:15:54'),
(8, 8, 9, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-22 09:53:28', '2026-11-22 09:53:28'),
(9, 9, 13, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-22 09:54:23', '2026-11-22 09:54:23'),
(10, 10, 15, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-22 14:24:51', '2026-11-22 14:24:51'),
(11, 11, 14, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-22 15:01:49', '2026-11-22 15:01:49'),
(12, 12, 16, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-23 15:37:52', '2026-11-23 15:37:52'),
(13, 13, 17, 'sesuai', 4000, 'lunas', NULL, '2026-11-23 15:53:32', '2026-11-24 13:01:27'),
(14, 14, 19, 'sesuai', 6000, 'lunas', NULL, '2026-11-24 13:26:44', '2026-11-24 13:27:00'),
(15, 15, 20, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-25 11:57:20', '2026-11-25 11:57:20'),
(16, 16, 21, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-25 12:11:03', '2026-11-25 12:11:03'),
(17, 17, 18, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-25 21:09:49', '2026-11-25 21:09:49'),
(18, 18, 22, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-26 00:49:40', '2026-11-26 00:49:40'),
(19, 18, 23, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-26 00:49:40', '2026-11-26 00:49:40'),
(20, 19, 27, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-26 01:31:04', '2026-11-26 01:31:04'),
(21, 20, 25, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-26 01:35:53', '2026-11-26 01:35:53'),
(22, 20, 26, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-26 01:35:53', '2026-11-26 01:35:53'),
(23, 21, 30, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-26 03:07:38', '2026-11-26 03:07:38'),
(24, 22, 31, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-26 04:51:16', '2026-11-26 04:51:16'),
(25, 23, 28, 'sesuai', 2000, 'belum_lunas', NULL, '2026-11-26 04:52:16', '2026-11-26 04:52:16'),
(26, 24, 29, 'sesuai', 0, 'tidak_ada', NULL, '2026-11-28 11:36:01', '2026-11-28 11:36:01');

-- --------------------------------------------------------

--
-- Table structure for table `eksemplar_buku`
--

CREATE TABLE `eksemplar_buku` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `buku_id` bigint(20) UNSIGNED NOT NULL,
  `barcode` varchar(255) NOT NULL,
  `status` enum('tersedia','dipinjam','hilang','rusak') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `eksemplar_buku`
--

INSERT INTO `eksemplar_buku` (`id`, `buku_id`, `barcode`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'BK002-001', 'tersedia', '2026-11-04 06:30:21', '2026-11-04 10:00:15'),
(3, 4, 'BK004-003', 'tersedia', '2026-11-09 21:15:16', '2026-11-16 05:25:00'),
(4, 2, 'EXP-IG2NDU5WUP', 'tersedia', '2026-11-13 05:18:31', '2026-11-13 05:18:31'),
(5, 2, 'EXP-MEUWBWTDPP', 'tersedia', '2026-11-13 05:18:31', '2026-11-13 05:18:31'),
(6, 2, 'EXP-A4CJE4BSBI', 'tersedia', '2026-11-13 05:18:31', '2026-11-13 05:18:31'),
(7, 2, 'EXP-LLIHHYOSZF', 'tersedia', '2026-11-13 05:18:31', '2026-11-13 05:18:31'),
(8, 2, 'EXP-VLMTYITVDC', 'tersedia', '2026-11-13 05:18:31', '2026-11-13 05:18:31'),
(9, 2, 'EXP-XA1MJXFIFC', 'tersedia', '2026-11-13 05:18:31', '2026-11-13 05:18:31'),
(10, 2, 'EXP-XVBDIPB2DQ', 'tersedia', '2026-11-13 05:18:31', '2026-11-13 05:18:31'),
(11, 2, 'EXP-VI1KORMEVQ', 'tersedia', '2026-11-13 05:18:31', '2026-11-13 05:18:31'),
(12, 2, 'EXP-MQ2AHXEQOB', 'tersedia', '2026-11-13 05:18:31', '2026-11-13 05:18:31'),
(13, 2, 'EXP-SNYDJQ0WPN', 'tersedia', '2026-11-13 05:18:31', '2026-11-13 05:18:31'),
(14, 3, 'EXP-PRV6UL4YBO', 'tersedia', '2026-11-21 20:42:31', '2026-11-22 09:53:28'),
(15, 3, 'EXP-2XN2EYNKD4', 'tersedia', '2026-11-21 20:42:31', '2026-11-22 15:01:49'),
(17, 3, 'EXP-DNDYHBFLNO', 'tersedia', '2026-11-21 20:42:31', '2026-11-21 20:42:31'),
(18, 3, 'EXP-AIMHOIOD2J', 'tersedia', '2026-11-21 20:42:31', '2026-11-21 20:42:31'),
(19, 5, 'EXP-XFQH06LSGZ', 'tersedia', '2026-11-21 23:28:39', '2026-11-21 23:28:39'),
(20, 5, 'EXP-EHUX3OYG9J', 'tersedia', '2026-11-21 23:28:39', '2026-11-21 23:28:39'),
(21, 6, 'EXP-CRZDTBH64C', 'tersedia', '2026-11-21 23:28:39', '2026-11-26 04:51:16'),
(22, 6, 'EXP-DWVKVCRAVY', 'tersedia', '2026-11-21 23:28:39', '2026-11-21 23:28:39'),
(23, 7, 'EXP-HT7GUG8ITY', 'tersedia', '2026-11-21 23:28:39', '2026-11-21 23:28:39'),
(24, 7, 'EXP-Z6EFOSORBO', 'dipinjam', '2026-11-21 23:28:39', '2026-11-25 21:18:38'),
(25, 1, 'EXP-R37C8XHPY4', 'tersedia', '2026-11-24 13:24:01', '2026-11-26 04:52:16'),
(26, 9, 'EXP-DXEKUNOJPZ', 'tersedia', '2026-11-25 11:31:57', '2026-11-25 11:31:57'),
(27, 10, 'EXP-EAU4X6XAOU', 'tersedia', '2026-11-25 11:31:57', '2026-11-28 11:36:01'),
(28, 11, 'EXP-CKWPTR79RT', 'tersedia', '2026-11-25 11:31:57', '2026-11-25 11:31:57');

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
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(5) NOT NULL,
  `tingkat` tinyint(3) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `tingkat`, `created_at`, `updated_at`) VALUES
(1, '9A', 9, '2026-11-08 17:51:06', '2026-11-08 17:51:06'),
(2, '9B', 9, '2026-11-09 01:08:24', '2026-11-09 01:08:24'),
(3, '9C', 9, '2026-11-20 23:19:11', '2026-11-20 23:19:11'),
(4, '9D', 9, '2026-11-20 23:19:24', '2026-11-20 23:19:24'),
(5, '9E', 9, '2026-11-20 23:19:33', '2026-11-20 23:19:33'),
(6, '9F', 9, '2026-11-20 23:19:42', '2026-11-20 23:19:42'),
(7, '9G', 9, '2026-11-20 23:19:52', '2026-11-20 23:19:52'),
(8, '9H', 9, '2026-11-20 23:20:05', '2026-11-20 23:20:05'),
(9, '9I', 9, '2026-11-20 23:20:18', '2026-11-20 23:20:18'),
(10, '9J', 9, '2026-11-20 23:20:36', '2026-11-20 23:20:36'),
(11, '8A', 8, '2026-11-20 23:21:03', '2026-11-20 23:21:03'),
(12, '8B', 8, '2026-11-20 23:21:15', '2026-11-20 23:21:15'),
(13, '8C', 8, '2026-11-20 23:21:26', '2026-11-20 23:21:26'),
(14, '8D', 8, '2026-11-20 23:21:39', '2026-11-20 23:21:39'),
(15, '8E', 8, '2026-11-20 23:21:54', '2026-11-20 23:21:54'),
(16, '8F', 8, '2026-11-20 23:22:04', '2026-11-20 23:22:04'),
(17, '8G', 8, '2026-11-20 23:22:15', '2026-11-20 23:22:15'),
(18, '8H', 8, '2026-11-20 23:22:27', '2026-11-20 23:22:27'),
(19, '8I', 8, '2026-11-20 23:22:36', '2026-11-20 23:22:36'),
(20, '8J', 8, '2026-11-20 23:22:48', '2026-11-20 23:22:48'),
(21, '7A', 7, '2026-11-20 23:23:06', '2026-11-20 23:23:06'),
(22, '7B', 7, '2026-11-20 23:23:15', '2026-11-20 23:23:15'),
(23, '7C', 7, '2026-11-20 23:23:25', '2026-11-20 23:23:25'),
(24, '7D', 7, '2026-11-20 23:23:34', '2026-11-20 23:23:34'),
(25, '7E', 7, '2026-11-20 23:23:44', '2026-11-20 23:23:44'),
(26, '7F', 7, '2026-11-20 23:23:57', '2026-11-20 23:23:57'),
(27, '7G', 7, '2026-11-20 23:24:07', '2026-11-20 23:24:07'),
(28, '7H', 7, '2026-11-20 23:24:17', '2026-11-20 23:24:17'),
(29, '7I', 7, '2026-11-20 23:24:29', '2026-11-20 23:24:29'),
(30, '7J', 7, '2026-11-20 23:24:39', '2026-11-20 23:24:39');

-- --------------------------------------------------------

--
-- Table structure for table `log_activities`
--

CREATE TABLE `log_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `method` varchar(10) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `agent` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `log_activities`
--

INSERT INTO `log_activities` (`id`, `user_id`, `subject`, `url`, `method`, `ip_address`, `agent`, `created_at`, `updated_at`) VALUES
(1, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 05:16:30', '2026-10-19 05:16:30'),
(2, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 05:26:39', '2026-10-19 05:26:39'),
(3, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 05:38:04', '2026-10-19 05:38:04'),
(4, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 05:38:22', '2026-10-19 05:38:22'),
(5, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 05:50:38', '2026-10-19 05:50:38'),
(6, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 07:24:28', '2026-10-19 07:24:28'),
(7, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 07:41:28', '2026-10-19 07:41:28'),
(8, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 07:41:40', '2026-10-19 07:41:40'),
(9, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 20:31:04', '2026-10-19 20:31:04'),
(10, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 22:24:18', '2026-10-19 22:24:18'),
(11, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-02 02:59:50', '2026-11-02 02:59:50'),
(12, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-02 19:33:03', '2026-11-02 19:33:03'),
(13, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-02 19:34:07', '2026-11-02 19:34:07'),
(14, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-02 19:34:30', '2026-11-02 19:34:30'),
(15, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-03 03:02:39', '2026-11-03 03:02:39'),
(16, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-03 03:03:02', '2026-11-03 03:03:02'),
(17, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-03 03:04:49', '2026-11-03 03:04:49'),
(18, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-03 03:12:22', '2026-11-03 03:12:22'),
(19, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-03 03:15:49', '2026-11-03 03:15:49'),
(20, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 05:42:44', '2026-11-04 05:42:44'),
(21, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 23:11:42', '2026-11-04 23:11:42'),
(22, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-06 08:37:35', '2026-11-06 08:37:35'),
(23, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-08 06:25:32', '2026-11-08 06:25:32'),
(24, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-08 23:18:40', '2026-11-08 23:18:40'),
(25, NULL, 'Percobaan Login Gagal Email: admin@gmail.com', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-09 20:59:19', '2026-11-09 20:59:19'),
(26, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-09 20:59:35', '2026-11-09 20:59:35'),
(27, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 06:33:06', '2026-11-11 06:33:06'),
(28, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 23:11:01', '2026-11-11 23:11:01'),
(29, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 23:51:42', '2026-11-11 23:51:42'),
(30, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 23:57:18', '2026-11-11 23:57:18'),
(31, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-13 05:16:23', '2026-11-13 05:16:23'),
(32, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-13 09:02:07', '2026-11-13 09:02:07'),
(33, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-13 19:07:44', '2026-11-13 19:07:44'),
(34, 2, 'Menambahkan anggota: Bara Bintang', 'http://127.0.0.1:8000/anggota', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-13 20:47:22', '2026-11-13 20:47:22'),
(35, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-14 01:09:00', '2026-11-14 01:09:00'),
(36, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-14 01:35:46', '2026-11-14 01:35:46'),
(37, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-14 01:55:58', '2026-11-14 01:55:58'),
(38, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-15 23:39:28', '2026-11-15 23:39:28'),
(39, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 05:20:29', '2026-11-16 05:20:29'),
(40, 2, 'Melakukan peminjaman buku untuk anggota Angkasa Naufal Merapi', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 05:21:53', '2026-11-16 05:21:53'),
(41, 2, 'Memproses pengembalian buku dari anggota Angkasa Naufal Merapi', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 05:25:00', '2026-11-16 05:25:00'),
(42, NULL, 'Percobaan Login Gagal Email: elvauziahsiti@gmail.com', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 09:07:47', '2026-11-16 09:07:47'),
(43, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 09:08:00', '2026-11-16 09:08:00'),
(44, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 20:03:53', '2026-11-16 20:03:53'),
(45, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 22:20:44', '2026-11-16 22:20:44'),
(46, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 22:50:13', '2026-11-16 22:50:13'),
(47, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-19 01:15:35', '2026-11-19 01:15:35'),
(48, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 19:22:03', '2026-11-20 19:22:03'),
(49, 2, 'Memperbarui data anggota: Angkasa Naufal Merapi', 'http://127.0.0.1:8000/anggota/1', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 19:47:53', '2026-11-20 19:47:53'),
(50, 2, 'Memperbarui data anggota: Bara Bintang', 'http://127.0.0.1:8000/anggota/2', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 19:48:38', '2026-11-20 19:48:38'),
(51, 2, 'Menambahkan anggota: Aurora', 'http://127.0.0.1:8000/anggota', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 19:50:31', '2026-11-20 19:50:31'),
(52, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 22:35:23', '2026-11-20 22:35:23'),
(53, 2, 'Menambahkan data kelas: 9C', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:19:11', '2026-11-20 23:19:11'),
(54, 2, 'Menambahkan data kelas: 9D', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:19:24', '2026-11-20 23:19:24'),
(55, 2, 'Menambahkan data kelas: 9E', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:19:33', '2026-11-20 23:19:33'),
(56, 2, 'Menambahkan data kelas: 9F', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:19:42', '2026-11-20 23:19:42'),
(57, 2, 'Menambahkan data kelas: 9G', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:19:52', '2026-11-20 23:19:52'),
(58, 2, 'Menambahkan data kelas: 9H', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:20:05', '2026-11-20 23:20:05'),
(59, 2, 'Menambahkan data kelas: 9I', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:20:18', '2026-11-20 23:20:18'),
(60, 2, 'Menambahkan data kelas: 9J', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:20:36', '2026-11-20 23:20:36'),
(61, 2, 'Menambahkan data kelas: 8A', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:21:03', '2026-11-20 23:21:03'),
(62, 2, 'Menambahkan data kelas: 8B', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:21:15', '2026-11-20 23:21:15'),
(63, 2, 'Menambahkan data kelas: 8C', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:21:26', '2026-11-20 23:21:26'),
(64, 2, 'Menambahkan data kelas: 8D', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:21:39', '2026-11-20 23:21:39'),
(65, 2, 'Menambahkan data kelas: 8E', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:21:54', '2026-11-20 23:21:54'),
(66, 2, 'Menambahkan data kelas: 8F', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:22:04', '2026-11-20 23:22:04'),
(67, 2, 'Menambahkan data kelas: 8G', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:22:15', '2026-11-20 23:22:15'),
(68, 2, 'Menambahkan data kelas: 8H', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:22:27', '2026-11-20 23:22:27'),
(69, 2, 'Menambahkan data kelas: 8I', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:22:36', '2026-11-20 23:22:36'),
(70, 2, 'Menambahkan data kelas: 8J', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:22:48', '2026-11-20 23:22:48'),
(71, 2, 'Menambahkan data kelas: 7A', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:23:06', '2026-11-20 23:23:06'),
(72, 2, 'Menambahkan data kelas: 7B', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:23:15', '2026-11-20 23:23:15'),
(73, 2, 'Menambahkan data kelas: 7C', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:23:25', '2026-11-20 23:23:25'),
(74, 2, 'Menambahkan data kelas: 7D', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:23:34', '2026-11-20 23:23:34'),
(75, 2, 'Menambahkan data kelas: 7E', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:23:44', '2026-11-20 23:23:44'),
(76, 2, 'Menambahkan data kelas: 7F', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:23:57', '2026-11-20 23:23:57'),
(77, 2, 'Menambahkan data kelas: 7G', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:24:07', '2026-11-20 23:24:07'),
(78, 2, 'Menambahkan data kelas: 7H', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:24:17', '2026-11-20 23:24:17'),
(79, 2, 'Menambahkan data kelas: 7I', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:24:29', '2026-11-20 23:24:29'),
(80, 2, 'Menambahkan data kelas: 7J', 'http://127.0.0.1:8000/kelas', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:24:39', '2026-11-20 23:24:39'),
(81, 2, 'Mengimpor data anggota dari Excel', 'http://127.0.0.1:8000/anggota/import', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 23:28:30', '2026-11-20 23:28:30'),
(82, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 20:41:31', '2026-11-21 20:41:31'),
(83, 2, 'Menambahkan data eksemplar buku: 5 eksemplar untuk buku ID 3', 'http://127.0.0.1:8000/eksemplar', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 20:42:31', '2026-11-21 20:42:31'),
(84, 2, 'Peminjaman buku atas nama Salsabila', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 21:06:53', '2026-11-21 21:06:53'),
(85, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 02:25:34', '2026-11-22 02:25:34'),
(86, 2, 'Peminjaman buku atas nama Pujianti', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 02:55:30', '2026-11-22 02:55:30'),
(87, 2, 'Pengembalian buku atas nama Pujianti', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 17:03:22', '2026-11-21 17:03:22'),
(88, 2, 'Peminjaman buku atas nama Pujianti', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 17:07:18', '2026-11-21 17:07:18'),
(89, 2, 'Pengembalian buku atas nama Pujianti', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 17:25:10', '2026-11-21 17:25:10'),
(90, 2, 'Peminjaman buku atas nama Pujianti', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 18:15:16', '2026-11-21 18:15:16'),
(91, 2, 'Pengembalian buku atas nama Pujianti', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 18:15:54', '2026-11-21 18:15:54'),
(92, NULL, 'Percobaan Login Gagal Email: admin123@gmail.com', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 18:13:29', '2026-11-21 18:13:29'),
(93, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 18:14:08', '2026-11-21 18:14:08'),
(94, 2, 'Peminjaman buku atas nama Pujianti', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 21:02:13', '2026-11-21 21:02:13'),
(95, 2, 'Mengimpor data buku dari Excel', 'http://127.0.0.1:8000/buku/import', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 23:28:39', '2026-11-21 23:28:39'),
(96, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 09:51:23', '2026-11-22 09:51:23'),
(97, 2, 'Pengembalian buku atas nama Salsabila', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 09:53:28', '2026-11-22 09:53:28'),
(98, 2, 'Pengembalian buku atas nama Pujianti', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 09:54:23', '2026-11-22 09:54:23'),
(99, 2, 'Menambahkan anggota: Dewi', 'http://127.0.0.1:8000/anggota', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 10:33:50', '2026-11-22 10:33:50'),
(100, 2, 'Memperbarui data anggota: Dewi Sri', 'http://127.0.0.1:8000/anggota/8', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 10:34:32', '2026-11-22 10:34:32'),
(101, 2, 'Menambahkan anggota: Anjani', 'http://127.0.0.1:8000/anggota', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 10:52:53', '2026-11-22 10:52:53'),
(102, 2, 'Memperbarui data anggota: Anjani Sari', 'http://127.0.0.1:8000/anggota/9', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 10:53:07', '2026-11-22 10:53:07'),
(103, 2, 'Menghapus data anggota: Anjani Sari', 'http://127.0.0.1:8000/anggota/9', 'DELETE', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 10:53:20', '2026-11-22 10:53:20'),
(104, 2, 'Menghapus data anggota: Dewi Sri', 'http://127.0.0.1:8000/anggota/8', 'DELETE', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 10:56:38', '2026-11-22 10:56:38'),
(105, 2, 'Menambahkan data buku: IPA', 'http://127.0.0.1:8000/buku', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 11:11:16', '2026-11-22 11:11:16'),
(106, 2, 'Memperbarui data buku: IPA-7', 'http://127.0.0.1:8000/buku/8', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 11:11:49', '2026-11-22 11:11:49'),
(107, 2, 'Menghapus data buku: IPA-7', 'http://127.0.0.1:8000/buku/8', 'DELETE', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 11:12:01', '2026-11-22 11:12:01'),
(108, 2, 'Memperbarui data buku: Dia Aurora', 'http://127.0.0.1:8000/buku/1', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 11:36:59', '2026-11-22 11:36:59'),
(109, 2, 'Memperbarui data eksemplar buku: ID 16, Barcode EXP-MF7JM7MSYT', 'http://127.0.0.1:8000/eksemplar/16', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 11:38:05', '2026-11-22 11:38:05'),
(110, 2, 'Menghapus data eksemplar buku: ID 16, Barcode EXP-MF7JM7MSYT', 'http://127.0.0.1:8000/eksemplar/16', 'DELETE', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 11:38:19', '2026-11-22 11:38:19'),
(111, 2, 'Menghapus data eksemplar buku: ID 2, Barcode BK003-002', 'http://127.0.0.1:8000/eksemplar/2', 'DELETE', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 11:39:06', '2026-11-22 11:39:06'),
(112, 2, 'Peminjaman buku atas nama Pujianti', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 12:25:04', '2026-11-22 12:25:04'),
(113, 2, 'Peminjaman buku atas nama Aurora', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 13:33:43', '2026-11-22 13:33:43'),
(114, 2, 'Peminjaman buku atas nama Salsabila', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 13:51:20', '2026-11-22 13:51:20'),
(115, 2, 'Pengembalian buku atas nama Aurora', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 14:24:51', '2026-11-22 14:24:51'),
(116, 2, 'Pengembalian buku atas nama Pujianti', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 15:01:49', '2026-11-22 15:01:49'),
(117, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 01:09:31', '2026-11-23 01:09:31'),
(118, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 01:13:37', '2026-11-23 01:13:37'),
(119, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 02:06:10', '2026-11-23 02:06:10'),
(120, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 04:20:56', '2026-11-23 04:20:56'),
(121, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 04:21:09', '2026-11-23 04:21:09'),
(122, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 04:22:45', '2026-11-23 04:22:45'),
(123, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 04:22:58', '2026-11-23 04:22:58'),
(124, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 04:30:45', '2026-11-23 04:30:45'),
(125, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 04:30:55', '2026-11-23 04:30:55'),
(126, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 04:31:05', '2026-11-23 04:31:05'),
(127, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 04:31:16', '2026-11-23 04:31:16'),
(128, NULL, 'Percobaan Login Gagal Email: petugas1@gmail.com', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 14:55:07', '2026-11-23 14:55:07'),
(129, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 14:55:20', '2026-11-23 14:55:20'),
(130, 1, 'Peminjaman buku atas nama Aurora', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 14:58:06', '2026-11-23 14:58:06'),
(131, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 14:58:12', '2026-11-23 14:58:12'),
(132, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 14:58:24', '2026-11-23 14:58:24'),
(133, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 15:04:35', '2026-11-23 15:04:35'),
(134, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 15:04:44', '2026-11-23 15:04:44'),
(135, 1, 'Pengembalian buku atas nama Salsabila', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 15:37:52', '2026-11-23 15:37:52'),
(136, 1, 'Pengembalian buku atas nama Aurora', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 15:53:32', '2026-11-23 15:53:32'),
(137, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-24 00:25:03', '2026-11-24 00:25:03'),
(138, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-24 00:38:26', '2026-11-24 00:38:26'),
(139, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-24 00:38:46', '2026-11-24 00:38:46'),
(140, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-24 01:53:02', '2026-11-24 01:53:02'),
(141, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-24 01:53:40', '2026-11-24 01:53:40'),
(142, 1, 'Menambahkan anggota: Kanisa', 'http://127.0.0.1:8000/anggota', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-24 01:55:05', '2026-11-24 01:55:05'),
(143, 1, 'Peminjaman buku atas nama Kanisa', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-24 01:58:26', '2026-11-24 01:58:26'),
(144, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-24 02:02:53', '2026-11-24 02:02:53'),
(145, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-24 02:03:03', '2026-11-24 02:03:03'),
(146, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-24 12:56:46', '2026-11-24 12:56:46'),
(147, 2, 'Pembayaran denda berhasil dilunasi.', 'http://127.0.0.1:8000/pengembalian/13/lunasi', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-24 13:01:27', '2026-11-24 13:01:27'),
(148, 2, 'Menambahkan data eksemplar buku: 1 eksemplar untuk buku ID 1', 'http://127.0.0.1:8000/eksemplar', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-24 13:24:01', '2026-11-24 13:24:01'),
(149, 2, 'Peminjaman buku atas nama Rani', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-24 13:24:38', '2026-11-24 13:24:38'),
(150, 2, 'Pengembalian buku atas nama Rani', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-24 13:26:44', '2026-11-24 13:26:44'),
(151, 2, 'Pembayaran denda berhasil dilunasi.', 'http://127.0.0.1:8000/pengembalian/14/lunasi', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-24 13:27:00', '2026-11-24 13:27:00'),
(152, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-24 13:42:34', '2026-11-24 13:42:34'),
(153, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-24 13:42:44', '2026-11-24 13:42:44'),
(154, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-24 13:43:48', '2026-11-24 13:43:48'),
(155, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-24 13:43:59', '2026-11-24 13:43:59'),
(156, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 02:14:28', '2026-11-25 02:14:28'),
(157, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 09:45:09', '2026-11-25 09:45:09'),
(158, 2, 'Menambahkan anggota: Elvauziah', 'http://127.0.0.1:8000/anggota', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 09:49:39', '2026-11-25 09:49:39'),
(159, 2, 'Mengimpor data anggota dari Excel', 'http://127.0.0.1:8000/anggota/import', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 09:52:06', '2026-11-25 09:52:06'),
(160, 2, 'Mengimpor data anggota dari Excel', 'http://127.0.0.1:8000/anggota/import', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 09:52:36', '2026-11-25 09:52:36'),
(161, 2, 'Memperbarui data anggota: Fauzi', 'http://127.0.0.1:8000/anggota/12', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 09:53:16', '2026-11-25 09:53:16'),
(162, 2, 'Memperbarui data anggota: Fauzi', 'http://127.0.0.1:8000/anggota/12', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 09:53:25', '2026-11-25 09:53:25'),
(163, 2, 'Memperbarui data anggota: Naura', 'http://127.0.0.1:8000/anggota/13', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 11:23:51', '2026-11-25 11:23:51'),
(164, 2, 'Mengimpor data buku dari Excel', 'http://127.0.0.1:8000/buku/import', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 11:31:57', '2026-11-25 11:31:57'),
(165, 2, 'Peminjaman buku atas nama Pujianti', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 11:42:10', '2026-11-25 11:42:10'),
(166, 2, 'Pengembalian buku atas nama Pujianti', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 11:57:20', '2026-11-25 11:57:20'),
(167, 2, 'Pengembalian buku atas nama Pujianti', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 12:11:03', '2026-11-25 12:11:03'),
(168, 2, 'Peminjaman buku atas nama Pujianti', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 12:20:48', '2026-11-25 12:20:48'),
(169, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 20:32:21', '2026-11-25 20:32:21'),
(170, 2, 'Memperbarui data anggota: Fauzii', 'http://127.0.0.1:8000/anggota/12', 'PUT', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 20:39:41', '2026-11-25 20:39:41'),
(171, 2, 'Menghapus data anggota: Fauzii', 'http://127.0.0.1:8000/anggota/12', 'DELETE', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 20:39:59', '2026-11-25 20:39:59'),
(172, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 20:59:17', '2026-11-25 20:59:17'),
(173, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 20:59:28', '2026-11-25 20:59:28'),
(174, 1, 'Pengembalian buku atas nama Kanisa', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 21:09:49', '2026-11-25 21:09:49'),
(175, 1, 'Peminjaman buku atas nama Aurora', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 21:18:38', '2026-11-25 21:18:38'),
(176, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 21:53:53', '2026-11-25 21:53:53'),
(177, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 21:56:50', '2026-11-25 21:56:50'),
(178, 2, 'Pengembalian buku atas nama Pujianti', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 00:49:40', '2026-11-26 00:49:40'),
(179, 2, 'Peminjaman buku atas nama Salsabila', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 00:59:53', '2026-11-26 00:59:53'),
(180, 2, 'Peminjaman buku atas nama Naura', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:30:31', '2026-11-26 01:30:31'),
(181, 2, 'Pengembalian buku atas nama Naura', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:31:04', '2026-11-26 01:31:04'),
(182, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:31:09', '2026-11-26 01:31:09'),
(183, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:31:20', '2026-11-26 01:31:20'),
(184, 1, 'Peminjaman buku atas nama Naura', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:31:41', '2026-11-26 01:31:41'),
(185, 1, 'Pengembalian buku atas nama Salsabila', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:35:53', '2026-11-26 01:35:53'),
(186, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:37:50', '2026-11-26 01:37:50'),
(187, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:37:58', '2026-11-26 01:37:58'),
(188, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 02:25:00', '2026-11-26 02:25:00'),
(189, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 02:34:28', '2026-11-26 02:34:28'),
(190, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 02:53:46', '2026-11-26 02:53:46'),
(191, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 02:54:03', '2026-11-26 02:54:03'),
(192, 1, 'Peminjaman buku atas nama Pujianti', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 02:54:30', '2026-11-26 02:54:30'),
(193, 1, 'Peminjaman buku atas nama Salsabila', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 03:06:43', '2026-11-26 03:06:43'),
(194, 1, 'Pengembalian buku atas nama Salsabila', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 03:07:38', '2026-11-26 03:07:38');
INSERT INTO `log_activities` (`id`, `user_id`, `subject`, `url`, `method`, `ip_address`, `agent`, `created_at`, `updated_at`) VALUES
(195, 1, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 03:26:13', '2026-11-26 03:26:13'),
(196, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 03:42:14', '2026-11-26 03:42:14'),
(197, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 03:43:42', '2026-11-26 03:43:42'),
(198, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 03:50:03', '2026-11-26 03:50:03'),
(199, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 03:50:09', '2026-11-26 03:50:09'),
(200, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 03:51:39', '2026-11-26 03:51:39'),
(201, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 04:24:45', '2026-11-26 04:24:45'),
(202, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 04:32:25', '2026-11-26 04:32:25'),
(203, 2, 'Mengimpor data anggota dari Excel', 'http://127.0.0.1:8000/anggota/import', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 04:36:36', '2026-11-26 04:36:36'),
(204, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 04:44:20', '2026-11-26 04:44:20'),
(205, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 04:44:32', '2026-11-26 04:44:32'),
(206, 1, 'Peminjaman buku atas nama Salsabila', 'http://127.0.0.1:8000/peminjaman/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 04:48:06', '2026-11-26 04:48:06'),
(207, 1, 'Pengembalian buku atas nama Salsabila', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 04:51:16', '2026-11-26 04:51:16'),
(208, 1, 'Pengembalian buku atas nama Naura', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 04:52:16', '2026-11-26 04:52:16'),
(209, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 10:38:26', '2026-11-28 10:38:26'),
(210, 2, 'Menambahkan anggota: Nazril', 'http://127.0.0.1:8000/anggota', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 11:03:51', '2026-11-28 11:03:51'),
(211, 2, 'Pengembalian buku atas nama Pujianti', 'http://127.0.0.1:8000/pengembalian/simpan', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 11:36:01', '2026-11-28 11:36:01'),
(212, 2, 'User Logout Dari Aplikasi', 'http://127.0.0.1:8000/logout', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 11:50:32', '2026-11-28 11:50:32'),
(213, 1, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 11:50:43', '2026-11-28 11:50:43'),
(214, 2, 'Login user berhasil!', 'http://127.0.0.1:8000/login', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 03:59:42', '2026-11-30 03:59:42'),
(215, 2, 'Menambahkan anggota: Laura', 'http://127.0.0.1:8000/anggota', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 04:03:10', '2026-11-30 04:03:10'),
(216, 2, 'Menambahkan anggota: Reneu', 'http://127.0.0.1:8000/anggota', 'POST', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 04:20:25', '2026-11-30 04:20:25');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_07_133032_add_role_to_users_table', 1),
(5, '2026_09_10_223057_create_log_activities_table', 1),
(6, '2026_11_01_214838_create_siswa_table', 2),
(7, '2026_11_02_004758_create_buku_table', 3),
(8, '2026_11_02_011254_create_eksemplar_buku_table', 4),
(9, '2026_11_02_013729_create_tahun_ajaran_table', 5),
(10, '2026_11_04_010124_add_tingkat_dan_jenis_peminjaman_to_buku_table', 6),
(11, '2026_11_04_010539_tambah_jenis_peminjaman_dan_tingkat_pada_buku_table', 7),
(12, '2026_11_06_025532_create_peminjaman_table', 7),
(13, '2026_11_06_030456_create_detail_peminjaman_table', 7),
(14, '2026_11_06_030642_create_pengembalian_table', 7),
(15, '2026_11_06_031640_create_detail_pengembalian_table', 7),
(16, '2026_11_08_174233_create_kelas_table', 8),
(17, '2026_11_08_174724_tambah_kelas_id_pada_siswa_table', 9),
(18, '2026_11_08_182522_hapus_kolom_kelas_dari_siswa_table', 10),
(19, '2026_11_23_225630_add_status_denda_to_detail_pengembalian_table', 11);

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
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_peminjaman` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `siswa_id`, `user_id`, `tanggal_peminjaman`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2026-11-09', '2026-11-09 22:25:16', '2026-11-09 22:25:16'),
(2, 1, 2, '2026-11-11', '2026-11-11 23:59:22', '2026-11-11 23:59:22'),
(7, 2, 2, '2026-11-15', '2026-11-16 02:51:59', '2026-11-16 02:51:59'),
(8, 1, 2, '2026-11-15', '2026-11-16 05:21:53', '2026-11-16 05:21:53'),
(9, 4, 2, '2026-11-21', '2026-11-21 21:06:53', '2026-11-21 21:06:53'),
(10, 5, 2, '2026-11-21', '2026-11-22 02:55:30', '2026-11-22 02:55:30'),
(11, 5, 2, '2026-11-21', '2026-11-21 17:07:18', '2026-11-21 17:07:18'),
(12, 5, 2, '2026-11-21', '2026-11-21 18:15:16', '2026-11-21 18:15:16'),
(13, 5, 2, '2026-11-22', '2026-11-21 21:02:13', '2026-11-21 21:02:13'),
(14, 5, 2, '2026-11-22', '2026-11-22 12:25:04', '2026-11-22 12:25:04'),
(15, 3, 2, '2026-11-22', '2026-11-22 13:33:43', '2026-11-22 13:33:43'),
(16, 4, 2, '2026-11-22', '2026-11-22 13:51:20', '2026-11-22 13:51:20'),
(17, 3, 1, '2026-11-23', '2026-11-23 14:58:06', '2026-11-23 14:58:06'),
(18, 10, 1, '2026-11-24', '2026-11-24 01:58:26', '2026-11-24 01:58:26'),
(19, 6, 2, '2026-11-24', '2026-11-24 13:24:38', '2026-11-24 13:24:38'),
(20, 5, 2, '2026-11-25', '2026-11-25 11:42:10', '2026-11-25 11:42:10'),
(21, 5, 2, '2026-11-25', '2026-11-25 12:20:48', '2026-11-25 12:20:48'),
(22, 3, 1, '2026-11-26', '2026-11-25 21:18:38', '2026-11-25 21:18:38'),
(23, 4, 2, '2026-11-26', '2026-11-26 00:59:53', '2026-11-26 00:59:53'),
(24, 13, 2, '2026-11-26', '2026-11-26 01:30:31', '2026-11-26 01:30:31'),
(25, 13, 1, '2026-11-26', '2026-11-26 01:31:41', '2026-11-26 01:31:41'),
(26, 5, 1, '2026-11-26', '2026-11-26 02:54:30', '2026-11-26 02:54:30'),
(27, 4, 1, '2026-11-26', '2026-11-26 03:06:43', '2026-11-26 03:06:43'),
(28, 4, 1, '2026-11-26', '2026-11-26 04:48:06', '2026-11-26 04:48:06');

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `peminjaman_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pengembalian` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengembalian`
--

INSERT INTO `pengembalian` (`id`, `peminjaman_id`, `user_id`, `tanggal_pengembalian`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2026-11-09', '2026-11-10 00:16:03', '2026-11-10 00:16:03'),
(2, 2, 2, '2026-11-13', '2026-11-14 01:59:10', '2026-11-14 01:59:10'),
(3, 7, 2, '2026-11-15', '2026-11-16 05:21:33', '2026-11-16 05:21:33'),
(4, 8, 2, '2026-11-15', '2026-11-16 05:24:59', '2026-11-16 05:24:59'),
(5, 10, 2, '2026-11-21', '2026-11-21 17:03:21', '2026-11-21 17:03:21'),
(6, 11, 2, '2026-11-21', '2026-11-21 17:25:10', '2026-11-21 17:25:10'),
(7, 12, 2, '2026-11-21', '2026-11-21 18:15:54', '2026-11-21 18:15:54'),
(8, 9, 2, '2026-11-22', '2026-11-22 09:53:28', '2026-11-22 09:53:28'),
(9, 13, 2, '2026-11-22', '2026-11-22 09:54:23', '2026-11-22 09:54:23'),
(10, 15, 2, '2026-11-22', '2026-11-22 14:24:51', '2026-11-22 14:24:51'),
(11, 14, 2, '2026-11-22', '2026-11-22 15:01:49', '2026-11-22 15:01:49'),
(12, 16, 1, '2026-11-23', '2026-11-23 15:37:52', '2026-11-23 15:37:52'),
(13, 17, 1, '2026-11-23', '2026-11-23 15:53:32', '2026-11-23 15:53:32'),
(14, 19, 2, '2026-11-24', '2026-11-24 13:26:44', '2026-11-24 13:26:44'),
(15, 20, 2, '2026-11-25', '2026-11-25 11:57:20', '2026-11-25 11:57:20'),
(16, 20, 2, '2026-11-25', '2026-11-25 12:11:03', '2026-11-25 12:11:03'),
(17, 18, 1, '2026-11-26', '2026-11-25 21:09:49', '2026-11-25 21:09:49'),
(18, 21, 2, '2026-11-26', '2026-11-26 00:49:40', '2026-11-26 00:49:40'),
(19, 24, 2, '2026-11-26', '2026-11-26 01:31:04', '2026-11-26 01:31:04'),
(20, 23, 1, '2026-11-26', '2026-11-26 01:35:53', '2026-11-26 01:35:53'),
(21, 27, 1, '2026-11-26', '2026-11-26 03:07:38', '2026-11-26 03:07:38'),
(22, 28, 1, '2026-11-26', '2026-11-26 04:51:16', '2026-11-26 04:51:16'),
(23, 25, 1, '2026-11-26', '2026-11-26 04:52:16', '2026-11-26 04:52:16'),
(24, 26, 2, '2026-11-28', '2026-11-28 11:36:01', '2026-11-28 11:36:01');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('otWPb6PybwNR4W7IiTWEPJ5LnAxEdoJqkYS9PWNu', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZG1aNEFtWG52OXlteDFhYWJ4ZzBOdEQyaUVxdUtKZGJ5Wk9xYnB2MSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZW5nZW1iYWxpYW4iO3M6NToicm91dGUiO3M6MTg6InBlbmdlbWJhbGlhbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1796012502);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kelas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `barcode` varchar(255) NOT NULL,
  `status_anggota` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nisn`, `nama`, `kelas_id`, `barcode`, `status_anggota`, `created_at`, `updated_at`) VALUES
(1, '1234567890', 'Angkasa Naufal Merapi', 1, 'AGT001', 'nonaktif', '2026-11-04 06:03:13', '2026-11-20 19:47:52'),
(2, '1112131415', 'Bara Bintang', 2, 'AGT002', 'nonaktif', '2026-11-13 20:47:22', '2026-11-20 19:48:38'),
(3, '0895789086', 'Aurora', 1, 'AGT00003', 'aktif', '2026-11-20 19:50:31', '2026-11-20 19:50:31'),
(4, '0897654623', 'Salsabila', 11, 'AGT00004', 'aktif', '2026-11-20 23:28:30', '2026-11-20 23:28:30'),
(5, '0865472378', 'Pujianti', 12, 'AGT00005', 'aktif', '2026-11-20 23:28:30', '2026-11-20 23:28:30'),
(6, '0854327849', 'Rani', 13, 'AGT00006', 'aktif', '2026-11-20 23:28:30', '2026-11-20 23:28:30'),
(7, '0896578734', 'Ismawati', 14, 'AGT00007', 'aktif', '2026-11-20 23:28:30', '2026-11-20 23:28:30'),
(10, '0877653423', 'Kanisa', 1, 'AGT00008', 'aktif', '2026-11-24 01:55:05', '2026-11-24 01:55:05'),
(11, '0887653478', 'Elvauziah', 8, 'AGT00009', 'aktif', '2026-11-25 09:49:39', '2026-11-25 09:49:39'),
(13, '0897672131', 'Naura', 23, 'AGT00011', 'aktif', '2026-11-25 09:52:36', '2026-11-25 11:23:51'),
(16, '0877543661', 'Nazwa', 21, 'AGT00012', 'aktif', '2026-11-26 04:36:36', '2026-11-26 04:36:36'),
(17, '0897676541', 'Renita', 19, 'AGT00013', 'aktif', '2026-11-26 04:36:36', '2026-11-26 04:36:36'),
(19, '0876563214', 'Nazril', 28, 'AGT00014', 'aktif', '2026-11-28 11:03:51', '2026-11-28 11:03:51'),
(20, '0896453217', 'Laura', 24, 'AGT00015', 'aktif', '2026-11-30 04:03:10', '2026-11-30 04:03:10'),
(21, '0865453218', 'Reneu', 15, 'AGT00016', 'aktif', '2026-11-30 04:20:25', '2026-11-30 04:20:25');

-- --------------------------------------------------------

--
-- Table structure for table `tahun_ajaran`
--

CREATE TABLE `tahun_ajaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_tahun_ajaran` varchar(20) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'nonaktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tahun_ajaran`
--

INSERT INTO `tahun_ajaran` (`id`, `nama_tahun_ajaran`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(1, '2026-2027', '2026-11-02', '2027-11-02', 'aktif', '2026-11-02 23:29:08', '2026-11-02 23:29:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'elva', 'petugas1@gmail.com', 'staff', NULL, '$2y$12$hS.xjkJNMcseWXEv7gPBVunHwtDKpzA27EhJHz9Qt7Lo8NrwPPKbe', NULL, '2026-10-19 05:16:12', '2026-10-19 05:16:12'),
(2, 'admin123', 'admin@gmail.com', 'admin', NULL, '$2y$12$oVLnNTC2kVTU8cpdWmS/Xuo9NG1t6fH8BwW4qHWDj4jW1ozwL/ZBK', NULL, '2026-10-19 05:50:27', '2026-10-19 05:50:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `buku_kode_buku_unique` (`kode_buku`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_peminjaman_peminjaman_id_foreign` (`peminjaman_id`),
  ADD KEY `detail_peminjaman_eksemplar_buku_id_foreign` (`eksemplar_buku_id`),
  ADD KEY `detail_peminjaman_tahun_ajaran_id_foreign` (`tahun_ajaran_id`);

--
-- Indexes for table `detail_pengembalian`
--
ALTER TABLE `detail_pengembalian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `detail_pengembalian_detail_peminjaman_id_unique` (`detail_peminjaman_id`),
  ADD KEY `detail_pengembalian_pengembalian_id_foreign` (`pengembalian_id`);

--
-- Indexes for table `eksemplar_buku`
--
ALTER TABLE `eksemplar_buku`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `eksemplar_buku_barcode_unique` (`barcode`),
  ADD KEY `eksemplar_buku_buku_id_foreign` (`buku_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_nama_kelas_unique` (`nama_kelas`);

--
-- Indexes for table `log_activities`
--
ALTER TABLE `log_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `log_activities_user_id_foreign` (`user_id`);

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
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjaman_siswa_id_foreign` (`siswa_id`),
  ADD KEY `peminjaman_user_id_foreign` (`user_id`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengembalian_peminjaman_id_foreign` (`peminjaman_id`),
  ADD KEY `pengembalian_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `siswa_nisn_unique` (`nisn`),
  ADD UNIQUE KEY `siswa_barcode_unique` (`barcode`),
  ADD KEY `siswa_kelas_id_foreign` (`kelas_id`);

--
-- Indexes for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tahun_ajaran_nama_tahun_ajaran_unique` (`nama_tahun_ajaran`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `detail_pengembalian`
--
ALTER TABLE `detail_pengembalian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `eksemplar_buku`
--
ALTER TABLE `eksemplar_buku`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `log_activities`
--
ALTER TABLE `log_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=217;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `detail_peminjaman_eksemplar_buku_id_foreign` FOREIGN KEY (`eksemplar_buku_id`) REFERENCES `eksemplar_buku` (`id`),
  ADD CONSTRAINT `detail_peminjaman_peminjaman_id_foreign` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_peminjaman_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`);

--
-- Constraints for table `detail_pengembalian`
--
ALTER TABLE `detail_pengembalian`
  ADD CONSTRAINT `detail_pengembalian_detail_peminjaman_id_foreign` FOREIGN KEY (`detail_peminjaman_id`) REFERENCES `detail_peminjaman` (`id`),
  ADD CONSTRAINT `detail_pengembalian_pengembalian_id_foreign` FOREIGN KEY (`pengembalian_id`) REFERENCES `pengembalian` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `eksemplar_buku`
--
ALTER TABLE `eksemplar_buku`
  ADD CONSTRAINT `eksemplar_buku_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `log_activities`
--
ALTER TABLE `log_activities`
  ADD CONSTRAINT `log_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`),
  ADD CONSTRAINT `peminjaman_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_peminjaman_id_foreign` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`),
  ADD CONSTRAINT `pengembalian_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
