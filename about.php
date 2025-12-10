<?php
session_start();
require_once 'db_conf.php';

$sql_about = "SELECT * FROM about LIMIT 1";
$result_about = $conn->query($sql_about);
$about = $result_about->fetch_assoc();

$sql_team = "SELECT * FROM team ORDER BY urutan ASC";
$result_team = $conn->query($sql_team);
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>About JelajahJateng</title>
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

        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Topbar Start -->
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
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
        <?php endif; ?>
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
                        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                            <a href="indexlog.php" class="nav-item nav-link">Home</a>
                            <a href="about.php" class="nav-item nav-link active">About</a>
                            <a href="favorites.php" class="nav-item nav-link">Favorites</a>
                            <a href="blog.php" class="nav-item nav-link">Wishlist</a>
                            <a href="destination.php" class="nav-item nav-link">Destination</a>
                        <?php else: ?>
                            <a href="indexnolog.php" class="nav-item nav-link">Home</a>
                            <a href="about.php" class="nav-item nav-link active">About</a>
                            <a href="login.php" class="nav-item nav-link">Favorites</a>
                            <a href="login.php" class="nav-item nav-link">Wishlist</a>
                            <a href="login.php" class="nav-item nav-link">Destination</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true): ?>
                <div class="menu">
                    <a href="login.php" class="login">Log In</a>
                    <a href="Register.php" class="register">Sign Up</a>
                </div>
                <?php endif; ?>
            </nav>
             <!-- Navbar & Hero End -->

            <!-- Header Start -->
            <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h3 class="text-white display-3 mb-4">About Us</h1>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="indexlog.php">Home</a></li>
                    <li class="breadcrumb-item active text-white">About</a></li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->
        </div>

        <!-- About Start -->
        <div class="container-fluid about py-5">
            <div class="container py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <div class="h-100" style="border: 50px solid; border-color: transparent #13357B transparent #13357B;">
                            <img src="<?php echo $about['gambar'] ?? 'img/JelajahJateng.png'; ?>" class="img-fluid w-100 h-100" alt="">
                        </div>
                    </div>
                    <div class="col-lg-7" style="background: linear-gradient(rgba(255, 255, 255, 0.8), rgba(21, 0, 255, 0.3)), url(<?php echo $about['gambar'] ?? 'img/JelajahJateng.png'; ?>);">
                        <h5 class="section-about-title pe-3"><?php echo $about['subjudul'] ?? 'About Us'; ?></h5>
                        <h1 class="mb-4"><?php echo $about['judul'] ?? 'Welcome to <span class="text-primary">JelajahJateng</span>'; ?></h1>
                        <p class="mb-4"><?php echo $about['deskripsi_1'] ?? ''; ?></p>
                        <p class="mb-4"><?php echo $about['deskripsi_2'] ?? ''; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->

        <!-- Travel Guide Start -->
        <div class="container-fluid guide py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Founder</h5>
                    <h1 class="mb-0">Meet Our Founder</h1>
                </div>
                <div class="row g-4 justify-content-center">
                    <?php while ($team = $result_team->fetch_assoc()): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="<?php echo $team['foto']; ?>" class="img-fluid w-100 rounded-top" alt="<?php echo $team['nama']; ?>">
                                </div>
                                <div class="guide-icon rounded-pill p-2">
                                    <a class="btn btn-square btn-primary rounded-circle mx-1" href="<?php echo !empty($team['facebook']) ? $team['facebook'] : '#'; ?>"><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-1" href="<?php echo !empty($team['twitter']) ? $team['twitter'] : '#'; ?>"><i class="fab fa-twitter"></i></a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-1" href="<?php echo !empty($team['instagram']) ? $team['instagram'] : '#'; ?>"><i class="fab fa-instagram"></i></a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-1" href="<?php echo !empty($team['linkedin']) ? $team['linkedin'] : '#'; ?>"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <h4 class="mt-3"><?php echo $team['nama']; ?></h4>
                                    <?php if (!empty($team['npm'])): ?>
                                    <p class="mb-0"><?php echo $team['npm']; ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($team['posisi'])): ?>
                                    <p class="text-primary mb-0"><?php echo $team['posisi']; ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        <!-- Travel Guide End -->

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
                            <a href="" class="mb-3"><i class="fas fa-print me-2"></i> <?php echo htmlspecialchars($footer_data['fax']); ?></a>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-share fa-2x text-white me-2"></i>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href="<?php echo htmlspecialchars($footer_data['facebook_url']); ?>"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href="<?php echo htmlspecialchars($footer_data['twitter_url']); ?>"><i class="fab fa-twitter"></i></a>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href="<?php echo htmlspecialchars($footer_data['instagram_url']); ?>"><i class="fab fa-instagram"></i></a>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href="<?php echo htmlspecialchars($footer_data['linkedin_url']); ?>"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item">
                            <div class="row gy-3 gx-2 mb-4">
                                <div class="col-xl-6">
                                </div>
                                <div class="col-xl-6">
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
                    <div class="col-md-6 text-center text-md-end mb-md-0">
                        <i class="fas fa-copyright me-2"></i><a class="text-white" href="#">JelajahJateng</a>, All right reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-start">
                        <!--/*** This template is free as long as you keep the below author's credit link/attribution link/backlink. ***/-->
                        <!--/*** If you'd like to use the template without the below author's credit link/attribution link/backlink, ***/-->
                        <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                        Designed By <a class="text-white" href="https://htmlcodex.com">HTML Codex</a> Distributed By <a href="https://themewagon.com">ThemeWagon</a>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top"><i class="fa fa-arrow-up"></i></a>   

        
        <!-- JavaScript Libraries -->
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
<?php $conn->close(); ?>