-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 14, 2026 at 02:32 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_reserhotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id_kamar` int NOT NULL,
  `nama_kamar` varchar(100) NOT NULL,
  `tipe_kamar` varchar(50) NOT NULL,
  `harga_per_malam` decimal(10,2) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `stok` int DEFAULT '5',
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id_kamar`, `nama_kamar`, `tipe_kamar`, `harga_per_malam`, `gambar`, `stok`, `deskripsi`) VALUES
(1, 'Cozy Standard Room', 'Standard', 500000.00, 'cozy.jpg', 5, 'Kamar nyaman dengan fasilitas standar, cocok untuk backpacker atau transit.'),
(2, 'Duo Deluxe Room', 'Deluxe', 850000.00, 'duo.jpg', 5, 'Kamar lebih luas dengan pemandangan kota dan fasilitas tambahan.'),
(3, 'Luxury Suite Room', 'Suite', 1500000.00, 'lux.jpg', 5, 'Pengalaman menginap mewah dengan fasilitas premium dan pelayanan eksklusif.');

-- --------------------------------------------------------

--
-- Table structure for table `pesan`
--

CREATE TABLE `pesan` (
  `id_pesan` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `nama_pengirim` varchar(100) NOT NULL,
  `email_pengirim` varchar(100) NOT NULL,
  `isi_pesan` text NOT NULL,
  `balasan` text,
  `tgl_kirim` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status_pesan` enum('Menunggu','Dibalas') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pesan`
--

INSERT INTO `pesan` (`id_pesan`, `id_user`, `nama_pengirim`, `email_pengirim`, `isi_pesan`, `balasan`, `tgl_kirim`, `status_pesan`) VALUES
(2, 5, 'Hanan Rijalul', 'han@gmail.com', 'haiiii', 'iyahhh', '2026-01-14 22:31:44', 'Dibalas'),
(3, 8, 'Rangga Wibu', 'Rangga@gmail.com', 'Kamar nya oke bau pandan', 'sebaiknya jangan gegabah', '2026-01-15 05:29:27', 'Dibalas'),
(5, 9, 'Nugroho Saputra Jati', 'nugi@gmail.com', 'halo admin saya ingin membatalkan pesanan kamar saya', NULL, '2026-01-19 07:47:57', 'Menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int NOT NULL,
  `id_user` int NOT NULL,
  `id_kamar` int NOT NULL,
  `tgl_checkin` date NOT NULL,
  `tgl_checkout` date NOT NULL,
  `jumlah_kamar` int NOT NULL,
  `total_biaya` decimal(12,2) NOT NULL,
  `sarapan` tinyint(1) DEFAULT '0',
  `status` enum('Pending','Dikonfirmasi','Selesai','Batal') DEFAULT 'Pending',
  `tgl_pemesanan` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `id_user`, `id_kamar`, `tgl_checkin`, `tgl_checkout`, `jumlah_kamar`, `total_biaya`, `sarapan`, `status`, `tgl_pemesanan`) VALUES
(1, 2, 1, '2025-12-30', '2026-01-07', 1, 4800000.00, 1, 'Pending', '2026-01-13 08:15:17'),
(2, 2, 1, '2026-01-07', '2026-01-02', 1, 3000000.00, 1, 'Batal', '2026-01-13 08:29:21'),
(3, 2, 2, '2026-01-07', '2026-01-09', 1, 1900000.00, 1, 'Dikonfirmasi', '2026-01-13 08:34:42'),
(4, 3, 1, '2026-01-16', '2026-01-29', 1, 7800000.00, 1, 'Pending', '2026-01-14 22:21:53'),
(5, 5, 3, '2026-01-15', '2026-01-16', 1, 1500000.00, 0, 'Batal', '2026-01-14 22:34:20'),
(6, 6, 2, '2027-06-07', '2027-06-10', 2, 5700000.00, 1, 'Selesai', '2026-01-15 02:18:48'),
(7, 7, 2, '2026-01-15', '2026-01-16', 1, 950000.00, 1, 'Batal', '2026-01-15 03:57:16'),
(8, 7, 2, '2026-01-16', '2026-01-23', 1, 5950000.00, 0, 'Pending', '2026-01-15 03:59:58'),
(9, 8, 3, '2026-01-16', '2026-01-17', 1, 1600000.00, 1, 'Batal', '2026-01-15 05:27:41'),
(11, 9, 1, '2026-01-17', '2026-01-14', 1, 1500000.00, 0, 'Pending', '2026-01-17 18:27:19'),
(12, 9, 1, '2026-01-19', '2026-01-20', 2, 1200000.00, 1, 'Pending', '2026-01-17 19:05:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','tamu') DEFAULT 'tamu',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `email`, `no_telepon`, `password`, `role`, `created_at`) VALUES
(1, 'Administrator', 'admin', 'admin@anugrahhotel.com', '08123456789', 'admin123', 'admin', '2026-01-13 13:43:11'),
(2, 'Aku Nugi', 'aku', 'aku@gmail.com', '0781221213', '$2y$10$/85Bw4Zzf5UAo1Zo1OVFDe2uh9FuFXBebyW9HW7cTWtJKSyKUCVae', 'tamu', '2026-01-13 07:33:32'),
(3, 'Mejiku Hibiniu', 'mejiku', 'mejiku@gmail.com', '0817261716', '$2y$10$BQPjgaaC.wNTSX8/vl/Pge6EDGw7HuGyY4yALFLpNSl9CyuP.hfAS', 'tamu', '2026-01-13 07:37:51'),
(4, 'Administrator', 'admin@', 'admin@hotel.com', '3221312', '$2y$10$SnewvqLvO/7NUM0O8rEnw.tSK0WQUC9/Gs6OBKmjOcjChXT3X09me', 'admin', '2026-01-13 09:18:40'),
(5, 'Hanan Rijalul', 'hanan123', 'han@gmail.com', '949237', '$2y$10$1PsiWmevpzGJB2KIYR3cIu3L6T8DyAOIwjR8QGN9m1hoEr6k13H6y', 'tamu', '2026-01-14 22:28:32'),
(6, 'Amanda Apriliana', 'Anna', 'ana@gmail.com', '08132216', '$2y$10$e83eQ4joroqeMqe7G1S7h.rO1OXKReG0IyGqBxktY0Mk7UzylMEeO', 'tamu', '2026-01-15 02:02:06'),
(7, 'Yuliana Wening trijayanti', 'Yuliana', 'Yuliana@gmail.com', '0876655', '$2y$10$5seVDoP7kYkMPMps4A3yYO5.0xS3i9Dyw6nQYyO35t1djuvxC.CLG', 'tamu', '2026-01-15 03:56:44'),
(8, 'Rangga Wibu', 'Rangga', 'Rangga@gmail.com', '0828211', '$2y$10$hd93MIR/W3XIwtVsyqjMr.vZFORVt35KYV6mJnhHY81cSf4ViWInK', 'admin', '2026-01-15 05:26:20'),
(9, 'Nugroho Saputra Jati', 'Nugroho', 'nugi@gmail.com', '081261127', '$2y$10$1VOM0PkHQ/s5i.ME7aj.VO.eDRf6LVjl7SRsyf5iwAn5a/Ad3e2i.', 'tamu', '2026-01-17 06:38:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id_kamar`);

--
-- Indexes for table `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id_pesan`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_kamar` (`id_kamar`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id_kamar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id_pesan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `reservasi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservasi_ibfk_2` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
