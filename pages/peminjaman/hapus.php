<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/flash.php';

// Hapus data hanya diizinkan melalui method POST agar aman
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

$conn->begin_transaction();

try {
    // Ambil data transaksi terlebih dahulu untuk mengecek status & stok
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

    // Jika transaksi masih dipinjam/terlambat, kembalikan stok tersedia ke tabel barang
    if (in_array($transaksi['status'], ['dipinjam', 'terlambat'], true)) {
        $jumlah   = (int) $transaksi['jumlah'];
        $barangId = (int) $transaksi['barang_id'];

        $stmtStok = $conn->prepare(
            'UPDATE barang SET stok_tersedia = LEAST(stok_total, stok_tersedia + ?) WHERE id = ?'
        );
        $stmtStok->bind_param('ii', $jumlah, $barangId);
        $stmtStok->execute();
    }

    // Hapus baris transaksi peminjaman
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
