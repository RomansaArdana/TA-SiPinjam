<?php
/**
 * SIPINJAM - Header / Navbar
 * Dipanggil dengan: <?php include '../../includes/header.php'; ?>
 *
 * Variabel yang bisa diset sebelum include:
 *   $pageTitle    - judul halaman (untuk <title>)
 *   $activeMenu   - nama menu yang aktif (contoh: 'dashboard', 'barang')
 */

// Proteksi halaman & pastikan session sudah aktif
require_once __DIR__ . '/auth.php';

$pageTitle  = $pageTitle  ?? 'SiPinjam';
$activeMenu = $activeMenu ?? '';

// Ambil identitas user yang sedang login menggunakan helper dari auth.php
$user        = currentUser();
$namaUser    = $user['nama_lengkap'] ?? $user['username'] ?? 'User';
$roleUser    = ucfirst($user['role'] ?? 'Pengguna');
$inisialUser = strtoupper(substr($namaUser, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - SiPinjam</title>
    <link rel="stylesheet" href="/TA-SiPinjam/assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar">
    <a href="/TA-SiPinjam/pages/dashboard/index.php" class="navbar-brand">
        Si<span>Pinjam</span>
    </a>
    <ul class="navbar-nav">
        <li>
            <div class="jam">
                <span id="currentDateTime">Memuat waktu...</span>
            </div>
        </li>
        <li>
            <div class="navbar-user" title="Login sebagai <?= htmlspecialchars($namaUser) ?> (<?= htmlspecialchars($roleUser) ?>)">
                <div class="navbar-avatar"><?= htmlspecialchars($inisialUser) ?></div>
                <div class="navbar-user-info">
                    <span class="navbar-user-name"><?= htmlspecialchars($namaUser) ?></span>
                    <span class="navbar-user-role"><?= htmlspecialchars($roleUser) ?></span>
                </div>
            </div>
        </li>
    </ul>
</nav>

<!-- ===== LAYOUT UTAMA (dibuka di sini, ditutup di footer.php) ===== -->
<div class="layout-main">
