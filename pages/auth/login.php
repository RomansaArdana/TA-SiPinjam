<?php
/**
 * SIPINJAM - Halaman Login
 * Menangani tampilan form login, validasi akun, dan penyimpanan session.
 */

// Aktifkan helper session dari auth.php tanpa redirect otomatis
$skipAuthCheck = true;
require_once __DIR__ . '/../../includes/auth.php';

// Jika user sudah login, langsung arahkan ke Dashboard
if (isLoggedIn()) {
    header('Location: /TA-SiPinjam/pages/dashboard/index.php');
    exit;
}

// Data akun sementara (nanti di Milestone 4 diganti query ke database MySQL)
// Hash password dibuat menggunakan password_hash('password', PASSWORD_DEFAULT)
$akunList = [
    [
        'id'       => 1,
        'username' => 'admin',
        'password' => '$2y$12$VKzdRT0HuZIYYFNJ2kEDVukU6TaQtLoyqYFQ/MdxClTKQ9HSKbEZ6', // admin123
        'nama'     => 'Administrator',
        'role'     => 'Admin',
    ],
    [
        'id'       => 2,
        'username' => 'petugas',
        'password' => '$2y$12$Wnl7aKa73Th5ClDXMVVvceu4xchHNh7VJ3ltNlvxAf46Zai8NKVy2', // petugas123
        'nama'     => 'Petugas Inventaris',
        'role'     => 'Petugas',
    ],
    [
        'id'       => 3,
        'username' => 'aldeo',
        'password' => '$2a$12$juDCLqqfn3Zoeisvc8a.LeOdY89CkYSXAdqFtV5Ih2jhfedQn/jhe', // wongsangar123
        'nama'     => 'Aldeo Anjay',
        'role'     => 'CEO',
    ]
];

$error       = '';
$success     = '';
$oldUsername = '';

// Pesan notifikasi dari URL (redirect logout atau auth guard)
$pesan = $_GET['pesan'] ?? '';
if ($pesan === 'logout') {
    $success = 'Anda berhasil keluar dari sistem.';
}
if ($pesan === 'belum_login') {
    $error = 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.';
}

// Proses saat form login dikirim (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username    = trim($_POST['username'] ?? '');
    $password    = $_POST['password'] ?? '';
    $oldUsername = $username;

    // 1. Validasi input kosong di sisi server (PHP)
    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // 2. Cari akun berdasarkan username
        $userDitemukan = null;
        foreach ($akunList as $akun) {
            if ($akun['username'] === $username) {
                $userDitemukan = $akun;
                break;
            }
        }

        // 3. Validasi kecocokan akun dan password
        if ($userDitemukan !== null && password_verify($password, $userDitemukan['password'])) {
            // Regenerasi ID session untuk mencegah session fixation
            session_regenerate_id(true);

            // 4. Simpan identitas user ke dalam $_SESSION (sesuai helper di includes/auth.php)
            $_SESSION['user_id']      = $userDitemukan['id'];
            $_SESSION['username']     = $userDitemukan['username'];
            $_SESSION['nama_lengkap'] = $userDitemukan['nama'];
            $_SESSION['role']         = $userDitemukan['role'];
            $_SESSION['login_time']   = date('Y-m-d H:i:s');

            // 5. Redirect ke halaman Dashboard
            header('Location: /TA-SiPinjam/pages/dashboard/index.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiPinjam</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="login-page">

    <!-- Panel Kiri: slot gambar/ilustrasi (dikosongkan) -->
    <div class="login-left">
        <!-- Nanti bisa diisi dengan gambar atau ilustrasi -->
    </div>

    <!-- Panel Kanan: Form Login -->
    <div class="login-right">
        <div class="login-card">

            <!-- Logo -->
            <div class="login-logo">Si<span>Pinjam</span></div>
            <p class="login-tagline">Sistem Peminjaman Inventaris</p>

            <h2 class="login-heading">Masuk ke Akun Anda</h2>

            <!-- Alert Sukses (misal setelah logout) -->
            <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
            <?php endif; ?>

            <!-- Alert Error (tampil jika ada error dari PHP) -->
            <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <!-- Form Login -->
            <form id="loginForm" method="POST" action="">

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-input"
                        placeholder="Masukkan username"
                        value="<?= htmlspecialchars($oldUsername) ?>"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="form-group d-flex justify-between align-center">
                    <label class="form-check">
                        <input type="checkbox" name="remember_me" id="rememberMe">
                        Ingat Saya
                    </label>
                    <a href="#" style="font-size: 13px;">Lupa Password?</a>
                </div>

                <div class="form-group">
                    <button type="submit" id="btnLogin" class="btn btn-primary btn-block">
                        Login
                    </button>
                </div>

            </form>

            <p class="login-footer-text">
                Belum punya akun? <a href="#">Hubungi Administrator</a>
            </p>

        </div>
    </div>

</div>

<script src="../../assets/js/login.js"></script>
</body>
</html>
