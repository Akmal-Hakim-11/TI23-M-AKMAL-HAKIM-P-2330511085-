-- =====================================================
-- DATA AWAL UNTUK APLIKASI CV
-- =====================================================
-- Import file ini setelah cv_database_structure.sql
-- =====================================================

USE cv_database;

-- =====================================================
-- 1. DATA PROFIL PRIBADI
-- =====================================================
INSERT INTO profil (nama, profesi, deskripsi_singkat, deskripsi, tanggal_lahir, lokasi, kewarganegaraan, email, telepon, linkedin, github, instagram, foto_profil) VALUES
('Budi Santoso', 'Mahasiswa Teknik Informatika', 'Mahasiswa semester 5 Teknik Informatika yang fokus pada pengembangan web modern.', 'Mahasiswa semester 5 yang tertarik dengan web development dan sedang belajar berbagai teknologi pemrograman modern.', '2002-03-12', 'Bandung, Indonesia', 'Indonesia', 'budisantoso@student.univ.ac.id', '+62 857-1234-5678', 'https://linkedin.com/in/budisantoso', 'https://github.com/budisantoso', 'https://instagram.com/budisantoso', 'default-avatar.png');

-- =====================================================
-- 2. DATA STATISTIK
-- =====================================================
INSERT INTO statistik (label, nilai, icon, urutan) VALUES
('Tahun Kuliah', '2.5', 'fa-calendar-alt', 1),
('IPK Saat Ini', '3.65', 'fa-star', 2),
('Proyek Dikerjakan', '8+', 'fa-project-diagram', 3),
('Teknologi Dipelajari', '10+', 'fa-laptop-code', 4);

-- =====================================================
-- 3. DATA PENDIDIKAN
-- =====================================================
INSERT INTO pendidikan (nama_institusi, jenis_pendidikan, lokasi, jurusan, tahun_mulai, tahun_selesai, ipk_nilai, prestasi, fokus_pembelajaran, status, urutan) VALUES
('Universitas Telkom', 'Universitas', 'Bandung, Indonesia', 'S1 Teknik Informatika', 2021, 'Sekarang', '3.65 / 4.00', 'Anggota Himpunan Mahasiswa Informatika||Peserta Hackathon Kampus 2023||Asisten Praktikum Pemrograman Web', 'Pemrograman Web||Basis Data||Algoritma & Struktur Data||OOP||Rekayasa Perangkat Lunak||Jaringan Komputer', 'aktif', 1),
('SMA Negeri 5 Bandung', 'SMA', 'Bandung, Indonesia', 'IPA (Ilmu Pengetahuan Alam)', 2018, '2021', '87.5 / 100', 'Anggota Tim Olimpiade Komputer Sekolah||Peserta Lomba Karya Tulis Ilmiah Tingkat Kota||Anggota Ekstrakulikuler Robotika', NULL, 'selesai', 2);

-- =====================================================
-- 4. DATA SERTIFIKASI
-- =====================================================
INSERT INTO sertifikasi (nama_sertifikat, penerbit, tahun, deskripsi) VALUES
('Dasar Pemrograman Web', 'Dicoding Indonesia', 2023, 'Sertifikasi dasar pemrograman web mencakup HTML, CSS, dan JavaScript'),
('JavaScript Fundamentals', 'Progate', 2022, 'Pembelajaran fundamental JavaScript untuk web development'),
('Database MySQL', 'Online Course', 2022, 'Kursus database MySQL dan query optimization');

-- =====================================================
-- 5. DATA PENGALAMAN MAGANG
-- =====================================================
INSERT INTO pengalaman_magang (posisi, perusahaan, lokasi, bulan_mulai, tahun_mulai, bulan_selesai, tahun_selesai, deskripsi, teknologi) VALUES
('Web Development Intern', 'PT. Digital Kreativa Indonesia', 'Bandung, Indonesia', 'Jul', 2023, 'Sep', 2023, 'Membantu pengembangan website company profile menggunakan HTML, CSS, dan JavaScript||Melakukan testing dan debugging pada aplikasi web||Belajar menggunakan framework CodeIgniter untuk proyek sederhana||Membantu tim dalam dokumentasi proyek', 'HTML/CSS||JavaScript||CodeIgniter||Bootstrap||MySQL');

-- =====================================================
-- 6. DATA ORGANISASI
-- =====================================================
INSERT INTO organisasi (posisi, nama_organisasi, periode, deskripsi, icon) VALUES
('Staff Divisi IT', 'Himpunan Mahasiswa Informatika', '2022 - 2023', 'Bertanggung jawab dalam pemeliharaan website himpunan dan membantu dokumentasi acara-acara himpunan.', 'fa-users'),
('Asisten Praktikum', 'Laboratorium Pemrograman Web', 'Sep 2023 - Sekarang', 'Membantu mahasiswa junior dalam praktikum pemrograman web, memberikan penjelasan materi, dan menilai tugas praktikum.', 'fa-chalkboard-teacher'),
('Panitia Acara', 'Workshop Web Development 2023', 'Mar 2023', 'Menjadi bagian dari tim acara dan publikasi dalam acara workshop web development untuk mahasiswa baru.', 'fa-hands-helping'),
('Peserta Hackathon', 'Hackathon Kampus 2023', 'Okt 2023', 'Berpartisipasi dalam tim hackathon mengembangkan aplikasi solusi untuk manajemen kampus dalam waktu 24 jam.', 'fa-trophy');

