# 📦 PANDUAN SETUP DATABASE

Panduan lengkap untuk setup database MySQL untuk aplikasi CV.

## 📋 Langkah-Langkah Setup

### 1. Import Struktur Database

1. Buka **phpMyAdmin** atau MySQL client Anda
2. Klik tab **SQL**
3. Copy seluruh isi file `cv_database_structure.sql`
4. Paste di SQL query box
5. Klik **Go** atau **Execute**

✅ Database `cv_database` dan semua tabel akan terbuat

### 2. Import Data Awal

1. Pastikan database `cv_database` sudah selected
2. Klik tab **SQL** lagi
3. Copy seluruh isi file `cv_database_data.sql`
4. Paste di SQL query box
5. Klik **Go** atau **Execute**

✅ Semua data awal akan ter-insert

### 3. Verifikasi Database

Cek apakah semua tabel sudah ter-create dengan data:

```sql
USE cv_database;

-- Cek tabel profil
SELECT * FROM profil;

-- Cek tabel statistik
SELECT * FROM statistik;

-- Cek tabel pendidikan
SELECT * FROM pendidikan;

-- Dan seterusnya...
```

## 📊 Struktur Database

Database terdiri dari **13 tabel**:

### 1. **profil**
- Menyimpan data pribadi (nama, kontak, dll)
- 1 row saja

### 2. **statistik**
- Quick stats di homepage
- 4 rows (Tahun Kuliah, IPK, Proyek, Teknologi)

### 3. **pendidikan**
- Riwayat pendidikan formal
- Multiple rows, ordered by urutan

### 4. **sertifikasi**
- Sertifikat yang dimiliki
- Multiple rows

### 5. **pengalaman_magang**
- Pengalaman magang/internship
- Multiple rows

### 6. **organisasi**
- Pengalaman organisasi
- Multiple rows

### 7. **proyek**
- Proyek yang pernah dikerjakan
- Multiple rows

### 8. **bahasa_pemrograman**
- Bahasa pemrograman yang dikuasai
- Multiple rows, ordered by urutan

### 9. **framework**
- Framework & library yang dikuasai
- Multiple rows, ordered by urutan

### 10. **database_skill**
- Database yang dikuasai
- Multiple rows, ordered by urutan

### 11. **tools**
- Tools & DevOps yang dikuasai
- Multiple rows, ordered by urutan

### 12. **soft_skills**
- Soft skills
- Multiple rows, ordered by urutan

### 13. **bahasa**
- Bahasa yang dikuasai (Indonesia, Inggris, dll)
- Multiple rows, ordered by urutan

## ✏️ Cara Mengelola Data

### Edit Data via phpMyAdmin

1. Buka phpMyAdmin
2. Pilih database `cv_database`
3. Pilih tabel yang ingin diedit
4. Klik tab **Browse** untuk melihat data
5. Klik icon **Edit** (pensil) untuk edit row
6. Atau klik **Insert** untuk tambah data baru
7. Atau klik **Delete** untuk hapus data

### Format Khusus

Beberapa field menggunakan separator `||` untuk menyimpan array data:

**Contoh di tabel pendidikan:**
```
prestasi: "Prestasi 1||Prestasi 2||Prestasi 3"
fokus_pembelajaran: "Mata Kuliah 1||Mata Kuliah 2"
```

**Contoh di tabel pengalaman_magang:**
```
deskripsi: "Deskripsi 1||Deskripsi 2||Deskripsi 3"
teknologi: "PHP||JavaScript||MySQL"
```

**Contoh di tabel proyek:**
```
teknologi: "Laravel||Vue.js||MySQL"
```

### Tips Mengelola Data

**1. Field Urutan**
- Gunakan field `urutan` untuk mengatur urutan tampilan
- Nilai lebih kecil = tampil lebih dulu
- Contoh: 1, 2, 3, 4...

**2. Field Icon**
- Gunakan Font Awesome class
- Contoh: `fa-users`, `fab fa-github`, `fas fa-code`
- Lihat icons di: https://fontawesome.com/icons

**3. Field Warna**
- Gunakan Tailwind CSS class
- Contoh: `text-purple-600`, `text-blue-500`

**4. Field Tahun**
- Untuk tahun_selesai bisa isi "Sekarang" jika masih aktif
- Atau tahun misal "2023"

## 🔧 Troubleshooting

### Error: Access denied for user

**Solusi:**
- Pastikan username dan password di `app/Config/Database.php` benar
- Default Laragon: username=`root`, password=`kosong`

### Error: Unknown database 'cv_database'

**Solusi:**
- Import file `cv_database_structure.sql` terlebih dahulu
- Atau buat database manual via phpMyAdmin

### Data tidak muncul di website

**Solusi:**
1. Cek koneksi database di `app/Config/Database.php`
2. Pastikan semua data sudah ter-import
3. Clear cache: hapus folder `writable/cache/*`
4. Restart web server

### Character encoding bermasalah

**Solusi:**
- Pastikan semua tabel menggunakan charset `utf8mb4`
- Collation: `utf8mb4_unicode_ci`
- Sudah diatur di SQL file struktur

## 📝 Contoh Query untuk Edit Data

### Update Nama Profil
```sql
UPDATE profil SET nama = 'Nama Baru' WHERE id = 1;
```

### Tambah Sertifikat Baru
```sql
INSERT INTO sertifikasi (nama_sertifikat, penerbit, tahun, deskripsi) 
VALUES ('Nama Sertifikat', 'Penerbit', 2024, 'Deskripsi sertifikat');
```

### Edit IPK
```sql
UPDATE statistik SET nilai = '3.75' WHERE label = 'IPK Saat Ini';
```

### Tambah Proyek Baru
```sql
INSERT INTO proyek (nama_proyek, jenis, tahun, deskripsi, teknologi, icon, highlight) 
VALUES (
    'Nama Proyek', 
    'Jenis Proyek', 
    2024, 
    'Deskripsi proyek',
    'Tech1||Tech2||Tech3',
    'fa-project-diagram',
    'Highlight proyek'
);
```

## 🎯 Next Steps

Setelah database setup:

1. ✅ Pastikan aplikasi bisa connect ke database
2. ✅ Cek semua halaman berfungsi
3. ✅ Edit data sesuai profil Anda
4. ✅ Test tampilan di browser

---

**Note:** Tidak perlu CRUD di aplikasi. Semua pengelolaan data dilakukan langsung dari phpMyAdmin atau DBMS lainnya.

