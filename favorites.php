<?php
session_start();
require_once 'db_conf.php';

// Cek apakah user sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$id_user = $_SESSION['user_id'];

// join FK
$sql = "SELECT d.id_destinasi, d.nama_destinasi, d.gambar, d.deskripsi,
               k.nama_kota, kat.nama_kategori
        FROM favorites f
        INNER JOIN destinasi d ON f.id_destinasi = d.id_destinasi
        INNER JOIN kota k ON d.id_kota = k.id_kota
        INNER JOIN kategori kat ON d.id_kat = kat.id_kat
        WHERE f.id_user = ?
        ORDER BY d.nama_destinasi ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

$favorites = [];
while ($row = $result->fetch_assoc()) {
    $favorites[] = $row;
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Jelajah Jateng - Favorite</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet">

    <!-- Icon Fonts -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Bootstrap & Template Styles -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <!-- Topbar -->
    <div class="container-fluid bg-primary px-5 d-none d-lg-block">
        <div class="row gx-0">
            <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                </div>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle text-light" data-bs-toggle="dropdown">
                            <small><i class="fa fa-user me-2"></i> <?php echo $_SESSION['user_name'] ?? 'User'; ?></small>
                        </a>
                        <div class="dropdown-menu rounded">
                            <a href="profile.php" class="dropdown-item"><i class="fas fa-user me-2"></i> Profile</a>
                            <a href="php/logout.php" class="dropdown-item"><i class="fas fa-power-off me-2"></i> Log Out</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="indexlog.php" class="navbar-brand p-0">
                <img class="loogo" src="img/Jelajah Jateng.png" alt="Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="indexlog.php" class="nav-item nav-link">Home</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <a href="favorites.php" class="nav-item nav-link active">Favorites</a>
                    <a href="blog.php" class="nav-item nav-link">Wishlist</a>
                    <a href="destination.php" class="nav-item nav-link">Destination</a>
                </div>
            </div>
        </nav>

        <!-- Header -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h3 class="text-white display-3 mb-4">Favorite Destinasi</h3>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="indexlog.php">Home</a></li>
                    <li class="breadcrumb-item active text-white">Favorite</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Favorite Section -->
    <div class="container-fluid packages py-5">
        <div class="container py-5">
            <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                <h5 class="section-title px-3">Favorite</h5>
                <h1 class="mb-0">Tempat yang Kamu Sukai</h1>
            </div>
            <div class="row g-4 justify-content-center">
                <?php if (count($favorites) > 0): ?>
                    <?php foreach ($favorites as $fav): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="packages-item">
                                <div class="packages-img position-relative">
                                    <img src="<?php echo htmlspecialchars($fav['gambar']); ?>" 
                                         class="img-fluid w-100 rounded-top" 
                                         alt="<?php echo htmlspecialchars($fav['nama_destinasi']); ?>" 
                                         style="height: 250px; object-fit: cover;">
                                    <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute"
                                        style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                                        <small class="flex-fill text-center py-2">
                                            <i class="fa fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($fav['nama_kota']); ?>
                                        </small>
                                    </div>
                                </div>
                                <div class="packages-content bg-light">
                                    <div class="p-4 pb-0">
                                        <h5 class="mb-0"><?php echo htmlspecialchars($fav['nama_destinasi']); ?></h5>
                                        <small class="text-uppercase"><?php echo htmlspecialchars($fav['nama_kategori']); ?></small>
                                    </div>
                                    <div class="row bg-primary rounded-bottom mx-0">
                                        <div class="col-12 text-center px-0">
                                            <a href="detail.php?id=<?php echo $fav['id_destinasi']; ?>" 
                                               class="btn-hover btn text-white py-2 px-4">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="bi bi-heart text-muted" style="font-size: 5rem;"></i>
                            <h4 class="mt-4">Belum ada destinasi favorit</h4>
                            <p class="text-muted">Mulai tambahkan destinasi favorit Anda dari halaman destinasi</p>
                            <a href="destination.php" class="btn btn-primary mt-3">
                                <i class="fa fa-search me-2"></i>Jelajahi Destinasi
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    <div class="container-fluid footer py-5">
        <div class="container py-5">
            <div class="row g-5">
                <?php
                // Ambil data footer dari database
                $footer_query = "SELECT * FROM footer WHERE id = 1";
                $footer_result = $conn->query($footer_query);
                $footer_data = $footer_result->fetch_assoc();
                ?>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="mb-4 text-white">Get In Touch</h4>
                        <a href=""><i class="fas fa-home me-2"></i> <?php echo htmlspecialchars($footer_data['alamat']); ?></a>
                        <a href="mailto:<?php echo htmlspecialchars($footer_data['email']); ?>"><i class="fas fa-envelope me-2"></i> <?php echo htmlspecialchars($footer_data['email']); ?></a>
                        <a href="tel:<?php echo htmlspecialchars($footer_data['telepon']); ?>"><i class="fas fa-phone me-2"></i> <?php echo htmlspecialchars($footer_data['telepon']); ?></a>
                        <div class="d-flex align-items-center mt-3">
                            <i class="fas fa-share fa-2x text-white me-2"></i>
                            <a class="btn-square btn btn-primary rounded-circle mx-1" href="<?php echo htmlspecialchars($footer_data['facebook_url']); ?>"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn-square btn btn-primary rounded-circle mx-1" href="<?php echo htmlspecialchars($footer_data['twitter_url']); ?>"><i class="fab fa-twitter"></i></a>
                            <a class="btn-square btn btn-primary rounded-circle mx-1" href="<?php echo htmlspecialchars($footer_data['instagram_url']); ?>"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright -->
    <div class="container-fluid copyright text-body py-4">
        <div class="container text-center">
            <i class="fas fa-copyright me-2"></i>
            <a class="text-white" href="#">JelajahJateng</a>, All rights reserved.
        </div>
    </div>

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-md-square back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- JS Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <!-- Custom JS -->
    <script src="js/main.js"></script>
    </body>

</html>
<?php
$conn->close();
?>






