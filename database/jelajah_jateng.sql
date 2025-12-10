-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 10:22 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jelajah_jateng`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `subjudul` varchar(255) DEFAULT NULL,
  `deskripsi_1` text DEFAULT NULL,
  `deskripsi_2` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `judul`, `subjudul`, `deskripsi_1`, `deskripsi_2`, `gambar`) VALUES
(1, 'Welcome to JelajahJateng', 'About Us', 'Website yang dibuat untuk para travellers mengetahui lebih banyak destinasi wisata di Jawa Tengah. Dimana para travellers dapat menemukan beragam destinasi wisata yang menarik, mulai candi yang kaya akan filosofinya, wisata alam dengan sejarah panjangnya, pantai dan banyak destinasi wisata yang dapat dikunjungi oleh travellers. Bagi para travellers kuliner adalah sesuatu yang wajib untuk dieksplor, Jelajah Jateng menyediakan info seputar kuliner yang menjadi ciri khas di setiap daerahnya.', 'Jelajah Jateng memanfaatkan teknologi sebagai pendukung promosi untuk pengembangan pariwisata lokal. Artikel sebagai sarana informasi seputar pariwisata meliputi: rekomendasi rute, kuliner, wawasan budaya, dan lain lain. Dengan teknologi yang semakin maju membuat Jelajah Jateng berinovasi untuk memberikan informasi yang update guna mewujudkan pengalaman menyenangkan, inspiratif dan berwawasan.', 'img/JelajahJateng.png');

-- --------------------------------------------------------

--
-- Table structure for table `destinasi`
--

CREATE TABLE `destinasi` (
  `id_destinasi` int(11) NOT NULL,
  `nama_destinasi` varchar(255) DEFAULT NULL,
  `id_kota` int(11) DEFAULT NULL,
  `id_kat` int(11) DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destinasi`
--

