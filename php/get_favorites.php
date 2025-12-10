<?php
session_start();
require_once '../db_conf.php';

header('Content-Type: application/json');

$response = [
    'success' => false,
    'favorites' => [],
    'message' => ''
];

// Cek apakah user sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    $response['message'] = 'Silakan login terlebih dahulu!';
    echo json_encode($response);
    exit();
}

$id_user = $_SESSION['user_id'];

// Ambil semua ID destinasi yang di-favorite oleh user
$sql = "SELECT id_destinasi FROM favorites WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

$favorites = [];
while ($row = $result->fetch_assoc()) {
    $favorites[] = intval($row['id_destinasi']);
}

$response['success'] = true;
$response['favorites'] = $favorites;

$stmt->close();
$conn->close();

echo json_encode($response);
?>








