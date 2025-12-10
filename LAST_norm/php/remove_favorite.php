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
    
    // Hapus favorite
    $delete_sql = "DELETE FROM favorites WHERE id_user = ? AND id_destinasi = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("ii", $id_user, $id_destinasi);
    
    if ($delete_stmt->execute()) {
        if ($delete_stmt->affected_rows > 0) {
            $response['success'] = true;
            $response['message'] = 'Berhasil dihapus dari favorites!';
        } else {
            $response['message'] = 'Destinasi tidak ada di favorites!';
        }
    } else {
        $response['message'] = 'Gagal menghapus dari favorites: ' . $conn->error;
    }
    
    $delete_stmt->close();
}

$conn->close();
echo json_encode($response);
?>








