<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['siswa_logged_in']) || !isset($_GET['id'])) {
    header('Location: ../index.php');
    exit();
}

$id_transaksi = mysqli_real_escape_string($conn, $_GET['id']);
$nis = $_SESSION['siswa_nis'];

// Ambil data transaksi
$query = "SELECT * FROM transaksi WHERE id_transaksi = '$id_transaksi' AND nis = '$nis' AND status = 'dipinjam'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Transaksi tidak ditemukan!';
    header('Location: ../siswa/pengembalian_buku.php');
    exit();
}

$transaksi = mysqli_fetch_assoc($result);
$kode_buku = $transaksi['kode_buku'];
$tanggal_kembali = date('Y-m-d');

// Update status transaksi
$update_query = "UPDATE transaksi SET 
                 status = 'dikembalikan',
                 tanggal_kembali = '$tanggal_kembali'
                 WHERE id_transaksi = '$id_transaksi'";

if (mysqli_query($conn, $update_query)) {
    // Update stok buku
    $update_stok = "UPDATE buku SET stok = stok + 1 WHERE kode_buku = '$kode_buku'";
    mysqli_query($conn, $update_stok);
    
    $_SESSION['success'] = 'Buku berhasil dikembalikan!';
} else {
    $_SESSION['error'] = 'Gagal mengembalikan buku: ' . mysqli_error($conn);
}

header('Location: ../siswa/pengembalian_buku.php');
exit();
?>
