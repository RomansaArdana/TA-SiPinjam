# AI Usage Log - SIPINJAM

Dokumentasi ini mencatat penggunaan AI sebagai asisten belajar (copilot) dalam pengerjaan proyek mata kuliah Pemrograman Berbasis Web (PBW), sesuai dengan format pada **Panduan PjBL PBW Bagian I**.

---

## MILESTONE 1 — Perencanaan Proyek dan Persiapan Lingkungan Kerja

### Log 1: Perancangan Struktur Folder & Draf Fitur Awal
- **Tanggal** : 27 Oktober 2026
- **Tujuan** : Mencari referensi pembagian struktur folder yang rapi untuk PHP native dan merancang kerangka fitur inventaris.
- **Prompt** : *"Buatkan ide struktur folder yang rapi dan rancangan fitur dasar untuk aplikasi web peminjaman inventaris kampus menggunakan PHP native dan MySQL."*
- **Bagian yang dibantu** : Draf susunan folder (`assets`, `includes`, `pages`) dan kerangka awal daftar fitur untuk dimasukkan ke `README.md`.
- **Penjelasan mahasiswa** : Aplikasi dipecah ke beberapa folder agar kodenya tidak menumpuk di satu tempat. Bagian yang sering dipakai berulang seperti header, footer, dan sidebar ditaruh di folder `includes` supaya nanti tinggal di-include pakai PHP. Halaman fungsional dikelompokkan ke folder `pages` berdasarkan modulnya (auth, dashboard, barang, kategori, peminjaman).
- **Penyesuaian mahasiswa** : Saya menyaring saran fitur dari AI agar tidak terlalu luas, dan memfokuskannya pada fitur wajib di modul panduan (kelola kategori, data barang, peminjaman barang, serta akun admin). Penamaan folder juga disesuaikan dengan standar XAMPP yang saya pakai.
- **Hasil pengujian** : Struktur folder berhasil dibuat di VS Code, file index awal bisa dibuka di localhost/SiPinjam tanpa error, dan berhasil di-commit ke Git.

---

### Log 2: Audit Kelengkapan Berkas Sesuai Rubrik Milestone 1
- **Tanggal** : 29 Oktober 2026
- **Tujuan** : Mengecek apakah berkas dan persiapan Milestone 1 yang sudah saya buat sudah memenuhi semua kriteria penilaian dosen.
- **Prompt** : *"Tolong periksa proyek SiPinjam saya ini, sekarang posisinya di Milestone 1. Apakah dokumen dan rencananya sudah sesuai dengan rubrik penilaian di panduan PjBL PBW?"*
- **Bagian yang dibantu** : Pengecekan poin-poin rubrik Milestone 1 (identifikasi masalah, target pengguna, fitur, wireframe, dan jumlah commit Git).
- **Penjelasan mahasiswa** : Penilaian Milestone 1 fokus pada pemahaman masalah dan rencana antarmuka, bukan pada database atau kodingan rumit. Rubrik mengharuskan ada latar belakang masalah, target pengguna, daftar fitur, wireframe 4 halaman inti (login, dashboard, data, form), dan minimal 3 commit bermakna di Git.
- **Penyesuaian mahasiswa** : Saya mengecek kembali isi `README.md` untuk memastikan penjelasannya sudah lengkap, memastikan riwayat commit sudah lebih dari 3 kali, mencatat log AI ini, serta memastikan berkas wireframe siap ditunjukkan ke dosen penguji.
- **Hasil pengujian** : `git log` menunjukkan sudah ada 4 commit bertahap, dokumen perencanaan lengkap, dan proyek siap dilanjutkan ke tahap pembuatan tampilan statis di Milestone 2.

---

## MILESTONE 2 — Front-end dan Interaksi Dasar

### Log 3: Layout Induk, Halaman Login, Dashboard, dan Jam Real-Time (Aldeo)
- **Tanggal** : 4 November 2026
- **Tujuan** : Cara membuat jam real-time pada navbar dan menyusun struktur layout header, sidebar, serta footer.
- **Prompt** : *"Bagaimana cara membuat jam dan tanggal real-time dengan JavaScript untuk ditampilkan di navbar PHP?"*
- **Bagian yang dibantu** : Fungsi format waktu pada `assets/js/script.js` dan kerangka `includes/header.php`, `includes/sidebar.php`, `includes/footer.php`.
- **Penjelasan mahasiswa** : Waktu diambil menggunakan `new Date()` di JavaScript, diformat ke bahasa Indonesia, lalu diperbarui setiap 1 detik dengan `setInterval()` ke elemen `#currentDateTime` di navbar.
- **Penyesuaian mahasiswa** : Menyesuaikan tampilan jam dengan gaya `.jam` pada navbar dan mengintegrasikan header/sidebar ke halaman dashboard serta login.
- **Hasil pengujian** : Jam dan tanggal berjalan otomatis setiap detik di navbar tanpa perlu reload halaman.

