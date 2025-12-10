<?php

// Konfigurasi Database
define('DB_HOST', 'localhost');        // Host database (biasanya localhost)
define('DB_USER', 'root');             // Username database (default XAMPP: root)
define('DB_PASS', '');                 // Password database (default XAMPP: kosong)
define('DB_NAME', 'jelajah_jateng');   // Nama database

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

function close_connection($conn) {
    $conn->close();
}
?>
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "jelajah_jateng";  // ⬅️ INI YANG NENTUIN MASUK KE DATABASE MANA

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>