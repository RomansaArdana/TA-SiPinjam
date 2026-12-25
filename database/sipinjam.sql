-- ==========================================================
-- SIPINJAM - Skema Database & Data Awal (Milestone 4)
-- Pilihan Proyek 1: Sistem Peminjaman Inventaris
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `sipinjam`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `sipinjam`;

-- Hapus tabel lama jika ada (urutan aman terhadap Foreign Key)
DROP TABLE IF EXISTS `peminjaman`;
DROP TABLE IF EXISTS `barang`;
DROP TABLE IF EXISTS `kategori`;
DROP TABLE IF EXISTS `users`;

-- ==========================================================
-- 1. Tabel users (Akun Admin & Petugas Inventaris)
-- ==========================================================
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `role` ENUM('admin', 'petugas') NOT NULL DEFAULT 'admin',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- 2. Tabel kategori (Kategori Barang Inventaris)
-- ==========================================================
CREATE TABLE `kategori` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kode_kategori` VARCHAR(20) NOT NULL UNIQUE,
    `nama_kategori` VARCHAR(100) NOT NULL,
    `deskripsi` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- 3. Tabel barang (Data Inventaris Barang)
-- ==========================================================
CREATE TABLE `barang` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kode_barang` VARCHAR(20) NOT NULL UNIQUE,
    `nama_barang` VARCHAR(150) NOT NULL,
    `kategori_id` INT NOT NULL,
    `stok_total` INT NOT NULL DEFAULT 1,
    `stok_tersedia` INT NOT NULL DEFAULT 1,
    `kondisi` ENUM('Baik', 'Rusak Ringan', 'Rusak Berat') NOT NULL DEFAULT 'Baik',
    `lokasi` VARCHAR(100) NOT NULL,
    `keterangan` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_barang_kategori`
        FOREIGN KEY (`kategori_id`) REFERENCES `kategori`(`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================================
-- 4. Tabel peminjaman (Transaksi Sirkulasi Peminjaman)
-- ==========================================================
CREATE TABLE `peminjaman` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kode_pinjam` VARCHAR(30) NOT NULL UNIQUE,
    `barang_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `nama_peminjam` VARCHAR(100) NOT NULL,
    `identitas` VARCHAR(50) NOT NULL,
    `no_telp` VARCHAR(25) NULL,
    `jumlah` INT NOT NULL DEFAULT 1,
    `tanggal_pinjam` DATE NOT NULL,
    `tanggal_kembali` DATE NOT NULL,
    `keperluan` TEXT NULL,
    `status` ENUM('menunggu', 'dipinjam', 'dikembalikan', 'terlambat', 'dibatalkan') NOT NULL DEFAULT 'dipinjam',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_peminjaman_barang`
        FOREIGN KEY (`barang_id`) REFERENCES `barang`(`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT `fk_peminjaman_user`
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================================
-- DATA AWAL (SEED DATA)
-- Akun Demo:
--   admin   / admin123
--   petugas / petugas123
-- ==========================================================

INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `role`) VALUES
('admin',   '$2y$10$q6uMNmWQrSjDRv0DtE1YiOh0uSBCcAniyKHE0cu8iAa6Ix6WBabKu', 'Administrator Inventaris', 'admin'),
('petugas', '$2y$10$so1Nnslx3YhBs.WbhI4VPO0YuqXWlqLDCvMIZuBqx05947cATY4Te', 'Petugas Laboratorium',     'petugas');

INSERT INTO `kategori` (`kode_kategori`, `nama_kategori`, `deskripsi`) VALUES
('KTG001', 'Elektronik',            'Peralatan elektronik untuk kegiatan perkuliahan dan praktikum'),
('KTG002', 'Peralatan',             'Peralatan pendukung kegiatan laboratorium dan ruangan'),
('KTG003', 'Aksesoris',             'Perlengkapan tambahan komputer, kabel, dan perangkat pendukung'),
('KTG004', 'Furnitur',              'Meja lipat, kursi tambahan, dan perlengkapan ruangan'),
('KTG005', 'Perlengkapan Kegiatan', 'Peralatan dokumentasi dan pendukung acara organisasi');

