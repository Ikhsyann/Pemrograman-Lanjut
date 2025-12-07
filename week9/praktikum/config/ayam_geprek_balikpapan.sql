-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 25, 2025 at 03:09 PM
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
-- Database: `ayam_geprek_balikpapan`
--

-- --------------------------------------------------------

--
-- Table structure for table `level_pedas`
--

CREATE TABLE `level_pedas` (
  `id` int(11) NOT NULL,
  `nama_level` varchar(50) NOT NULL,
  `deskripsi` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `level_pedas`
--

INSERT INTO `level_pedas` (`id`, `nama_level`, `deskripsi`, `created_at`) VALUES
(1, 'Level 1', 'Tidak Pedas', '2025-10-07 03:24:39'),
(2, 'Level 2', 'Pedas Ringan', '2025-10-07 03:24:39'),
(3, 'Level 3', 'Pedas Sedang', '2025-10-07 03:24:39'),
(4, 'Level 4', 'Pedas Mantap', '2025-10-07 03:24:39'),
(5, 'Level 5', 'Pedas Mampus', '2025-10-07 03:24:39');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi`
--

CREATE TABLE `lokasi` (
  `id` int(11) NOT NULL,
  `nama_kecamatan` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokasi`
--

INSERT INTO `lokasi` (`id`, `nama_kecamatan`, `created_at`) VALUES
(1, 'Balikpapan Utara', '2025-10-07 03:20:30'),
(2, 'Balikpapan Timur', '2025-10-07 03:20:30'),
(3, 'Balikpapan Selatan', '2025-10-07 03:20:30'),
(4, 'Balikpapan Tengah', '2025-10-07 03:20:30'),
(5, 'Balikpapan Barat', '2025-10-07 03:20:30'),
(6, 'Balikpapan Kota', '2025-10-07 03:20:30'),
(7, 'Balikpapan Utara', '2025-10-07 03:24:37'),
(8, 'Balikpapan Timur', '2025-10-07 03:24:37'),
(9, 'Balikpapan Selatan', '2025-10-07 03:24:37'),
(10, 'Balikpapan Tengah', '2025-10-07 03:24:37'),
(11, 'Balikpapan Barat', '2025-10-07 03:24:37'),
(12, 'Balikpapan Kota', '2025-10-07 03:24:37');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `id_tempat` int(11) NOT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `id_level_pedas` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `id_tempat`, `nama_menu`, `harga`, `id_level_pedas`, `deskripsi`, `created_at`) VALUES
(1, 1, 'Geprek Original', 15000, 3, 'Ayam geprek dengan nasi dan sambal', '2025-10-07 03:24:43'),
(2, 1, 'Geprek Keju', 20000, 2, 'Ayam geprek dengan keju mozzarella', '2025-10-07 03:24:43'),
(3, 2, 'Geprek Jumbo', 25000, 4, 'Ayam geprek ukuran besar', '2025-10-07 03:24:43');

-- --------------------------------------------------------

--
-- Table structure for table `rating`
--

CREATE TABLE `rating` (
  `id` int(11) NOT NULL,
  `id_tempat` int(11) NOT NULL,
  `nama_pemberi` varchar(100) NOT NULL,
  `nilai_rating` int(11) NOT NULL CHECK (`nilai_rating` between 1 and 5),
  `komentar` text DEFAULT NULL,
  `tanggal_rating` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rating`
--

INSERT INTO `rating` (`id`, `id_tempat`, `nama_pemberi`, `nilai_rating`, `komentar`, `tanggal_rating`, `created_at`) VALUES
(1, 1, 'Ikhsyan', 5, 'Enak banget! Pedasnya pas', '2024-10-01', '2025-10-07 03:24:49'),
(2, 1, 'Austin', 4, 'Recommended, harga terjangkau', '2024-10-05', '2025-10-07 03:24:49'),
(3, 2, 'Shabrina', 5, 'Ayamnya gede, worth it!', '2024-10-03', '2025-10-07 03:24:49');

-- --------------------------------------------------------

--
-- Table structure for table `tempat_makan`
--

CREATE TABLE `tempat_makan` (
  `id` int(11) NOT NULL,
  `nama_tempat` varchar(150) NOT NULL,
  `alamat` text NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `jam_buka` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tempat_makan`
--

INSERT INTO `tempat_makan` (`id`, `nama_tempat`, `alamat`, `id_lokasi`, `telepon`, `jam_buka`, `created_at`) VALUES
(1, 'Geprek Bensu Balikpapan', 'Jl. Jenderal Sudirman No.45', 1, '0542-123456', '10:00 - 22:00', '2025-10-07 03:24:41'),
(2, 'Ayam Geprek Mas Mono', 'Jl. MT Haryono No.88', 2, '0542-234567', '09:00 - 21:00', '2025-10-07 03:24:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `level_pedas`
--
ALTER TABLE `level_pedas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tempat` (`id_tempat`),
  ADD KEY `id_level_pedas` (`id_level_pedas`);

--
-- Indexes for table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tempat` (`id_tempat`);

--
-- Indexes for table `tempat_makan`
--
ALTER TABLE `tempat_makan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_lokasi` (`id_lokasi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `level_pedas`
--
ALTER TABLE `level_pedas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rating`
--
ALTER TABLE `rating`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tempat_makan`
--
ALTER TABLE `tempat_makan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`id_tempat`) REFERENCES `tempat_makan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `menu_ibfk_2` FOREIGN KEY (`id_level_pedas`) REFERENCES `level_pedas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rating`
--
ALTER TABLE `rating`
  ADD CONSTRAINT `rating_ibfk_1` FOREIGN KEY (`id_tempat`) REFERENCES `tempat_makan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tempat_makan`
--
ALTER TABLE `tempat_makan`
  ADD CONSTRAINT `tempat_makan_ibfk_1` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
