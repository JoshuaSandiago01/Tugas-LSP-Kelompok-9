<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdminLogin();

// Ambil data buku
$query = "SELECT * FROM buku ORDER BY kode_buku";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Buku - Perpustakaan Sekolah Digital</title>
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
            <h1>Kelola Data Buku</h1>
            
            <?php
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-error">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            ?>
            
            <div class="content-section">
                <div class="section-header">
                    <h2>Daftar Buku</h2>
                    <a href="tambah_buku.php" class="btn btn-primary">+ Tambah Buku</a>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['kode_buku'] . "</td>";
                                echo "<td>" . $row['judul_buku'] . "</td>";
                                echo "<td>" . $row['pengarang'] . "</td>";
                                echo "<td>" . $row['penerbit'] . "</td>";
                                echo "<td>" . $row['tahun'] . "</td>";
                                echo "<td>" . $row['stok'] . "</td>";
                                echo "<td class='action-buttons'>
                                        <a href='edit_buku.php?kode=" . $row['kode_buku'] . "' class='btn btn-edit'>Edit</a>
                                        <a href='../actions/hapus_buku.php?kode=" . $row['kode_buku'] . "' class='btn btn-delete' onclick='return confirm(\"Yakin ingin menghapus buku ini?\")'>Hapus</a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data buku</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
