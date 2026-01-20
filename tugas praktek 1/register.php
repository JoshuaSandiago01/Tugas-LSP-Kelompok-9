<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Anggota - Perpustakaan Sekolah Digital</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box register-box">
            <h1>Perpustakaan Sekolah Digital</h1>
            <h2>Registrasi Anggota</h2>
            
            <?php
            session_start();
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-error">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            ?>
            
            <form action="actions/register_process.php" method="POST" class="register-form">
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
                    <input type="text" id="kelas" name="kelas" placeholder="Contoh: 12" required>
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
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary">Daftar</button>
                <div class="register-link">
                    Sudah punya akun? <a href="index.php">Login di sini</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
