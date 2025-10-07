
# 🎬 Website Rental Film

Proyek ini merupakan website **Rental Film Online** sederhana berbasis **PHP & MySQL**, yang dikembangkan sebagai tugas akhir kelompok. Website ini memungkinkan pengguna untuk **melihat daftar film, menyewa film**, serta **mengelola data film dan penyewaan** melalui panel admin.

## 🚀 Tujuan Proyek

Membuat website berbasis PHP untuk melatih kemampuan dasar dalam:
- Pemrograman web (frontend & backend),
- Manajemen database MySQL,
- Pengelolaan proyek kolaboratif dalam tim.

## 🧩 Teknologi yang Digunakan

| Komponen | Deskripsi |
|-----------|------------|
| **Bahasa Pemrograman** | PHP 8.x |
| **Database** | MySQL |
| **Server Lokal** | XAMPP |
| **Frontend** | HTML, CSS, JavaScript |
| **Tools** | VS Code / PHPStorm, phpMyAdmin |
| **Version Control** | Git & GitHub |

## 🏗️ Struktur Folder

```
rental-film/
│
├── index.php
├── config/
│   └── database.php
├── controllers/
│   ├── FilmController.php
│   ├── UserController.php
│   ├── RentalController.php
│   └── AuthController.php
├── models/
│   ├── Film.php
│   ├── User.php
│   └── Rental.php
├── views/
│   ├── layouts/
│   │   ├── header.php
│   │   ├── footer.php
│   ├── home.php
│   ├── login.php
│   ├── register.php
│   ├── film_detail.php
│   ├── dashboard_user.php
│   └── dashboard_admin.php
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
└── .htaccess
```

## 🧱 Fitur Utama

| Fitur | Deskripsi | URL/Endpoint |
|--------|-------------|---------------|
| Autentikasi User & Admin | Login, Register, Logout | `/login`, `/register`, `/logout` |
| CRUD Film (Admin) | Tambah, edit, hapus film | `/admin/film`, `/admin/film/add` |
| List Film (User) | Menampilkan semua film tersedia | `/films` |
| Detail Film | Tampilkan deskripsi dan tombol sewa | `/film/{id}` |
| Sewa Film (User) | Proses penyewaan film | `/rent/{film_id}` |
| Dashboard User | Melihat riwayat dan status sewa | `/dashboard` |
| Dashboard Admin | Melihat semua penyewaan user | `/admin/rentals` |
| Simulasi Pembayaran | Update status pembayaran | `/admin/payment/update` |

## 🗃️ Struktur Database

### 1. users
| Kolom | Tipe | Deskripsi |
|--------|------|-----------|
| id | INT | Primary Key |
| name | VARCHAR(100) | Nama lengkap pengguna |
| email | VARCHAR(100) | Email login |
| password | VARCHAR(255) | Password (hashed) |
| role | ENUM('user','admin') | Peran pengguna |
| created_at | DATETIME | Waktu pembuatan akun |

### 2. movies
| Kolom | Tipe | Deskripsi |
|--------|------|-----------|
| id | INT | Primary Key |
| title | VARCHAR(150) | Judul film |
| description | TEXT | Deskripsi film |
| genre | VARCHAR(50) | Jenis film |
| release_year | INT | Tahun rilis |
| cover_image | VARCHAR(255) | Path gambar poster |
| price | DECIMAL(10,2) | Harga sewa |
| created_at | DATETIME | Tanggal input data |

### 3. rentals
| Kolom | Tipe | Deskripsi |
|--------|------|-----------|
| id | INT | Primary Key |
| user_id | INT | ID pengguna |
| movie_id | INT | ID film |
| rental_date | DATETIME | Tanggal sewa |
| return_date | DATETIME | Tanggal pengembalian |
| status | ENUM('active','returned') | Status penyewaan |

### 4. payments (opsional)
| Kolom | Tipe | Deskripsi |
|--------|------|-----------|
| id | INT | Primary Key |
| rental_id | INT | ID penyewaan terkait |
| amount | DECIMAL(10,2) | Nominal pembayaran |
| payment_date | DATETIME | Waktu pembayaran |
| status | ENUM('pending','paid','failed') | Status pembayaran |

## 🧑‍🤝‍🧑 Pembagian Tim (6 Orang)

| Role | Nama | Tugas |
|-------|------|--------|
| - | - | Rencana sprint, review code, integrasi, komunikasi tim |
| - | - | CRUD Film (Admin), koneksi database |
| - | - | Login, Register, Session Handling |
| - | - | Desain halaman Home, List Film, Detail Film |
| - | - | Dashboard User & Admin |
| - | - | Pengujian fitur & laporan akhir |

## 📅 Sprint Plan

| Sprint | Fokus Utama | Estimasi |
|---------|--------------|-----------|
| Sprint 1 | Setup environment, struktur folder, CRUD Film, Login/Register | 4–5 hari |
| Sprint 2 | Halaman detail film, sewa film, dashboard user/admin | 4–5 hari |
| Sprint 3 | Testing, debugging, validasi, dokumentasi, dan presentasi | 2–3 hari |

## 🧠 Tips Pengembangan

- Gunakan `password_hash()` dan `password_verify()` untuk keamanan.
- Pisahkan file PHP agar mudah di-maintain (MVC sederhana).
- Gunakan `include('views/layouts/header.php')` untuk header/footer.
- Simpan koneksi database di `config/database.php`.
- Gunakan `$_SESSION` untuk login session user.
- Validasi semua form input agar tidak kosong atau tidak valid.

## 📖 Dokumentasi Tambahan

ERD (Entity Relationship Diagram) menggambarkan hubungan antar tabel:
- users → rentals (1 to many)
- movies → rentals (1 to many)
- rentals → payments (1 to 1)

## 🧾 Lisensi

Proyek ini dibuat untuk keperluan pembelajaran oleh mahasiswa Universitas Pamulang.  
Bebas digunakan dan dimodifikasi untuk tujuan akademik.

---

Dibuat oleh **Tim Website Rental Film**  
👨‍💻 {}  
📅 Tahun: 2025
