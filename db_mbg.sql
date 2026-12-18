-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 05:36 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_mbg`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id_bahan` int(11) NOT NULL,
  `nama_bahan` varchar(100) NOT NULL,
  `satuan` enum('kg','liter','butir','buah') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bahan_baku`
--

INSERT INTO `bahan_baku` (`id_bahan`, `nama_bahan`, `satuan`) VALUES
(1, 'Beras', 'kg'),
(2, 'Ayam', 'kg'),
(3, 'Bayam', 'kg'),
(4, 'Pisang', 'kg'),
(5, 'Telur', 'butir'),
(6, 'Kangkung', 'kg'),
(7, 'Jeruk', 'buah'),
(8, 'Ikan', 'kg'),
(9, 'Tahu', 'kg'),
(10, 'Minyak goreng', 'liter');

-- --------------------------------------------------------

--
-- Table structure for table `dapur_umum`
--

CREATE TABLE `dapur_umum` (
  `id_sppg` int(11) NOT NULL,
  `nama_sppg` varchar(100) NOT NULL,
  `alamat_sppg` varchar(255) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dapur_umum`
--

INSERT INTO `dapur_umum` (`id_sppg`, `nama_sppg`, `alamat_sppg`, `no_telepon`) VALUES
(1, 'SPPG Wonokromo 01', 'Jl. Wonokromo No. 12, Surabaya', '031-5551001'),
(2, 'SPPG Rungkut 02', 'Jl. Rungkut Industri No. 5, Surabaya', '031-5551002');

-- --------------------------------------------------------

--
-- Table structure for table `detail_menu_bahan`
--

CREATE TABLE `detail_menu_bahan` (
  `id_paket` int(11) NOT NULL,
  `id_bahan` int(11) NOT NULL,
  `jumlah_bahan_per_porsi` decimal(10,4) NOT NULL
) ;

--
-- Dumping data for table `detail_menu_bahan`
--

INSERT INTO `detail_menu_bahan` (`id_paket`, `id_bahan`, `jumlah_bahan_per_porsi`) VALUES
(1, 1, 0.1000),
(1, 2, 0.0800),
(1, 3, 0.0500),
(1, 4, 0.1000),
(1, 10, 0.0100),
(2, 1, 0.1000),
(2, 5, 1.0000),
(2, 6, 0.0500),
(2, 7, 1.0000),
(2, 10, 0.0100),
(3, 1, 0.1000),
(3, 8, 0.0800),
(3, 9, 0.0400),
(3, 10, 0.0100);

-- --------------------------------------------------------

--
-- Table structure for table `paket_menu`
--

