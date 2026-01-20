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
    <title>Dashboard Admin - Perpustakaan Sekolah Digital</title>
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="kelola_buku.php">Kelola Data Buku</a></li>
                <li><a href="transaksi.php">Transaksi</a></li>
                <li><a href="kelola_anggota.php">Kelola Anggota</a></li>
                <li><a href="../actions/logout.php">Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Dashboard Admin</h1>
            
            <?php
            // Ambil statistik
            $query_buku = "SELECT COUNT(*) as total FROM buku";
            $result_buku = mysqli_query($conn, $query_buku);
            $total_buku = mysqli_fetch_assoc($result_buku)['total'];
            
            $query_anggota = "SELECT COUNT(*) as total FROM anggota";
            $result_anggota = mysqli_query($conn, $query_anggota);
            $total_anggota = mysqli_fetch_assoc($result_anggota)['total'];
            
            $query_dipinjam = "SELECT COUNT(*) as total FROM transaksi WHERE status = 'dipinjam'";
            $result_dipinjam = mysqli_query($conn, $query_dipinjam);
            $total_dipinjam = mysqli_fetch_assoc($result_dipinjam)['total'];
            
            $query_transaksi = "SELECT COUNT(*) as total FROM transaksi";
            $result_transaksi = mysqli_query($conn, $query_transaksi);
            $total_transaksi = mysqli_fetch_assoc($result_transaksi)['total'];
            ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Buku</h3>
                    <p class="stat-number"><?php echo $total_buku; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Anggota</h3>
                    <p class="stat-number"><?php echo $total_anggota; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Sedang Dipinjam</h3>
                    <p class="stat-number"><?php echo $total_dipinjam; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Transaksi</h3>
                    <p class="stat-number"><?php echo $total_transaksi; ?></p>
                </div>
            </div>
            
            <div class="content-section">
                <h2>Transaksi Terbaru</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>NIS</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM transaksi ORDER BY created_at DESC LIMIT 5";
                        $result = mysqli_query($conn, $query);
                        
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['id_transaksi'] . "</td>";
                                echo "<td>" . $row['nis'] . "</td>";
                                echo "<td>" . $row['nama_anggota'] . "</td>";
                                echo "<td>" . $row['judul_buku'] . "</td>";
                                echo "<td>" . date('d/m/Y', strtotime($row['tanggal_pinjam'])) . "</td>";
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
