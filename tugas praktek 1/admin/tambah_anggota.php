<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdminLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota - Perpustakaan Sekolah Digital</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <nav class="sidebar">
            <h2>Admin Panel</h2>
            <div class="user-info">
                <p>Welcome, <strong><?php echo $_SESSION['admin_nama']; ?></strong></p>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="kelola_buku.php">Kelola Data Buku</a></li>
                <li><a href="transaksi.php">Transaksi</a></li>
                <li><a href="kelola_anggota.php" class="active">Kelola Anggota</a></li>
                <li><a href="../actions/logout.php">Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Tambah Anggota Baru</h1>
            
            <div class="content-section">
                <form action="../actions/simpan_anggota.php" method="POST" class="form-horizontal">
                    <div class="form-group">
                        <label for="nis">NIS</label>
                        <input type="text" id="nis" name="nis" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_anggota">Nama Lengkap</label>
                        <input type="text" id="nama_anggota" name="nama_anggota" required>
                    </div>
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <input type="text" id="kelas" name="kelas" required>
                    </div>
                    <div class="form-group">
                        <label for="jurusan">Jurusan</label>
                        <select id="jurusan" name="jurusan" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="RPL">RPL - Rekayasa Perangkat Lunak</option>
                            <option value="TKJ">TKJ - Teknik Komputer dan Jaringan</option>
                            <option value="MM">MM - Multimedia</option>
                            <option value="SIJA">SIJA - Sistem Informasi Jaringan dan Aplikasi</option>
                            <option value="DKV">DKV - Desain Komunikasi Visual</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="kelola_anggota.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
