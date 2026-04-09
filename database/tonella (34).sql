-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Apr 2026 pada 07.57
-- Versi server: 10.4.11-MariaDB
-- Versi PHP: 7.4.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tonella`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `user_role` enum('admin','user','super_admin') NOT NULL,
  `action` enum('create','update','delete','login','logout','export','verify','reject') NOT NULL,
  `module` varchar(50) NOT NULL COMMENT 'Nama modul/tabel yang diakses',
  `record_id` varchar(100) DEFAULT NULL COMMENT 'ID record yang dimodifikasi',
  `description` text DEFAULT NULL COMMENT 'Deskripsi aktivitas',
  `old_data` text DEFAULT NULL COMMENT 'Data lama (untuk update/delete)',
  `new_data` text DEFAULT NULL COMMENT 'Data baru (untuk create/update)',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `user_role`, `action`, `module`, `record_id`, `description`, `old_data`, `new_data`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 53, 'fano.IT', 'super_admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:32:23'),
(2, 53, 'fano.IT', 'super_admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:32:52'),
(3, 53, 'fano.IT', 'super_admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:34:46'),
(4, 44, 'Fadly', 'user', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:34:51'),
(5, 44, 'Fadly', 'user', 'create', 'process', '192', 'Added toner process for MAGENTA TONER CARTRIDGE (Qty: 1) on 2025-12-01', NULL, '{\"date\":\"2025-12-01\",\"printer_id\":\"122\",\"ink_id\":\"21\",\"qty\":1,\"price\":\"4000000.00\",\"personel\":\"Fadly Ariansyah\",\"harga_personel\":0,\"status\":\"Finish\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:35:34'),
(6, 44, 'Fadly', 'user', 'create', 'process', '193', 'Added toner process for BLACK TONER CARTRIDGE (Qty: 1) on 2025-12-01', NULL, '{\"date\":\"2025-12-01\",\"printer_id\":\"122\",\"ink_id\":\"5\",\"qty\":1,\"price\":\"2500000.00\",\"personel\":\"Fadly Ariansyah\",\"harga_personel\":0,\"status\":\"Finish\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:35:34'),
(7, 44, 'Fadly', 'user', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:35:53'),
(8, 54, 'fano.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:37:02'),
(9, 54, 'fano.cgk', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:38:04'),
(10, 53, 'fano.IT', 'super_admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:38:10'),
(11, 53, 'fano.IT', 'super_admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:52:34'),
(12, 54, 'fano.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:52:52'),
(13, 54, 'fano.cgk', 'admin', 'create', 'process', '194', 'Added toner process for A4 Yellow Ink Cartridge (Qty: 1) on 2025-12-01', NULL, '{\"date\":\"2025-12-01\",\"printer_id\":\"189\",\"ink_id\":\"12\",\"qty\":1,\"price\":\"2500000.00\",\"personel\":\"Dennis Eka Putra\",\"harga_personel\":0,\"status\":\"Finish\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:53:32'),
(14, 54, 'fano.cgk', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:55:53'),
(15, 53, 'fano.IT', 'super_admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:55:57'),
(16, 53, 'fano.IT', 'super_admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 06:59:16'),
(21, 44, 'Fadly', 'user', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 07:51:24'),
(22, 44, 'Fadly', 'user', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 07:52:32'),
(23, 53, 'fano.IT', 'super_admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 07:52:39'),
(24, 53, 'fano.IT', 'super_admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 07:52:51'),
(27, 44, 'Fadly', 'user', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:23:24'),
(28, 44, 'Fadly', 'user', 'create', 'process', '195', 'Added toner process for MAGENTA TONER CARTRIDGE (Qty: 1) on 2025-12-01', NULL, '{\"date\":\"2025-12-01\",\"printer_id\":\"107\",\"ink_id\":\"21\",\"qty\":1,\"price\":\"4000000.00\",\"personel\":\"Fadly Ariansyah\",\"harga_personel\":0,\"status\":\"Finish\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:23:52'),
(29, 44, 'Fadly', 'user', 'create', 'process', '196', 'Added toner process for BLACK TONER CARTRIDGE (Qty: 1) on 2025-12-01', NULL, '{\"date\":\"2025-12-01\",\"printer_id\":\"107\",\"ink_id\":\"5\",\"qty\":1,\"price\":\"2500000.00\",\"personel\":\"Fadly Ariansyah\",\"harga_personel\":0,\"status\":\"Finish\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:23:52'),
(30, 44, 'Fadly', 'user', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:24:24'),
(31, 53, 'fano.IT', 'super_admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:24:30'),
(32, 53, 'fano.IT', 'super_admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:25:04'),
(33, 54, 'fano.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:25:42'),
(34, 54, 'fano.cgk', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:26:31'),
(35, 47, 'varianarmi.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:27:20'),
(36, 47, 'varianarmi.cgk', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:33:40'),
(37, 44, 'Fadly', 'user', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:33:46'),
(38, 44, 'Fadly', 'user', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:42:19'),
(39, 54, 'fano.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:42:26'),
(40, 54, 'fano.cgk', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 09:23:50'),
(41, 44, 'Fadly', 'user', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 09:23:58'),
(42, 44, 'Fadly', 'user', 'create', 'process', '197', 'Added toner process for A4 Black Ink Cartridge (Qty: 1) on 2025-12-01', NULL, '{\"date\":\"2025-12-01\",\"printer_id\":\"132\",\"ink_id\":\"9\",\"qty\":1,\"price\":\"1800000.00\",\"personel\":\"Fadly Ariansyah\",\"harga_personel\":0,\"status\":\"Finish\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 09:24:23'),
(43, 44, 'Fadly', 'user', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 09:24:30'),
(44, 54, 'fano.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 09:24:36'),
(45, 54, 'fano.cgk', 'admin', 'create', 'process', '198', 'Added toner process for A3 YELLOW TONER CARTRIDGE (Qty: 1) on 2025-10-01', NULL, '{\"date\":\"2025-10-01\",\"printer_id\":\"139\",\"ink_id\":\"23\",\"qty\":1,\"price\":\"2400000.00\",\"personel\":\"Fadly Ariansyah\",\"harga_personel\":0,\"status\":\"Finish\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 09:29:11'),
(46, 54, 'fano.cgk', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 09:35:26'),
(49, 54, 'fano.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 09:36:27'),
(50, 53, 'fano.IT', 'super_admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-02 01:11:08'),
(51, 54, 'fano.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 08:33:56'),
(52, 1, 'aslam', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-30 04:28:56'),
(53, 1, 'aslam', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-30 08:24:12'),
(54, 1, 'aslam', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-31 06:40:45'),
(55, 1, 'aslam', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-31 06:41:31'),
(56, 55, 'admin.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-31 06:42:42'),
(57, 55, 'admin.cgk', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-31 06:43:10'),
(60, 55, 'admin.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-31 08:36:04'),
(61, 55, 'admin.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-02 02:20:42'),
(62, 55, 'admin.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-02 06:52:46'),
(63, 55, 'admin.cgk', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-02 06:56:31'),
(68, 55, 'admin.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-02 06:58:22'),
(74, 55, 'admin.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-05 06:54:44'),
(77, 55, 'admin.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-05 06:57:32'),
(78, 55, 'admin.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-06 01:23:47'),
(79, 55, 'admin.cgk', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-06 01:24:46'),
(82, 55, 'admin.cgk', 'admin', 'login', 'authentication', NULL, 'User logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-06 08:30:22'),
(83, 55, 'admin.cgk', 'admin', 'logout', 'authentication', NULL, 'User logged out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2026-01-06 08:32:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `daily_reports`
--

CREATE TABLE `daily_reports` (
  `id` int(11) NOT NULL,
  `report_number` varchar(100) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `report_date` date NOT NULL,
  `period_start` date DEFAULT NULL,
  `period_end` date DEFAULT NULL,
  `period_label` varchar(50) DEFAULT NULL,
  `selected_signers` text NOT NULL,
  `status` enum('pending','verified','rejected') DEFAULT 'pending',
  `submitted_at` datetime NOT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `verification_notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `daily_reports`
--