INSERT INTO `destinasi` (`id_destinasi`, `nama_destinasi`, `id_kota`, `id_kat`, `gambar`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Karimun Jawa', 6, 1, 'https://tse1.mm.bing.net/th/id/OIP.fDydMCQQ7DdFTLbCuc0PHgHaDk?rs=1&pid=ImgDetMain&o=7&rm=3', 'Karimun Jawa adalah gugusan kepulauan di Utara Jepara yang terkenal dengan keindahan bawah lautnya, pantai pasir putih, dan terumbu karang yang masih alami. Sangat cocok untuk snorkeling, diving, dan bersantai.', '2025-11-04 16:22:50', '2025-11-13 03:13:20'),
(2, 'Sate Buntel Mbok Galak', 2, 2, 'https://th.bing.com/th/id/OIP.WTMuGOskzFpUc2M9vlT9DwHaFj?w=229&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3', 'Sate Buntel Mbok Galak adalah kuliner legendaris di Solo. Dibuat dari daging kambing cincang yang dibungkus dengan lemak kambing, sate ini memiliki cita rasa yang khas, juicy, dan sangat lezat.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(3, 'Lawang Sewu', 1, 3, 'https://th.bing.com/th/id/OIP.QkmXXmJgs9u9L-FqdEc4eAHaEx?w=268&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3', 'Lawang Sewu adalah bangunan bersejarah di Semarang yang merupakan bekas kantor perusahaan kereta api Belanda. Arsitekturnya yang megah dengan banyak pintu dan jendela menjadikannya ikon kota yang populer.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(4, 'Candi Borobudur', 3, 3, 'https://th.bing.com/th/id/OIP.PEzMnf9CG1ZRaOMEvVU3BAHaE8?w=276&h=184&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3', 'Candi Borobudur adalah candi Buddha terbesar di dunia yang terletak di Magelang. Dibangun pada abad ke-9, Candi ini terkenal dengan arsitektur megah dan relief yang menceritakan ajaran Buddha serta sejarah Jawa kuno.', '2025-11-04 16:22:50', '2025-11-12 07:50:10'),
(5, 'Dataran Tinggi Dieng', 5, 1, 'https://tse3.mm.bing.net/th/id/OIP.P1KIOiXN4IxeMJ6F0dwRBgHaE8?rs=1&pid=ImgDetMain&o=7&rm=3', 'Dataran Tinggi Dieng adalah kawasan pegunungan di Wonosobo yang terkenal dengan keindahan alamnya, termasuk kawah, danau, dan ladang bunga. Tempat ini juga memiliki nilai sejarah dan budaya yang tinggi.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(6, 'Lumpia Gang Lombok', 1, 2, 'https://tse4.mm.bing.net/th/id/OIP.s7XiQOSKS9vnguRO4SrtmwHaE0?rs=1&pid=ImgDetMain&o=7&rm=3', 'Lumpia Gang Lombok adalah salah satu kuliner khas Semarang yang terkenal. Lumpia ini berisi rebung, telur, dan daging ayam atau udang, disajikan dengan saus kacang yang gurih dan pedas.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(7, 'Gunung Sindoro', 5, 1, 'https://3.bp.blogspot.com/-lbjBQ9Q9Wns/VbZfZALPPRI/AAAAAAAAAVE/TA72BmgM_uA/s1600/14889942296_f6cc2a4900_b.jpg', 'Gunung Sindoro adalah gunung berapi yang terletak di Wonosobo. Gunung ini populer di kalangan pendaki karena pemandangan alamnya yang indah, terutama saat matahari terbit dari puncaknya.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(8, 'Soto haji Fatimah', 6, 2, 'img/soto.png', 'Soto Haji Fatimah adalah salah satu kuliner legendaris di Solo. Soto ini terkenal dengan kuahnya yang gurih, daging ayam yang empuk, dan pelengkap seperti telur, kerupuk, dan sambal.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(9, 'Pasar Triwindu', 2, 2, 'https://zjglidcehtsqqqhbdxyp.supabase.co/storage/v1/object/public/atourin/images/destination/surakarta/pasar-triwindu-ngarsopuro-profile1640622782.png?x-image-process=image/resize,p_100,limit_1/imageslim', 'Pasar Triwindu adalah pasar tradisional yang terletak di Solo. Pasar ini terkenal dengan berbagai macam kuliner khas Solo, seperti nasi liwet, serabi, dan sate buntel. Suasana pasar yang ramai dan beragamnya pilihan makanan membuatnya menjadi tempat yang populer bagi wisatawan dan warga lokal.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(10, 'Umbul Ponggok', 7, 1, 'https://th.bing.com/th/id/R.4eea6f8eb7a6104a516553b18418139a?rik=zntST%2f97E8gTJA&riu=http%3a%2f%2fwww.dejogjaadventure.com%2fwp-content%2fuploads%2f2019%2f05%2fsnorkeling-umbul-ponggok-1024x768.jpg&ehk=G20HODcQKWRcngvaKGhl98xFmJiv2TrYMHysOr5P%2b4Y%3d&risl=&pid=ImgRaw&r=0', 'Selain dikenal sebagai tempat untuk belajar diving dan snorkeling, wisata Umbul Ponggok juga sering digunakan untuk kegiatan fotografi, atau lebih tepatnya berpoto di dalam air. Karena di kolam Superior Ponggok sendiri ada banyak spot foto yang sangat indah untuk kamu nikmati. Dengan tingkat kedalaman yang tidak terlalu dalam serta daya tarik air alam yang jernih, sangat cocok untuk kegiatan fotografi, baik untuk profesional preweding atau hanya selfie maupun wefie bersama orang terdekat.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(11, 'Candi Prambanan', 8, 3, 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/66/Yogyakarta_Indonesia_Prambanan-temple-complex-02.jpg/500px-Yogyakarta_Indonesia_Prambanan-temple-complex-02.jpg', 'Candi ini termasuk Situs Warisan Dunia UNESCO, candi Hindu terbesar di Indonesia, sekaligus salah satu candi terindah di Asia Tenggara. Arsitektur bangunan ini berbentuk tinggi dan ramping sesuai dengan arsitektur Hindu pada umumnya dengan candi Siwa sebagai candi utama memiliki ketinggian mencapai 47 meter menjulang di tengah kompleks gugusan candi-candi yang lebih kecil. Sebagai salah satu candi termegah di Asia Tenggara, candi Prambanan menjadi daya tarik kunjungan wisatawan dari seluruh dunia.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(12, 'Pantai Kartini', 4, 1, 'https://pantaikartini.com/wp-content/uploads/2023/08/Harga-Tiket-Masuk-Jam-Buka-Pantai-Kartini-1024x576.jpeg', 'Siapapun yang berkunjung ke Pantai Kartini Jepara dapat dipastikan, mata akan langsung tertuju dengan bangunan berbentuk kura-kura yang amatlah besar. Bangunan tersebut diberi nama Kura-Kura Ocean Park, yang juga menjadi ikon wisata eksotis Jepara satu ini. Didalam sinilah terdapat banyak sekali wahana rekreasi dan edukasi yang menarik untuk mengisi aktifitas wisata anda bersama keluarga disini.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(13, 'Gudeg Yu Djum', 8, 2, 'https://xplorejogja.com/wp-content/uploads/2025/07/gudeg-yu-djum-gudeg-paling-legendaris-di-jogja1751965313-1024x768.jpg', 'Gudeg Yu Djum merupakan tempat makan yang sangat terkenal di Sleman, Yogyakarta. Dengan lokasinya yang strategis di Jl. Kaliurang Km 4,5 Gg. Cokrowolo, Barek, Sleman, tempat makan ini mudah dijangkau oleh para pengunjung. Gudeg Yu Djum dikenal sebagai tempat yang menyajikan kuliner Jogja berupa gudeg dengan berbagai pilihan lauk yang beraneka-ragam.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(14, 'Benteng Pendem', 9, 3, 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c0/Benteng_Pendem_Cilacap_entrance.jpg/500px-Benteng_Pendem_Cilacap_entrance.jpg', 'Benteng Pendem Cilacap merupakan benteng pertahanan peninggalan pemerintah Hindia Belanda yang terletak di tepi pantai Cilacap, Jawa Tengah. Benteng Pendem bersebelahan dengan objek wisata Teluk Penyu dan dibangun pada tahun 1861 dan selesai tahun 1879 dengan luas wilayah 10,5 ha.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(15, 'Curug Lawe', 10, 1, 'https://assets.pikiran-rakyat.com/crop/0x0:0x0/720x0/webp/photo/2024/09/23/3257436746.jpg', 'Dari kejauhan, kamu sudah bisa melihat air terjun ini yang menyerupai benang-benang halus. Airnya jernih, segar, dan dingin banget. Dikelilingi tebing cekung membuat Curug Lawe terasa sejuk dan damai.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(16, 'Nasi Gandul Pak Memet', 1, 2, 'https://nibble-images.b-cdn.net/nibble/original_images/nasi-gandul-di-semarang-01.jpeg?class=large', 'Nasi Gandul Pak Memet bisa dibilang warung nasi gandul paling tersohor yang ada di Semarang nih. Warung makan tendaan di Jalan Dokter Cipto ini bukan hanya terkenal di kalangan warga lokal saja tapi juga para wisatawan luar kota yang berkunjung ke Semarang.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(17, 'Kota Lama Semarang', 1, 3, 'https://akcdn.detik.net.id/community/media/visual/2023/11/30/kota-lama-semarang_43.jpeg?w=250&q=', 'Kawasan Kota Lama Semarang dahulu disebut juga Oude Stad. Luas kawasan ini sekitar 31 hektare. Kawasan Kota Lama Semarang ini merupakan saksi bisu sejarah Indonesia masa kolonial Belanda lebih dari 2 abad.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(18, 'Telaga Menjer', 5, 1, 'https://media-cdn.tripadvisor.com/media/photo-s/14/3a/4b/c3/telaga-menjer-wonosobo.jpg', 'Pengunjung yang ingin menikmati keindahan di Telaga Menjer, cukup membayar tiket dengan harga yang terjangkau. Pengunjung juga dapat menikmati pemandangan dari tengah danau dengan menaiki perahu.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(19, 'Wingko Babat NN Meniko', 1, 2, 'https://image.idntimes.com/post/20240409/1712664102396-b9525602b7a0cdcf30573dba18d33241-ff24f4c730f92f593473c1ccd3f5a39c.jpg?tr=w-1200,f-webp,q-75&width=1200&format=webp&quality=75', 'Penjual wingko babat yang tertua lainnya adalah Wingko Babat NN Meniko. Sudah eksis sejak tahun 1978, usahanya sekarang dilanjutkan oleh generasi ketiga. Wingko legend ini sudah tidak perlu diragukan lagi kualitas dan rasanya.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(20, 'Pasar Kuliner Djadjanan Ndeso Tempo Doeloe', 1, 2, 'https://cdn1.katadata.co.id/media/images/thumb/2024/08/16/BRI_di_Kampoeng_Tempo_Doeloe-2024_08_16-20_50_52_8cfc6be00a341fa16a83199f0431fd0a_960x640_thumb.png', 'Pasar Kuliner Jajanan Ndeso Tempo Doeloe adalah sebuah pasar yang menyajikan puluhan menu makanan dan minuman tradisional dengan bahan baku alami serta proses memasak secara tradisional.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(21, 'Embung Manajar', 6, 1, 'https://superlive.id/storage/articles/mobile/mobile_e249799f-100a-4706-8ee1-9a2e1e000e28.jpg', 'Embung Manajar adalah objek wisata waduk di Selo Boyolali. Tempat ini ramai dikunjungi lantaran menyuguhkan panorama pedesaan asri. Lokasi Embung Manajar berada di dataran cukup tinggi, sekitar 1.700 mdpl.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(22, 'Candi Ceto', 11, 3, 'https://megaconstrucciones.net/images/monumentos/foto3/ceto-temple.jpg', 'Candi Ceto adalah candi agama Hindu yang terletak di lereng Gunung lawu, Kabupaten Karanganyar. Candi ini dibangun pada abad ke-15 Masehi, pada masa kerjaan majapahit.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(23, 'Air Terjun Pringgodani', 11, 1, 'https://bob.kemenparekraf.go.id/wp-content/uploads/2023/04/pringgodani.jpg', 'Air Terjun Pringgodani adalah salah satu objek wisata air terjun di kabupaten Karanganyar. Air Terjun Pringgodani Tawangmangu memiliki keindahan yang tak dapat ditawar serta menyimpan sejarah dibaliknya.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(24, 'Bukit Sekipan', 11, 3, 'https://www.visitklaten.com/wp-content/uploads/2018/11/objek-bukit-sekipan.jpg', 'Tempat wisata dengan spot foto keren dan kekinian sering kali ditujukan untuk anak muda. Selain spot foto keren, tempat wisata di perbukitan Tawangmangu Karanganyar ini menawarkan beragam permainan.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(25, 'Gunung Telomoyo', 3, 1, 'https://getlost.id/wp-content/uploads/2021/01/sunsettelomoyo_1887508234.jpg', 'Gunung Telomoyo adalah gunung yang terletak di Desa Pandean, Kecamatan Ngablak, Kabupaten Magelang. Gunung ini memiliki ketinggian 1.894 mdpl dan merupakan gunung api yang berbentuk strato.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(26, 'Puunee Wild River Restaurant', 3, 2, 'https://i.pinimg.com/originals/8b/bc/e1/8bbce1c257f2e5c374c0b9e3e32d6289.jpg', 'Puunee wild river restaurant adalah restoran dengan hidangan andalan yang lezat dan terletak di sebuah teras unik dengan pemandangan paling indah di Provinsi Magelang.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(27, 'Air Terjun Kedung Kayang', 3, 1, 'https://tse3.mm.bing.net/th/id/OIP.Ua-7iFkPszz5FAlzO0lj_AHaE8?rs=1&pid=ImgDetMain&o=7&rm=3', 'Air Terjun Kedung Kayang adalah salah satu air terjun tertinggi di Jawa Tengah, terletak di Magelang, dan menawarkan pemandangan alam yang menakjubkan serta pengalaman trekking yang menarik.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(28, 'Saloka Theme Park', 1, 3, 'https://www.salokapark.com/build/assets/tentang_image.cec428ce.jpg', 'Saloka adalah taman rekreasi tematik keluarga di Jawa Tengah yang mengusung konsep kearifan lokal. Berdiri di atas lahan seluas 12 Hektare, memiliki 25 wahana permainan.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(29, 'Rosella Easy Dining', 8, 2, 'https://media-cdn.tripadvisor.com/media/photo-s/07/20/6a/ab/alamanda-bed-breakfast.jpg', 'Dikenal juga sebagai the sawah jogja resto karena memang dikelilingi dengan suasana persawahan yang sejuk. Pemandangan alam memang menjadi daya tarik restoran Jogja ini.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(30, 'The Park Mall', 2, 3, 'https://mall.theparksolo.com/cni-content/uploads/modules/slider/20181019102628.jpg', 'The Park Mall Solo merupakan pusat perbelanjaan modern yang menjadi pusat perbelanjaan masyarakat di kawasan Solo Baru, Jawa Tengah.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(31, 'Museum Ranggawarsita', 1, 3, 'https://diswaysolo.id/wp-content/uploads/2025/02/1732243377_d49371ccf8cb0d9ed346-400x225.jpeg', 'Museum Ranggawarsita merupakan museum terbesar dan terlengkap di Jawa Tengah. Museum ini memiliki koleksi sejarah, alam, arkeologi, kebudayaan, era pembangunan dan wawasan nusantara.', '2025-11-04 16:22:50', '2025-11-04 16:22:50'),
(32, 'D Kambodja Heritage Dapur Ndeso Anne Avantie', 1, 2, 'https://cdn0-production-images-kly.akamaized.net/rlKLUdP3SDKAjA-DlT4EjrWd1qQ=/0x0:1033x1033/640x640/filters:quality(75):strip_icc()/kly-media-production/medias/3413619/original/075647800_1616982092-164530044_184391263296612_9098347079751896972_n.jpg', 'D Kambodja Heritage Dapur Ndeso Anne Avantie merupakan restoran bernuansa tradisional yang mengusung konsep kuliner dan budaya Jawa dalam satu tempat.', '2025-11-04 16:22:50', '2025-11-04 16:22:50');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id_favorite` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_destinasi` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id_favorite`, `id_user`, `id_destinasi`) VALUES
(5, 2, 4),
(6, 2, 24),
(14, 5, 4),
(13, 5, 15),
(12, 5, 32),
(11, 6, 14),
(10, 6, 23),
(15, 9, 21);

-- --------------------------------------------------------

--
-- Table structure for table `footer`
--

CREATE TABLE `footer` (
  `id` int(11) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `fax` varchar(20) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer`
--

INSERT INTO `footer` (`id`, `alamat`, `email`, `telepon`, `fax`, `facebook_url`, `twitter_url`, `instagram_url`, `linkedin_url`) VALUES
(1, 'Jalan Darmo permai indah, Surabaya', 'infojelajahjateng@gmail.com', '+012 345 67890', '+62 85853629814', 'https://www.instagram.com/fakeplasticyogs/', 'https://www.instagram.com/fakeplasticyogs/', 'https://www.instagram.com/fakeplasticyogs/', 'https://www.instagram.com/fakeplasticyogs/');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kat` int(11) NOT NULL,
  `nama_kategori` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kat`, `nama_kategori`) VALUES
(1, 'alam'),
(2, 'kuliner'),
(3, 'perkotaan');

-- --------------------------------------------------------

--
-- Table structure for table `kota`
--

CREATE TABLE `kota` (
  `id_kota` int(11) NOT NULL,
  `nama_kota` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kota`
--

INSERT INTO `kota` (`id_kota`, `nama_kota`) VALUES
(1, 'Semarang'),
(2, 'Solo'),
(3, 'Magelang'),
(4, 'Jepara'),
(5, 'Wonosobo'),
(6, 'Boyolali'),
(7, 'Klaten'),
(8, 'Cilacap'),
(9, 'Kendal'),
(10, 'Karanganyar'),
(11, 'Dieng'),
(12, 'Blora');

-- --------------------------------------------------------

--
-- Table structure for table `team`
--

CREATE TABLE `team` (
  `id_team` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nim` varchar(50) DEFAULT NULL,
  `posisi` varchar(100) DEFAULT NULL COMMENT 'Founder, Co-Founder, Developer, etc',
  `foto` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `urutan` int(11) DEFAULT 0 COMMENT 'Untuk sorting tampilan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `team`
--

INSERT INTO `team` (`id_team`, `nama`, `nim`, `posisi`, `foto`, `facebook`, `twitter`, `instagram`, `linkedin`, `urutan`) VALUES
(1, 'Nailah Herda Zahrani', '24051214041', 'Founder', 'img/rani.jpg', '', '', '', '', 1),
(2, 'Anastasya Islami', '24051214048', 'Co-Founder', 'img/WhatsApp Image 2025-09-30 at 15.02.58_f6bf2aef.jpg', '', '', '', '', 2),
(3, 'Ainurrohman Prayoga Jati', '24051214066', 'Developer', 'img/ygaaa.jpeg', '', '', '', '', 3);

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_destinasi` int(11) DEFAULT NULL,
  `rating` tinyint(4) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `ulasan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('pending','diterima','ditolak') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_user`, `id_destinasi`, `rating`, `ulasan`, `created_at`, `status`) VALUES
(1, 4, 27, 4, 'keren banget!', '2025-11-13 01:57:27', 'pending'),
(2, 5, 27, 3, 'tempatnya bersih', '2025-11-13 01:57:27', 'pending'),
(3, 6, 27, 5, 'hai anaxa', '2025-11-13 01:57:27', 'pending'),
(4, 5, 23, 5, 'kerennyo', '2025-11-13 01:57:27', 'pending'),
(5, 5, 25, 5, 'dingin', '2025-11-13 01:57:27', 'pending'),
(6, 5, 7, 5, 'mau kesana lagi', '2025-11-13 01:57:27', 'pending'),
(7, 5, 1, 5, 'bagus pantainya', '2025-11-13 01:57:27', 'pending'),
(8, 5, 2, 4, 'enak', '2025-11-13 01:57:27', 'pending'),
(9, 5, 6, 5, 'enak lumpianya', '2025-11-13 01:57:27', 'pending'),
(10, 7, 3, 5, 'waw', '2025-11-13 01:57:27', 'pending'),
(11, 8, 14, 4, 'keren', '2025-11-13 03:13:47', 'diterima'),
(12, 5, 4, 5, 'candinya bagus', '2025-11-26 20:01:47', 'diterima');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `role` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `role`, `email`, `password`, `nama_lengkap`) VALUES
(1, 'admin', 'admin@gmail.com', '12345678', 'Administrator'),
(2, 'user', 'yoga@gmail.com', '12345678', 'yogaainur'),
(3, 'user', 'hosea@gmail.com', '12345678', 'hosea'),
(4, 'user', 'hosea12@gmail.com', '1234', 'hoseaanu'),
(5, 'user', 'anaxa@gmail.com', '1234', 'anaxa'),
(6, 'user', 'aglea@gmail.com', '1234', 'aglea'),
(7, 'user', 'mem@gmail.com', '12345678', 'cyrene'),
(8, 'user', 'rusdi@gmail.com', '1234', 'rusdi'),
(9, 'user', 'vecna@gmail.com', '1234', 'vecna'),
(10, 'admin', 'zandar@gmail.com', '12345678', 'adminamphoreus'),
(11, 'admin', 'kingyuan@gmail.com', '12345678', 'adminloufu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `destinasi`
--
ALTER TABLE `destinasi`
  ADD PRIMARY KEY (`id_destinasi`),
  ADD KEY `fk_destinasi_kota` (`id_kota`),
  ADD KEY `fk_destinasi_kategori` (`id_kat`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id_favorite`),
  ADD UNIQUE KEY `unique_favorite` (`id_user`,`id_destinasi`),
  ADD KEY `id_destinasi` (`id_destinasi`);

--
-- Indexes for table `footer`
--
ALTER TABLE `footer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kat`);

--
-- Indexes for table `kota`
--
ALTER TABLE `kota`
  ADD PRIMARY KEY (`id_kota`);

--
-- Indexes for table `team`
--
ALTER TABLE `team`
  ADD PRIMARY KEY (`id_team`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `fk_user_ulasan` (`id_user`),
  ADD KEY `fk_destinasi_ulasan` (`id_destinasi`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `destinasi`
--
ALTER TABLE `destinasi`
  MODIFY `id_destinasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id_favorite` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `footer`
--
ALTER TABLE `footer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kota`
--
ALTER TABLE `kota`
  MODIFY `id_kota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `team`
--
ALTER TABLE `team`
  MODIFY `id_team` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `destinasi`
--
ALTER TABLE `destinasi`
  ADD CONSTRAINT `fk_destinasi_kategori` FOREIGN KEY (`id_kat`) REFERENCES `kategori` (`id_kat`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_destinasi_kota` FOREIGN KEY (`id_kota`) REFERENCES `kota` (`id_kota`) ON UPDATE CASCADE;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`id_destinasi`) REFERENCES `destinasi` (`id_destinasi`) ON DELETE CASCADE;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `fk_destinasi_ulasan` FOREIGN KEY (`id_destinasi`) REFERENCES `destinasi` (`id_destinasi`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user_ulasan` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE;
COMMIT;

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id_wishlist` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `destinasi` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `estimasi_harga` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_wishlist`),
  KEY `fk_wishlist_user` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;