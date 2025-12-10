<?php
session_start();
require_once '../db_conf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_destinasi = intval($_POST['id_destinasi'] ?? 0);
    $rating = intval($_POST['rating'] ?? 0);
    $ulasan = trim($_POST['ulasan'] ?? '');
    $id_user = $_SESSION['user_id'];
    
    // Validasi
    if ($id_destinasi <= 0) {
        header("Location: ../detail.php?id=$id_destinasi&error=" . urlencode('Destinasi tidak valid!'));
        exit();
    } elseif ($rating < 1 || $rating > 5) {
        header("Location: ../detail.php?id=$id_destinasi&error=" . urlencode('Rating harus antara 1-5!'));
        exit();
    } elseif (empty($ulasan)) {
        header("Location: ../detail.php?id=$id_destinasi&error=" . urlencode('Ulasan tidak boleh kosong!'));
        exit();
    }
    
    // Cek apakah user sudah review destinasi ini
    $check_sql = "SELECT id_ulasan FROM ulasan WHERE id_destinasi = ? AND id_user = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $id_destinasi, $id_user);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $check_stmt->close();
        header("Location: ../detail.php?id=$id_destinasi&error=" . urlencode('Anda sudah memberikan ulasan untuk destinasi ini!'));
        exit();
    }
    $check_stmt->close();
    
    // Insert ulasan
    $sql = "INSERT INTO ulasan (id_destinasi, id_user, rating, ulasan) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiis", $id_destinasi, $id_user, $rating, $ulasan);
    
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: ../detail.php?id=$id_destinasi&success=1");
    } else {
        $stmt->close();
        header("Location: ../detail.php?id=$id_destinasi&error=" . urlencode('Gagal menambahkan ulasan!'));
    }
}

$conn->close();






