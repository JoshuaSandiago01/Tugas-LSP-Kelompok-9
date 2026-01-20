<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireSiswaLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Perpustakaan Sekolah Digital</title>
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="peminjaman_buku.php">Peminjaman Buku</a></li>
                <li><a href="pengembalian_buku.php">Pengembalian Buku</a></li>
                <li><a href="histori.php">Histori Peminjaman</a></li>
                <li><a href="../actions/logout.php">Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Dashboard Siswa</h1>
            
            <?php
            // Ambil statistik siswa
            $nis = $_SESSION['siswa_nis'];
            
            $query_dipinjam = "SELECT COUNT(*) as total FROM transaksi WHERE nis = '$nis' AND status = 'dipinjam'";
            $result_dipinjam = mysqli_query($conn, $query_dipinjam);
            $total_dipinjam = mysqli_fetch_assoc($result_dipinjam)['total'];
            
            $query_dikembalikan = "SELECT COUNT(*) as total FROM transaksi WHERE nis = '$nis' AND status = 'dikembalikan'";
            $result_dikembalikan = mysqli_query($conn, $query_dikembalikan);
            $total_dikembalikan = mysqli_fetch_assoc($result_dikembalikan)['total'];
            
            $query_total = "SELECT COUNT(*) as total FROM transaksi WHERE nis = '$nis'";
            $result_total = mysqli_query($conn, $query_total);
            $total_transaksi = mysqli_fetch_assoc($result_total)['total'];
            ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Sedang Dipinjam</h3>
                    <p class="stat-number"><?php echo $total_dipinjam; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Sudah Dikembalikan</h3>
                    <p class="stat-number"><?php echo $total_dikembalikan; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Transaksi</h3>
                    <p class="stat-number"><?php echo $total_transaksi; ?></p>
                </div>
            </div>
            
            <div class="content-section">
                <h2>Buku Yang Sedang Dipinjam</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM transaksi WHERE nis = '$nis' AND status = 'dipinjam' ORDER BY tanggal_pinjam DESC";
                        $result = mysqli_query($conn, $query);
                        
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['kode_buku'] . "</td>";
                                echo "<td>" . $row['judul_buku'] . "</td>";
                                echo "<td>" . date('d/m/Y', strtotime($row['tanggal_pinjam'])) . "</td>";
                                echo "<td><span class='status-badge dipinjam'>Dipinjam</span></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align:center;'>Tidak ada buku yang sedang dipinjam</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
