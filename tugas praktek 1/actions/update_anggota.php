<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_anggota = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama_anggota = mysqli_real_escape_string($conn, $_POST['nama_anggota']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    // Ambil data lama
    $old_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota = '$id_anggota'"));
    
    // Cek apakah NIS berubah dan sudah digunakan
    if ($nis !== $old_data['nis']) {
        $check_nis = "SELECT * FROM anggota WHERE nis = '$nis'";
        $result_nis = mysqli_query($conn, $check_nis);
        
        if (mysqli_num_rows($result_nis) > 0) {
            $_SESSION['error'] = 'NIS sudah terdaftar!';
            header('Location: ../admin/edit_anggota.php?id=' . $id_anggota);
            exit();
        }
    }
    
    // Cek apakah username berubah dan sudah digunakan
    if ($username !== $old_data['username']) {
        $check_username = "SELECT * FROM anggota WHERE username = '$username'";
        $result_username = mysqli_query($conn, $check_username);
        
        if (mysqli_num_rows($result_username) > 0) {
            $_SESSION['error'] = 'Username sudah digunakan!';
            header('Location: ../admin/edit_anggota.php?id=' . $id_anggota);
            exit();
        }
    }
    
    // Update data
    if (!empty($password)) {
        $query = "UPDATE anggota SET 
                  nis = '$nis',
                  nama_anggota = '$nama_anggota',
                  kelas = '$kelas',
                  jurusan = '$jurusan',
                  username = '$username',
                  password = MD5('$password')
                  WHERE id_anggota = '$id_anggota'";
    } else {
        $query = "UPDATE anggota SET 
                  nis = '$nis',
                  nama_anggota = '$nama_anggota',
                  kelas = '$kelas',
                  jurusan = '$jurusan',
                  username = '$username'
                  WHERE id_anggota = '$id_anggota'";
    }
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Anggota berhasil diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal mengupdate anggota: ' . mysqli_error($conn);
    }
    
    header('Location: ../admin/kelola_anggota.php');
    exit();
}
?>
