-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: pandu_jaya_permai
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_user_id_foreign` (`user_id`),
  CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,1,'Tips Memilih Lapangan Futsal yang Nyaman','tips-memilih-lapangan-futsal-yang-nyaman','Lantai, pencahayaan, dan sirkulasi udara menentukan kenyamanan bermain. Berikut hal yang perlu diperhatikan.','Memilih lapangan futsal bukan hanya soal harga. Perhatikan jenis lantai agar tidak licin dan aman bagi sendi, pastikan pencahayaan merata, serta cek sirkulasi udara supaya permainan tetap nyaman.\r\n\r\nSelain itu, pilih tempat yang memiliki fasilitas pendukung seperti ruang ganti, toilet bersih, dan parkir luas. Di Pandu Jaya Permai, semua fasilitas tersebut tersedia untuk Anda.','uploads/articles/1b94d902-7b3b-4ef7-973a-fc268a63c357.jpg','published','2026-12-06 06:00:00','2026-12-06 06:00:00','2026-12-06 06:17:19'),(2,1,'Manfaat Rutin Berolahraga Bersama Komunitas','manfaat-rutin-berolahraga-bersama-komunitas','Olahraga bersama komunitas membuat kita lebih disiplin, semangat, dan punya banyak teman baru.','Berolahraga bersama komunitas terbukti membantu menjaga konsistensi. Ada rasa tanggung jawab untuk hadir, ada teman untuk saling menyemangati, dan suasana yang lebih menyenangkan.\r\n\r\nKomunitas futsal, badminton, maupun basket dapat memanfaatkan paket sewa bulanan kami dengan harga lebih hemat.','uploads/articles/03134284-3574-4aae-ac25-b7b8a6bfde96.jpg','published','2026-12-06 06:00:00','2026-12-06 06:00:00','2026-12-06 06:20:48'),(3,1,'Jadwal dan Cara Reservasi Lapangan','jadwal-dan-cara-reservasi-lapangan','Reservasi lapangan mudah: hubungi admin via WhatsApp, pilih jam, lalu lakukan konfirmasi.','Untuk memesan lapangan, hubungi admin melalui WhatsApp atau telepon, sebutkan jenis lapangan, tanggal, dan jam yang diinginkan. Setelah jadwal tersedia, lakukan konfirmasi pembayaran agar jadwal Anda terkunci.\r\n\r\nJam operasional kami setiap hari mulai pukul 08.00 hingga 23.00 WIB.','uploads/articles/460dad66-24b8-4e0d-ae31-2778bb11a1b0.jpg','draft',NULL,'2026-12-06 06:00:00','2026-12-06 06:21:20');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_profiles`
--

DROP TABLE IF EXISTS `company_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_profiles`
--

