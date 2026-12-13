-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 04:32 PM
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
-- Database: `db_asramauinsi`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id_berita` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `judul_berita` varchar(200) NOT NULL,
  `tanggal_berita` date NOT NULL,
  `isi_berita` text NOT NULL,
  `foto_berita` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id_berita`, `id_kategori`, `judul_berita`, `tanggal_berita`, `isi_berita`, `foto_berita`, `created_at`) VALUES
(3, 1, 'Kegiatan Mahasantri di Kaltim Bershalawat', '2026-10-17', 'Kegiatan Kaltim Bershalawat merupakan salah satu kegiatan keagamaan yang diikuti oleh para mahasantri. Kegiatan ini bertujuan untuk meningkatkan kecintaan kepada Rasulullah SAW sekaligus mempererat tali silaturahmi antarmahasiswa.\r\n\r\nMelalui kegiatan ini, para mahasantri dapat mengikuti rangkaian acara dengan penuh khidmat serta memperkuat nilai-nilai keislaman dalam kehidupan sehari-hari.', '6b1eaca138387-berita1.jpeg', '2026-12-13 14:33:05'),
(4, 1, 'Kirab Obor Peringatan Hari Santri', '2026-10-22', 'Dalam rangka memperingati Hari Santri Nasional, kegiatan Kirab Obor dilaksanakan dengan penuh semangat dan khidmat. Kegiatan ini diikuti oleh para santri, ustaz, serta masyarakat sebagai bentuk kebersamaan dan penghormatan terhadap perjuangan para ulama dan santri dalam menjaga keutuhan bangsa.\r\n\r\nKirab obor berlangsung dengan suasana meriah dan penuh antusiasme. Melalui kegiatan ini, diharapkan semangat perjuangan, nilai-nilai keislaman, serta rasa cinta tanah air terus tertanam dalam diri generasi muda, khususnya para santri.', '6b1eacc70c7c7-berita2.jpeg', '2026-12-13 14:33:43'),
(5, 1, 'Muhadoroh Mandiri', '2026-11-30', 'Kegiatan Muhadhoroh Mandiri Asrama Putri dilaksanakan sebagai salah satu upaya untuk melatih keberanian, kepercayaan diri, serta kemampuan berbicara di depan umum bagi para santri. Dalam kegiatan ini, para santri berkesempatan menampilkan kemampuan mereka dalam berpidato, menyampaikan tausiyah, dan berbagai penampilan lainnya.\r\n\r\nKegiatan berlangsung dengan penuh semangat dan antusiasme. Melalui Muhadhoroh Mandiri ini, diharapkan para santri dapat meningkatkan kemampuan berkomunikasi, mengembangkan bakat, serta membentuk mental yang percaya diri dan berakhlakul karimah.', '6b1ead1513936-muhadoroh1.jpeg', '2026-12-13 14:35:01');

-- --------------------------------------------------------

--
-- Table structure for table `dokumentasi_berita`
--

CREATE TABLE `dokumentasi_berita` (
  `id_dok` int(11) NOT NULL,
  `id_berita` int(11) NOT NULL,
  `foto_dok` varchar(255) NOT NULL,
  `keterangan` varchar(200) DEFAULT 'Dokumentasi Kegiatan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokumentasi_berita`
--

INSERT INTO `dokumentasi_berita` (`id_dok`, `id_berita`, `foto_dok`, `keterangan`) VALUES
(4, 3, '6b1eaca13b693-dok-shalawat1.jpeg', 'Kegiatan Mahasantri di Kaltim Bershalawat'),
(5, 3, '6b1eaca13c44c-dok-shalawat2.jpeg', 'Kegiatan Mahasantri di Kaltim Bershalawat'),
(6, 3, '6b1eaca13d265-dok-shalawat3.jpeg', 'Kegiatan Mahasantri di Kaltim Bershalawat'),
(7, 4, '6b1eacc70d638-dok-obor1.jpeg', 'Kirab Obor Peringatan Hari Santri'),
(8, 4, '6b1eacc70ea0e-dok-obor2.jpeg', 'Kirab Obor Peringatan Hari Santri'),
(9, 5, '6b1ead1514945-dok-muhadoroh1.jpeg', 'Muhadoroh Mandiri'),
(10, 5, '6b1ead1515619-dok-muhadoroh2.jpeg', 'Muhadoroh Mandiri');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `kategori` enum('Asrama Putra','Asrama Putri','Kegiatan') NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Kegiatan Asrama'),
(2, 'Dokumentasi Acara'),
(3, 'Aktivitas Mahasiswa'),
(4, 'Artikel Kehidupan');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `status` enum('Aktif','Arsip') DEFAULT 'Aktif',
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', '$2y$10$qtNF6tJm8vLsR/wLyIiWUuWU/PQJ7GyjQZ6lA1kr.qapZhWpHwaIS', 'Administrator');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `dokumentasi_berita`
--
ALTER TABLE `dokumentasi_berita`
  ADD PRIMARY KEY (`id_dok`),
  ADD KEY `id_berita` (`id_berita`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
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
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dokumentasi_berita`
--
ALTER TABLE `dokumentasi_berita`
  MODIFY `id_dok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `berita`
--
ALTER TABLE `berita`
  ADD CONSTRAINT `berita_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE;

--
-- Constraints for table `dokumentasi_berita`
--
ALTER TABLE `dokumentasi_berita`
  ADD CONSTRAINT `dokumentasi_berita_ibfk_1` FOREIGN KEY (`id_berita`) REFERENCES `berita` (`id_berita`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
