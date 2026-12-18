# Praktikum 10 & 11: PHP OOP, Framework Modular, Autentikasi, dan Manajemen Sesi

**Nama:** Lingga Chezya Poetra  
**NIM:** 312510169  
**Kelas:** TI.25.C.1  
**Mata Kuliah:** Pemrograman Web  

---

## Deskripsi Project
Repository **Lab10Web** (`lab10_php_oop`) berisi pengembangan aplikasi web berbasis *Object-Oriented Programming* (OOP) pada PHP yang dilanjutkan dengan fitur autentikasi dan otorisasi.
* **Praktikum 10:** Membangun kerangka aplikasi CRUD (*Create, Read, Update, Delete*) modular dengan pemisahan `class/` (`Database`, `Form`), `module/`, `template/`, *front controller* (`index.php`), dan *whitelist routing* via `.htaccess`.
* **Praktikum 11:** Menambahkan sistem registrasi (password hash), login, logout, manajemen session (`session_start` & `session_regenerate_id`), proteksi route (`Auth::requireLogin()`), halaman profil, serta pembatasan hak akses berbasis role (`user` dan `admin` via `Auth::requireRole()`).

## Kebutuhan Perangkat
* **Web Server:** Apache (XAMPP / Laragon) dengan `mod_rewrite` aktif
* **Bahasa Pemrograman:** PHP >= 8.0
* **Database:** MySQL / MariaDB
* **Editor & Browser:** Visual Studio Code & Web Browser (Chrome/Edge/Firefox)

## Instalasi & Konfigurasi Database
1. Salin atau *clone* repository ini ke dalam direktori root web server (`C:\xampp\htdocs\lab10_php_oop`).
2. Jalankan layanan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat database **`latihan_oop`**, lalu jalankan perintah SQL berikut pada tab **SQL**:

```sql
CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

-- Tabel artikel (Praktikum 10)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel users (Praktikum 10)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

-- Perubahan skema tabel users (Praktikum 11)
ALTER TABLE users
ADD COLUMN password_hash VARCHAR(255) NOT NULL,
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

lab10_php_oop/
├── .htaccess               # Aturan URL rewrite Apache
├── config.php              # Konfigurasi koneksi database
├── index.php               # Front controller, session_start(), & whitelist router
├── mobil.php               # Praktik awal class dan object Mobil
├── Mahasiswa.php           # Latihan 1: Class dan object Mahasiswa
├── form_input.php          # Latihan 2: Implementasi form dinamis & POST
├── uji_db.php              # Latihan 3: Pengujian koneksi dan operasi Database
├── class/
│   ├── Database.php        # Koneksi MySQLi, CRUD artikel, findUserByEmail & registerUser
│   ├── Form.php            # Pembangkit elemen form HTML dinamis
│   └── Auth.php            # Pengecekan login, user session, & role (403)
├── module/
│   ├── artikel/
│   │   ├── index.php       # Daftar artikel (Read)
│   │   ├── tambah.php      # Tambah artikel (Create - Wajib Login)
│   │   ├── ubah.php        # Ubah artikel (Update - Wajib Login)
│   │   └── hapus.php       # Hapus artikel (Delete - Wajib Login)
│   ├── auth/
│   │   ├── register.php    # Registrasi pengguna baru (password_hash)
│   │   ├── login.php       # Login & verifikasi (password_verify)
│   │   └── logout.php      # Hapus session & cookie
│   ├── dashboard/
│   │   ├── index.php       # Halaman dashboard pengguna (Wajib Login)
│   │   └── profil.php      # Halaman profil dari data session (Wajib Login)
│   └── admin/
│       └── kelola.php      # Panel pengelolaan pengguna (Khusus Role admin)
└── template/
    ├── header.php          # Komponen header dan CSS layout
    ├── sidebar.php         # Menu navigasi dinamis sesuai status login & role
    └── footer.php          # Komponen footer halaman


-Akun Uji (Tanpa Password Asli)
Akun User Biasa: user@example.com (Role: user, didaftarkan melalui /lab10_php_oop/auth/register)
-Akun Admin: admin@example.com (Role: admin, diubah secara manual melalui phpMyAdmin dengan query UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';)