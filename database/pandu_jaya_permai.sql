-- ============================================================
-- Database : pandu_jaya_permai
-- Project  : Company Profile + Backend Admin (Laravel)
-- Login    : admin@pandujaya.com / admin12345
-- Cara     : Import file ini lewat phpMyAdmin (tab Import)
-- ============================================================

CREATE DATABASE IF NOT EXISTS `pandu_jaya_permai` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pandu_jaya_permai`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `articles`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `galleries`;
DROP TABLE IF EXISTS `company_profiles`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `slug` varchar(190) NOT NULL,
  `excerpt` varchar(300) DEFAULT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_user_id_foreign` (`user_id`),
  CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `category` varchar(60) NOT NULL,
  `description` text NOT NULL,
  `price` int unsigned NOT NULL DEFAULT '0',
  `price_unit` varchar(30) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `company_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `category` varchar(40) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(60) NOT NULL,
  `value` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('2026_01_01_000001_create_users_table', 1),
('2026_01_01_000002_create_articles_table', 1),
('2026_01_01_000003_create_products_table', 1),
('2026_01_01_000004_create_galleries_table', 1),
('2026_01_01_000005_create_company_profiles_table', 1),
('2026_01_01_000006_create_settings_table', 1);

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@pandujaya.com', '$2y$12$JximfvjIAkIqB8.Y7Z0l2eFDBmA80fpiBaLRdWKJ1fl4aCOMYebmq', '2026-12-06 13:00:00', '2026-12-06 13:00:00');

INSERT INTO `settings` (`key`, `value`) VALUES
('site_name', 'Pandu Jaya Permai Sport Center'),
('tagline', 'Tempat olahraga nyaman untuk keluarga, komunitas, dan sekolah'),
('address', 'Jl. Pandu Raya No. 10, Jakarta (ubah alamat sesuai lokasi sebenarnya)'),
('phone', '021-5555-0100'),
('whatsapp', '6281234567890'),
('email', 'info@pandujayapermai.com'),
('opening_hours', 'Setiap hari, 08.00 - 23.00 WIB'),
('instagram', 'pandujayapermai'),
('maps_url', '');

INSERT INTO `company_profiles` (`title`, `category`, `content`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('Tentang Pandu Jaya Permai', 'Tentang Kami', 'Pandu Jaya Permai Sport Center adalah pusat olahraga yang menyediakan lapangan dan fasilitas berkualitas untuk futsal, badminton, basket, dan mini soccer. Kami melayani penyewaan harian, bulanan, hingga penyelenggaraan turnamen untuk komunitas, perusahaan, dan sekolah.', 1, 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
('Visi', 'Visi', 'Menjadi sport center pilihan utama yang mendorong gaya hidup sehat, sportif, dan penuh kebersamaan bagi masyarakat.', 2, 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
('Misi', 'Misi', '1. Menyediakan lapangan dan fasilitas olahraga yang bersih, aman, dan terawat.\n2. Memberikan pelayanan reservasi yang mudah dan ramah.\n3. Mendukung pembinaan atlet muda dan komunitas olahraga lokal.\n4. Menyelenggarakan event dan turnamen yang kompetitif dan menyenangkan.', 3, 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
('Sejarah Singkat', 'Sejarah', 'Berawal dari satu lapangan futsal sederhana, Pandu Jaya Permai terus berkembang menambah lapangan badminton, basket, dan area pendukung seperti kantin dan ruang ganti, seiring tingginya minat masyarakat terhadap olahraga.', 4, 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
('Kenapa Memilih Kami', 'Keunggulan', 'Lapangan berstandar baik, pencahayaan terang, harga bersahabat, lokasi mudah dijangkau, dan staf yang siap membantu Anda setiap hari.', 5, 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00');

INSERT INTO `products` (`name`, `category`, `description`, `price`, `price_unit`, `is_active`, `created_at`, `updated_at`) VALUES
('Lapangan Futsal Indoor', 'Lapangan Futsal', 'Lapangan futsal indoor dengan lantai vinyl berkualitas, pencahayaan LED, dan jaring pengaman. Cocok untuk latihan rutin maupun pertandingan persahabatan.', 150000, 'jam', 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
('Lapangan Futsal Sintetis', 'Lapangan Futsal', 'Lapangan futsal rumput sintetis dengan permukaan empuk dan aman bagi pemain. Tersedia paket sewa bulanan untuk komunitas.', 130000, 'jam', 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
('Lapangan Badminton', 'Lapangan Badminton', 'Lapangan badminton berlantai karpet standar dengan pencahayaan merata dan ventilasi baik. Bisa sewa per jam atau per bulan.', 50000, 'jam', 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
('Lapangan Basket', 'Lapangan Basket', 'Lapangan basket ukuran standar dengan ring kokoh dan lantai anti-selip untuk latihan maupun pertandingan.', 120000, 'jam', 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
('Mini Soccer', 'Mini Soccer', 'Lapangan mini soccer outdoor dengan rumput sintetis dan lampu sorot untuk permainan malam hari.', 250000, 'jam', 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
('Kantin & Ruang Ganti', 'Fasilitas Pendukung', 'Kantin dengan makanan dan minuman segar, ruang ganti, kamar mandi bersih, dan area parkir luas bagi pengunjung.', 0, NULL, 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
('Paket Turnamen & Event', 'Event & Turnamen', 'Layanan penyelenggaraan turnamen, gathering perusahaan, dan acara sekolah lengkap dengan panitia, wasit, dan perlengkapan.', 0, NULL, 1, '2026-12-06 13:00:00', '2026-12-06 13:00:00');

INSERT INTO `articles` (`user_id`, `title`, `slug`, `excerpt`, `content`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'Tips Memilih Lapangan Futsal yang Nyaman', 'tips-memilih-lapangan-futsal-yang-nyaman', 'Lantai, pencahayaan, dan sirkulasi udara menentukan kenyamanan bermain. Berikut hal yang perlu diperhatikan.', 'Memilih lapangan futsal bukan hanya soal harga. Perhatikan jenis lantai agar tidak licin dan aman bagi sendi, pastikan pencahayaan merata, serta cek sirkulasi udara supaya permainan tetap nyaman.\n\nSelain itu, pilih tempat yang memiliki fasilitas pendukung seperti ruang ganti, toilet bersih, dan parkir luas. Di Pandu Jaya Permai, semua fasilitas tersebut tersedia untuk Anda.', 'published', '2026-12-06 13:00:00', '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
(1, 'Manfaat Rutin Berolahraga Bersama Komunitas', 'manfaat-rutin-berolahraga-bersama-komunitas', 'Olahraga bersama komunitas membuat kita lebih disiplin, semangat, dan punya banyak teman baru.', 'Berolahraga bersama komunitas terbukti membantu menjaga konsistensi. Ada rasa tanggung jawab untuk hadir, ada teman untuk saling menyemangati, dan suasana yang lebih menyenangkan.\n\nKomunitas futsal, badminton, maupun basket dapat memanfaatkan paket sewa bulanan kami dengan harga lebih hemat.', 'published', '2026-12-06 13:00:00', '2026-12-06 13:00:00', '2026-12-06 13:00:00'),
(1, 'Jadwal dan Cara Reservasi Lapangan', 'jadwal-dan-cara-reservasi-lapangan', 'Reservasi lapangan mudah: hubungi admin via WhatsApp, pilih jam, lalu lakukan konfirmasi.', 'Untuk memesan lapangan, hubungi admin melalui WhatsApp atau telepon, sebutkan jenis lapangan, tanggal, dan jam yang diinginkan. Setelah jadwal tersedia, lakukan konfirmasi pembayaran agar jadwal Anda terkunci.\n\nJam operasional kami setiap hari mulai pukul 08.00 hingga 23.00 WIB.', 'draft', NULL, '2026-12-06 13:00:00', '2026-12-06 13:00:00');

SET FOREIGN_KEY_CHECKS = 1;