---

### Log 4: Form Tambah Barang, Form Peminjaman, dan Validasi JavaScript (Arda)
- **Tanggal** : 5 November 2026
- **Tujuan** : Membuat form tambah barang dan form peminjaman (bagian saya di tim), serta validasi di browser supaya form tidak terkirim kalau ada kolom wajib yang kosong atau tanggal kembali lebih awal dari tanggal pinjam.
- **Prompt** : *"Bantu saya mengerjakan bagian Orang 3: form tambah barang, form peminjaman, dan validasi JavaScript. Jelaskan alurnya supaya saya paham dan bisa menjawab saat code walkthrough."*
- **Bagian yang dibantu** : Draf `pages/barang/tambah.php`, `pages/peminjaman/tambah.php`, `assets/js/validation.js`, dan `assets/css/form.css`.
- **Penjelasan mahasiswa** : Form diberi atribut `novalidate` supaya pesan error bawaan browser diganti dengan pesan error yang dibuat di JavaScript. Saat tombol simpan ditekan, event `submit` ditangkap menggunakan `addEventListener`, lalu setiap field wajib diperiksa dengan `trim()` agar input yang hanya berisi spasi tetap dianggap kosong. Jika ada yang belum benar, `event.preventDefault()` menahan pengiriman form dan memunculkan pesan peringatan merah di bawah field. Untuk tanggal peminjaman, nilai tanggal dibandingkan menggunakan objek `Date` agar tanggal rencana kembali tidak boleh mendahului tanggal pinjam.
- **Penyesuaian mahasiswa** : Mengintegrasikan komponen `includes/header.php`, `includes/sidebar.php`, dan `includes/footer.php` dari branch `m2_aldeo` ke kedua halaman form, serta menyamakan palet warna di `form.css` dengan variabel `--navy` milik tim.
- **Hasil pengujian** : Diuji pada form kosong, input berisi spasi saja, tanggal kembali sebelum tanggal pinjam, dan pengisian lengkap; pesan error muncul serta hilang secara langsung saat input diperbaiki.

---

### Log 5: Halaman Daftar Peminjaman dengan Filter Status (Arda)
- **Tanggal** : 5 November 2026
- **Tujuan** : Membuat tabel daftar peminjaman dengan data contoh dan filter status, sebagai tampilan awal sebelum terhubung ke database.
- **Prompt** : *"Buatkan halaman daftar peminjaman dengan data dummy, filter status, dan tampilan yang tetap rapi di layar HP."*
- **Bagian yang dibantu** : Draf `pages/peminjaman/index.php`, `assets/css/peminjaman.css`, dan `assets/js/peminjaman.js`.
- **Penjelasan mahasiswa** : Setiap baris `<tr>` pada tabel memiliki atribut `data-status`. Saat pilihan pada dropdown filter diubah, event `change` di JavaScript menyembunyikan baris yang statusnya tidak sesuai tanpa memuat ulang halaman, serta menampilkan pesan kosong jika tidak ada baris yang cocok. Tabel juga dibungkus dengan `overflow-x: auto` supaya tetap bisa digeser ke samping dengan rapi di layar HP.
- **Penyesuaian mahasiswa** : Menyamakan warna header tabel dengan `.table-dark-header` milik tim, menghubungkan tombol tambah barang di halaman daftar barang ke `tambah.php`, serta memperbaiki penutupan `footer.php` di halaman kategori.
- **Hasil pengujian** : Filter status berfungsi menyaring baris tabel, status tanpa data memunculkan pesan kosong, dan navigasi antar halaman daftar serta form tambah berjalan tanpa error.

---

## MILESTONE 3 — Autentikasi dan Session PHP

