<?php
// penjaga login & helper session biar semua halaman internal aman
// kalau mau pakai helper tanpa redirect otomatis, set $skipAuthCheck = true dulu

// nyalakan session kalau belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// cek apakah user sudah login
if (!function_exists('isLoggedIn')) {
    function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}

// kalau belum login langsung lempar ke halaman login
if (!function_exists('requireLogin')) {
    function requireLogin(string $loginUrl = '/TA-SiPinjam/pages/auth/login.php?pesan=belum_login'): void
    {
        if (!isLoggedIn()) {
            header('Location: ' . $loginUrl);
            exit;
        }
    }
}

// ambil data user yang lagi login dari session
if (!function_exists('currentUser')) {
    function currentUser(): ?array
    {
        if (!isLoggedIn()) {
            return null;
        }

        return [
            'id'           => $_SESSION['user_id'],
            'username'     => $_SESSION['username'] ?? '',
            'nama_lengkap' => $_SESSION['nama_lengkap'] ?? 'Admin',
            'role'         => $_SESSION['role'] ?? 'admin',
        ];
    }
}

// otomatis cek login tiap file ini di-require
if (empty($skipAuthCheck)) {
    requireLogin();
}
