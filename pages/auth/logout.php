<?php
/**
 * SIPINJAM - Proses Logout
 * Menghapus seluruh data session user dan mengarahkan kembali ke halaman login.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Kosongkan semua variabel di dalam $_SESSION
$_SESSION = [];

// 2. Hapus cookie session di browser (jika menggunakan cookie)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 3. Hancurkan session di server
session_destroy();

// 4. Redirect ke halaman login dengan pesan sukses
header('Location: /TA-SiPinjam/pages/auth/login.php?pesan=logout');
exit;
