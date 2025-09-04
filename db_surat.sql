-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 28, 2025 at 08:17 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_surat`
--

-- --------------------------------------------------------

--
-- Table structure for table `surat_keluar`
--

CREATE TABLE `surat_keluar` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `nomor_surat` varchar(100) DEFAULT NULL,
  `surat_dari` varchar(100) DEFAULT NULL,
  `perihal` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_keluar`
--

INSERT INTO `surat_keluar` (`id`, `tanggal`, `nomor_surat`, `surat_dari`, `perihal`, `file`) VALUES
(5, '2874-03-17', '0987541', NULL, 'ggwp mhs ganteng banget', NULL),
(6, '2025-08-28', 'Bagus', NULL, 'Keren', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `nomor_surat` varchar(100) DEFAULT NULL,
  `surat_dari` varchar(100) DEFAULT NULL,
  `perihal` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_masuk`
--

INSERT INTO `surat_masuk` (`id`, `tanggal`, `nomor_surat`, `surat_dari`, `perihal`, `file`) VALUES
(15, '2025-08-28', 'B345', NULL, 'uyy', 'surat_masuk_1756351711.pdf'),
(16, '2025-08-06', 'B347', NULL, 'ay', 'surat_masuk_1756352925.pdf'),
(17, '2025-08-28', '777', NULL, 'utt', ''),
(18, '2025-08-28', 'Bagus', NULL, 'W', 'uploads/surat_masuk_1756361360.jpg'),
(19, '2025-08-28', 'Ww', NULL, 'Ww', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'user', '$2y$10$sp5wOITFM/wiWPniD8PYWuITyjUBAnfAFnpcqj3dcf2IpHMUgIS9a'),
(2, 'maho', '$2y$10$.GO1T.eDZvOtOLULxKmus.ByQttiXQOUqCCwQZkB8JZga8IgDwEU6'),
(3, 'mhs', '$2y$10$rIygRqQtyJvYZfEsWYtYju1w9L.qSqFwkLw65g8FStcI9.525Le6a'),
(4, 'r', '$2y$10$TVEHXJC8rv3LouxvTrSIfuk6hkM1VbuRpyM3vlUh3gDP89poqJwT.'),
(5, 'w', '$2y$10$zmbop4tcgfI21mU3h1X5zu.xzBnX/tBzgV3Dtlz7RAbUdIXb.HT/2'),
(6, 'Bagus', '$2y$10$hGRIvLqles3Ctmu9boq0T.x0Q0Ki.aiMNxqAtxN...0CG1zmDEu92'),
(7, 'Alfa', '$2y$10$2w5BZBrdNahIIVP2m5tvX.BsUe3KrhzyDZt6j2KRHRQASzE3gX3v.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
