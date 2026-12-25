<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/flash.php';

// Hitung ringkasan jumlah transaksi berdasarkan status dari database
$ringkasan = [
    'total'        => 0,
    'dipinjam'     => 0,
    'dikembalikan' => 0,
    'terlambat'    => 0,
];

$queryRingkasan = $conn->query(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) AS dipinjam,
        SUM(CASE WHEN status = 'dikembalikan' THEN 1 ELSE 0 END) AS dikembalikan,
        SUM(CASE WHEN status = 'terlambat' THEN 1 ELSE 0 END) AS terlambat
     FROM peminjaman"
);
if ($queryRingkasan && $row = $queryRingkasan->fetch_assoc()) {
    $ringkasan['total']        = (int) ($row['total'] ?? 0);
    $ringkasan['dipinjam']     = (int) ($row['dipinjam'] ?? 0);
    $ringkasan['dikembalikan'] = (int) ($row['dikembalikan'] ?? 0);
    $ringkasan['terlambat']    = (int) ($row['terlambat'] ?? 0);
}

$pageTitle  = 'Daftar Peminjaman';
$activeMenu = 'peminjaman';

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>
<link rel="stylesheet" href="../../assets/css/form.css">
<link rel="stylesheet" href="../../assets/css/peminjaman.css">

<div class="page-head">
    <div>
        <h1 class="page-title">Daftar peminjaman</h1>
        <p class="page-intro">Pantau barang yang sedang dipinjam dan riwayat peminjaman dari database.</p>
    </div>
    <a class="btn btn-primary" href="tambah.php">+ Catat peminjaman</a>
</div>

<?php renderFlash(); ?>

<div class="summary-row-4">
    <div class="summary-box">
        <p>Total Transaksi</p>
        <strong><?= $ringkasan['total'] ?></strong>
    </div>
    <div class="summary-box">
        <p>Sedang Dipinjam</p>
        <strong><?= $ringkasan['dipinjam'] ?></strong>
    </div>
    <div class="summary-box">
        <p>Sudah Dikembalikan</p>
        <strong><?= $ringkasan['dikembalikan'] ?></strong>
    </div>
    <div class="summary-box">
        <p>Terlambat</p>
        <strong><?= $ringkasan['terlambat'] ?></strong>
    </div>
</div>

<div class="toolbar">
    <div class="field">
        <label for="filter-status">Filter status</label>
        <select id="filter-status">
            <option value="semua">Semua status</option>
            <option value="menunggu">Menunggu</option>
            <option value="dipinjam">Dipinjam</option>
            <option value="dikembalikan">Dikembalikan</option>
            <option value="terlambat">Terlambat</option>
            <option value="dibatalkan">Dibatalkan</option>
        </select>
    </div>

    <div class="search-form">
        <label for="cari-peminjaman" class="field-label">Cari peminjaman</label>
        <input type="text" id="cari-peminjaman" placeholder="Kode, nama peminjam, atau barang">
        <button type="button" id="btn-reset-filter" class="btn btn-secondary">Reset</button>
    </div>
</div>

<!-- Kontainer yang diperbarui otomatis oleh jQuery AJAX tanpa reload halaman -->
<div id="peminjaman-ajax-container">
    <?php include __DIR__ . '/ajax_peminjaman.php'; ?>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="../../assets/js/peminjaman.js"></script>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
