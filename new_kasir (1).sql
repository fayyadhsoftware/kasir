-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 08, 2026 at 09:51 AM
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
-- Database: `new_kasir`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail`, `id_transaksi`, `id_produk`, `harga`, `jumlah`, `subtotal`) VALUES
(9, 4, 1, 5000, 2, 10000),
(10, 4, 2, 3000, 4, 12000),
(11, 4, 3, 1500, 2, 3000),
(12, 5, 5, 120000, 2, 240000),
(13, 5, 3, 1500, 5, 7500),
(14, 5, 2, 3000, 10, 30000),
(15, 6, 5, 120000, 1, 120000),
(16, 6, 3, 1500, 1, 1500),
(17, 6, 2, 3000, 1, 3000),
(18, 7, 5, 120000, 2, 240000),
(19, 7, 3, 1500, 1, 1500),
(20, 7, 2, 3000, 1, 3000),
(21, 8, 5, 120000, 1, 120000),
(22, 8, 3, 1500, 2, 3000),
(23, 8, 2, 3000, 1, 3000),
(24, 9, 5, 120000, 1, 120000),
(25, 9, 3, 1500, 1, 1500),
(26, 9, 2, 3000, 1, 3000),
(27, 10, 3, 1500, 2, 3000),
(28, 11, 5, 120000, 3, 360000),
(29, 12, 3, 1500, 3, 4500),
(30, 13, 5, 120000, 2, 240000),
(31, 13, 3, 1500, 1, 1500),
(32, 13, 2, 3000, 3, 9000);

-- --------------------------------------------------------

--
-- Table structure for table `kasir_detailpenjualan`
--

CREATE TABLE `kasir_detailpenjualan` (
  `DetailID` int(11) NOT NULL,
  `PenjualanID` int(11) DEFAULT NULL,
  `ProdukID` int(11) DEFAULT NULL,
  `JumlahProduk` int(11) DEFAULT NULL,
  `Subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kasir_pelanggan`
--

CREATE TABLE `kasir_pelanggan` (
  `PelangganID` int(11) NOT NULL,
  `NamaPelanggan` varchar(255) DEFAULT NULL,
  `Alamat` text DEFAULT NULL,
  `NomorTelepon` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kasir_penjualan`
--

