-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Okt 2025 pada 07.27
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mineral_water_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `company` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `origin` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `brands`
--

INSERT INTO `brands` (`id`, `name`, `company`, `description`, `origin`, `created_at`, `updated_at`) VALUES
(1, 'Aqua', 'Danone', 'Brand air mineral terpopuler di Indonesia dengan sumber mata air pegunungan', 'Gunung Salak, Jawa Barat', '2025-10-27 06:26:08', '2025-10-27 06:26:08'),
(2, 'Le Minerale', 'Tirta Fresindo Jaya', 'Air mineral dengan keseimbangan mineral alami dan kemasan ramah lingkungan', 'Pegunungan Jayawijaya, Papua', '2025-10-27 06:26:08', '2025-10-27 06:26:08'),
(3, 'Pristine', 'Kino Indonesia', 'Air mineral dengan pH balance 8+ dan mineral alami', 'Pegunungan Puncak, Jawa Barat', '2025-10-27 06:26:08', '2025-10-27 06:26:08'),
(4, 'VIT', 'Tirta Mumbul Jaya Abadi', 'Air mineral dengan harga terjangkau dan kualitas terjamin', 'Bali', '2025-10-27 06:26:08', '2025-10-27 06:26:08'),
(5, 'Club', 'PT. Tirta Alam Segar', 'Air mineral berkualitas dengan harga ekonomis', 'Sukabumi, Jawa Barat', '2025-10-27 06:26:08', '2025-10-27 06:26:08'),
(6, 'Ades', 'Coca Cola Indonesia', 'Air mineral dengan proses filtrasi tingkat tinggi', 'Klaten, Jawa Tengah', '2025-10-27 06:26:08', '2025-10-27 06:26:08'),
(7, 'Cleo', 'PT. Alam Daya Sakti Sejahtera', 'Air mineral murni dengan proses reverse osmosis', 'Pasuruan, Jawa Timur', '2025-10-27 06:26:08', '2025-10-27 06:26:08'),
(8, 'Evian', 'Danone', 'Air mineral premium dari sumber mata air Alpen', 'Prancis (Impor)', '2025-10-27 06:26:08', '2025-10-27 06:26:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `volume` int(11) NOT NULL COMMENT 'Volume dalam ml',
  `price` decimal(10,2) NOT NULL,
  `availability` enum('Available','Limited','Out of Stock') DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `brand_id`, `product_name`, `volume`, `price`, `availability`, `created_at`, `updated_at`) VALUES
(1, 1, 'Aqua Botol Kecil', 330, 3000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(2, 1, 'Aqua Botol Sedang', 600, 4000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(3, 1, 'Aqua Botol Besar', 1500, 6000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(4, 1, 'Aqua Galon', 19000, 25000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(5, 2, 'Le Minerale Botol Kecil', 330, 3500.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(6, 2, 'Le Minerale Botol Sedang', 600, 5000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(7, 2, 'Le Minerale Botol Besar', 1500, 7000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(8, 2, 'Le Minerale Galon', 19000, 28000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(9, 3, 'Pristine Botol Kecil', 330, 4000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(10, 3, 'Pristine Botol Sedang', 600, 5500.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(11, 3, 'Pristine Botol Besar', 1500, 8000.00, 'Limited', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(12, 3, 'Pristine Galon', 19000, 30000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(13, 4, 'VIT Botol Kecil', 330, 2500.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(14, 4, 'VIT Botol Sedang', 600, 3500.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(15, 4, 'VIT Botol Besar', 1500, 5500.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(16, 5, 'Club Botol Kecil', 330, 2500.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(17, 5, 'Club Botol Sedang', 600, 3500.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(18, 5, 'Club Botol Besar', 1500, 5000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(19, 6, 'Ades Botol Kecil', 330, 3000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(20, 6, 'Ades Botol Sedang', 600, 4500.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(21, 6, 'Ades Royal', 1000, 6000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(22, 7, 'Cleo Botol Kecil', 330, 2800.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(23, 7, 'Cleo Botol Sedang', 600, 4000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(24, 7, 'Cleo Galon', 19000, 24000.00, 'Available', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(25, 8, 'Evian Premium 330ml', 330, 15000.00, 'Limited', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(26, 8, 'Evian Premium 500ml', 500, 20000.00, 'Limited', '2025-10-27 06:26:10', '2025-10-27 06:26:10'),
(27, 8, 'Evian Premium 750ml', 750, 28000.00, 'Limited', '2025-10-27 06:26:10', '2025-10-27 06:26:10');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
