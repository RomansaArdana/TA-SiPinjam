# SIPINJAM - Sistem Peminjaman Inventaris

Aplikasi web sederhana untuk mengelola data barang inventaris, kategori barang, dan pencatatan sirkulasi peminjaman serta pengembalian barang secara terstruktur.

---

## Anggota Kelompok

| No | Nama | Peran Utama |
| --- | --- | --- |
| 1 | Romansa Ardana Putra | Auth guard, skema dan koneksi database, modul transaksi peminjaman (CRUD dan pagination AJAX), integrasi Git, deployment |
| 2 | Aldeo | Layout induk, login dan logout PHP, dashboard dinamis, CRUD data barang, validasi dan konfirmasi hapus, pengujian |
| 3 | Abymael | Proteksi halaman master data, daftar dan CRUD kategori, read dan delete barang, pagination AJAX daftar barang, dokumentasi |

---

## Deskripsi Singkat Aplikasi

SIPINJAM (Sistem Peminjaman Inventaris) dirancang untuk membantu organisasi, laboratorium kampus, dan instansi dalam menggantikan pencatatan peminjaman inventaris manual.

Pengguna utama aplikasi adalah admin atau petugas inventaris. Peminjam tidak perlu membuat akun karena data peminjam dicatat langsung oleh petugas saat transaksi peminjaman berlangsung. Sistem secara otomatis memantau ketersediaan stok barang saat dipinjam maupun saat dikembalikan.

---

## Fitur Utama

1. **Autentikasi dan Session PHP**
   - Login, logout, dan penyimpanan sesi pengguna menggunakan PHP session.
   - Proteksi halaman internal (`includes/auth.php`) agar halaman data hanya dapat diakses setelah login.
2. **Dashboard Ringkasan**
   - Menampilkan ringkasan total barang, barang tersedia, barang sedang dipinjam, total peminjaman, kondisi barang, dan daftar peminjaman terbaru.
   - Menampilkan tanggal dan waktu secara real-time menggunakan JavaScript.
3. **Kelola Kategori Barang**
   - Menampilkan daftar kategori beserta jumlah barang per kategori, tambah kategori, edit kategori, pencarian, dan hapus kategori dengan konfirmasi.
4. **Kelola Data Barang**
   - Menampilkan daftar barang inventaris, tambah dan edit data barang, pencarian berdasarkan nama atau kode barang, pagination berbasis jQuery AJAX tanpa reload halaman, serta hapus data dengan konfirmasi.
5. **Kelola Transaksi Peminjaman**
   - Mencatat peminjaman baru dan mengubah data atau status peminjaman (`menunggu`, `dipinjam`, `dikembalikan`, `terlambat`, `dibatalkan`).
   - Sinkronisasi `stok_tersedia` otomatis pada tabel `barang` saat barang dipinjam, dikembalikan, dibatalkan, atau dihapus.
   - Filter status, pencarian, dan pagination menggunakan jQuery AJAX tanpa reload halaman.
6. **Validasi Input dan Notifikasi**
   - Validasi form dilakukan di sisi browser (JavaScript) dan di sisi server (PHP).
   - Pesan sukses atau gagal ditampilkan menggunakan flash message (`includes/flash.php`).

---

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
| --- | --- |
| HTML5 | Struktur halaman web semantik |
| CSS3 | Penataan tampilan dan layout responsif desktop serta mobile |
| JavaScript | Penampil tanggal/waktu real-time, validasi form di browser, konfirmasi hapus |
| jQuery (AJAX) | Pagination, filter status, dan pencarian data tanpa memuat ulang halaman |
| PHP Native | Logika aplikasi, autentikasi session, dan operasi CRUD |
| MySQL / MariaDB | Penyimpanan data relasional |
| Git dan GitHub | Pengelolaan versi dan kolaborasi tim |

---

## Cara Instalasi Lokal (XAMPP)

1. Pastikan **XAMPP** (PHP 8.x dan MySQL/MariaDB) sudah terpasang di komputer.
2. Clone repository ke dalam folder `htdocs` XAMPP:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/RomansaArdana/TA-SiPinjam.git
   ```
3. Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.
4. Buat dan isi database dengan cara:
   - Buka `http://localhost/phpmyadmin`.
   - Pilih menu **Import**, unggah file `database/sipinjam.sql`, lalu klik **Import**.
