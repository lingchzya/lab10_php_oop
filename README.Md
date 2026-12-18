# Lab10Web — Aplikasi Modular PHP OOP (Praktikum 10–12)

Project ini merupakan pengembangan bertahap aplikasi web modular berbasis PHP dan MySQL/MariaDB untuk mata kuliah **Pemrograman Web**, Program Studi **S1 Teknik Informatika**, **Universitas Pelita Bangsa**.

## Identitas Mahasiswa
* **Nama:** Lingga Chezya Poetra
* **NIM:** 312510169
* **Kelas:** TI.25.C.1
* **Repository:** `https://github.com/lingchzya/lab10_php_oop`

---

## Ringkasan Pengembangan (Pertemuan 10–12)

### 1. Praktikum 10 — PHP OOP dan Framework Modular
Tahap awal pembangunan arsitektur aplikasi web modular menggunakan konsep *Object-Oriented Programming* (OOP) agar kode lebih rapi dan mudah dikembangkan.
* **Struktur Modular:** Pemisahan *class library* (`class/`), modul fitur (`module/`), dan tata letak tampilan (`template/header.php`, `sidebar.php`, `footer.php`).
* **Front Controller & Routing:** Menggunakan `index.php` dan `.htaccess` (*mod_rewrite*) dengan mekanisme *whitelist routing* (`$routes`).
* **Class Library:**
  * `Database.php` untuk koneksi MySQLi dan operasi database menggunakan *prepared statement*.
  * `Form.php` untuk pembuatan elemen form secara dinamis.
* **CRUD Artikel:** Pengelolaan data tabel `artikel` (tambah, tampil, ubah, dan hapus).

### 2. Praktikum 11 — Autentikasi dan Manajemen Sesi PHP
Penambahan lapisan keamanan pengguna dan pembatasan hak akses (*role-based access control*) tanpa merusak fitur Praktikum 10.
* **Pembaruan Database:** Penambahan kolom `password_hash` (`VARCHAR 255`) dan `role` (`VARCHAR 20`, default `'user'`) pada tabel `users`.
* **Keamanan Password:** Registrasi menggunakan `password_hash()` (`PASSWORD_DEFAULT`) dan verifikasi login menggunakan `password_verify()`.
* **Manajemen Sesi (`class/Auth.php`):**
  * Penggunaan `session_start()` dan `session_regenerate_id(true)` setelah login untuk mencegah *session fixation*.
  * Proteksi halaman melalui `Auth::requireLogin()` (redirect otomatis ke `/auth/login` jika belum login).
  * Pembatasan akses berdasarkan *role* melalui `Auth::requireRole('admin')` (mengembalikan status `403 Forbidden` bagi akun ber-role `user`).
* **Modul Baru:**
  * `module/auth/` (`register.php`, `login.php`, `logout.php`)
  * `module/dashboard/` (`index.php`, `profil.php`)
  * `module/admin/` (`kelola.php`)
* **Sidebar Dinamis:** Menu navigasi menyesuaikan status login dan *role* pengguna.

### 3. Praktikum 12 — Integrasi REST API, JSON, dan Fetch/AJAX
Pengembangan lanjutan untuk mendukung pertukaran data asynchronous menggunakan REST API berformat JSON dan Fetch API tanpa memuat ulang (*reload*) seluruh halaman.
* **Pembaruan `class/Database.php`:** Penambahan method publik CRUD khusus API (`getAllArticles`, `insertArticle`, `updateArticle`, `deleteArticle`) serta method kompatibilitas (`insertArtikel`, `updateArtikel`, `deleteArtikel`) dengan tetap menjaga enkapsulasi `private $conn`.
* **Endpoint REST API Mandiri (`api/artikel.php`):**
  * Mengirim respons murni `Content-Type: application/json; charset=utf-8` tanpa template HTML.
  * Menerapkan autentikasi *session* pada operasi tulis (`401 Unauthorized` jika belum login).
  * Menerapkan validasi input sisi server (`400 Bad Request` jika data kosong atau ID tidak valid).
* **Frontend Fetch/AJAX (`assets/js/artikel-api.js` & `module/artikel/api-demo.php`):**
  * Mengambil dan menampilkan data artikel secara otomatis (`GET`) lengkap dengan *loading state*, *empty state*, dan *error handling*.
  * Menggunakan `textContent` saat merender data untuk mencegah celah XSS.
  * Mengirim data artikel baru (`POST`) dan menghapus artikel (`DELETE`) langsung dari browser tanpa *reload*.

---

## Dokumentasi Endpoint REST API

**Base URL:** `http://localhost/lab10_php_oop/api/artikel.php`

| Method | Endpoint | Autentikasi | Keterangan | Status HTTP |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/api/artikel.php` | Publik | Mengambil seluruh daftar artikel | `200 OK`, `500` |
| `POST` | `/api/artikel.php` | Wajib Login | Menambah artikel baru | `201 Created`, `400`, `401`, `500` |
| `PUT` / `PATCH` | `/api/artikel.php?id={id}` | Wajib Login | Memperbarui artikel berdasarkan ID | `200 OK`, `400`, `401`, `500` |
| `DELETE` | `/api/artikel.php?id={id}` | Wajib Login | Menghapus artikel berdasarkan ID | `200 OK`, `400`, `401`, `404` |

### Contoh Request Body (`POST` / `PUT` / `PATCH`)
```json
{
  "judul": "Belajar REST API",
  "isi": "Contoh isi artikel yang dikirim melalui Fetch API."
}
```

### Contoh Response Sukses (`GET`)
```json
{
  "success": true,
  "data": [
    {
      "id": "3",
      "judul": "upb",
      "isi": "iiii",
      "tanggal": "2026-12-05 20:15:47"
    }
  ]
}
```

---

## Struktur Direktori Project

```text
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php
├── README.Md
├── api/
│   └── artikel.php
├── assets/
│   └── js/
│       └── artikel-api.js
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── admin/
│   │   └── kelola.php
│   ├── artikel/
│   │   ├── api-demo.php
│   │   ├── hapus.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   └── dashboard/
│       ├── index.php
│       └── profil.php
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php
```

---

## Cara Menjalankan Aplikasi
1. Simpan folder `lab10_php_oop` di dalam direktori `htdocs` (XAMPP).
2. Jalankan layanan **Apache** dan **MySQL** pada XAMPP Control Panel.
3. Buat database `latihan_oop` di phpMyAdmin beserta tabel `artikel` dan `users`.
4. Sesuaikan kredensial database pada file `config.php`.
5. Akses aplikasi melalui browser:
   * Halaman Utama / Daftar Artikel: `http://localhost/lab10_php_oop/artikel/index`
   * Registrasi / Login: `http://localhost/lab10_php_oop/auth/register` & `http://localhost/lab10_php_oop/auth/login`
   * Demo REST API (Fetch/AJAX): `http://localhost/lab10_php_oop/artikel/api-demo`
   * Endpoint JSON murni: `http://localhost/lab10_php_oop/api/artikel.php`