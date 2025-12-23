-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2025 at 06:50 AM
-- Server version: 8.0.30
-- PHP Version: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mie_juara`
--
CREATE DATABASE IF NOT EXISTS `mie_juara` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `mie_juara`;

-- --------------------------------------------------------

--
-- Table structure for table `jenis_meja`
--

CREATE TABLE `jenis_meja` (
  `ID_MEJA` varchar(20) NOT NULL,
  `NO_MEJA` int DEFAULT NULL,
  `KAPASITAS_MEJA` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `memesan`
--

CREATE TABLE `memesan` (
  `ID_PEMESANAN` varchar(20) NOT NULL,
  `ID_PELANGGAN` varchar(20) NOT NULL,
  `ID_MEJA` varchar(20) DEFAULT NULL,
  `TANGGAL_PESAN` datetime DEFAULT NULL,
  `JUMLAH_PESANAN` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `memesan_menu`
--

CREATE TABLE `memesan_menu` (
  `ID_PEMESANAN` varchar(20) NOT NULL,
  `ID_MENU` varchar(20) NOT NULL,
  `JUMLAH_MENU` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `ID_MENU` varchar(20) NOT NULL,
  `NAMA_MENU` varchar(20) DEFAULT NULL,
  `JENIS_MENU` varchar(10) DEFAULT NULL,
  `DESKRIPSI_MENU` longtext,
  `HARGA_MENU` int DEFAULT NULL,
  `KODE_MENU` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `ID_PELANGGAN` varchar(20) NOT NULL,
  `NAMA_PELANGGAN` varchar(35) DEFAULT NULL,
  `MEMBERSHIP_PELANGGAN` tinyint(1) DEFAULT NULL,
  `NOHP_PELANGGAN` varchar(15) DEFAULT NULL,
  `ALAMAT_PELANGGAN` longtext,
  `EMAIL_PELANGGAN` varchar(20) DEFAULT NULL,
  `JENIS_KELAMIN_PELANGGAN` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelayan`
--

