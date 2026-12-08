-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Des 2026 pada 12.36
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `temubarang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `nama`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@temubarang.com', '$2y$10$T3UAw85EI4ER/5ZpXhXSY.of25nI2UtP62wC5JRcpypz3Mi1suC7G', '2026-12-08 11:33:44', '2026-12-08 11:33:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `jenis` enum('Hilang','Ditemukan') NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('Belum Dikembalikan','Sudah Dikembalikan') NOT NULL DEFAULT 'Belum Dikembalikan',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id`, `admin_id`, `nama_barang`, `jenis`, `lokasi`, `tanggal`, `deskripsi`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Dompet Hitam', 'Hilang', 'Area Parkiran Kampus', '2026-12-01', 'Dompet berwarna hitam berisi kartu identitas dan beberapa kartu lainnya.', '1796729143_db3d4474c0c85fc18f29.webp', 'Belum Dikembalikan', '2026-12-08 11:33:47', '2026-12-08 18:25:43'),
(2, 1, 'Flashdisk Sandisk 32GB', 'Hilang', 'Laboratorium Komputer', '2026-12-02', 'Flashdisk warna hitam dengan kapasitas 32GB.', '1796729171_61860fbd528026df7ca9.jpg', 'Belum Dikembalikan', '2026-12-08 11:33:47', '2026-12-08 18:26:11'),
(3, 1, 'Tas Ransel Biru', 'Ditemukan', 'Ruang Kelas A2', '2026-12-03', 'Tas ransel berwarna biru ditemukan tertinggal di bawah meja.', '1796729196_c3d96ca1122f95a6f43a.webp', 'Belum Dikembalikan', '2026-12-08 11:33:47', '2026-12-08 18:26:36'),
(4, 1, 'Botol Minum Stainless', 'Ditemukan', 'Perpustakaan', '2026-12-04', 'Botol minum stainless berwarna silver ditemukan di meja baca.', '1796729219_d249efa54ceba63d571c.jpg', 'Sudah Dikembalikan', '2026-12-08 11:33:47', '2026-12-08 18:26:59'),
(5, 1, 'Headset Hitam', 'Hilang', 'Kantin Kampus', '2026-12-05', 'Headset warna hitam diduga tertinggal di salah satu meja kantin.', '1796729239_7251f18403b62ee15059.webp', 'Belum Dikembalikan', '2026-12-08 11:33:47', '2026-12-08 18:27:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_id` (`admin_id`),
  ADD KEY `idx_jenis` (`jenis`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_tanggal` (`tanggal`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `fk_barang_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
