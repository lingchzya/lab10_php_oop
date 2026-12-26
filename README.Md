# Lab10Web — Aplikasi Modular PHP OOP (Praktikum 10–13)

Project ini merupakan pengembangan bertahap aplikasi web modular berbasis PHP dan MySQL/MariaDB untuk mata kuliah **Pemrograman Web**, Program Studi **S1 Teknik Informatika**, **Universitas Pelita Bangsa**.

## Identitas Mahasiswa
* **Nama:** Lingga Chezya Poetra
* **NIM:** 312510169
* **Kelas:** TI.25.C.1
* **Repository:** `https://github.com/lingchzya/lab10_php_oop`

---

## Ringkasan Pengembangan (Pertemuan 10–13)

### 1. Praktikum 10 — PHP OOP dan Framework Modular
Tahap awal pembangunan arsitektur aplikasi web modular menggunakan konsep *Object-Oriented Programming* (OOP).
* **Struktur Modular:** Pemisahan *class library* (`class/`), modul fitur (`module/`), dan tata letak tampilan (`template/header.php`, `sidebar.php`, `footer.php`).
* **Front Controller & Routing:** Menggunakan `index.php` dan `.htaccess` (*mod_rewrite*) dengan mekanisme *whitelist routing* (`$routes`).
* **Class Library:**
  * `Database.php` untuk koneksi MySQLi dan operasi database menggunakan *prepared statement*.
  * `Form.php` untuk pembuatan elemen form secara dinamis.
* **CRUD Artikel:** Pengelolaan data tabel `artikel` (tambah, tampil, ubah, dan hapus).

### 2. Praktikum 11 — Autentikasi dan Manajemen Sesi PHP
Penambahan lapisan keamanan pengguna dan pembatasan hak akses (*role-based access control*).
* **Pembaruan Database:** Penambahan kolom `password_hash` (`VARCHAR 255`) dan `role` (`VARCHAR 20`, default `'user'`) pada tabel `users`.
* **Keamanan Password:** Registrasi menggunakan `password_hash()` (`PASSWORD_DEFAULT`) dan verifikasi login menggunakan `password_verify()`.
* **Manajemen Sesi (`class/Auth.php`):**
  * Penggunaan `session_start()` dan `session_regenerate_id(true)` setelah login untuk mencegah *session fixation*.
  * Proteksi halaman melalui `Auth::requireLogin()`.
  * Pembatasan akses berdasarkan *role* melalui `Auth::requireRole('admin')`.
* **Modul Baru:** `module/auth/` (`register.php`, `login.php`, `logout.php`), `module/dashboard/` (`index.php`, `profil.php`), dan `module/admin/` (`kelola.php`).
* **Sidebar Dinamis:** Menu navigasi menyesuaikan status login dan *role* pengguna.

### 3. Praktikum 12 — Integrasi REST API, JSON, dan Fetch/AJAX
Pengembangan lanjutan untuk mendukung pertukaran data *asynchronous* menggunakan REST API berformat JSON dan Fetch API.
* **Pembaruan `class/Database.php`:** Penambahan method publik CRUD khusus API (`getAllArticles`, `insertArticle`, `updateArticle`, `deleteArticle`) serta method kompatibilitas (`insertArtikel`, `updateArtikel`, `deleteArtikel`) dengan tetap menjaga enkapsulasi `private $conn`.
* **Endpoint REST API (`api/artikel.php`):** Respons murni `application/json; charset=utf-8`, autentikasi *session* pada operasi tulis (`401 Unauthorized`), dan validasi input sisi server (`400 Bad Request`).
* **Frontend Fetch/AJAX (`assets/js/artikel-api.js` & `module/artikel/api-demo.php`):** Menampilkan (`GET`), menambah (`POST`), dan menghapus (`DELETE`) artikel tanpa *reload* halaman, menggunakan `textContent` untuk mencegah XSS.

