<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireSiswaLogin();

$nis = $_SESSION['siswa_nis'];

// Ambil histori peminjaman
$query = "SELECT * FROM transaksi WHERE nis = '$nis' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Peminjaman - Perpustakaan Sekolah Digital</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <nav class="sidebar">
            <h2>Siswa Panel</h2>
            <div class="user-info">
                <p>Welcome, <strong><?php echo $_SESSION['siswa_nama']; ?></strong></p>
                <p class="small-text">NIS: <?php echo $_SESSION['siswa_nis']; ?></p>
                <p class="small-text">Kelas: <?php echo $_SESSION['siswa_kelas'] . ' ' . $_SESSION['siswa_jurusan']; ?></p>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="peminjaman_buku.php">Peminjaman Buku</a></li>
                <li><a href="pengembalian_buku.php">Pengembalian Buku</a></li>
                <li><a href="histori.php" class="active">Histori Peminjaman</a></li>
                <li><a href="../actions/logout.php">Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Histori Peminjaman</h1>
            
            <div class="content-section">
                <h2>Riwayat Transaksi Peminjaman Buku</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Kode Buku</th>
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
                                echo "<td>" . $row['kode_buku'] . "</td>";
                                echo "<td>" . $row['judul_buku'] . "</td>";
                                echo "<td>" . date('d/m/Y', strtotime($row['tanggal_pinjam'])) . "</td>";
                                echo "<td>" . ($row['tanggal_kembali'] ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '-') . "</td>";
                                echo "<td><span class='status-badge " . $row['status'] . "'>" . ucfirst($row['status']) . "</span></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center;'>Belum ada transaksi</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
