<?php
/**
 * SIPINJAM - Auth Guard & Session Helper
 * Proteksi halaman internal dari akses tanpa login.
 *
 * Set $skipAuthCheck = true sebelum require_once jika hanya butuh helper
 * tanpa redirect otomatis (misalnya pada index.php atau login.php).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('isLoggedIn')) {
    function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}

if (!function_exists('requireLogin')) {
    function requireLogin(string $loginUrl = '/TA-SiPinjam/pages/auth/login.php?pesan=belum_login'): void
    {
        if (!isLoggedIn()) {
            header('Location: ' . $loginUrl);
            exit;
        }
    }
}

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

if (empty($skipAuthCheck)) {
    requireLogin();
}
