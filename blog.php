<?php
session_start();
require_once 'db_conf.php';

// TAMPILKAN ERROR (biar kelihatan kalau ada yang salah)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// PROSES SIMPAN KE DATABASE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Cek apakah user sudah login
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        echo "<script>alert('Silakan login terlebih dahulu!'); window.location.href='login.php';</script>";
        exit();
    }

    $id_user = $_SESSION['user_id'];

    // ambil data dari form
    $destinasi      = $_POST['destinasi'] ?? '';
    $alamat         = $_POST['alamat'] ?? '';
    $tanggal        = $_POST['tanggal_kunjungan'] ?? '';
    $kategori       = $_POST['kategori'] ?? '';
    $estimasi_harga = $_POST['estimasi_harga'] ?? '';
    $message        = $_POST['message'] ?? '';

    // cek wajib isi
    if ($destinasi && $alamat && $tanggal && $kategori && $estimasi_harga) {

        $sql = "INSERT INTO wishlist 
                (id_user, destinasi, alamat, tanggal_kunjungan, kategori, estimasi_harga, message)
                VALUES (
                    ".(int)$id_user.",
                    '".mysqli_real_escape_string($conn, $destinasi)."',
                    '".mysqli_real_escape_string($conn, $alamat)."',
                    '".mysqli_real_escape_string($conn, $tanggal)."',
                    '".mysqli_real_escape_string($conn, $kategori)."',
                    ".(int)$estimasi_harga.",
                    '".mysqli_real_escape_string($conn, $message)."'
                )";

        if (!mysqli_query($conn, $sql)) {
            die("QUERY ERROR: " . mysqli_error($conn)); // ⬅️ kalau ada salah, tulis di layar
        } else {
            // optional: kasih alert
            echo "<script>alert('Wishlist berhasil disimpan ke database');</script>";
        }

    } else {
        echo "<script>alert('Semua field kecuali message wajib diisi');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">


    <head>
        <meta charset="utf-8">
        <title>JelajahJateng</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!--Google Web Fonts-->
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
                      <a href="about.php" class="nav-item nav-link">About</a>
                      <a href="favorites.php" class="nav-item nav-link">Favorites</a>
                      <a href="blog.php" class="nav-item nav-link active">Wishlist</a>
                      <a href="destination.php" class="nav-item nav-link">Destination</a>
                    <?php else: ?>
                      <a href="indexnolog.php" class="nav-item nav-link">Home</a>
                      <a href="about.php" class="nav-item nav-link">About</a>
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

            <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h3 class="text-white display-3 mb-4">Wishlist</h1>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="indexlog.php">Home</a></li>
                    <li class="breadcrumb-item active text-white">Wishlist</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->
        </div>
        <!-- Navbar & Hero End -->

        <!-- Blog Start -->
        <div class="container-fluid blog py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Wishlist</h5>
                    <h1 class="mb-4">Daftar Destinasi Keinginan</h1>
                    <p class="mb-0">Ini bukan daftar destinasi biasa, melainkan kumpulan mimpi tentang keindahan dunia yang menunggu untuk kau temui. Simpan inspirasimu di sini, biarkan tiap gambar berbicara tanpa kata.
                    </p>
                </div>
                <div class="form-container">
<section class="form-section" style="text-align:center; margin-top:50px;">
  <h2>Catatan Saya</h2>
 <form id="catatanForm" method="POST" action="" 
      style="max-width:600px; margin:20px auto; display:flex; flex-direction:column; gap:10px;">
  <input type="text" name="destinasi" id="destinasi" placeholder="Destinasi" required>
  <input type="text" name="alamat" id="alamat" placeholder="Alamat" required>
  <input type="date" name="tanggal_kunjungan" id="tanggal" required>
  <select name="kategori" id="kategori" required>
    <option value="">Pilih Kategori Destinasi</option>
    <option value="Wisata Alam">Wisata Alam</option>
    <option value="Wisata Perkotaan">Wisata Perkotaan</option>
    <option value="Wisata Kuliner">Wisata Kuliner</option>
  </select>
  <input type="text" name="estimasi_harga" id="harga" placeholder="Estimasi harga (contoh: Rp 50.000)" required>
  <textarea name="message" id="message" placeholder="Message (Optional)"></textarea>
  <button type="submit" style="background-color:#0d6efd; color:white; border:none; padding:10px; border-radius:5px;">Kirim</button>
</form>

</section>


<!-- Bagian untuk menampilkan hasil catatan -->
<section style="max-width:900px; margin:40px auto;">
  <h2 style="text-align:center;">Daftar Catatan Saya</h2>
  <div id="daftarCatatan">
<div id="daftarCatatan" class="catatan-container">
  <!-- kartu catatan muncul di sini -->
</div>


 <div id="catatanSaya" style="
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap:15px;
    margin-top:20px;">

<?php
// Pastikan user sudah login
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    $id_user = $_SESSION['user_id'];
    $sql = "SELECT * FROM wishlist WHERE id_user = ".(int)$id_user." ORDER BY tanggal_kunjungan DESC";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "<p style='color:red'>Query gagal: " . mysqli_error($conn) . "</p>";
    } elseif (mysqli_num_rows($result) == 0) {
        echo "<p>Belum ada catatan.</p>";
    } else {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="note-box" style="border:1px solid #ccc; padding:10px; margin:10px; border-radius:10px;">
              <h4><?= htmlspecialchars($row['destinasi']) ?></h4>
              <p><b>Alamat:</b> <?= htmlspecialchars($row['alamat']) ?></p>
              <p><b>Tanggal:</b> <?= htmlspecialchars($row['tanggal_kunjungan']) ?></p>
              <p><b>Kategori:</b> <?= htmlspecialchars($row['kategori']) ?></p>
              <p><b>Estimasi Harga:</b> <?= htmlspecialchars($row['estimasi_harga']) ?></p>
              <p><b>Pesan:</b> <?= nl2br(htmlspecialchars($row['message'])) ?></p>
            </div>
            <?php
        }
    }
} else {
    echo "<p>Silakan <a href='login.php'>login</a> untuk melihat wishlist Anda.</p>";
}
?>
</div>


</section>

    </main>
        <!-- Blog End -->
        <!-- Footer Start -->
        <div class="container-fluid footer py-5">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="mb-4 text-white">Get In Touch</h4>
                            <a href=""><i class="fas fa-home me-2"></i> Jalan Darmo indah permai, Surabaya</a>
                            <a href=""><i class="fas fa-envelope me-2"></i> infojelajahjateng@gmail.com</a>
                            <a href=""><i class="fas fa-phone me-2"></i> +012 345 67890</a>
                            <a href="" class="mb-3"><i class="fas fa-print me-2"></i> +012 345 67890</a>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-share fa-2x text-white me-2"></i>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-instagram"></i></a>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="mb-4 text-white">Company</h4>
                            <a href=""><i class="fas fa-angle-right me-2"></i> About</a>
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
                        <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                        <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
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
        <!-- Modal WriteMe -->
        <div id="writeModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h3 id="modalTitle">Tulis Catatanmu</h3>
                <textarea id="userNote" placeholder="Tulis catatanmu di sini..."></textarea>
                <button id="saveNoteBtn">Simpan</button>
         </div>
        </div>
    </body>
</html>

<?php
// Tutup koneksi database
$conn->close();
?>