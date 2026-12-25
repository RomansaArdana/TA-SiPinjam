<?php
// helper pesan notifikasi sekali tampil setelah redirect (biar hilang pas di-refresh)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// simpan pesan sementara ke session
if (!function_exists('setFlash')) {
    function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type'    => $type,
            'message' => $message,
        ];
    }
}

// tampilkan pesan lalu langsung hapus dari session
if (!function_exists('renderFlash')) {
    function renderFlash(): void
    {
        if (empty($_SESSION['flash'])) {
            return;
        }

        $flash   = $_SESSION['flash'];
        $allowed = ['success', 'danger', 'warning'];
        $type    = in_array($flash['type'] ?? '', $allowed, true) ? $flash['type'] : 'success';
        $message = $flash['message'] ?? '';

        unset($_SESSION['flash']);

        echo '<div class="flash-alert flash-' . htmlspecialchars($type) . '" role="alert">';
        echo htmlspecialchars($message);
        echo '</div>';
    }
}
