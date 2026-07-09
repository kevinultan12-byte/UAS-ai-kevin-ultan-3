<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['user_logged_in'])) {
    $error = '';
    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['id_user']        = $user['id_user'];
            $_SESSION['username']       = $user['username'];
            $_SESSION['nama']           = $user['nama_lengkap'];
            $_SESSION['role']           = $user['role'];
            
            header("Location: index.php?page=dashboard");
            exit;
        } else {
            $error = 'Username atau Password salah!';
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - SPK Magang</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
        <style>
            body { background: #f4f7fe; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; min-height: 100vh; }
            .login-card { border: none; border-radius: 20px; box-shadow: 0 10px 40px rgba(112,144,176,0.1); width: 100%; max-width: 400px; }
            .btn-primary { background: #4f46e5; border: none; border-radius: 10px; }
        </style>
    </head>
    <body>
        <div class="container d-flex justify-content-center">
            <div class="card login-card p-4 bg-white">
                <h4 class="fw-bold text-center text-primary mb-2">INTERNMATCH</h4>
                <p class="text-muted text-center small mb-4">Sistem Pendukung Keputusan Pemilihan Magang</p>
                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 small text-center"><?= $error; ?></div>
                <?php endif; ?>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-bold">Masuk Sistem</button>
                </form>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$modul_admin = ['kriteria', 'kriteria_aksi', 'perusahaan', 'perusahaan_aksi', 'penilaian', 'penilaian_hapus', 'laporan_mahasiswa', 'laporan_mahasiswa_hapus'];

if (in_array($page, $modul_admin) && $_SESSION['role'] !== 'admin') {
    include 'includes/header.php';
    echo "<div class='alert alert-danger card card-custom p-4 fw-bold'>Akses Ditolak! Anda tidak memiliki otoritas.</div>";
    include 'includes/footer.php';
    exit;
}

include 'includes/header.php';
$target_file = "modules/" . $page . ".php";
if (file_exists($target_file)) {
    include $target_file;
} else {
    echo "<div class='alert alert-danger card card-custom p-4'>Modul halaman tidak ditemukan.</div>";
}
include 'includes/footer.php';
?>