### Log 6: Proteksi Halaman Menggunakan Session PHP (Arda)
- **Tanggal** : 25 Desember 2026
- **Tujuan** : Membantu memahami cara memeriksa session pada halaman internal agar halaman peminjaman dan form barang hanya bisa dibuka setelah login.
- **Prompt** : *"Bagaimana cara membuat satu file pengecekan session PHP (auth guard) yang bisa di-include di banyak halaman, supaya user yang belum login otomatis diarahkan ke halaman login?"*
- **Bagian yang dibantu** : Contoh struktur pengecekan `session_status()`, `$_SESSION['user_id']`, dan fungsi helper `isLoggedIn()`, `requireLogin()`, serta `currentUser()` pada `includes/auth.php`.
- **Penjelasan mahasiswa** : Saat pengguna membuka halaman terproteksi (`pages/peminjaman/index.php`, `pages/peminjaman/tambah.php`, atau `pages/barang/tambah.php`), baris pertama file langsung memanggil `includes/auth.php`. File ini menjalankan `session_start()` secara aman lalu memeriksa apakah `$_SESSION['user_id']` tersedia. Jika tidak tersedia, aplikasi mengirim `header('Location: /TA-SiPinjam/pages/auth/login.php?pesan=belum_login')` dan langsung menghentikan eksekusi dengan `exit` agar HTML halaman tidak terkirim. Khusus di `index.php`, diset `$skipAuthCheck = true` agar hanya mengecek `isLoggedIn()` untuk mengarahkan ke dashboard atau login.
- **Penyesuaian mahasiswa** : Menyesuaikan nama variabel session (`user_id`, `username`, `nama_lengkap`, `role`) dengan kesepakatan tim, membersihkan karakter UTF-8 BOM di `index.php` agar tidak memicu error `Headers already sent`, dan merapikan komentar kode.
- **Pengujian** : Membuka `index.php`, `pages/peminjaman/index.php`, `pages/peminjaman/tambah.php`, dan `pages/barang/tambah.php` tanpa login; semuanya mengarahkan ke halaman login (`302` dengan body kosong). Setelah session admin diaktifkan, seluruh halaman tampil normal tanpa error.

*(Catatan: Log proses login/logout PHP oleh Aldeo ditambahkan setelah branch-nya dilengkapi.)*

### Log 6b: Proteksi Halaman Master Data & Perapian Dashboard (Abymael)
- **Tanggal** : 29 Desember 2026
- **Tujuan** : Memastikan penempatan proteksi session pada halaman Dashboard sudah benar dan melengkapi sisa detail tampilan Milestone 3 (M3-05 dan M3-06).
- **Prompt** : *"Cek pengerjaan pages dashboard saya untuk Milestone 3 apakah sudah sesuai dengan pembagian tugas."*
- **Bagian yang dibantu** : Review penempatan `require_once` `includes/auth.php`, saran penambahan sapaan user dengan `htmlspecialchars()`, serta referensi warna CSS `.alert-warning`.
- **Penjelasan mahasiswa** : Saya memasang `require_once __DIR__ . '/../../includes/auth.php';` di baris paling atas setelah `<?php` pada `pages/dashboard/index.php`, `pages/barang/index.php`, dan `pages/kategori/index.php` agar tidak terjadi error *Headers already sent* saat redirect ke halaman login. Untuk sapaan user di Dashboard, nama diambil dari `$_SESSION['nama_lengkap']` lalu di-escape dengan `htmlspecialchars()`.
- **Penyesuaian mahasiswa** : Saya mengganti data dummy lama di tabel *Peminjaman Terbaru* dengan data inventaris kampus yang rapi (`Budi Santoso`, `Rina Amelia`, `Dimas Pratama`, `Ahmad Fauzi`), menyesuaikan kalimat sapaan dengan deskripsi Dashboard, serta menambahkan `.alert-warning` di `assets/css/style.css` agar seragam dengan `.alert-success` dan `.navbar-user`.
- **Hasil pengujian** : Diuji langsung di `http://localhost/TA-SiPinjam/` (XAMPP Apache aktif): login berhasil, sapaan user tampil sesuai akun session, data tabel rapi, dan halaman internal otomatis mengarahkan ke login jika belum login.

---

## MILESTONE 4 — Database dan Fitur Read

