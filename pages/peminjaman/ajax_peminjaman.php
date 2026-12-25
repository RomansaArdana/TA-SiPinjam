<?php
// endpoint ajax untuk pagination, filter status, dan cari data peminjaman tanpa reload

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// ubah format tanggal mysql (yyyy-mm-dd) jadi lebih enak dibaca misal 5 nov 2026
if (!function_exists('formatTanggalPendek')) {
    function formatTanggalPendek(string $tanggal): string
    {
        if ($tanggal === '') {
            return '-';
        }
        $bulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $ts = strtotime($tanggal);
        if ($ts === false) {
            return $tanggal;
        }
        return date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}

$statusValid = ['semua', 'menunggu', 'dipinjam', 'dikembalikan', 'terlambat', 'dibatalkan'];
$status      = strtolower(trim($_GET['status'] ?? 'semua'));
if (!in_array($status, $statusValid, true)) {
    $status = 'semua';
}

$cari    = trim($_GET['cari'] ?? '');
$halaman = max(1, (int) ($_GET['page'] ?? 1));
$batas   = 5; // tampilkan 5 data per halaman

// susun filter where pakai prepared statement biar aman dari sql injection
$kondisi = [];
$tipe    = '';
$params  = [];

if ($status !== 'semua') {
    $kondisi[] = 'p.status = ?';
    $tipe     .= 's';
    $params[]  = $status;
}

if ($cari !== '') {
    $kondisi[] = '(p.kode_pinjam LIKE ? OR p.nama_peminjam LIKE ? OR p.identitas LIKE ? OR b.nama_barang LIKE ? OR b.kode_barang LIKE ?)';
    $tipe     .= 'sssss';
    $like      = '%' . $cari . '%';
    $params[]  = $like;
    $params[]  = $like;
    $params[]  = $like;
    $params[]  = $like;
    $params[]  = $like;
}

$whereSql = count($kondisi) > 0 ? 'WHERE ' . implode(' AND ', $kondisi) : '';

// hitung total data dulu buat tahu jumlah halaman pagination
$sqlCount  = "SELECT COUNT(*) AS total
              FROM peminjaman p
              JOIN barang b ON p.barang_id = b.id
              $whereSql";
$stmtCount = $conn->prepare($sqlCount);
if ($tipe !== '') {
    $stmtCount->bind_param($tipe, ...$params);
}
$stmtCount->execute();
$totalData    = (int) ($stmtCount->get_result()->fetch_assoc()['total'] ?? 0);
$totalHalaman = max(1, (int) ceil($totalData / $batas));

if ($halaman > $totalHalaman) {
    $halaman = $totalHalaman;
}
$mulai = ($halaman - 1) * $batas;

// ambil data sesuai halaman aktif pakai limit dan offset
$sqlData  = "SELECT p.*, b.kode_barang, b.nama_barang
             FROM peminjaman p
             JOIN barang b ON p.barang_id = b.id
             $whereSql
             ORDER BY p.id DESC
             LIMIT ? OFFSET ?";
$stmtData    = $conn->prepare($sqlData);
$tipeData    = $tipe . 'ii';
$paramsData  = array_merge($params, [$batas, $mulai]);
$stmtData->bind_param($tipeData, ...$paramsData);
$stmtData->execute();
$hasilData   = $stmtData->get_result();

$daftarPeminjaman = [];
while ($row = $hasilData->fetch_assoc()) {
    $daftarPeminjaman[] = $row;
}

$awalTampil  = $totalData > 0 ? $mulai + 1 : 0;
$akhirTampil = $mulai + count($daftarPeminjaman);
?>

<p class="result-count" aria-live="polite" style="margin-bottom: 0.75rem;">
    Menampilkan <?= $awalTampil ?>–<?= $akhirTampil ?> dari <?= $totalData ?> peminjaman
    (Halaman <?= $halaman ?> dari <?= $totalHalaman ?>)
</p>

<?php if (count($daftarPeminjaman) === 0): ?>
    <div class="empty-state">
        <p style="margin: 0 0 0.5rem;">
            <strong>Data peminjaman tidak ditemukan.</strong>
        </p>
        <p style="margin: 0;">
            Tidak ada transaksi yang cocok dengan filter atau kata kunci pencarian saat ini.
            Coba pilih <em>Semua status</em> atau kosongkan kotak pencarian.
        </p>
    </div>
<?php else: ?>
    <div class="table-wrap" tabindex="0" role="region" aria-label="Tabel daftar peminjaman, bisa digeser ke samping">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Kode &amp; Peminjam</th>
                    <th scope="col">Barang</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Status</th>
                    <th scope="col">Tanggal pinjam</th>
                    <th scope="col">Rencana kembali</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarPeminjaman as $index => $item): ?>
                    <?php
                    $noUrut      = $mulai + $index + 1;
                    $statusKelas = 'badge-' . strtolower($item['status']);
                    $labelStatus = ucfirst($item['status']);
                    $labelHapus  = $item['kode_pinjam'] . ' - ' . $item['nama_peminjam'];
                    ?>
                    <tr>
                        <td><?= $noUrut ?></td>
                        <td>
                            <strong><?= htmlspecialchars($item['nama_peminjam']) ?></strong>
                            <span class="item-meta">
                                <?= htmlspecialchars($item['kode_pinjam']) ?> &middot; <?= htmlspecialchars($item['identitas']) ?>
                            </span>
                        </td>
                        <td>
                            <?= htmlspecialchars($item['nama_barang']) ?>
                            <span class="item-meta"><?= htmlspecialchars($item['kode_barang']) ?></span>
                        </td>
                        <td><?= (int) $item['jumlah'] ?> unit</td>
                        <td>
                            <span class="badge <?= htmlspecialchars($statusKelas) ?>">
                                <?= htmlspecialchars($labelStatus) ?>
                            </span>
                        </td>
                        <td>
                            <time datetime="<?= htmlspecialchars($item['tanggal_pinjam']) ?>">
                                <?= htmlspecialchars(formatTanggalPendek($item['tanggal_pinjam'])) ?>
                            </time>
                        </td>
                        <td>
                            <time datetime="<?= htmlspecialchars($item['tanggal_kembali']) ?>">
                                <?= htmlspecialchars(formatTanggalPendek($item['tanggal_kembali'])) ?>
                            </time>
                        </td>
                        <td class="aksi">
                            <a href="tambah.php?edit=<?= (int) $item['id'] ?>" class="btn btn-small btn-secondary">Edit</a>
                            <form method="post" action="hapus.php" class="form-hapus"
                                  data-nama="<?= htmlspecialchars($labelHapus) ?>">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" class="btn btn-small btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalHalaman > 1): ?>
        <nav class="pagination-bar" aria-label="Navigasi halaman peminjaman">
            <span class="result-count">Halaman <?= $halaman ?> / <?= $totalHalaman ?></span>
            <div class="pagination-controls">
                <button type="button" class="btn btn-small btn-secondary page-btn"
                        data-page="<?= max(1, $halaman - 1) ?>"
                        <?= $halaman <= 1 ? 'disabled' : '' ?>>
                    &laquo; Sebelumnya
                </button>

                <?php for ($p = 1; $p <= $totalHalaman; $p++): ?>
                    <button type="button"
                            class="btn btn-small btn-secondary page-btn <?= $p === $halaman ? 'active' : '' ?>"
                            data-page="<?= $p ?>"
                            <?= $p === $halaman ? 'aria-current="page"' : '' ?>>
                        <?= $p ?>
                    </button>
                <?php endfor; ?>

                <button type="button" class="btn btn-small btn-secondary page-btn"
                        data-page="<?= min($totalHalaman, $halaman + 1) ?>"
                        <?= $halaman >= $totalHalaman ? 'disabled' : '' ?>>
                    Berikutnya &raquo;
                </button>
            </div>
        </nav>
    <?php endif; ?>
<?php endif; ?>