CREATE TABLE `kasir_penjualan` (
  `PenjualanID` int(11) NOT NULL,
  `TanggalPenjualan` date DEFAULT NULL,
  `TotalHarga` decimal(10,2) DEFAULT NULL,
  `PelangganID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kasir_produk`
--

CREATE TABLE `kasir_produk` (
  `ProdukID` int(11) NOT NULL,
  `NamaProduk` varchar(255) DEFAULT NULL,
  `Harga` decimal(10,2) DEFAULT NULL,
  `Stok` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `harga_jual` int(11) NOT NULL DEFAULT 0,
  `stok` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga_jual`, `stok`, `created_at`) VALUES
(2, 'Pulpen', 3000, 483, '2026-02-06 23:09:14'),
(3, 'Penghapus', 1500, 39, '2026-02-06 23:09:14'),
(5, 'Buku Cetak MTK', 120000, 88, '2026-02-07 18:30:02');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `no_nota` varchar(30) DEFAULT NULL,
  `nama_pelanggan` varchar(100) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `jam_transaksi` time NOT NULL DEFAULT '00:00:00',
  `total_bayar` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tanggal_transaksi` date NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `no_nota`, `nama_pelanggan`, `total`, `id_user`, `tanggal`, `jam_transaksi`, `total_bayar`, `tanggal_transaksi`, `created_at`) VALUES
(4, 'INV-20260207122311', 'puad', NULL, 2, NULL, '00:00:00', 25000.00, '2026-02-07', '2026-02-07 18:23:11'),
(5, 'INV-20260208053921', 'ibnu', NULL, 2, NULL, '00:00:00', 277500.00, '2026-02-08', '2026-02-08 11:39:21'),
(6, 'INV-20260208060735', 'randu', NULL, 2, NULL, '00:00:00', 124500.00, '2026-02-08', '2026-02-08 12:07:35'),
(7, 'INV-20260208074247', 'udin', NULL, 2, NULL, '07:42:47', 244500.00, '2026-02-08', '2026-02-08 13:42:47'),
(8, 'INV-20260208135102', 'luis', NULL, 2, NULL, '13:51:02', 126000.00, '2026-02-08', '2026-02-08 13:51:02'),
(9, 'INV-20260208135725', 'ruis', NULL, 2, NULL, '13:57:25', 124500.00, '2026-02-08', '2026-02-08 13:57:25'),
(10, 'INV-20260208135922', 'ronaldo', NULL, 2, NULL, '13:59:22', 3000.00, '2026-02-08', '2026-02-08 13:59:22'),
(11, 'INV-20260208140643', 'rojiia', NULL, 2, NULL, '14:06:43', 360000.00, '2026-02-08', '2026-02-08 14:06:43'),
(12, 'INV-20260208142025', 'sioman', NULL, 2, NULL, '14:20:25', 4500.00, '2026-02-08', '2026-02-08 14:20:25'),
(13, 'INV-20260208152949', 'moca', NULL, 14, NULL, '15:29:49', 250500.00, '2026-02-08', '2026-02-08 15:29:49');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas') NOT NULL DEFAULT 'petugas',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$nDjTvLtlH/9KPU7n.4qwJOEd0sUCGFzA0dJ213T9IsqzdDOaGv6CG', 'admin', '2026-02-06 16:56:47'),
(2, 'petugas1', '$2y$10$NGKkAFXEVCHHZAtVyHpIROdnNp9Z5hFurJRUR4xsVfOGauLwO6vnO', 'petugas', '2026-02-06 16:56:47'),
(3, 'fayyadh', '$2y$10$dlIe/fWLYZgPyZTZwQE67uHoWocPxhEMuyzOzFb3LJ0h6uMHqpZrq', 'admin', '2026-02-06 16:58:15'),
(14, 'debycantik', '$2y$10$5bG/Z0KsjPfq8wf.q94ry.LyEu.394mL2PBKxzhz6k/GxVqTtSafi', 'petugas', '2026-02-07 06:18:03'),
(15, 'juara', '$2y$10$d6KI5hl27ywPBFwz3/RTCOG6pz8a8BLkj24ccdx9f0oshlZUL7mNa', 'petugas', '2026-02-07 11:34:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `kasir_detailpenjualan`
--
ALTER TABLE `kasir_detailpenjualan`
  ADD PRIMARY KEY (`DetailID`),
  ADD KEY `user_posts` (`ProdukID`),
  ADD KEY `PenjualanID` (`PenjualanID`);

--
-- Indexes for table `kasir_pelanggan`
--
ALTER TABLE `kasir_pelanggan`
  ADD PRIMARY KEY (`PelangganID`);

--
-- Indexes for table `kasir_penjualan`
--
ALTER TABLE `kasir_penjualan`
  ADD PRIMARY KEY (`PenjualanID`),
  ADD KEY `PelangganID` (`PelangganID`);

--
-- Indexes for table `kasir_produk`
--
ALTER TABLE `kasir_produk`
  ADD PRIMARY KEY (`ProdukID`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kasir_detailpenjualan`
--
ALTER TABLE `kasir_detailpenjualan`
  ADD CONSTRAINT `kasir_detailpenjualan_ibfk_1` FOREIGN KEY (`PenjualanID`) REFERENCES `kasir_penjualan` (`PenjualanID`),
  ADD CONSTRAINT `user_posts` FOREIGN KEY (`ProdukID`) REFERENCES `kasir_produk` (`ProdukID`);

--
-- Constraints for table `kasir_penjualan`
--
ALTER TABLE `kasir_penjualan`
  ADD CONSTRAINT `kasir_penjualan_ibfk_1` FOREIGN KEY (`PelangganID`) REFERENCES `kasir_pelanggan` (`PelangganID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
