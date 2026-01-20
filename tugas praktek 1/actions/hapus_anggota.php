<?php
session_start();
require_once '../config/database.php';

if (isset($_GET['id'])) {
    $id_anggota = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Cek apakah anggota memiliki transaksi yang sedang berjalan
    $check = "SELECT a.nis FROM anggota a 
              JOIN transaksi t ON a.nis = t.nis 
              WHERE a.id_anggota = '$id_anggota' AND t.status = 'dipinjam'";
    $result_check = mysqli_query($conn, $check);
    
    if (mysqli_num_rows($result_check) > 0) {
        $_SESSION['error'] = 'Tidak dapat menghapus anggota yang masih memiliki pinjaman aktif!';
    } else {
        $query = "DELETE FROM anggota WHERE id_anggota = '$id_anggota'";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Anggota berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus anggota: ' . mysqli_error($conn);
        }
    }
}

header('Location: ../admin/kelola_anggota.php');
exit();
?>
