<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdminLogin();

// Ambil data anggota
$query = "SELECT * FROM anggota ORDER BY nama_anggota";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Anggota - Perpustakaan Sekolah Digital</title>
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
            <h1>Kelola Anggota Perpustakaan</h1>
            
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
                    <h2>Daftar Anggota</h2>
                    <a href="tambah_anggota.php" class="btn btn-primary">+ Tambah Anggota</a>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Anggota</th>
                            <th>NIS</th>
                            <th>Nama Anggota</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Username</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['id_anggota'] . "</td>";
                                echo "<td>" . $row['nis'] . "</td>";
                                echo "<td>" . $row['nama_anggota'] . "</td>";
                                echo "<td>" . $row['kelas'] . "</td>";
                                echo "<td>" . $row['jurusan'] . "</td>";
                                echo "<td>" . $row['username'] . "</td>";
                                echo "<td class='action-buttons'>
                                        <a href='edit_anggota.php?id=" . $row['id_anggota'] . "' class='btn btn-edit'>Edit</a>
                                        <a href='../actions/hapus_anggota.php?id=" . $row['id_anggota'] . "' class='btn btn-delete' onclick='return confirm(\"Yakin ingin menghapus anggota ini?\")'>Hapus</a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center;'>Belum ada anggota terdaftar</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
