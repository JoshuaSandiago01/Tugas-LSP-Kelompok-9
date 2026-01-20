<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdminLogin();

if (!isset($_GET['kode'])) {
    header('Location: kelola_buku.php');
    exit();
}

$kode_buku = mysqli_real_escape_string($conn, $_GET['kode']);
$query = "SELECT * FROM buku WHERE kode_buku = '$kode_buku'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Buku tidak ditemukan!';
    header('Location: kelola_buku.php');
    exit();
}

$buku = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Perpustakaan Sekolah Digital</title>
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
                <li><a href="kelola_buku.php" class="active">Kelola Data Buku</a></li>
                <li><a href="transaksi.php">Transaksi</a></li>
                <li><a href="kelola_anggota.php">Kelola Anggota</a></li>
                <li><a href="../actions/logout.php">Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Edit Buku</h1>
            
            <div class="content-section">
                <form action="../actions/update_buku.php" method="POST" class="form-horizontal">
                    <input type="hidden" name="kode_buku_lama" value="<?php echo $buku['kode_buku']; ?>">
                    <div class="form-group">
                        <label for="kode_buku">Kode Buku</label>
                        <input type="text" id="kode_buku" name="kode_buku" value="<?php echo $buku['kode_buku']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="judul_buku">Judul Buku</label>
                        <input type="text" id="judul_buku" name="judul_buku" value="<?php echo $buku['judul_buku']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="pengarang">Pengarang</label>
                        <input type="text" id="pengarang" name="pengarang" value="<?php echo $buku['pengarang']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="penerbit">Penerbit</label>
                        <input type="text" id="penerbit" name="penerbit" value="<?php echo $buku['penerbit']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="tahun">Tahun</label>
                        <input type="number" id="tahun" name="tahun" min="1900" max="2099" value="<?php echo $buku['tahun']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" min="1" value="<?php echo $buku['stok']; ?>" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="kelola_buku.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
