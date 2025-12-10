-- Tabel Footer untuk menyimpan informasi kontak dan social media
CREATE TABLE IF NOT EXISTS `footer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `alamat` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `fax` varchar(20) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert data default
INSERT INTO `footer` (`id`, `alamat`, `email`, `telepon`, `fax`, `facebook_url`, `twitter_url`, `instagram_url`, `linkedin_url`) VALUES
(1, 'Jalan Darmo indah permai, Surabaya', 'infojelajahjateng@gmail.com', '+012 345 67890', '+012 345 67890', '#', '#', '#', '#');