### Log 7: Struktur Database MySQL, Koneksi MySQLi, dan Baca Data Peminjaman (Arda)
- **Tanggal** : 25 Desember 2026
- **Tujuan** : Membantu merancang relasi 4 tabel database MySQL (`users`, `kategori`, `barang`, `peminjaman`), koneksi MySQLi, serta cara menampilkan data peminjaman dengan `JOIN`.
- **Prompt** : *"Bagaimana cara menyusun relasi Foreign Key antara tabel kategori, barang, peminjaman, dan users di MySQL, lalu menampilkan data peminjaman beserta nama barangnya di PHP menggunakan MySQLi?"*
- **Bagian yang dibantu** : Ide struktur kolom + constraint `FOREIGN KEY` di `database/sipinjam.sql`, pola koneksi MySQLi di `config/database.example.php`, serta contoh query `SELECT ... JOIN` untuk `pages/peminjaman/index.php`.
- **Penjelasan mahasiswa** : Ketika halaman `pages/peminjaman/index.php` dibuka (setelah lolos cek session `auth.php`), PHP memuat koneksi `$conn` dari `config/database.php`. Aplikasi menjalankan query agregat (`COUNT` dan `SUM CASE WHEN`) pada tabel `peminjaman` untuk mengisi 4 kartu ringkasan status, lalu menjalankan `SELECT p.*, b.kode_barang, b.nama_barang FROM peminjaman p JOIN barang b ON p.barang_id = b.id` agar nama dan kode barang ikut tampil bersama data peminjam. Tabel `barang` terhubung ke `kategori` lewat `kategori_id`, sedangkan `peminjaman` terhubung ke `barang` lewat `barang_id` dan ke `users` lewat `user_id`.
- **Penyesuaian mahasiswa** : Membuat hash password akun demo (`admin123` dan `petugas123`) menggunakan `password_hash()` PHP, menyamakan jumlah `stok_tersedia` ke-12 barang dengan 12 data peminjaman awal, menyimpan kredensial lokal di `config/database.php` (masuk `.gitignore`), dan menghentikan service `MySQL80` agar port `3306` bisa dipakai MySQL XAMPP.
- **Pengujian** : Mengimport `database/sipinjam.sql` di phpMyAdmin berhasil tanpa error (`users` 2 baris, `kategori` 5 baris, `barang` 12 baris, `peminjaman` 12 baris), dan halaman `pages/peminjaman/index.php` berhasil menampilkan data nyata dari MySQL.

### Log 7b: Query Agregat Kategori (`LEFT JOIN` + `GROUP BY` + `COUNT`) (Abymael)
- **Tanggal** : 1 Januari 2027
- **Tujuan** : Memahami cara menghitung jumlah barang per kategori langsung dari database MySQL sekaligus tetap bisa difilter menggunakan pencarian yang aman.
- **Prompt** : *"Bagaimana menyusun query `LEFT JOIN` dengan `GROUP BY` dan `COUNT` di PHP MySQLi agar kategori tanpa barang tetap tampil, serta posisi `WHERE` untuk pencarian prepared statement?"*
- **Bagian yang dibantu** : Struktur query agregat `SELECT k.*, COUNT(b.id) AS jumlah_barang ... LEFT JOIN ... GROUP BY k.id` dan penempatan klausa `WHERE ... LIKE ?` sebelum `GROUP BY` pada `pages/kategori/index.php`.
- **Penjelasan mahasiswa** : Query memakai `LEFT JOIN` (bukan `INNER JOIN`) supaya kategori yang belum memiliki barang tetap muncul dengan nilai `0`. Fungsi `COUNT(b.id)` menghitung jumlah baris barang di tiap grup `k.id` (bukan `COUNT(*)` agar kategori kosong tidak terhitung `1`). Filter pencarian `WHERE` diletakkan sebelum `GROUP BY` dengan prepared statement (`bind_param('ss', $like, $like)`) agar aman dari SQL Injection.
- **Penyesuaian mahasiswa** : Saya memisahkan query total ringkasan (`COUNT(*)` tabel `kategori` dan `barang`) agar angka di kartu ringkasan tidak berubah saat sedang mencari kata kunci, serta menyesuaikan tampilan kolom `deskripsi` agar menampilkan `-` jika kosong.
- **Hasil pengujian** : Database `sipinjam.sql` berhasil di-import di phpMyAdmin XAMPP (setelah menghentikan service `MySQL80` di port `3306`), dan halaman `pages/kategori/index.php` menampilkan **5 kategori** dan **12 barang terdata** dengan jumlah barang yang akurat per kategori.

*(Catatan: Log migrasi login & dashboard SQL oleh Aldeo ditambahkan setelah branch-nya dilengkapi.)*

---

## MILESTONE 5 — Create dan Update Data

