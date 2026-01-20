<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireSiswaLogin();

// Ambil daftar buku yang tersedia
$query = "SELECT * FROM buku WHERE stok > 0 ORDER BY judul_buku";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku - Perpustakaan Sekolah Digital</title>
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
                <li><a href="peminjaman_buku.php" class="active">Peminjaman Buku</a></li>
                <li><a href="pengembalian_buku.php">Pengembalian Buku</a></li>
                <li><a href="histori.php">Histori Peminjaman</a></li>
                <li><a href="../actions/logout.php">Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Peminjaman Buku</h1>
            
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
                <h2>Daftar Buku Tersedia</h2>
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
                                // Cek apakah siswa sudah meminjam buku ini dan belum dikembalikan
                                $nis = $_SESSION['siswa_nis'];
                                $kode_buku = $row['kode_buku'];
                                $check_query = "SELECT * FROM transaksi WHERE nis = '$nis' AND kode_buku = '$kode_buku' AND status = 'dipinjam'";
                                $check_result = mysqli_query($conn, $check_query);
                                
                                echo "<tr>";
                                echo "<td>" . $row['kode_buku'] . "</td>";
                                echo "<td>" . $row['judul_buku'] . "</td>";
                                echo "<td>" . $row['pengarang'] . "</td>";
                                echo "<td>" . $row['penerbit'] . "</td>";
                                echo "<td>" . $row['tahun'] . "</td>";
                                echo "<td>" . $row['stok'] . "</td>";
                                
                                if (mysqli_num_rows($check_result) > 0) {
                                    echo "<td><button class='btn btn-secondary' disabled>Sudah Dipinjam</button></td>";
                                } else {
                                    echo "<td><a href='../actions/pinjam_buku.php?kode=" . $row['kode_buku'] . "' class='btn btn-primary' onclick='return confirm(\"Yakin ingin meminjam buku ini?\")'>Pinjam</a></td>";
                                }
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center;'>Tidak ada buku tersedia</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