CREATE TABLE `pelayan` (
  `ID_PELAYAN` varchar(20) NOT NULL,
  `NAMA_PELAYAN` varchar(20) DEFAULT NULL,
  `JABATAN_PELAYAN` varchar(10) DEFAULT NULL,
  `NOHP_PELAYAN` varchar(15) DEFAULT NULL,
  `EMAIL_PELAYAN` varchar(20) DEFAULT NULL,
  `GAJI_PELAYAN` float(10,0) DEFAULT NULL,
  `JENIS_KELAMIN_PELAYAN` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelayan_melayani_pemesanan`
--

CREATE TABLE `pelayan_melayani_pemesanan` (
  `ID_PELAYAN` varchar(20) NOT NULL,
  `ID_PEMESANAN` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `ID_PEMBAYARAN` varchar(20) NOT NULL,
  `ID_PELANGGAN` varchar(20) NOT NULL,
  `ID_PELAYAN` varchar(20) NOT NULL,
  `TOTAL_PEMBAYARAN` float(15,0) DEFAULT NULL,
  `METODE_PEMBAYARAN` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan_online`
--

CREATE TABLE `pemesanan_online` (
  `ID_PEMESANAN_ONLINE` varchar(20) NOT NULL,
  `NO_ANTRIAN` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan_online_memesan_menu`
--

CREATE TABLE `pemesanan_online_memesan_menu` (
  `ID_PEMESANAN_ONLINE` varchar(20) NOT NULL,
  `ID_MENU` varchar(20) NOT NULL,
  `JUMLAH_PESANAN_ONLINE` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `platform`
--

CREATE TABLE `platform` (
  `ID_PLATFORM` varchar(20) NOT NULL,
  `GRABFOOD` tinyint(1) DEFAULT NULL,
  `GOFOOD` tinyint(1) DEFAULT NULL,
  `SHOPEEFOOD` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `platform_memesan_pemesanan_online`
--

CREATE TABLE `platform_memesan_pemesanan_online` (
  `ID_PLATFORM` varchar(20) NOT NULL,
  `ID_PEMESANAN_ONLINE` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jenis_meja`
--
ALTER TABLE `jenis_meja`
  ADD PRIMARY KEY (`ID_MEJA`);

--
-- Indexes for table `memesan`
--
ALTER TABLE `memesan`
  ADD PRIMARY KEY (`ID_PEMESANAN`),
  ADD KEY `FK_MEMESAN_MEMESAN_M_JENIS_ME` (`ID_MEJA`),
  ADD KEY `FK_MEMESAN_PELANGGAN_PELANGGA` (`ID_PELANGGAN`);

--
-- Indexes for table `memesan_menu`
--
ALTER TABLE `memesan_menu`
  ADD PRIMARY KEY (`ID_PEMESANAN`,`ID_MENU`),
  ADD KEY `FK_MEMESAN__MEMESAN_M_MENU` (`ID_MENU`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`ID_MENU`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`ID_PELANGGAN`);

--
-- Indexes for table `pelayan`
--
ALTER TABLE `pelayan`
  ADD PRIMARY KEY (`ID_PELAYAN`);

--
-- Indexes for table `pelayan_melayani_pemesanan`
--
ALTER TABLE `pelayan_melayani_pemesanan`
  ADD PRIMARY KEY (`ID_PELAYAN`,`ID_PEMESANAN`),
  ADD KEY `FK_PELAYAN__PELAYAN_M_MEMESAN` (`ID_PEMESANAN`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`ID_PEMBAYARAN`),
  ADD KEY `FK_PEMBAYAR_PELANGGAN_PELANGGA` (`ID_PELANGGAN`),
  ADD KEY `FK_PEMBAYAR_PELAYAN_M_PELAYAN` (`ID_PELAYAN`);

--
-- Indexes for table `pemesanan_online`
--
ALTER TABLE `pemesanan_online`
  ADD PRIMARY KEY (`ID_PEMESANAN_ONLINE`);

--
-- Indexes for table `pemesanan_online_memesan_menu`
--
ALTER TABLE `pemesanan_online_memesan_menu`
  ADD PRIMARY KEY (`ID_PEMESANAN_ONLINE`,`ID_MENU`),
  ADD KEY `FK_PEMESANA_PEMESANAN_MENU` (`ID_MENU`);

--
-- Indexes for table `platform`
--
ALTER TABLE `platform`
  ADD PRIMARY KEY (`ID_PLATFORM`);

--
-- Indexes for table `platform_memesan_pemesanan_online`
--
ALTER TABLE `platform_memesan_pemesanan_online`
  ADD PRIMARY KEY (`ID_PLATFORM`,`ID_PEMESANAN_ONLINE`),
  ADD KEY `FK_PLATFORM_PLATFORM__PEMESANA` (`ID_PEMESANAN_ONLINE`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `memesan`
--
ALTER TABLE `memesan`
  ADD CONSTRAINT `FK_MEMESAN_MEMESAN_M_JENIS_ME` FOREIGN KEY (`ID_MEJA`) REFERENCES `jenis_meja` (`ID_MEJA`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `FK_MEMESAN_PELANGGAN_PELANGGA` FOREIGN KEY (`ID_PELANGGAN`) REFERENCES `pelanggan` (`ID_PELANGGAN`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `memesan_menu`
--
ALTER TABLE `memesan_menu`
  ADD CONSTRAINT `FK_MEMESAN__MEMESAN_M_MEMESAN` FOREIGN KEY (`ID_PEMESANAN`) REFERENCES `memesan` (`ID_PEMESANAN`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `FK_MEMESAN__MEMESAN_M_MENU` FOREIGN KEY (`ID_MENU`) REFERENCES `menu` (`ID_MENU`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `pelayan_melayani_pemesanan`
--
ALTER TABLE `pelayan_melayani_pemesanan`
  ADD CONSTRAINT `FK_PELAYAN__PELAYAN_M_MEMESAN` FOREIGN KEY (`ID_PEMESANAN`) REFERENCES `memesan` (`ID_PEMESANAN`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `FK_PELAYAN__PELAYAN_M_PELAYAN` FOREIGN KEY (`ID_PELAYAN`) REFERENCES `pelayan` (`ID_PELAYAN`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `FK_PEMBAYAR_PELANGGAN_PELANGGA` FOREIGN KEY (`ID_PELANGGAN`) REFERENCES `pelanggan` (`ID_PELANGGAN`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `FK_PEMBAYAR_PELAYAN_M_PELAYAN` FOREIGN KEY (`ID_PELAYAN`) REFERENCES `pelayan` (`ID_PELAYAN`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `pemesanan_online_memesan_menu`
--
ALTER TABLE `pemesanan_online_memesan_menu`
  ADD CONSTRAINT `FK_PEMESANA_PEMESANAN_MENU` FOREIGN KEY (`ID_MENU`) REFERENCES `menu` (`ID_MENU`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `FK_PEMESANA_PEMESANAN_PEMESANA` FOREIGN KEY (`ID_PEMESANAN_ONLINE`) REFERENCES `pemesanan_online` (`ID_PEMESANAN_ONLINE`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `platform_memesan_pemesanan_online`
--
ALTER TABLE `platform_memesan_pemesanan_online`
  ADD CONSTRAINT `FK_PLATFORM_PLATFORM__PEMESANA` FOREIGN KEY (`ID_PEMESANAN_ONLINE`) REFERENCES `pemesanan_online` (`ID_PEMESANAN_ONLINE`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `FK_PLATFORM_PLATFORM__PLATFORM` FOREIGN KEY (`ID_PLATFORM`) REFERENCES `platform` (`ID_PLATFORM`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
