<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Nilai awal kartu statistik
$stats = [
    'total_barang'     => 0,
    'barang_tersedia'  => 0,
    'sedang_dipinjam'  => 0,
    'total_peminjaman' => 0,
    'barang_baik'      => 0,
    'barang_rusak'     => 0,
];

// Query ringkasan inventaris dari tabel barang
$qBarang = $conn->query(
    "SELECT
        COALESCE(SUM(stok_total), 0) AS total_barang,
        COALESCE(SUM(stok_tersedia), 0) AS barang_tersedia,
        SUM(CASE WHEN kondisi = 'Baik' THEN 1 ELSE 0 END) AS barang_baik,
        SUM(CASE WHEN kondisi != 'Baik' THEN 1 ELSE 0 END) AS barang_rusak
     FROM barang"
);
if ($qBarang && $row = $qBarang->fetch_assoc()) {
    $stats['total_barang']    = (int) ($row['total_barang'] ?? 0);
    $stats['barang_tersedia'] = (int) ($row['barang_tersedia'] ?? 0);
    $stats['barang_baik']     = (int) ($row['barang_baik'] ?? 0);
    $stats['barang_rusak']    = (int) ($row['barang_rusak'] ?? 0);
}

// Query ringkasan peminjaman dari tabel peminjaman
$qPeminjaman = $conn->query(
    "SELECT
        COUNT(*) AS total_peminjaman,
        COALESCE(SUM(CASE WHEN status IN ('dipinjam', 'terlambat') THEN jumlah ELSE 0 END), 0) AS sedang_dipinjam
     FROM peminjaman"
);
if ($qPeminjaman && $row = $qPeminjaman->fetch_assoc()) {
    $stats['total_peminjaman'] = (int) ($row['total_peminjaman'] ?? 0);
    $stats['sedang_dipinjam']  = (int) ($row['sedang_dipinjam'] ?? 0);
}

// Query 5 peminjaman terbaru dengan JOIN tabel barang
$peminjamanTerbaru = [];
$qTerbaru = $conn->query(
    "SELECT p.nama_peminjam, b.nama_barang, p.tanggal_pinjam, p.status
     FROM peminjaman p
     JOIN barang b ON p.barang_id = b.id
     ORDER BY p.id DESC
     LIMIT 5"
);
if ($qTerbaru) {
    while ($row = $qTerbaru->fetch_assoc()) {
        $peminjamanTerbaru[] = $row;
    }
}

// Pemetaan label & warna badge status peminjaman
$statusBadge = [
    'menunggu'     => ['label' => 'Menunggu',     'class' => 'badge-info'],
    'dipinjam'     => ['label' => 'Dipinjam',     'class' => 'badge-warning'],
    'dikembalikan' => ['label' => 'Dikembalikan', 'class' => 'badge-success'],
    'terlambat'    => ['label' => 'Terlambat',    'class' => 'badge-danger'],
    'dibatalkan'   => ['label' => 'Dibatalkan',   'class' => 'badge-danger'],
];

$pageTitle  = 'Dashboard';
$activeMenu = 'dashboard';

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<!-- Header Dashboard: Judul & Jam Realtime -->
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="text-muted">Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Admin') ?>. Ringkasan aktivitas inventaris dan peminjaman barang saat ini.</p>
    </div>
</div>

<!-- KARTU METRIK DASHBOARD -->
<div class="stats-grid">
    <div class="stat-card stat-navy">
        <div class="stat-title">Total Barang</div>
        <div class="stat-value"><?= $stats['total_barang'] ?></div>
        <p class="stat-desc">Total unit inventaris</p>
    </div>

    <div class="stat-card stat-success">
        <div class="stat-title">Barang Tersedia</div>
        <div class="stat-value"><?= $stats['barang_tersedia'] ?></div>
        <p class="stat-desc">Unit siap dipinjam</p>
    </div>

    <div class="stat-card stat-warning">
        <div class="stat-title">Sedang Dipinjam</div>
        <div class="stat-value"><?= $stats['sedang_dipinjam'] ?></div>
        <p class="stat-desc">Unit dalam masa pinjam</p>
    </div>

    <div class="stat-card stat-info">
        <div class="stat-title">Total Peminjaman</div>
        <div class="stat-value"><?= $stats['total_peminjaman'] ?></div>
        <p class="stat-desc">Total transaksi riwayat</p>
    </div>

    <div class="stat-card stat-success">
        <div class="stat-title">Barang Baik</div>
        <div class="stat-value"><?= $stats['barang_baik'] ?></div>
        <p class="stat-desc">Jenis kondisi prima & layak</p>
    </div>

    <div class="stat-card stat-danger">
        <div class="stat-title">Barang Rusak</div>
        <div class="stat-value"><?= $stats['barang_rusak'] ?></div>
        <p class="stat-desc">Jenis perlu perbaikan</p>
    </div>
</div>

<!-- TABEL PEMINJAMAN TERBARU -->
<div class="card">
    <div class="d-flex justify-between align-center mb-3">
        <h2 class="card-title" style="margin-bottom: 0;">Peminjaman Terbaru</h2>

        <a href="/TA-SiPinjam/pages/peminjaman/index.php"
           class="btn btn-sm btn-secondary">
            Lihat Semua Transaksi &rarr;
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-dark-header">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($peminjamanTerbaru)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada data transaksi peminjaman.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($peminjamanTerbaru as $pinjam): ?>
                        <?php
                            $statusKey = strtolower($pinjam['status'] ?? '');
                            $badge     = $statusBadge[$statusKey] ?? [
                                'label' => ucfirst($statusKey),
                                'class' => 'badge-info',
                            ];
                            $tglPinjam = !empty($pinjam['tanggal_pinjam'])
                                ? date('d/m/Y', strtotime($pinjam['tanggal_pinjam']))
                                : '-';
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($pinjam['nama_peminjam']) ?></strong></td>
                            <td><?= htmlspecialchars($pinjam['nama_barang']) ?></td>
                            <td><?= htmlspecialchars($tglPinjam) ?></td>
                            <td>
                                <span class="badge <?= htmlspecialchars($badge['class']) ?>">
                                    <?= htmlspecialchars($badge['label']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
