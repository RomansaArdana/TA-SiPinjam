<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/flash.php';

$daftarKondisi = ['Baik', 'Rusak Ringan', 'Rusak Berat'];

// Ambil daftar kategori dari database untuk dropdown
$daftarKategori = [];
$queryKategori  = $conn->query('SELECT id, kode_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC');
if ($queryKategori) {
    while ($row = $queryKategori->fetch_assoc()) {
        $daftarKategori[] = $row;
    }
}

// Cek apakah form sedang dalam mode edit (?edit=ID)
$idEdit   = (int) ($_GET['edit'] ?? $_POST['id_edit'] ?? 0);
$dataLama = null;

if ($idEdit > 0) {
    $stmtEdit = $conn->prepare('SELECT * FROM barang WHERE id = ? LIMIT 1');
    if ($stmtEdit) {
        $stmtEdit->bind_param('i', $idEdit);
        $stmtEdit->execute();
        $dataLama = $stmtEdit->get_result()->fetch_assoc();
        $stmtEdit->close();
    }

    if (!$dataLama) {
        setFlash('danger', 'Data barang tidak ditemukan.');
        header('Location: index.php');
        exit;
    }
}

$isEdit = $dataLama !== null;
$errors = [];

// Nilai awal form (dari database jika edit, kosong jika tambah)
$formData = [
    'kode_barang' => $dataLama['kode_barang'] ?? '',
    'nama_barang' => $dataLama['nama_barang'] ?? '',
    'kategori_id' => (string) ($dataLama['kategori_id'] ?? ''),
    'stok_total'  => (string) ($dataLama['stok_total'] ?? '1'),
    'kondisi'     => $dataLama['kondisi'] ?? 'Baik',
    'lokasi'      => $dataLama['lokasi'] ?? '',
    'keterangan'  => $dataLama['keterangan'] ?? '',
];

