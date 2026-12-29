<?php
require_once __DIR__ . '/../../includes/auth.php';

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
        <div class="stat-value">120</div>
        <p class="stat-desc">Total inventaris</p>
    </div>

    <div class="stat-card stat-success">
        <div class="stat-title">Barang Tersedia</div>
        <div class="stat-value">98</div>
        <p class="stat-desc">Siap dipinjam</p>
    </div>

    <div class="stat-card stat-warning">
        <div class="stat-title">Sedang Dipinjam</div>
        <div class="stat-value">22</div>
        <p class="stat-desc">Dalam masa pinjam</p>
    </div>

    <div class="stat-card stat-info">
        <div class="stat-title">Total Peminjaman</div>
        <div class="stat-value">145</div>
        <p class="stat-desc">Total transaksi riwayat</p>
    </div>

    <div class="stat-card stat-success">
        <div class="stat-title">Barang Baik</div>
        <div class="stat-value">115</div>
        <p class="stat-desc">Kondisi prima & layak</p>
    </div>

    <div class="stat-card stat-danger">
        <div class="stat-title">Barang Rusak</div>
        <div class="stat-value">5</div>
        <p class="stat-desc">Perlu perbaikan</p>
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
                <tr>
                    <td><strong>Budi Santoso</strong></td>
                    <td>Proyektor Epson</td>
                    <td>10/11/2026</td>
                    <td>
                        <span class="badge badge-warning">Dipinjam</span>
                    </td>
                </tr>

                <tr>
                    <td><strong>Rina Amelia</strong></td>
                    <td>Laptop ASUS</td>
                    <td>05/11/2026</td>
                    <td>
                        <span class="badge badge-danger">Terlambat</span>
                    </td>
                </tr>

                <tr>
                    <td><strong>Dimas Pratama</strong></td>
                    <td>Speaker Portable</td>
                    <td>08/11/2026</td>
                    <td>
                        <span class="badge badge-warning">Dipinjam</span>
                    </td>
                </tr>

                <tr>
                    <td><strong>Ahmad Fauzi</strong></td>
                    <td>Kamera DSLR</td>
                    <td>02/11/2026</td>
                    <td>
                        <span class="badge badge-success">Kembali</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
