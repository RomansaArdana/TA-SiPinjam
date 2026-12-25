// script jquery ajax untuk pagination, filter status, dan cari data peminjaman tanpa reload

$(document).ready(function () {
    var $wadah = $('#peminjaman-ajax-container');
    var $filterStatus = $('#filter-status');
    var $inputCari = $('#cari-peminjaman');
    var $tombolReset = $('#btn-reset-filter');
    var timerKetik = null;

    if ($wadah.length === 0) {
        return;
    }

    // panggil ajax_peminjaman.php lalu ganti isi tabel tanpa reload halaman
    function muatDataPeminjaman(halaman) {
        var status = $filterStatus.val() || 'semua';
        var cari = $.trim($inputCari.val() || '');

        $wadah.addClass('ajax-loading');

        $.ajax({
            url: 'ajax_peminjaman.php',
            type: 'GET',
            data: {
                page: halaman,
                status: status,
                cari: cari
            },
            success: function (htmlHasil) {
                $wadah.html(htmlHasil);
            },
            error: function () {
                $wadah.html(
                    '<div class="flash-alert flash-danger" role="alert">' +
                    'Gagal memuat data peminjaman. Silakan muat ulang halaman.' +
                    '</div>'
                );
            },
            complete: function () {
                $wadah.removeClass('ajax-loading');
            }
        });
    }

    // kalau filter status ganti, balik ke halaman 1
    $filterStatus.on('change', function () {
        muatDataPeminjaman(1);
    });

    // tunggu 300ms pas ngetik biar gak kirim request tiap 1 huruf
    $inputCari.on('input', function () {
        clearTimeout(timerKetik);
        timerKetik = setTimeout(function () {
            muatDataPeminjaman(1);
        }, 300);
    });

    // reset filter dan pencarian ke awal
    $tombolReset.on('click', function () {
        $filterStatus.val('semua');
        $inputCari.val('');
        muatDataPeminjaman(1);
    });

    // tangkap klik tombol nomor halaman yang dimuat lewat ajax
    $(document).on('click', '.page-btn', function (e) {
        e.preventDefault();
        if ($(this).is(':disabled')) {
            return;
        }
        var halamanTujuan = parseInt($(this).data('page'), 10) || 1;
        muatDataPeminjaman(halamanTujuan);
    });

    // munculin konfirmasi sebelum hapus data (pakai flag biar gak dobel)
    if (!window.sipinjamDeleteConfirmBound) {
        window.sipinjamDeleteConfirmBound = true;
        $(document).on('submit', '.form-hapus', function (e) {
            var nama = $(this).data('nama') || 'data ini';
            var yakin = window.confirm('Yakin ingin menghapus peminjaman "' + nama + '"? Tindakan ini tidak dapat dibatalkan.');
            if (!yakin) {
                e.preventDefault();
            }
        });
    }
});