### 4. Praktikum 13 — Testing, Debugging, Performa, Usability & Pagination AJAX
Tahap pengujian kualitas aplikasi serta penambahan fitur pagination dan pencarian data *asynchronous*.
* **Pembaruan `class/Database.php`:** Penambahan method publik `countArtikelByKeyword($keyword)` dan `getArtikelPaginated($keyword, $limit, $offset)` menggunakan *prepared statement* (`LIMIT` dan `OFFSET`).
* **Endpoint Pagination & Pencarian (`api/artikel-list.php`):** Menerima parameter `q` dan `page`, lalu mengembalikan JSON berisi `success`, `data`, dan informasi `pagination` (`current_page`, `per_page`, `total`, `total_pages`).
* **Frontend Pencarian & Pagination (`assets/js/artikel-list.js` & `module/artikel/index.php`):**
  * Dilengkapi mekanisme *debounce* `350 ms` agar tidak mengirim request berlebihan saat mengetik cepat.
  * Nomor halaman otomatis kembali ke halaman `1` ketika kata kunci pencarian berubah.
  * Menangani kondisi *loading*, data kosong (`Data tidak ditemukan.`), dan error request (`Data gagal dimuat.`).
* **Hasil Pengujian & Audit Performa:**
  * Seluruh test case fungsional (`TC-01` s.d. `TC-10`) dan pengujian AJAX (`AJ-01` s.d. `AJ-08`) berstatus **PASS**.
  * Audit **Lighthouse Performance** mencapai skor **100 (Hijau)** pada halaman `/artikel/index` (`4 requests`, `6.6 kB transferred`) maupun `/auth/login`.
  * Debugging error `404 Not Found` akibat penempatan file `artikel-list.php` yang awalnya berada di `module/artikel/` telah diperbaiki dengan memindahkannya ke `api/artikel-list.php`.

---

## Dokumentasi Endpoint REST API

### 1. CRUD Artikel (`/api/artikel.php`)
| Method | Endpoint | Autentikasi | Keterangan | Status HTTP |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/api/artikel.php` | Publik | Mengambil seluruh daftar artikel | `200 OK`, `500` |
| `POST` | `/api/artikel.php` | Wajib Login | Menambah artikel baru | `201 Created`, `400`, `401`, `500` |
| `PUT` / `PATCH` | `/api/artikel.php?id={id}` | Wajib Login | Memperbarui artikel berdasarkan ID | `200 OK`, `400`, `401`, `500` |
| `DELETE` | `/api/artikel.php?id={id}` | Wajib Login | Menghapus artikel berdasarkan ID | `200 OK`, `400`, `401`, `404` |

### 2. Pagination & Pencarian AJAX (`/api/artikel-list.php`)
* **Method:** `GET` (Publik)
* **Contoh URL:** `http://localhost/lab10_php_oop/api/artikel-list.php?q=fonetik&page=1`
* **Contoh Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 6,
      "judul": "Analisis Fonetik pada Realisasi Konsonan dalam Bahasa Indonesia",
      "isi": "ABSTRAK Artikel ini bertujuan untuk melakukan analisis fonetik...",
      "tanggal": "2026-12-27 02:30:00"
    }
  ],
  "pagination": {
    "current_page": 1,
    "per_page": 1,
    "total": 2,
    "total_pages": 2
  }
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
│   ├── artikel.php
│   └── artikel-list.php
├── assets/
│   └── js/
│       ├── artikel-api.js
│       └── artikel-list.js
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
   * Daftar Artikel + Pencarian & Pagination AJAX: `http://localhost/lab10_php_oop/artikel/index`
   * Demo REST API (CRUD AJAX): `http://localhost/lab10_php_oop/artikel/api-demo`
   * Registrasi / Login: `http://localhost/lab10_php_oop/auth/register` & `http://localhost/lab10_php_oop/auth/login`
   * Endpoint JSON CRUD: `http://localhost/lab10_php_oop/api/artikel.php`
   * Endpoint JSON Pagination & Pencarian: `http://localhost/lab10_php_oop/api/artikel-list.php?q=&page=1`