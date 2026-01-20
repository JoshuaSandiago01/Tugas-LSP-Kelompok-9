<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Sekolah Digital</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Perpustakaan Sekolah Digital</h1>
            <h2>Login</h2>
            
            <?php
            session_start();
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-error">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            ?>
            
            <div class="login-tabs">
                <button class="tab-btn active" onclick="showLoginForm('admin')">Login Admin</button>
                <button class="tab-btn" onclick="showLoginForm('siswa')">Login Siswa</button>
            </div>
            
            <!-- Form Login Admin -->
            <form id="admin-form" class="login-form active" action="actions/login_process.php" method="POST">
                <input type="hidden" name="role" value="admin">
                <div class="form-group">
                    <label for="admin-username">Username</label>
                    <input type="text" id="admin-username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="admin-password">Password</label>
                    <input type="password" id="admin-password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login sebagai Admin</button>
            </form>
            
            <!-- Form Login Siswa -->
            <form id="siswa-form" class="login-form" action="actions/login_process.php" method="POST">
                <input type="hidden" name="role" value="siswa">
                <div class="form-group">
                    <label for="siswa-username">Username</label>
                    <input type="text" id="siswa-username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="siswa-password">Password</label>
                    <input type="password" id="siswa-password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login sebagai Siswa</button>
                <div class="register-link">
                    Belum terdaftar? <a href="register.php">Daftar Anggota</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function showLoginForm(role) {
            const adminForm = document.getElementById('admin-form');
            const siswaForm = document.getElementById('siswa-form');
            const tabs = document.querySelectorAll('.tab-btn');
            
            if (role === 'admin') {
                adminForm.classList.add('active');
                siswaForm.classList.remove('active');
                tabs[0].classList.add('active');
                tabs[1].classList.remove('active');
            } else {
                siswaForm.classList.add('active');
                adminForm.classList.remove('active');
                tabs[1].classList.add('active');
                tabs[0].classList.remove('active');
            }
        }
    </script>
</body>
</html>
