# UAS Pemrograman Internet – Blog Sederhana (Laravel)

Project ini merupakan aplikasi **Blog Sederhana** berbasis **Laravel** yang dibuat untuk memenuhi tugas **Ujian Akhir Semester (UAS) Pemrograman Internet**.

Aplikasi ini memungkinkan pengguna untuk membaca artikel blog secara publik, serta menyediakan fitur autentikasi untuk admin/user dalam mengelola konten blog.

---

## 📌 Fitur Aplikasi

### 1. Blog Publik
- Menampilkan daftar artikel blog
- Fitur pencarian artikel berdasarkan judul dan isi
- Pagination (halaman otomatis)
- Halaman detail artikel (Baca Selengkapnya)

### 2. Autentikasi User
- Login & Logout
- Hak akses dibedakan berdasarkan role (admin / user)

### 3. Manajemen Post (Admin)
- Tambah post
- Edit post
- Hapus post
- Lihat daftar seluruh post

---

## 👥 Data User (Seeder)

Aplikasi ini menggunakan **2 jenis user**:

| Role  | Email              | Password |
|------|-------------------|----------|
| Admin | admin@gmail.com   | password |
| User  | user@gmail.com    | password |

> Data user dibuat menggunakan **Database Seeder** (`AdminSeeder.php`)

---

## 🛠️ Teknologi yang Digunakan

- **Laravel**
- **PHP**
- **MySQL**
- **Bootstrap 5**
- **Blade Template Engine**
- **Git & GitHub**

---

## ⚙️ Cara Menjalankan Project

1. Clone repository
```bash
git clone https://github.com/Faaww/UAS_Pemrograman_Internet_BLOG.git
