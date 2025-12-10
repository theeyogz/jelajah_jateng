<?php
session_start();
require_once 'db_conf.php';

// Query 6 destinasi dengan rating tertinggi
$sql = "SELECT d.id_destinasi, d.nama_destinasi, d.gambar, d.deskripsi,
               k.nama_kota, kat.nama_kategori,
               COALESCE(AVG(u.rating), 0) as avg_rating,
               COUNT(u.id_ulasan) as total_ulasan
        FROM destinasi d
        LEFT JOIN kota k ON d.id_kota = k.id_kota
        LEFT JOIN kategori kat ON d.id_kat = kat.id_kat
        LEFT JOIN ulasan u ON d.id_destinasi = u.id_destinasi
        GROUP BY d.id_destinasi
        ORDER BY avg_rating DESC, total_ulasan DESC
        LIMIT 6";

$result = $conn->query($sql);
$destinasi_list = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $destinasi_list[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title> Home Jelajah Jateng</title>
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
                        <a href="index.php" class="nav-item nav-link active">Home</a>
                        <a href="about.php" class="nav-item nav-link">About</a>
                        <a href="favorites.php" class="nav-item nav-link">Favorites</a>
                        <a href="blog.php" class="nav-item nav-link">Wishlist</a>
                        <a href="destination.php" class="nav-item nav-link">Destination</a>
                      </div>
                </div>
  </nav>

            <!-- Carousel Start -->
            <div class="carousel-header">
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></li>
                        <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
                        <li data-bs-target="#carouselId" data-bs-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img src="img/bg_indx.jpg" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Jelajahi Jawa Tengah</h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4">Telusuri Keindahan Alam Jawa Tengah</h1>
                                    <p class="mb-5 fs-5">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5" href="destination.php">Discover Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/bg_indx2.jpg" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Jelajahi Jawa Tengah</h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4">Temukan Tur Sempurna Anda di JelajahJateng</h1>
                                    <p class="mb-5 fs-5">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5" href="destination.php">Discover Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/bg_indx3.jpg" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Jelajahi Jawa Tengah</h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4">Buat Wishlist dan Favoritkan Perjalanan</h1>
                                    <p class="mb-5 fs-5">
                                         </p>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5" href="destination.php">Discover Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon btn bg-primary" aria-hidden="false"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                        <span class="carousel-control-next-icon btn bg-primary" aria-hidden="false"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
            <!-- Carousel End -->
        </div>

        <!-- About Start -->
        <div class="container-fluid about py-5">
            <div class="container py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <div class="h-100" style="border: 50px solid; border-color: transparent #13357B transparent #13357B;">
                            <img src="img/JelajahJateng.png" class="img-fluid w-100 h-100" alt="">
                        </div>
                    </div>
                    <div class="col-lg-7" style="background: linear-gradient(rgba(255, 255, 255, 0.8), rgba(21, 0, 255, 0.3)), url(img/JelajahJateng.png);">
                        <h1 class="mb-4">Welcome to <span class="text-primary">JelajahJateng</span></h1>
                        <p class="mb-4">Website yang dibuat untuk para travellers mengetahui lebih banyak destinasi wisata di 
Jawa Tengah. Dimana para travellers dapat menemukan beragam destinasi wisata yang 
menarik, mulai candi yang kaya akan filosofinya, wisata alam dengan sejarah 
panjangnya, dan banyak destinasi wisata yang dapat dikunjungi oleh travellers. 
Bagi para travellers kuliner adalah sesuatu yang wajib untuk dieksplor, JelajahJateng 
menyediakan info seputar kuliner yang menjadi ciri khas di setiap daerahnya.</p>
                        <p class="mb-4">JelajahJateng memanfaatkan teknologi sebagai pendukung promosi untuk 
pengembangan pariwisata lokal. Artikel sebagai sarana informasi seputar pariwisata 
meliputi: rekomendasi rute, kuliner, wawasan budaya, dan lain lain. Dengan teknologi 
yang semakin maju membuat JelajahJateng berinovasi untuk memberikan informasi 
yang update  guna mewujudkan pengalaman menyenangkan, inspiratif dan berwawasan.</p>
                        <div class="row gy-2 gx-4 mb-4"></div>
                        <a class="btn btn-primary rounded-pill py-3 px-5 mt-2" href="about.php">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->


        <!-- Destination Start -->
<div class="container-fluid destination py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Top Destination</h5>
            <h1 class="mb-0">Destinasi Dengan Rating Tertinggi</h1>
        </div>
        <div class="tab-class text-center">
            <div class="tab-content">
                <div class="row g-4">
                    <?php if (count($destinasi_list) > 0): ?>
                        <?php foreach ($destinasi_list as $dest): ?>
                            <?php 
                            $stars_filled = round($dest['avg_rating']);
                            $stars_empty = 5 - $stars_filled;
                            ?>
                            <div class="col-lg-4 col-md-6">
                                <a href="detail.php?id=<?php echo $dest['id_destinasi']; ?>" class="destination-card-link">
                                    <div class="destination-img">
                                        <img class="img-fluid rounded w-100" src="<?php echo $dest['gambar']; ?>" alt="<?php echo $dest['nama_destinasi']; ?>" style="height: 250px; object-fit: cover;">
                                        <div class="destination-overlay p-4">
                                            <div class="btn btn-primary text-white rounded-pill border py-2 px-3"><?php echo $dest['nama_kategori']; ?></div>
                                            <h4 class="btn-hover text-white mb-2 mt-3"><?php echo $dest['nama_destinasi']; ?></h4>
                                            <div class="text-white mb-2">
                                                <span class="text-warning">
                                                    <?php echo str_repeat('★', $stars_filled) . str_repeat('☆', $stars_empty); ?>
                                                </span>
                                                <?php if ($dest['avg_rating'] > 0): ?>
                                                    <small>(<?php echo round($dest['avg_rating'], 1); ?>/5 - <?php echo $dest['total_ulasan']; ?> ulasan)</small>
                                                <?php else: ?>
                                                    <small>Belum ada ulasan</small>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-white"><?php echo $dest['nama_kota']; ?> <i class="fa fa-arrow-right ms-2"></i></div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="col-12 text-center h4">Belum ada destinasi.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
        <!-- Destination End -->

        <!-- Testimonial Start -->
        <div class="container-fluid testimonial py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Ulasan</h5>
                    <h1 class="mb-0">Ulasan pengunjung kami</h1>
                </div>
                <div class="testimonial-carousel owl-carousel">
                    <div class="testimonial-item text-center rounded pb-4">
                        <div class="testimonial-comment bg-light rounded p-4">
                            <p class="text-center mb-5">Pemandangan di Dieng Plateau sangat memukau, dengan keindahan alam yang masih asri dan budaya yang kaya.</p>
                        </div>
                        <div class="testimonial-img p-1">
                            <img src="img/C1.jpeg" class="img-fluid rounded-circle" alt="Image">
                        </div>
                        <div style="margin-top: -35px;">
                            <h5 class="mb-0">Yogzzz</h5>
                            <p class="mb-0">Dieng Plateau, Wonosobo</p>
                            <div class="d-flex justify-content-center">
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-item text-center rounded pb-4">
                        <div class="testimonial-comment bg-light rounded p-4">
                            <p class="text-center mb-5">Pantai Karimun Jawa sangat bagus sekali dengan kekayaan alam bawah lautnya yang memukau.</p>
                        </div>
                        <div class="testimonial-img p-1">
                            <img src="img/C2.jpg" class="img-fluid rounded-circle" alt="Image">
                        </div>
                        <div style="margin-top: -35px;">
                            <h5 class="mb-0">Baskara Putra</h5>
                            <p class="mb-0">Karimun Jawa, Jepara</p>
                            <div class="d-flex justify-content-center">
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-item text-center rounded pb-4">
                        <div class="testimonial-comment bg-light rounded p-4">
                            <p class="text-center mb-5">Penuh dengan sejarahhh, Suasananya seremmm </p>
                        </div>
                        <div class="testimonial-img p-1">
                            <img src="img/C3.png" class="img-fluid rounded-circle" alt="Image">
                        </div>
                        <div style="margin-top: -35px;">
                            <h5 class="mb-0">Natasha Udu</h5>
                            <p class="mb-0">Lawang Sewu, Semarang</p>
                            <div class="d-flex justify-content-center">
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-item text-center rounded pb-4">
                        <div class="testimonial-comment bg-light rounded p-4">
                            <p class="text-center mb-5">Megah banget Candinya, gua mau manggung deket situ. </p>
                        </div>
                        <div class="testimonial-img p-1">
                            <img src="img/C4.png" class="img-fluid rounded-circle" alt="Image">
                        </div>
                        <div style="margin-top: -35px;">
                            <h5 class="mb-0">Maul Ibrahim</h5>
                            <p class="mb-0">Borobudur, Magelang</p>
                            <div class="d-flex justify-content-center">
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                    </div>
                </div>
            </div>
        </div>
         </div>
        <!-- Testimonial End -->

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
