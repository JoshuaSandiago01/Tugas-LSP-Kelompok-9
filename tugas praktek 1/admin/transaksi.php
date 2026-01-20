<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdminLogin();

// Ambil data transaksi
$query = "SELECT * FROM transaksi ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Perpustakaan Sekolah Digital</title>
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
                <li><a href="transaksi.php" class="active">Transaksi</a></li>
                <li><a href="kelola_anggota.php">Kelola Anggota</a></li>
                <li><a href="../actions/logout.php">Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Histori Transaksi Peminjaman</h1>
            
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
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>NIS</th>
                            <th>Nama Anggota</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['id_transaksi'] . "</td>";
                                echo "<td>" . $row['nis'] . "</td>";
                                echo "<td>" . $row['nama_anggota'] . "</td>";
                                echo "<td>" . $row['kelas'] . "</td>";
                                echo "<td>" . $row['jurusan'] . "</td>";
                                echo "<td>" . $row['judul_buku'] . "</td>";
                                echo "<td>" . date('d/m/Y', strtotime($row['tanggal_pinjam'])) . "</td>";
                                echo "<td>" . ($row['tanggal_kembali'] ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '-') . "</td>";
                                echo "<td><span class='status-badge " . $row['status'] . "'>" . ucfirst($row['status']) . "</span></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9' style='text-align:center;'>Belum ada transaksi</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
