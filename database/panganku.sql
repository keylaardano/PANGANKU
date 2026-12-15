-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261018.a15cd540cf
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 15, 2026 at 08:03 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `panganku`
--

-- --------------------------------------------------------

--
-- Table structure for table `alamat_pengiriman`
--
CREATE TABLE `alamat_pengiriman` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `label` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provinsi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kota` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kecamatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_pos` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `utama` tinyint(1) NOT NULL DEFAULT '0',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `buyer_addresses`
--
CREATE TABLE `buyer_addresses` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `label` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_penerima` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci,
  `google_place_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `buyer_addresses`
--

INSERT INTO `buyer_addresses` (`id`, `user_id`, `label`, `nama_penerima`, `no_hp`, `alamat_lengkap`, `google_place_id`, `latitude`, `longitude`, `is_primary`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rumah', NULL, NULL, '{\"detail\":\"Jl. Ketintang Selatan I No.25, Karah, Kec. Jambangan, Surabaya, Jawa Timur 60232\",\"kecamatan\":\"Jambangan\",\"kota\":\"Surabaya\",\"provinsi\":\"Jawa Timur\",\"kode_pos\":\"60232\"}', NULL, -7.3216981, 112.7160173, 1, '2026-12-15 03:09:02', '2026-12-15 03:29:15'),
(2, 4, 'Kantor', NULL, NULL, '{\"detail\":\"Jl. Ketintang Selatan I No.25, Karah, Kec. Jambangan, Surabaya, Jawa Timur 60232\",\"kecamatan\":\"Jambangan\",\"kota\":\"Karah\",\"provinsi\":\"Jawa Timur\",\"kode_pos\":\"60232\"}', NULL, -7.3203765, 112.7200939, 1, '2026-12-15 12:32:52', '2026-12-15 12:32:52');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--
CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-12-13 04:50:58', '2026-12-13 04:50:58'),
(2, 4, '2026-12-15 12:29:34', '2026-12-15 12:29:34');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--
CREATE TABLE `cart_items` (
  `id` bigint UNSIGNED NOT NULL,
  `cart_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `jumlah` decimal(10,2) NOT NULL DEFAULT '1.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--
CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `ikon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`, `slug`, `deskripsi`, `ikon`, `created_at`, `updated_at`) VALUES
(1, 'Sayuran', 'sayuran', 'Berbagai jenis sayuran segar.', NULL, '2026-12-09 12:15:14', '2026-12-09 12:15:14'),
(2, 'Buah-buahan', 'buah-buahan', 'Berbagai jenis buah segar.', NULL, '2026-12-09 12:15:14', '2026-12-09 12:15:14'),
(3, 'Roti dan Pastri', 'roti-dan-pastri', 'Roti, kue, dan aneka produk pastri.', NULL, '2026-12-09 12:15:14', '2026-12-09 12:15:14'),
(4, 'Makanan Siap Makan', 'makanan-siap-makan', 'Makanan yang siap dikonsumsi.', NULL, '2026-12-09 12:15:14', '2026-12-09 12:15:14'),
(5, 'Lainnya', 'lainnya', 'Produk pangan berlebih dalam kategori lainnya.', NULL, '2026-12-09 12:15:14', '2026-12-09 12:15:14');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--
CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--
CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `merchants`
--
CREATE TABLE `merchants` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_merchant` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_toko` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `kota` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci,
  `google_place_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `profil_toko_lengkap` tinyint(1) NOT NULL DEFAULT '0',
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verifikasi_email` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nama_pemilik` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori_toko` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_buka` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_sampul` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `toko_aktif` tinyint(1) NOT NULL DEFAULT '1'
) ;

--
-- Dumping data for table `merchants`
--

INSERT INTO `merchants` (`id`, `nama_merchant`, `email`, `no_hp`, `password`, `foto_toko`, `deskripsi`, `kota`, `kecamatan`, `alamat_lengkap`, `google_place_id`, `latitude`, `longitude`, `profil_toko_lengkap`, `google_id`, `verifikasi_email`, `created_at`, `updated_at`, `nama_pemilik`, `kategori_toko`, `jam_buka`, `foto_sampul`, `toko_aktif`) VALUES
(3, 'Toko Makmur', 'tokomakmur@gmail.com', '081234567890', '$2y$12$q2oXtcduIeKZjUKj/Noi1edKvsjzO01NOVQRXPOEP5DjB7j7Cp5XG', 'merchants/3/NSQst8iXb4Zp3KDRaCM5rReGBUQFwb56D5eWlHiw.png', 'Toko sayur enak mantap', 'Surabaya', 'Gayungan', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 0, NULL, NULL, '2026-12-11 05:33:28', '2026-12-15 12:38:34', 'Pak makmur', 'Toko Sayur', '06:00 - 00:00', 'merchants/3/VTz9pqPCqTQ0jiWl8s2w5lfB2sdfPIDs934sh3MM.png', 1),
(4, 'ajeng', 'ajengsalma03@gmail.com', '+6289693128718', '$2y$12$xcDUy7kSVOULTGagLS2Zwe60fo8E7iGhhQKrC.bCogbCsEHq4Njje', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-12-15 06:02:35', '2026-12-15 06:02:35', NULL, NULL, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `merchant_demo_withdrawals`
--
CREATE TABLE `merchant_demo_withdrawals` (
  `id` bigint UNSIGNED NOT NULL,
  `merchant_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `bank` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_last4` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `merchant_demo_withdrawals`
--

INSERT INTO `merchant_demo_withdrawals` (`id`, `merchant_id`, `amount`, `bank`, `account_last4`, `created_at`) VALUES
(1, 3, 2000.00, 'BRI', '7890', '2026-12-15 12:36:33');

-- --------------------------------------------------------

--
-- Table structure for table `merchant_demo_withdrawal_items`
--
CREATE TABLE `merchant_demo_withdrawal_items` (
  `id` bigint UNSIGNED NOT NULL,
  `withdrawal_id` bigint UNSIGNED NOT NULL,
  `order_item_id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--
CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_14_184039_add_xendit_columns_to_orders_table', 2),
(5, '2026_12_11_000001_prepare_product_scans_for_gemini', 3),
(6, '2026_12_11_000002_add_merchant_scan_draft', 3),
(7, '2026_12_11_000003_expand_product_image_angles', 3),
(8, '2026_12_12_154122_create_alamat_pengiriman_table', 3),
(9, '2026_12_13_000000_add_profile_columns_to_users_table', 3),
(10, '2026_12_15_091004_create_ulasan_metadata_tables', 3),
(11, '2026_12_15_094858_make_legacy_fields_nullable_in_buyer_addresses_table', 3),
(12, '2026_12_15_160000_create_merchant_demo_withdrawals', 3);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--
CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `merchant_id` bigint UNSIGNED NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` enum('pesanan','pembayaran','produk','timer','kualitas') COLLATE utf8mb4_unicode_ci NOT NULL,
  `referensi_id` bigint UNSIGNED DEFAULT NULL,
  `referensi_tipe` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--
CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `kode_pesanan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_item` int UNSIGNED NOT NULL DEFAULT '0',
  `tanggal_pickup` date DEFAULT NULL,
  `jam_pickup` time DEFAULT NULL,
  `status_pesanan` enum('menunggu_pembayaran','diproses','siap_diambil','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu_pembayaran',
  `status_pembayaran` enum('pending','paid','failed','expired','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `xendit_payment_session_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `xendit_payment_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `waktu_pembayaran` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `kode_pesanan`, `total_harga`, `total_item`, `tanggal_pickup`, `jam_pickup`, `status_pesanan`, `status_pembayaran`, `xendit_payment_session_id`, `xendit_payment_id`, `waktu_pembayaran`, `created_at`, `updated_at`) VALUES
(8, 1, 'PGK-KH86LD2DZL', 8000.00, 1, '2026-12-23', '13:00:00', 'menunggu_pembayaran', 'pending', 'ps-6b204a9c332617b6f60dac69', NULL, NULL, '2026-12-14 12:59:21', '2026-12-14 12:59:23'),
(10, 1, 'PGK-XN8U1SIOHS', 10000.00, 2, '2026-12-17', '09:30:00', 'menunggu_pembayaran', 'pending', 'ps-6b204b8c332617b6f60dad35', NULL, NULL, '2026-12-14 13:03:22', '2026-12-14 13:03:23'),
(11, 1, 'PGK-UU09RPN48V', 12000.00, 1, '2026-12-23', '12:30:00', 'menunggu_pembayaran', 'pending', 'ps-6b204c31756d5b74e49bb7f7', NULL, NULL, '2026-12-14 13:06:06', '2026-12-14 13:06:08'),
(12, 1, 'PGK-9PCCPJ4WNN', 5000.00, 1, '2026-12-30', '14:30:00', 'menunggu_pembayaran', 'pending', 'ps-6b20bfca1ffa7fb153daaf53', NULL, NULL, '2026-12-14 21:19:19', '2026-12-14 21:19:21'),
(13, 1, 'PGK-YKFRH2UHSJ', 12000.00, 1, '2027-01-06', '12:00:00', 'diproses', 'paid', 'ps-6b20cac4756d5b74e49c2ceb', NULL, '2026-12-15 05:06:12', '2026-12-14 22:06:10', '2026-12-14 22:06:12'),
(17, 1, 'PGK-WR8DUGLHJZ', 10000.00, 2, '2026-12-16', '10:00:00', 'diproses', 'paid', 'ps-6b20d3a95940ce5475557e02', NULL, '2026-12-15 05:44:08', '2026-12-14 22:44:05', '2026-12-14 22:44:08'),
(20, 1, 'PGK-Q1AU9HH8V7', 8000.00, 1, '2026-12-16', '10:00:00', 'menunggu_pembayaran', 'pending', 'ps-6b20db4c1ffa7fb153dacd45', NULL, NULL, '2026-12-14 23:16:41', '2026-12-14 23:16:44'),
(21, 1, 'PGK-OMTARONR5U', 5000.00, 1, '2026-12-16', '10:00:00', 'diproses', 'paid', 'ps-6b20dc9e332617b6f60e3711', NULL, '2026-12-15 06:22:21', '2026-12-14 23:22:19', '2026-12-14 23:22:21'),
(22, 1, 'PGK-SM5BAPQEDV', 10000.00, 2, '2026-12-16', '10:00:00', 'menunggu_pembayaran', 'pending', 'ps-6b211c36756d5b74e49c85a7', NULL, NULL, '2026-12-15 03:53:39', '2026-12-15 03:53:42'),
(23, 1, 'PGK-YNSMIN2VZ0', 12000.00, 1, '2026-12-16', '10:00:00', 'diproses', 'paid', 'ps-6b211cef5940ce547555cd13', NULL, '2026-12-15 10:56:47', '2026-12-15 03:56:42', '2026-12-15 03:56:47'),
(24, 1, 'PGK-NSZFOM7HIE', 6000.00, 1, '2026-12-16', '10:00:00', 'diproses', 'paid', 'ps-6b2147145940ce547555fa0b', NULL, '2026-12-15 13:56:36', '2026-12-15 06:56:33', '2026-12-15 06:56:36'),
(25, 4, 'PGK-AL7KZQSYPM', 32000.00, 2, '2026-12-16', '10:00:00', 'diproses', 'paid', 'ps-6b2195385940ce5475564004', NULL, '2026-12-15 19:30:00', '2026-12-15 12:29:51', '2026-12-15 12:30:00'),
(26, 1, 'PGK-FDQIEQKPCU', 16000.00, 1, '2026-12-16', '10:00:00', 'selesai', 'paid', 'ps-6b2197eb5940ce547556425d', NULL, '2026-12-15 19:41:31', '2026-12-15 12:41:29', '2026-12-15 12:43:15');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--
CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `merchant_id` bigint UNSIGNED NOT NULL,
  `nama_produk` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `grade` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `satuan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `nama_merchant` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kota_pickup` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_pickup` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_place_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status_pengambilan` enum('menunggu','siap_diambil','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `merchant_id`, `nama_produk`, `grade`, `jumlah`, `satuan`, `harga_satuan`, `subtotal`, `nama_merchant`, `kota_pickup`, `alamat_pickup`, `google_place_id`, `latitude`, `longitude`, `status_pengambilan`, `created_at`, `updated_at`) VALUES
(12, 8, 3, 3, 'Wortel', 'C', 1.00, 'kg', 8000.00, 8000.00, 'Toko Makmur', 'Surabaya', '', NULL, NULL, NULL, 'menunggu', '2026-12-14 12:59:21', '2026-12-14 12:59:21'),
(14, 10, 2, 3, 'Bayam Hijau', 'B', 2.00, 'ikat', 5000.00, 10000.00, 'Toko Makmur', 'Surabaya', '', NULL, NULL, NULL, 'menunggu', '2026-12-14 13:03:22', '2026-12-14 13:03:22'),
(15, 11, 1, 3, 'Tomat Merah', 'A', 1.00, 'kg', 12000.00, 12000.00, 'Toko Makmur', 'Surabaya', '', NULL, NULL, NULL, 'menunggu', '2026-12-14 13:06:06', '2026-12-14 13:06:06'),
(16, 12, 2, 3, 'Bayam Hijau', 'B', 1.00, 'ikat', 5000.00, 5000.00, 'Toko Makmur', 'Surabaya', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 'menunggu', '2026-12-14 21:19:19', '2026-12-14 21:19:19'),
(17, 13, 1, 3, 'Tomat Merah', 'A', 1.00, 'kg', 12000.00, 12000.00, 'Toko Makmur', 'Surabaya', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 'menunggu', '2026-12-14 22:06:10', '2026-12-14 22:06:10'),
(20, 17, 2, 3, 'Bayam Hijau', 'B', 2.00, 'ikat', 5000.00, 10000.00, 'Toko Makmur', 'Surabaya', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 'menunggu', '2026-12-14 22:44:05', '2026-12-14 22:44:05'),
(23, 20, 3, 3, 'Wortel', 'C', 1.00, 'kg', 8000.00, 8000.00, 'Toko Makmur', 'Surabaya', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 'menunggu', '2026-12-14 23:16:41', '2026-12-14 23:16:41'),
(24, 21, 2, 3, 'Bayam Hijau', 'B', 1.00, 'ikat', 5000.00, 5000.00, 'Toko Makmur', 'Surabaya', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 'selesai', '2026-12-14 23:22:19', '2026-12-14 23:22:19'),
(25, 22, 2, 3, 'Bayam Hijau', 'B', 2.00, 'ikat', 5000.00, 10000.00, 'Toko Makmur', 'Surabaya', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 'menunggu', '2026-12-15 03:53:39', '2026-12-15 03:53:39'),
(26, 23, 1, 3, 'Tomat Merah', 'A', 1.00, 'kg', 12000.00, 12000.00, 'Toko Makmur', 'Surabaya', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 'menunggu', '2026-12-15 03:56:42', '2026-12-15 03:56:42'),
(27, 24, 5, 3, 'Pakcoy', 'E', 1.00, 'ikat', 6000.00, 6000.00, 'Toko Makmur', 'Surabaya', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 'menunggu', '2026-12-15 06:56:33', '2026-12-15 06:56:33'),
(28, 25, 7, 3, 'Wortel Segar', 'B', 2.00, 'kg', 16000.00, 32000.00, 'Toko Makmur', 'Surabaya', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 'menunggu', '2026-12-15 12:29:51', '2026-12-15 12:29:51'),
(29, 26, 7, 3, 'Wortel Segar', 'B', 1.00, 'kg', 16000.00, 16000.00, 'Toko Makmur', 'Surabaya', 'Jl. Ketintang Wiyata, Kelurahan Ketintang, Kecamatan Gayungan, Kota Surabaya, Jawa Timur 60231, Indonesia', NULL, -7.3132480, 112.7283320, 'selesai', '2026-12-15 12:41:29', '2026-12-15 12:43:15');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--
CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `merchant_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `nama_produk` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `stok` decimal(10,2) NOT NULL DEFAULT '0.00',
  `satuan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kondisi_penyimpanan` enum('freezer','kulkas','suhu_ruang') COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_normal` decimal(12,2) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `grade` enum('A','B','C','D','E') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skor_kualitas` decimal(5,2) DEFAULT NULL,
  `catatan_ai` text COLLATE utf8mb4_unicode_ci,
  `durasi_simpan_jam` int UNSIGNED DEFAULT NULL,
  `waktu_scan` datetime DEFAULT NULL,
  `batas_konsumsi` datetime DEFAULT NULL,
  `status` enum('aktif','nonaktif','habis','perlu_cek') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `merchant_id`, `category_id`, `nama_produk`, `deskripsi`, `stok`, `satuan`, `kondisi_penyimpanan`, `harga_normal`, `harga_jual`, `grade`, `skor_kualitas`, `catatan_ai`, `durasi_simpan_jam`, `waktu_scan`, `batas_konsumsi`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'Tomat Merah', 'Tomat merah segar untuk kebutuhan memasak sehari-hari.', 10.00, 'kg', 'suhu_ruang', 20000.00, 12000.00, 'A', 95.00, 'Kualitas masih baik.', 48, '2026-12-11 20:02:33', '2026-12-13 20:02:33', 'aktif', '2026-12-11 13:02:33', '2026-12-11 13:02:33'),
(2, 3, 1, 'Bayam Hijau', 'Bayam hijau segar dan cocok untuk sayur bening.', 5.00, 'ikat', 'kulkas', 10000.00, 5000.00, 'B', 82.00, 'Daun masih segar.', 24, '2026-12-11 20:02:33', '2026-12-12 20:02:33', 'aktif', '2026-12-11 13:02:33', '2026-12-11 13:02:33'),
(3, 3, 1, 'Wortel', 'Wortel segar kaya vitamin dan cocok untuk berbagai masakan.', 8.00, 'kg', 'kulkas', 15000.00, 8000.00, 'C', 70.00, 'Kondisi wortel masih baik.', 72, '2026-12-11 20:02:33', '2026-12-14 20:02:33', 'aktif', '2026-12-11 13:02:33', '2026-12-11 13:02:33'),
(4, 3, 1, 'Kubis', 'Kubis segar untuk lalapan dan aneka masakan.', 7.00, 'kg', 'kulkas', 12000.00, 7000.00, 'D', 58.00, 'Daun masih cukup segar.', 72, '2026-12-11 20:02:33', '2026-12-14 20:02:33', 'aktif', '2026-12-11 13:02:33', '2026-12-11 13:02:33'),
(5, 3, 1, 'Pakcoy', 'Pakcoy hijau segar untuk tumisan dan sup.', 6.00, 'ikat', 'kulkas', 12000.00, 6000.00, 'E', 40.00, 'Sayuran masih dalam kondisi baik.', 24, '2026-12-11 20:02:33', '2026-12-12 20:02:33', 'aktif', '2026-12-11 13:02:33', '2026-12-11 13:02:33'),
(6, 3, 2, 'Pisang Ambon', 'Pisang Ambon manis dan cocok untuk konsumsi sehari-hari.', 8.00, 'kg', 'suhu_ruang', 25000.00, 15000.00, 'B', 85.00, 'Buah dalam kondisi baik.', 72, '2026-12-11 20:02:33', '2026-12-14 20:02:33', 'aktif', '2026-12-11 13:02:33', '2026-12-11 13:02:33'),
(7, 3, 1, 'Wortel Segar', 'Tumpukan wortel segar dengan warna oranye yang merata dan cerah pada sebagian besar umbi. Wortel memiliki bentuk memanjang dengan ketebalan yang bervariasi secara alami, serta bagian pangkal batang yang telah dipotong rapi dengan sedikit rona kehijauan khas panen. Permukaan kulit tampak bersih dari gumpalan tanah tebal, bebas dari retakan besar, memar basah, maupun pertumbuhan jamur. Produk ini sangat cocok untuk memenuhi kebutuhan bahan masakan harian serta aneka olahan sayuran.', 4.00, 'kg', 'kulkas', 20000.00, 16000.00, 'B', 85.00, 'Foto menampilkan tumpukan wortel dengan keutuhan visual yang baik. Tidak terlihat tanda jamur, lendir, atau kerusakan memar basah pada kulit.', NULL, '2026-12-15 19:15:25', NULL, 'aktif', '2026-12-15 12:16:25', '2026-12-15 12:40:45');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--
CREATE TABLE `product_images` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `foto_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sudut_foto` enum('depan','samping','atas','kanan','kiri') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `foto_produk`, `sudut_foto`, `created_at`, `updated_at`) VALUES
(1, 1, 'merchant_3/9wrgz2Ym2dBvL53VfaqyMeHJmdTigqnyE07hruyU.webp', 'depan', '2026-12-12 01:38:29', '2026-12-12 01:38:29'),
(2, 2, 'merchant_3/jD0opk53yImZliOqlJqvePxpI1sCum9VyZ5Xylpl.webp', 'depan', '2026-12-12 03:40:03', '2026-12-12 03:40:03'),
(3, 3, 'merchant_3/QQt488ry81elLZ9j00blOIcIM0w8yp52ldTuJ2S6.webp', 'depan', '2026-12-12 04:12:57', '2026-12-12 04:12:57'),
(4, 1, 'merchant_3/faGdz4csIxBzgVuPCvqLNaVCso2kZs308AMj8T9C.jpg', 'samping', '2026-12-12 04:47:26', '2026-12-12 04:47:26'),
(5, 5, 'merchant_3/h65sKydFX7sTJ7Lusad0H3UxKgN3hOvkXQmDBbGu.jpg', 'depan', '2026-12-12 06:34:14', '2026-12-12 06:34:14'),
(6, 4, 'merchant_3/zK1zs7rggVMLHz4jNhTIlCxrX2SPScQy4rzMsuCS.jpg', 'depan', '2026-12-12 06:40:45', '2026-12-12 06:40:45'),
(7, 6, 'merchant_3/2RVDgVteVdbFfDQGY45h14JBd75TZ8QPD6qtnDUC.jpg', 'depan', '2026-12-12 06:41:40', '2026-12-12 06:41:40'),
(8, 7, 'products/3/feca6ea4-4d07-4fd1-93f2-213bcefe903e.webp', 'atas', '2026-12-15 12:16:25', '2026-12-15 12:16:25'),
(9, 7, 'products/3/e89c2f57-f93c-437d-b203-d9db79374559.webp', 'kanan', '2026-12-15 12:16:25', '2026-12-15 12:16:25'),
(10, 7, 'products/3/f7cdf079-98fa-4f83-b944-f2fbe6a7ede5.webp', 'kiri', '2026-12-15 12:16:25', '2026-12-15 12:16:25');

-- --------------------------------------------------------

--
-- Table structure for table `product_scans`
--
CREATE TABLE `product_scans` (
  `id` bigint UNSIGNED NOT NULL,
  `merchant_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `nama_produk` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_atas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_kanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_kiri` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `grade` enum('A','B','C','D','E') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skor_kualitas` decimal(5,2) DEFAULT NULL,
  `catatan_ai` text COLLATE utf8mb4_unicode_ci,
  `durasi_simpan_jam` int UNSIGNED DEFAULT NULL,
  `waktu_scan` datetime DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `kondisi_visual` text COLLATE utf8mb4_unicode_ci,
  `rekomendasi_ai` text COLLATE utf8mb4_unicode_ci,
  `hasil_analisis` json DEFAULT NULL,
  `model_ai` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_penjual` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_scans`
--

INSERT INTO `product_scans` (`id`, `merchant_id`, `product_id`, `nama_produk`, `foto_atas`, `foto_kanan`, `foto_kiri`, `grade`, `skor_kualitas`, `catatan_ai`, `durasi_simpan_jam`, `waktu_scan`, `status`, `created_at`, `updated_at`, `kondisi_visual`, `rekomendasi_ai`, `hasil_analisis`, `model_ai`, `data_penjual`) VALUES
(1, 3, 7, 'Wortel Segar', 'scans/3/Y6WkUDeulTtFBAVfr8lQvru8agH3cfqaIzzZUSol.webp', 'scans/3/eEmzIAgpP2sqauQmc29sNrTdBnvjSpPqNeU76cqB.webp', 'scans/3/GotSvfP2UecGuqbNbf2b548PwAQkAlq7dZy7KLlW.webp', 'B', 85.00, 'Foto menampilkan tumpukan wortel dengan keutuhan visual yang baik. Tidak terlihat tanda jamur, lendir, atau kerusakan memar basah pada kulit.', NULL, '2026-12-15 19:15:25', 'selesai', '2026-12-15 12:15:25', '2026-12-15 12:16:25', 'Wortel tampak utuh dengan warna oranye merata dan permukaan bersih. Terdapat sedikit semburat hijau pada bagian pangkal serta bentuk alami yang bervariasi tanpa tanda pembusukan.', 'Lakukan pemilahan ukuran dan pastikan wortel tetap kering dari embun sebelum dikemas.', '{\"grade\": \"B\", \"kondisi\": \"Wortel tampak utuh dengan warna oranye merata dan permukaan bersih. Terdapat sedikit semburat hijau pada bagian pangkal serta bentuk alami yang bervariasi tanpa tanda pembusukan.\", \"memadai\": true, \"kategori\": \"Sayur\", \"model_ai\": \"gemini-3.8-flash\", \"deskripsi\": \"Tumpukan wortel segar dengan warna oranye yang merata dan cerah pada sebagian besar umbi. Wortel memiliki bentuk memanjang dengan ketebalan yang bervariasi secara alami, serta bagian pangkal batang yang telah dipotong rapi dengan sedikit rona kehijauan khas panen. Permukaan kulit tampak bersih dari gumpalan tanah tebal, bebas dari retakan besar, memar basah, maupun pertumbuhan jamur. Produk ini sangat cocok untuk memenuhi kebutuhan bahan masakan harian serta aneka olahan sayuran.\", \"catatan_ai\": \"Foto menampilkan tumpukan wortel dengan keutuhan visual yang baik. Tidak terlihat tanda jamur, lendir, atau kerusakan memar basah pada kulit.\", \"alasan_skor\": \"Kualitas visual wortel tergolong Grade B karena warna cerah, kulit utuh, dan minim cacat fisik selain variasi bentuk dan sedikit kehijauan alami.\", \"nama_produk\": \"Wortel Segar\", \"penyimpanan\": \"kulkas\", \"rekomendasi\": \"Lakukan pemilahan ukuran dan pastikan wortel tetap kering dari embun sebelum dikemas.\", \"skor_kualitas\": 85, \"alasan_penolakan\": \"\", \"saran_penyimpanan\": \"Simpan wortel di dalam laci sayuran kulkas menggunakan wadah atau kantong berlubang. Hindari menyimpan wortel berdekatan dengan buah penghasil etilen agar kesegarannya terjaga.\", \"rekomendasi_penjualan\": \"Sangat layak ditawarkan untuk kebutuhan konsumsi rumah tangga, warung makan, maupun pelaku UMKM kuliner.\"}', 'gemini-3.8-flash', '{\"stok\": \"5\", \"satuan\": \"kg\", \"deskripsi\": \"Tumpukan wortel segar dengan warna oranye yang merata dan cerah pada sebagian besar umbi. Wortel memiliki bentuk memanjang dengan ketebalan yang bervariasi secara alami, serta bagian pangkal batang yang telah dipotong rapi dengan sedikit rona kehijauan khas panen. Permukaan kulit tampak bersih dari gumpalan tanah tebal, bebas dari retakan besar, memar basah, maupun pertumbuhan jamur. Produk ini sangat cocok untuk memenuhi kebutuhan bahan masakan harian serta aneka olahan sayuran.\", \"harga_jual\": \"16000\", \"category_id\": \"1\", \"nama_produk\": \"Wortel Segar\", \"harga_normal\": \"20000\", \"catatan_penjual\": null, \"kondisi_penjual\": \"Baik\", \"kondisi_penyimpanan\": \"kulkas\"}');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2DOZAKci3bbyRm4RQ6R8anbJ2uj3aZ1cJtCnIytN', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJrT0M3UFgyWHM3WVd0eVhYUFhrT0w0T1MzcURiQVNpVmRCcWJsTzJvIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8xIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797364440),
('5LNC0MmFoAcQZXXB5izWnsHLXfDV7DhVgA7ieCFE', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJRanR4MVlFdW1EYUlNRGhyUFhEQlE0WEMzc0FibzFqN2lPUmRUU1hSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9rYXRhbG9nXC9mb3RvXC81Iiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXJsIjpbXSwicGFzc3dvcmRfaGFzaF9tZXJjaGFudCI6ImY2MGRlZjkxOTNjOGNkODY2YzlhZGI3NWM3ZDM5N2U5YWExYWJiZjY0MGRiZmZmZGRiZDEzOThjNDEwYjI1ODgiLCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MywicGFzc3dvcmRfaGFzaF93ZWIiOiJlMTUxY2IwYmZkMGY2ODcxYTM2OGY4OTBlYTAwYzc0OWM4MTZiODc4ODVlNWRlNzNkMjM4YzQwYmVkMWUxN2ViIiwibG9naW5fbWVyY2hhbnRfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NH0=', 1797364766),
('6tPLAR7CevQlo376Lwn4tglFrfEHPwIxtbSU2bJU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJqZFRCYzBmWHh2ZVNnZXE3ZE1GN2lXd1pLaFB3dnpVSkh3WlRHSmR2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC83Iiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797360990),
('6XBvv1BfRU8q6FxNgiVqGO8cjtZUgXUdab8SJ4b9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJROW1KQVhvRmRQeGJMZjRTNUNvVG1IZTdUQVd1b2RqUEJIRjczY3o0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC80Iiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797362239),
('aCD8STss9eOtKFJ5DkC5YzjeSSdtEpXNI1vvUudN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJ2eEFaUHBIemFlOEFjZGtzem0ycmpnMm02UVdYTENiTloyQ0p4WGkyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8zIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797362239),
('bwwMbkh0Gkq4fLwYRvq8tt6g1xpMnNK0uPdb5Ng4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJKcFd6aEo3d2pnTmVnZE91OENnTEMzeVBVWEFwUzZqQmI0RUFTNllCIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8xIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797362546),
('bXoL47kBCri9DMzQdwyMs4St6mAy1KWA1vpk0WCG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJoRk45WFZyU21QT1FodWJPa0Q1dXNyME9qV09pOUdvbkNoZFJjUnBLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC82Iiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797360990),
('cglJLSbP1SXzz6A39CdrSJHTtHy3XiMovJMgHVlO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJEdkRzb3AwNHNyd1VXZ1pDcmZpRmtKRmt0RWI0ODEyVEJyMVVraExnIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8yIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797362239),
('CLlym023iMlePFpPL6IpBI0g0pix6abVceS6bSjp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiI1dVFGbU5kUXV6SjFZWUVTWVY1U0hOdkU4eUhvZGduNHNvN2MzTWUwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC81Iiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797360989),
('dN8nL0yCpROUvmU693WuQaD4ix1AyuYqvSb3zqyc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJtanZ0aE9tdDJPWldYTEVadnlFeUk5VE41QjVmUklqaHFieE1ubWRCIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8zIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797360988),
('fs5yPCbfdiN7CRHxnmkz4CTbmtg3tF2KblCV3v1M', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJxQUlOTVVXMk50MHZoS2NjQW5xSFJDRXNPUDJ6UVNyYnlGWkhlSVNDIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tZXJjaGFudFwvZm90b1wvMSIsInJvdXRlIjoibWVyY2hhbnQucGhvdG8ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiI0NGQ4NThhNzEwNTEyMjM4NjU1ZDBmMjE3MzVhN2QxOTZmMDYxZTk1Y2U0MTRmOWI3OGQwNDhlNDdlNWI2MmE4IiwibG9naW5fbWVyY2hhbnRfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MywicGFzc3dvcmRfaGFzaF9tZXJjaGFudCI6ImU4Y2ZmYjk0MzcwOTdmMjFkMjA5YTY1MzczZTFmNDk3ODg3MDg0MWM0MTU5ZjQyYmE2YTNhZGRiODIxMTAxMTQifQ==', 1797364735),
('INpxZ2AxzMFKIHp9CCRHLyVlKoERhZRVcTBfOko0', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJGR3hrUnF3Z0VPTmNYMzhManRrR21FTWp1U0pIRGZHSWlFT1NybGNXIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8xIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797362759),
('IqeqqApfGfPXuWdXCPU3kfXbmA4dG7HLY0kuQOsy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJ0cjRaNWdGdG9YZUN4N29jak52UlBTc25mQXQzcEdIRmJnQTlaRFJuIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8xIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797360917),
('iRhH7J8QRf9NqmmGESu3W2jOVuX9rqD07TOavHdV', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJyNlZNUzJLaHZKbGxXa253ZG9vVFhhZXdaQjBPYjdpMnRxend5OXBhIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8xIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797360987),
('kh5HqWyHrRMNfdHleUbzVxSnw8uZ6oZZOcgvYK1C', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJSNmlJSU9yZmQwZ2xRY3MwMkp5R2RNMHZibjNubEF4dVB2SDROa21RIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC81Iiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797362240),
('lprd391wuVN6ZwRtlW8ad2vuVd869oTpax5Q2J8x', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJaOGtoSks1dmRybFluaVFDZmk5VTBmQ0d6SFlOTDVwZkVVclh4amxMIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8xIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797364328),
('nvMwhCCEAC07L0xidnbviR33KkB4Qqx6FgiQmp8v', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiI0QWF5MWwzRnBJMTh5dElES2RFblZnWHpRMFJsbEo3YXJZWW5KaFlTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC80Iiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797360988),
('q4e5n8VAMEUAoVcCQeDfdJND75nnQEzXspBHDbsP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJIMVNzYmxCZEZ5RmQwbkRTWkpGOUkwcjV3RUR3RXN6MUQ2blpxNDhWIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8yIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797360987),
('Ra7wn0toEwhck6uJY1utKbfhD1WwjuKcRZlMfBGJ', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJuaG42S3ZsdGhxSmdpdmFGMG03bDFnWDBqdVZpMzF0eXFLQVoyTTdBIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8xIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797364428),
('SbHljrY5UAbQDFr924MIXGHGp0XSBzXeMabTxo18', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJnbnZjR2VRS3VPRE1HZEJQMkVtcVpEZXl0Z25VWDRiYzlBUlVJYkp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9tZXJjaGFudFwvcHJvZmlsIiwicm91dGUiOiJtZXJjaGFudC5wcm9maWwifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ1cmwiOltdLCJsb2dpbl9tZXJjaGFudF81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo0LCJwYXNzd29yZF9oYXNoX21lcmNoYW50IjoiZjYwZGVmOTE5M2M4Y2Q4NjZjOWFkYjc1YzdkMzk3ZTlhYTFhYmJmNjQwZGJmZmZkZGJkMTM5OGM0MTBiMjU4OCIsImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjozLCJwYXNzd29yZF9oYXNoX3dlYiI6ImUxNTFjYjBiZmQwZjY4NzFhMzY4Zjg5MGVhMDBjNzQ5YzgxNmI4Nzg4NWU1ZGU3M2QyMzhjNDBiZWQxZTE3ZWIifQ==', 1797359650),
('Sr0CblJXJNQanfU1s1ZY8DeH03HWuZE7mA44dGZU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJwRnpWWEVoTmNqMG5JVnlBcW9IVTNrc0ZWS1NUajg0bnhVdG1NQ2NqIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8xIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797362238),
('Tn4dA10fMthDwkOdt0TefUIgpKIIx9bUpbcHUKlw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJJQnY2V0JFYkhOWHVsaHNwd1hjUEhCUmJwMGsxQURPQnpaVHltcHJrIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC82Iiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797362240),
('v78y0FVp6YFkQmqkJswtu8WVww4H9vsmNzR8ts3l', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJBUUxuY1JPYUtyTGJFdWZFNngzaEh6THZuRzRQRVB0b3dXYW1iNktnIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8xIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797364312),
('Wjlwu4JSaO9HPy5iseh5C42iEHOrh35SLofHtqNW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-ID) PowerShell/7.7.1', 'eyJfdG9rZW4iOiJ5NVBxc2FnU1gwbzkxRmRObTV4amVTeTViQ1pGYjFrZ0V4aWJFTEVYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC83Iiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797362241),
('ZQzM7lETdcLAPgFzz8BiXjFcS14IWoH87uV8l7y2', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJuekVvbzFQN2FNUHFDQmJ6aG9SdG9ZcUVuN20wTkdLek9DVDI0RzQ3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nXC9mb3RvXC8xIiwicm91dGUiOiJjYXRhbG9nLnByb2R1Y3RzLnBob3RvIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797362570);

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--
CREATE TABLE `ulasan` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `merchant_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `rating` tinyint UNSIGNED NOT NULL,
  `kualitas` tinyint UNSIGNED NOT NULL,
  `kecepatan` tinyint UNSIGNED NOT NULL,
  `pelayanan` tinyint UNSIGNED NOT NULL,
  `komentar` text COLLATE utf8mb4_unicode_ci,
  `dibalas` tinyint(1) NOT NULL DEFAULT '0',
  `balasan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id`, `order_id`, `merchant_id`, `user_id`, `rating`, `kualitas`, `kecepatan`, `pelayanan`, `komentar`, `dibalas`, `balasan`, `created_at`, `updated_at`) VALUES
(1, 21, 3, 1, 5, 5, 5, 5, NULL, 0, NULL, '2026-12-15 08:43:18', '2026-12-15 08:43:18');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan_fotos`
--
CREATE TABLE `ulasan_fotos` (
  `id` bigint UNSIGNED NOT NULL,
  `ulasan_id` bigint UNSIGNED NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ulasan_fotos`
--

INSERT INTO `ulasan_fotos` (`id`, `ulasan_id`, `path`, `created_at`, `updated_at`) VALUES
(1, 1, 'ulasan/1/SFnYp7MLQpdg16fMxLyLpSoD3E9gSEroYlmQKTqg.webp', '2026-12-15 08:43:18', '2026-12-15 08:43:18');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan_tags`
--
CREATE TABLE `ulasan_tags` (
  `id` bigint UNSIGNED NOT NULL,
  `ulasan_id` bigint UNSIGNED NOT NULL,
  `tag` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ulasan_tags`
--

INSERT INTO `ulasan_tags` (`id`, `ulasan_id`, `tag`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kualitas Baik', '2026-12-15 08:43:18', '2026-12-15 08:43:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verifikasi_email` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `foto_profil`, `email`, `no_hp`, `password`, `google_id`, `verifikasi_email`, `created_at`, `updated_at`) VALUES
(1, 'keyla putri', '/foto-profil/user-1-6b218f8318196.jpg', 'rheamiciela@gmail.com', '0895631492105', '$2y$12$rmO8DXYkZ3qTI8qO/YrTcOQvuVb0YR8Z6x4eEhRztQyYiOJIGanHu', '107616278148145618209', '2026-12-15 01:17:54', '2026-11-28 04:29:13', '2026-12-15 12:05:39'),
(2, 'oop', NULL, 'oop@gmail.com', NULL, '$2y$12$R.7juH7VbrLaYx0XiIKCM.nLlAzEkPmF1LsF9erS2gdarkUzV.Y22', NULL, NULL, '2026-11-29 06:56:59', '2026-11-29 06:56:59'),
(3, 'Ajeng salma arifa', NULL, 'ajengsalma03@gmail.com', NULL, '$2y$12$caiy7J9PBOzeNsHdlI0oxuMeFy1iRx80oW7jsDdsrm31G1usbUQ46', NULL, NULL, '2026-12-15 07:04:46', '2026-12-15 07:04:46'),
(4, 'user2', '/foto-profil/user-4-6b2195ab22b9f.jpg', 'user2@gmail.com', NULL, '$2y$12$UNvT9sTQ2dqGqC3FmZwDBuQPcAN/k2UzaC70CCI2xWuOm94SGEEv2', NULL, NULL, '2026-12-15 12:27:57', '2026-12-15 12:31:55');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--
CREATE TABLE `wishlists` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alamat_pengiriman`
--
ALTER TABLE `alamat_pengiriman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alamat_pengiriman_user_id_foreign` (`user_id`);

--
-- Indexes for table `buyer_addresses`
--
ALTER TABLE `buyer_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_buyer_addresses_user_id` (`user_id`);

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_user` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_product` (`cart_id`,`product_id`),
  ADD KEY `idx_cart_items_product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `merchants`
--
ALTER TABLE `merchants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `google_id` (`google_id`);

--
-- Indexes for table `merchant_demo_withdrawals`
--
ALTER TABLE `merchant_demo_withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `merchant_demo_withdrawals_merchant_id_index` (`merchant_id`);

--
-- Indexes for table `merchant_demo_withdrawal_items`
--
ALTER TABLE `merchant_demo_withdrawal_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `merchant_demo_withdrawal_items_order_item_id_unique` (`order_item_id`),
  ADD KEY `merchant_demo_withdrawal_items_withdrawal_id_foreign` (`withdrawal_id`),
  ADD KEY `merchant_demo_withdrawal_items_order_id_index` (`order_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_merchant_id` (`merchant_id`),
  ADD KEY `idx_notifications_dibaca` (`dibaca`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pesanan` (`kode_pesanan`),
  ADD KEY `idx_orders_user_id` (`user_id`),
  ADD KEY `idx_orders_status_pesanan` (`status_pesanan`),
  ADD KEY `idx_orders_status_pembayaran` (`status_pembayaran`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_items_order_id` (`order_id`),
  ADD KEY `idx_order_items_product_id` (`product_id`),
  ADD KEY `idx_order_items_merchant_id` (`merchant_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_merchant_id` (`merchant_id`),
  ADD KEY `idx_products_category_id` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_product_image_angle` (`product_id`,`sudut_foto`),
  ADD KEY `idx_product_images_product_id` (`product_id`);

--
-- Indexes for table `product_scans`
--
ALTER TABLE `product_scans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `merchant_id` (`merchant_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_ulasan_order_merchant` (`order_id`,`merchant_id`),
  ADD KEY `idx_ulasan_merchant_id` (`merchant_id`),
  ADD KEY `idx_ulasan_user_id` (`user_id`);

--
-- Indexes for table `ulasan_fotos`
--
ALTER TABLE `ulasan_fotos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ulasan_fotos_ulasan_id_foreign` (`ulasan_id`);

--
-- Indexes for table `ulasan_tags`
--
ALTER TABLE `ulasan_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ulasan_tags_ulasan_id_foreign` (`ulasan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `google_id` (`google_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  ADD KEY `idx_wishlists_product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alamat_pengiriman`
--
ALTER TABLE `alamat_pengiriman`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `buyer_addresses`
--
ALTER TABLE `buyer_addresses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `merchants`
--
ALTER TABLE `merchants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `merchant_demo_withdrawals`
--
ALTER TABLE `merchant_demo_withdrawals`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `merchant_demo_withdrawal_items`
--
ALTER TABLE `merchant_demo_withdrawal_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product_scans`
--
ALTER TABLE `product_scans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ulasan_fotos`
--
ALTER TABLE `ulasan_fotos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ulasan_tags`
--
ALTER TABLE `ulasan_tags`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alamat_pengiriman`
--
ALTER TABLE `alamat_pengiriman`
  ADD CONSTRAINT `alamat_pengiriman_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `buyer_addresses`
--
ALTER TABLE `buyer_addresses`
  ADD CONSTRAINT `fk_buyer_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `merchant_demo_withdrawal_items`
--
ALTER TABLE `merchant_demo_withdrawal_items`
  ADD CONSTRAINT `merchant_demo_withdrawal_items_withdrawal_id_foreign` FOREIGN KEY (`withdrawal_id`) REFERENCES `merchant_demo_withdrawals` (`id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_merchant` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_merchant` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_products_merchant` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product_scans`
--
ALTER TABLE `product_scans`
  ADD CONSTRAINT `product_scans_ibfk_1` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `product_scans_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `fk_ulasan_merchant` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ulasan_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ulasan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `ulasan_fotos`
--
ALTER TABLE `ulasan_fotos`
  ADD CONSTRAINT `ulasan_fotos_ulasan_id_foreign` FOREIGN KEY (`ulasan_id`) REFERENCES `ulasan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ulasan_tags`
--
ALTER TABLE `ulasan_tags`
  ADD CONSTRAINT `ulasan_tags_ulasan_id_foreign` FOREIGN KEY (`ulasan_id`) REFERENCES `ulasan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `fk_wishlists_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wishlists_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
