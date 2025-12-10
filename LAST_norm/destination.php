<?php
session_start();
require_once 'db_conf.php';

$kategori = isset($_GET['kategori']) ? escape_string($conn, $_GET['kategori']) : 'semua';
$search = isset($_GET['search']) ? escape_string($conn, $_GET['search']) : '';

// Ambil list favorite user jika sudah login
$user_favorites = [];
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    $id_user = $_SESSION['user_id'];
    $fav_sql = "SELECT id_destinasi FROM favorites WHERE id_user = ?";
    $fav_stmt = $conn->prepare($fav_sql);
    $fav_stmt->bind_param("i", $id_user);
    $fav_stmt->execute();
    $fav_result = $fav_stmt->get_result();
    while ($fav_row = $fav_result->fetch_assoc()) {
        $user_favorites[] = $fav_row['id_destinasi'];
    }
    $fav_stmt->close();
}

// Query dengan JOIN untuk mendapatkan nama kategori dan kota
$sql = "SELECT d.id_destinasi, d.nama_destinasi, d.gambar, d.deskripsi, 
               k.nama_kota, kat.nama_kategori 
        FROM destinasi d
        INNER JOIN kota k ON d.id_kota = k.id_kota
        INNER JOIN kategori kat ON d.id_kat = kat.id_kat
        WHERE 1=1";

// Tambahkan filter kategori jika bukan 'semua'
if ($kategori !== 'semua' && !empty($kategori)) {
    $sql .= " AND kat.nama_kategori = '$kategori'";
}

// filter
if (!empty($search)) {
    $sql .= " AND (d.nama_destinasi LIKE '%$search%' OR k.nama_kota LIKE '%$search%' OR d.deskripsi LIKE '%$search%')";
}
$sql .= " ORDER BY d.nama_destinasi ASC";

// run query
$result = $conn->query($sql);

