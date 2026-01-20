<?php
// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk cek apakah admin sudah login
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Fungsi untuk cek apakah siswa sudah login
function isSiswaLoggedIn() {
    return isset($_SESSION['siswa_logged_in']) && $_SESSION['siswa_logged_in'] === true;
}

// Fungsi untuk redirect jika belum login
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: ../index.php');
        exit();
    }
}

// Fungsi untuk redirect jika belum login sebagai siswa
function requireSiswaLogin() {
    if (!isSiswaLoggedIn()) {
        header('Location: ../index.php');
        exit();
    }
}
?>
