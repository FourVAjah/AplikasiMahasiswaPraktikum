# Akademik - Praktikum Web 2
Project Laravel 9 untuk Praktikum Web 2 (Autentikasi + CRUD Data Mahasiswa)

---

## Cara Setup

### 1. Letakkan folder ini
- XAMPP → taruh folder `akademik` di dalam `htdocs/`
- Laragon → taruh folder `akademik` di dalam `www/`

### 2. Install dependency
Buka terminal di dalam folder `akademik`, lalu jalankan:
```bash
composer install
```

### 3. Buat database
Buka phpMyAdmin / HeidiSQL, buat database baru dengan nama:
```
praktikum_web2_2026
```

### 4. Konfigurasi .env
File `.env` sudah tersedia. Sesuaikan bagian ini jika perlu:
```
DB_DATABASE=praktikum_web2_2026
DB_USERNAME=root
DB_PASSWORD=
```
Jika Laragon menggunakan password berbeda, isi `DB_PASSWORD` sesuai.

### 5. Generate APP_KEY (jika belum ada)
```bash
php artisan key:generate
```

### 6. Jalankan migrasi database
```bash
php artisan migrate:fresh
```

### 7. Jalankan project
```bash
php artisan serve
```
Buka browser ke: http://127.0.0.1:8000

---

## Fitur
- Register & Login (Autentikasi)
- Halaman Home & Profile
- CRUD Data Mahasiswa (Tambah, Lihat, Edit, Hapus)
- Search mahasiswa by NIM atau Nama
- Pagination 10 data per halaman

## Struktur Tabel

### users
| Kolom | Tipe |
|-------|------|
| id | bigint (auto) |
| nama | varchar |
| username | varchar (unique) |
| password | varchar |
| remember_token | varchar |
| created_at / updated_at | timestamp |

### mahasiswas
| Kolom | Tipe |
|-------|------|
| id | bigint (auto) |
| nama | varchar |
| nim | varchar (unique) |
| jenis_kelamin | varchar |
| tempat_lahir | varchar |
| tanggal_lahir | date |
| alamat | text |
| jurusan | varchar |
| foto | text (nullable) |
| created_at / updated_at | timestamp |
