/* Pagination, filter status, dan pencarian peminjaman berbasis jQuery AJAX.
   Perpindahan halaman tidak memuat ulang seluruh halaman web. */

$(document).ready(function () {
    var $wadah = $('#peminjaman-ajax-container');
    var $filterStatus = $('#filter-status');
    var $inputCari = $('#cari-peminjaman');
    var $tombolReset = $('#btn-reset-filter');
    var timerKetik = null;

    if ($wadah.length === 0) {
        return;
    }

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

    // Saat dropdown filter status diubah, kembali ke halaman 1
    $filterStatus.on('change', function () {
        muatDataPeminjaman(1);
    });

    // Pencarian instan dengan jeda singkat (debounce 300ms) agar query tidak berlebihan
    $inputCari.on('input', function () {
        clearTimeout(timerKetik);
        timerKetik = setTimeout(function () {
            muatDataPeminjaman(1);
        }, 300);
    });

    // Tombol reset mengembalikan filter ke awal
    $tombolReset.on('click', function () {
        $filterStatus.val('semua');
        $inputCari.val('');
        muatDataPeminjaman(1);
    });

    // Event delegation untuk tombol pagination yang dimuat ulang lewat AJAX
    $(document).on('click', '.page-btn', function (e) {
        e.preventDefault();
        if ($(this).is(':disabled')) {
            return;
        }
        var halamanTujuan = parseInt($(this).data('page'), 10) || 1;
        muatDataPeminjaman(halamanTujuan);
    });

    // Konfirmasi sebelum menghapus data (dilindungi flag agar tidak ganda jika confirm_delete.js aktif)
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
