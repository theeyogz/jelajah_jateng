<?php
session_start();
require_once '../db_conf.php';

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => ''
];

// Cek apakah user sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    $response['message'] = 'Silakan login terlebih dahulu!';
    echo json_encode($response);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = $_SESSION['user_id'];
    $id_destinasi = isset($_POST['id_destinasi']) ? intval($_POST['id_destinasi']) : 0;
    
    if ($id_destinasi <= 0) {
        $response['message'] = 'ID destinasi tidak valid!';
        echo json_encode($response);
        exit();
    }
    
    // Cek apakah sudah di-favorite sebelumnya
    $check_sql = "SELECT id_favorite FROM favorites WHERE id_user = ? AND id_destinasi = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $id_user, $id_destinasi);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $response['message'] = 'Destinasi sudah ada di favorites!';
    } else {
        // Insert favorite baru
        $insert_sql = "INSERT INTO favorites (id_user, id_destinasi) VALUES (?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ii", $id_user, $id_destinasi);
        
        if ($insert_stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Berhasil ditambahkan ke favorites!';
        } else {
            $response['message'] = 'Gagal menambahkan ke favorites: ' . $conn->error;
        }
        
        $insert_stmt->close();
    }
    
    $check_stmt->close();
}

$conn->close();
echo json_encode($response);
?>








