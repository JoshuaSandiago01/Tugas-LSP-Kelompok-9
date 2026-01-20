<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdminLogin();

if (!isset($_GET['id'])) {
    header('Location: kelola_anggota.php');
    exit();
}

$id_anggota = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM anggota WHERE id_anggota = '$id_anggota'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Anggota tidak ditemukan!';
    header('Location: kelola_anggota.php');
    exit();
}

$anggota = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota - Perpustakaan Sekolah Digital</title>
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
            <h1>Edit Anggota</h1>
            
            <div class="content-section">
                <form action="../actions/update_anggota.php" method="POST" class="form-horizontal">
                    <input type="hidden" name="id_anggota" value="<?php echo $anggota['id_anggota']; ?>">
                    <div class="form-group">
                        <label for="nis">NIS</label>
                        <input type="text" id="nis" name="nis" value="<?php echo $anggota['nis']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_anggota">Nama Lengkap</label>
                        <input type="text" id="nama_anggota" name="nama_anggota" value="<?php echo $anggota['nama_anggota']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <input type="text" id="kelas" name="kelas" value="<?php echo $anggota['kelas']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="jurusan">Jurusan</label>
                        <select id="jurusan" name="jurusan" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="RPL" <?php echo ($anggota['jurusan'] == 'RPL') ? 'selected' : ''; ?>>RPL - Rekayasa Perangkat Lunak</option>
                            <option value="TKJ" <?php echo ($anggota['jurusan'] == 'TKJ') ? 'selected' : ''; ?>>TKJ - Teknik Komputer dan Jaringan</option>
                            <option value="MM" <?php echo ($anggota['jurusan'] == 'MM') ? 'selected' : ''; ?>>MM - Multimedia</option>
                            <option value="SIJA" <?php echo ($anggota['jurusan'] == 'SIJA') ? 'selected' : ''; ?>>SIJA - Sistem Informasi Jaringan dan Aplikasi</option>
                            <option value="DKV" <?php echo ($anggota['jurusan'] == 'DKV') ? 'selected' : ''; ?>>DKV - Desain Komunikasi Visual</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="<?php echo $anggota['username']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password Baru (kosongkan jika tidak diubah)</label>
                        <input type="password" id="password" name="password">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="kelola_anggota.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
