<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_buku_lama = mysqli_real_escape_string($conn, $_POST['kode_buku_lama']);
    $kode_buku = mysqli_real_escape_string($conn, $_POST['kode_buku']);
    $judul_buku = mysqli_real_escape_string($conn, $_POST['judul_buku']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    
    // Jika kode buku berubah, cek apakah kode baru sudah digunakan
    if ($kode_buku !== $kode_buku_lama) {
        $check = "SELECT * FROM buku WHERE kode_buku = '$kode_buku'";
        $result_check = mysqli_query($conn, $check);
        
        if (mysqli_num_rows($result_check) > 0) {
            $_SESSION['error'] = 'Kode buku sudah digunakan!';
            header('Location: ../admin/edit_buku.php?kode=' . $kode_buku_lama);
            exit();
        }
    }
    
    $query = "UPDATE buku SET 
              kode_buku = '$kode_buku',
              judul_buku = '$judul_buku',
              pengarang = '$pengarang',
              penerbit = '$penerbit',
              tahun = '$tahun',
              stok = '$stok'
              WHERE kode_buku = '$kode_buku_lama'";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Buku berhasil diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal mengupdate buku: ' . mysqli_error($conn);
    }
    
    header('Location: ../admin/kelola_buku.php');
    exit();
}
?>
