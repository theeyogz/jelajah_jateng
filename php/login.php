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
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validasi input
    if (empty($email) || empty($password)) {
        $response['message'] = 'Email dan password wajib diisi!';
    } else {
        // Cari user berdasarkan email
        $sql = "SELECT id_user, role, email, password, nama_lengkap FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if ($password === $user['password']) {
                // Login berhasil
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['logged_in'] = true;
                
                $response['success'] = true;
                $response['message'] = 'Login berhasil!';
                
                // Redirect berdasarkan role
                if ($user['role'] === 'admin') {
                    $response['redirect'] = '/newatmin/admin-lte/dist/forms/generalht.php';
                } else {
                    $response['redirect'] = 'indexlog.php';
                }
            } else {
                $response['message'] = 'Password salah!';
            }
        } else {
            $response['message'] = 'Email tidak ditemukan!';
        }
        
        $stmt->close();
    }
    
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

$conn->close();
