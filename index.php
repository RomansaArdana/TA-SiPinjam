<?php
// halaman awal: kalau sudah login ke dashboard, kalau belum ke login

$skipAuthCheck = true;
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: pages/dashboard/index.php');
    exit;
}

header('Location: pages/auth/login.php');
exit;