// Hitung total data yang ditampilkan
$total_destinasi = $result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Destination JelajahJateng</title>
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
                        <a href="index.php" class="nav-item nav-link">Home</a>
                        <a href="about.php" class="nav-item nav-link">About</a>
                        <a href="favorites.php" class="nav-item nav-link">Favorites</a>
                        <a href="blog.php" class="nav-item nav-link">Wishlist</a>
                        <a href="destination.php" class="nav-item nav-link active">Destination</a>
                    </div>
                </div>
            </nav>

            <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h3 class="text-white display-3 mb-4">Destination</h3>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active text-white">Destination</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Search Bar Start -->
        <div id="search-bar" class="container-fluid search-bar position-relative" style="top: -50%; transform: translateY(-50%);">
            <div class="container">
                <div class="position-relative rounded-pill w-100 mx-auto p-5" style="background: rgba(16, 39, 103, 0.8);">
                    <form method="GET" action="destination.php">
                        <input type="hidden" name="kategori" value="<?php echo htmlspecialchars($kategori); ?>">
                        <input class="form-control border-0 rounded-pill w-100 py-3 ps-4 pe-5" 
                               type="text" 
                               name="search"
                               value="<?php echo htmlspecialchars($search); ?>"
                               placeholder="Cari nama destinasi atau kota... (contoh: Borobudur, Semarang, Jepara)">
                        <button type="submit" class="btn btn-primary rounded-pill py-2 px-4 position-absolute me-2" style="top: 44%; right: 46px; transform: translateY(-50%);">Search</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Search Bar End -->

        <!-- Destination Start -->
        <div class="container-fluid destination py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Destination</h5>
                    <h1 class="mb-0">Central Java Destination</h1>
                    <?php if (!empty($search)): ?>
                        <p class="mt-3">Menampilkan hasil pencarian untuk: <strong>"<?php echo htmlspecialchars($search); ?>"</strong></p>
                    <?php endif; ?>
                </div>
                
                <div class="tab-class text-center">
                    <!-- Filter Buttons -->
                    <ul id="filter-buttons" class="nav nav-pills d-inline-flex justify-content-center mb-5" style="position: relative; z-index: 100;">
                        <li class="nav-item">
                            <a class="d-flex mx-3 py-2 border border-primary bg-light rounded-pill <?php echo $kategori === 'semua' ? 'active' : ''; ?>" 
                               href="destination.php?kategori=semua<?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>"
                               onclick="window.location.href=this.href; return true;">
                                <span class="text-dark" style="width: 150px;">All</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="d-flex py-2 mx-3 border border-primary bg-light rounded-pill <?php echo $kategori === 'alam' ? 'active' : ''; ?>" 
                               href="destination.php?kategori=alam<?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>"
                               onclick="window.location.href=this.href; return true;">
                                <span class="text-dark" style="width: 150px;">Alam</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="d-flex mx-3 py-2 border border-primary bg-light rounded-pill <?php echo $kategori === 'kuliner' ? 'active' : ''; ?>" 
                               href="destination.php?kategori=kuliner<?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>"
                               onclick="window.location.href=this.href; return true;">
                                <span class="text-dark" style="width: 150px;">Kuliner</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="d-flex mx-3 py-2 border border-primary bg-light rounded-pill <?php echo $kategori === 'perkotaan' ? 'active' : ''; ?>" 
                               href="destination.php?kategori=perkotaan<?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>"
                               onclick="window.location.href=this.href; return true;"
                               style="cursor: pointer; pointer-events: auto;">
                                <span class="text-dark" style="width: 150px;">Perkotaan</span>
                            </a>
                        </li>
                    </ul>
                    
                    <!-- Data Wisata dari Database -->
                    <div class="tab-content">
                        <div id="wisata-container" class="row g-4">
                            <?php if ($total_destinasi > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="destination-card position-relative">
                                            <div class="destination-img position-relative">
                                                <a href="detail.php?id=<?php echo $row['id_destinasi']; ?>" class="destination-card-link">
                                                    <img class="img-fluid rounded w-100" 
                                                         src="<?php echo htmlspecialchars($row['gambar']); ?>" 
                                                         alt="<?php echo htmlspecialchars($row['nama_destinasi']); ?>" 
                                                         style="height: 250px; object-fit: cover;">

                                                    <div class="destination-overlay p-4">
                                                        <div class="btn btn-primary text-white rounded-pill border py-2 px-3">
                                                            <?php echo htmlspecialchars($row['nama_kategori']); ?>
                                                        </div>
                                                        <h4 class="btn-hover text-white mb-2 mt-3"><?php echo htmlspecialchars($row['nama_destinasi']); ?></h4>
                                                        <div class="text-white"><?php echo htmlspecialchars($row['nama_kota']); ?> <i class="fa fa-arrow-right ms-2"></i></div>
                                                    </div>
                                                </a>
                                                
                                                <!-- Tombol favorit -->
                                                <?php 
                                                $is_favorited = in_array($row['id_destinasi'], $user_favorites);
                                                $icon_class = $is_favorited ? 'bi-star-fill text-warning' : 'bi-star';
                                                ?>
                                                <button class="favorite-btn btn btn-light position-absolute top-0 end-0 m-2" 
                                                        data-id="<?php echo $row['id_destinasi']; ?>" 
                                                        style="z-index: 10;">
                                                    <i class="bi <?php echo $icon_class; ?>"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="alert alert-info text-center" role="alert">
                                        <i class="fa fa-info-circle fa-2x mb-3"></i>
                                        <h5>Tidak ada destinasi ditemukan</h5>
                                        <p>Coba ubah filter atau kata kunci pencarian Anda.</p>
                                        <a href="destination.php" class="btn btn-primary mt-2">
                                            <i class="fa fa-refresh me-2"></i>Reset Filter
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Destination End -->
        </div>
        <!-- Navbar & Hero End -->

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
                        Designed By <a class="text-white" href="https://htmlcodex.com">HTML Codex</a> Distributed By <a href="https://themewagon.com">ThemeWagon</a>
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
        <script src="js/favo.js"></script>
    </body>
</html>
<?php
// Tutup koneksi database
$conn->close();
?>








