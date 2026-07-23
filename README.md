# Aplikasi Katalog Online - Tugas UAS Pemrograman Web

Aplikasi Katalog Online berbasis **PHP** dan **PDO MySQL** yang dibuat untuk memenuhi tugas **Ujian Akhir Semester (UAS)** mata kuliah Pemrograman Web / Sistem Informasi.

---

## 👤 Identitas Mahasiswa
* **NIM**   : `2457401019`
* **Nama**  : `Hilman`
* **Kelas** : `MI24`
* **Repositori GitHub** : [https://github.com/kelasmi/mi24_php_uas_2457401019.git](https://github.com/kelasmi/mi24_php_uas_2457401019.git)

---

## ✨ Fitur Utama Aplikasi

1. **🛍️ Halaman Katalog Publik (`index.php`)**
   - Menampilkan daftar produk beserta kategori & deskripsi.
   - Fitur filter produk berdasarkan kategori.
   - Tampilan antarmuka yang bersih dan responsif.

2. **🔐 Autentikasi Admin (`login.php` & `logout.php`)**
   - Halaman login admin sesuai desain wireframe UAS (`http://localhost/login`).
   - Validasi kredensial dengan pesan error: *"Username / Password tidak sesuai"*.

3. **📊 Dashboard Admin (`admin/index.php`)**
   - Menampilkan salam *"Selamat Datang Admin"*.
   - Stat Cards akumulasi jumlah **Produk**, **Kategori**, dan **User** dari database secara real-time.

4. **📂 Modul Kelola Kategori (`admin/kategori.php` & `admin/kategori_tambah.php`)**
   - Menampilkan daftar kategori yang tersimpan di database.
   - Menambahkan kategori baru.
   - Menghapus kategori dengan konfirmasi.

5. **📦 Modul Kelola Produk (`admin/produk.php`, `admin/produk_tambah.php`, `admin/produk_edit.php`)**
   - Tabel daftar produk (Kode Produk, Nama Produk, Kategori, Aksi).
   - Fitur Tambah Produk baru lengkap dengan upload gambar produk.
   - Fitur Edit Produk (ubah data dan foto produk).
   - Fitur Hapus Produk.

---

## 🔑 Kredensial Login Admin

| Username | Password | Role |
|---|---|---|
| `admin` | `admin123` | Administrator Utama |
| `user2` | `admin123` | Admin Kasir |

---

## 🚀 Cara Menjalankan (Pengujian Lokal)

### Menggunakan PHP Built-in Server (Tanpa XAMPP/Apache)
1. Buka terminal di direktori proyek ini:
   ```bash
   cd /path/to/HIlman
   ```
2. Jalankan PHP Built-in Web Server:
   ```bash
   php -S localhost:8000
   ```
3. Buka alamat berikut di web browser Anda:
   * **Katalog Utama (Publik)** : [http://localhost:8000/index.php](http://localhost:8000/index.php)
   * **Halaman Login Admin**   : [http://localhost:8000/login.php](http://localhost:8000/login.php)
   * **Dashboard Admin**        : [http://localhost:8000/admin/index.php](http://localhost:8000/admin/index.php)

---

## 📁 Struktur Direktori Project

```text
├── admin/
│   ├── index.php             # Dashboard Admin (Akumulasi Stats)
│   ├── kategori.php          # Daftar & Hapus Kategori
│   ├── kategori_tambah.php   # Form Tambah Kategori
│   ├── produk.php            # Tabel Daftar & Hapus Produk
│   ├── produk_tambah.php     # Form Tambah Produk + Upload Gambar
│   ├── produk_edit.php       # Form Edit Produk
│   └── user.php              # Kelola Admin User
├── assets/
│   └── css/
│       └── style.css         # Stylesheet Utama Aplikasi
├── config/
│   ├── database.php          # Konfigurasi Koneksi Database PDO
│   └── file_db.php           # Data Access Layer Fallback Engine
├── database/
│   └── katalog_online.sql    # File Skema Database SQL & Seed Data
├── includes/
│   ├── auth.php              # Helper Session & Guard Login
│   ├── header.php            # Component Layout Header & Sidebar
│   └── footer.php            # Component Layout Footer
├── uploads/                  # Folder Penyimpanan File Gambar Produk
├── index.php                 # Halaman Katalog Publik (NIM / Nama / Kelas)
├── login.php                 # Halaman Form Login Admin
├── logout.php                # Handler Logout Session
└── README.md                 # Dokumentasi Proyek
```
