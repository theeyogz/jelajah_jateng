<?php
session_start();
require_once 'db_conf.php';

// Cek apakah user sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Ambil data user dari session
$user_id = $_SESSION['user_id'];
$email = $_SESSION['user_email'];
$nama_lengkap = $_SESSION['user_name'];
$role = $_SESSION['user_role'] ?? 'user';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Profile - JelajahJateng</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Fonts -->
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

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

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
                        <a href="#" class="dropdown-toggle text-light" data-bs-toggle="dropdown">
                            <small><i class="fa fa-home me-2"></i> <?php echo $nama_lengkap; ?></small>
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
    <!-- Topbar End -->

    <!-- Navbar & Hero Start -->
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
                    <a href="favorites.php" class="nav-item nav-link">Favorites</a>
                    <a href="blog.php" class="nav-item nav-link">Wishlist</a>
                    <a href="destination.php" class="nav-item nav-link">Destination</a>
                </div>
            </div>
        </nav>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h3 class="text-white display-3 mb-4">My Profile</h3>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="indexlog.php">Home</a></li>
                    <li class="breadcrumb-item active text-white">Profile</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->
    </div>
    <!-- Navbar & Hero End -->

    <!-- Profile Section Start -->
    <div class="container-fluid profile py-5">
        <div class="container py-5">

            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <!-- Profile Card -->
                    <div class="card shadow-md border-0 rounded-3 mb-4">
                        <div class="card-header bg-primary text-white text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-user-circle fa-5x"></i>
                            </div>
                            <h4 class="mb-0 text-white"><?php echo $nama_lengkap; ?></h4>
                            <small class="text-white"><?php echo $email; ?></small>
                            <br>
                            <span class="badge bg-light text-primary mt-2">
                                <i class="fas me-1"></i><?php echo ucfirst($role); ?>
                            </span>
                        </div>
                        <div class="card-body p-5">
                            <h5 class="mb-4"><i class="fas fa-info-circle me-2"></i>Informasi Akun</h5>
                            
                            <div class="mb-3">
                                <label class="fw-bold text-muted">Email</label>
                                <p class="fs-5"><?php echo $email; ?></p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="fw-bold text-muted">Nama Lengkap</label>
                                <p class="fs-5"><?php echo $nama_lengkap; ?></p>
                            </div>
                            

                            <hr class="my-4">                        
                                <a href="php/logout.php" class="btn btn-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Profile Section End -->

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
    
    <!-- Copyright Start -->
    <div class="container-fluid copyright text-body py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-12 text-center">
                    <i class="fas fa-copyright me-2"></i><a class="text-white" href="#">JelajahJateng</a>, All right reserved.
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top"><i class="fa fa-arrow-up"></i></a>   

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
<?php
$conn->close();
?>





