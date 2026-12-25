<?php
/**
 * SIPINJAM - Entry Point
 * Redirect otomatis ke dashboard jika sudah login, atau ke halaman login jika belum.
 */

$skipAuthCheck = true;
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: pages/dashboard/index.php');
    exit;
}

header('Location: pages/auth/login.php');
exit;