INSERT INTO `daily_reports` (`id`, `report_number`, `admin_id`, `admin_name`, `report_date`, `period_start`, `period_end`, `period_label`, `selected_signers`, `status`, `submitted_at`, `verified_by`, `verified_at`, `verification_notes`) VALUES
(1, 'DR-20251117070407', 47, 'varianarmi.cgk', '2025-11-16', '2025-11-16', '2025-11-16', '16 Nov 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(2, 'DR-20251117070459', 47, 'varianarmi.cgk', '2025-11-14', '2025-11-14', '2025-11-14', '14 Nov 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(3, 'DR-20251117081953', 47, 'varianarmi.cgk', '2025-11-17', '2025-11-17', '2025-11-17', '17 Nov 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(4, 'DR-20251117082354', 47, 'varianarmi.cgk', '2025-11-19', '2025-11-19', '2025-11-19', '19 Nov 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(5, 'DR-20251117133711', 47, 'varianarmi.cgk', '2025-11-13', '2025-11-13', '2025-11-13', '13 Nov 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(6, 'DAILY-20251120-0047-691e75333d7bb', 47, 'varianarmi.cgk', '2025-11-20', '2025-11-20', '2025-11-20', '20 Nov 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(7, 'DAILY-20251120-0047-691ec91eda899', 47, 'varianarmi.cgk', '2025-11-21', '2025-11-21', '2025-11-21', '21 Nov 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(8, 'DAILY-20251123-0047-69230b6f1da36', 47, 'varianarmi.cgk', '2025-12-11', '2025-12-11', '2025-12-11', '11 Dec 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', '2025-11-23 14:26:07', 49, '2025-11-23 14:26:56', 'organik 1 menjadi armi'),
(9, 'DAILY-20251124-0047-6923adb8db228', 47, 'varianarmi.cgk', '2026-01-09', '2026-01-09', '2026-01-09', '09 Jan 2026', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(10, 'DAILY-20251126-0047-692682e194338', 47, 'varianarmi.cgk', '2025-11-07', '2025-11-07', '2025-11-07', '07 Nov 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', '2025-11-28 07:26:00', 49, '2025-11-28 07:55:21', '88'),
(11, 'DAILY-20251126-0047-692689bfaad9e', 47, 'varianarmi.cgk', '2025-11-03', '2025-11-03', '2025-11-03', '03 Nov 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', '2025-11-26 06:01:51', 49, '2025-11-26 06:09:04', 'salah'),
(12, 'DAILY-20251126-0047-692689f76da84', 47, 'varianarmi.cgk', '2025-10-07', '2025-10-07', '2025-10-07', '07 Oct 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 06:02:47', 49, '2025-11-26 06:07:56', ''),
(13, 'DAILY-20251126-0047-69269a115c7d6', 47, 'varianarmi.cgk', '2025-10-30', '2025-10-30', '2025-10-30', '30 Oct 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', '2025-11-28 07:26:00', 49, '2025-11-28 07:55:29', '8'),
(14, 'DAILY-20251126-0047-6926a1040ed0e', 47, 'varianarmi.cgk', '2025-10-29', '2025-10-29', '2025-10-29', '29 Oct 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', '2025-11-28 07:26:00', 49, '2025-11-28 07:55:56', '6'),
(15, 'DAILY-PERIOD-20251126-0047-6926b491a4732', 47, 'varianarmi.cgk', '2025-11-11', '2025-11-11', '2025-12-10', '11 Nov 2025 - 10 Dec 2025', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', '2025-11-26 09:06:24', 49, '2025-11-26 09:51:32', 'se'),
(16, 'DAILY-20251111-0047-6926bfc12e90e', 47, 'varianarmi.cgk', '2025-11-11', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 15:05:03', 49, '2025-11-28 07:25:13', ''),
(17, 'DAILY-20251112-0047-6926bfc12fc5e', 47, 'varianarmi.cgk', '2025-11-12', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(18, 'DAILY-20251115-0047-6926bfc130eb7', 47, 'varianarmi.cgk', '2025-11-15', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(19, 'DAILY-20251118-0047-6926bfc132701', 47, 'varianarmi.cgk', '2025-11-18', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(20, 'DAILY-20251122-0047-6926bfc133c68', 47, 'varianarmi.cgk', '2025-11-22', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(21, 'DAILY-20251123-0047-6926bfc1340c5', 47, 'varianarmi.cgk', '2025-11-23', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(22, 'DAILY-20251124-0047-6926bfc1343ea', 47, 'varianarmi.cgk', '2025-11-24', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(23, 'DAILY-20251125-0047-6926bfc134624', 47, 'varianarmi.cgk', '2025-11-25', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(24, 'DAILY-20251126-0047-6926bfc134857', 47, 'varianarmi.cgk', '2025-11-26', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(25, 'DAILY-20251127-0047-6926bfc134a8f', 47, 'varianarmi.cgk', '2025-11-27', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(26, 'DAILY-20251128-0047-6926bfc134cba', 47, 'varianarmi.cgk', '2025-11-28', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(27, 'DAILY-20251129-0047-6926bfc134ee4', 47, 'varianarmi.cgk', '2025-11-29', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(28, 'DAILY-20251130-0047-6926bfc13511a', 47, 'varianarmi.cgk', '2025-11-30', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(29, 'DAILY-20251201-0047-6926bfc1353e8', 47, 'varianarmi.cgk', '2025-12-01', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(30, 'DAILY-20251202-0047-6926bfc13563f', 47, 'varianarmi.cgk', '2025-12-02', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(31, 'DAILY-20251203-0047-6926bfc1358c2', 47, 'varianarmi.cgk', '2025-12-03', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(32, 'DAILY-20251204-0047-6926bfc13619c', 47, 'varianarmi.cgk', '2025-12-04', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(33, 'DAILY-20251205-0047-6926bfc13646f', 47, 'varianarmi.cgk', '2025-12-05', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(34, 'DAILY-20251206-0047-6926bfc1366ac', 47, 'varianarmi.cgk', '2025-12-06', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(35, 'DAILY-20251207-0047-6926bfc1368e8', 47, 'varianarmi.cgk', '2025-12-07', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(36, 'DAILY-20251208-0047-6926bfc136b57', 47, 'varianarmi.cgk', '2025-12-08', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(37, 'DAILY-20251209-0047-6926bfc136dbb', 47, 'varianarmi.cgk', '2025-12-09', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(38, 'DAILY-20251210-0047-6926bfc1387c9', 47, 'varianarmi.cgk', '2025-12-10', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 14:48:56', 49, '2025-11-26 14:52:13', ''),
(39, 'DAILY-20251011-0047-69270639f0856', 47, 'varianarmi.cgk', '2025-10-11', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', '2025-11-28 07:26:00', 49, '2025-11-28 07:56:06', '6'),
(40, 'DAILY-20251012-0047-69270639f19bc', 47, 'varianarmi.cgk', '2025-10-12', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', '2025-11-28 07:26:00', 49, '2025-11-28 07:56:14', '6'),
(41, 'DAILY-20251013-0047-69270639f1e47', 47, 'varianarmi.cgk', '2025-10-13', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(42, 'DAILY-20251014-0047-69270639f297f', 47, 'varianarmi.cgk', '2025-10-14', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(43, 'DAILY-20251015-0047-69270639f3425', 47, 'varianarmi.cgk', '2025-10-15', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(44, 'DAILY-20251016-0047-69270639f3a84', 47, 'varianarmi.cgk', '2025-10-16', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(45, 'DAILY-20251017-0047-69270639f3d3e', 47, 'varianarmi.cgk', '2025-10-17', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(46, 'DAILY-20251018-0047-69270639f3fdb', 47, 'varianarmi.cgk', '2025-10-18', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(47, 'DAILY-20251019-0047-6927063a0003b', 47, 'varianarmi.cgk', '2025-10-19', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(48, 'DAILY-20251020-0047-6927063a002de', 47, 'varianarmi.cgk', '2025-10-20', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(49, 'DAILY-20251021-0047-6927063a00574', 47, 'varianarmi.cgk', '2025-10-21', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(50, 'DAILY-20251022-0047-6927063a00814', 47, 'varianarmi.cgk', '2025-10-22', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(51, 'DAILY-20251023-0047-6927063a00ac6', 47, 'varianarmi.cgk', '2025-10-23', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(52, 'DAILY-20251024-0047-6927063a00dda', 47, 'varianarmi.cgk', '2025-10-24', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(53, 'DAILY-20251025-0047-6927063a011a0', 47, 'varianarmi.cgk', '2025-10-25', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(54, 'DAILY-20251026-0047-6927063a03f64', 47, 'varianarmi.cgk', '2025-10-26', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(55, 'DAILY-20251027-0047-6927063a04381', 47, 'varianarmi.cgk', '2025-10-27', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(56, 'DAILY-20251028-0047-6927063a05894', 47, 'varianarmi.cgk', '2025-10-28', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:00:38', ''),
(57, 'DAILY-20251031-0047-6927063a09965', 47, 'varianarmi.cgk', '2025-10-31', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(58, 'DAILY-20251101-0047-6927063a09d5d', 47, 'varianarmi.cgk', '2025-11-01', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(59, 'DAILY-20251102-0047-6927063a0a6d5', 47, 'varianarmi.cgk', '2025-11-02', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(60, 'DAILY-20251103-0047-6927063a12d79', 47, 'varianarmi.cgk', '2025-11-03', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(61, 'DAILY-20251104-0047-6927063a130a1', 47, 'varianarmi.cgk', '2025-11-04', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(62, 'DAILY-20251105-0047-6927063a1339b', 47, 'varianarmi.cgk', '2025-11-05', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(63, 'DAILY-20251106-0047-6927063a1368f', 47, 'varianarmi.cgk', '2025-11-06', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(64, 'DAILY-20251108-0047-6927063a13d56', 47, 'varianarmi.cgk', '2025-11-08', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(65, 'DAILY-20251109-0047-6927063a15523', 47, 'varianarmi.cgk', '2025-11-09', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(66, 'DAILY-20251110-0047-6927063a158dc', 47, 'varianarmi.cgk', '2025-11-10', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(67, 'DAILY-20251010-0047-6927090f832ed', 47, 'varianarmi.cgk', '2025-10-10', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-26 15:05:03', 49, '2025-11-28 07:25:13', ''),
(68, 'DAILY-20251011-0047-692948566f5c0', 47, 'varianarmi.cgk', '2025-10-11', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(69, 'DAILY-20251012-0047-6929485674a17', 47, 'varianarmi.cgk', '2025-10-12', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(70, 'DAILY-20251029-0047-6929485678acf', 47, 'varianarmi.cgk', '2025-10-29', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(71, 'DAILY-20251030-0047-6929485678e07', 47, 'varianarmi.cgk', '2025-10-30', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(72, 'DAILY-20251107-0047-692948567a903', 47, 'varianarmi.cgk', '2025-11-07', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2025-11-28 09:14:00', 49, '2025-11-28 11:45:41', ''),
(73, 'DAILY-20251211-0047-69940df7719fa', 47, 'varianarmi.cgk', '2025-12-11', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(74, 'DAILY-20251212-0047-69940df7720a4', 47, 'varianarmi.cgk', '2025-12-12', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(75, 'DAILY-20251213-0047-69940df77238c', 47, 'varianarmi.cgk', '2025-12-13', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(76, 'DAILY-20251214-0047-69940df77271e', 47, 'varianarmi.cgk', '2025-12-14', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(77, 'DAILY-20251215-0047-69940df7729ff', 47, 'varianarmi.cgk', '2025-12-15', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(78, 'DAILY-20251216-0047-69940df7742cf', 47, 'varianarmi.cgk', '2025-12-16', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(79, 'DAILY-20251217-0047-69940df777283', 47, 'varianarmi.cgk', '2025-12-17', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(80, 'DAILY-20251218-0047-69940df777607', 47, 'varianarmi.cgk', '2025-12-18', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(81, 'DAILY-20251219-0047-69940df7778e3', 47, 'varianarmi.cgk', '2025-12-19', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(82, 'DAILY-20251220-0047-69940df777bc2', 47, 'varianarmi.cgk', '2025-12-20', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(83, 'DAILY-20251221-0047-69940df7786c8', 47, 'varianarmi.cgk', '2025-12-21', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(84, 'DAILY-20251222-0047-69940df779506', 47, 'varianarmi.cgk', '2025-12-22', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(85, 'DAILY-20251223-0047-69940df77a16b', 47, 'varianarmi.cgk', '2025-12-23', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(86, 'DAILY-20251224-0047-69940df77a5f4', 47, 'varianarmi.cgk', '2025-12-24', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(87, 'DAILY-20251225-0047-69940df77aa03', 47, 'varianarmi.cgk', '2025-12-25', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(88, 'DAILY-20251226-0047-69940df77ada0', 47, 'varianarmi.cgk', '2025-12-26', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(89, 'DAILY-20251227-0047-69940df77b08d', 47, 'varianarmi.cgk', '2025-12-27', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(90, 'DAILY-20251228-0047-69940df77b326', 47, 'varianarmi.cgk', '2025-12-28', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(91, 'DAILY-20251229-0047-69940df77b5b8', 47, 'varianarmi.cgk', '2025-12-29', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(92, 'DAILY-20251230-0047-69940df77b845', 47, 'varianarmi.cgk', '2025-12-30', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(93, 'DAILY-20251231-0047-69940df77badb', 47, 'varianarmi.cgk', '2025-12-31', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(94, 'DAILY-20260101-0047-69940df77bd78', 47, 'varianarmi.cgk', '2026-01-01', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(95, 'DAILY-20260102-0047-69940df77c00d', 47, 'varianarmi.cgk', '2026-01-02', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(96, 'DAILY-20260103-0047-69940df77c2a3', 47, 'varianarmi.cgk', '2026-01-03', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(97, 'DAILY-20260104-0047-69940df77c53b', 47, 'varianarmi.cgk', '2026-01-04', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(98, 'DAILY-20260105-0047-69940df77c7d0', 47, 'varianarmi.cgk', '2026-01-05', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(99, 'DAILY-20260106-0047-69940df77ca6a', 47, 'varianarmi.cgk', '2026-01-06', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(100, 'DAILY-20260107-0047-69940df77cd29', 47, 'varianarmi.cgk', '2026-01-07', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(101, 'DAILY-20260108-0047-69940df77cfd8', 47, 'varianarmi.cgk', '2026-01-08', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(102, 'DAILY-20260110-0047-69940df77fa5d', 47, 'varianarmi.cgk', '2026-01-10', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(103, 'DAILY-20260111-0047-69940df780ede', 47, 'varianarmi.cgk', '2026-01-11', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(104, 'DAILY-20260112-0047-69940df781311', 47, 'varianarmi.cgk', '2026-01-12', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(105, 'DAILY-20260113-0047-69940df781837', 47, 'varianarmi.cgk', '2026-01-13', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(106, 'DAILY-20260114-0047-69940df781c41', 47, 'varianarmi.cgk', '2026-01-14', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(107, 'DAILY-20260115-0047-69940df782032', 47, 'varianarmi.cgk', '2026-01-15', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(108, 'DAILY-20260116-0047-69940df782394', 47, 'varianarmi.cgk', '2026-01-16', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(109, 'DAILY-20260117-0047-69940df782fcf', 47, 'varianarmi.cgk', '2026-01-17', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(110, 'DAILY-20260118-0047-69940df7833cc', 47, 'varianarmi.cgk', '2026-01-18', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(111, 'DAILY-20260119-0047-69940df78372f', 47, 'varianarmi.cgk', '2026-01-19', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(112, 'DAILY-20260120-0047-69940df783a78', 47, 'varianarmi.cgk', '2026-01-20', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(113, 'DAILY-20260121-0047-69940df783d89', 47, 'varianarmi.cgk', '2026-01-21', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(114, 'DAILY-20260122-0047-69940df7840b3', 47, 'varianarmi.cgk', '2026-01-22', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(115, 'DAILY-20260123-0047-69940df7843eb', 47, 'varianarmi.cgk', '2026-01-23', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(116, 'DAILY-20260124-0047-69940df78473b', 47, 'varianarmi.cgk', '2026-01-24', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(117, 'DAILY-20260125-0047-69940df784a6f', 47, 'varianarmi.cgk', '2026-01-25', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(118, 'DAILY-20260126-0047-69940df784ded', 47, 'varianarmi.cgk', '2026-01-26', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(119, 'DAILY-20260127-0047-69940df785171', 47, 'varianarmi.cgk', '2026-01-27', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(120, 'DAILY-20260128-0047-69940df785592', 47, 'varianarmi.cgk', '2026-01-28', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(121, 'DAILY-20260129-0047-69940df785a36', 47, 'varianarmi.cgk', '2026-01-29', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(122, 'DAILY-20260130-0047-69940df785e35', 47, 'varianarmi.cgk', '2026-01-30', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(123, 'DAILY-20260131-0047-69940df78619a', 47, 'varianarmi.cgk', '2026-01-31', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(124, 'DAILY-20260201-0047-69940df7865b9', 47, 'varianarmi.cgk', '2026-02-01', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(125, 'DAILY-20260202-0047-69940df786962', 47, 'varianarmi.cgk', '2026-02-02', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(126, 'DAILY-20260203-0047-69940df786c9d', 47, 'varianarmi.cgk', '2026-02-03', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(127, 'DAILY-20260204-0047-69940df786fec', 47, 'varianarmi.cgk', '2026-02-04', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(128, 'DAILY-20260205-0047-69940df7872d1', 47, 'varianarmi.cgk', '2026-02-05', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(129, 'DAILY-20260206-0047-69940df7875ab', 47, 'varianarmi.cgk', '2026-02-06', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(130, 'DAILY-20260207-0047-69940df787882', 47, 'varianarmi.cgk', '2026-02-07', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(131, 'DAILY-20260208-0047-69940df787b73', 47, 'varianarmi.cgk', '2026-02-08', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(132, 'DAILY-20260209-0047-69940df787e4f', 47, 'varianarmi.cgk', '2026-02-09', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(133, 'DAILY-20260210-0047-69940df78812c', 47, 'varianarmi.cgk', '2026-02-10', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(134, 'DAILY-20260211-0047-69940df78845a', 47, 'varianarmi.cgk', '2026-02-11', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(135, 'DAILY-20260212-0047-69940df788812', 47, 'varianarmi.cgk', '2026-02-12', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(136, 'DAILY-20260213-0047-69940df788b92', 47, 'varianarmi.cgk', '2026-02-13', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(137, 'DAILY-20260214-0047-69940df78b692', 47, 'varianarmi.cgk', '2026-02-14', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(138, 'DAILY-20260215-0047-69940df78bcdf', 47, 'varianarmi.cgk', '2026-02-15', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(139, 'DAILY-20260216-0047-69940df78c154', 47, 'varianarmi.cgk', '2026-02-16', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(140, 'DAILY-20260217-0047-69940df78c6e0', 47, 'varianarmi.cgk', '2026-02-17', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(141, 'DAILY-20260218-0047-69940df78cb83', 47, 'varianarmi.cgk', '2026-02-18', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:43:03', 49, '2026-02-17 07:43:40', ''),
(142, 'DAILY-20260219-0047-69940f0e76519', 47, 'varianarmi.cgk', '2026-02-19', NULL, NULL, NULL, '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', '2026-02-17 07:47:42', 49, '2026-02-17 07:48:11', 'good');

-- --------------------------------------------------------

--
-- Struktur dari tabel `daily_verification_logs`
--

CREATE TABLE `daily_verification_logs` (
  `id` int(11) NOT NULL,
  `report_type` enum('monthly','daily') DEFAULT 'daily',
  `report_id` int(11) NOT NULL,
  `report_number` varchar(100) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `report_date` date NOT NULL,
  `selected_signers` text NOT NULL,
  `status` enum('pending','verified','rejected') NOT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `verified_by_name` varchar(255) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `verification_notes` text DEFAULT NULL,
  `export_date` datetime DEFAULT NULL,
  `exported_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `daily_verification_logs`
--

INSERT INTO `daily_verification_logs` (`id`, `report_type`, `report_id`, `report_number`, `admin_id`, `admin_name`, `report_date`, `selected_signers`, `status`, `verified_by`, `verified_by_name`, `verified_at`, `verification_notes`, `export_date`, `exported_by`) VALUES
(13, 'daily', 12, 'DAILY-20251126-0047-692689f76da84', 47, 'varianarmi.cgk', '2025-10-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 06:07:48', '', NULL, NULL),
(14, 'daily', 12, 'DAILY-20251126-0047-692689f76da84', 47, 'varianarmi.cgk', '2025-10-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 06:07:56', '', NULL, NULL),
(15, 'daily', 10, 'DAILY-20251126-0047-692682e194338', 47, 'varianarmi.cgk', '2025-11-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 06:08:15', '', NULL, NULL),
(16, 'daily', 9, 'DAILY-20251124-0047-6923adb8db228', 47, 'varianarmi.cgk', '2026-01-09', '{\"vendor\":\"11\",\"organik1\":\"10\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 06:08:35', 'okee', NULL, NULL),
(17, 'daily', 11, 'DAILY-20251126-0047-692689bfaad9e', 47, 'varianarmi.cgk', '2025-11-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', 49, 'admin.IT', '2025-11-26 06:08:55', 'salah', NULL, NULL),
(18, 'daily', 11, 'DAILY-20251126-0047-692689bfaad9e', 47, 'varianarmi.cgk', '2025-11-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', 49, 'admin.IT', '2025-11-26 06:09:04', 'salah', NULL, NULL),
(19, 'daily', 13, 'DAILY-20251126-0047-69269a115c7d6', 47, 'varianarmi.cgk', '2025-10-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 07:11:48', '', NULL, NULL),
(20, 'daily', 14, 'DAILY-20251126-0047-6926a1040ed0e', 47, 'varianarmi.cgk', '2025-10-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 08:47:26', '', NULL, NULL),
(21, 'daily', 15, 'DAILY-PERIOD-20251126-0047-6926b491a4732', 47, 'varianarmi.cgk', '2025-11-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 09:04:52', 'BULK APPROVE', NULL, NULL),
(22, 'daily', 15, 'DAILY-PERIOD-20251126-0047-6926b491a4732', 47, 'varianarmi.cgk', '2025-11-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', 49, 'admin.IT', '2025-11-26 09:51:32', 'se', NULL, NULL),
(23, 'daily', 1, 'DR-20251117070407', 47, 'varianarmi.cgk', '2025-11-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(24, 'daily', 2, 'DR-20251117070459', 47, 'varianarmi.cgk', '2025-11-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(25, 'daily', 3, 'DR-20251117081953', 47, 'varianarmi.cgk', '2025-11-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(26, 'daily', 4, 'DR-20251117082354', 47, 'varianarmi.cgk', '2025-11-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(27, 'daily', 5, 'DR-20251117133711', 47, 'varianarmi.cgk', '2025-11-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(28, 'daily', 6, 'DAILY-20251120-0047-691e75333d7bb', 47, 'varianarmi.cgk', '2025-11-20', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(29, 'daily', 7, 'DAILY-20251120-0047-691ec91eda899', 47, 'varianarmi.cgk', '2025-11-21', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(30, 'daily', 16, 'DAILY-20251111-0047-6926bfc12e90e', 47, 'varianarmi.cgk', '2025-11-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(31, 'daily', 17, 'DAILY-20251112-0047-6926bfc12fc5e', 47, 'varianarmi.cgk', '2025-11-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(32, 'daily', 18, 'DAILY-20251115-0047-6926bfc130eb7', 47, 'varianarmi.cgk', '2025-11-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(33, 'daily', 19, 'DAILY-20251118-0047-6926bfc132701', 47, 'varianarmi.cgk', '2025-11-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(34, 'daily', 20, 'DAILY-20251122-0047-6926bfc133c68', 47, 'varianarmi.cgk', '2025-11-22', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(35, 'daily', 21, 'DAILY-20251123-0047-6926bfc1340c5', 47, 'varianarmi.cgk', '2025-11-23', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(36, 'daily', 22, 'DAILY-20251124-0047-6926bfc1343ea', 47, 'varianarmi.cgk', '2025-11-24', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(37, 'daily', 23, 'DAILY-20251125-0047-6926bfc134624', 47, 'varianarmi.cgk', '2025-11-25', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(38, 'daily', 24, 'DAILY-20251126-0047-6926bfc134857', 47, 'varianarmi.cgk', '2025-11-26', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(39, 'daily', 25, 'DAILY-20251127-0047-6926bfc134a8f', 47, 'varianarmi.cgk', '2025-11-27', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(40, 'daily', 26, 'DAILY-20251128-0047-6926bfc134cba', 47, 'varianarmi.cgk', '2025-11-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(41, 'daily', 27, 'DAILY-20251129-0047-6926bfc134ee4', 47, 'varianarmi.cgk', '2025-11-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(42, 'daily', 28, 'DAILY-20251130-0047-6926bfc13511a', 47, 'varianarmi.cgk', '2025-11-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(43, 'daily', 29, 'DAILY-20251201-0047-6926bfc1353e8', 47, 'varianarmi.cgk', '2025-12-01', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(44, 'daily', 30, 'DAILY-20251202-0047-6926bfc13563f', 47, 'varianarmi.cgk', '2025-12-02', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(45, 'daily', 31, 'DAILY-20251203-0047-6926bfc1358c2', 47, 'varianarmi.cgk', '2025-12-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(46, 'daily', 32, 'DAILY-20251204-0047-6926bfc13619c', 47, 'varianarmi.cgk', '2025-12-04', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(47, 'daily', 33, 'DAILY-20251205-0047-6926bfc13646f', 47, 'varianarmi.cgk', '2025-12-05', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(48, 'daily', 34, 'DAILY-20251206-0047-6926bfc1366ac', 47, 'varianarmi.cgk', '2025-12-06', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(49, 'daily', 35, 'DAILY-20251207-0047-6926bfc1368e8', 47, 'varianarmi.cgk', '2025-12-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(50, 'daily', 36, 'DAILY-20251208-0047-6926bfc136b57', 47, 'varianarmi.cgk', '2025-12-08', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(51, 'daily', 37, 'DAILY-20251209-0047-6926bfc136dbb', 47, 'varianarmi.cgk', '2025-12-09', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(52, 'daily', 38, 'DAILY-20251210-0047-6926bfc1387c9', 47, 'varianarmi.cgk', '2025-12-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:30:15', '', NULL, NULL),
(53, 'daily', 1, 'DR-20251117070407', 47, 'varianarmi.cgk', '2025-11-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(54, 'daily', 2, 'DR-20251117070459', 47, 'varianarmi.cgk', '2025-11-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(55, 'daily', 3, 'DR-20251117081953', 47, 'varianarmi.cgk', '2025-11-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(56, 'daily', 4, 'DR-20251117082354', 47, 'varianarmi.cgk', '2025-11-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(57, 'daily', 5, 'DR-20251117133711', 47, 'varianarmi.cgk', '2025-11-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(58, 'daily', 6, 'DAILY-20251120-0047-691e75333d7bb', 47, 'varianarmi.cgk', '2025-11-20', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(59, 'daily', 7, 'DAILY-20251120-0047-691ec91eda899', 47, 'varianarmi.cgk', '2025-11-21', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(60, 'daily', 16, 'DAILY-20251111-0047-6926bfc12e90e', 47, 'varianarmi.cgk', '2025-11-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(61, 'daily', 17, 'DAILY-20251112-0047-6926bfc12fc5e', 47, 'varianarmi.cgk', '2025-11-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(62, 'daily', 18, 'DAILY-20251115-0047-6926bfc130eb7', 47, 'varianarmi.cgk', '2025-11-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(63, 'daily', 19, 'DAILY-20251118-0047-6926bfc132701', 47, 'varianarmi.cgk', '2025-11-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(64, 'daily', 20, 'DAILY-20251122-0047-6926bfc133c68', 47, 'varianarmi.cgk', '2025-11-22', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(65, 'daily', 21, 'DAILY-20251123-0047-6926bfc1340c5', 47, 'varianarmi.cgk', '2025-11-23', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(66, 'daily', 22, 'DAILY-20251124-0047-6926bfc1343ea', 47, 'varianarmi.cgk', '2025-11-24', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(67, 'daily', 23, 'DAILY-20251125-0047-6926bfc134624', 47, 'varianarmi.cgk', '2025-11-25', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(68, 'daily', 24, 'DAILY-20251126-0047-6926bfc134857', 47, 'varianarmi.cgk', '2025-11-26', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(69, 'daily', 25, 'DAILY-20251127-0047-6926bfc134a8f', 47, 'varianarmi.cgk', '2025-11-27', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(70, 'daily', 26, 'DAILY-20251128-0047-6926bfc134cba', 47, 'varianarmi.cgk', '2025-11-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(71, 'daily', 27, 'DAILY-20251129-0047-6926bfc134ee4', 47, 'varianarmi.cgk', '2025-11-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(72, 'daily', 28, 'DAILY-20251130-0047-6926bfc13511a', 47, 'varianarmi.cgk', '2025-11-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(73, 'daily', 29, 'DAILY-20251201-0047-6926bfc1353e8', 47, 'varianarmi.cgk', '2025-12-01', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(74, 'daily', 30, 'DAILY-20251202-0047-6926bfc13563f', 47, 'varianarmi.cgk', '2025-12-02', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(75, 'daily', 31, 'DAILY-20251203-0047-6926bfc1358c2', 47, 'varianarmi.cgk', '2025-12-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(76, 'daily', 32, 'DAILY-20251204-0047-6926bfc13619c', 47, 'varianarmi.cgk', '2025-12-04', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(77, 'daily', 33, 'DAILY-20251205-0047-6926bfc13646f', 47, 'varianarmi.cgk', '2025-12-05', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(78, 'daily', 34, 'DAILY-20251206-0047-6926bfc1366ac', 47, 'varianarmi.cgk', '2025-12-06', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(79, 'daily', 35, 'DAILY-20251207-0047-6926bfc1368e8', 47, 'varianarmi.cgk', '2025-12-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(80, 'daily', 36, 'DAILY-20251208-0047-6926bfc136b57', 47, 'varianarmi.cgk', '2025-12-08', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(81, 'daily', 37, 'DAILY-20251209-0047-6926bfc136dbb', 47, 'varianarmi.cgk', '2025-12-09', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(82, 'daily', 38, 'DAILY-20251210-0047-6926bfc1387c9', 47, 'varianarmi.cgk', '2025-12-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:35:22', '', NULL, NULL),
(83, 'daily', 1, 'DR-20251117070407', 47, 'varianarmi.cgk', '2025-11-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(84, 'daily', 2, 'DR-20251117070459', 47, 'varianarmi.cgk', '2025-11-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(85, 'daily', 3, 'DR-20251117081953', 47, 'varianarmi.cgk', '2025-11-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(86, 'daily', 4, 'DR-20251117082354', 47, 'varianarmi.cgk', '2025-11-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(87, 'daily', 5, 'DR-20251117133711', 47, 'varianarmi.cgk', '2025-11-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(88, 'daily', 6, 'DAILY-20251120-0047-691e75333d7bb', 47, 'varianarmi.cgk', '2025-11-20', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(89, 'daily', 7, 'DAILY-20251120-0047-691ec91eda899', 47, 'varianarmi.cgk', '2025-11-21', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(90, 'daily', 16, 'DAILY-20251111-0047-6926bfc12e90e', 47, 'varianarmi.cgk', '2025-11-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(91, 'daily', 17, 'DAILY-20251112-0047-6926bfc12fc5e', 47, 'varianarmi.cgk', '2025-11-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(92, 'daily', 18, 'DAILY-20251115-0047-6926bfc130eb7', 47, 'varianarmi.cgk', '2025-11-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(93, 'daily', 19, 'DAILY-20251118-0047-6926bfc132701', 47, 'varianarmi.cgk', '2025-11-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(94, 'daily', 20, 'DAILY-20251122-0047-6926bfc133c68', 47, 'varianarmi.cgk', '2025-11-22', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(95, 'daily', 21, 'DAILY-20251123-0047-6926bfc1340c5', 47, 'varianarmi.cgk', '2025-11-23', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(96, 'daily', 22, 'DAILY-20251124-0047-6926bfc1343ea', 47, 'varianarmi.cgk', '2025-11-24', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(97, 'daily', 23, 'DAILY-20251125-0047-6926bfc134624', 47, 'varianarmi.cgk', '2025-11-25', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(98, 'daily', 24, 'DAILY-20251126-0047-6926bfc134857', 47, 'varianarmi.cgk', '2025-11-26', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(99, 'daily', 25, 'DAILY-20251127-0047-6926bfc134a8f', 47, 'varianarmi.cgk', '2025-11-27', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(100, 'daily', 26, 'DAILY-20251128-0047-6926bfc134cba', 47, 'varianarmi.cgk', '2025-11-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(101, 'daily', 27, 'DAILY-20251129-0047-6926bfc134ee4', 47, 'varianarmi.cgk', '2025-11-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(102, 'daily', 28, 'DAILY-20251130-0047-6926bfc13511a', 47, 'varianarmi.cgk', '2025-11-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(103, 'daily', 29, 'DAILY-20251201-0047-6926bfc1353e8', 47, 'varianarmi.cgk', '2025-12-01', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(104, 'daily', 30, 'DAILY-20251202-0047-6926bfc13563f', 47, 'varianarmi.cgk', '2025-12-02', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(105, 'daily', 31, 'DAILY-20251203-0047-6926bfc1358c2', 47, 'varianarmi.cgk', '2025-12-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(106, 'daily', 32, 'DAILY-20251204-0047-6926bfc13619c', 47, 'varianarmi.cgk', '2025-12-04', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(107, 'daily', 33, 'DAILY-20251205-0047-6926bfc13646f', 47, 'varianarmi.cgk', '2025-12-05', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(108, 'daily', 34, 'DAILY-20251206-0047-6926bfc1366ac', 47, 'varianarmi.cgk', '2025-12-06', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(109, 'daily', 35, 'DAILY-20251207-0047-6926bfc1368e8', 47, 'varianarmi.cgk', '2025-12-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(110, 'daily', 36, 'DAILY-20251208-0047-6926bfc136b57', 47, 'varianarmi.cgk', '2025-12-08', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(111, 'daily', 37, 'DAILY-20251209-0047-6926bfc136dbb', 47, 'varianarmi.cgk', '2025-12-09', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(112, 'daily', 38, 'DAILY-20251210-0047-6926bfc1387c9', 47, 'varianarmi.cgk', '2025-12-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:48:13', '', NULL, NULL),
(113, 'daily', 1, 'DR-20251117070407', 47, 'varianarmi.cgk', '2025-11-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(114, 'daily', 2, 'DR-20251117070459', 47, 'varianarmi.cgk', '2025-11-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(115, 'daily', 3, 'DR-20251117081953', 47, 'varianarmi.cgk', '2025-11-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(116, 'daily', 4, 'DR-20251117082354', 47, 'varianarmi.cgk', '2025-11-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(117, 'daily', 5, 'DR-20251117133711', 47, 'varianarmi.cgk', '2025-11-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(118, 'daily', 6, 'DAILY-20251120-0047-691e75333d7bb', 47, 'varianarmi.cgk', '2025-11-20', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(119, 'daily', 7, 'DAILY-20251120-0047-691ec91eda899', 47, 'varianarmi.cgk', '2025-11-21', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(120, 'daily', 16, 'DAILY-20251111-0047-6926bfc12e90e', 47, 'varianarmi.cgk', '2025-11-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(121, 'daily', 17, 'DAILY-20251112-0047-6926bfc12fc5e', 47, 'varianarmi.cgk', '2025-11-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(122, 'daily', 18, 'DAILY-20251115-0047-6926bfc130eb7', 47, 'varianarmi.cgk', '2025-11-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(123, 'daily', 19, 'DAILY-20251118-0047-6926bfc132701', 47, 'varianarmi.cgk', '2025-11-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(124, 'daily', 20, 'DAILY-20251122-0047-6926bfc133c68', 47, 'varianarmi.cgk', '2025-11-22', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(125, 'daily', 21, 'DAILY-20251123-0047-6926bfc1340c5', 47, 'varianarmi.cgk', '2025-11-23', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(126, 'daily', 22, 'DAILY-20251124-0047-6926bfc1343ea', 47, 'varianarmi.cgk', '2025-11-24', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(127, 'daily', 23, 'DAILY-20251125-0047-6926bfc134624', 47, 'varianarmi.cgk', '2025-11-25', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(128, 'daily', 24, 'DAILY-20251126-0047-6926bfc134857', 47, 'varianarmi.cgk', '2025-11-26', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(129, 'daily', 25, 'DAILY-20251127-0047-6926bfc134a8f', 47, 'varianarmi.cgk', '2025-11-27', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(130, 'daily', 26, 'DAILY-20251128-0047-6926bfc134cba', 47, 'varianarmi.cgk', '2025-11-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(131, 'daily', 27, 'DAILY-20251129-0047-6926bfc134ee4', 47, 'varianarmi.cgk', '2025-11-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(132, 'daily', 28, 'DAILY-20251130-0047-6926bfc13511a', 47, 'varianarmi.cgk', '2025-11-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(133, 'daily', 29, 'DAILY-20251201-0047-6926bfc1353e8', 47, 'varianarmi.cgk', '2025-12-01', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(134, 'daily', 30, 'DAILY-20251202-0047-6926bfc13563f', 47, 'varianarmi.cgk', '2025-12-02', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(135, 'daily', 31, 'DAILY-20251203-0047-6926bfc1358c2', 47, 'varianarmi.cgk', '2025-12-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(136, 'daily', 32, 'DAILY-20251204-0047-6926bfc13619c', 47, 'varianarmi.cgk', '2025-12-04', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(137, 'daily', 33, 'DAILY-20251205-0047-6926bfc13646f', 47, 'varianarmi.cgk', '2025-12-05', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(138, 'daily', 34, 'DAILY-20251206-0047-6926bfc1366ac', 47, 'varianarmi.cgk', '2025-12-06', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(139, 'daily', 35, 'DAILY-20251207-0047-6926bfc1368e8', 47, 'varianarmi.cgk', '2025-12-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(140, 'daily', 36, 'DAILY-20251208-0047-6926bfc136b57', 47, 'varianarmi.cgk', '2025-12-08', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(141, 'daily', 37, 'DAILY-20251209-0047-6926bfc136dbb', 47, 'varianarmi.cgk', '2025-12-09', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(142, 'daily', 38, 'DAILY-20251210-0047-6926bfc1387c9', 47, 'varianarmi.cgk', '2025-12-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:52:13', '', NULL, NULL),
(143, 'daily', 10, 'DAILY-20251126-0047-692682e194338', 47, 'varianarmi.cgk', '2025-11-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(144, 'daily', 13, 'DAILY-20251126-0047-69269a115c7d6', 47, 'varianarmi.cgk', '2025-10-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(145, 'daily', 14, 'DAILY-20251126-0047-6926a1040ed0e', 47, 'varianarmi.cgk', '2025-10-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(146, 'daily', 47, 'DAILY-20251019-0047-6927063a0003b', 47, 'varianarmi.cgk', '2025-10-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(147, 'daily', 48, 'DAILY-20251020-0047-6927063a002de', 47, 'varianarmi.cgk', '2025-10-20', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(148, 'daily', 49, 'DAILY-20251021-0047-6927063a00574', 47, 'varianarmi.cgk', '2025-10-21', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(149, 'daily', 50, 'DAILY-20251022-0047-6927063a00814', 47, 'varianarmi.cgk', '2025-10-22', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(150, 'daily', 51, 'DAILY-20251023-0047-6927063a00ac6', 47, 'varianarmi.cgk', '2025-10-23', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(151, 'daily', 52, 'DAILY-20251024-0047-6927063a00dda', 47, 'varianarmi.cgk', '2025-10-24', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(152, 'daily', 53, 'DAILY-20251025-0047-6927063a011a0', 47, 'varianarmi.cgk', '2025-10-25', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(153, 'daily', 54, 'DAILY-20251026-0047-6927063a03f64', 47, 'varianarmi.cgk', '2025-10-26', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(154, 'daily', 55, 'DAILY-20251027-0047-6927063a04381', 47, 'varianarmi.cgk', '2025-10-27', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(155, 'daily', 56, 'DAILY-20251028-0047-6927063a05894', 47, 'varianarmi.cgk', '2025-10-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(156, 'daily', 57, 'DAILY-20251031-0047-6927063a09965', 47, 'varianarmi.cgk', '2025-10-31', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(157, 'daily', 58, 'DAILY-20251101-0047-6927063a09d5d', 47, 'varianarmi.cgk', '2025-11-01', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(158, 'daily', 59, 'DAILY-20251102-0047-6927063a0a6d5', 47, 'varianarmi.cgk', '2025-11-02', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(159, 'daily', 60, 'DAILY-20251103-0047-6927063a12d79', 47, 'varianarmi.cgk', '2025-11-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(160, 'daily', 61, 'DAILY-20251104-0047-6927063a130a1', 47, 'varianarmi.cgk', '2025-11-04', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(161, 'daily', 62, 'DAILY-20251105-0047-6927063a1339b', 47, 'varianarmi.cgk', '2025-11-05', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(162, 'daily', 63, 'DAILY-20251106-0047-6927063a1368f', 47, 'varianarmi.cgk', '2025-11-06', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(163, 'daily', 64, 'DAILY-20251108-0047-6927063a13d56', 47, 'varianarmi.cgk', '2025-11-08', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(164, 'daily', 65, 'DAILY-20251109-0047-6927063a15523', 47, 'varianarmi.cgk', '2025-11-09', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(165, 'daily', 66, 'DAILY-20251110-0047-6927063a158dc', 47, 'varianarmi.cgk', '2025-11-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(166, 'daily', 39, 'DAILY-20251011-0047-69270639f0856', 47, 'varianarmi.cgk', '2025-10-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(167, 'daily', 40, 'DAILY-20251012-0047-69270639f19bc', 47, 'varianarmi.cgk', '2025-10-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(168, 'daily', 41, 'DAILY-20251013-0047-69270639f1e47', 47, 'varianarmi.cgk', '2025-10-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(169, 'daily', 42, 'DAILY-20251014-0047-69270639f297f', 47, 'varianarmi.cgk', '2025-10-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(170, 'daily', 43, 'DAILY-20251015-0047-69270639f3425', 47, 'varianarmi.cgk', '2025-10-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(171, 'daily', 44, 'DAILY-20251016-0047-69270639f3a84', 47, 'varianarmi.cgk', '2025-10-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(172, 'daily', 45, 'DAILY-20251017-0047-69270639f3d3e', 47, 'varianarmi.cgk', '2025-10-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(173, 'daily', 46, 'DAILY-20251018-0047-69270639f3fdb', 47, 'varianarmi.cgk', '2025-10-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-26 14:59:06', '', NULL, NULL),
(174, 'daily', 13, 'DAILY-20251126-0047-69269a115c7d6', 47, 'varianarmi.cgk', '2025-10-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(175, 'daily', 16, 'DAILY-20251111-0047-6926bfc12e90e', 47, 'varianarmi.cgk', '2025-11-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(176, 'daily', 39, 'DAILY-20251011-0047-69270639f0856', 47, 'varianarmi.cgk', '2025-10-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(177, 'daily', 40, 'DAILY-20251012-0047-69270639f19bc', 47, 'varianarmi.cgk', '2025-10-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(178, 'daily', 41, 'DAILY-20251013-0047-69270639f1e47', 47, 'varianarmi.cgk', '2025-10-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(179, 'daily', 42, 'DAILY-20251014-0047-69270639f297f', 47, 'varianarmi.cgk', '2025-10-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(180, 'daily', 43, 'DAILY-20251015-0047-69270639f3425', 47, 'varianarmi.cgk', '2025-10-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(181, 'daily', 44, 'DAILY-20251016-0047-69270639f3a84', 47, 'varianarmi.cgk', '2025-10-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(182, 'daily', 45, 'DAILY-20251017-0047-69270639f3d3e', 47, 'varianarmi.cgk', '2025-10-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(183, 'daily', 46, 'DAILY-20251018-0047-69270639f3fdb', 47, 'varianarmi.cgk', '2025-10-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(184, 'daily', 47, 'DAILY-20251019-0047-6927063a0003b', 47, 'varianarmi.cgk', '2025-10-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(185, 'daily', 48, 'DAILY-20251020-0047-6927063a002de', 47, 'varianarmi.cgk', '2025-10-20', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(186, 'daily', 49, 'DAILY-20251021-0047-6927063a00574', 47, 'varianarmi.cgk', '2025-10-21', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(187, 'daily', 50, 'DAILY-20251022-0047-6927063a00814', 47, 'varianarmi.cgk', '2025-10-22', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(188, 'daily', 51, 'DAILY-20251023-0047-6927063a00ac6', 47, 'varianarmi.cgk', '2025-10-23', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(189, 'daily', 52, 'DAILY-20251024-0047-6927063a00dda', 47, 'varianarmi.cgk', '2025-10-24', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(190, 'daily', 53, 'DAILY-20251025-0047-6927063a011a0', 47, 'varianarmi.cgk', '2025-10-25', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(191, 'daily', 54, 'DAILY-20251026-0047-6927063a03f64', 47, 'varianarmi.cgk', '2025-10-26', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(192, 'daily', 55, 'DAILY-20251027-0047-6927063a04381', 47, 'varianarmi.cgk', '2025-10-27', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(193, 'daily', 56, 'DAILY-20251028-0047-6927063a05894', 47, 'varianarmi.cgk', '2025-10-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(194, 'daily', 57, 'DAILY-20251031-0047-6927063a09965', 47, 'varianarmi.cgk', '2025-10-31', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(195, 'daily', 58, 'DAILY-20251101-0047-6927063a09d5d', 47, 'varianarmi.cgk', '2025-11-01', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(196, 'daily', 59, 'DAILY-20251102-0047-6927063a0a6d5', 47, 'varianarmi.cgk', '2025-11-02', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(197, 'daily', 60, 'DAILY-20251103-0047-6927063a12d79', 47, 'varianarmi.cgk', '2025-11-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(198, 'daily', 61, 'DAILY-20251104-0047-6927063a130a1', 47, 'varianarmi.cgk', '2025-11-04', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(199, 'daily', 62, 'DAILY-20251105-0047-6927063a1339b', 47, 'varianarmi.cgk', '2025-11-05', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(200, 'daily', 63, 'DAILY-20251106-0047-6927063a1368f', 47, 'varianarmi.cgk', '2025-11-06', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(201, 'daily', 64, 'DAILY-20251108-0047-6927063a13d56', 47, 'varianarmi.cgk', '2025-11-08', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(202, 'daily', 65, 'DAILY-20251109-0047-6927063a15523', 47, 'varianarmi.cgk', '2025-11-09', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(203, 'daily', 66, 'DAILY-20251110-0047-6927063a158dc', 47, 'varianarmi.cgk', '2025-11-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(204, 'daily', 67, 'DAILY-20251010-0047-6927090f832ed', 47, 'varianarmi.cgk', '2025-10-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:13', '', NULL, NULL),
(205, 'daily', 10, 'DAILY-20251126-0047-692682e194338', 47, 'varianarmi.cgk', '2025-11-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:28', '', NULL, NULL),
(206, 'daily', 14, 'DAILY-20251126-0047-6926a1040ed0e', 47, 'varianarmi.cgk', '2025-10-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 07:25:28', '', NULL, NULL),
(207, 'daily', 10, 'DAILY-20251126-0047-692682e194338', 47, 'varianarmi.cgk', '2025-11-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', 49, 'admin.IT', '2025-11-28 07:55:21', '88', NULL, NULL),
(208, 'daily', 13, 'DAILY-20251126-0047-69269a115c7d6', 47, 'varianarmi.cgk', '2025-10-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', 49, 'admin.IT', '2025-11-28 07:55:29', '8', NULL, NULL),
(209, 'daily', 14, 'DAILY-20251126-0047-6926a1040ed0e', 47, 'varianarmi.cgk', '2025-10-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', 49, 'admin.IT', '2025-11-28 07:55:56', '6', NULL, NULL),
(210, 'daily', 39, 'DAILY-20251011-0047-69270639f0856', 47, 'varianarmi.cgk', '2025-10-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', 49, 'admin.IT', '2025-11-28 07:56:06', '6', NULL, NULL),
(211, 'daily', 40, 'DAILY-20251012-0047-69270639f19bc', 47, 'varianarmi.cgk', '2025-10-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', 49, 'admin.IT', '2025-11-28 07:56:14', '6', NULL, NULL),
(212, 'daily', 41, 'DAILY-20251013-0047-69270639f1e47', 47, 'varianarmi.cgk', '2025-10-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(213, 'daily', 42, 'DAILY-20251014-0047-69270639f297f', 47, 'varianarmi.cgk', '2025-10-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(214, 'daily', 43, 'DAILY-20251015-0047-69270639f3425', 47, 'varianarmi.cgk', '2025-10-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(215, 'daily', 44, 'DAILY-20251016-0047-69270639f3a84', 47, 'varianarmi.cgk', '2025-10-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(216, 'daily', 45, 'DAILY-20251017-0047-69270639f3d3e', 47, 'varianarmi.cgk', '2025-10-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(217, 'daily', 46, 'DAILY-20251018-0047-69270639f3fdb', 47, 'varianarmi.cgk', '2025-10-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(218, 'daily', 47, 'DAILY-20251019-0047-6927063a0003b', 47, 'varianarmi.cgk', '2025-10-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(219, 'daily', 48, 'DAILY-20251020-0047-6927063a002de', 47, 'varianarmi.cgk', '2025-10-20', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(220, 'daily', 49, 'DAILY-20251021-0047-6927063a00574', 47, 'varianarmi.cgk', '2025-10-21', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(221, 'daily', 50, 'DAILY-20251022-0047-6927063a00814', 47, 'varianarmi.cgk', '2025-10-22', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(222, 'daily', 51, 'DAILY-20251023-0047-6927063a00ac6', 47, 'varianarmi.cgk', '2025-10-23', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(223, 'daily', 52, 'DAILY-20251024-0047-6927063a00dda', 47, 'varianarmi.cgk', '2025-10-24', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(224, 'daily', 53, 'DAILY-20251025-0047-6927063a011a0', 47, 'varianarmi.cgk', '2025-10-25', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(225, 'daily', 54, 'DAILY-20251026-0047-6927063a03f64', 47, 'varianarmi.cgk', '2025-10-26', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(226, 'daily', 55, 'DAILY-20251027-0047-6927063a04381', 47, 'varianarmi.cgk', '2025-10-27', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(227, 'daily', 56, 'DAILY-20251028-0047-6927063a05894', 47, 'varianarmi.cgk', '2025-10-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(228, 'daily', 57, 'DAILY-20251031-0047-6927063a09965', 47, 'varianarmi.cgk', '2025-10-31', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(229, 'daily', 58, 'DAILY-20251101-0047-6927063a09d5d', 47, 'varianarmi.cgk', '2025-11-01', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(230, 'daily', 59, 'DAILY-20251102-0047-6927063a0a6d5', 47, 'varianarmi.cgk', '2025-11-02', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(231, 'daily', 60, 'DAILY-20251103-0047-6927063a12d79', 47, 'varianarmi.cgk', '2025-11-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(232, 'daily', 61, 'DAILY-20251104-0047-6927063a130a1', 47, 'varianarmi.cgk', '2025-11-04', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(233, 'daily', 62, 'DAILY-20251105-0047-6927063a1339b', 47, 'varianarmi.cgk', '2025-11-05', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(234, 'daily', 63, 'DAILY-20251106-0047-6927063a1368f', 47, 'varianarmi.cgk', '2025-11-06', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(235, 'daily', 64, 'DAILY-20251108-0047-6927063a13d56', 47, 'varianarmi.cgk', '2025-11-08', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(236, 'daily', 65, 'DAILY-20251109-0047-6927063a15523', 47, 'varianarmi.cgk', '2025-11-09', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(237, 'daily', 66, 'DAILY-20251110-0047-6927063a158dc', 47, 'varianarmi.cgk', '2025-11-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(238, 'daily', 68, 'DAILY-20251011-0047-692948566f5c0', 47, 'varianarmi.cgk', '2025-10-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(239, 'daily', 69, 'DAILY-20251012-0047-6929485674a17', 47, 'varianarmi.cgk', '2025-10-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL);
INSERT INTO `daily_verification_logs` (`id`, `report_type`, `report_id`, `report_number`, `admin_id`, `admin_name`, `report_date`, `selected_signers`, `status`, `verified_by`, `verified_by_name`, `verified_at`, `verification_notes`, `export_date`, `exported_by`) VALUES
(240, 'daily', 70, 'DAILY-20251029-0047-6929485678acf', 47, 'varianarmi.cgk', '2025-10-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(241, 'daily', 71, 'DAILY-20251030-0047-6929485678e07', 47, 'varianarmi.cgk', '2025-10-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(242, 'daily', 72, 'DAILY-20251107-0047-692948567a903', 47, 'varianarmi.cgk', '2025-11-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 08:02:14', '', NULL, NULL),
(243, 'daily', 56, 'DAILY-20251028-0047-6927063a05894', 47, 'varianarmi.cgk', '2025-10-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 10:58:23', '', NULL, NULL),
(244, 'daily', 56, 'DAILY-20251028-0047-6927063a05894', 47, 'varianarmi.cgk', '2025-10-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:00:38', '', NULL, NULL),
(245, 'daily', 41, 'DAILY-20251013-0047-69270639f1e47', 47, 'varianarmi.cgk', '2025-10-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(246, 'daily', 42, 'DAILY-20251014-0047-69270639f297f', 47, 'varianarmi.cgk', '2025-10-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(247, 'daily', 43, 'DAILY-20251015-0047-69270639f3425', 47, 'varianarmi.cgk', '2025-10-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(248, 'daily', 44, 'DAILY-20251016-0047-69270639f3a84', 47, 'varianarmi.cgk', '2025-10-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(249, 'daily', 45, 'DAILY-20251017-0047-69270639f3d3e', 47, 'varianarmi.cgk', '2025-10-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(250, 'daily', 46, 'DAILY-20251018-0047-69270639f3fdb', 47, 'varianarmi.cgk', '2025-10-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(251, 'daily', 47, 'DAILY-20251019-0047-6927063a0003b', 47, 'varianarmi.cgk', '2025-10-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(252, 'daily', 48, 'DAILY-20251020-0047-6927063a002de', 47, 'varianarmi.cgk', '2025-10-20', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(253, 'daily', 49, 'DAILY-20251021-0047-6927063a00574', 47, 'varianarmi.cgk', '2025-10-21', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(254, 'daily', 50, 'DAILY-20251022-0047-6927063a00814', 47, 'varianarmi.cgk', '2025-10-22', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(255, 'daily', 51, 'DAILY-20251023-0047-6927063a00ac6', 47, 'varianarmi.cgk', '2025-10-23', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(256, 'daily', 52, 'DAILY-20251024-0047-6927063a00dda', 47, 'varianarmi.cgk', '2025-10-24', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(257, 'daily', 53, 'DAILY-20251025-0047-6927063a011a0', 47, 'varianarmi.cgk', '2025-10-25', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(258, 'daily', 54, 'DAILY-20251026-0047-6927063a03f64', 47, 'varianarmi.cgk', '2025-10-26', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(259, 'daily', 55, 'DAILY-20251027-0047-6927063a04381', 47, 'varianarmi.cgk', '2025-10-27', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(260, 'daily', 57, 'DAILY-20251031-0047-6927063a09965', 47, 'varianarmi.cgk', '2025-10-31', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(261, 'daily', 58, 'DAILY-20251101-0047-6927063a09d5d', 47, 'varianarmi.cgk', '2025-11-01', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(262, 'daily', 59, 'DAILY-20251102-0047-6927063a0a6d5', 47, 'varianarmi.cgk', '2025-11-02', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(263, 'daily', 60, 'DAILY-20251103-0047-6927063a12d79', 47, 'varianarmi.cgk', '2025-11-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(264, 'daily', 61, 'DAILY-20251104-0047-6927063a130a1', 47, 'varianarmi.cgk', '2025-11-04', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(265, 'daily', 62, 'DAILY-20251105-0047-6927063a1339b', 47, 'varianarmi.cgk', '2025-11-05', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(266, 'daily', 63, 'DAILY-20251106-0047-6927063a1368f', 47, 'varianarmi.cgk', '2025-11-06', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(267, 'daily', 64, 'DAILY-20251108-0047-6927063a13d56', 47, 'varianarmi.cgk', '2025-11-08', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(268, 'daily', 65, 'DAILY-20251109-0047-6927063a15523', 47, 'varianarmi.cgk', '2025-11-09', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(269, 'daily', 66, 'DAILY-20251110-0047-6927063a158dc', 47, 'varianarmi.cgk', '2025-11-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(270, 'daily', 68, 'DAILY-20251011-0047-692948566f5c0', 47, 'varianarmi.cgk', '2025-10-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(271, 'daily', 69, 'DAILY-20251012-0047-6929485674a17', 47, 'varianarmi.cgk', '2025-10-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(272, 'daily', 70, 'DAILY-20251029-0047-6929485678acf', 47, 'varianarmi.cgk', '2025-10-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(273, 'daily', 71, 'DAILY-20251030-0047-6929485678e07', 47, 'varianarmi.cgk', '2025-10-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(274, 'daily', 72, 'DAILY-20251107-0047-692948567a903', 47, 'varianarmi.cgk', '2025-11-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2025-11-28 11:45:41', '', NULL, NULL),
(275, 'daily', 9, 'DAILY-20251124-0047-6923adb8db228', 47, 'varianarmi.cgk', '2026-01-09', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(276, 'daily', 73, 'DAILY-20251211-0047-69940df7719fa', 47, 'varianarmi.cgk', '2025-12-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(277, 'daily', 74, 'DAILY-20251212-0047-69940df7720a4', 47, 'varianarmi.cgk', '2025-12-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(278, 'daily', 75, 'DAILY-20251213-0047-69940df77238c', 47, 'varianarmi.cgk', '2025-12-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(279, 'daily', 76, 'DAILY-20251214-0047-69940df77271e', 47, 'varianarmi.cgk', '2025-12-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(280, 'daily', 77, 'DAILY-20251215-0047-69940df7729ff', 47, 'varianarmi.cgk', '2025-12-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(281, 'daily', 78, 'DAILY-20251216-0047-69940df7742cf', 47, 'varianarmi.cgk', '2025-12-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(282, 'daily', 79, 'DAILY-20251217-0047-69940df777283', 47, 'varianarmi.cgk', '2025-12-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(283, 'daily', 80, 'DAILY-20251218-0047-69940df777607', 47, 'varianarmi.cgk', '2025-12-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(284, 'daily', 81, 'DAILY-20251219-0047-69940df7778e3', 47, 'varianarmi.cgk', '2025-12-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(285, 'daily', 82, 'DAILY-20251220-0047-69940df777bc2', 47, 'varianarmi.cgk', '2025-12-20', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(286, 'daily', 83, 'DAILY-20251221-0047-69940df7786c8', 47, 'varianarmi.cgk', '2025-12-21', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(287, 'daily', 84, 'DAILY-20251222-0047-69940df779506', 47, 'varianarmi.cgk', '2025-12-22', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(288, 'daily', 85, 'DAILY-20251223-0047-69940df77a16b', 47, 'varianarmi.cgk', '2025-12-23', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(289, 'daily', 86, 'DAILY-20251224-0047-69940df77a5f4', 47, 'varianarmi.cgk', '2025-12-24', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(290, 'daily', 87, 'DAILY-20251225-0047-69940df77aa03', 47, 'varianarmi.cgk', '2025-12-25', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(291, 'daily', 88, 'DAILY-20251226-0047-69940df77ada0', 47, 'varianarmi.cgk', '2025-12-26', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(292, 'daily', 89, 'DAILY-20251227-0047-69940df77b08d', 47, 'varianarmi.cgk', '2025-12-27', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(293, 'daily', 90, 'DAILY-20251228-0047-69940df77b326', 47, 'varianarmi.cgk', '2025-12-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(294, 'daily', 91, 'DAILY-20251229-0047-69940df77b5b8', 47, 'varianarmi.cgk', '2025-12-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(295, 'daily', 92, 'DAILY-20251230-0047-69940df77b845', 47, 'varianarmi.cgk', '2025-12-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(296, 'daily', 93, 'DAILY-20251231-0047-69940df77badb', 47, 'varianarmi.cgk', '2025-12-31', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(297, 'daily', 94, 'DAILY-20260101-0047-69940df77bd78', 47, 'varianarmi.cgk', '2026-01-01', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(298, 'daily', 95, 'DAILY-20260102-0047-69940df77c00d', 47, 'varianarmi.cgk', '2026-01-02', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(299, 'daily', 96, 'DAILY-20260103-0047-69940df77c2a3', 47, 'varianarmi.cgk', '2026-01-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(300, 'daily', 97, 'DAILY-20260104-0047-69940df77c53b', 47, 'varianarmi.cgk', '2026-01-04', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(301, 'daily', 98, 'DAILY-20260105-0047-69940df77c7d0', 47, 'varianarmi.cgk', '2026-01-05', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(302, 'daily', 99, 'DAILY-20260106-0047-69940df77ca6a', 47, 'varianarmi.cgk', '2026-01-06', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(303, 'daily', 100, 'DAILY-20260107-0047-69940df77cd29', 47, 'varianarmi.cgk', '2026-01-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(304, 'daily', 101, 'DAILY-20260108-0047-69940df77cfd8', 47, 'varianarmi.cgk', '2026-01-08', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(305, 'daily', 102, 'DAILY-20260110-0047-69940df77fa5d', 47, 'varianarmi.cgk', '2026-01-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(306, 'daily', 103, 'DAILY-20260111-0047-69940df780ede', 47, 'varianarmi.cgk', '2026-01-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(307, 'daily', 104, 'DAILY-20260112-0047-69940df781311', 47, 'varianarmi.cgk', '2026-01-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(308, 'daily', 105, 'DAILY-20260113-0047-69940df781837', 47, 'varianarmi.cgk', '2026-01-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(309, 'daily', 106, 'DAILY-20260114-0047-69940df781c41', 47, 'varianarmi.cgk', '2026-01-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(310, 'daily', 107, 'DAILY-20260115-0047-69940df782032', 47, 'varianarmi.cgk', '2026-01-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(311, 'daily', 108, 'DAILY-20260116-0047-69940df782394', 47, 'varianarmi.cgk', '2026-01-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(312, 'daily', 109, 'DAILY-20260117-0047-69940df782fcf', 47, 'varianarmi.cgk', '2026-01-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(313, 'daily', 110, 'DAILY-20260118-0047-69940df7833cc', 47, 'varianarmi.cgk', '2026-01-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(314, 'daily', 111, 'DAILY-20260119-0047-69940df78372f', 47, 'varianarmi.cgk', '2026-01-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(315, 'daily', 112, 'DAILY-20260120-0047-69940df783a78', 47, 'varianarmi.cgk', '2026-01-20', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(316, 'daily', 113, 'DAILY-20260121-0047-69940df783d89', 47, 'varianarmi.cgk', '2026-01-21', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(317, 'daily', 114, 'DAILY-20260122-0047-69940df7840b3', 47, 'varianarmi.cgk', '2026-01-22', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(318, 'daily', 115, 'DAILY-20260123-0047-69940df7843eb', 47, 'varianarmi.cgk', '2026-01-23', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(319, 'daily', 116, 'DAILY-20260124-0047-69940df78473b', 47, 'varianarmi.cgk', '2026-01-24', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(320, 'daily', 117, 'DAILY-20260125-0047-69940df784a6f', 47, 'varianarmi.cgk', '2026-01-25', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(321, 'daily', 118, 'DAILY-20260126-0047-69940df784ded', 47, 'varianarmi.cgk', '2026-01-26', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(322, 'daily', 119, 'DAILY-20260127-0047-69940df785171', 47, 'varianarmi.cgk', '2026-01-27', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(323, 'daily', 120, 'DAILY-20260128-0047-69940df785592', 47, 'varianarmi.cgk', '2026-01-28', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(324, 'daily', 121, 'DAILY-20260129-0047-69940df785a36', 47, 'varianarmi.cgk', '2026-01-29', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(325, 'daily', 122, 'DAILY-20260130-0047-69940df785e35', 47, 'varianarmi.cgk', '2026-01-30', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(326, 'daily', 123, 'DAILY-20260131-0047-69940df78619a', 47, 'varianarmi.cgk', '2026-01-31', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(327, 'daily', 124, 'DAILY-20260201-0047-69940df7865b9', 47, 'varianarmi.cgk', '2026-02-01', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(328, 'daily', 125, 'DAILY-20260202-0047-69940df786962', 47, 'varianarmi.cgk', '2026-02-02', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(329, 'daily', 126, 'DAILY-20260203-0047-69940df786c9d', 47, 'varianarmi.cgk', '2026-02-03', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(330, 'daily', 127, 'DAILY-20260204-0047-69940df786fec', 47, 'varianarmi.cgk', '2026-02-04', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(331, 'daily', 128, 'DAILY-20260205-0047-69940df7872d1', 47, 'varianarmi.cgk', '2026-02-05', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(332, 'daily', 129, 'DAILY-20260206-0047-69940df7875ab', 47, 'varianarmi.cgk', '2026-02-06', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(333, 'daily', 130, 'DAILY-20260207-0047-69940df787882', 47, 'varianarmi.cgk', '2026-02-07', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(334, 'daily', 131, 'DAILY-20260208-0047-69940df787b73', 47, 'varianarmi.cgk', '2026-02-08', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(335, 'daily', 132, 'DAILY-20260209-0047-69940df787e4f', 47, 'varianarmi.cgk', '2026-02-09', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(336, 'daily', 133, 'DAILY-20260210-0047-69940df78812c', 47, 'varianarmi.cgk', '2026-02-10', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(337, 'daily', 134, 'DAILY-20260211-0047-69940df78845a', 47, 'varianarmi.cgk', '2026-02-11', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(338, 'daily', 135, 'DAILY-20260212-0047-69940df788812', 47, 'varianarmi.cgk', '2026-02-12', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(339, 'daily', 136, 'DAILY-20260213-0047-69940df788b92', 47, 'varianarmi.cgk', '2026-02-13', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(340, 'daily', 137, 'DAILY-20260214-0047-69940df78b692', 47, 'varianarmi.cgk', '2026-02-14', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(341, 'daily', 138, 'DAILY-20260215-0047-69940df78bcdf', 47, 'varianarmi.cgk', '2026-02-15', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(342, 'daily', 139, 'DAILY-20260216-0047-69940df78c154', 47, 'varianarmi.cgk', '2026-02-16', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(343, 'daily', 140, 'DAILY-20260217-0047-69940df78c6e0', 47, 'varianarmi.cgk', '2026-02-17', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(344, 'daily', 141, 'DAILY-20260218-0047-69940df78cb83', 47, 'varianarmi.cgk', '2026-02-18', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:43:40', '', NULL, NULL),
(345, 'daily', 142, 'DAILY-20260219-0047-69940f0e76519', 47, 'varianarmi.cgk', '2026-02-19', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, 'admin.IT', '2026-02-17 07:48:11', 'good', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `inks`
--

CREATE TABLE `inks` (
  `id` int(11) NOT NULL,
  `printer_type` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) NOT NULL DEFAULT 0,
  `price` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `inks`
--

INSERT INTO `inks` (`id`, `printer_type`, `name`, `serial_number`, `stock`, `min_stock`, `price`) VALUES
(1, 'PRINTER COLOR A3', 'A3 Black Toner Cartridge', 'W9150MC', 7, 3, '890000.00'),
(2, 'PRINTER COLOR A3', 'A3 Cyan Toner Cartridge', 'W9151MC', 10, 3, '2400000.00'),
(4, 'PRINTER COLOR A3', 'A3 Magenta Toner Cartridge', 'W9153MC', 14, 3, '2400000.00'),
(5, 'PRINTER A4 HIGH SPEED', 'BLACK TONER CARTRIDGE', 'W9250MC', 7, 8, '2500000.00'),
(6, 'PRINTER A4 HIGH SPEED', 'CYAN TONER CARTRIDGE', 'W9251MC', 8, 5, '4000000.00'),
(7, 'PRINTER A4 HIGH SPEED', 'YELLOW TONER CARTRIDGE', 'W9252MC', 3, 5, '4000000.00'),
(9, 'PRINTER A4 LOW SPEED', 'A4 Black Ink Cartridge', 'W9090MC', 0, 5, '1800000.00'),
(11, 'PRINTER A4 LOW SPEED', 'A4 Cyan Ink Cartridge', 'W9091MC', 1, 5, '2500000.00'),
(12, 'PRINTER A4 LOW SPEED', 'A4 Yellow Ink Cartridge', 'W9092MC', 7, 5, '2500000.00'),
(13, 'PRINTER A4 LOW SPEED', 'A4 Magenta Ink Cartridge', 'W9093MC', 4, 5, '2500000.00'),
(14, 'PRINTER DOTMATRIX', 'Ribbon Cartridge Epson', 'LQ-2190', 11, 5, '155000.00'),
(21, 'PRINTER A4 HIGH SPEED', 'MAGENTA TONER CARTRIDGE', '4r4r34r3', 20, 20, '4000000.00'),
(23, 'PRINTER COLOR A3', 'A3 YELLOW TONER CARTRIDGE', 'W9153MCC', 19, 15, '2400000.00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `inks_backup`
--

CREATE TABLE `inks_backup` (
  `id` int(11) NOT NULL DEFAULT 0,
  `printer_id` int(11) DEFAULT NULL,
  `name` varchar(100) CHARACTER SET utf8 NOT NULL,
  `serial_number` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) NOT NULL DEFAULT 0,
  `price` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `inks_backup`
--

INSERT INTO `inks_backup` (`id`, `printer_id`, `name`, `serial_number`, `stock`, `min_stock`, `price`) VALUES
(1, 9, 'A3 Black Toner Cartridge', 'W9150MC', 8, 3, '890000.00'),
(2, 9, 'A3 Cyan Toner Cartridge', 'W9151MC', 2, 3, '2400000.00'),
(3, 9, 'A3 Yellow Toner Cartridge', 'W9152MC', 5, 3, '2400000.00'),
(4, 9, 'A3 Magenta Toner Cartridge', 'W9153MC', 6, 3, '2400000.00'),
(5, 1, 'A4 Black Ink Cartridge', 'W9250MC', 19, 5, '2500000.00'),
(6, 1, 'A4 Cyan Ink Cartridge', 'W9251MC', 7, 5, '4000000.00'),
(7, 1, 'A4 Yellow Ink Cartridge', 'W9252MC', 10, 5, '4000000.00'),
(8, 1, 'A4 Magenta Ink Cartridge', 'W9253MC', 12, 5, '4000000.00'),
(9, 8, 'A4 Black Ink Cartridge', 'W9090MC', 15, 5, '1800000.00'),
(11, 8, 'A4 Cyan Ink Cartridge', 'W9091MC', 10, 5, '2500000.00'),
(12, 8, 'A4 Yellow Ink Cartridge', 'W9092MC', 0, 5, '2500000.00'),
(13, 8, 'A4 Magenta Ink Cartridge', 'W9093MC', 3, 5, '2500000.00'),
(14, 86, 'Ribbon Cartridge Epson', 'LQ-2190', 4, 5, '155000.00'),
(1, 9, 'A3 Black Toner Cartridge', 'W9150MC', 8, 3, '890000.00'),
(2, 9, 'A3 Cyan Toner Cartridge', 'W9151MC', 2, 3, '2400000.00'),
(3, 9, 'A3 Yellow Toner Cartridge', 'W9152MC', 5, 3, '2400000.00'),
(4, 9, 'A3 Magenta Toner Cartridge', 'W9153MC', 6, 3, '2400000.00'),
(5, 1, 'A4 Black Ink Cartridge', 'W9250MC', 19, 5, '2500000.00'),
(6, 1, 'A4 Cyan Ink Cartridge', 'W9251MC', 7, 5, '4000000.00'),
(7, 1, 'A4 Yellow Ink Cartridge', 'W9252MC', 10, 5, '4000000.00'),
(8, 1, 'A4 Magenta Ink Cartridge', 'W9253MC', 12, 5, '4000000.00'),
(9, 8, 'A4 Black Ink Cartridge', 'W9090MC', 15, 5, '1800000.00'),
(11, 8, 'A4 Cyan Ink Cartridge', 'W9091MC', 10, 5, '2500000.00'),
(12, 8, 'A4 Yellow Ink Cartridge', 'W9092MC', 0, 5, '2500000.00'),
(13, 8, 'A4 Magenta Ink Cartridge', 'W9093MC', 3, 5, '2500000.00'),
(14, 86, 'Ribbon Cartridge Epson', 'LQ-2190', 4, 5, '155000.00'),
(1, 9, 'A3 Black Toner Cartridge', 'W9150MC', 8, 3, '890000.00'),
(2, 9, 'A3 Cyan Toner Cartridge', 'W9151MC', 2, 3, '2400000.00'),
(3, 9, 'A3 Yellow Toner Cartridge', 'W9152MC', 5, 3, '2400000.00'),
(4, 9, 'A3 Magenta Toner Cartridge', 'W9153MC', 6, 3, '2400000.00'),
(5, 1, 'A4 Black Ink Cartridge', 'W9250MC', 19, 5, '2500000.00'),
(6, 1, 'A4 Cyan Ink Cartridge', 'W9251MC', 7, 5, '4000000.00'),
(7, 1, 'A4 Yellow Ink Cartridge', 'W9252MC', 10, 5, '4000000.00'),
(8, 1, 'A4 Magenta Ink Cartridge', 'W9253MC', 12, 5, '4000000.00'),
(9, 8, 'A4 Black Ink Cartridge', 'W9090MC', 15, 5, '1800000.00'),
(11, 8, 'A4 Cyan Ink Cartridge', 'W9091MC', 10, 5, '2500000.00'),
(12, 8, 'A4 Yellow Ink Cartridge', 'W9092MC', 0, 5, '2500000.00'),
(13, 8, 'A4 Magenta Ink Cartridge', 'W9093MC', 3, 5, '2500000.00'),
(14, 86, 'Ribbon Cartridge Epson', 'LQ-2190', 4, 5, '155000.00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `inks_old`
--

CREATE TABLE `inks_old` (
  `id` int(11) NOT NULL,
  `printer_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) NOT NULL DEFAULT 0,
  `price` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `inks_old`
--

INSERT INTO `inks_old` (`id`, `printer_id`, `name`, `serial_number`, `stock`, `min_stock`, `price`) VALUES
(1, 9, 'A3 Black Toner Cartridge', 'W9150MC', 8, 3, '890000.00'),
(2, 9, 'A3 Cyan Toner Cartridge', 'W9151MC', 2, 3, '2400000.00'),
(3, 9, 'A3 Yellow Toner Cartridge', 'W9152MC', 5, 3, '2400000.00'),
(4, 9, 'A3 Magenta Toner Cartridge', 'W9153MC', 6, 3, '2400000.00'),
(5, 1, 'A4 Black Ink Cartridge', 'W9250MC', 19, 5, '2500000.00'),
(6, 1, 'A4 Cyan Ink Cartridge', 'W9251MC', 7, 5, '4000000.00'),
(7, 1, 'A4 Yellow Ink Cartridge', 'W9252MC', 10, 5, '4000000.00'),
(8, 1, 'A4 Magenta Ink Cartridge', 'W9253MC', 12, 5, '4000000.00'),
(9, 8, 'A4 Black Ink Cartridge', 'W9090MC', 15, 5, '1800000.00'),
(11, 8, 'A4 Cyan Ink Cartridge', 'W9091MC', 10, 5, '2500000.00'),
(12, 8, 'A4 Yellow Ink Cartridge', 'W9092MC', 0, 5, '2500000.00'),
(13, 8, 'A4 Magenta Ink Cartridge', 'W9093MC', 3, 5, '2500000.00'),
(14, 86, 'Ribbon Cartridge Epson', 'LQ-2190', 4, 5, '155000.00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ink_history`
--

CREATE TABLE `ink_history` (
  `id` int(11) NOT NULL,
  `ink_id` int(11) NOT NULL,
  `toner_name` varchar(100) NOT NULL,
  `type` enum('in','out','adjustment') NOT NULL DEFAULT 'in',
  `quantity` int(11) NOT NULL,
  `stock_before` int(11) NOT NULL DEFAULT 0,
  `stock_after` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `monthly_reports`
--

CREATE TABLE `monthly_reports` (
  `id` int(11) NOT NULL,
  `report_number` varchar(50) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(100) DEFAULT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `export_date` datetime NOT NULL,
  `rental_data` text DEFAULT NULL,
  `selected_signers` text DEFAULT NULL,
  `status` enum('pending','verified','rejected') DEFAULT 'pending',
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `verification_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `rental_data_editable` text DEFAULT NULL COMMENT 'Data rental yang bisa diedit admin',
  `printer_count_used` int(11) DEFAULT NULL COMMENT 'Jumlah printer yang digunakan (custom)',
  `submitted_at` datetime DEFAULT NULL COMMENT 'Waktu submit untuk verifikasi'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `monthly_reports`
--

INSERT INTO `monthly_reports` (`id`, `report_number`, `admin_id`, `admin_name`, `from_date`, `to_date`, `export_date`, `rental_data`, `selected_signers`, `status`, `verified_by`, `verified_at`, `verification_notes`, `created_at`, `updated_at`, `rental_data_editable`, `printer_count_used`, `submitted_at`) VALUES
(50, 'MR-20251125133916', 47, 'varianarmi.cgk', '2025-09-11', '2025-10-10', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"15\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Sewa Printer DOTMATRIX\",\"harga_printer\":\"400000.00\",\"printer_count\":1,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMTARIX \",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, '2025-11-25 13:39:54', '', '2025-11-25 12:39:16', '2025-11-25 12:39:54', NULL, 96, '2025-11-25 13:39:16'),
(51, 'MR-20251126061117', 47, 'varianarmi.cgk', '2025-10-11', '2025-11-10', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":20,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":55,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, '2025-11-26 06:11:54', '', '2025-11-26 05:11:17', '2025-11-26 05:11:54', NULL, 92, '2025-11-26 06:11:17'),
(52, 'MR-20251128073746', 47, 'varianarmi.cgk', '2025-10-10', '2025-11-11', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, '2025-11-28 07:38:49', '', '2025-11-28 06:37:46', '2025-11-28 06:38:49', NULL, 95, '2025-11-28 07:37:46'),
(53, 'MR-20251128080451', 47, 'varianarmi.cgk', '2025-10-11', '2025-11-30', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'rejected', 49, '2025-11-28 08:06:51', 'salah', '2025-11-28 07:04:51', '2025-11-28 07:06:51', NULL, 95, '2025-11-28 08:04:51'),
(54, 'MR-20251128080611', 47, 'varianarmi.cgk', '2025-11-11', '2025-11-30', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, '2025-11-28 08:06:59', 'oik', '2025-11-28 07:06:11', '2025-11-28 07:06:59', NULL, 95, '2025-11-28 08:06:11'),
(55, 'MR-20251128081114', 47, 'varianarmi.cgk', '2025-10-01', '2025-10-31', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, '2025-11-28 08:11:41', '', '2025-11-28 07:11:14', '2025-11-28 07:11:41', NULL, 95, '2025-11-28 08:11:14'),
(56, 'MR-20251128091448', 47, 'varianarmi.cgk', '2025-11-06', '2025-11-20', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', '{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}', 'verified', 49, '2025-11-28 11:00:48', '', '2025-11-28 08:14:48', '2025-11-28 10:00:48', NULL, 95, '2025-11-28 09:14:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `monthly_reports_backup_20251122`
--

CREATE TABLE `monthly_reports_backup_20251122` (
  `id` int(11) NOT NULL DEFAULT 0,
  `report_number` varchar(50) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(100) DEFAULT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `export_date` datetime NOT NULL,
  `rental_data` text DEFAULT NULL,
  `selected_signers` text DEFAULT NULL,
  `status` enum('pending','verified','rejected') DEFAULT 'pending',
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `verification_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `rental_data_editable` text DEFAULT NULL COMMENT 'Data rental yang bisa diedit admin',
  `printer_count_used` int(11) DEFAULT NULL COMMENT 'Jumlah printer yang digunakan (custom)',
  `submitted_at` datetime DEFAULT NULL COMMENT 'Waktu submit untuk verifikasi'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `monthly_reports_backup_20251122`
--

INSERT INTO `monthly_reports_backup_20251122` (`id`, `report_number`, `admin_id`, `admin_name`, `from_date`, `to_date`, `export_date`, `rental_data`, `selected_signers`, `status`, `verified_by`, `verified_at`, `verification_notes`, `created_at`, `updated_at`, `rental_data_editable`, `printer_count_used`, `submitted_at`) VALUES
(16, 'MR-20251111144918', 47, 'varianarmi.cgk', '2025-11-11', '2025-11-11', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"15\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"6\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"11\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"14\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"},{\"id\":\"13\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"1\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"},{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"13\",\"printer_type\":\"A4 HIGH Low\",\"harga_printer\":\"100000.00\",\"printer_count\":\"4\",\"is_active\":\"1\"},{\"id\":\"12\",\"printer_type\":\"armi 123\",\"harga_printer\":\"3000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"},{\"id\":\"11\",\"printer_type\":\"armi 12356\",\"harga_printer\":\"2000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"}]}', NULL, 'verified', 49, '2025-11-11 14:49:39', '', '2025-11-11 13:49:18', '2025-11-11 13:49:39', NULL, 8, '2025-11-11 14:49:18'),
(26, 'MR-20251114092224', 47, 'varianarmi.cgk', '2025-11-11', '2025-11-19', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"13\",\"printer_type\":\"A4 HIGH Low\",\"harga_printer\":\"100000.00\",\"printer_count\":\"4\",\"is_active\":\"1\"},{\"id\":\"12\",\"printer_type\":\"armi 123\",\"harga_printer\":\"3000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"},{\"id\":\"11\",\"printer_type\":\"armi 12356\",\"harga_printer\":\"2000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"\",\"organik1\":\"\",\"organik2\":\"\"}}', NULL, 'pending', NULL, NULL, NULL, '2025-11-14 08:22:24', '2025-11-14 08:22:24', NULL, 8, '2025-11-14 09:22:24'),
(37, 'MR-20251122043133', 47, 'varianarmi.cgk', '2025-11-11', '2025-12-10', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"13\",\"printer_type\":\"A4 HIGH Low\",\"harga_printer\":\"100000.00\",\"printer_count\":4,\"is_active\":\"1\"},{\"id\":\"12\",\"printer_type\":\"armi 123\",\"harga_printer\":\"3000000.00\",\"printer_count\":2,\"is_active\":\"1\"},{\"id\":\"11\",\"printer_type\":\"armi 12356\",\"harga_printer\":\"2000000.00\",\"printer_count\":2,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"8\",\"organik1\":\"10\",\"organik2\":\"9\"}}', '{\"vendor\":\"8\",\"organik1\":\"10\",\"organik2\":\"9\"}', 'verified', 49, '2025-11-22 04:31:58', '', '2025-11-22 03:31:33', '2025-11-22 03:31:58', NULL, 8, '2025-11-22 04:31:33'),
(16, 'MR-20251111144918', 47, 'varianarmi.cgk', '2025-11-11', '2025-11-11', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"15\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"6\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"11\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"14\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"},{\"id\":\"13\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"1\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"},{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"13\",\"printer_type\":\"A4 HIGH Low\",\"harga_printer\":\"100000.00\",\"printer_count\":\"4\",\"is_active\":\"1\"},{\"id\":\"12\",\"printer_type\":\"armi 123\",\"harga_printer\":\"3000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"},{\"id\":\"11\",\"printer_type\":\"armi 12356\",\"harga_printer\":\"2000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"}]}', NULL, 'verified', 49, '2025-11-11 14:49:39', '', '2025-11-11 13:49:18', '2025-11-11 13:49:39', NULL, 8, '2025-11-11 14:49:18'),
(26, 'MR-20251114092224', 47, 'varianarmi.cgk', '2025-11-11', '2025-11-19', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"13\",\"printer_type\":\"A4 HIGH Low\",\"harga_printer\":\"100000.00\",\"printer_count\":\"4\",\"is_active\":\"1\"},{\"id\":\"12\",\"printer_type\":\"armi 123\",\"harga_printer\":\"3000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"},{\"id\":\"11\",\"printer_type\":\"armi 12356\",\"harga_printer\":\"2000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"\",\"organik1\":\"\",\"organik2\":\"\"}}', NULL, 'pending', NULL, NULL, NULL, '2025-11-14 08:22:24', '2025-11-14 08:22:24', NULL, 8, '2025-11-14 09:22:24'),
(37, 'MR-20251122043133', 47, 'varianarmi.cgk', '2025-11-11', '2025-12-10', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"13\",\"printer_type\":\"A4 HIGH Low\",\"harga_printer\":\"100000.00\",\"printer_count\":4,\"is_active\":\"1\"},{\"id\":\"12\",\"printer_type\":\"armi 123\",\"harga_printer\":\"3000000.00\",\"printer_count\":2,\"is_active\":\"1\"},{\"id\":\"11\",\"printer_type\":\"armi 12356\",\"harga_printer\":\"2000000.00\",\"printer_count\":2,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"8\",\"organik1\":\"10\",\"organik2\":\"9\"}}', '{\"vendor\":\"8\",\"organik1\":\"10\",\"organik2\":\"9\"}', 'verified', 49, '2025-11-22 04:31:58', '', '2025-11-22 03:31:33', '2025-11-22 03:31:58', NULL, 8, '2025-11-22 04:31:33'),
(16, 'MR-20251111144918', 47, 'varianarmi.cgk', '2025-11-11', '2025-11-11', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"15\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"6\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"11\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"14\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"},{\"id\":\"13\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"1\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"},{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"13\",\"printer_type\":\"A4 HIGH Low\",\"harga_printer\":\"100000.00\",\"printer_count\":\"4\",\"is_active\":\"1\"},{\"id\":\"12\",\"printer_type\":\"armi 123\",\"harga_printer\":\"3000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"},{\"id\":\"11\",\"printer_type\":\"armi 12356\",\"harga_printer\":\"2000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"}]}', NULL, 'verified', 49, '2025-11-11 14:49:39', '', '2025-11-11 13:49:18', '2025-11-11 13:49:39', NULL, 8, '2025-11-11 14:49:18'),
(26, 'MR-20251114092224', 47, 'varianarmi.cgk', '2025-11-11', '2025-11-19', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"13\",\"printer_type\":\"A4 HIGH Low\",\"harga_printer\":\"100000.00\",\"printer_count\":\"4\",\"is_active\":\"1\"},{\"id\":\"12\",\"printer_type\":\"armi 123\",\"harga_printer\":\"3000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"},{\"id\":\"11\",\"printer_type\":\"armi 12356\",\"harga_printer\":\"2000000.00\",\"printer_count\":\"2\",\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"\",\"organik1\":\"\",\"organik2\":\"\"}}', NULL, 'pending', NULL, NULL, NULL, '2025-11-14 08:22:24', '2025-11-14 08:22:24', NULL, 8, '2025-11-14 09:22:24'),
(37, 'MR-20251122043133', 47, 'varianarmi.cgk', '2025-11-11', '2025-12-10', '0000-00-00 00:00:00', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"13\",\"printer_type\":\"A4 HIGH Low\",\"harga_printer\":\"100000.00\",\"printer_count\":4,\"is_active\":\"1\"},{\"id\":\"12\",\"printer_type\":\"armi 123\",\"harga_printer\":\"3000000.00\",\"printer_count\":2,\"is_active\":\"1\"},{\"id\":\"11\",\"printer_type\":\"armi 12356\",\"harga_printer\":\"2000000.00\",\"printer_count\":2,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"8\",\"organik1\":\"10\",\"organik2\":\"9\"}}', '{\"vendor\":\"8\",\"organik1\":\"10\",\"organik2\":\"9\"}', 'verified', 49, '2025-11-22 04:31:58', '', '2025-11-22 03:31:33', '2025-11-22 03:31:58', NULL, 8, '2025-11-22 04:31:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `monthly_verification_logs`
--

CREATE TABLE `monthly_verification_logs` (
  `id` int(11) NOT NULL,
  `report_type` enum('monthly','daily') DEFAULT 'monthly',
  `report_id` int(11) NOT NULL,
  `report_number` varchar(50) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(100) DEFAULT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `rental_data` text DEFAULT NULL,
  `selected_signers` text DEFAULT NULL,
  `printer_count_used` int(11) DEFAULT NULL,
  `status` enum('verified','rejected') NOT NULL,
  `verified_by` int(11) NOT NULL,
  `verified_by_name` varchar(100) DEFAULT NULL,
  `verified_at` datetime NOT NULL,
  `verification_notes` text DEFAULT NULL,
  `export_date` datetime DEFAULT NULL,
  `exported_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `monthly_verification_logs`
--

INSERT INTO `monthly_verification_logs` (`id`, `report_type`, `report_id`, `report_number`, `admin_id`, `admin_name`, `from_date`, `to_date`, `rental_data`, `selected_signers`, `printer_count_used`, `status`, `verified_by`, `verified_by_name`, `verified_at`, `verification_notes`, `export_date`, `exported_by`, `created_at`) VALUES
(49, 'monthly', 50, 'MR-20251125133916', 47, 'varianarmi.cgk', '2025-09-11', '2025-10-10', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"15\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Sewa Printer DOTMATRIX\",\"harga_printer\":\"400000.00\",\"printer_count\":1,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMTARIX \",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', NULL, 96, 'verified', 49, 'admin.IT', '2025-11-25 13:39:54', '', NULL, NULL, '2025-11-25 12:39:54'),
(50, 'monthly', 51, 'MR-20251126061117', 47, 'varianarmi.cgk', '2025-10-11', '2025-11-10', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":20,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":55,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', NULL, 92, 'verified', 49, 'admin.IT', '2025-11-26 06:11:54', '', NULL, NULL, '2025-11-26 05:11:54'),
(51, 'monthly', 52, 'MR-20251128073746', 47, 'varianarmi.cgk', '2025-10-10', '2025-11-11', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', NULL, 95, 'verified', 49, 'admin.IT', '2025-11-28 07:38:49', '', '2026-02-11 04:13:49', 49, '2025-11-28 06:38:49'),
(52, 'monthly', 53, 'MR-20251128080451', 47, 'varianarmi.cgk', '2025-10-11', '2025-11-30', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', NULL, 95, 'rejected', 49, 'admin.IT', '2025-11-28 08:06:51', 'salah', NULL, NULL, '2025-11-28 07:06:51'),
(53, 'monthly', 54, 'MR-20251128080611', 47, 'varianarmi.cgk', '2025-11-11', '2025-11-30', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', NULL, 95, 'verified', 49, 'admin.IT', '2025-11-28 08:06:59', 'oik', NULL, NULL, '2025-11-28 07:06:59'),
(54, 'monthly', 55, 'MR-20251128081114', 47, 'varianarmi.cgk', '2025-10-01', '2025-10-31', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', NULL, 95, 'verified', 49, 'admin.IT', '2025-11-28 08:11:41', '', '2026-02-11 04:14:56', 49, '2025-11-28 07:11:41'),
(55, 'monthly', 56, 'MR-20251128091448', 47, 'varianarmi.cgk', '2025-11-06', '2025-11-20', '{\"personnel\":[{\"id\":\"10\",\"name\":\"Aditya Prayoga\",\"phone\":\"084444444\",\"price\":\"8500000.00\"},{\"id\":\"12\",\"name\":\"Arya Purnama\",\"phone\":\"082327283782\",\"price\":\"8500000.00\"},{\"id\":\"1\",\"name\":\"Dennis Eka Putra\",\"phone\":\"08123456789\",\"price\":\"8500000.00\"},{\"id\":\"9\",\"name\":\"Fadly Ariansyah\",\"phone\":\"083808528668\",\"price\":\"8500000.00\"},{\"id\":\"7\",\"name\":\"Sudono Syahwal\",\"phone\":\"081283728647\",\"price\":\"8500000.00\"}],\"vehicle\":[{\"id\":\"2\",\"name\":\"TOYOTA AVANZA\",\"type\":\"Car\",\"plate_number\":\"B 1070 VZI\",\"price\":\"9700000.00\"}],\"printer_types\":[{\"id\":\"1\",\"printer_type\":\"PRINTER A4 HIGH SPEED\",\"description\":\"A4 HP COLORJET MFP X57945\",\"harga_printer\":\"2000000.00\",\"printer_count\":22,\"is_active\":\"1\"},{\"id\":\"2\",\"printer_type\":\"PRINTER A4 LOW SPEED\",\"description\":\"A4 COLOR LASERJET MFP E47528\",\"harga_printer\":\"1100000.00\",\"printer_count\":56,\"is_active\":\"1\"},{\"id\":\"13\",\"printer_type\":\"PRINTER COLOR A3\",\"description\":\"A3 HP COLOR LASERJET MFP E78625\",\"harga_printer\":\"3500000.00\",\"printer_count\":7,\"is_active\":\"1\"},{\"id\":\"3\",\"printer_type\":\"PRINTER DOTMATRIX\",\"description\":\"Epson LQ2190\",\"harga_printer\":\"400000.00\",\"printer_count\":10,\"is_active\":\"1\"}],\"signers\":{\"vendor\":\"11\",\"organik1\":\"12\",\"organik2\":\"9\"}}', NULL, 95, 'verified', 49, 'admin.IT', '2025-11-28 11:00:48', '', '2026-02-17 07:39:10', 49, '2025-11-28 10:00:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personnel`
--

CREATE TABLE `personnel` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `price` decimal(15,2) DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `personnel`
--

INSERT INTO `personnel` (`id`, `name`, `phone`, `price`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Dennis Eka Putra', '08123456789', '8500000.00', 1, '2025-09-19 17:32:02', '2025-11-23 10:50:15'),
(7, 'Sudono Syahwal', '081283728647', '8500000.00', 1, '2025-10-12 10:24:02', '2025-11-23 10:50:10'),
(9, 'Fadly Ariansyah', '083808528668', '8500000.00', 1, '2025-10-29 03:00:10', '2025-10-29 03:00:40'),
(10, 'Aditya Prayoga', '084444444', '8500000.00', 1, '2025-10-29 03:01:37', '2025-11-03 03:44:30'),
(12, 'Arya Purnama', '082327283782', '8500000.00', 1, '2025-11-11 01:57:51', '2025-11-13 08:26:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `po_items`
--

CREATE TABLE `po_items` (
  `id` int(11) NOT NULL,
  `po_id` int(11) NOT NULL,
  `printer_id` int(11) NOT NULL,
  `ink_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `po_items`
--

INSERT INTO `po_items` (`id`, `po_id`, `printer_id`, `ink_id`, `quantity`) VALUES
(1, 3, 9, 2, 4),
(2, 4, 0, 4, 8),
(3, 5, 0, 20, 5),
(4, 6, 0, 21, 7),
(5, 7, 0, 12, 10),
(6, 7, 0, 13, 10),
(7, 7, 0, 14, 10),
(8, 7, 0, 6, 10),
(9, 8, 0, 9, 7),
(10, 8, 0, 11, 7),
(11, 8, 0, 2, 7),
(12, 8, 0, 13, 7),
(13, 8, 0, 12, 7),
(14, 9, 0, 11, 7),
(15, 9, 0, 9, 7),
(16, 9, 0, 6, 7),
(17, 9, 0, 12, 7),
(18, 10, 0, 5, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `printer`
--

CREATE TABLE `printer` (
  `id` int(11) UNSIGNED NOT NULL,
  `printer_id` varchar(50) NOT NULL,
  `type` varchar(100) NOT NULL,
  `location` varchar(150) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `serial_number` varchar(100) NOT NULL,
  `ip_address` varchar(50) NOT NULL,
  `harga_printer` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `printer`
--

INSERT INTO `printer` (`id`, `printer_id`, `type`, `location`, `deskripsi`, `serial_number`, `ip_address`, `harga_printer`, `created_at`, `updated_at`) VALUES
(106, 'PRINTER 01', 'PRINTER A4 HIGH SPEED', '600LT2-ACOOUNTING', 'A4 HP COLORJET MFP X57945', 'JPBRS8TOPG', '172.17.245.227', '0.00', '2025-11-24 11:21:32', '2025-11-26 03:18:55'),
(107, 'PRINTER 02', 'PRINTER A4 HIGH SPEED', '600T2-HC-2', 'A4 HP COLORJET MFP X57945', 'JPBRS8T1G6', '172.17.245.229', '0.00', '2025-11-24 11:22:45', '2025-11-26 03:19:09'),
(108, 'PRINTER 03', 'PRINTER A4 HIGH SPEED', '600LTBASEMENT-ASSET-2', 'A4 HP COLORJET MFP X57945', 'JPBRS8T1VM', '172.17.245.212', '0.00', '2025-11-24 11:23:59', '2025-11-26 03:19:22'),
(109, 'PRINTER 04', 'PRINTER A4 HIGH SPEED', '600LTBASEMENT-AUCTION-PANPEL', 'A4 HP COLORJET MFP X57945', 'JPBRS8T1Y0', '172.17.245.214', '0.00', '2025-11-24 11:25:09', '2025-11-26 03:19:34'),
(110, 'PRINTER 05', 'PRINTER A4 HIGH SPEED', '600LT3-AFE', 'A4 HP COLORJET MFP X57945', 'JPBRS8T1CT', '172.17.245.220', '0.00', '2025-11-24 11:25:59', '2025-11-26 03:19:45'),
(111, 'PRINTER 06', 'PRINTER A4 HIGH SPEED', '600LT3-AFE-3', 'A4 HP COLORJET MFP X57945', 'JPBRS8T0B6', '172.17.245.232', '0.00', '2025-11-24 11:26:50', '2025-11-26 03:20:06'),
(112, 'PRINTER 07', 'PRINTER A4 HIGH SPEED', 'DATA-NETWORK', 'A4 HP COLORJET MFP X57945', 'JPBRS8T0YX', '172.17.254.2', '0.00', '2025-11-24 11:27:37', '2025-11-24 11:27:37'),
(113, 'PRINTER 08', 'PRINTER A4 HIGH SPEED', '600LT6-STAFF-EGM', 'A4 HP COLORJET MFP X57945', 'CNCRS2M2Z4', '172.17.245.215', '0.00', '2025-11-24 11:28:35', '2025-11-26 03:20:40'),
(114, 'PRINTER 09', 'PRINTER COLOR A3', '600LT3-INFRASTRUKTUR', 'A3 HP COLOR LASERJET MFP E78625', 'CNBRS6D2BR', '172.17.245.219', '0.00', '2025-11-24 11:30:19', '2025-11-26 03:21:09'),
(115, 'PRINTER 10', 'PRINTER A4 HIGH SPEED', '600LT2-RUMAH-TANGGA', 'A4 HP COLORJET MFP X57945', 'JPBRS8T206', '172.17.245.230', '0.00', '2025-11-24 11:33:27', '2025-11-26 03:21:26'),
(116, 'PRINTER 11', 'PRINTER A4 HIGH SPEED', '600LTDASAR-LEGA', 'A4 HP COLORJET MFP X57945', 'JPBRS8T1J0', '172.17.245.225', '0.00', '2025-11-24 11:35:08', '2025-11-26 03:21:39'),
(117, 'PRINTER 12', 'PRINTER A4 HIGH SPEED', '600LT2-PENAGIHAN', 'A4 HP COLORJET MFP X57945', 'JPBRS8S07D', '172.17.245.228', '0.00', '2025-11-24 11:37:03', '2025-11-26 03:21:51'),
(118, 'PRINTER 13', 'PRINTER A4 HIGH SPEED', '600LT2-HC', 'A4 HP COLORJET MFP X57945', 'JPBRS8T1RX', '172.17.245.221', '0.00', '2025-11-24 11:37:53', '2025-11-26 03:22:01'),
(119, 'PRINTER 14', 'PRINTER A4 HIGH SPEED', '600LT2-PKBL', 'A4 HP COLORJET MFP X57945', 'JPBRS8T0DC', '172.17.245.222', '0.00', '2025-11-24 11:38:35', '2025-11-26 03:22:12'),
(120, 'PRINTER 15', 'PRINTER A4 HIGH SPEED', '600LT2-PURCHASING', 'A4 HP COLORJET MFP X57945', 'JPBRS8T1NC', '172.17.245.213', '0.00', '2025-11-24 11:39:18', '2025-11-26 03:22:25'),
(121, 'PRINTER 16', 'PRINTER A4 HIGH SPEED', '600LT3-AFE-2', 'A4 HP COLORJET MFP X57945', 'JPBRS8T22N', '172.17.245.231', '0.00', '2025-11-24 11:40:11', '2025-11-26 03:22:40'),
(122, 'PRINTER 17', 'PRINTER A4 HIGH SPEED', '600LTBASEMENT-IT', 'A4 HP COLORJET MFP X57945', 'JPBRS8T067', '172.17.245.211', '0.00', '2025-11-24 11:41:07', '2025-11-26 03:22:52'),
(123, 'PRINTER 18', 'PRINTER A4 HIGH SPEED', '600LTDASAR-TU', 'A4 HP COLORJET MFP X57945', 'JPBRS8T02K', '172.17.245.226', '0.00', '2025-11-24 11:42:08', '2025-11-26 03:23:04'),
(124, 'PRINTER 19', 'PRINTER A4 HIGH SPEED', '600LT4-COMMERCIAL-3', 'A4 HP COLORJET MFP X57945', 'JPBRS8T0J1', '172.17.245.217', '0.00', '2025-11-24 11:42:57', '2025-11-26 03:23:47'),
(125, 'PRINTER 20', 'PRINTER A4 HIGH SPEED', '600LT4-COMMERCIAL-NON-AERO', 'A4 HP COLORJET MFP X57945', 'JPBRS8S07L', '172.17.245.216', '0.00', '2025-11-24 11:44:04', '2025-11-24 11:44:04'),
(126, 'PRINTER 21', 'PRINTER A4 LOW SPEED', 'PIER1-SMS', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1203B', '172.17.142.210', '0.00', '2025-11-24 11:45:24', '2025-11-24 11:45:24'),
(127, 'PRINTER 22', 'PRINTER A4 LOW SPEED', 'PIER1-SRQC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1203L', '172.17.142.211', '0.00', '2025-11-24 11:46:31', '2025-11-24 11:46:31'),
(128, 'PRINTER 23', 'PRINTER A4 HIGH SPEED', 'DEPO-KALAYANG', 'A4 HP COLORJET MFP X57945', 'JPBRS8T139', '172.17.254.39', '0.00', '2025-11-24 11:47:43', '2025-11-24 11:47:43'),
(129, 'PRINTER 24', 'PRINTER A4 LOW SPEED', 'ELEKTRONIKA-NON-TERMINAL', 'A4 COLOR LASERJET MFP E47528', 'CNCRS12029', '172.17.254.14', '0.00', '2025-11-24 11:48:49', '2025-11-24 11:48:49'),
(130, 'PRINTER 25', 'PRINTER A4 LOW SPEED', 'BENGKEL', 'A4 COLOR LASERJET MFP E47528', 'CNCRS12008', '172.17.254.15', '0.00', '2025-11-24 11:50:04', '2025-11-24 11:50:04'),
(131, 'PRINTER 26', 'PRINTER A4 LOW SPEED', 'POOL-BENGKEL', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1174W', '172.17.254.16', '0.00', '2025-11-24 11:50:58', '2025-11-24 11:50:58'),
(132, 'PRINTER 27', 'PRINTER A4 LOW SPEED', 'MPS-3', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1203S', '172.17.254.36', '0.00', '2025-11-24 11:51:34', '2025-11-24 11:51:34'),
(133, 'PRINTER 28', 'PRINTER A4 LOW SPEED', 'IB-STASIUN-LT3', 'A4 COLOR LASERJET MFP E47528', 'CNCRS116X2', '172.17.254.17', '0.00', '2025-11-24 11:52:26', '2025-11-24 11:52:26'),
(134, 'PRINTER 29', 'PRINTER A4 LOW SPEED', 'SANITASI', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M31X', '172.17.254.18', '0.00', '2025-11-24 11:53:34', '2025-11-24 11:53:34'),
(135, 'PRINTER 30', 'PRINTER A4 LOW SPEED', '641-LT1', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1200R', '172.17.254.19', '0.00', '2025-11-24 11:54:28', '2025-11-24 11:54:28'),
(136, 'PRINTER 31', 'PRINTER A4 LOW SPEED', '641-LT2', 'A4 COLOR LASERJET MFP E47528', 'CNCRS11782', '172.17.254.20', '0.00', '2025-11-24 11:55:06', '2025-11-24 11:55:06'),
(137, 'PRINTER 32', 'PRINTER A4 LOW SPEED', 'M1-AKSESBILITAS', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1202F', '172.17.254.21', '0.00', '2025-11-24 11:55:42', '2025-11-24 11:55:42'),
(138, 'PRINTER 33', 'PRINTER COLOR A3', 'AME-LT1', 'A3 HP COLOR LASERJET MFP E78625', 'CNBRS7C2K1', '172.17.254.22', '0.00', '2025-11-24 11:56:47', '2025-11-24 11:56:47'),
(139, 'PRINTER 34', 'PRINTER COLOR A3', 'AME-LT2', 'A3 HP COLOR LASERJET MFP E78625', 'CNBRS7C2M1', '172.17.254.23', '0.00', '2025-11-24 11:57:24', '2025-11-24 11:57:24'),
(140, 'PRINTER 35', 'PRINTER A4 HIGH SPEED', 'M1-GUDANG', 'A4 HP COLORJET MFP X57945', 'JPBRS8T0G6', '172.17.254.24', '0.00', '2025-11-24 11:58:33', '2025-11-24 11:58:33'),
(141, 'PRINTER 36', 'PRINTER A4 LOW SPEED', 'M1-PUMPING', 'A4 COLOR LASERJET MFP E47528', 'CNCRS11767', '172.17.254.25', '0.00', '2025-11-24 11:59:19', '2025-11-24 11:59:19'),
(142, 'PRINTER 37', 'PRINTER A4 LOW SPEED', 'M1-MPS-1', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1175R', '172.17.254.26', '0.00', '2025-11-24 12:03:02', '2025-11-24 12:03:02'),
(143, 'PRINTER 38', 'PRINTER A4 LOW SPEED', 'M1-MPS-2', 'A4 COLOR LASERJET MFP E47528', 'CNCRS11721', '172.17.254.28', '0.00', '2025-11-24 12:03:40', '2025-11-24 12:03:40'),
(144, 'PRINTER 39', 'PRINTER COLOR A3', 'M1-RUNWAY', 'A3 HP COLOR LASERJET MFP E78625', 'CNBRS7C1P0', '172.17.254.38', '0.00', '2025-11-24 12:04:37', '2025-11-24 12:04:37'),
(145, 'PRINTER 40', 'PRINTER A4 LOW SPEED', 'PKPPK-UTAMA-RFFS', 'A4 COLOR LASERJET MFP E47528', 'CNCRS11712', '172.17.254.30', '0.00', '2025-11-24 12:05:30', '2025-11-24 12:05:30'),
(146, 'PRINTER 41', 'PRINTER A4 LOW SPEED', 'M1-OFFICEROOM-AOCC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS11753', '172.17.82.230', '0.00', '2025-11-24 12:06:01', '2025-11-24 12:06:01'),
(147, 'PRINTER 42', 'PRINTER A4 LOW SPEED', '600LT4-AERO-BISNIS', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1202Y', '172.17.245.218', '0.00', '2025-11-24 12:07:00', '2025-11-24 12:07:00'),
(148, 'PRINTER 43', 'PRINTER A4 LOW SPEED', '600-AIRPORT-SECURITY-SERVICE', 'A4 COLOR LASERJET MFP E47528', 'CNCRS12045', '172.17.245.224', '0.00', '2025-11-24 12:07:54', '2025-11-24 12:07:54'),
(149, 'PRINTER 44', 'PRINTER A4 LOW SPEED', 'T1A-SM&OIC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS116TN', '172.17.222.210', '0.00', '2025-11-24 12:08:57', '2025-11-24 12:08:57'),
(150, 'PRINTER 45', 'PRINTER A4 LOW SPEED', 'T1B-AMC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS117B3', '172.17.111.210', '0.00', '2025-11-24 12:10:11', '2025-11-24 12:10:11'),
(151, 'PRINTER 46', 'PRINTER A4 LOW SPEED', 'T1B-GEE', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1177C', '172.17.111.211', '0.00', '2025-11-24 12:10:49', '2025-11-24 12:10:49'),
(152, 'PRINTER 47', 'PRINTER A4 LOW SPEED', 'T1B-OD-TIS-AVSEC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS12040', '172.17.111.212', '0.00', '2025-11-24 12:11:30', '2025-11-24 12:11:30'),
(153, 'PRINTER 48', 'PRINTER COLOR A3', 'T1A-CIVIL-XRAY-PKPPK', 'A3 HP COLOR LASERJET MFP E78625', 'CNBRS7C1N7', '172.17.110.187', '0.00', '2025-11-24 12:12:24', '2025-11-24 12:12:24'),
(154, 'PRINTER 49', 'PRINTER A4 LOW SPEED', 'T2E-PSC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1177Q', '172.17.121.210', '0.00', '2025-11-24 12:13:25', '2025-11-24 12:13:25'),
(155, 'PRINTER 50', 'PRINTER A4 LOW SPEED', 'T2D-KORDINATOR', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1177J', '172.17.122.210', '0.00', '2025-11-24 12:14:02', '2025-11-24 12:14:02'),
(156, 'PRINTER 51', 'PRINTER COLOR A3', 'T2D-PERKANTORAN-LT1-CIVIL', 'A3 HP COLOR LASERJET MFP E78625', 'CNBRS7C193', '172.17.122.211', '0.00', '2025-11-24 12:14:45', '2025-11-24 12:14:45'),
(157, 'PRINTER 52', 'PRINTER A4 LOW SPEED', 'T2D-PERKANTORAN-LT2', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M31J', '172.17.122.212', '0.00', '2025-11-24 12:15:58', '2025-11-24 12:15:58'),
(158, 'PRINTER 53', 'PRINTER A4 LOW SPEED', 'T2D-PERKANTORAN-LT3', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M30N', '172.17.122.213', '0.00', '2025-11-24 12:19:18', '2025-11-24 12:19:18'),
(159, 'PRINTER 54', 'PRINTER A4 LOW SPEED', 'T3-AMC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M2VF', '172.17.140.23', '0.00', '2025-11-24 12:19:54', '2025-11-24 12:19:54'),
(160, 'PRINTER 55', 'PRINTER A4 LOW SPEED', 'T3DOM-OD&PKPPK', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M330', '172.17.140.210', '0.00', '2025-11-24 12:20:55', '2025-11-24 12:20:55'),
(161, 'PRINTER 56', 'PRINTER A4 LOW SPEED', 'T3DOM-OIC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M30S', '172.17.141.210', '0.00', '2025-11-24 12:21:35', '2025-11-24 12:21:35'),
(162, 'PRINTER 57', 'PRINTER A4 HIGH SPEED', 'T3DOM-SM-PERKANTORAN', 'A4 HP COLORJET MFP X57945', 'JPBRS8T04D', '172.17.142.212', '0.00', '2025-11-24 12:22:18', '2025-11-24 12:23:23'),
(163, 'PRINTER 58', 'PRINTER A4 LOW SPEED', 'T3DOM-TIS-LISTRIK-MEKANIKAL', 'A4 COLOR LASERJET MFP E47528', 'CNCRS3164X', '172.17.142.213', '0.00', '2025-11-24 12:24:37', '2025-11-24 12:24:37'),
(164, 'PRINTER 59', 'PRINTER A4 LOW SPEED', 'T3INT-OD-PKPPK', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M2ZL', '172.17.142.88', '0.00', '2025-11-24 12:25:14', '2025-11-24 12:25:14'),
(165, 'PRINTER 60', 'PRINTER A4 LOW SPEED', 'T3INT-PSC-PARKIR-Lt3', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M31C', '172.17.141.212', '0.00', '2025-11-24 12:25:46', '2025-11-24 12:25:46'),
(166, 'PRINTER 61', 'PRINTER A4 LOW SPEED', 'T3INT-XRAY-LISTRIK-TIS', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M309', '172.17.142.226', '0.00', '2025-11-24 12:26:18', '2025-11-24 12:26:18'),
(167, 'PRINTER 62', 'PRINTER COLOR A3', 'T3DOM-CIVIL', 'A3 HP COLOR LASERJET MFP E78625', 'CNBRS7C18R', '172.17.141.82', '0.00', '2025-11-24 12:27:49', '2025-11-24 12:27:49'),
(168, 'PRINTER 63', 'PRINTER A4 LOW SPEED', 'PIER1-LORONG-TENGAH', 'A4 COLOR LASERJET MFP E47528', 'CNCRS31623', '172.17.142.215', '0.00', '2025-11-24 12:28:26', '2025-11-24 12:28:26'),
(169, 'PRINTER 64', 'PRINTER A4 LOW SPEED', 'T1A-XRAY-PKPPK', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M32Q', '172.17.110.188', '0.00', '2025-11-24 12:29:01', '2025-11-24 12:29:01'),
(170, 'PRINTER 65', 'PRINTER A4 LOW SPEED', 'T1B-OD-LUAR', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M31M', '172.17.111.213', '0.00', '2025-11-24 12:29:33', '2025-11-24 12:29:33'),
(171, 'PRINTER 66', 'PRINTER A4 LOW SPEED', 'T1B-MEKANIKAL', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M337', '172.17.111.214', '0.00', '2025-11-24 12:30:21', '2025-11-24 12:30:21'),
(172, 'PRINTER 67', 'PRINTER A4 LOW SPEED', 'T1B-PSC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M30Z', '172.17.111.215', '0.00', '2025-11-24 12:30:56', '2025-11-24 12:30:56'),
(173, 'PRINTER 68', 'PRINTER A4 LOW SPEED', 'T2E-OD-LUAR-LT2-DEPAN-PINTU3', 'A4 COLOR LASERJET MFP E47528', 'CNCRS6V8CX', '172.17.121.212', '0.00', '2025-11-24 12:31:28', '2025-11-24 12:31:28'),
(174, 'PRINTER 69', 'PRINTER A4 LOW SPEED', 'T2D-OIC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M32L', '172.17.122.215', '0.00', '2025-11-24 12:31:59', '2025-11-24 12:31:59'),
(175, 'PRINTER 70', 'PRINTER A4 LOW SPEED', 'T2E-AMC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M2WM', '172.17.121.211', '0.00', '2025-11-24 12:32:44', '2025-11-24 12:32:44'),
(176, 'PRINTER 71', 'PRINTER A4 LOW SPEED', 'T3INT-TOWER-AMC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M322', '172.17.143.132', '0.00', '2025-11-24 12:36:08', '2025-11-24 12:36:08'),
(177, 'PRINTER 72', 'PRINTER A4 LOW SPEED', 'T3DOM-DEPAN-DS-T3-ARJUNA', 'A4 COLOR LASERJET MFP E47528', 'CNCRS6V8CJ', '172.17.140.28', '0.00', '2025-11-24 12:36:54', '2025-11-24 12:36:54'),
(178, 'PRINTER 73', 'PRINTER A4 LOW SPEED', 'T3DOM-OD-LUAR-DOMESTIK', 'A4 COLOR LASERJET MFP E47528', 'CNCRS31662', '172.17.142.217', '0.00', '2025-11-24 12:37:51', '2025-11-24 12:37:51'),
(179, 'PRINTER 74', 'PRINTER A4 LOW SPEED', 'T3INT-RUANG-STANDBY-SSES', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M2ZV', '172.17.142.218', '0.00', '2025-11-24 12:38:29', '2025-11-24 12:38:29'),
(180, 'PRINTER 75', 'PRINTER A4 LOW SPEED', 'T3INT-BHS-DIDALAM', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M314', '172.17.142.219', '0.00', '2025-11-24 12:39:02', '2025-11-24 12:39:02'),
(181, 'PRINTER 76', 'PRINTER A4 LOW SPEED', 'T1B-CIP-PAS', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1200W', '172.17.111.216', '0.00', '2025-11-24 12:40:03', '2025-11-24 12:40:03'),
(182, 'PRINTER 77', 'PRINTER A4 LOW SPEED', 'T3DOM-RMD', 'A4 COLOR LASERJET MFP E47528', 'CNCRS1173X', '172.17.142.66', '0.00', '2025-11-24 12:40:36', '2025-11-24 12:40:36'),
(183, 'PRINTER 78', 'PRINTER A4 LOW SPEED', '600Lt4-COMMERCIAL', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M303', '172.17.245.233', '0.00', '2025-11-24 12:41:18', '2025-11-24 12:41:18'),
(184, 'PRINTER 79', 'PRINTER A4 HIGH SPEED', '600-AIRPORT-SERVICE-OPERASI', 'A4 HP COLORJET MFP X57945', 'JPBRS8T0RP', '172.17.245.223', '0.00', '2025-11-24 12:42:03', '2025-11-24 12:42:03'),
(185, 'PRINTER 80', 'PRINTER A4 LOW SPEED', 'M1-MPS1-LT2', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M2YN', '172.17.254.27', '0.00', '2025-11-24 12:42:54', '2025-11-24 12:42:54'),
(186, 'PRINTER 81', 'PRINTER A4 LOW SPEED', 'GEDUNGRUNWAY-FIELD-ENGINEERING', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M33D', '172.17.254.31', '0.00', '2025-11-24 12:43:47', '2025-11-24 12:43:47'),
(187, 'PRINTER 82', 'PRINTER A4 LOW SPEED', 'AOCC-RUANG-RAPAT', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M329', '172.17.254.33', '0.00', '2025-11-24 12:44:32', '2025-11-24 12:44:32'),
(188, 'PRINTER 83', 'PRINTER A4 LOW SPEED', 'AOCC-LT1-MAINROOM-AOCC', 'A4 COLOR LASERJET MFP E47528', 'CNCRS2M30H', '172.17.254.34', '0.00', '2025-11-24 12:45:11', '2025-11-24 12:45:11'),
(189, 'PRINTER 84', 'PRINTER A4 LOW SPEED', 'GEDUNG-WK', 'A4 COLOR LASERJET MFP E47528', 'CNCRS117HG', '172.17.254.35', '0.00', '2025-11-24 12:45:51', '2025-11-24 12:45:51'),
(190, 'PRINTER 85', 'PRINTER A4 LOW SPEED', 'GARDU-INDUK', 'A4 COLOR LASERJET MFP E47528', 'CNCRS31654', '172.17.254.37', '0.00', '2025-11-24 12:46:29', '2025-11-24 12:46:29'),
(191, 'PRINTER DOTMATRIX 01', 'PRINTER DOTMATRIX', 'DOTMATRIX-UNIT-KEUANGAN-1', 'Epson LQ2190', 'MK4Y210085', '-', '0.00', '2025-11-24 12:48:26', '2025-11-24 12:48:26'),
(192, 'PRINTER DOTMATRIX 02', 'PRINTER DOTMATRIX', 'DOTMATRIX-UNIT-KEUANGAN-2', 'Epson LQ2190', 'MK4Y209312', '-', '0.00', '2025-11-24 12:48:58', '2025-11-24 12:48:58'),
(193, 'PRINTER DOTMATRIX 03', 'PRINTER DOTMATRIX', 'DOTMATRIX-PAJAK-LT1', 'Epson LQ2190', 'MK4Y210111', '-', '0.00', '2025-11-24 12:49:42', '2025-11-24 12:49:42'),
(194, 'PRINTER DOTMATRIX 04', 'PRINTER DOTMATRIX', 'DOTMATRIX-PENAGIHAN', 'Epson LQ2190', 'MK4Y208149', '-', '0.00', '2025-11-24 12:50:19', '2025-11-24 12:50:19'),
(195, 'PRINTER DOTMATRIX 05', 'PRINTER DOTMATRIX', 'DOTMATRIX-RUMAH-TANGGA', 'Epson LQ2190', 'MK4Y210041', '-', '0.00', '2025-11-24 12:51:01', '2025-11-24 12:51:01'),
(196, 'PRINTER DOTMATRIX 06', 'PRINTER DOTMATRIX', 'DOTMATRIX-GUDANG', 'Epson LQ2190', 'MK4Y206220', '-', '0.00', '2025-11-24 12:51:31', '2025-11-24 12:51:31'),
(197, 'PRINTER DOTMATRIX 07', 'PRINTER DOTMATRIX', 'DOTMATRIX-PSC-T1B', 'Epson LQ2190', 'MK4Y209134', '-', '0.00', '2025-11-24 12:52:09', '2025-11-25 08:55:48'),
(198, 'PRINTER DOTMATRIX 08', 'PRINTER DOTMATRIX', 'DOTMATRIX-PSC-T2E', 'Epson LQ2190', 'MK4Y209068', '-', '0.00', '2025-11-24 12:52:53', '2025-11-24 12:52:53'),
(199, 'PRINTER DOTMATRIX 09', 'PRINTER DOTMATRIX', 'DOTMATRIX-PSC-INTERNASIONAL-T3', 'Epson LQ2190', 'MK4Y210082', '-', '0.00', '2025-11-24 12:53:30', '2025-11-24 12:53:30'),
(200, 'PRINTER DOTMATRIX 10', 'PRINTER DOTMATRIX', 'DOTMATRIX-OIC-T3DOM', 'Epson LQ2190', 'MK4Y210029', '-', '0.00', '2025-11-24 12:54:05', '2025-11-24 12:54:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `printer_types`
--

CREATE TABLE `printer_types` (
  `id` int(11) NOT NULL,
  `printer_type` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `harga_printer` decimal(15,2) DEFAULT 0.00,
  `printer_count` int(11) DEFAULT 0,
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `printer_types`
--

INSERT INTO `printer_types` (`id`, `printer_type`, `description`, `harga_printer`, `printer_count`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'PRINTER A4 HIGH SPEED', 'A4 HP COLORJET MFP X57945', '2000000.00', 22, 1, '2025-11-04 13:20:19', '2025-11-25 01:34:24'),
(2, 'PRINTER A4 LOW SPEED', 'A4 COLOR LASERJET MFP E47528', '1100000.00', 56, 1, '2025-11-04 13:20:19', '2025-11-25 01:34:44'),
(3, 'PRINTER DOTMATRIX', 'Epson LQ2190', '400000.00', 10, 1, '2025-11-04 13:20:19', '2025-11-26 04:19:29'),
(4, 'TYPE A3', NULL, '3500000.00', 7, 0, '2025-11-04 13:20:19', '2025-11-05 03:40:23'),
(9, 'armi 1234', NULL, '2000000.00', 1, 0, '2025-11-04 14:13:04', '2025-11-24 11:09:05'),
(11, 'armi 12356', NULL, '2000000.00', 2, 0, '2025-11-04 14:14:41', '2025-11-24 11:09:01'),
(12, 'armi 123', NULL, '3000000.00', 2, 0, '2025-11-05 03:19:13', '2025-11-24 11:08:54'),
(13, 'PRINTER COLOR A3', 'A3 HP COLOR LASERJET MFP E78625', '3500000.00', 7, 1, '2025-11-05 04:18:30', '2025-11-25 01:36:24'),
(14, 'A4 HIGH SPEED2', NULL, '500000000.00', 10, 0, '2025-11-05 04:56:15', '2025-11-24 11:05:47'),
(16, 'ASLAM PRINTER', 'ASLAM PRINTER', '100000000.00', 1, 0, '2025-11-26 04:28:40', '2025-11-26 04:31:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `process`
--

CREATE TABLE `process` (
  `id` int(10) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `printer_id` int(10) UNSIGNED NOT NULL,
  `ink_id` int(10) UNSIGNED NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `personel` varchar(100) DEFAULT NULL,
  `harga_personel` decimal(12,2) DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `process`
--

INSERT INTO `process` (`id`, `date`, `printer_id`, `ink_id`, `qty`, `price`, `personel`, `harga_personel`, `status`) VALUES
(119, '2025-09-11', 174, 11, 1, '2500000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(120, '2025-09-13', 122, 5, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(121, '2025-09-13', 157, 9, 1, '1800000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(122, '2025-09-16', 117, 7, 1, '4000000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(123, '2025-09-16', 111, 6, 1, '4000000.00', 'Arya Purnama', '0.00', 'Finish'),
(124, '2025-09-16', 185, 13, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(125, '2025-09-16', 168, 13, 1, '2500000.00', 'Fadly Ariansyah', '0.00', 'Finish'),
(126, '2025-09-16', 167, 2, 1, '2400000.00', 'Sudono Syahwal', '0.00', 'Finish'),
(127, '2025-09-16', 171, 9, 1, '1800000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(128, '2025-09-17', 140, 6, 1, '4000000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(129, '2025-09-17', 157, 11, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(130, '2025-09-18', 117, 6, 1, '4000000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(131, '2025-09-20', 173, 9, 1, '1800000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(132, '2025-09-20', 177, 11, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(133, '2025-09-23', 181, 12, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(134, '2025-09-23', 173, 12, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(135, '2025-09-25', 170, 9, 1, '1800000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(136, '2025-09-26', 124, 7, 1, '4000000.00', 'Arya Purnama', '0.00', 'Finish'),
(137, '2025-09-27', 177, 12, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(138, '2025-09-28', 173, 13, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(139, '2025-09-29', 130, 9, 1, '1800000.00', 'Arya Purnama', '0.00', 'Finish'),
(140, '2025-10-01', 181, 11, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(141, '2025-10-01', 143, 12, 1, '2500000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(142, '2025-10-01', 143, 11, 1, '2500000.00', 'Fadly Ariansyah', '0.00', 'Finish'),
(143, '2025-10-01', 148, 13, 1, '2500000.00', 'Sudono Syahwal', '0.00', 'Finish'),
(144, '2025-10-01', 124, 6, 1, '4000000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(145, '2025-10-02', 126, 12, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(146, '2025-10-03', 116, 6, 1, '4000000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(147, '2025-10-03', 173, 11, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(148, '2025-10-03', 160, 9, 1, '1800000.00', 'Arya Purnama', '0.00', 'Finish'),
(149, '2025-10-07', 164, 9, 1, '1800000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(150, '2025-10-07', 125, 5, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(151, '2025-10-11', 114, 23, 1, '2400000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(152, '2025-10-11', 135, 9, 1, '1800000.00', 'Arya Purnama', '0.00', 'Finish'),
(153, '2025-10-11', 171, 11, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(154, '2025-10-11', 122, 6, 1, '4000000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(155, '2025-10-11', 173, 9, 1, '1800000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(156, '2025-10-11', 108, 7, 1, '4000000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(157, '2025-10-11', 198, 14, 1, '155000.00', 'Arya Purnama', '0.00', 'Finish'),
(158, '2025-10-11', 181, 9, 1, '1800000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(159, '2025-10-11', 171, 12, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(160, '2025-10-11', 164, 12, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(161, '2025-10-12', 170, 12, 1, '2500000.00', 'Fadly Ariansyah', '0.00', 'Finish'),
(162, '2025-10-12', 149, 12, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(163, '2025-10-13', 164, 11, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(164, '2025-10-13', 146, 9, 1, '1800000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(165, '2025-10-13', 160, 12, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(166, '2025-10-14', 162, 5, 1, '2500000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(167, '2025-10-14', 170, 11, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(168, '2025-10-14', 118, 6, 1, '4000000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(169, '2025-10-14', 118, 7, 1, '4000000.00', 'Fadly Ariansyah', '0.00', 'Finish'),
(170, '2025-11-14', 118, 21, 1, '4000000.00', 'Arya Purnama', '0.00', 'Finish'),
(171, '2025-10-14', 162, 7, 1, '4000000.00', 'Fadly Ariansyah', '0.00', 'Finish'),
(172, '2025-10-15', 157, 12, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(173, '2025-10-15', 133, 11, 1, '2500000.00', 'Fadly Ariansyah', '0.00', 'Finish'),
(174, '2025-10-16', 163, 13, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(175, '2025-10-17', 173, 12, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(176, '2025-10-17', 170, 13, 1, '2500000.00', 'Sudono Syahwal', '0.00', 'Finish'),
(177, '2025-10-17', 160, 11, 1, '2500000.00', 'Sudono Syahwal', '0.00', 'Finish'),
(178, '2025-10-19', 164, 13, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(179, '2025-10-22', 170, 9, 1, '1800000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(180, '2025-10-24', 173, 13, 1, '2500000.00', 'Sudono Syahwal', '0.00', 'Finish'),
(181, '2025-10-24', 120, 5, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(182, '2025-10-25', 126, 11, 1, '2500000.00', 'Fadly Ariansyah', '0.00', 'Finish'),
(183, '2025-10-29', 173, 11, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(184, '2025-10-30', 173, 9, 1, '1800000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(185, '2025-11-03', 164, 9, 1, '1800000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(186, '2025-11-03', 144, 1, 1, '890000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(187, '2025-11-03', 152, 9, 1, '1800000.00', 'Arya Purnama', '0.00', 'Finish'),
(188, '2025-11-07', 160, 13, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(189, '2025-10-14', 118, 21, 1, '4000000.00', 'Arya Purnama', '0.00', 'Finish'),
(191, '2025-11-29', 122, 5, 1, '2500000.00', 'Aditya Prayoga', '0.00', 'Finish'),
(192, '2025-12-05', 122, 5, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(193, '2025-12-12', 120, 6, 1, '4000000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(194, '2025-12-13', 143, 9, 1, '1800000.00', 'Dennis Eka Putra', '0.00', 'Finish'),
(195, '2026-02-17', 122, 5, 1, '2500000.00', 'Arya Purnama', '0.00', 'Finish'),
(198, '2026-02-19', 143, 11, 1, '2500000.00', 'Dennis Eka Putra', '0.00', 'Finish');

-- --------------------------------------------------------

--
-- Struktur dari tabel `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` int(11) NOT NULL,
  `po_number` varchar(100) NOT NULL,
  `date_received` date NOT NULL,
  `surat_jalan` varchar(100) NOT NULL,
  `po_cust` varchar(100) NOT NULL,
  `so_number` varchar(100) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `po_number`, `date_received`, `surat_jalan`, `po_cust`, `so_number`, `created_by`, `created_at`) VALUES
(3, '0998', '2025-11-05', '8989', '9898', '89800', 47, '2025-11-05 04:46:51'),
(4, 'PO-2025-001', '2025-11-11', '89890', '9898', '898', 47, '2025-11-11 03:02:20'),
(5, 'PO-2025-004', '2025-11-11', '89890', '9898', '89800', 47, '2025-11-11 03:05:28'),
(6, '88', '2025-11-11', 'tjtjt', '989800', '89800', 47, '2025-11-11 04:36:47'),
(7, 'PO-2025-011', '2025-11-24', 'SJ-2025-012', 'CUST-2025-011', 'SO-2025-011', 47, '2025-11-24 14:31:52'),
(8, 'PO-2025-002', '2025-11-25', 'SJ-2025-002', '9898009', 'SO-2025-012', 47, '2025-11-25 04:49:09'),
(9, 'PO-2025-0027', '2025-11-25', 'SJ-2025-0019', 'CUST-2025-0028', 'SO-2025-0018', 47, '2025-11-25 10:48:39'),
(10, 'PO-2025-041', '2026-03-09', 'SJ-2025-0014', 'CUST-2025-0024', 'SO-2025-0014', 47, '2026-03-09 11:55:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `replacement`
--

CREATE TABLE `replacement` (
  `id` int(11) NOT NULL,
  `ink_id` int(11) NOT NULL,
  `printer_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `replacement_date` date NOT NULL,
  `technician` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `report`
--

CREATE TABLE `report` (
  `report_id` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `report_personnel`
--

CREATE TABLE `report_personnel` (
  `id` int(11) NOT NULL,
  `report_id` varchar(20) NOT NULL,
  `personnel_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `report_replacement`
--

CREATE TABLE `report_replacement` (
  `id` int(11) NOT NULL,
  `report_id` int(11) DEFAULT NULL,
  `replacement_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `signers`
--

CREATE TABLE `signers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `company` varchar(150) NOT NULL,
  `position` varchar(100) NOT NULL,
  `type` enum('teknisi','vendor','organik1','organik2') NOT NULL DEFAULT 'teknisi',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `signers`
--

INSERT INTO `signers` (`id`, `name`, `company`, `position`, `type`, `is_active`, `created_at`, `updated_at`) VALUES
(9, 'Alexander Febriano', 'PT Angkasa Pura Indonesia', 'IT NON-PUBLIC SERVICES SUPERVISOR', 'organik2', 1, '2025-11-11 09:23:00', '2025-11-28 07:23:35'),
(10, 'armi', 'pt angkasa pura', 'Admin Project', 'organik1', 0, '2025-11-11 13:47:22', '2025-11-26 04:24:03'),
(11, 'LULU\'UL SUNI FALAHIYAH', 'PT SAMUDERA INTEGRASI GEMILANG', 'ADMIN PROJECT', 'vendor', 1, '2025-11-14 07:37:47', '2025-11-24 15:01:26'),
(12, 'YONNI ARIS', 'PT Angkasa Pura Indonesia', 'IT NON-PUBLIC SERVICES SUPERVISOR', 'organik1', 1, '2025-11-17 07:12:30', '2025-11-28 07:23:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `toner_status`
--

CREATE TABLE `toner_status` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `toner_data` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `toner_status`
--

INSERT INTO `toner_status` (`id`, `user_id`, `toner_data`, `created_at`) VALUES
(12, 27, '{\"row_1761568307118\":{\"printer_id\":\"10\",\"printer_type\":\"armiii\",\"printer_location\":\"audotirium\",\"black_toner\":\"\",\"black_yield\":\"\",\"black_plan\":\"\",\"black_realisasi\":\"\",\"magenta_toner\":\"\",\"magenta_yield\":\"\",\"magenta_plan\":\"\",\"magenta_realisasi\":\"\",\"yellow_toner\":\"\",\"yellow_yield\":\"\",\"yellow_plan\":\"\",\"yellow_realisasi\":\"\",\"cyan_toner\":\"\",\"cyan_yield\":\"\",\"cyan_plan\":\"\",\"cyan_realisasi\":\"\",\"printer_name\":\"armi\"},\"row_1761619592095\":{\"printer_id\":\"5\",\"printer_type\":\"A4 HP ColorJet MFP X57945\",\"printer_location\":\"IT Office\",\"black_toner\":\"\",\"black_yield\":\"\",\"black_plan\":\"\",\"black_realisasi\":\"\",\"magenta_toner\":\"\",\"magenta_yield\":\"\",\"magenta_plan\":\"\",\"magenta_realisasi\":\"\",\"yellow_toner\":\"\",\"yellow_yield\":\"\",\"yellow_plan\":\"\",\"yellow_realisasi\":\"\",\"cyan_toner\":\"\",\"cyan_yield\":\"\",\"cyan_plan\":\"\",\"cyan_realisasi\":\"\",\"printer_name\":\"Printer A4 High Speed\"}}', '2025-10-28 03:46:36'),
(14, 27, '{\"row_1761568307118\":{\"printer_id\":\"10\",\"printer_type\":\"armiii\",\"printer_location\":\"audotirium\",\"black_toner\":\"100\",\"black_yield\":\"54\",\"black_plan\":\"2025-10-22\",\"black_realisasi\":\"\",\"magenta_toner\":\"55\",\"magenta_yield\":\"45\",\"magenta_plan\":\"\",\"magenta_realisasi\":\"\",\"yellow_toner\":\"54\",\"yellow_yield\":\"554\",\"yellow_plan\":\"\",\"yellow_realisasi\":\"\",\"cyan_toner\":\"55\",\"cyan_yield\":\"33\",\"cyan_plan\":\"\",\"cyan_realisasi\":\"\",\"printer_name\":\"armi\"},\"row_1761619592095\":{\"printer_id\":\"5\",\"printer_type\":\"A4 HP ColorJet MFP X57945\",\"printer_location\":\"IT Office\",\"black_toner\":\"44\",\"black_yield\":\"5\",\"black_plan\":\"\",\"black_realisasi\":\"2025-10-07\",\"magenta_toner\":\"55\",\"magenta_yield\":\"54\",\"magenta_plan\":\"\",\"magenta_realisasi\":\"2025-10-14\",\"yellow_toner\":\"54\",\"yellow_yield\":\"55\",\"yellow_plan\":\"\",\"yellow_realisasi\":\"\",\"cyan_toner\":\"55\",\"cyan_yield\":\"33\",\"cyan_plan\":\"2025-10-14\",\"cyan_realisasi\":\"\",\"printer_name\":\"Printer A4 High Speed\"}}', '2025-10-28 04:36:09'),
(16, 47, '{\"row_1761568307118\":{\"printer_id\":\"10\",\"printer_type\":\"A4 HIGH SPEED\",\"printer_location\":\"600LT2-RUMAH-TANGGA\",\"black_toner\":\"100\",\"black_yield\":\"54\",\"black_plan\":\"2025-10-22\",\"black_realisasi\":\"\",\"magenta_toner\":\"55\",\"magenta_yield\":\"45\",\"magenta_plan\":\"\",\"magenta_realisasi\":\"\",\"yellow_toner\":\"54\",\"yellow_yield\":\"554\",\"yellow_plan\":\"\",\"yellow_realisasi\":\"\",\"cyan_toner\":\"55\",\"cyan_yield\":\"33\",\"cyan_plan\":\"\",\"cyan_realisasi\":\"\",\"printer_name\":\"PRINTER 10\"},\"row_1761619592095\":{\"printer_id\":\"5\",\"printer_type\":\"A4 HIGH SPEED\",\"printer_location\":\"600LT3-AFE\",\"black_toner\":\"44\",\"black_yield\":\"5\",\"black_plan\":\"\",\"black_realisasi\":\"2025-10-07\",\"magenta_toner\":\"55\",\"magenta_yield\":\"54\",\"magenta_plan\":\"\",\"magenta_realisasi\":\"2025-10-14\",\"yellow_toner\":\"54\",\"yellow_yield\":\"55\",\"yellow_plan\":\"\",\"yellow_realisasi\":\"\",\"cyan_toner\":\"55\",\"cyan_yield\":\"33\",\"cyan_plan\":\"2025-10-14\",\"cyan_realisasi\":\"\",\"printer_name\":\"PRINTER 05\"}}', '2025-11-03 02:03:08'),
(17, 49, '{\"row_1761568307118\":{\"printer_id\":\"10\",\"printer_type\":\"A4 HIGH SPEED\",\"printer_location\":\"600LT2-RUMAH-TANGGA\",\"black_toner\":\"100\",\"black_yield\":\"54\",\"black_plan\":\"2025-10-22\",\"black_realisasi\":\"\",\"magenta_toner\":\"55\",\"magenta_yield\":\"45\",\"magenta_plan\":\"\",\"magenta_realisasi\":\"\",\"yellow_toner\":\"54\",\"yellow_yield\":\"554\",\"yellow_plan\":\"\",\"yellow_realisasi\":\"\",\"cyan_toner\":\"55\",\"cyan_yield\":\"33\",\"cyan_plan\":\"\",\"cyan_realisasi\":\"\",\"printer_name\":\"PRINTER 10\"},\"row_1761619592095\":{\"printer_id\":\"5\",\"printer_type\":\"A4 HIGH SPEED\",\"printer_location\":\"600LT3-AFE\",\"black_toner\":\"44\",\"black_yield\":\"5\",\"black_plan\":\"\",\"black_realisasi\":\"2025-10-07\",\"magenta_toner\":\"55\",\"magenta_yield\":\"54\",\"magenta_plan\":\"\",\"magenta_realisasi\":\"2025-10-14\",\"yellow_toner\":\"54\",\"yellow_yield\":\"55\",\"yellow_plan\":\"\",\"yellow_realisasi\":\"\",\"cyan_toner\":\"55\",\"cyan_yield\":\"33\",\"cyan_plan\":\"2025-10-14\",\"cyan_realisasi\":\"\",\"printer_name\":\"PRINTER 05\"}}', '2025-11-23 12:27:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `unit_rent`
--

CREATE TABLE `unit_rent` (
  `id` int(11) NOT NULL,
  `unit_id` int(11) DEFAULT NULL,
  `unit_name` varchar(100) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `date` date NOT NULL,
  `rent_date` date NOT NULL,
  `rent_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','inactive','maintenance') DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `unit_rent_monthly`
--

CREATE TABLE `unit_rent_monthly` (
  `id` int(11) NOT NULL,
  `unit_rent_id` int(11) NOT NULL,
  `month` int(2) NOT NULL,
  `year` int(4) NOT NULL,
  `ink_usage` decimal(10,2) DEFAULT 0.00,
  `maintenance_cost` decimal(10,2) DEFAULT 0.00,
  `total_income` decimal(10,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user','super_admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `avatar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `name`, `email`, `password`, `role`, `created_at`, `avatar`) VALUES
(1, 'aslam', 'Aslam', 'aslamggwp@gmail.com', '529ca8050a00180790cf88b63468826a', 'admin', '2025-10-19 09:17:11', NULL),
(37, 'yonni.cgk', 'yonni aris', 'yonni.cukya@gmail.com', 'b71450bdf77bd195502f1502e86515c6', 'admin', '2025-10-28 04:36:24', NULL),
(38, 'sudono.cgk', 'Sudono Syahwal', 'sudono.syahwal@gmail.com', '4e5bb855dd20ab62ffb0b4db2031c933', 'admin', '2025-10-28 04:37:16', NULL),
(39, 'Arya', 'Arya Purnama', 'aryapurnama3204@gmail.com', '6ac2baa0a3870a260f770a7a4eb949e4', 'user', '2025-10-29 03:04:32', NULL),
(43, 'Aditya', 'Aditya Prayoga', 'aditprayoga973@gmail.com', '293bd796745dc1f72a7fa9d08b6dae9a', 'user', '2025-10-29 03:11:36', NULL),
(44, 'Fadly', 'Fadly Ariansyah', 'fadly.ariansyah48@gmail.com', '380fe962561cf26daa6dee86afca7eb4', 'user', '2025-10-29 05:26:06', NULL),
(45, 'Dennis', 'Dennis Eka Putra', 'dennisekaputra5@gmail.com', 'fc19a9bd9c9d3a8c022b63e2ef577fb7', 'user', '2025-10-29 05:27:12', NULL),
(46, 'arief.cgk', 'arief zayn', 'arief@gmail.com', '3fc0a7acf087f549ac2b266baf94b8b1', 'admin', '2025-11-01 15:55:59', NULL),
(47, 'varianarmi.cgk', 'arni', 'varianarmi78@gmail.com', 'fc19a9bd9c9d3a8c022b63e2ef577fb7', 'admin', '2025-11-04 00:53:23', 'avatar_47_1773297867.jpg'),
(48, 'armi', 'armi', 'tizok5175@gmail.com', 'fc19a9bd9c9d3a8c022b63e2ef577fb7', 'user', '2025-11-05 05:15:51', NULL),
(57, 'armi.IT', 'varian', 'varianarmi7s8@gmail.com', 'fc19a9bd9c9d3a8c022b63e2ef577fb7', 'super_admin', '2026-03-12 05:45:07', 'avatar_57_1773297918.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vehicle`
--

CREATE TABLE `vehicle` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL,
  `plate_number` varchar(20) NOT NULL,
  `price` decimal(15,2) DEFAULT 0.00,
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `vehicle`
--

INSERT INTO `vehicle` (`id`, `name`, `type`, `plate_number`, `price`, `is_active`, `created_at`) VALUES
(1, 'TOYOTA AVANZA', 'Car', 'B 1070 VZI', '9700000.00', 0, '2025-10-29 05:19:45'),
(2, 'TOYOTA AVANZA', 'Car', 'B 1070 VZI', '9700000.00', 1, '2025-11-11 01:57:51');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_module` (`module`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_user_action` (`user_id`,`action`),
  ADD KEY `idx_user_module` (`user_id`,`module`),
  ADD KEY `idx_action_date` (`action`,`created_at`);

--
-- Indeks untuk tabel `daily_reports`
--
ALTER TABLE `daily_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_period` (`period_start`,`period_end`);

--
-- Indeks untuk tabel `daily_verification_logs`
--
ALTER TABLE `daily_verification_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `inks`
--
ALTER TABLE `inks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_serial` (`serial_number`),
  ADD KEY `idx_printer_type` (`printer_type`);

--
-- Indeks untuk tabel `inks_old`
--
ALTER TABLE `inks_old`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_serial` (`serial_number`),
  ADD KEY `idx_printer_id` (`printer_id`);

--
-- Indeks untuk tabel `ink_history`
--
ALTER TABLE `ink_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ink_id` (`ink_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indeks untuk tabel `monthly_reports`
--
ALTER TABLE `monthly_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `report_number` (`report_number`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `status` (`status`),
  ADD KEY `verified_by` (`verified_by`),
  ADD KEY `idx_status_date` (`status`,`from_date`,`to_date`),
  ADD KEY `idx_admin` (`admin_id`),
  ADD KEY `idx_verified_by` (`verified_by`);

--
-- Indeks untuk tabel `monthly_verification_logs`
--
ALTER TABLE `monthly_verification_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_id` (`report_id`),
  ADD KEY `idx_from_to_date` (`from_date`,`to_date`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_verified_at` (`verified_at`),
  ADD KEY `idx_report_type` (`report_type`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_token` (`token`),
  ADD KEY `idx_expires` (`expires_at`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indeks untuk tabel `personnel`
--
ALTER TABLE `personnel`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `po_items`
--
ALTER TABLE `po_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `po_id` (`po_id`),
  ADD KEY `printer_id` (`printer_id`),
  ADD KEY `ink_id` (`ink_id`);

--
-- Indeks untuk tabel `printer`
--
ALTER TABLE `printer`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `printer_types`
--
ALTER TABLE `printer_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `printer_type` (`printer_type`),
  ADD KEY `idx_printer_type` (`printer_type`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indeks untuk tabel `process`
--
ALTER TABLE `process`
  ADD PRIMARY KEY (`id`),
  ADD KEY `printer_id` (`printer_id`),
  ADD KEY `ink_id` (`ink_id`);

--
-- Indeks untuk tabel `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `po_number` (`po_number`);

--
-- Indeks untuk tabel `replacement`
--
ALTER TABLE `replacement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ink_id` (`ink_id`),
  ADD KEY `idx_printer_id` (`printer_id`),
  ADD KEY `idx_replacement_date` (`replacement_date`);

--
-- Indeks untuk tabel `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`report_id`);

--
-- Indeks untuk tabel `report_personnel`
--
ALTER TABLE `report_personnel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_id` (`report_id`),
  ADD KEY `personnel_id` (`personnel_id`);

--
-- Indeks untuk tabel `report_replacement`
--
ALTER TABLE `report_replacement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_report_id` (`report_id`),
  ADD KEY `idx_replacement_id` (`replacement_id`);

--
-- Indeks untuk tabel `signers`
--
ALTER TABLE `signers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `toner_status`
--
ALTER TABLE `toner_status`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indeks untuk tabel `unit_rent`
--
ALTER TABLE `unit_rent`
  ADD PRIMARY KEY (`id`),
  ADD KEY `date` (`date`);

--
-- Indeks untuk tabel `unit_rent_monthly`
--
ALTER TABLE `unit_rent_monthly`
  ADD PRIMARY KEY (`id`),
  ADD KEY `unit_rent_id` (`unit_rent_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `unique_email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- Indeks untuk tabel `vehicle`
--
ALTER TABLE `vehicle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT untuk tabel `daily_reports`
--
ALTER TABLE `daily_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT untuk tabel `daily_verification_logs`
--
ALTER TABLE `daily_verification_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=346;

--
-- AUTO_INCREMENT untuk tabel `inks`
--
ALTER TABLE `inks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `inks_old`
--
ALTER TABLE `inks_old`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `ink_history`
--
ALTER TABLE `ink_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `monthly_reports`
--
ALTER TABLE `monthly_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT untuk tabel `monthly_verification_logs`
--
ALTER TABLE `monthly_verification_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `personnel`
--
ALTER TABLE `personnel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `po_items`
--
ALTER TABLE `po_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `printer`
--
ALTER TABLE `printer`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=204;

--
-- AUTO_INCREMENT untuk tabel `printer_types`
--
ALTER TABLE `printer_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `process`
--
ALTER TABLE `process`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=199;

--
-- AUTO_INCREMENT untuk tabel `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `replacement`
--
ALTER TABLE `replacement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `report_personnel`
--
ALTER TABLE `report_personnel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `report_replacement`
--
ALTER TABLE `report_replacement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `signers`
--
ALTER TABLE `signers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `toner_status`
--
ALTER TABLE `toner_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `unit_rent`
--
ALTER TABLE `unit_rent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `unit_rent_monthly`
--
ALTER TABLE `unit_rent_monthly`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT untuk tabel `vehicle`
--
ALTER TABLE `vehicle`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_activity_logs_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_password_resets_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `report_personnel`
--
ALTER TABLE `report_personnel`
  ADD CONSTRAINT `report_personnel_ibfk_1` FOREIGN KEY (`report_id`) REFERENCES `report` (`report_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_personnel_ibfk_2` FOREIGN KEY (`personnel_id`) REFERENCES `personnel` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