INSERT INTO `barang` (`kode_barang`, `nama_barang`, `kategori_id`, `stok_total`, `stok_tersedia`, `kondisi`, `lokasi`, `keterangan`) VALUES
('BRG001', 'Laptop ASUS VivoBook 14',     1, 6, 4, 'Baik',         'Laboratorium 1',   'RAM 8GB, SSD 512GB, lengkap dengan charger'),
('BRG002', 'Proyektor Epson EB-X500',     1, 4, 3, 'Baik',         'Laboratorium 2',   'Resolusi XGA 3600 Lumens, tas + remote'),
('BRG003', 'Kabel HDMI 5 Meter',          3, 10, 8, 'Baik',        'Gudang Inventaris', 'Kabel HDMI 2.0 braided'),
('BRG004', 'Keyboard Logitech K120',      3, 5, 5, 'Rusak Ringan', 'Laboratorium 1',   '1 unit tombol spasi agak keras'),
('BRG005', 'Mouse Wireless Logitech M185',3, 10, 10, 'Baik',       'Laboratorium 3',   'Termasuk receiver USB dan baterai AA'),
('BRG006', 'Kamera DSLR Canon EOS 200D',  5, 3, 2, 'Baik',         'Ruang Multimedia', 'Lensa kit 18-55mm, tas kamera, SD card 32GB'),
('BRG007', 'Tripod Kamera Takara ECO',    5, 4, 4, 'Baik',         'Ruang Multimedia', 'Tinggi maksimal 160 cm'),
('BRG008', 'Speaker Portable JBL Party',  1, 2, 1, 'Baik',         'Aula Kampus',      'Lengkap dengan 2 mikrofon wireless'),
('BRG009', 'Mikrofon Wireless Shure',     5, 6, 5, 'Baik',         'Aula Kampus',      'Receiver dual channel + baterai'),
('BRG010', 'Kabel Roll Listrik 15 Meter', 2, 8, 7, 'Baik',         'Gudang Inventaris', '4 lubang stop kontak dengan saklar'),
('BRG011', 'Meja Lipat Serbaguna',        4, 10, 10, 'Baik',       'Gudang Inventaris', 'Ukuran 120 x 60 cm, rangka besi'),
('BRG012', 'Switch Hub TP-Link 8 Port',   2, 4, 4, 'Baik',         'Laboratorium 2',   'Gigabit Ethernet 8 port + adaptor');

INSERT INTO `peminjaman` (`kode_pinjam`, `barang_id`, `user_id`, `nama_peminjam`, `identitas`, `no_telp`, `jumlah`, `tanggal_pinjam`, `tanggal_kembali`, `keperluan`, `status`) VALUES
('PMJ-2026-001', 2, 1, 'Budi Santoso',    '240101001', '081234567801', 1, '2026-11-01', '2026-11-03', 'Presentasi seminar mata kuliah',        'dikembalikan'),
('PMJ-2026-002', 1, 1, 'Rina Amelia',     '240101002', '081234567802', 1, '2026-11-02', '2026-11-05', 'Praktikum pemrograman web',             'dipinjam'),
('PMJ-2026-003', 3, 2, 'Ahmad Fauzi',     '240101003', '081234567803', 2, '2026-11-02', '2026-11-04', 'Koneksi layar kegiatan himpunan',       'dipinjam'),
('PMJ-2026-004', 6, 1, 'Dewi Lestari',    '240101004', '081234567804', 1, '2026-11-03', '2026-11-04', 'Dokumentasi acara workshop kampus',     'terlambat'),
('PMJ-2026-005', 8, 1, 'Fajar Nugroho',   '240101005', '081234567805', 1, '2026-11-03', '2026-11-06', 'Rapat terbuka organisasi mahasiswa',    'dipinjam'),
('PMJ-2026-006', 2, 2, 'Siti Rahmawati',  '240101006', '081234567806', 1, '2026-11-04', '2026-11-07', 'Sidang proposal tugas kelompok',        'dipinjam'),
('PMJ-2026-007', 5, 2, 'Dimas Pratama',   '240101007', '081234567807', 1, '2026-11-04', '2026-11-05', 'Ujian praktik laboratorium 3',          'dikembalikan'),
('PMJ-2026-008', 9, 1, 'Nadia Putri',     '240101008', '081234567808', 1, '2026-11-05', '2026-11-06', 'MC kegiatan kuliah tamu',               'terlambat'),
('PMJ-2026-009', 10, 1, 'Rizky Ramadhan', '240101009', '081234567809', 1, '2026-11-05', '2026-11-08', 'Stan pameran karya mahasiswa',          'dipinjam'),
('PMJ-2026-010', 1, 2, 'Intan Permata',   '240101010', '081234567810', 1, '2026-11-06', '2026-11-09', 'Demo proyek pemrograman berbasis web',  'dipinjam'),
('PMJ-2026-011', 7, 1, 'Hendra Wijaya',   '240101011', '081234567811', 1, '2026-11-06', '2026-11-07', 'Pengambilan video profil prodi',        'menunggu'),
('PMJ-2026-012', 12, 2, 'Laila Kartika',  '240101012', '081234567812', 1, '2026-11-07', '2026-11-08', 'Simulasi jaringan lokal kelas B',       'dibatalkan');
