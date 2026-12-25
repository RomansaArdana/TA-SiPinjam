<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/flash.php';

/**
 * Mengecek apakah status peminjaman sedang mengurangi stok tersedia.
 */
function statusMemakaiStok(string $status): bool
{
    return in_array($status, ['dipinjam', 'terlambat'], true);
}

/**
 * Membuat kode peminjaman unik otomatis, contoh: PMJ-2026-013.
 */
function buatKodePinjam(mysqli $conn): string
{
    $tahun = date('Y');
    $hasil = $conn->query('SELECT COALESCE(MAX(id), 0) + 1 AS nomor FROM peminjaman');
    $nomor = ($hasil && $row = $hasil->fetch_assoc()) ? (int) $row['nomor'] : 1;

    while (true) {
        $kode = sprintf('PMJ-%s-%03d', $tahun, $nomor);
        $cek  = $conn->prepare('SELECT id FROM peminjaman WHERE kode_pinjam = ? LIMIT 1');
        $cek->bind_param('s', $kode);
        $cek->execute();
        if ($cek->get_result()->num_rows === 0) {
            return $kode;
        }
        $nomor++;
    }
}

$daftarStatus = [
    'menunggu'     => 'Menunggu',
    'dipinjam'     => 'Dipinjam',
    'dikembalikan' => 'Dikembalikan',
    'terlambat'    => 'Terlambat',
    'dibatalkan'   => 'Dibatalkan',
];

// Ambil daftar barang dari database untuk dropdown
$daftarBarang = [];
$queryBarang  = $conn->query('SELECT id, kode_barang, nama_barang, stok_total, stok_tersedia FROM barang ORDER BY nama_barang ASC');
if ($queryBarang) {
    while ($row = $queryBarang->fetch_assoc()) {
        $daftarBarang[] = $row;
    }
}

// Cek apakah halaman dibuka dalam Mode Edit (?edit=ID)
$idEdit   = (int) ($_GET['edit'] ?? $_POST['id_edit'] ?? 0);
$dataLama = null;

if ($idEdit > 0) {
    $stmtEdit = $conn->prepare('SELECT * FROM peminjaman WHERE id = ? LIMIT 1');
    $stmtEdit->bind_param('i', $idEdit);
    $stmtEdit->execute();
    $dataLama = $stmtEdit->get_result()->fetch_assoc();

    if (!$dataLama) {
        setFlash('danger', 'Data peminjaman tidak ditemukan.');
        header('Location: index.php');
        exit;
    }
}

$isEdit = $dataLama !== null;
$errors = [];

// Nilai awal isian form (dari database jika mode edit, atau kosong jika mode tambah)
$formData = [
    'nama_peminjam'   => $dataLama['nama_peminjam'] ?? '',
    'identitas'       => $dataLama['identitas'] ?? '',
    'no_telp'         => $dataLama['no_telp'] ?? '',
    'barang_id'       => (string) ($dataLama['barang_id'] ?? ''),
    'jumlah'          => (string) ($dataLama['jumlah'] ?? '1'),
    'tanggal_pinjam'  => $dataLama['tanggal_pinjam'] ?? date('Y-m-d'),
    'tanggal_kembali' => $dataLama['tanggal_kembali'] ?? '',
    'status'          => $dataLama['status'] ?? 'dipinjam',
    'keperluan'       => $dataLama['keperluan'] ?? '',
];

