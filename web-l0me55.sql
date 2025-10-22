-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 07, 2024 at 09:35 AM
-- Server version: 8.0.39-0ubuntu0.22.04.1
-- PHP Version: 8.2.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web-l0me55`
--

-- --------------------------------------------------------

--
-- Table structure for table `bantuan`
--

CREATE TABLE `bantuan` (
  `id` int NOT NULL,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bantuan`
--

INSERT INTO `bantuan` (`id`, `judul`, `deskripsi`, `gambar`) VALUES
(1, 'Petunjuk Penggunaan Aplikasi', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>\r\n<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>', 'assets/images/Gambar-1727672076-465.png');

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `gambar`, `deskripsi`) VALUES
(1, 'assets/images/Gambar-1727670814-509.jpg', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>\r\n<h4>KONTAK</h4>\r\n<p>Email : test@example.com<br>No Telepon : 0812312313</p>');

-- --------------------------------------------------------

--
-- Table structure for table `cluster`
--

CREATE TABLE `cluster` (
  `id` int NOT NULL,
  `siswa_id` int NOT NULL,
  `cluster` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cluster`
--

INSERT INTO `cluster` (`id`, `siswa_id`, `cluster`) VALUES
(26, 1, 3),
(27, 2, 2),
(28, 3, 1),
(29, 4, 1),
(30, 5, 1),
(31, 6, 3),
(33, 8, 3),
(35, 10, 1),
(36, 11, 1),
(37, 12, 1),
(38, 13, 1),
(39, 14, 1),
(40, 15, 1),
(41, 16, 1),
(42, 17, 2),
(43, 18, 1),
(44, 19, 1),
(45, 20, 1),
(46, 21, 1),
(47, 22, 1),
(48, 23, 2),
(49, 24, 1),
(50, 25, 2);

-- --------------------------------------------------------

--
-- Table structure for table `cluster_import`
--

CREATE TABLE `cluster_import` (
  `id` int NOT NULL,
  `klasterisasi_import_id` int NOT NULL,
  `klasterisasi_data_id` int NOT NULL,
  `cluster` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cluster_import`
--

INSERT INTO `cluster_import` (`id`, `klasterisasi_import_id`, `klasterisasi_data_id`, `cluster`) VALUES
(1, 7, 19, 1),
(2, 7, 20, 2),
(3, 7, 21, 3),
(4, 7, 22, 3),
(5, 7, 23, 3),
(6, 7, 24, 3),
(7, 7, 25, 3),
(8, 7, 26, 3),
(9, 7, 27, 3);

-- --------------------------------------------------------

--
-- Table structure for table `hasil_klasterisasi`
--

CREATE TABLE `hasil_klasterisasi` (
  `id` int NOT NULL,
  `klasterisasi_id` int NOT NULL,
  `siswa_id` int NOT NULL,
  `nilai_1` double NOT NULL,
  `nilai_2` double DEFAULT NULL,
  `cluster` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hasil_klasterisasi_import`
--

CREATE TABLE `hasil_klasterisasi_import` (
  `id` int NOT NULL,
  `klasterisasi_import_id` int NOT NULL,
  `klasterisasi_data_id` int NOT NULL,
  `nilai_1` double NOT NULL,
  `nilai_2` double DEFAULT NULL,
  `cluster` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_klasterisasi_import`
--

INSERT INTO `hasil_klasterisasi_import` (`id`, `klasterisasi_import_id`, `klasterisasi_data_id`, `nilai_1`, `nilai_2`, `cluster`) VALUES
(1, 1, 6, 20, NULL, 1),
(2, 1, 7, 30, NULL, 3),
(3, 1, 8, 24, NULL, 1),
(4, 1, 9, 50, NULL, 2),
(5, 1, 10, 33, NULL, 3),
(6, 3, 16, 20, NULL, 1),
(7, 3, 17, 30, NULL, 2),
(8, 3, 18, 24, NULL, 3),
(9, 3, 19, 50, NULL, 2),
(10, 3, 20, 33, NULL, 2),
(11, 4, 21, 20, NULL, 1),
(12, 4, 22, 30, NULL, 3),
(13, 4, 23, 24, NULL, 1),
(14, 4, 24, 50, NULL, 2),
(15, 4, 25, 33, NULL, 3),
(16, 7, 19, 6, NULL, 1),
(17, 7, 20, 4, NULL, 2),
(18, 7, 21, 1, NULL, 3),
(19, 7, 22, 1, NULL, 3),
(20, 7, 23, 1, NULL, 3),
(21, 7, 24, 2, NULL, 3),
(22, 7, 25, 2, NULL, 3),
(23, 7, 26, 2, NULL, 3),
(24, 7, 27, 1, NULL, 3);

-- --------------------------------------------------------

--
-- Table structure for table `kecamatan`
--

CREATE TABLE `kecamatan` (
  `id` int NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kecamatan`
--

INSERT INTO `kecamatan` (`id`, `nama`) VALUES
(1, 'Rantepao'),
(2, 'Buntu Pepasan'),
(3, 'Sesean Suloara'),
(4, 'Tikala'),
(5, 'Kapala Pitu'),
(6, 'Baruppu'),
(7, 'Nanggala'),
(8, 'Buntao'),
(9, 'Tallunglipu'),
(10, 'Dende Piongan Napo'),
(11, 'Sanggalangi'),
(12, 'Awan Rantekarua'),
(13, 'Rantebua'),
(14, 'Bangkelekila'),
(15, 'Tondon'),
(16, 'Kesu'),
(17, 'Sadan'),
(18, 'Sopai'),
(19, 'Bittuang'),
(20, 'Rindingallo'),
(21, 'Balusu'),
(22, 'Bonggakaradeng'),
(26, 'Makale'),
(27, 'Rantetayo'),
(28, 'Mengkendek'),
(30, 'Bone'),
(34, 'Sangalla'),
(40, 'Malangke');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` int NOT NULL,
  `nama_kelas` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`) VALUES
(1, 'XI TRKO A'),
(2, 'XI TKRO B'),
(3, 'XI TBSM'),
(4, 'XI LAS'),
(5, 'XI TITL');

-- --------------------------------------------------------

--
-- Table structure for table `klasterisasi`
--

CREATE TABLE `klasterisasi` (
  `id` int NOT NULL,
  `kelompok` int NOT NULL,
  `c1` int NOT NULL,
  `c2` int NOT NULL,
  `c3` int NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `klasterisasi_data`
--

CREATE TABLE `klasterisasi_data` (
  `id` int NOT NULL,
  `klasterisasi_import_id` int NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `nilai_1` double DEFAULT NULL,
  `nilai_2` double DEFAULT NULL,
  `cluster` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `klasterisasi_data`
--

INSERT INTO `klasterisasi_data` (`id`, `klasterisasi_import_id`, `nama`, `nilai_1`, `nilai_2`, `cluster`) VALUES
(19, 7, 'Rantepao', 6, NULL, NULL),
(20, 7, 'Buntu Pepasan', 4, NULL, NULL),
(21, 7, 'Sesean Suloara', 1, NULL, NULL),
(22, 7, 'Tikala', 1, NULL, NULL),
(23, 7, 'Kapala Pitu', 1, NULL, NULL),
(24, 7, 'Tallunglipu', 2, NULL, NULL),
(25, 7, 'Sanggalangi', 5, NULL, NULL),
(26, 7, 'Kesu', 2, NULL, NULL),
(27, 7, 'Sopai', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `klasterisasi_import`
--

CREATE TABLE `klasterisasi_import` (
  `id` int NOT NULL,
  `kelompok` int NOT NULL,
  `c1` double DEFAULT NULL,
  `c2` double DEFAULT NULL,
  `c3` double DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `klasterisasi_import`
--

INSERT INTO `klasterisasi_import` (`id`, `kelompok`, `c1`, `c2`, `c3`, `status`) VALUES
(7, 1, 6, 4, 2, 'selesai');

-- --------------------------------------------------------

--
-- Table structure for table `setting`
--

CREATE TABLE `setting` (
  `id` int NOT NULL,
  `nama_website` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  `logo_website` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  `favicon_website` varchar(250) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `setting`
--

INSERT INTO `setting` (`id`, `nama_website`, `logo_website`, `favicon_website`) VALUES
(1, 'Klasterisasi', 'assets/images/Logo-1727670067-254.jpg', 'assets/images/Favicon-1688483992-819.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `kecamatan_id` int NOT NULL,
  `nama_lengkap` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `jenis_kelamin` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `kelas_id`, `kecamatan_id`, `nama_lengkap`, `jenis_kelamin`, `alamat`) VALUES
(1, 1, 14, 'AGUSTINUS BULAN', 'Laki-Laki', 'To\'yasa Akung'),
(2, 1, 1, 'ALAN OKTOVIANUS PALEMBANGAN', 'Laki-Laki', 'Lemba Keramat'),
(3, 1, 5, 'ALFREDO AGUS TUMANAN', 'Laki-Laki', 'Ke\'pe\' Kapala Pitu'),
(4, 1, 4, 'ALVAIKAL', 'Laki-Laki', 'Tikala'),
(5, 1, 8, 'ARIS NOPA', 'Laki-Laki', 'La\'bo\''),
(6, 1, 13, 'AXSEL TONAPA', 'Laki-Laki', 'Buangin'),
(8, 1, 15, 'DEAN BAYU PAKONGLE', 'Laki-Laki', 'Tondon Matallo'),
(10, 1, 7, 'ERSON LA\'BI', 'Laki-Laki', 'Karre'),
(11, 1, 5, 'FADLY RIZKI LERIAN', 'Laki-Laki', 'Sereale'),
(12, 1, 4, 'FERDINAN BRAYN SALAMONY', 'Laki-Laki', 'Barana\''),
(13, 1, 7, 'FIRDAN MANGINDAN', 'Laki-Laki', 'Nanggala'),
(14, 1, 7, 'GABRIEL OTTO PATADANG', 'Laki-Laki', 'Nanggala'),
(15, 1, 3, 'HENDRA SAPU', 'Laki-Laki', 'Batutumonga'),
(16, 1, 7, 'IKAEL PASINO', 'Laki-Laki', 'Karre Penanian'),
(17, 1, 1, 'JACKSON PATULAK', 'Laki-Laki', 'Jl. Serang'),
(18, 1, 7, 'JEM TANDIARA', 'Laki-Laki', 'Pasele'),
(19, 1, 4, 'JERLIAN SEKO PATODING', 'Perempuan', 'Sumpia'),
(20, 1, 7, 'JERY', 'Laki-Laki', 'Karre Penanian'),
(21, 1, 6, 'JOHANIS SILAS', 'Laki-Laki', 'Ba\'lele'),
(22, 1, 2, 'JUSTIN JUFRI', 'Laki-Laki', 'Buntu Pepasan'),
(23, 1, 1, 'PETRUS ILENAPO WERANG', 'Laki-Laki', 'Toraja Utara'),
(24, 1, 3, 'PETRUS RENDI SILAMBI', 'Laki-Laki', 'Bori\''),
(25, 1, 1, 'RAMALUDIN BETRAN WIJAYA', 'Laki-Laki', 'Toraja Utara');

-- --------------------------------------------------------

--
-- Table structure for table `siswa_import`
--

CREATE TABLE `siswa_import` (
  `id` int NOT NULL,
  `siswa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `kecamatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `klasterisasi_import_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa_import`
--

INSERT INTO `siswa_import` (`id`, `siswa`, `kecamatan`, `klasterisasi_import_id`) VALUES
(231, 'ADRIANO PATRA ALAM LESSY', 'Rantepao', 7),
(232, 'AGUSTINUS TANDI PATODING', 'Sanggalangi\' ', 7),
(233, 'ALBERT BIRI\'', 'Rantepao', 7),
(234, 'ALDO MAEL TAMPANG', 'Tallunglipu\'', 7),
(235, 'ALFRED NAHUM SERU', 'Buntu Pepasan', 7),
(236, 'ANDRIAN BATO\' GALLARAN', 'Sanggalangi\'', 7),
(237, 'ARDIVIANUS PARENGA', 'Sanggalangi\'', 7),
(238, 'ASYER DIANG', 'Rantepao', 7),
(239, 'AWINDRA TANDI DATU', 'Buntu Pepasan', 7),
(240, 'BILLY HESKEY', 'Kesu', 7),
(241, 'EGA LOLO', 'Buntu Pepasan ', 7),
(242, 'ERIK', 'Sopai', 7),
(243, 'ERLAN BENTENG MANURUN', 'Rantepao', 7),
(244, 'FAISAL ABRAHAM', 'Buntu Pepasan', 7),
(245, 'FAREL BRYAN SEMUEL DUPA', 'Rantepao', 7),
(246, 'FHARIL KELO\'', 'Kesu\'', 7),
(247, 'FRENGKY DONDAN', 'Tikala', 7),
(248, 'GEVIN PAKIDING', 'Rantepao', 7),
(249, 'IKNACIUS NOBER', 'Tallunglipu', 7),
(250, 'IWALDI PATANGKO', 'Sanggalangi\'', 7),
(251, 'JOINICIUS PASALIN', 'Sanggalangi\'', 7),
(252, 'NELSON TARU\' ALLO', 'Kapala Pitu', 7),
(253, 'SION PALULUN', 'Sesean Suloara\'', 7);

-- --------------------------------------------------------

--
-- Table structure for table `tahap`
--

CREATE TABLE `tahap` (
  `id` int NOT NULL,
  `klasterisasi_id` int NOT NULL,
  `nilai_1_c1` double NOT NULL,
  `nilai_2_c1` double DEFAULT NULL,
  `nilai_1_c2` double NOT NULL,
  `nilai_2_c2` double DEFAULT NULL,
  `nilai_1_c3` double NOT NULL,
  `nilai_2_c3` double DEFAULT NULL,
  `tahap` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tahap_import`
--

CREATE TABLE `tahap_import` (
  `id` int NOT NULL,
  `klasterisasi_import_id` int NOT NULL,
  `nilai_1_c1` double NOT NULL,
  `nilai_2_c1` double NOT NULL,
  `nilai_1_c2` double NOT NULL,
  `nilai_2_c2` double NOT NULL,
  `nilai_1_c3` double NOT NULL,
  `nilai_2_c3` double NOT NULL,
  `tahap` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tahap_import`
--

INSERT INTO `tahap_import` (`id`, `klasterisasi_import_id`, `nilai_1_c1`, `nilai_2_c1`, `nilai_1_c2`, `nilai_2_c2`, `nilai_1_c3`, `nilai_2_c3`, `tahap`) VALUES
(1, 1, 20, 0, 30, 0, 24, 0, 1),
(2, 1, 20, 0, 37.666666666667, 0, 24, 0, 2),
(3, 1, 20, 0, 41.5, 0, 27, 0, 3),
(4, 1, 20, 0, 50, 0, 29, 0, 4),
(5, 1, 22, 0, 50, 0, 31.5, 0, 5),
(6, 3, 20, 0, 30, 0, 24, 0, 1),
(7, 3, 20, 0, 37.666666666667, 0, 24, 0, 2),
(8, 3, 20, 0, 37.666666666667, 0, 24, 0, 6),
(9, 3, 20, 0, 37.666666666667, 0, 24, 0, 7),
(10, 3, 20, 0, 37.666666666667, 0, 24, 0, 8),
(11, 3, 20, 0, 37.666666666667, 0, 24, 0, 9),
(12, 3, 20, 0, 37.666666666667, 0, 24, 0, 10),
(13, 4, 20, 0, 30, 0, 24, 0, 1),
(14, 4, 20, 0, 37.666666666667, 0, 24, 0, 2),
(17, 4, 20, 0, 41.5, 0, 27, 0, 3),
(18, 4, 20, 0, 50, 0, 29, 0, 4),
(19, 4, 22, 0, 50, 0, 31.5, 0, 5),
(20, 10, 4, 0, 2, 0, 6, 0, 1),
(21, 10, 4, 0, 1.3333333333333, 0, 6, 0, 2),
(22, 10, 4, 0, 1.3333333333333, 0, 6, 0, 3),
(23, 7, 6, 0, 4, 0, 2, 0, 1),
(24, 7, 6, 0, 4, 0, 1.3333333333333, 0, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tentang`
--

CREATE TABLE `tentang` (
  `id` int NOT NULL,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tentang`
--

INSERT INTO `tentang` (`id`, `judul`, `deskripsi`, `gambar`) VALUES
(2, 'K - Means Clustering App', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>\r\n<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>', 'assets/images/Gambar-1727670278-543.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `nama` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  `level` enum('Superadmin','Administrator') COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `email`, `password`, `level`, `created_at`, `updated_at`) VALUES
(1, 'Superadmin', 'superadmin@gmail.com', '25d55ad283aa400af464c76d713c07ad', 'Superadmin', '2023-06-22 04:46:15', '2023-06-22 04:46:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bantuan`
--
ALTER TABLE `bantuan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cluster`
--
ALTER TABLE `cluster`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cluster_siswa_id` (`siswa_id`);

--
-- Indexes for table `cluster_import`
--
ALTER TABLE `cluster_import`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hasil_klasterisasi`
--
ALTER TABLE `hasil_klasterisasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_klasterisasi_klasterisasi_id` (`klasterisasi_id`);

--
-- Indexes for table `hasil_klasterisasi_import`
--
ALTER TABLE `hasil_klasterisasi_import`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kecamatan`
--
ALTER TABLE `kecamatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `klasterisasi`
--
ALTER TABLE `klasterisasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `klasterisasi_data`
--
ALTER TABLE `klasterisasi_data`
  ADD PRIMARY KEY (`id`),
  ADD KEY `klasterisasi_data_import_id` (`klasterisasi_import_id`);

--
-- Indexes for table `klasterisasi_import`
--
ALTER TABLE `klasterisasi_import`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siswa_kelas_id` (`kelas_id`),
  ADD KEY `siswa_kecamatan_id` (`kecamatan_id`);

--
-- Indexes for table `siswa_import`
--
ALTER TABLE `siswa_import`
  ADD PRIMARY KEY (`id`),
  ADD KEY `klasterisasi_import_id` (`klasterisasi_import_id`);

--
-- Indexes for table `tahap`
--
ALTER TABLE `tahap`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tahap_klasterisasi_id` (`klasterisasi_id`);

--
-- Indexes for table `tahap_import`
--
ALTER TABLE `tahap_import`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tentang`
--
ALTER TABLE `tentang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bantuan`
--
ALTER TABLE `bantuan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cluster`
--
ALTER TABLE `cluster`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `cluster_import`
--
ALTER TABLE `cluster_import`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `hasil_klasterisasi`
--
ALTER TABLE `hasil_klasterisasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `hasil_klasterisasi_import`
--
ALTER TABLE `hasil_klasterisasi_import`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `kecamatan`
--
ALTER TABLE `kecamatan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `klasterisasi`
--
ALTER TABLE `klasterisasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `klasterisasi_data`
--
ALTER TABLE `klasterisasi_data`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `klasterisasi_import`
--
ALTER TABLE `klasterisasi_import`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `setting`
--
ALTER TABLE `setting`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `siswa_import`
--
ALTER TABLE `siswa_import`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=254;

--
-- AUTO_INCREMENT for table `tahap`
--
ALTER TABLE `tahap`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `tahap_import`
--
ALTER TABLE `tahap_import`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tentang`
--
ALTER TABLE `tentang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cluster`
--
ALTER TABLE `cluster`
  ADD CONSTRAINT `cluster_siswa_id` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hasil_klasterisasi`
--
ALTER TABLE `hasil_klasterisasi`
  ADD CONSTRAINT `hasil_klasterisasi_klasterisasi_id` FOREIGN KEY (`klasterisasi_id`) REFERENCES `klasterisasi` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `klasterisasi_data`
--
ALTER TABLE `klasterisasi_data`
  ADD CONSTRAINT `klasterisasi_data_import_id` FOREIGN KEY (`klasterisasi_import_id`) REFERENCES `klasterisasi_import` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_kecamatan_id` FOREIGN KEY (`kecamatan_id`) REFERENCES `kecamatan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `siswa_kelas_id` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `siswa_import`
--
ALTER TABLE `siswa_import`
  ADD CONSTRAINT `klasterisasi_import_id` FOREIGN KEY (`klasterisasi_import_id`) REFERENCES `klasterisasi_import` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Constraints for table `tahap`
--
ALTER TABLE `tahap`
  ADD CONSTRAINT `tahap_klasterisasi_id` FOREIGN KEY (`klasterisasi_id`) REFERENCES `klasterisasi` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
