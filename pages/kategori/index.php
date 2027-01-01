<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

$pageTitle  = 'Data Kategori';
$activeMenu = 'kategori';

$cari = trim($_GET['cari'] ?? '');

// Ringkasan total kategori & total barang dari database (tidak terpengaruh filter pencarian)
$totalKatResult = $conn->query('SELECT COUNT(*) AS total FROM kategori');
$totalKategori  = $totalKatResult ? (int) $totalKatResult->fetch_assoc()['total'] : 0;

$totalBrgResult = $conn->query('SELECT COUNT(*) AS total FROM barang');
$totalBarang    = $totalBrgResult ? (int) $totalBrgResult->fetch_assoc()['total'] : 0;

// Ambil data kategori beserta jumlah barang pada tiap kategori
$sql = 'SELECT k.*, COUNT(b.id) AS jumlah_barang
        FROM kategori k
        LEFT JOIN barang b ON b.kategori_id = k.id';

if ($cari !== '') {
    $sql .= ' WHERE k.nama_kategori LIKE ? OR k.kode_kategori LIKE ?';
}

$sql .= ' GROUP BY k.id ORDER BY k.kode_kategori ASC';

$stmt = $conn->prepare($sql);
if ($cari !== '') {
    $like = '%' . $cari . '%';
    $stmt->bind_param('ss', $like, $like);
}
$stmt->execute();
$result = $stmt->get_result();

$dataKategori = [];
while ($row = $result->fetch_assoc()) {
    $dataKategori[] = $row;
}
$stmt->close();

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>
<link rel="stylesheet" href="../../assets/css/form.css">
<link rel="stylesheet" href="../../assets/css/peminjaman.css">

<div class="page-head">
    <div>
        <h1 class="page-title">Data Kategori</h1>
        <p class="page-intro">Kelola kategori barang inventaris SIPINJAM.</p>
    </div>
    <button type="button" class="btn btn-secondary" disabled>+ Tambah Kategori (Milestone 5)</button>
</div>

<div class="summary-row">
    <div class="summary-box">
        <p>Total Kategori</p>
        <strong><?= $totalKategori ?></strong>
    </div>
    <div class="summary-box">
        <p>Total Barang Terdata</p>
        <strong><?= $totalBarang ?></strong>
    </div>
</div>

<div class="toolbar">
    <form method="get" action="index.php" class="search-form">
        <label for="cari-kategori" class="field-label">Cari kategori</label>
        <input
            type="text"
            id="cari-kategori"
            name="cari"
            placeholder="Ketik nama atau kode kategori"
            value="<?= htmlspecialchars($cari) ?>"
        >
        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if ($cari !== ''): ?>
            <a href="index.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>
    <p class="result-count">
        Menampilkan <?= count($dataKategori) ?> dari <?= $totalKategori ?> kategori
    </p>
</div>

<div class="table-wrap" tabindex="0" role="region" aria-label="Tabel daftar kategori, bisa digeser ke samping">
    <table class="data-table">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Kode Kategori</th>
                <th scope="col">Nama Kategori</th>
                <th scope="col">Deskripsi</th>
                <th scope="col">Jumlah Barang</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($dataKategori) > 0): ?>
                <?php $no = 1; ?>
                <?php foreach ($dataKategori as $item): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($item['kode_kategori']) ?></strong></td>
                        <td><?= htmlspecialchars($item['nama_kategori']) ?></td>
                        <td><?= htmlspecialchars($item['deskripsi'] ?: '-') ?></td>
                        <td>
                            <span class="badge badge-dipinjam">
                                <?= (int) $item['jumlah_barang'] ?> Barang
                            </span>
                        </td>
                        <td class="aksi">
                            <button type="button" class="btn btn-small btn-secondary" disabled>Edit</button>
                            <button type="button" class="btn btn-small btn-secondary" disabled>Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">
                        <?php if ($cari !== ''): ?>
                            Kategori dengan kata kunci "<?= htmlspecialchars($cari) ?>" tidak ditemukan.
                            Klik Reset untuk menampilkan semua kategori.
                        <?php else: ?>
                            Belum ada data kategori di database.
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
