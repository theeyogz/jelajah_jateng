<?php
session_start();
require_once '../db_conf.php';

// Response default
$response = [
    'success' => false,
    'message' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $role = trim($_POST['role'] ?? 'user');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    
    // Validasi input
    if (empty($email) || empty($password) || empty($confirm_password)) {
        $response['message'] = 'Email, password, dan konfirmasi password wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Format email tidak valid!';
    } elseif ($password !== $confirm_password) {
        $response['message'] = 'Password dan konfirmasi password tidak sama!';
    } else {
        // Cek apakah email sudah terdaftar
        $check_sql = "SELECT id_user FROM users WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $response['message'] = 'Email sudah terdaftar!';
        } else {
            // Insert user baru (password plain text, tanpa hashing)
            $insert_sql = "INSERT INTO users (role, email, password, nama_lengkap) VALUES (?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("ssss", $role, $email, $password, $nama_lengkap);
            
            if ($insert_stmt->execute()) {
                $response['success'] = true;
                $response['message'] = 'Registrasi berhasil! Silakan login.';
            } else {
                $response['message'] = 'Terjadi kesalahan: ' . $conn->error;
            }
            
            $insert_stmt->close();
        }
        
        $check_stmt->close();
    }
    
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

$conn->close();
?>



