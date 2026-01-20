<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['siswa_logged_in']) || !isset($_GET['kode'])) {
    header('Location: ../index.php');
    exit();
}

$kode_buku = mysqli_real_escape_string($conn, $_GET['kode']);
$nis = $_SESSION['siswa_nis'];
$nama_anggota = $_SESSION['siswa_nama'];
$kelas = $_SESSION['siswa_kelas'];
$jurusan = $_SESSION['siswa_jurusan'];

// Ambil data buku
$query_buku = "SELECT * FROM buku WHERE kode_buku = '$kode_buku'";
$result_buku = mysqli_query($conn, $query_buku);

if (mysqli_num_rows($result_buku) == 0) {
    $_SESSION['error'] = 'Buku tidak ditemukan!';
    header('Location: ../siswa/peminjaman_buku.php');
    exit();
}

$buku = mysqli_fetch_assoc($result_buku);

// Cek stok buku
if ($buku['stok'] <= 0) {
    $_SESSION['error'] = 'Stok buku habis!';
    header('Location: ../siswa/peminjaman_buku.php');
    exit();
}

// Cek apakah siswa sudah meminjam buku ini
$check_query = "SELECT * FROM transaksi WHERE nis = '$nis' AND kode_buku = '$kode_buku' AND status = 'dipinjam'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    $_SESSION['error'] = 'Anda sudah meminjam buku ini!';
    header('Location: ../siswa/peminjaman_buku.php');
    exit();
}

// Insert transaksi peminjaman
$tanggal_pinjam = date('Y-m-d');
$judul_buku = $buku['judul_buku'];

$query = "INSERT INTO transaksi (nis, nama_anggota, kelas, jurusan, kode_buku, judul_buku, tanggal_pinjam, status) 
          VALUES ('$nis', '$nama_anggota', '$kelas', '$jurusan', '$kode_buku', '$judul_buku', '$tanggal_pinjam', 'dipinjam')";

if (mysqli_query($conn, $query)) {
    // Update stok buku
    $update_stok = "UPDATE buku SET stok = stok - 1 WHERE kode_buku = '$kode_buku'";
    mysqli_query($conn, $update_stok);
    
    $_SESSION['success'] = 'Buku berhasil dipinjam!';
} else {
    $_SESSION['error'] = 'Gagal meminjam buku: ' . mysqli_error($conn);
}

header('Location: ../siswa/peminjaman_buku.php');
exit();
?>
