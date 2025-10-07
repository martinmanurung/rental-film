# 🧩 Panduan Pull Request & Branching

**Proyek:** Website Rental Film
**Tim:** 6 Anggota

---

## 🌿 Aturan Branching

Gunakan sistem branch untuk setiap fitur, agar pengembangan rapi dan terkontrol.

### Struktur Penamaan Branch

Gunakan format berikut:

```
feature/{nama_anggota}/{nama_fitur}
```

### Contoh:

* feature/fahri/auth-login
* feature/dina/movie-list
* feature/andika/rental-checkout
* feature/salsa/admin-dashboard

Branch utama:

* `main` → Branch utama (jika sudah ok)
* `develop` → Branch pengembangan (merge dari semua fitur sebelum diuji)

---

## 🧠 Alur Kerja (Workflow)

1. **Clone repository**

   ```bash
   git clone https://github.com/martinmanurung/rental-film.git
   ```
2. **Checkout ke branch pengembangan**

   ```bash
   git checkout develop
   ```
3. **Buat branch fitur baru**

   ```bash
   git checkout -b feature/{nama_anggota}/{nama_fitur}
   ```
4. **Kerjakan fitur di branch tersebut**
5. **Commit dengan format yang jelas**
6. **Push branch ke repository**

   ```bash
   git push origin feature/{nama_anggota}/{nama_fitur}
   ```
7. **Buat Pull Request (PR) ke `develop`**

   * Isi deskripsi PR dengan detail fitur atau perbaikan yang dilakukan.
   * Mention reviewer (Project Manager).

---

## ✍️ Format Commit Message

Gunakan format berikut agar commit mudah dilacak:

```
[type]: {deskripsi singkat perubahan}
```

### Jenis commit (`type`)

* `feat`: Penambahan fitur baru
* `fix`: Perbaikan bug
* `docs`: Pembaruan dokumentasi
* `style`: Perubahan tampilan atau format kode
* `refactor`: Perbaikan struktur kode tanpa mengubah fungsionalitas
* `test`: Penambahan atau perbaikan testing
* `chore`: Hal-hal kecil seperti update dependency

### Contoh:

```
feat: menambahkan fitur login user
fix: memperbaiki validasi email saat registrasi
docs: memperbarui panduan instalasi di README
```

---

## 🔍 Review & Merge Rules

* Setiap PR **harus direview minimal oleh 1 anggota lain** sebelum merge.
* Hanya **yang sudah ok** yang boleh merge ke `main`.
* Semua branch `feature/*` harus di-merge ke `develop` terlebih dahulu.
* Pastikan tidak ada conflict sebelum merge.

---

## 🧪 Tips Kolaborasi

* Selalu `pull` branch `develop` terbaru sebelum mulai coding.
* Gunakan komentar di PR untuk diskusi perubahan.
* Hindari commit file yang tidak relevan (misalnya `vendor/` atau `.env`).
* Setiap anggota wajib menambahkan nama pada PR mereka.

---

🚀🚀🚀🚀🚀