// Proses simpan (Create) atau ubah (Update) saat form dikirim via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['kode_barang'] = trim($_POST['kode_barang'] ?? '');
    $formData['nama_barang'] = trim($_POST['nama_barang'] ?? '');
    $formData['kategori_id'] = trim($_POST['kategori_id'] ?? '');
    $formData['stok_total']  = trim($_POST['stok_total'] ?? '');
    $formData['kondisi']     = trim($_POST['kondisi'] ?? '');
    $formData['lokasi']      = trim($_POST['lokasi'] ?? '');
    $formData['keterangan']  = trim($_POST['keterangan'] ?? '');

    $kategoriId = (int) $formData['kategori_id'];
    $stokValid  = filter_var($formData['stok_total'], FILTER_VALIDATE_INT);
    $stokTotal  = $stokValid !== false ? (int) $stokValid : -1;

    // 1. Validasi sisi server (PHP) — wajib meskipun JS dimatikan
    if ($formData['kode_barang'] === '') {
        $errors[] = 'Kode barang wajib diisi.';
    }
    if ($formData['nama_barang'] === '') {
        $errors[] = 'Nama barang wajib diisi.';
    }
    if ($kategoriId <= 0) {
        $errors[] = 'Kategori barang wajib dipilih.';
    } else {
        $stmtKat = $conn->prepare('SELECT id FROM kategori WHERE id = ? LIMIT 1');
        $stmtKat->bind_param('i', $kategoriId);
        $stmtKat->execute();
        if ($stmtKat->get_result()->num_rows === 0) {
            $errors[] = 'Kategori yang dipilih tidak valid.';
        }
        $stmtKat->close();
    }
    if ($stokValid === false || $stokTotal < 0) {
        $errors[] = 'Stok total harus berupa angka bulat minimal 0.';
    }
    if (!in_array($formData['kondisi'], $daftarKondisi, true)) {
        $errors[] = 'Kondisi barang tidak valid.';
    }
    if ($formData['lokasi'] === '') {
        $errors[] = 'Lokasi penyimpanan wajib diisi.';
    }

    // 2. Cek duplikat kode_barang
    if ($formData['kode_barang'] !== '') {
        if ($isEdit) {
            $stmtCek = $conn->prepare('SELECT id FROM barang WHERE kode_barang = ? AND id != ? LIMIT 1');
            $stmtCek->bind_param('si', $formData['kode_barang'], $idEdit);
        } else {
            $stmtCek = $conn->prepare('SELECT id FROM barang WHERE kode_barang = ? LIMIT 1');
            $stmtCek->bind_param('s', $formData['kode_barang']);
        }
        $stmtCek->execute();
        if ($stmtCek->get_result()->num_rows > 0) {
            $errors[] = 'Kode barang "' . $formData['kode_barang'] . '" sudah digunakan. Gunakan kode lain.';
        }
        $stmtCek->close();
    }

    // 3. Validasi stok saat mode edit (jangan lebih kecil dari unit yang sedang dipinjam)
    $stokTersediaBaru = $stokTotal;
    if ($isEdit && empty($errors)) {
        $stokTotalLama    = (int) $dataLama['stok_total'];
        $stokTersediaLama = (int) $dataLama['stok_tersedia'];
        $sedangDipinjam   = max(0, $stokTotalLama - $stokTersediaLama);

        if ($stokTotal < $sedangDipinjam) {
            $errors[] = 'Stok total tidak boleh kurang dari jumlah unit yang sedang dipinjam (' . $sedangDipinjam . ' unit).';
        } else {
            $stokTersediaBaru = $stokTotal - $sedangDipinjam;
        }
    }

    // 4. Simpan ke database jika lolos semua validasi
    if (empty($errors)) {
        if ($isEdit) {
            $stmt = $conn->prepare(
                'UPDATE barang
                 SET kode_barang = ?, nama_barang = ?, kategori_id = ?, stok_total = ?, stok_tersedia = ?, kondisi = ?, lokasi = ?, keterangan = ?
                 WHERE id = ?'
            );
            $stmt->bind_param(
                'ssiiisssi',
                $formData['kode_barang'],
                $formData['nama_barang'],
                $kategoriId,
                $stokTotal,
                $stokTersediaBaru,
                $formData['kondisi'],
                $formData['lokasi'],
                $formData['keterangan'],
                $idEdit
            );
            $ok    = $stmt->execute();
            $pesan = 'Data barang berhasil diperbarui.';
            $stmt->close();
        } else {
            $stmt = $conn->prepare(
                'INSERT INTO barang (kode_barang, nama_barang, kategori_id, stok_total, stok_tersedia, kondisi, lokasi, keterangan)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param(
                'ssiiisss',
                $formData['kode_barang'],
                $formData['nama_barang'],
                $kategoriId,
                $stokTotal,
                $stokTotal,
                $formData['kondisi'],
                $formData['lokasi'],
                $formData['keterangan']
            );
            $ok    = $stmt->execute();
            $pesan = 'Data barang baru berhasil ditambahkan.';
            $stmt->close();
        }

        if ($ok) {
            setFlash('success', $pesan);
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data barang ke database.';
        }
    }
}

$pageTitle  = $isEdit ? 'Edit Barang' : 'Tambah Barang';
$activeMenu = 'barang';

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>
<link rel="stylesheet" href="../../assets/css/form.css">
<link rel="stylesheet" href="../../assets/css/peminjaman.css">
<script src="../../assets/js/validation.js" defer></script>