LOCK TABLES `company_profiles` WRITE;
/*!40000 ALTER TABLE `company_profiles` DISABLE KEYS */;
INSERT INTO `company_profiles` VALUES (1,'Tentang Pandu Jaya Permai','Tentang Kami','Pandu Jaya Permai Sport Center adalah pusat olahraga yang menyediakan lapangan dan fasilitas berkualitas untuk futsal, badminton, basket, dan mini soccer. Kami melayani penyewaan harian, bulanan, hingga penyelenggaraan turnamen untuk komunitas, perusahaan, dan sekolah.',NULL,1,1,'2026-12-06 06:00:00','2026-12-06 06:00:00'),(2,'Visi','Visi','Menjadi sport center pilihan utama yang mendorong gaya hidup sehat, sportif, dan penuh kebersamaan bagi masyarakat.',NULL,2,1,'2026-12-06 06:00:00','2026-12-06 06:00:00'),(3,'Misi','Misi','1. Menyediakan lapangan dan fasilitas olahraga yang bersih, aman, dan terawat.\n2. Memberikan pelayanan reservasi yang mudah dan ramah.\n3. Mendukung pembinaan atlet muda dan komunitas olahraga lokal.\n4. Menyelenggarakan event dan turnamen yang kompetitif dan menyenangkan.',NULL,3,1,'2026-12-06 06:00:00','2026-12-06 06:00:00'),(4,'Sejarah Singkat','Sejarah','Berawal dari satu lapangan futsal sederhana, Pandu Jaya Permai terus berkembang menambah lapangan badminton, basket, dan area pendukung seperti kantin dan ruang ganti, seiring tingginya minat masyarakat terhadap olahraga.',NULL,4,1,'2026-12-06 06:00:00','2026-12-06 06:00:00'),(5,'Kenapa Memilih Kami','Keunggulan','Lapangan berstandar baik, pencahayaan terang, harga bersahabat, lokasi mudah dijangkau, dan staf yang siap membantu Anda setiap hari.',NULL,5,1,'2026-12-06 06:00:00','2026-12-06 06:00:00');
/*!40000 ALTER TABLE `company_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES (1,'Kolam','-','uploads/galleries/b824597c-e3c2-4e0b-b277-f1af8511161d.jpg','2026-12-06 06:14:20','2026-12-06 06:14:20'),(2,'Lapangan Batminton','-','uploads/galleries/6d9390f8-af73-4c79-9454-dd5c8d36d824.jpg','2026-12-06 06:14:51','2026-12-06 06:14:51'),(3,'Lapangan futsal','-','uploads/galleries/dc9068fc-2b44-40ad-b6ec-9870b6dc3cbb.jpg','2026-12-06 06:15:18','2026-12-06 06:15:18'),(4,'Kantin','-','uploads/galleries/de008234-75c8-419c-846f-8615965e3df1.jpg','2026-12-06 06:15:43','2026-12-06 06:15:43'),(5,'Profile Gedung','-','uploads/galleries/2c11dbcf-6db7-4021-8bcf-a8cf4479bca6.jpg','2026-12-06 06:16:15','2026-12-06 06:16:15'),(6,'Gedung','-','uploads/galleries/b3c0d153-5e96-4762-a84c-4d6c3d623b1e.jpg','2026-12-06 07:38:21','2026-12-06 07:38:21'),(7,'admin','-','uploads/galleries/38d55302-c029-4b3f-a6db-adfec79e0e3a.jpg','2026-12-06 07:38:52','2026-12-06 07:38:52'),(8,'pintu kolam','-','uploads/galleries/29d4218c-230c-40d8-8052-5ca064743b5e.jpg','2026-12-06 07:39:15','2026-12-06 07:39:15');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026_01_01_000001_create_users_table',1),(2,'2026_01_01_000002_create_articles_table',1),(3,'2026_01_01_000003_create_products_table',1),(4,'2026_01_01_000004_create_galleries_table',1),(5,'2026_01_01_000005_create_company_profiles_table',1),(6,'2026_01_01_000006_create_settings_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int unsigned NOT NULL DEFAULT '0',
  `price_unit` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Lapangan Futsal','Lapangan Futsal','Lapangan futsal dengan lantai vinyl berkualitas, pencahayaan LED, dan jaring pengaman. Cocok untuk latihan rutin maupun pertandingan persahabatan.',150000,'jam','uploads/products/239243c3-0ac4-454f-9c90-31e612fa1f72.jpg',1,'2026-12-06 06:00:00','2026-12-06 06:05:11'),(2,'Lapangan Futsal Sintetis','Lapangan Futsal','Lapangan futsal rumput sintetis dengan permukaan empuk dan aman bagi pemain. Tersedia paket sewa bulanan untuk komunitas.',130000,'jam','uploads/products/103539b9-78b7-4a95-a627-c7bd03b0e4f1.jpg',1,'2026-12-06 06:00:00','2026-12-06 06:05:28'),(3,'Lapangan Badminton','Lapangan Badminton','Lapangan badminton berlantai karpet standar dengan pencahayaan merata dan ventilasi baik. Bisa sewa per jam atau per bulan.',50000,'jam','uploads/products/994bc118-70f1-4c20-96e1-9217f08a72f6.jpg',1,'2026-12-06 06:00:00','2026-12-06 06:05:44'),(6,'Kantin & Ruang Ganti','Fasilitas Pendukung','Kantin dengan makanan dan minuman segar, ruang ganti, kamar mandi bersih, dan area parkir luas bagi pengunjung.',0,NULL,'uploads/products/6e51f07d-dd8c-4d8f-8ec1-ccaed0387c9f.jpg',1,'2026-12-06 06:00:00','2026-12-06 06:06:15'),(8,'turnamen futsal','Event & Turnamen','Kolam renang adalah konstruksi atau wadah berisi air bersih olahan yang dirancang untuk berenang, olahraga air, terapi, atau rekreasi',35,'1 jam','uploads/products/7d1e407e-3104-4889-b569-594d0dbec9d1.jpg',1,'2026-12-06 06:11:39','2026-12-06 07:40:20');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_name','Pandu Jaya Permai Sport Center'),(2,'tagline','Tempat olahraga nyaman untuk keluarga, komunitas, dan sekolah'),(3,'address','Jl.  Pinang Raya No.21, Pamulang Tim., Kec. Pamulang, kota Tangerang Selatan, Banten 15417'),(4,'phone','081338064611'),(5,'whatsapp','6281338064611'),(6,'email','irfansuardy688@gmail.com'),(7,'opening_hours','Setiap hari, 08.00 - 00.00 WIB'),(8,'instagram','pandujayapermai'),(9,'maps_url','https://share.google/vkDCQi5sPGY2ufRI6');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@pandujaya.com','$2y$12$JximfvjIAkIqB8.Y7Z0l2eFDBmA80fpiBaLRdWKJ1fl4aCOMYebmq','2026-12-06 06:00:00','2026-12-06 06:00:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 19:37:01
