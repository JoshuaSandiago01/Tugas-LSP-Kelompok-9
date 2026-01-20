# Perpustakaan Sekolah Digital

Aplikasi perpustakaan sekolah digital berbasis web yang memudahkan siswa dan admin perpustakaan dalam peminjaman dan pendataan buku.

## Fitur Aplikasi

### Admin
- Login dengan username dan password
- Dashboard dengan statistik perpustakaan
- **Kelola Data Buku** (CRUD):
  - Tambah buku baru
  - Edit data buku
  - Hapus buku
  - List semua buku dengan kode, judul, pengarang, penerbit, tahun, dan stok
- **Transaksi**:
  - Melihat histori peminjaman buku
  - Data meliputi: ID transaksi, NIS, nama anggota, kelas, jurusan, tanggal pinjam, tanggal kembali
- **Kelola Anggota** (CRUD):
  - Tambah anggota baru
  - Edit data anggota
  - Hapus anggota
  - List anggota dengan ID, NIS, nama, kelas, jurusan, username

### Siswa
- Login dengan username dan password
- Registrasi anggota baru (jika belum terdaftar)
- Dashboard dengan statistik peminjaman
- **Peminjaman Buku**:
  - Melihat daftar buku tersedia
  - Meminjam buku
- **Pengembalian Buku**:
  - Melihat buku yang sedang dipinjam
  - Mengembalikan buku
- **Histori Peminjaman**:
  - Melihat riwayat semua transaksi peminjaman

## Teknologi yang Digunakan

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Server**: Apache (XAMPP/WAMP)

## Struktur Database

### Tabel `admin`
- id (Primary Key)
- username
- password (MD5)
- nama
- created_at

### Tabel `anggota`
- id_anggota (Primary Key)
- nis (Unique)
- nama_anggota
- kelas
- jurusan
- username (Unique)
- password (MD5)
- created_at

### Tabel `buku`
- kode_buku (Primary Key)
- judul_buku
- pengarang
- penerbit
- tahun
- stok
- created_at

### Tabel `transaksi`
- id_transaksi (Primary Key)
- nis (Foreign Key)
- nama_anggota
- kelas
- jurusan
- kode_buku (Foreign Key)
- judul_buku
- tanggal_pinjam
- tanggal_kembali
- status (dipinjam/dikembalikan)
- created_at

## Instalasi

### 1. Install XAMPP atau WAMP
Download dan install XAMPP atau WAMP dari website resmi.

### 2. Setup Database
1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Import file `database.sql` atau jalankan query SQL di dalamnya
3. Database `perpustakaan_sekolah` akan otomatis terbuat dengan data sample

### 3. Konfigurasi Database
Edit file `config/database.php` jika perlu mengubah:
- DB_HOST (default: localhost)
- DB_USER (default: root)
- DB_PASS (default: kosong)
- DB_NAME (default: perpustakaan_sekolah)

### 4. Jalankan Aplikasi
1. Copy folder project ke `htdocs` (XAMPP) atau `www` (WAMP)
2. Start Apache dan MySQL di XAMPP/WAMP
3. Akses aplikasi di browser: `http://localhost/tugas praktek 1/`

## Login Default

### Admin
- Username: `admin`
- Password: `admin123`

### Siswa (Sample)
- Username: `ahmad`
- Password: `123456`

atau

- Username: `siti`
- Password: `123456`

## Struktur Folder

```
tugas praktek 1/
├── actions/
│   ├── login_process.php
│   ├── logout.php
│   ├── register_process.php
│   ├── simpan_buku.php
│   ├── update_buku.php
│   ├── hapus_buku.php
│   ├── simpan_anggota.php
│   ├── update_anggota.php
│   ├── hapus_anggota.php
│   ├── pinjam_buku.php
│   └── kembalikan_buku.php
├── admin/
│   ├── dashboard.php
│   ├── kelola_buku.php
│   ├── tambah_buku.php
│   ├── edit_buku.php
│   ├── transaksi.php
│   ├── kelola_anggota.php
│   ├── tambah_anggota.php
│   └── edit_anggota.php
├── assets/
│   └── css/
│       └── style.css
├── config/
│   ├── database.php
│   └── session.php
├── siswa/
│   ├── dashboard.php
│   ├── peminjaman_buku.php
│   ├── pengembalian_buku.php
│   └── histori.php
├── database.sql
├── index.php
├── register.php
└── README.md
```

## Cara Penggunaan

### Untuk Siswa
1. Akses halaman login
2. Jika belum memiliki akun, klik "Daftar Anggota"
3. Isi form registrasi dengan NIS, nama, kelas, jurusan, username, dan password
4. Login dengan akun yang telah dibuat
5. Di dashboard, pilih menu:
   - **Peminjaman Buku**: Untuk meminjam buku yang tersedia
   - **Pengembalian Buku**: Untuk mengembalikan buku yang dipinjam
   - **Histori Peminjaman**: Untuk melihat riwayat transaksi

### Untuk Admin
1. Login dengan akun admin
2. Di dashboard, pilih menu:
   - **Kelola Data Buku**: Tambah, edit, atau hapus data buku
   - **Transaksi**: Lihat histori semua transaksi peminjaman
   - **Kelola Anggota**: Tambah, edit, atau hapus data anggota

## Fitur Keamanan

- Password di-enkripsi menggunakan MD5
- Session management untuk autentikasi
- Validasi input untuk mencegah SQL injection
- Pembatasan akses halaman berdasarkan role (admin/siswa)

## Developer

Aplikasi ini dibuat untuk memenuhi tugas praktek Pemrograman Berorientasi Objek (PBO).

---
© 2026 Perpustakaan Sekolah Digital
