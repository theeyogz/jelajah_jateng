<?php
session_start();
require_once 'db_conf.php';

$error = '';
$success = '';

// Proses register saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validasi input
    if (empty($nama_lengkap) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak sama!';
    } elseif (strlen($password) < 4) {
        $error = 'Password minimal 4 karakter!';
    } else {
        // Cek apakah email sudah terdaftar
        $check_sql = "SELECT id_user FROM users WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = 'Email sudah terdaftar!';
        } else {
            // Insert user baru (password plain text)
            $role = 'user';
            $insert_sql = "INSERT INTO users (role, email, password, nama_lengkap) VALUES (?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("ssss", $role, $email, $password, $nama_lengkap);
            
            if ($insert_stmt->execute()) {
                $success = 'Registrasi berhasil! Silakan login.';
                // Redirect ke login setelah 2 detik
                header("refresh:2;url=login.php");
            } else {
                $error = 'Terjadi kesalahan: ' . $conn->error;
            }
            
            $insert_stmt->close();
        }
        
        $check_stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | JelajahJateng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" rel="stylesheet">
  <style>
    body {
      background: #004d9f ;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .register-box {
      background: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 420px;
    }
  </style>
</head>
<body>
  <div class="register-box">
    <div class="text-center mb-4">
      <img src="img/JelajahJateng.png" alt="Logo" style="height: 100px; width: auto;">
      <h3 class="mt-3">Daftar</h3>
      <p class="text-muted">Buat akun JelajahJateng baru</p>
    </div>
    
    <?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="">
      <div class="form-floating mb-3">
        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <label for="nama_lengkap"><i class="fa fa-user me-2 text-primary"></i>Nama Lengkap</label>
      </div>
      <div class="form-floating mb-3">
        <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
        <label for="email"><i class="fa fa-envelope me-2 text-primary"></i>Email</label>
      </div>
      <div class="form-floating mb-3">
        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
        <label for="password"><i class="fa fa-lock me-2 text-primary"></i>Password</label>
      </div>
      <div class="form-floating mb-4">
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Konfirmasi Password" required>
        <label for="confirm_password"><i class="fa fa-check-circle me-2 text-primary"></i>Konfirmasi Password</label>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill">Daftar</button>
      <p class="mt-3 mb-0 text-center">Sudah punya akun? <a href="login.php" class="text-primary">Login</a></p>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