<a class="back-link" href="index.php">Kembali ke daftar barang</a>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= $isEdit ? 'Edit barang' : 'Tambah barang' ?></h1>
        <p class="page-intro">
            <?= $isEdit
                ? 'Ubah informasi barang inventaris. Kolom bertanda * wajib diisi.'
                : 'Isi data barang inventaris baru. Kolom bertanda * wajib diisi.' ?>
        </p>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="flash-alert flash-danger" role="alert">
        <strong>Periksa kembali isian Anda:</strong>
        <ul style="margin: 6px 0 0 18px;">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="form" action="<?= $isEdit ? 'tambah.php?edit=' . (int) $idEdit : 'tambah.php' ?>" method="post" novalidate data-validate>
    <?php if ($isEdit): ?>
        <input type="hidden" name="id_edit" value="<?= (int) $idEdit ?>">
    <?php endif; ?>

    <p class="form-summary" id="form-summary" role="alert" hidden></p>

    <div class="form-grid">
        <div class="field">
            <label for="kode_barang">Kode barang *</label>
            <input type="text" id="kode_barang" name="kode_barang"
                   placeholder="Contoh: BRG013" autocomplete="off"
                   value="<?= htmlspecialchars($formData['kode_barang']) ?>"
                   required data-nama="Kode barang" aria-describedby="kode_barang-error">
            <p class="field-error" id="kode_barang-error"></p>
        </div>

        <div class="field">
            <label for="nama_barang">Nama barang *</label>
            <input type="text" id="nama_barang" name="nama_barang"
                   placeholder="Contoh: Proyektor Epson" autocomplete="off"
                   value="<?= htmlspecialchars($formData['nama_barang']) ?>"
                   required data-nama="Nama barang" aria-describedby="nama_barang-error">
            <p class="field-error" id="nama_barang-error"></p>
        </div>

        <div class="field">
            <label for="kategori_id">Kategori *</label>
            <select id="kategori_id" name="kategori_id"
                    required data-nama="Kategori" aria-describedby="kategori_id-error">
                <option value="">Pilih kategori</option>
                <?php foreach ($daftarKategori as $kat): ?>
                    <option value="<?= (int) $kat['id'] ?>"
                        <?= $formData['kategori_id'] === (string) $kat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($kat['kode_kategori'] . ' - ' . $kat['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="field-error" id="kategori_id-error"></p>
        </div>

        <div class="field">
            <label for="stok_total">Stok total *</label>
            <input type="number" id="stok_total" name="stok_total"
                   min="0" step="1" placeholder="Contoh: 5"
                   value="<?= htmlspecialchars($formData['stok_total']) ?>"
                   required data-nama="Stok total" aria-describedby="stok_total-error">
            <p class="field-error" id="stok_total-error"></p>
        </div>

        <div class="field">
            <label for="lokasi">Lokasi penyimpanan *</label>
            <input type="text" id="lokasi" name="lokasi"
                   placeholder="Contoh: Laboratorium 1" autocomplete="off"
                   value="<?= htmlspecialchars($formData['lokasi']) ?>"
                   required data-nama="Lokasi penyimpanan" aria-describedby="lokasi-error">
            <p class="field-error" id="lokasi-error"></p>
        </div>

        <div class="field">
            <fieldset aria-describedby="kondisi-error">
                <legend>Kondisi *</legend>
                <div class="choice-row">
                    <?php foreach ($daftarKondisi as $idx => $kondisi): ?>
                        <?php $radioId = 'kondisi-' . $idx; ?>
                        <label class="choice" for="<?= $radioId ?>">
                            <input type="radio" id="<?= $radioId ?>" name="kondisi"
                                   value="<?= htmlspecialchars($kondisi) ?>"
                                   <?= $formData['kondisi'] === $kondisi ? 'checked' : '' ?>
                                   required data-nama="Kondisi">
                            <?= htmlspecialchars($kondisi) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <p class="field-error" id="kondisi-error"></p>
        </div>

        <div class="field" style="grid-column: 1 / -1;">
            <label for="keterangan">Keterangan (opsional)</label>
            <textarea id="keterangan" name="keterangan" rows="3"
                      placeholder="Catatan tambahan spesifikasi atau kondisi barang..."
                      aria-describedby="keterangan-error"><?= htmlspecialchars($formData['keterangan']) ?></textarea>
            <p class="field-error" id="keterangan-error"></p>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <?= $isEdit ? 'Simpan perubahan' : 'Simpan barang' ?>
        </button>
        <a class="btn btn-secondary" href="index.php">Batal</a>
    </div>
</form>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
