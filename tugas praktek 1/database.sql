-- Database untuk Perpustakaan Sekolah Digital
-- Buat database
CREATE DATABASE IF NOT EXISTS perpustakaan_sekolah;
USE perpustakaan_sekolah;

-- Tabel untuk admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk anggota (siswa)
CREATE TABLE IF NOT EXISTS anggota (
    id_anggota INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama_anggota VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk buku
CREATE TABLE IF NOT EXISTS buku (
    kode_buku VARCHAR(20) PRIMARY KEY,
    judul_buku VARCHAR(200) NOT NULL,
    pengarang VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun YEAR NOT NULL,
    stok INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk transaksi peminjaman
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL,
    nama_anggota VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    kode_buku VARCHAR(20) NOT NULL,
    judul_buku VARCHAR(200) NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE,
    status VARCHAR(20) DEFAULT 'dipinjam',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nis) REFERENCES anggota(nis) ON DELETE CASCADE,
    FOREIGN KEY (kode_buku) REFERENCES buku(kode_buku) ON DELETE CASCADE
);

-- Insert data admin default
INSERT INTO admin (username, password, nama) VALUES 
('admin', MD5('admin123'), 'Administrator');

-- Insert data buku contoh
INSERT INTO buku (kode_buku, judul_buku, pengarang, penerbit, tahun, stok) VALUES 
('BK001', 'Pemrograman Berorientasi Objek', 'John Doe', 'Informatika', 2023, 5),
('BK002', 'Database Management System', 'Jane Smith', 'Andi Publisher', 2022, 3),
('BK003', 'Web Programming', 'Robert Johnson', 'Gramedia', 2024, 4),
('BK004', 'Algoritma dan Struktur Data', 'Michael Brown', 'Informatika', 2023, 6),
('BK005', 'Jaringan Komputer', 'Sarah Williams', 'Andi Publisher', 2022, 2);

-- Insert data anggota contoh
INSERT INTO anggota (nis, nama_anggota, kelas, jurusan, username, password) VALUES 
('2024001', 'Ahmad Rizki', '12', 'RPL', 'ahmad', MD5('123456')),
('2024002', 'Siti Nurhaliza', '11', 'TKJ', 'siti', MD5('123456')),
('2024003', 'Budi Santoso', '12', 'RPL', 'budi', MD5('123456'));
