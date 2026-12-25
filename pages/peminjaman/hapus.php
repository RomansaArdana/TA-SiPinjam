<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/flash.php';

// hapus data wajib lewat post biar gak kepencet dari url
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    setFlash('danger', 'ID peminjaman tidak valid.');
    header('Location: index.php');
    exit;
}

// pakai transaksi biar balikin stok dan hapus data jalan barengan
$conn->begin_transaction();

try {
    // cek dulu data transaksi yang mau dihapus
    $stmtCek = $conn->prepare('SELECT kode_pinjam, barang_id, jumlah, status FROM peminjaman WHERE id = ? LIMIT 1');
    $stmtCek->bind_param('i', $id);
    $stmtCek->execute();
    $transaksi = $stmtCek->get_result()->fetch_assoc();

    if (!$transaksi) {
        $conn->rollback();
        setFlash('danger', 'Data peminjaman tidak ditemukan.');
        header('Location: index.php');
        exit;
    }

    // kalau statusnya masih dipinjam/terlambat, stok barang dibalikin dulu
    if (in_array($transaksi['status'], ['dipinjam', 'terlambat'], true)) {
        $jumlah   = (int) $transaksi['jumlah'];
        $barangId = (int) $transaksi['barang_id'];

        $stmtStok = $conn->prepare(
            'UPDATE barang SET stok_tersedia = LEAST(stok_total, stok_tersedia + ?) WHERE id = ?'
        );
        $stmtStok->bind_param('ii', $jumlah, $barangId);
        $stmtStok->execute();
    }

    // hapus transaksi dari tabel peminjaman
    $stmtHapus = $conn->prepare('DELETE FROM peminjaman WHERE id = ?');
    $stmtHapus->bind_param('i', $id);
    $stmtHapus->execute();

    $conn->commit();
    setFlash('success', 'Data peminjaman (' . $transaksi['kode_pinjam'] . ') berhasil dihapus.');
} catch (Throwable $e) {
    $conn->rollback();
    setFlash('danger', 'Gagal menghapus data peminjaman: ' . $e->getMessage());
}

header('Location: index.php');
exit;
