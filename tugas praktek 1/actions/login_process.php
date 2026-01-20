<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if ($role === 'admin') {
        // Login sebagai admin
        $query = "SELECT * FROM admin WHERE username = '$username' AND password = MD5('$password')";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_nama'] = $admin['nama'];
            
            header('Location: ../admin/dashboard.php');
            exit();
        } else {
            $_SESSION['error'] = 'Username atau password admin salah!';
            header('Location: ../index.php');
            exit();
        }
    } elseif ($role === 'siswa') {
        // Login sebagai siswa
        $query = "SELECT * FROM anggota WHERE username = '$username' AND password = MD5('$password')";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $siswa = mysqli_fetch_assoc($result);
            $_SESSION['siswa_logged_in'] = true;
            $_SESSION['siswa_id'] = $siswa['id_anggota'];
            $_SESSION['siswa_username'] = $siswa['username'];
            $_SESSION['siswa_nama'] = $siswa['nama_anggota'];
            $_SESSION['siswa_nis'] = $siswa['nis'];
            $_SESSION['siswa_kelas'] = $siswa['kelas'];
            $_SESSION['siswa_jurusan'] = $siswa['jurusan'];
            
            header('Location: ../siswa/dashboard.php');
            exit();
        } else {
            $_SESSION['error'] = 'Username atau password siswa salah!';
            header('Location: ../index.php');
            exit();
        }
    }
}
?>
