<?php
// File helper untuk cek apakah user sudah login
session_start();

function is_logged_in() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php?error=' . urlencode('Silakan login terlebih dahulu!'));
        exit();
    }
}

function get_user_info() {
    if (is_logged_in()) {
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'role' => $_SESSION['role'] ?? 'user',
            'email' => $_SESSION['email'] ?? '',
            'nama_lengkap' => $_SESSION['nama_lengkap'] ?? ''
        ];
    }
    return null;
}
?>








