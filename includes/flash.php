<?php
/**
 * SIPINJAM - Flash Message Helper (Pola Post/Redirect/Get)
 * Menampilkan pesan sukses/error satu kali setelah redirect.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('setFlash')) {
    function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type'    => $type,
            'message' => $message,
        ];
    }
}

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
