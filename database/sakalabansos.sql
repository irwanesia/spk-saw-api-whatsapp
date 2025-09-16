-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 11:19 AM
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
-- Database: `sakalabansos`
--

-- --------------------------------------------------------

--
-- Table structure for table `saw_alternatif`
--

CREATE TABLE `saw_alternatif` (
  `id_alternatif` int(11) NOT NULL,
  `id_periode` int(11) NOT NULL,
  `nik` char(16) NOT NULL,
  `alternatif` varchar(50) NOT NULL,
  `no_whatsapp` varchar(15) NOT NULL,
  `alamat` text DEFAULT NULL,
  `terdaftar` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saw_alternatif`
--

INSERT INTO `saw_alternatif` (`id_alternatif`, `id_periode`, `nik`, `alternatif`, `no_whatsapp`, `alamat`, `terdaftar`) VALUES
(1, 1, '3209090045318933', 'Wulandari', '6287789066519', 'Jl Irigasi Blok Cobek Kab Cirebon', '2024-01-06 09:32:04'),
(2, 1, '3209090045318934', 'Andi S', '62895401200107', 'Jl alamat blok alamat kab. alaman\r\n', '2024-01-06 09:32:10'),
(3, 1, '3209090045318935', 'Halimah', '6282122238671', 'Jl. Persahabatan Rawamangun Jakarta Timur', '2024-01-06 09:32:20'),
(4, 1, '3209090045318938', 'Achmad', '6281219790777', 'Jl Arjuna Selatan Jakarta Barat', '2024-01-06 09:32:31'),
(6, 1, '3209090045318940', 'Ahmad Albar', '62087789066321', 'Jl Medan Merdeka Jakarta Pusat\r\n', '2025-08-23 17:03:13'),
(19, 3, '320909004531333', 'Karomah', '6282122238671', 'Jl Mertasara', '2025-09-13 14:32:27'),
(20, 3, '3209090045333', 'Gibran S', '6287789066519', 'test alamat', '2025-09-13 15:47:52');

-- --------------------------------------------------------

--
-- Table structure for table `saw_broadcast_detail`
--

CREATE TABLE `saw_broadcast_detail` (
  `id_detail` int(11) NOT NULL,
  `id_broadcast` int(11) DEFAULT NULL,
  `id_alternatif` int(11) NOT NULL,
  `status` enum('diterima','tidak_diterima') NOT NULL,
  `pesan` text NOT NULL,
  `nomor_wa` varchar(20) NOT NULL,
  `status_kirim` enum('pending','success','failed') DEFAULT 'pending',
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saw_broadcast_detail`
--

INSERT INTO `saw_broadcast_detail` (`id_detail`, `id_broadcast`, `id_alternatif`, `status`, `pesan`, `nomor_wa`, `status_kirim`, `tanggal_kirim`) VALUES
(1, 1, 19, 'diterima', 'Selamat! Anda diterima sebagai penerima bansos periode ini. Terima kasih.', '6282122238671', 'success', '2025-09-16 08:00:57'),
(2, 1, 20, 'diterima', 'Selamat! Anda diterima sebagai penerima bansos periode ini. Terima kasih.', '6287789066519', 'success', '2025-09-16 08:00:58');

-- --------------------------------------------------------

--
-- Table structure for table `saw_broadcast_log`
--

CREATE TABLE `saw_broadcast_log` (
  `id_broadcast` int(11) NOT NULL,
  `id_periode` int(11) NOT NULL,
  `pesan_diterima` text NOT NULL,
  `pesan_tidak_diterima` text NOT NULL,
  `total_penerima` int(11) NOT NULL,
  `dikirim_oleh` int(11) NOT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp(),
  `berhasil_dikirim` int(11) DEFAULT 0,
  `gagal_dikirim` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saw_broadcast_log`
--

INSERT INTO `saw_broadcast_log` (`id_broadcast`, `id_periode`, `pesan_diterima`, `pesan_tidak_diterima`, `total_penerima`, `dikirim_oleh`, `tanggal_kirim`, `berhasil_dikirim`, `gagal_dikirim`) VALUES
(1, 3, 'Selamat! Anda diterima sebagai penerima bansos periode ini. Terima kasih.', 'Maaf, Anda tidak diterima sebagai penerima bansos periode ini. Terima kasih.', 2, 1, '2025-09-16 08:00:56', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `saw_hasil_ranking`
--

CREATE TABLE `saw_hasil_ranking` (
  `id_ranking` int(11) NOT NULL,
  `id_alternatif` int(11) NOT NULL,
  `nilai_V` decimal(10,6) NOT NULL,
  `ranking` int(11) NOT NULL,
  `tanggal_ranking` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saw_hasil_ranking`
--

INSERT INTO `saw_hasil_ranking` (`id_ranking`, `id_alternatif`, `nilai_V`, `ranking`, `tanggal_ranking`) VALUES
(76, 1, 0.000000, 1, '2025-09-15 04:13:14'),
(77, 2, 0.000000, 2, '2025-09-15 04:13:14'),
(78, 3, 0.000000, 3, '2025-09-15 04:13:14'),
(79, 4, 0.000000, 4, '2025-09-15 04:13:14'),
(80, 6, 0.000000, 5, '2025-09-15 04:13:14'),
(101, 19, 9.250000, 1, '2025-09-16 08:01:18'),
(102, 20, 6.300000, 2, '2025-09-16 08:01:18');

-- --------------------------------------------------------

--
-- Table structure for table `saw_kriteria`
--

CREATE TABLE `saw_kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `nilai_atribut` varchar(10) NOT NULL,
  `bobot` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saw_kriteria`
--

INSERT INTO `saw_kriteria` (`id_kriteria`, `kode`, `nama_kriteria`, `nilai_atribut`, `bobot`) VALUES
(1, 'K01', 'Usia', 'Keuntungan', 4),
(2, 'K02', 'Pendapatan', 'Biaya', 3),
(3, 'K03', 'Jumlah Anggota Keluarga', 'Keuntungan', 2),
(4, 'K04', 'Kondisi Rumah', 'Biaya', 1);

-- --------------------------------------------------------

--
-- Table structure for table `saw_pengguna`
--

CREATE TABLE `saw_pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL,
  `tipe` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saw_pengguna`
--

INSERT INTO `saw_pengguna` (`id_pengguna`, `nama`, `username`, `password`, `tipe`) VALUES
(1, 'Administrator', 'admin', '827ccb0eea8a706c4c34a16891f84e7b', 1),
(2, 'Kepala Desa', 'kepala_desa', '827ccb0eea8a706c4c34a16891f84e7b', 2),
(6, 'Ketua RT', 'ketua_rt', '827ccb0eea8a706c4c34a16891f84e7b', 3);

-- --------------------------------------------------------

--
-- Table structure for table `saw_penilaian`
--

CREATE TABLE `saw_penilaian` (
  `id_penilaian` int(11) NOT NULL,
  `id_periode` int(11) DEFAULT NULL,
  `id_alternatif` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai_asli` varchar(100) DEFAULT NULL,
  `nilai` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saw_penilaian`
--

INSERT INTO `saw_penilaian` (`id_penilaian`, `id_periode`, `id_alternatif`, `id_kriteria`, `nilai_asli`, `nilai`) VALUES
(1, NULL, 19, 1, '58', 5),
(2, NULL, 19, 2, '900000', 4),
(3, NULL, 19, 3, '5', 4),
(4, NULL, 19, 4, 'Cukup Layak', 3),
(5, NULL, 20, 1, '24', 1),
(6, NULL, 20, 2, '1500000', 3),
(7, NULL, 20, 3, '3', 3),
(8, NULL, 20, 4, 'Cukup Layak', 3);

-- --------------------------------------------------------

--
-- Table structure for table `saw_periode`
--

CREATE TABLE `saw_periode` (
  `id_periode` int(11) NOT NULL,
  `nama_periode` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saw_periode`
--

INSERT INTO `saw_periode` (`id_periode`, `nama_periode`) VALUES
(1, 'Seleksi Januari 2024'),
(3, 'Seleksi Maret 2024');

-- --------------------------------------------------------

--
-- Table structure for table `saw_subkriteria`
--

CREATE TABLE `saw_subkriteria` (
  `id` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nama_subkriteria` varchar(50) NOT NULL,
  `nilai` float NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saw_subkriteria`
--

INSERT INTO `saw_subkriteria` (`id`, `id_kriteria`, `nama_subkriteria`, `nilai`, `created_at`, `updated_at`) VALUES
(26, 1, '≥ 60 tahun', 5, '2025-09-02 02:02:24', '2025-09-02 02:02:24'),
(27, 4, 'Sangat tidak layak', 5, '2025-09-02 02:02:51', '2025-09-02 03:08:32'),
(28, 1, '50 – 59 tahun', 4, '2025-09-02 02:10:04', '2025-09-02 02:10:04'),
(29, 1, '40 – 49 tahun', 3, '2025-09-02 02:10:20', '2025-09-02 02:10:20'),
(30, 1, '30 – 39 tahun', 2, '2025-09-02 02:10:28', '2025-09-02 02:10:28'),
(31, 1, '< 30 tahun', 1, '2025-09-02 02:10:49', '2025-09-02 02:58:02'),
(32, 2, '< Rp 500.000', 5, '2025-09-02 02:57:54', '2025-09-02 02:57:54'),
(33, 2, 'Rp 500.000 – < Rp 1.000.000', 4, '2025-09-02 03:01:34', '2025-09-02 03:01:49'),
(34, 2, 'Rp 1.000.000 – < Rp 1.500.000', 3, '2025-09-02 03:02:09', '2025-09-02 03:02:09'),
(35, 2, 'Rp 1.500.000 – < Rp 2.000.000', 2, '2025-09-02 03:02:24', '2025-09-02 03:02:24'),
(36, 2, '≥ Rp 2.000.000', 1, '2025-09-02 03:02:34', '2025-09-02 03:02:34'),
(37, 3, '≥ 7 orang', 5, '2025-09-02 03:05:18', '2025-09-02 03:05:18'),
(38, 3, '5 – 6 orang', 4, '2025-09-02 03:05:32', '2025-09-02 03:05:32'),
(39, 3, '3 – 4 orang', 3, '2025-09-02 03:05:43', '2025-09-02 03:05:43'),
(40, 3, '2 orang', 2, '2025-09-02 03:05:52', '2025-09-02 03:05:52'),
(41, 3, '1 orang', 1, '2025-09-02 03:05:59', '2025-09-02 03:05:59'),
(42, 4, 'Tidak layak', 4, '2025-09-02 03:08:43', '2025-09-02 03:08:43'),
(43, 4, 'Cukup layak', 3, '2025-09-02 03:08:51', '2025-09-02 03:08:51'),
(44, 4, 'Layak', 2, '2025-09-02 03:09:01', '2025-09-02 03:09:01'),
(45, 4, 'Sangat layak', 1, '2025-09-02 03:09:13', '2025-09-02 03:09:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `saw_alternatif`
--
ALTER TABLE `saw_alternatif`
  ADD PRIMARY KEY (`id_alternatif`);

--
-- Indexes for table `saw_broadcast_detail`
--
ALTER TABLE `saw_broadcast_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_alternatif` (`id_alternatif`);

--
-- Indexes for table `saw_broadcast_log`
--
ALTER TABLE `saw_broadcast_log`
  ADD PRIMARY KEY (`id_broadcast`),
  ADD KEY `id_periode` (`id_periode`),
  ADD KEY `dikirim_oleh` (`dikirim_oleh`);

--
-- Indexes for table `saw_hasil_ranking`
--
ALTER TABLE `saw_hasil_ranking`
  ADD PRIMARY KEY (`id_ranking`),
  ADD KEY `id_alternatif` (`id_alternatif`);

--
-- Indexes for table `saw_kriteria`
--
ALTER TABLE `saw_kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indexes for table `saw_pengguna`
--
ALTER TABLE `saw_pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `saw_penilaian`
--
ALTER TABLE `saw_penilaian`
  ADD PRIMARY KEY (`id_penilaian`),
  ADD KEY `fk_id_periode_penilaian` (`id_periode`);

--
-- Indexes for table `saw_periode`
--
ALTER TABLE `saw_periode`
  ADD PRIMARY KEY (`id_periode`);

--
-- Indexes for table `saw_subkriteria`
--
ALTER TABLE `saw_subkriteria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sub_kriteria_kriteria` (`id_kriteria`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `saw_alternatif`
--
ALTER TABLE `saw_alternatif`
  MODIFY `id_alternatif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `saw_broadcast_detail`
--
ALTER TABLE `saw_broadcast_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `saw_broadcast_log`
--
ALTER TABLE `saw_broadcast_log`
  MODIFY `id_broadcast` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `saw_hasil_ranking`
--
ALTER TABLE `saw_hasil_ranking`
  MODIFY `id_ranking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `saw_kriteria`
--
ALTER TABLE `saw_kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `saw_pengguna`
--
ALTER TABLE `saw_pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `saw_penilaian`
--
ALTER TABLE `saw_penilaian`
  MODIFY `id_penilaian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `saw_periode`
--
ALTER TABLE `saw_periode`
  MODIFY `id_periode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `saw_subkriteria`
--
ALTER TABLE `saw_subkriteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `saw_broadcast_detail`
--
ALTER TABLE `saw_broadcast_detail`
  ADD CONSTRAINT `saw_broadcast_detail_ibfk_1` FOREIGN KEY (`id_alternatif`) REFERENCES `saw_alternatif` (`id_alternatif`);

--
-- Constraints for table `saw_broadcast_log`
--
ALTER TABLE `saw_broadcast_log`
  ADD CONSTRAINT `saw_broadcast_log_ibfk_1` FOREIGN KEY (`id_periode`) REFERENCES `saw_periode` (`id_periode`),
  ADD CONSTRAINT `saw_broadcast_log_ibfk_2` FOREIGN KEY (`dikirim_oleh`) REFERENCES `saw_pengguna` (`id_pengguna`);

--
-- Constraints for table `saw_hasil_ranking`
--
ALTER TABLE `saw_hasil_ranking`
  ADD CONSTRAINT `saw_hasil_ranking_ibfk_1` FOREIGN KEY (`id_alternatif`) REFERENCES `saw_alternatif` (`id_alternatif`);

--
-- Constraints for table `saw_penilaian`
--
ALTER TABLE `saw_penilaian`
  ADD CONSTRAINT `fk_id_periode_penilaian` FOREIGN KEY (`id_periode`) REFERENCES `saw_periode` (`id_periode`);

--
-- Constraints for table `saw_subkriteria`
--
ALTER TABLE `saw_subkriteria`
  ADD CONSTRAINT `fk_sub_kriteria_kriteria` FOREIGN KEY (`id_kriteria`) REFERENCES `saw_kriteria` (`id_kriteria`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
