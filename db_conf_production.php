<?php

define('DB_HOST', 'sql104.infinityfree.com');
define('DB_USER', 'if0_40650985');
define('DB_PASS', 'Yogaainur776776');
define('DB_NAME', 'if0_40650985_jelajah_jateng');

// Membuat koneksi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

function escape_string($conn, $string) {
    return $conn->real_escape_string($string);
}

?>
