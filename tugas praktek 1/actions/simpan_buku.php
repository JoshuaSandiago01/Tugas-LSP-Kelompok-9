<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_buku = mysqli_real_escape_string($conn, $_POST['kode_buku']);
    $judul_buku = mysqli_real_escape_string($conn, $_POST['judul_buku']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    
    // Cek apakah kode buku sudah ada
    $check = "SELECT * FROM buku WHERE kode_buku = '$kode_buku'";
    $result_check = mysqli_query($conn, $check);
    
    if (mysqli_num_rows($result_check) > 0) {
        $_SESSION['error'] = 'Kode buku sudah digunakan!';
        header('Location: ../admin/tambah_buku.php');
        exit();
    }
    
    $query = "INSERT INTO buku (kode_buku, judul_buku, pengarang, penerbit, tahun, stok) 
              VALUES ('$kode_buku', '$judul_buku', '$pengarang', '$penerbit', '$tahun', '$stok')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Buku berhasil ditambahkan!';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan buku: ' . mysqli_error($conn);
    }
    
    header('Location: ../admin/kelola_buku.php');
    exit();
}
?>