// Proses simpan saat form dikirim (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['nama_peminjam']   = trim($_POST['nama_peminjam'] ?? '');
    $formData['identitas']       = trim($_POST['identitas'] ?? '');
    $formData['no_telp']         = trim($_POST['no_telp'] ?? '');
    $formData['barang_id']       = trim($_POST['barang_id'] ?? '');
    $formData['jumlah']          = trim($_POST['jumlah'] ?? '1');
    $formData['tanggal_pinjam']  = trim($_POST['tanggal_pinjam'] ?? '');
    $formData['tanggal_kembali'] = trim($_POST['tanggal_kembali'] ?? '');
    $formData['status']          = trim($_POST['status'] ?? 'dipinjam');
    $formData['keperluan']       = trim($_POST['keperluan'] ?? '');

    $barangId = (int) $formData['barang_id'];
    $jumlah   = (int) $formData['jumlah'];

    // 1. Validasi sisi server (PHP)
    if ($formData['nama_peminjam'] === '') {
        $errors[] = 'Nama peminjam wajib diisi.';
    }
    if ($formData['identitas'] === '') {
        $errors[] = 'Identitas (NIM/NIP/ID) wajib diisi.';
    }
    if ($barangId <= 0) {
        $errors[] = 'Barang yang dipinjam wajib dipilih.';
    }
    if ($jumlah < 1) {
        $errors[] = 'Jumlah pinjam minimal 1 unit.';
    }
    if ($formData['tanggal_pinjam'] === '') {
        $errors[] = 'Tanggal pinjam wajib diisi.';
    }
    if ($formData['tanggal_kembali'] === '') {
        $errors[] = 'Tanggal rencana kembali wajib diisi.';
    } elseif ($formData['tanggal_pinjam'] !== '' && $formData['tanggal_kembali'] < $formData['tanggal_pinjam']) {
        $errors[] = 'Tanggal rencana kembali tidak boleh sebelum tanggal pinjam.';
    }
    if (!array_key_exists($formData['status'], $daftarStatus)) {
        $errors[] = 'Status peminjaman tidak valid.';
    }

    // 2. Cek ketersediaan barang dan stok di database
    if (empty($errors)) {
        $stmtCek = $conn->prepare('SELECT id, nama_barang, stok_total, stok_tersedia FROM barang WHERE id = ? LIMIT 1');
        $stmtCek->bind_param('i', $barangId);
        $stmtCek->execute();
        $barangDipilih = $stmtCek->get_result()->fetch_assoc();

        if (!$barangDipilih) {
            $errors[] = 'Barang yang dipilih tidak ditemukan di database.';
        } elseif (statusMemakaiStok($formData['status'])) {
            $stokTersedia = (int) $barangDipilih['stok_tersedia'];

            // Pada mode edit dengan barang yang sama & status lama memakai stok, tambahkan kembali stok lama untuk dihitung
            if ($isEdit && (int) $dataLama['barang_id'] === $barangId && statusMemakaiStok($dataLama['status'])) {
                $stokTersedia += (int) $dataLama['jumlah'];
            }

            if ($jumlah > $stokTersedia) {
                $errors[] = 'Stok tersedia untuk ' . $barangDipilih['nama_barang'] . ' hanya ' . $stokTersedia . ' unit.';
            }
        }
    }

    // 3. Simpan ke database dengan transaksi agar stok barang selalu sinkron
    if (empty($errors)) {
        $conn->begin_transaction();

        try {
            if ($isEdit) {
                // Kembalikan stok lama terlebih dahulu jika data lama sedang memakai stok
                if (statusMemakaiStok($dataLama['status'])) {
                    $jumlahLama = (int) $dataLama['jumlah'];
                    $barangLama = (int) $dataLama['barang_id'];
                    $stmtKembali = $conn->prepare(
                        'UPDATE barang SET stok_tersedia = LEAST(stok_total, stok_tersedia + ?) WHERE id = ?'
                    );
                    $stmtKembali->bind_param('ii', $jumlahLama, $barangLama);
                    $stmtKembali->execute();
                }

                // Kurangi stok baru jika status terbaru memakai stok
                if (statusMemakaiStok($formData['status'])) {
                    $stmtKurang = $conn->prepare(
                        'UPDATE barang SET stok_tersedia = stok_tersedia - ? WHERE id = ? AND stok_tersedia >= ?'
                    );
                    $stmtKurang->bind_param('iii', $jumlah, $barangId, $jumlah);
                    $stmtKurang->execute();
                    if ($stmtKurang->affected_rows === 0) {
                        throw new RuntimeException('Stok barang tidak mencukupi.');
                    }
                }

                // Perbarui data transaksi peminjaman
                $stmtUpdate = $conn->prepare(
                    'UPDATE peminjaman
                     SET barang_id = ?, nama_peminjam = ?, identitas = ?, no_telp = ?,
                         jumlah = ?, tanggal_pinjam = ?, tanggal_kembali = ?, keperluan = ?, status = ?
                     WHERE id = ?'
                );
                $stmtUpdate->bind_param(
                    'isssissssi',
                    $barangId,
                    $formData['nama_peminjam'],
                    $formData['identitas'],
                    $formData['no_telp'],
                    $jumlah,
                    $formData['tanggal_pinjam'],
                    $formData['tanggal_kembali'],
                    $formData['keperluan'],
                    $formData['status'],
                    $idEdit
                );
                $stmtUpdate->execute();

                $conn->commit();
                setFlash('success', 'Data peminjaman berhasil diperbarui.');
                header('Location: index.php');
                exit;
            } else {
                // Mode Tambah: kurangi stok jika status langsung dipinjam/terlambat
                if (statusMemakaiStok($formData['status'])) {
                    $stmtKurang = $conn->prepare(
                        'UPDATE barang SET stok_tersedia = stok_tersedia - ? WHERE id = ? AND stok_tersedia >= ?'
                    );
                    $stmtKurang->bind_param('iii', $jumlah, $barangId, $jumlah);
                    $stmtKurang->execute();
                    if ($stmtKurang->affected_rows === 0) {
                        throw new RuntimeException('Stok barang tidak mencukupi.');
                    }
                }

                $kodePinjam = buatKodePinjam($conn);
                $userId     = (int) ($_SESSION['user_id'] ?? 1);

                $stmtInsert = $conn->prepare(
                    'INSERT INTO peminjaman
                        (kode_pinjam, barang_id, user_id, nama_peminjam, identitas, no_telp, jumlah, tanggal_pinjam, tanggal_kembali, keperluan, status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmtInsert->bind_param(
                    'siisssissss',
                    $kodePinjam,
                    $barangId,
                    $userId,
                    $formData['nama_peminjam'],
                    $formData['identitas'],
                    $formData['no_telp'],
                    $jumlah,
                    $formData['tanggal_pinjam'],
                    $formData['tanggal_kembali'],
                    $formData['keperluan'],
                    $formData['status']
                );
                $stmtInsert->execute();

                $conn->commit();
                setFlash('success', 'Peminjaman baru (' . $kodePinjam . ') berhasil dicatat.');
                header('Location: index.php');
                exit;
            }
        } catch (Throwable $e) {
            $conn->rollback();
            $errors[] = 'Gagal menyimpan data peminjaman: ' . $e->getMessage();
        }
    }
}

$pageTitle  = $isEdit ? 'Edit Peminjaman' : 'Catat Peminjaman';
$activeMenu = 'peminjaman';

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>
<link rel="stylesheet" href="../../assets/css/form.css">
<link rel="stylesheet" href="../../assets/css/peminjaman.css">
<script src="../../assets/js/validation.js" defer></script>

<a class="back-link" href="index.php">Kembali ke daftar peminjaman</a>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= $isEdit ? 'Edit peminjaman' : 'Catat peminjaman' ?></h1>
        <p class="page-intro">
            <?= $isEdit
                ? 'Ubah data peminjam, jadwal, atau status pengembalian. Stok barang akan otomatis disesuaikan.'
                : 'Isi data peminjam dan barang yang dipinjam. Kolom bertanda * wajib diisi.' ?>
        </p>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="flash-alert flash-danger" role="alert">
        <strong>Periksa kembali input berikut:</strong>
        <ul style="margin: 0.35rem 0 0 1.25rem;">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="form" action="<?= $isEdit ? 'tambah.php?edit=' . $idEdit : 'tambah.php' ?>" method="post" novalidate data-validate>
    <?php if ($isEdit): ?>
        <input type="hidden" name="id_edit" value="<?= $idEdit ?>">
    <?php endif; ?>

    <p class="form-summary" id="form-summary" role="alert" hidden></p>

    <div class="form-grid">
        <div class="field">
            <label for="nama_peminjam">Nama peminjam *</label>
            <input type="text" id="nama_peminjam" name="nama_peminjam"
                   placeholder="Nama lengkap peminjam" autocomplete="off"
                   value="<?= htmlspecialchars($formData['nama_peminjam']) ?>"
                   required data-nama="Nama peminjam" aria-describedby="nama_peminjam-error">
            <p class="field-error" id="nama_peminjam-error"></p>
        </div>

        <div class="field">
            <label for="identitas">Identitas (NIM/NIP/ID) *</label>
            <input type="text" id="identitas" name="identitas"
                   placeholder="NIM, NIP, atau nomor ID" autocomplete="off"
                   value="<?= htmlspecialchars($formData['identitas']) ?>"
                   required data-nama="Identitas" aria-describedby="identitas-error">
            <p class="field-error" id="identitas-error"></p>
        </div>

        <div class="field">
            <label for="no_telp">Nomor Telepon / WhatsApp</label>
            <input type="text" id="no_telp" name="no_telp"
                   placeholder="Contoh: 081234567890" autocomplete="off"
                   value="<?= htmlspecialchars($formData['no_telp']) ?>"
                   data-nama="Nomor telepon">
        </div>

        <div class="field">
            <label for="jumlah">Jumlah unit dipinjam *</label>
            <input type="number" id="jumlah" name="jumlah" min="1"
                   value="<?= htmlspecialchars($formData['jumlah']) ?>"
                   required data-nama="Jumlah unit" aria-describedby="jumlah-error">
            <p class="field-error" id="jumlah-error"></p>
        </div>

        <div class="field field-full">
            <label for="barang_id">Barang yang dipinjam *</label>
            <select id="barang_id" name="barang_id"
                    required data-nama="Barang" aria-describedby="barang_id-error">
                <option value="">Pilih barang</option>
                <?php foreach ($daftarBarang as $brg): ?>
                    <?php $selected = ((string) $brg['id'] === (string) $formData['barang_id']) ? 'selected' : ''; ?>
                    <option value="<?= (int) $brg['id'] ?>" <?= $selected ?>>
                        <?= htmlspecialchars($brg['kode_barang'] . ' - ' . $brg['nama_barang'] . ' (Tersedia: ' . $brg['stok_tersedia'] . ' unit)') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="field-error" id="barang_id-error"></p>
        </div>

        <div class="field">
            <label for="tanggal_pinjam">Tanggal pinjam *</label>
            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                   value="<?= htmlspecialchars($formData['tanggal_pinjam']) ?>"
                   required data-nama="Tanggal pinjam" aria-describedby="tanggal_pinjam-error">
            <p class="field-error" id="tanggal_pinjam-error"></p>
        </div>

        <div class="field">
            <label for="tanggal_kembali">Tanggal rencana kembali *</label>
            <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                   value="<?= htmlspecialchars($formData['tanggal_kembali']) ?>"
                   required data-nama="Tanggal rencana kembali"
                   data-tidak-sebelum="tanggal_pinjam"
                   aria-describedby="tanggal_kembali-error">
            <p class="field-error" id="tanggal_kembali-error"></p>
        </div>

        <div class="field field-full">
            <label for="status">Status peminjaman *</label>
            <select id="status" name="status" required data-nama="Status" aria-describedby="status-error">
                <?php foreach ($daftarStatus as $kodeStatus => $labelStatus): ?>
                    <option value="<?= htmlspecialchars($kodeStatus) ?>" <?= $formData['status'] === $kodeStatus ? 'selected' : '' ?>>
                        <?= htmlspecialchars($labelStatus) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="field-error" id="status-error"></p>
        </div>

        <div class="field field-full">
            <label for="keperluan">Keperluan / Keterangan</label>
            <textarea id="keperluan" name="keperluan"
                      placeholder="Keperluan peminjaman (boleh dikosongkan)"
                      data-nama="Keperluan"><?= htmlspecialchars($formData['keperluan']) ?></textarea>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <?= $isEdit ? 'Simpan perubahan' : 'Simpan peminjaman' ?>
        </button>
        <a class="btn btn-secondary" href="index.php">Batal</a>
    </div>
</form>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
