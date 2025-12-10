<?php
session_start();
require_once 'db_conf.php';

if (!isset($_SESSION['user_id'])) {
    die("Anda harus login.");
}

$user_id = $_SESSION['user_id'];
$destinasi = $_POST['destinasi'];
$alamat = $_POST['alamat'];
$tanggal = $_POST['tanggal'];
$kategori = $_POST['kategori'];
$harga = $_POST['harga'];
$message = $_POST['message'];

$sql = "INSERT INTO wishlist (user_id, destinasi, alamat, tanggal, kategori, harga, message)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("issssss", $user_id, $destinasi, $alamat, $tanggal, $kategori, $harga, $message);

if ($stmt->execute()) {
    header("Location: blog.php?success=1");
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
