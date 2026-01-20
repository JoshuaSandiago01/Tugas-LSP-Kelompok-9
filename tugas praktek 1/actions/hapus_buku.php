<?php
session_start();
require_once '../config/database.php';

if (isset($_GET['kode'])) {
    $kode_buku = mysqli_real_escape_string($conn, $_GET['kode']);
    
    // Cek apakah buku sedang dipinjam
    $check = "SELECT * FROM transaksi WHERE kode_buku = '$kode_buku' AND status = 'dipinjam'";
    $result_check = mysqli_query($conn, $check);
    
    if (mysqli_num_rows($result_check) > 0) {
        $_SESSION['error'] = 'Tidak dapat menghapus buku yang sedang dipinjam!';
    } else {
        $query = "DELETE FROM buku WHERE kode_buku = '$kode_buku'";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Buku berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus buku: ' . mysqli_error($conn);
        }
    }
}

header('Location: ../admin/kelola_buku.php');
exit();
?>
