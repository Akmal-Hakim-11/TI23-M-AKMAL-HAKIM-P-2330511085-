-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 15, 2025 at 08:23 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cv_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahasa`
--

CREATE TABLE `bahasa` (
  `id` int NOT NULL,
  `nama` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Native, Professional, Intermediate, Elementary',
  `bintang` int NOT NULL COMMENT '1-5',
  `icon_bendera` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warna` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bahasa`
--

INSERT INTO `bahasa` (`id`, `nama`, `level`, `bintang`, `icon_bendera`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'Bahasa Indonesia', 'Native Speaker', 5, 'fas fa-flag', 'text-red-600', 1, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(2, 'English', 'Professional Working', 4, 'fas fa-flag', 'text-blue-600', 2, '2025-11-06 03:18:00', '2025-11-06 03:18:00');

-- --------------------------------------------------------

--
-- Table structure for table `bahasa_pemrograman`
--

CREATE TABLE `bahasa_pemrograman` (
  `id` int NOT NULL,
  `nama` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Beginner, Intermediate, Advanced, Expert',
  `persentase` int NOT NULL COMMENT '0-100',
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warna` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bahasa_pemrograman`
--

INSERT INTO `bahasa_pemrograman` (`id`, `nama`, `level`, `persentase`, `icon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'PHP', 'Intermediate Level', 75, 'fab fa-php', 'text-purple-600', 1, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(2, 'JavaScript', 'Intermediate Level', 70, 'fab fa-js-square', 'text-yellow-500', 2, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(3, 'Python', 'Beginner Level', 55, 'fab fa-python', 'text-blue-600', 3, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(4, 'Java', 'Beginner Level', 60, 'fab fa-java', 'text-red-600', 4, '2025-11-06 03:18:00', '2025-11-06 03:18:00');

-- --------------------------------------------------------

--
-- Table structure for table `database_skill`
--

CREATE TABLE `database_skill` (
  `id` int NOT NULL,
  `nama` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `persentase` int NOT NULL COMMENT '0-100',
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warna` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `database_skill`
--

INSERT INTO `database_skill` (`id`, `nama`, `persentase`, `icon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'MySQL', 75, 'fas fa-database', 'text-blue-600', 1, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(2, 'PostgreSQL', 50, 'fas fa-database', 'text-green-600', 2, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(3, 'MongoDB', 45, 'fas fa-leaf', 'text-green-700', 3, '2025-11-06 03:18:00', '2025-11-06 03:18:00');

-- --------------------------------------------------------

--
-- Table structure for table `framework`
--

CREATE TABLE `framework` (
  `id` int NOT NULL,
  `nama` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Beginner, Intermediate, Advanced, Expert',
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warna` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `framework`
--

INSERT INTO `framework` (`id`, `nama`, `level`, `icon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'CodeIgniter', 'Intermediate', 'fas fa-fire', 'text-orange-600', 1, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(2, 'Laravel', 'Beginner', 'fab fa-laravel', 'text-red-600', 2, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(3, 'Bootstrap', 'Intermediate', 'fab fa-bootstrap', 'text-purple-700', 3, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(4, 'Tailwind', 'Intermediate', 'fas fa-wind', 'text-cyan-500', 4, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(5, 'jQuery', 'Beginner', 'fas fa-dollar-sign', 'text-blue-600', 5, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(6, 'WordPress', 'Beginner', 'fab fa-wordpress', 'text-blue-800', 6, '2025-11-06 03:18:00', '2025-11-06 03:18:00');

-- --------------------------------------------------------

--
-- Table structure for table `organisasi`
--

CREATE TABLE `organisasi` (
  `id` int NOT NULL,
  `posisi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_organisasi` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'fa-users',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `organisasi`
--

INSERT INTO `organisasi` (`id`, `posisi`, `nama_organisasi`, `periode`, `deskripsi`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Staff Divisi IT', 'Himpunan Mahasiswa Informatika', '2024 - 2025', 'Bertanggung jawab dalam pemeliharaan website himpunan dan membantu dokumentasi acara-acara himpunan.', 'fa-users', '2025-11-06 03:17:59', '2025-11-06 03:20:58'),
(2, 'Asisten Praktikum', 'Laboratorium Pemrograman Web', 'Sep 2023 - Sekarang', 'Membantu mahasiswa junior dalam praktikum pemrograman web, memberikan penjelasan materi, dan menilai tugas praktikum.', 'fa-chalkboard-teacher', '2025-11-06 03:17:59', '2025-11-06 03:17:59'),
(3, 'Panitia Acara', 'Workshop Web Development 2023', 'Mar 2023', 'Menjadi bagian dari tim acara dan publikasi dalam acara workshop web development untuk mahasiswa baru.', 'fa-hands-helping', '2025-11-06 03:17:59', '2025-11-06 03:17:59'),
(4, 'Peserta Hackathon', 'Hackathon Kampus 2023', 'Okt 2023', 'Berpartisipasi dalam tim hackathon mengembangkan aplikasi solusi untuk manajemen kampus dalam waktu 24 jam.', 'fa-trophy', '2025-11-06 03:17:59', '2025-11-06 03:17:59');

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int NOT NULL,
  `nama_institusi` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_pendidikan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'SD, SMP, SMA, Universitas',
  `lokasi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_mulai` year NOT NULL,
  `tahun_selesai` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tahun atau "Sekarang"',
  `ipk_nilai` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prestasi` text COLLATE utf8mb4_unicode_ci,
  `fokus_pembelajaran` text COLLATE utf8mb4_unicode_ci,
  `status` enum('aktif','selesai') COLLATE utf8mb4_unicode_ci DEFAULT 'selesai',
  `urutan` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `nama_institusi`, `jenis_pendidikan`, `lokasi`, `jurusan`, `tahun_mulai`, `tahun_selesai`, `ipk_nilai`, `prestasi`, `fokus_pembelajaran`, `status`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'Universitas Muhammadiyah Sukabumi', 'Universitas', 'Sukabumi, Indonesia', 'S1 Teknik Informatika', '2023', 'Sekarang', '3.65 / 4.00', '', 'Pemrograman Web||Basis Data||Algoritma & Struktur Data||OOP||Rekayasa Perangkat Lunak||Jaringan Komputer', 'aktif', 1, '2025-11-06 03:17:59', '2025-11-06 03:22:48'),
(2, 'SMA Negeri 5 Kota Sukabumi', 'SMA', 'Sukabumi, Indonesia', 'IPA', '2020', '2023', '87.5 / 100', '', NULL, 'selesai', 2, '2025-11-06 03:17:59', '2025-11-06 03:23:37');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman_magang`
--

CREATE TABLE `pengalaman_magang` (
  `id` int NOT NULL,
  `posisi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perusahaan` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bulan_mulai` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_mulai` year NOT NULL,
  `bulan_selesai` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_selesai` year NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `teknologi` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON array teknologi yang digunakan',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengalaman_magang`
--

INSERT INTO `pengalaman_magang` (`id`, `posisi`, `perusahaan`, `lokasi`, `bulan_mulai`, `tahun_mulai`, `bulan_selesai`, `tahun_selesai`, `deskripsi`, `teknologi`, `created_at`, `updated_at`) VALUES
(1, 'Web Development Intern', 'PT. Digital Kreativa Indonesia', 'Bandung, Indonesia', 'Jul', '2023', 'Sep', '2023', 'Membantu pengembangan website company profile menggunakan HTML, CSS, dan JavaScript||Melakukan testing dan debugging pada aplikasi web||Belajar menggunakan framework CodeIgniter untuk proyek sederhana||Membantu tim dalam dokumentasi proyek', 'HTML/CSS||JavaScript||CodeIgniter||Bootstrap||MySQL', '2025-11-06 03:17:59', '2025-11-06 03:17:59');

-- --------------------------------------------------------

--
-- Table structure for table `profil`
--

CREATE TABLE `profil` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `profesi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_singkat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `lokasi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kewarganegaraan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `linkedin` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'default-avatar.png',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `profil`
--

INSERT INTO `profil` (`id`, `nama`, `profesi`, `deskripsi_singkat`, `deskripsi`, `tanggal_lahir`, `lokasi`, `kewarganegaraan`, `email`, `telepon`, `linkedin`, `github`, `instagram`, `foto_profil`, `created_at`, `updated_at`) VALUES
(1, 'Muhammad Akmal Hakim Purawijaya', 'Mahasiswa Teknik Informatika', 'Saya seorang Mahasiswa semester 5 Teknik Informatika yang sedang fokus belajar Full-Stack Development dan belajar berbagai teknologi pemrograman modern.', 'Saya adalah mahasiswa semester 5 yang tertarik dengan dunia web development. Saat ini, saya sedang memperdalam pemahaman saya mengenai berbagai teknologi pemrograman modern, termasuk framework, bahasa pemrograman, dan tools terbaru untuk mengembangkan aplikasi web yang efisien dan interaktif. Dengan semangat belajar yang tinggi, saya terus berupaya meningkatkan kemampuan teknis saya, baik dalam front-end maupun back-end development. Saya juga aktif dalam mengikuti tren perkembangan teknologi dan berusaha untuk selalu beradaptasi dengan kemajuan industri.', '2002-03-12', 'Sukabumi, Indonesia', 'Indonesia', 'akmalhakimpurawijaya@gmail.com', '+62 857-1234-5678', 'https://linkedin.com/in/akmalhakim', 'https://github.com/akmalhakim_11', 'https://instagram.com/akmalhakim__11', 'foto.jpg', '2025-11-06 03:17:59', '2025-11-13 14:42:52');

-- --------------------------------------------------------

--
-- Table structure for table `proyek`
--

CREATE TABLE `proyek` (
  `id` int NOT NULL,
  `nama_proyek` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tugas Kuliah, Freelance, Personal, dll',
  `tahun` year NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `teknologi` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'JSON array teknologi yang digunakan',
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'fa-project-diagram',
  `highlight` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Achievement/statistik',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `proyek`
--

INSERT INTO `proyek` (`id`, `nama_proyek`, `jenis`, `tahun`, `deskripsi`, `teknologi`, `icon`, `highlight`, `created_at`, `updated_at`) VALUES
(1, 'Sistem Penjualan Online', 'Tugas Akhir Mata Kuliah', '2023', 'Website e-commerce sederhana untuk UMKM dengan fitur katalog produk, keranjang belanja, dan checkout. Dikerjakan sebagai proyek kelompok.', 'PHP||CodeIgniter||MySQL||Bootstrap', 'fa-shopping-cart', 'Proyek Kelompok (3 orang)', '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(2, 'Sistem Perpustakaan', 'Tugas Mata Kuliah', '2023', 'Aplikasi manajemen perpustakaan sederhana dengan fitur peminjaman buku, pengembalian, dan laporan. Menggunakan konsep CRUD.', 'PHP||MySQL||HTML/CSS', 'fa-book', 'Proyek Individual', '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(3, 'Landing Page Resto', 'Proyek Freelance', '2023', 'Landing page untuk restoran lokal dengan desain modern dan responsif. Menampilkan menu, galeri, dan informasi kontak.', 'HTML||CSS||JavaScript||Bootstrap', 'fa-utensils', 'Proyek Individual', '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(4, 'Kalkulator Web Interaktif', 'Proyek Belajar', '2022', 'Kalkulator web dengan tampilan menarik dan fungsionalitas lengkap. Proyek untuk belajar JavaScript DOM manipulation.', 'HTML||CSS||JavaScript', 'fa-calculator', 'Proyek Individual', '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(5, 'To-Do List App', 'Proyek Belajar', '2022', 'Aplikasi to-do list dengan fitur tambah, edit, hapus, dan mark as complete. Menggunakan local storage untuk menyimpan data.', 'HTML||CSS||JavaScript||Local Storage', 'fa-tasks', 'Proyek Individual', '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(6, 'Portfolio Website', 'Proyek Personal', '2023', 'Website portfolio pribadi untuk menampilkan CV, proyek, dan skill. Menggunakan framework Tailwind CSS untuk styling.', 'CodeIgniter 4||Tailwind CSS||PHP', 'fa-user-circle', 'Proyek Individual', '2025-11-06 03:18:00', '2025-11-06 03:18:00');

-- --------------------------------------------------------

--
-- Table structure for table `sertifikasi`
--

CREATE TABLE `sertifikasi` (
  `id` int NOT NULL,
  `nama_sertifikat` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerbit` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` year NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sertifikasi`
--

INSERT INTO `sertifikasi` (`id`, `nama_sertifikat`, `penerbit`, `tahun`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Dasar Pemrograman Web', 'Dicoding Indonesia', '2023', 'Sertifikasi dasar pemrograman web mencakup HTML, CSS, dan JavaScript', '2025-11-06 03:17:59', '2025-11-06 03:17:59'),
(2, 'JavaScript Fundamentals', 'Progate', '2022', 'Pembelajaran fundamental JavaScript untuk web development', '2025-11-06 03:17:59', '2025-11-06 03:17:59'),
(3, 'Database MySQL', 'Online Course', '2022', 'Kursus database MySQL dan query optimization', '2025-11-06 03:17:59', '2025-11-06 03:17:59');

-- --------------------------------------------------------

--
-- Table structure for table `soft_skills`
--

CREATE TABLE `soft_skills` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `soft_skills`
--

INSERT INTO `soft_skills` (`id`, `nama`, `deskripsi`, `icon`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'Teamwork', 'Kemampuan bekerja sama dalam tim dengan baik dan efektif', 'fa-users', 1, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(2, 'Communication', 'Komunikasi yang jelas dan efektif dengan tim maupun klien', 'fa-comments', 2, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(3, 'Problem Solving', 'Analisis dan penyelesaian masalah dengan pendekatan kreatif', 'fa-lightbulb', 3, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(4, 'Time Management', 'Manajemen waktu yang baik untuk menyelesaikan tugas tepat waktu', 'fa-clock', 4, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(5, 'Leadership', 'Kepemimpinan dalam memimpin tim dan proyek dengan baik', 'fa-crown', 5, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(6, 'Adaptability', 'Cepat beradaptasi dengan teknologi dan lingkungan baru', 'fa-rocket', 6, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(7, 'Critical Thinking', 'Berpikir kritis dan analitis dalam mengambil keputusan', 'fa-brain', 7, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(8, 'Growth Mindset', 'Selalu belajar dan berkembang mengikuti perkembangan teknologi', 'fa-chart-line', 8, '2025-11-06 03:18:00', '2025-11-06 03:18:00');

-- --------------------------------------------------------

--
-- Table structure for table `statistik`
--

CREATE TABLE `statistik` (
  `id` int NOT NULL,
  `label` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `statistik`
--

INSERT INTO `statistik` (`id`, `label`, `nilai`, `icon`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'Tahun Kuliah', '2.5', 'fa-calendar-alt', 1, '2025-11-06 03:17:59', '2025-11-06 03:17:59'),
(2, 'IPK Saat Ini', '3.75', 'fa-star', 2, '2025-11-06 03:17:59', '2025-11-13 14:06:07'),
(3, 'Proyek Dikerjakan', '8+', 'fa-project-diagram', 3, '2025-11-06 03:17:59', '2025-11-06 03:17:59'),
(4, 'Teknologi Dipelajari', '10+', 'fa-laptop-code', 4, '2025-11-06 03:17:59', '2025-11-06 03:17:59');

-- --------------------------------------------------------

--
-- Table structure for table `tools`
--

CREATE TABLE `tools` (
  `id` int NOT NULL,
  `nama` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tools`
--

INSERT INTO `tools` (`id`, `nama`, `icon`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'Git', 'fab fa-git-alt', 1, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(2, 'GitHub', 'fab fa-github', 2, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(3, 'VS Code', 'fas fa-code', 3, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(4, 'Command Line', 'fas fa-terminal', 4, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(5, 'Figma', 'fab fa-figma', 5, '2025-11-06 03:18:00', '2025-11-06 03:18:00'),
(6, 'phpMyAdmin', 'fas fa-database', 6, '2025-11-06 03:18:00', '2025-11-06 03:18:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahasa`
--
ALTER TABLE `bahasa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bahasa_urutan` (`urutan`);

--
-- Indexes for table `bahasa_pemrograman`
--
ALTER TABLE `bahasa_pemrograman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bahasa_pemrograman_urutan` (`urutan`);

--
-- Indexes for table `database_skill`
--
ALTER TABLE `database_skill`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_database_skill_urutan` (`urutan`);

--
-- Indexes for table `framework`
--
ALTER TABLE `framework`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_framework_urutan` (`urutan`);

--
-- Indexes for table `organisasi`
--
ALTER TABLE `organisasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pendidikan_urutan` (`urutan`);

--
-- Indexes for table `pengalaman_magang`
--
ALTER TABLE `pengalaman_magang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profil`
--
ALTER TABLE `profil`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `proyek`
--
ALTER TABLE `proyek`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sertifikasi`
--
ALTER TABLE `sertifikasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `soft_skills`
--
ALTER TABLE `soft_skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_soft_skills_urutan` (`urutan`);

--
-- Indexes for table `statistik`
--
ALTER TABLE `statistik`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_statistik_urutan` (`urutan`);

--
-- Indexes for table `tools`
--
ALTER TABLE `tools`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tools_urutan` (`urutan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahasa`
--
ALTER TABLE `bahasa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bahasa_pemrograman`
--
ALTER TABLE `bahasa_pemrograman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `database_skill`
--
ALTER TABLE `database_skill`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `framework`
--
ALTER TABLE `framework`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `organisasi`
--
ALTER TABLE `organisasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengalaman_magang`
--
ALTER TABLE `pengalaman_magang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `profil`
--
ALTER TABLE `profil`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `proyek`
--
ALTER TABLE `proyek`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sertifikasi`
--
ALTER TABLE `sertifikasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `soft_skills`
--
ALTER TABLE `soft_skills`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `statistik`
--
ALTER TABLE `statistik`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tools`
--
ALTER TABLE `tools`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
