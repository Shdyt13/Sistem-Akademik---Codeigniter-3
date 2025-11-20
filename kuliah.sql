-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2025 at 03:57 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kuliah`
--

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `nidn` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`nidn`, `nama`) VALUES
('D001', 'Radzi Rathomi, S.Kom, M.Cs'),
('D002', 'Berta Erwin Slam, M.Kom'),
('D003', 'Marisha Pertiwi, S.Tr.Kom., M.Kom.'),
('D004', 'Deny Nusyirwan, M.Sc'),
('D005', 'Renda Amalia Anggraini, M.Si');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `nama_kelas` varchar(100) NOT NULL,
  `id_mata_kuliah` int(11) NOT NULL,
  `id_ruangan` int(11) NOT NULL,
  `nidn` varchar(20) NOT NULL,
  `hari` varchar(20) NOT NULL,
  `jam` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id`, `nama_kelas`, `id_mata_kuliah`, `id_ruangan`, `nidn`, `hari`, `jam`) VALUES
(2, 'A', 2, 7, 'D001', 'Jumat', '07:30:00'),
(3, 'B', 3, 1, 'D002', 'Kamis', '10:00:00'),
(4, 'C', 7, 1, 'D001', 'Selasa', '10:00:00'),
(5, 'D', 5, 5, 'D004', 'Jumat', '10:00:00'),
(6, 'E', 4, 3, 'D005', 'Kamis', '07:30:00'),
(7, 'F', 6, 3, 'D003', 'Rabu', '13:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama`) VALUES
('101', 'Fikri Hasyim Al Rasyid'),
('102', 'Andi Saripuddin'),
('103', 'Sapar Hidayat. S');

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `id_mata_kuliah` int(11) NOT NULL,
  `kode_mata_kuliah` varchar(20) NOT NULL,
  `nama_mata_kuliah` varchar(255) NOT NULL,
  `sks` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`id_mata_kuliah`, `kode_mata_kuliah`, `nama_mata_kuliah`, `sks`) VALUES
(2, 'F01', 'Praktikum Pemrograman Web', 1),
(3, 'F02', 'Teori Pemrograman Web', 3),
(4, 'F03', 'Aljabar Linier', 3),
(5, 'F04', 'Masyarakat Cerdas', 3),
(6, 'F05', 'Struktur Data', 3),
(7, 'F06', 'Sistem Terdistribusi', 3);

-- --------------------------------------------------------

--
-- Table structure for table `nilai_mutu`
--

CREATE TABLE `nilai_mutu` (
  `nilai_huruf` char(2) NOT NULL,
  `nilai_mutu` decimal(3,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai_mutu`
--

INSERT INTO `nilai_mutu` (`nilai_huruf`, `nilai_mutu`) VALUES
('A', '4.00'),
('B', '3.00'),
('B+', '3.50'),
('C', '2.00'),
('C+', '2.50'),
('D', '1.00'),
('E', '0.00');

-- --------------------------------------------------------

--
-- Table structure for table `rencana_studi`
--

CREATE TABLE `rencana_studi` (
  `id_rencana_studi` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `id_jadwal` int(11) NOT NULL,
  `nilai_angka` int(3) DEFAULT NULL,
  `nilai_huruf` char(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rencana_studi`
--

INSERT INTO `rencana_studi` (`id_rencana_studi`, `nim`, `id_jadwal`, `nilai_angka`, `nilai_huruf`) VALUES
(1, '101', 2, 100, 'A'),
(9, '103', 2, 75, 'B+'),
(10, '103', 3, 100, 'A'),
(12, '102', 2, NULL, NULL),
(13, '102', 3, NULL, NULL),
(14, '102', 4, NULL, NULL),
(15, '103', 4, NULL, NULL),
(16, '103', 5, NULL, NULL),
(17, '103', 6, NULL, NULL),
(18, '103', 7, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

CREATE TABLE `ruangan` (
  `id_ruangan` int(11) NOT NULL,
  `nama_ruangan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`id_ruangan`, `nama_ruangan`) VALUES
(1, 'R7'),
(3, 'R4-FTTK'),
(5, 'FST12003'),
(6, 'R1'),
(7, 'Lab Komputer');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL,
  `kode_peran` varchar(20) NOT NULL COMMENT 'NIM/NIDN jika rolenya mhs/dosen'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama_user`, `username`, `password`, `role`, `kode_peran`) VALUES
(7, 'Admin Sistem', 'admin', '$2y$10$Q/TytICiUrtiupTtAQaNQuUAeflqg.vN6x0c8xqVvRmRu9FP8gbYm', 'admin', 'A001'),
(8, 'Radzi Rathomi', 'dosen01', '$2y$10$H/0u/alX8vf25sA58s3Pjee5ZicMdLAkXlMIVQJnMhmhzNgvxFt8y', 'dosen', 'D001'),
(9, 'Sapar Hidayat. S', '2201020003', '$2y$10$VCz51Fhm7O02UwIiSqfi3epU6Mrrj7OGCROLgX6IM4J3MYejpHNr2', 'mahasiswa', '103'),
(10, 'Berta Erwin Slam', 'dosen02', '$2y$10$cQxMcv.t2INK3.ADg3B2ZO/gTLCg5Xmb1G9JTUnTq5qAVjipJjHpC', 'dosen', 'D002'),
(11, 'Andi Sarippudin', 'Andi', '$2y$10$/ezXXXiibZqt8jCrPJ30IeB7jNUE7hF2y2BPfYlUAAy/JT1JlgZl6', 'mahasiswa', '102');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`nidn`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_mata_kuliah` (`id_mata_kuliah`),
  ADD KEY `id_ruangan` (`id_ruangan`),
  ADD KEY `nidn` (`nidn`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nim`);

--
-- Indexes for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`id_mata_kuliah`),
  ADD UNIQUE KEY `kode_mata_kuliah` (`kode_mata_kuliah`);

--
-- Indexes for table `nilai_mutu`
--
ALTER TABLE `nilai_mutu`
  ADD PRIMARY KEY (`nilai_huruf`);

--
-- Indexes for table `rencana_studi`
--
ALTER TABLE `rencana_studi`
  ADD PRIMARY KEY (`id_rencana_studi`),
  ADD KEY `nim` (`nim`),
  ADD KEY `id_jadwal` (`id_jadwal`),
  ADD KEY `nilai_huruf` (`nilai_huruf`);

--
-- Indexes for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id_ruangan`);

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
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  MODIFY `id_mata_kuliah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `rencana_studi`
--
ALTER TABLE `rencana_studi`
  MODIFY `id_rencana_studi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id_ruangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`id_mata_kuliah`) REFERENCES `mata_kuliah` (`id_mata_kuliah`),
  ADD CONSTRAINT `jadwal_ibfk_2` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`),
  ADD CONSTRAINT `jadwal_ibfk_3` FOREIGN KEY (`nidn`) REFERENCES `dosen` (`nidn`);

--
-- Constraints for table `rencana_studi`
--
ALTER TABLE `rencana_studi`
  ADD CONSTRAINT `rencana_studi_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`),
  ADD CONSTRAINT `rencana_studi_ibfk_2` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id`),
  ADD CONSTRAINT `rencana_studi_ibfk_3` FOREIGN KEY (`nilai_huruf`) REFERENCES `nilai_mutu` (`nilai_huruf`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