-- =====================================================
-- 7. DATA PROYEK
-- =====================================================
INSERT INTO proyek (nama_proyek, jenis, tahun, deskripsi, teknologi, icon, highlight) VALUES
('Sistem Penjualan Online', 'Tugas Akhir Mata Kuliah', 2023, 'Website e-commerce sederhana untuk UMKM dengan fitur katalog produk, keranjang belanja, dan checkout. Dikerjakan sebagai proyek kelompok.', 'PHP||CodeIgniter||MySQL||Bootstrap', 'fa-shopping-cart', 'Proyek Kelompok (3 orang)'),
('Sistem Perpustakaan', 'Tugas Mata Kuliah', 2023, 'Aplikasi manajemen perpustakaan sederhana dengan fitur peminjaman buku, pengembalian, dan laporan. Menggunakan konsep CRUD.', 'PHP||MySQL||HTML/CSS', 'fa-book', 'Proyek Individual'),
('Landing Page Resto', 'Proyek Freelance', 2023, 'Landing page untuk restoran lokal dengan desain modern dan responsif. Menampilkan menu, galeri, dan informasi kontak.', 'HTML||CSS||JavaScript||Bootstrap', 'fa-utensils', 'Proyek Individual'),
('Kalkulator Web Interaktif', 'Proyek Belajar', 2022, 'Kalkulator web dengan tampilan menarik dan fungsionalitas lengkap. Proyek untuk belajar JavaScript DOM manipulation.', 'HTML||CSS||JavaScript', 'fa-calculator', 'Proyek Individual'),
('To-Do List App', 'Proyek Belajar', 2022, 'Aplikasi to-do list dengan fitur tambah, edit, hapus, dan mark as complete. Menggunakan local storage untuk menyimpan data.', 'HTML||CSS||JavaScript||Local Storage', 'fa-tasks', 'Proyek Individual'),
('Portfolio Website', 'Proyek Personal', 2023, 'Website portfolio pribadi untuk menampilkan CV, proyek, dan skill. Menggunakan framework Tailwind CSS untuk styling.', 'CodeIgniter 4||Tailwind CSS||PHP', 'fa-user-circle', 'Proyek Individual');

-- =====================================================
-- 8. DATA BAHASA PEMROGRAMAN
-- =====================================================
INSERT INTO bahasa_pemrograman (nama, level, persentase, icon, warna, urutan) VALUES
('PHP', 'Intermediate Level', 75, 'fab fa-php', 'text-purple-600', 1),
('JavaScript', 'Intermediate Level', 70, 'fab fa-js-square', 'text-yellow-500', 2),
('Python', 'Beginner Level', 55, 'fab fa-python', 'text-blue-600', 3),
('Java', 'Beginner Level', 60, 'fab fa-java', 'text-red-600', 4);

-- =====================================================
-- 9. DATA FRAMEWORK & LIBRARY
-- =====================================================
INSERT INTO framework (nama, level, icon, warna, urutan) VALUES
('CodeIgniter', 'Intermediate', 'fas fa-fire', 'text-orange-600', 1),
('Laravel', 'Beginner', 'fab fa-laravel', 'text-red-600', 2),
('Bootstrap', 'Intermediate', 'fab fa-bootstrap', 'text-purple-700', 3),
('Tailwind', 'Intermediate', 'fas fa-wind', 'text-cyan-500', 4),
('jQuery', 'Beginner', 'fas fa-dollar-sign', 'text-blue-600', 5),
('WordPress', 'Beginner', 'fab fa-wordpress', 'text-blue-800', 6);

-- =====================================================
-- 10. DATA DATABASE
-- =====================================================
INSERT INTO database_skill (nama, persentase, icon, warna, urutan) VALUES
('MySQL', 75, 'fas fa-database', 'text-blue-600', 1),
('PostgreSQL', 50, 'fas fa-database', 'text-green-600', 2),
('MongoDB', 45, 'fas fa-leaf', 'text-green-700', 3);

-- =====================================================
-- 11. DATA TOOLS & DEVOPS
-- =====================================================
INSERT INTO tools (nama, icon, urutan) VALUES
('Git', 'fab fa-git-alt', 1),
('GitHub', 'fab fa-github', 2),
('VS Code', 'fas fa-code', 3),
('Command Line', 'fas fa-terminal', 4),
('Figma', 'fab fa-figma', 5),
('phpMyAdmin', 'fas fa-database', 6);

-- =====================================================
-- 12. DATA SOFT SKILLS
-- =====================================================
INSERT INTO soft_skills (nama, deskripsi, icon, urutan) VALUES
('Teamwork', 'Kemampuan bekerja sama dalam tim dengan baik dan efektif', 'fa-users', 1),
('Communication', 'Komunikasi yang jelas dan efektif dengan tim maupun klien', 'fa-comments', 2),
('Problem Solving', 'Analisis dan penyelesaian masalah dengan pendekatan kreatif', 'fa-lightbulb', 3),
('Time Management', 'Manajemen waktu yang baik untuk menyelesaikan tugas tepat waktu', 'fa-clock', 4),
('Leadership', 'Kepemimpinan dalam memimpin tim dan proyek dengan baik', 'fa-crown', 5),
('Adaptability', 'Cepat beradaptasi dengan teknologi dan lingkungan baru', 'fa-rocket', 6),
('Critical Thinking', 'Berpikir kritis dan analitis dalam mengambil keputusan', 'fa-brain', 7),
('Growth Mindset', 'Selalu belajar dan berkembang mengikuti perkembangan teknologi', 'fa-chart-line', 8);

-- =====================================================
-- 13. DATA BAHASA (LANGUAGE)
-- =====================================================
INSERT INTO bahasa (nama, level, bintang, icon_bendera, warna, urutan) VALUES
('Bahasa Indonesia', 'Native Speaker', 5, 'fas fa-flag', 'text-red-600', 1),
('English', 'Professional Working', 4, 'fas fa-flag', 'text-blue-600', 2);