### Log 8: Flash Message, Validasi PHP, dan Sinkronisasi Stok pada Create/Update Peminjaman (Arda)
- **Tanggal** : 25 Desember 2026
- **Tujuan** : Membantu memahami cara membuat pesan notifikasi sekali tampil (flash message), validasi input di server PHP, dan transaksi database agar stok barang tetap sinkron saat tambah/edit peminjaman.
- **Prompt** : *"Bagaimana cara membuat flash message session setelah redirect di PHP, serta bagaimana cara memperbarui stok barang secara aman saat transaksi peminjaman ditambah atau diubah statusnya menjadi dikembalikan?"*
- **Bagian yang dibantu** : Pola helper `setFlash()` / `renderFlash()` pada `includes/flash.php` serta konsep `begin_transaction()` / `commit()` / `rollback()` untuk sinkronisasi stok di `pages/peminjaman/tambah.php`.
- **Penjelasan mahasiswa** : Pengguna memulai proses dari tombol **+ Catat peminjaman** atau tombol **Edit** (`tambah.php?edit=ID`). Request `POST` diterima oleh `pages/peminjaman/tambah.php` (setelah cek session `auth.php`, `user_id` diambil dari `$_SESSION['user_id']`). Validasi dilakukan dua lapis: di browser oleh `assets/js/validation.js` dan di server oleh PHP (kolom wajib, `jumlah >= 1`, `tanggal_kembali >= tanggal_pinjam`, dan `jumlah <= stok_tersedia`). Proses penyimpanan ke tabel `peminjaman` dan pembaruan `stok_tersedia` di tabel `barang` dibungkus `$conn->begin_transaction()` agar keduanya berhasil bersamaan atau batal bersamaan jika terjadi error. Saat tambah berstatus `dipinjam`/`terlambat`, stok dikurangi; saat mode edit, stok lama dikembalikan dulu baru stok baru disesuaikan sehingga perubahan status ke `dikembalikan` otomatis mengembalikan stok. Hasilnya, pesan disimpan lewat `setFlash()` dan pengguna diarahkan ke `index.php` untuk menampilkan notifikasi satu kali.
- **Penyesuaian mahasiswa** : Menyamakan nama input (`barang_id`, `jumlah`, `tanggal_pinjam`, `tanggal_kembali`) dan ID pesan error (`...-error`) agar cocok dengan validasi JS tim, serta menambahkan fungsi `buatKodePinjam()` otomatis (`PMJ-YYYY-NNN`).
- **Pengujian** : Diuji langsung ke database `sipinjam`: input kosong, tanggal kembali sebelum tanggal pinjam, dan pinjam melebihi stok (`10 > 4`) ditolak oleh PHP; catat pinjam 2 unit Tripod Kamera mengurangi stok `4 -> 2` dan memunculkan flash hijau yang hilang saat refresh; edit status ke `dikembalikan` mengembalikan stok `2 -> 4`.

*(Catatan: Log Create/Update data barang oleh Aldeo dan kategori oleh Abymael ditambahkan setelah branch mereka di-merge.)*

---

## MILESTONE 6 — Delete, Pagination AJAX, dan Penyempurnaan

### Log 9: Hapus Peminjaman dengan Konfirmasi dan Pagination jQuery AJAX (Arda)
- **Tanggal** : 25 Desember 2026
- **Tujuan** : Membantu memahami cara membuat proses hapus data yang aman (mengembalikan stok jika masih dipinjam) dan cara menerapkan pagination, filter status, serta pencarian tanpa reload halaman dengan jQuery AJAX.
- **Prompt** : *"Bagaimana cara membuat pagination, filter status, dan pencarian tabel menggunakan jQuery AJAX (`$.ajax`) dengan query SQL `LIMIT` dan `OFFSET` di PHP agar pindah halaman tidak me-reload seluruh halaman?"*
- **Bagian yang dibantu** : Alur request `$.ajax()` dan event delegation `$(document).on('click', '.page-btn', ...)` di `assets/js/peminjaman.js`, perhitungan `LIMIT`/`OFFSET` di `pages/peminjaman/ajax_peminjaman.php`, serta alur transaksi hapus di `pages/peminjaman/hapus.php`.
- **Penjelasan mahasiswa** :
  - **Alur Pagination & Filter AJAX:** Saat pengguna memilih dropdown filter status, mengetik di kotak pencarian (dengan jeda 300ms), atau mengklik tombol nomor halaman di `pages/peminjaman/index.php`, skrip `assets/js/peminjaman.js` mengirim request `GET` via `$.ajax()` ke `pages/peminjaman/ajax_peminjaman.php` dengan parameter `page`, `status`, dan `cari`. Setelah cek session `auth.php`, PHP menyusun kondisi `WHERE` menggunakan prepared statement (`bind_param`), menghitung total halaman dari `COUNT(*)`, mengambil 5 baris dengan `LIMIT ? OFFSET ?`, lalu mengembalikan potongan HTML tabel + tombol pagination (atau pesan data kosong jika 0 baris) ke `#peminjaman-ajax-container` tanpa reload halaman.
  - **Alur Hapus Data:** Saat tombol **Hapus** diklik, dialog konfirmasi JavaScript muncul dulu. Jika disetujui, form mengirim `POST` (`id`) ke `pages/peminjaman/hapus.php`. Setelah cek session dan validasi `id`, di dalam transaksi database PHP mengecek status transaksi: jika masih `dipinjam`/`terlambat`, `stok_tersedia` pada tabel `barang` dikembalikan dulu, lalu baris dihapus dengan `DELETE FROM peminjaman WHERE id = ?`, dan user diarahkan balik ke `index.php` dengan flash message sukses.