5. Siapkan file koneksi database lokal:
   - Salin file `config/database.example.php` menjadi `config/database.php`.
   - Sesuaikan nilai `$dbHost`, `$dbUser`, `$dbPass`, `$dbName`, dan `$dbPort` dengan pengaturan MySQL lokal (default XAMPP: `localhost`, `root`, password kosong, `sipinjam`, port `3306`).
6. Buka aplikasi di browser melalui alamat:
   ```
   http://localhost/TA-SiPinjam/
   ```

---

## Struktur Database dan File SQL

Skema tabel beserta data awal tersedia pada file: `database/sipinjam.sql` (nama database: `sipinjam`).

| Tabel | Primary Key | Foreign Key | Kolom Utama |
| --- | --- | --- | --- |
| `users` | `id` | - | `username` (UNIQUE), `password` (hash bcrypt), `nama_lengkap`, `role` (`admin` / `petugas`), `created_at` |
| `kategori` | `id` | - | `kode_kategori` (UNIQUE), `nama_kategori`, `deskripsi`, `created_at` |
| `barang` | `id` | `kategori_id` merujuk ke `kategori.id` | `kode_barang` (UNIQUE), `nama_barang`, `stok_total`, `stok_tersedia`, `kondisi` (`Baik` / `Rusak Ringan` / `Rusak Berat`), `lokasi`, `keterangan`, `created_at` |
| `peminjaman` | `id` | `barang_id` merujuk ke `barang.id`, `user_id` merujuk ke `users.id` | `kode_pinjam` (UNIQUE), `nama_peminjam`, `identitas`, `no_telp`, `jumlah`, `tanggal_pinjam`, `tanggal_kembali`, `keperluan`, `status` (`menunggu` / `dipinjam` / `dikembalikan` / `terlambat` / `dibatalkan`), `created_at` |

### Relasi Antar Tabel

- Satu `kategori` dapat memiliki banyak `barang` (one-to-many melalui `barang.kategori_id`).
- Satu `barang` dapat tercatat pada banyak transaksi `peminjaman` (one-to-many melalui `peminjaman.barang_id`).
- Satu `users` (admin atau petugas) dapat mencatat banyak transaksi `peminjaman` (one-to-many melalui `peminjaman.user_id`).

---

## Struktur Folder Proyek

```text
TA-SiPinjam/
├── assets/
│   ├── css/                  # File stylesheet (style, responsive, form, peminjaman)
│   ├── img/                  # Aset gambar
│   └── js/                   # Script jam real-time, validasi, login, dan AJAX
├── config/
│   ├── database.example.php  # Template konfigurasi koneksi database
│   └── database.php          # Koneksi database lokal (diabaikan oleh .gitignore)
├── database/
│   └── sipinjam.sql          # File SQL struktur tabel dan data awal
├── includes/
│   ├── auth.php              # Pengecekan session dan proteksi halaman
│   ├── flash.php             # Helper pesan notifikasi sekali tampil
│   ├── footer.php            # Footer dan pemanggilan script global
│   ├── header.php            # Tag head dan navbar
│   └── sidebar.php           # Navigasi menu samping
├── pages/
│   ├── auth/                 # Halaman login dan logout
│   ├── barang/               # Daftar barang, tambah/edit, hapus, dan AJAX
│   ├── dashboard/            # Halaman ringkasan inventaris
│   ├── kategori/             # Daftar kategori, tambah/edit, dan hapus
│   └── peminjaman/           # Daftar peminjaman, tambah/edit, hapus, dan AJAX
├── AI_USAGE_LOG.md           # Dokumentasi penggunaan AI per milestone
├── README.md                 # Dokumentasi utama proyek
└── index.php                 # Halaman awal (redirect sesuai status login)
```

---

## Akun Demo

Akun berikut sudah tersedia secara otomatis setelah mengimport `database/sipinjam.sql`:

| Role | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `admin123` |
| Petugas | `petugas` | `petugas123` |

---

## Tautan Aplikasi Hasil Hosting

- **Live Demo:** *(Akan diisi setelah proses deployment hosting pada Milestone 7 selesai)*

---

## Tautan Repository

- **GitHub:** https://github.com/RomansaArdana/TA-SiPinjam
