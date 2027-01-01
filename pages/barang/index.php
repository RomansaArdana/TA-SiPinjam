<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/flash.php';

$pageTitle  = 'Daftar Barang';
$activeMenu = 'barang';

$cari = trim($_GET['cari'] ?? '');

// Total seluruh barang di database
$totalResult = $conn->query('SELECT COUNT(*) AS total FROM barang');
$totalBarang = $totalResult ? (int) $totalResult->fetch_assoc()['total'] : 0;

// Ambil data barang + nama kategori (pakai prepared statement saat mencari)
$sql = 'SELECT b.*, k.nama_kategori
        FROM barang b
        LEFT JOIN kategori k ON b.kategori_id = k.id';

if ($cari !== '') {
    $sql .= ' WHERE b.nama_barang LIKE ? OR b.kode_barang LIKE ?';
}

$sql .= ' ORDER BY b.id DESC';

$stmt = $conn->prepare($sql);
if ($cari !== '') {
    $like = '%' . $cari . '%';
    $stmt->bind_param('ss', $like, $like);
}
$stmt->execute();
$result = $stmt->get_result();

$dataBarang = [];
while ($row = $result->fetch_assoc()) {
    $dataBarang[] = $row;
}
$stmt->close();

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>
<link rel="stylesheet" href="../../assets/css/form.css">
<link rel="stylesheet" href="../../assets/css/peminjaman.css">

<div class="page-head">
    <div>
        <h1 class="page-title">Data Barang</h1>
        <p class="page-intro">Kelola data inventaris barang SIPINJAM.</p>
    </div>
    <div class="toolbar-actions">
        <a href="../kategori/index.php" class="btn btn-secondary">Lihat Kategori</a>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Barang</a>
    </div>
</div>

<?php renderFlash(); ?>

<div class="toolbar">
    <form method="get" action="index.php" class="search-form">
        <label for="cari-barang" class="field-label">Cari barang</label>
        <input
            type="text"
            id="cari-barang"
            name="cari"
            placeholder="Ketik nama atau kode barang"
            value="<?= htmlspecialchars($cari) ?>"
        >
        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if ($cari !== ''): ?>
            <a href="index.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>
    <p class="result-count">
        Menampilkan <?= count($dataBarang) ?> dari <?= $totalBarang ?> barang
    </p>
</div>

<div class="table-wrap" tabindex="0" role="region" aria-label="Tabel daftar barang, bisa digeser ke samping">
    <table class="data-table">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Kode Barang</th>
                <th scope="col">Nama Barang</th>
                <th scope="col">Kategori</th>
                <th scope="col">Stok</th>
                <th scope="col">Kondisi</th>
                <th scope="col">Lokasi</th>
                <th scope="col">Status</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($dataBarang) > 0): ?>
                <?php $no = 1; ?>
                <?php foreach ($dataBarang as $item): ?>
                    <?php
                    if ($item['kondisi'] === 'Rusak Berat') {
                        $status = 'Tidak Tersedia';
                    } elseif ((int) $item['stok_tersedia'] > 0) {
                        $status = 'Tersedia';
                    } else {
                        $status = 'Dipinjam';
                    }
                    $kelasStatus  = 'badge-' . strtolower(str_replace(' ', '-', $status));
                    $kelasKondisi = $item['kondisi'] === 'Baik' ? 'kondisi-baik' : 'kondisi-rusak';
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($item['kode_barang']) ?></strong></td>
                        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                        <td><?= htmlspecialchars($item['nama_kategori'] ?? '-') ?></td>
                        <td><?= (int) $item['stok_tersedia'] ?> / <?= (int) $item['stok_total'] ?></td>
                        <td>
                            <span class="<?= $kelasKondisi ?>">
                                <?= htmlspecialchars($item['kondisi']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($item['lokasi']) ?></td>
                        <td>
                            <span class="badge <?= htmlspecialchars($kelasStatus) ?>">
                                <?= htmlspecialchars($status) ?>
                            </span>
                        </td>
                        <td class="aksi">
                            <a href="tambah.php?edit=<?= (int) $item['id'] ?>" class="btn btn-small btn-secondary">Edit</a>
                            <button type="button" class="btn btn-small btn-secondary" disabled>Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9">
                        <?php if ($cari !== ''): ?>
                            Data barang dengan kata kunci "<?= htmlspecialchars($cari) ?>" tidak ditemukan.
                            Klik Reset untuk menampilkan semua barang.
                        <?php else: ?>
                            Belum ada data barang di database.
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- TODO Milestone 6: aktifkan pagination dengan jQuery AJAX. -->
<nav class="pagination-bar" aria-label="Navigasi halaman tabel barang">
    <span class="result-count">Halaman 1 dari 1</span>
    <div class="pagination-controls">
        <button type="button" class="btn btn-small btn-secondary" disabled>Sebelumnya</button>
        <button type="button" class="btn btn-small btn-primary" aria-current="page">1</button>
        <button type="button" class="btn btn-small btn-secondary" disabled>Selanjutnya</button>
    </div>
</nav>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