- **Penyesuaian mahasiswa** : Memasang proteksi `includes/auth.php` di `ajax_peminjaman.php` dan `hapus.php`, merapikan tampilan badge `terlambat` dan tombol pagination di `assets/css/peminjaman.css`, serta menambahkan flag `window.sipinjamDeleteConfirmBound` agar konfirmasi hapus tidak muncul dua kali saat digabung dengan `confirm_delete.js`.
- **Pengujian** : Diuji live ke MySQL: pindah halaman 1 -> 2 -> 3 (5 data/halaman) berjalan via XHR tanpa reload, filter `dipinjam` menampilkan 6 data (2 halaman), pencarian `Proyektor` menampilkan 2 data, pencarian `zzzzzz` menampilkan pesan data kosong, dan hapus transaksi aktif mengembalikan stok barang `3 -> 4` dengan flash message sukses.

*(Catatan: Log setup jQuery global oleh Aldeo serta Delete & Pagination AJAX daftar barang oleh Abymael ditambahkan setelah branch mereka di-merge.)*

---

## MILESTONE 7 — Pengujian, Deployment, dan Presentasi (Upcoming)
*(Akan dicatat saat proses hosting web, perapian akhir, dan persiapan demo)*

---

## Ringkasan Alur Code Walkthrough (Bagian J — Bagian Arda)

| Fitur | Tombol / Halaman Pemicu | File PHP Penerima | Validasi & Session | Tabel & Query Utama | Hasil ke Pengguna |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Proteksi Halaman (M3)** | Akses URL internal langsung | `includes/auth.php` | Cek `$_SESSION['user_id']` | - | Redirect `302` ke `login.php?pesan=belum_login` jika belum login |
| **Read & Pagination AJAX (M4 & M6)** | Dropdown filter, kotak cari, tombol halaman di `pages/peminjaman/index.php` | `pages/peminjaman/ajax_peminjaman.php` | Cek session `auth.php`, whitelist status, prepared statement `LIKE` | `peminjaman` JOIN `barang` (`COUNT(*)`, `LIMIT ? OFFSET ?`) | Tabel & tombol halaman diperbarui di `#peminjaman-ajax-container` tanpa reload, atau pesan data kosong |
| **Tambah & Edit Peminjaman (M5)** | Tombol `+ Catat peminjaman` / `Edit` -> submit form | `pages/peminjaman/tambah.php` | Validasi JS (`validation.js`) + PHP (wajib, `jumlah >= 1`, `tanggal_kembali >= tanggal_pinjam`, cek stok) + `$_SESSION['user_id']` | `begin_transaction()`: `INSERT`/`UPDATE peminjaman` + `UPDATE barang` (sinkronisasi `stok_tersedia`) | Redirect ke `index.php` + flash message sukses sekali tampil (`includes/flash.php`) |
| **Hapus Peminjaman (M6)** | Tombol `Hapus` + dialog konfirmasi | `pages/peminjaman/hapus.php` | Wajib `POST`, cek session `auth.php`, validasi `id > 0` | `begin_transaction()`: kembalikan `stok_tersedia` di `barang` (jika aktif) + `DELETE FROM peminjaman` | Redirect ke `index.php` + flash message berhasil dihapus & stok kembali |