CREATE TABLE `paket_menu` (
  `id_paket` int(11) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket_menu`
--

INSERT INTO `paket_menu` (`id_paket`, `nama_paket`, `keterangan`, `status_aktif`) VALUES
(1, 'Paket A - Ayam Goreng', 'Nasi, ayam goreng, sayur bayam, pisang', 1),
(2, 'Paket B - Telur Balado', 'Nasi, telur balado, tumis kangkung, jeruk', 1),
(3, 'Paket C - Ikan Kuah Kuning', 'Nasi, ikan kuah kuning, tahu, semangka', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pengiriman_harian`
--

CREATE TABLE `pengiriman_harian` (
  `id_pengiriman` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `id_sppg` int(11) NOT NULL,
  `id_sekolah` int(11) NOT NULL,
  `id_paket` int(11) NOT NULL,
  `porsi_terkirim` int(11) NOT NULL,
  `porsi_diterima` int(11) DEFAULT NULL
) ;

--
-- Dumping data for table `pengiriman_harian`
--

INSERT INTO `pengiriman_harian` (`id_pengiriman`, `tanggal`, `id_sppg`, `id_sekolah`, `id_paket`, `porsi_terkirim`, `porsi_diterima`) VALUES
(1, '2026-12-07', 1, 1, 1, 300, 300),
(2, '2026-12-07', 1, 2, 1, 250, 248),
(3, '2026-12-07', 2, 3, 2, 400, 400),
(4, '2026-12-08', 1, 1, 2, 300, 295),
(5, '2026-12-08', 2, 4, 3, 500, 500),
(6, '2026-12-09', 1, 2, 3, 250, 250),
(7, '2026-12-10', 1, 1, 1, 300, NULL),
(8, '2026-12-10', 2, 3, 2, 400, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_alergi`
--

CREATE TABLE `riwayat_alergi` (
  `id_riwayat` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `nama_alergen` varchar(100) NOT NULL,
  `tanggal_dicatat` date NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `catatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_alergi`
--

INSERT INTO `riwayat_alergi` (`id_riwayat`, `id_siswa`, `nama_alergen`, `tanggal_dicatat`, `status_aktif`, `catatan`) VALUES
(1, 1, 'Kacang tanah', '2026-07-20', 1, 'Reaksi kulit ringan'),
(2, 1, 'Udang', '2026-09-05', 1, NULL),
(3, 2, 'Telur', '2026-07-22', 1, NULL),
(4, 4, 'Susu sapi', '2026-08-10', 0, 'Sudah tidak alergi menurut dokter');

-- --------------------------------------------------------

--
-- Table structure for table `sekolah_penerima`
--

CREATE TABLE `sekolah_penerima` (
  `id_sekolah` int(11) NOT NULL,
  `nama_sekolah` varchar(100) NOT NULL,
  `alamat_sekolah` varchar(255) NOT NULL,
  `jenjang` enum('SD','SMP','SMA','SMK') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sekolah_penerima`
--

INSERT INTO `sekolah_penerima` (`id_sekolah`, `nama_sekolah`, `alamat_sekolah`, `jenjang`) VALUES
(1, 'SDN Wonokromo 1', 'Jl. Wonokromo Baru No. 3, Surabaya', 'SD'),
(2, 'SDN Jagir 2', 'Jl. Jagir Wonokromo No. 8, Surabaya', 'SD'),
(3, 'SMPN 5 Surabaya', 'Jl. Pemuda No. 22, Surabaya', 'SMP'),
(4, 'SMAN 9 Surabaya', 'Jl. Jawa No. 15, Surabaya', 'SMA');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `id_sekolah` int(11) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `kelas` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `id_sekolah`, `nama_siswa`, `kelas`) VALUES
(1, 1, 'Ahmad Fauzi', '4A'),
(2, 1, 'Siti Aisyah', '5B'),
(3, 2, 'Budi Santoso', '3A'),
(4, 3, 'Dewi Lestari', '8C'),
(5, 4, 'Rizky Pratama', '10A');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id_bahan`);

--
-- Indexes for table `dapur_umum`
--
ALTER TABLE `dapur_umum`
  ADD PRIMARY KEY (`id_sppg`);

--
-- Indexes for table `detail_menu_bahan`
--
ALTER TABLE `detail_menu_bahan`
  ADD PRIMARY KEY (`id_paket`,`id_bahan`),
  ADD KEY `fk_dmb_bahan` (`id_bahan`);

--
-- Indexes for table `paket_menu`
--
ALTER TABLE `paket_menu`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indexes for table `pengiriman_harian`
--
ALTER TABLE `pengiriman_harian`
  ADD PRIMARY KEY (`id_pengiriman`),
  ADD UNIQUE KEY `uq_kirim` (`tanggal`,`id_sekolah`,`id_paket`),
  ADD KEY `fk_kirim_sppg` (`id_sppg`),
  ADD KEY `fk_kirim_sekolah` (`id_sekolah`),
  ADD KEY `fk_kirim_paket` (`id_paket`);

--
-- Indexes for table `riwayat_alergi`
--
ALTER TABLE `riwayat_alergi`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `fk_alergi_siswa` (`id_siswa`);

--
-- Indexes for table `sekolah_penerima`
--
ALTER TABLE `sekolah_penerima`
  ADD PRIMARY KEY (`id_sekolah`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD KEY `fk_siswa_sekolah` (`id_sekolah`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id_bahan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `dapur_umum`
--
ALTER TABLE `dapur_umum`
  MODIFY `id_sppg` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `paket_menu`
--
ALTER TABLE `paket_menu`
  MODIFY `id_paket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengiriman_harian`
--
ALTER TABLE `pengiriman_harian`
  MODIFY `id_pengiriman` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_alergi`
--
ALTER TABLE `riwayat_alergi`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sekolah_penerima`
--
ALTER TABLE `sekolah_penerima`
  MODIFY `id_sekolah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_menu_bahan`
--
ALTER TABLE `detail_menu_bahan`
  ADD CONSTRAINT `fk_dmb_bahan` FOREIGN KEY (`id_bahan`) REFERENCES `bahan_baku` (`id_bahan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_dmb_paket` FOREIGN KEY (`id_paket`) REFERENCES `paket_menu` (`id_paket`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengiriman_harian`
--
ALTER TABLE `pengiriman_harian`
  ADD CONSTRAINT `fk_kirim_paket` FOREIGN KEY (`id_paket`) REFERENCES `paket_menu` (`id_paket`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kirim_sekolah` FOREIGN KEY (`id_sekolah`) REFERENCES `sekolah_penerima` (`id_sekolah`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kirim_sppg` FOREIGN KEY (`id_sppg`) REFERENCES `dapur_umum` (`id_sppg`) ON UPDATE CASCADE;

--
-- Constraints for table `riwayat_alergi`
--
ALTER TABLE `riwayat_alergi`
  ADD CONSTRAINT `fk_alergi_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `fk_siswa_sekolah` FOREIGN KEY (`id_sekolah`) REFERENCES `sekolah_penerima` (`id_sekolah`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
