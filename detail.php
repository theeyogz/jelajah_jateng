<?php
session_start();
require_once 'db_conf.php';

// Ambil ID dari URL
$id_destinasi = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query data destinasi
$sql = "SELECT d.id_destinasi, d.nama_destinasi, d.gambar, d.deskripsi, 
               k.nama_kota, kat.nama_kategori 
        FROM destinasi d
        INNER JOIN kota k ON d.id_kota = k.id_kota
        INNER JOIN kategori kat ON d.id_kat = kat.id_kat
        WHERE d.id_destinasi = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_destinasi);
$stmt->execute();
$result = $stmt->get_result();

$destinasi = $result->fetch_assoc();

if (!$destinasi) {
    header('Location: destination.php');
    exit();
}
$stmt->close();

// Query ulasan untuk destinasi ini
$ulasan_sql = "SELECT u.*, us.nama_lengkap 
               FROM ulasan u 
               JOIN users us ON u.id_user = us.id_user 
               WHERE u.id_destinasi = ? 
               ORDER BY u.id_ulasan DESC";
$ulasan_stmt = $conn->prepare($ulasan_sql);
$ulasan_stmt->bind_param("i", $id_destinasi);
$ulasan_stmt->execute();
$ulasan_result = $ulasan_stmt->get_result();
$ulasan_stmt->close();

// Hitung rata-rata rating
$rating_sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_ulasan FROM ulasan WHERE id_destinasi = ?";
$rating_stmt = $conn->prepare($rating_sql);
$rating_stmt->bind_param("i", $id_destinasi);
$rating_stmt->execute();
$rating_result = $rating_stmt->get_result();
$rating_data = $rating_result->fetch_assoc();
$avg_rating = round($rating_data['avg_rating'], 1);
$total_ulasan = $rating_data['total_ulasan'];
$rating_stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Detail - <?php echo htmlspecialchars($destinasi['nama_destinasi']); ?></title>
    <link rel="stylesheet" href="style.css">
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    
    <!-- Topbar Start -->
    <div class="container-fluid bg-primary px-5 d-none d-lg-block">
        <div class="row gx-0">
            <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                </div>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle text-light" data-bs-toggle="dropdown"><small><i class="fa fa-user me-2"></i> <?php echo $_SESSION['user_name'] ?? 'User'; ?></small></a>
                        <div class="dropdown-menu rounded">
                            <a href="profile.php" class="dropdown-item"><i class="fas fa-user me-2"></i> Profile</a>
                            <a href="php/logout.php" class="dropdown-item"><i class="fas fa-power-off me-2"></i> Log Out</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar & Hero Start -->
    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="" class="navbar-brand p-0">
                <img class="loogo" src="img/Jelajah Jateng.png" alt="Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="indexlog.php" class="nav-item nav-link">Home</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <a href="favorites.php" class="nav-item nav-link">Favorites</a>
                    <a href="blog.php" class="nav-item nav-link">Wishlist</a>
                    <a href="destination.php" class="nav-item nav-link active">Destination</a>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar & Hero End -->

    <div class="detail-header-image-container">
        <img src="<?php echo htmlspecialchars($destinasi['gambar']); ?>" class="img-fluid rounded w-100 mb-4" alt="<?php echo htmlspecialchars($destinasi['nama_destinasi']); ?>">
    </div>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">        
                <h1 class="display-4"><?php echo htmlspecialchars($destinasi['nama_destinasi']); ?></h1>
                
                <p class="lead">
                    <span><?php echo htmlspecialchars($destinasi['nama_kota']); ?></span> | 
                    <span class="badge bg-primary"><?php echo htmlspecialchars($destinasi['nama_kategori']); ?></span>
                </p>
                
                <hr>

                <p style="font-size: 1.1rem;"><?php echo nl2br(htmlspecialchars($destinasi['deskripsi'])); ?></p>
                
                <hr class="my-5">
                
                <!-- Section Ulasan -->
                <div class="reviews-section">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="mb-0">Ulasan Pengunjung</h3>
                        <?php if ($total_ulasan > 0): ?>
                        <div class="text-end">
                            <div class="fs-4 text-warning">
                                <?php 
                                for($i = 1; $i <= 5; $i++) {
                                    echo $i <= $avg_rating ? '★' : '☆';
                                }
                                ?>
                            </div>
                            <small class="text-muted"><?php echo $avg_rating; ?>/5 dari <?php echo $total_ulasan; ?> ulasan</small>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                    <!-- Form Tambah Ulasan (hanya untuk user yang login) -->
                    <div class="add-review-form mb-5 p-4 bg-light rounded">
                        <h5 class="mb-3">Tulis Ulasan Anda</h5>
                        <?php if (isset($_GET['success'])): ?>
                            <div class="alert alert-success">Ulasan berhasil ditambahkan!</div>
                        <?php elseif (isset($_GET['error'])): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
                        <?php endif; ?>
                        <form action="php/submit_ulasan.php" method="POST">
                            <input type="hidden" name="id_destinasi" value="<?php echo $id_destinasi; ?>">
                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating</label>
                                <select class="form-select" name="rating" id="rating" required>
                                    <option value="">Pilih rating...</option>
                                    <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Bagus)</option>
                                    <option value="4">⭐⭐⭐⭐ (4 - Bagus)</option>
                                    <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                                    <option value="2">⭐⭐ (2 - Kurang)</option>
                                    <option value="1">⭐ (1 - Buruk)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="ulasan" class="form-label">Ulasan</label>
                                <textarea class="form-control" name="ulasan" id="ulasan" rows="4" required></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                            </div>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info mb-5">
                        <i class="fas fa-info-circle me-2"></i>
                        <a href="login.php">Login</a> untuk memberikan ulasan.
                    </div>
                    <?php endif; ?>
                    
                    <!-- Daftar Ulasan dari Database -->
                    <div id="reviews-list">
                        <?php if ($total_ulasan > 0): ?>
                            <?php while($ulasan = $ulasan_result->fetch_assoc()): ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="mb-0">
                                            <i class="fas fa-user-circle me-2"></i>
                                            <?php echo htmlspecialchars($ulasan['nama_lengkap']); ?>
                                        </h6>
                                        <div class="text-warning">
                                            <?php 
                                            for($i = 1; $i <= 5; $i++) {
                                                echo $i <= $ulasan['rating'] ? '★' : '☆';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($ulasan['ulasan'])); ?></p>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted">Belum ada ulasan. Jadilah yang pertama memberikan ulasan!</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <a href="destination.php" class="btn btn-outline-primary mt-4">Kembali ke Daftar</a>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>
    
    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>
</html>








