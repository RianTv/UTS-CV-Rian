-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 15, 2025 at 03:24 AM
-- Server version: 11.4.4-MariaDB-log
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uts_cv`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.jpg',
  `posisi_impian` varchar(100) DEFAULT NULL,
  `tentang_saya` text DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama_lengkap`, `foto_profil`, `posisi_impian`, `tentang_saya`, `email`, `telepon`, `alamat`, `linkedin_url`, `github_url`) VALUES
(1, 'Rian Alpriyanda Kurniawan', 'http://uts-cv/uploads/fotoSaya.jpg', 'Full Stack Web Developer', 'Saya adalah seorang mahasiswa teknik informatika yang bersemangat dalam pengembangan web dengan fokus pada PHP dan JavaScript. Saya senang mempelajari teknologi baru dan bekerja dalam tim untuk menciptakan solusi digital yang inovatif.', 'rianalpriyandakurnia1@gmail.com', '081285930351', 'Jl. Veteran No. 1, Kota Sukabumi, Indonesia', 'www.linkedin.com/in/rian-alpriyanda-kurniawan-974156294', 'https://github.com/RianTv');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int(11) NOT NULL,
  `id_biodata` int(11) NOT NULL,
  `nama_keahlian` varchar(100) NOT NULL,
  `level_keahlian` enum('Dasar','Menengah','Mahir','Ahli') DEFAULT 'Menengah',
  `kategori` enum('Bahasa Pemrograman','Framework','Tools','Soft Skill') DEFAULT 'Tools'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `id_biodata`, `nama_keahlian`, `level_keahlian`, `kategori`) VALUES
(1, 1, 'PHP', 'Mahir', 'Bahasa Pemrograman'),
(2, 1, 'CodeIgniter 4', 'Menengah', 'Framework'),
(3, 1, 'JavaScript', 'Menengah', 'Bahasa Pemrograman'),
(4, 1, 'Next.js', 'Menengah', 'Framework'),
(5, 1, 'MySQL', 'Menengah', 'Tools'),
(6, 1, 'Git', 'Mahir', 'Tools'),
(7, 1, 'Komunikasi Tim', 'Mahir', 'Soft Skill');

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int(11) NOT NULL,
  `id_biodata` int(11) NOT NULL,
  `nama_institusi` varchar(100) NOT NULL,
  `jenjang` varchar(50) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_selesai` year(4) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `id_biodata`, `nama_institusi`, `jenjang`, `jurusan`, `tahun_mulai`, `tahun_selesai`, `deskripsi`) VALUES
(1, 1, 'Universitas Muhammadiyah Sukabumi', 'S1 (Sarjana)', 'Teknik Informatika', '2023', '2027', NULL),
(2, 1, 'SMA Negeri 3 Sukabumi', 'SMA', 'IPS', '2020', '2023', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int(11) NOT NULL,
  `id_biodata` int(11) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `nama_perusahaan` varchar(100) NOT NULL,
  `tahun_mulai` varchar(20) DEFAULT NULL,
  `tahun_selesai` varchar(20) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `id_biodata`, `posisi`, `nama_perusahaan`, `tahun_mulai`, `tahun_selesai`, `deskripsi`) VALUES
(1, 1, 'Junior Web Developer Internship', 'PT. Mayora', 'Juni 2023', 'Agustus 2025', 'Membantu pengembangan fitur baru untuk aplikasi e-commerce perusahaan menggunakan CodeIgniter 4 dan React. Bertanggung jawab atas perbaikan bug dan optimalisasi query database.'),
(2, 1, 'Bendahara', 'Organisasi Siswa SMA 3 Sukabumi', '2020', '2023', 'Bertanggung jawab atas pengelolaan keuangan organisasi, termasuk pencatatan kas, pengajuan anggaran kegiatan, dan pelaporan keuangan bulanan. Aktif berkoordinasi dengan ketua dan divisi lain untuk memastikan transparansi dan efisiensi penggunaan dana selama masa jabatan.');

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `id` int(11) NOT NULL,
  `id_biodata` int(11) NOT NULL,
  `nama_proyek` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `link_proyek` varchar(255) DEFAULT NULL,
  `gambar_proyek` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`id`, `id_biodata`, `nama_proyek`, `deskripsi`, `link_proyek`, `gambar_proyek`) VALUES
(1, 1, 'Sistem NutriTeen', 'Aplikasi mobile untuk menhitung gizi.', 'https://github.com/RianTv/Profil_NutriTeens', 'https://placehold.co/600x400/E2E8F0/333?text=Proyek+1'),
(2, 1, 'Aplikasi Mobile Hitung Utang Teman dan Pribadi', 'Aplikasi sederhana berbasis mobile yang dirancang untuk mencatat dan memantau utang-piutang secara personal maupun antar teman. Fitur utama meliputi pencatatan transaksi, pengelompokan utang berdasarkan kontak, dan notifikasi pengingat. Proyek ini dikembangkan sebagai bagian dari blog pribadi menggunakan Next.js dan Tailwind CSS, lalu di-deploy melalui Vercel.\r\n', 'https://github.com/RianTv/UTS-Kel-6', 'https://placehold.co/600x400/E2E8F0/333?text=Proyek+2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_biodata` (`id_biodata`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_biodata` (`id_biodata`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_biodata` (`id_biodata`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_biodata` (`id_biodata`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD CONSTRAINT `keahlian_ibfk_1` FOREIGN KEY (`id_biodata`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD CONSTRAINT `pendidikan_ibfk_1` FOREIGN KEY (`id_biodata`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD CONSTRAINT `pengalaman_ibfk_1` FOREIGN KEY (`id_biodata`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD CONSTRAINT `portofolio_ibfk_1` FOREIGN KEY (`id_biodata`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
