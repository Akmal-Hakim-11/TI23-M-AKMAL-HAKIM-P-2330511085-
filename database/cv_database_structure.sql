-- =====================================================
-- DATABASE STRUKTUR UNTUK APLIKASI CV
-- =====================================================
-- Dibuat untuk CodeIgniter 4
-- Database: cv_database
-- =====================================================

-- Buat database (jika belum ada)
CREATE DATABASE IF NOT EXISTS cv_database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cv_database;

-- =====================================================
-- 1. TABEL PROFIL PRIBADI
-- =====================================================
CREATE TABLE IF NOT EXISTS profil (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    profesi VARCHAR(100) NOT NULL,
    deskripsi_singkat VARCHAR(255) DEFAULT NULL,
    deskripsi TEXT NOT NULL,
    tanggal_lahir DATE NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    kewarganegaraan VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    linkedin VARCHAR(200),
    github VARCHAR(200),
    instagram VARCHAR(200),
    foto_profil VARCHAR(255) DEFAULT 'default-avatar.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. TABEL STATISTIK (Quick Stats)
-- =====================================================
CREATE TABLE IF NOT EXISTS statistik (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    label VARCHAR(50) NOT NULL,
    nilai VARCHAR(20) NOT NULL,
    icon VARCHAR(50) NOT NULL,
    urutan INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. TABEL PENDIDIKAN
-- =====================================================
CREATE TABLE IF NOT EXISTS pendidikan (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama_institusi VARCHAR(200) NOT NULL,
    jenis_pendidikan VARCHAR(50) NOT NULL COMMENT 'SD, SMP, SMA, Universitas',
    lokasi VARCHAR(100) NOT NULL,
    jurusan VARCHAR(100),
    tahun_mulai YEAR NOT NULL,
    tahun_selesai VARCHAR(20) NOT NULL COMMENT 'Tahun atau "Sekarang"',
    ipk_nilai VARCHAR(20),
    prestasi TEXT,
    fokus_pembelajaran TEXT,
    status ENUM('aktif', 'selesai') DEFAULT 'selesai',
    urutan INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. TABEL SERTIFIKASI
-- =====================================================
CREATE TABLE IF NOT EXISTS sertifikasi (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama_sertifikat VARCHAR(200) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun YEAR NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. TABEL PENGALAMAN MAGANG
-- =====================================================
CREATE TABLE IF NOT EXISTS pengalaman_magang (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    posisi VARCHAR(100) NOT NULL,
    perusahaan VARCHAR(200) NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    bulan_mulai VARCHAR(20) NOT NULL,
    tahun_mulai YEAR NOT NULL,
    bulan_selesai VARCHAR(20) NOT NULL,
    tahun_selesai YEAR NOT NULL,
    deskripsi TEXT NOT NULL,
    teknologi TEXT COMMENT 'JSON array teknologi yang digunakan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. TABEL ORGANISASI
-- =====================================================
CREATE TABLE IF NOT EXISTS organisasi (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    posisi VARCHAR(100) NOT NULL,
    nama_organisasi VARCHAR(200) NOT NULL,
    periode VARCHAR(50) NOT NULL,
    deskripsi TEXT NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-users',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. TABEL PROYEK
-- =====================================================
CREATE TABLE IF NOT EXISTS proyek (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama_proyek VARCHAR(200) NOT NULL,
    jenis VARCHAR(100) NOT NULL COMMENT 'Tugas Kuliah, Freelance, Personal, dll',
    tahun YEAR NOT NULL,
    deskripsi TEXT NOT NULL,
    teknologi TEXT NOT NULL COMMENT 'JSON array teknologi yang digunakan',
    icon VARCHAR(50) DEFAULT 'fa-project-diagram',
    highlight VARCHAR(100) COMMENT 'Achievement/statistik',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 8. TABEL BAHASA PEMROGRAMAN
-- =====================================================
CREATE TABLE IF NOT EXISTS bahasa_pemrograman (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL,
    level VARCHAR(50) NOT NULL COMMENT 'Beginner, Intermediate, Advanced, Expert',
    persentase INT(11) NOT NULL COMMENT '0-100',
    icon VARCHAR(50) NOT NULL,
    warna VARCHAR(50) NOT NULL,
    urutan INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 9. TABEL FRAMEWORK & LIBRARY
-- =====================================================
CREATE TABLE IF NOT EXISTS framework (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL,
    level VARCHAR(50) NOT NULL COMMENT 'Beginner, Intermediate, Advanced, Expert',
    icon VARCHAR(50) NOT NULL,
    warna VARCHAR(50) NOT NULL,
    urutan INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 10. TABEL DATABASE
-- =====================================================
CREATE TABLE IF NOT EXISTS database_skill (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL,
    persentase INT(11) NOT NULL COMMENT '0-100',
    icon VARCHAR(50) NOT NULL,
    warna VARCHAR(50) NOT NULL,
    urutan INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 11. TABEL TOOLS & DEVOPS
-- =====================================================
CREATE TABLE IF NOT EXISTS tools (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL,
    icon VARCHAR(50) NOT NULL,
    urutan INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 12. TABEL SOFT SKILLS
-- =====================================================
CREATE TABLE IF NOT EXISTS soft_skills (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    icon VARCHAR(50) NOT NULL,
    urutan INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 13. TABEL BAHASA (LANGUAGE)
-- =====================================================
CREATE TABLE IF NOT EXISTS bahasa (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL,
    level VARCHAR(50) NOT NULL COMMENT 'Native, Professional, Intermediate, Elementary',
    bintang INT(11) NOT NULL COMMENT '1-5',
    icon_bendera VARCHAR(50) NOT NULL,
    warna VARCHAR(50) NOT NULL,
    urutan INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INDEX untuk performa
-- =====================================================
CREATE INDEX idx_pendidikan_urutan ON pendidikan(urutan);
CREATE INDEX idx_bahasa_pemrograman_urutan ON bahasa_pemrograman(urutan);
CREATE INDEX idx_framework_urutan ON framework(urutan);
CREATE INDEX idx_database_skill_urutan ON database_skill(urutan);
CREATE INDEX idx_tools_urutan ON tools(urutan);
CREATE INDEX idx_soft_skills_urutan ON soft_skills(urutan);
CREATE INDEX idx_bahasa_urutan ON bahasa(urutan);
CREATE INDEX idx_statistik_urutan ON statistik(urutan);


