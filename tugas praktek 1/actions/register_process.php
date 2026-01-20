<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama_anggota = mysqli_real_escape_string($conn, $_POST['nama_anggota']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi password
    if ($password !== $confirm_password) {
        $_SESSION['error'] = 'Password dan konfirmasi password tidak sama!';
        header('Location: ../register.php');
        exit();
    }
    
    // Cek apakah NIS sudah terdaftar
    $check_nis = "SELECT * FROM anggota WHERE nis = '$nis'";
    $result_nis = mysqli_query($conn, $check_nis);
    
    if (mysqli_num_rows($result_nis) > 0) {
        $_SESSION['error'] = 'NIS sudah terdaftar!';
        header('Location: ../register.php');
        exit();
    }
    
    // Cek apakah username sudah digunakan
    $check_username = "SELECT * FROM anggota WHERE username = '$username'";
    $result_username = mysqli_query($conn, $check_username);
    
    if (mysqli_num_rows($result_username) > 0) {
        $_SESSION['error'] = 'Username sudah digunakan!';
        header('Location: ../register.php');
        exit();
    }
    
    // Insert data anggota baru
    $query = "INSERT INTO anggota (nis, nama_anggota, kelas, jurusan, username, password) 
              VALUES ('$nis', '$nama_anggota', '$kelas', '$jurusan', '$username', MD5('$password'))";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Registrasi berhasil! Silakan login.';
        header('Location: ../index.php');
        exit();
    } else {
        $_SESSION['error'] = 'Registrasi gagal: ' . mysqli_error($conn);
        header('Location: ../register.php');
        exit();
    }
}
?>
