/*
SQLyog Enterprise
MySQL - 8.0.30 : Database - wahana_edukasi
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`wahana_edukasi` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `wahana_edukasi`;

/*Table structure for table `admin_users` */

CREATE TABLE `admin_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `admin_users` */

insert  into `admin_users`(`id`,`username`,`password`,`email`,`full_name`,`created_at`,`updated_at`) values 
(1,'admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin@wahanaedu.com','Administrator','2025-12-19 21:24:36','2025-12-19 21:24:36');

/*Table structure for table `categories` */

CREATE TABLE `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `categories` */

insert  into `categories`(`id`,`name`,`slug`,`description`,`created_at`,`updated_at`) values 
(1,'Multimedia Sistem','multimedia-sistem','Kursus multimedia dan sistem informasi','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(2,'Game Development','game-development','Kursus pengembangan game dan level design','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(3,'Marketing','marketing','Kursus digital marketing dan strategi pemasaran','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(4,'Konsep Teknologi','konsep-teknologi','Pemahaman konsep dasar teknologi','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(5,'Data Science','data-science','Kursus analisis data dan machine learning','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(6,'Business & Entrepreneurship','business-entrepreneurship','Kursus bisnis dan kewirausahaan','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(7,'Design & Creativity','design-creativity','Kursus desain grafis dan kreativitas','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(8,'IT & Software','it-software','Kursus programming dan software development','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(9,'Web Development','web-development','Kursus pengembangan website','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(10,'Mobile Development','mobile-development','Kursus pengembangan aplikasi mobile','2025-12-19 21:24:36','2025-12-19 21:24:36');

/*Table structure for table `contact_messages` */

CREATE TABLE `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('unread','read','replied') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'unread',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `contact_messages` */

insert  into `contact_messages`(`id`,`name`,`email`,`subject`,`message`,`status`,`created_at`,`updated_at`) values 
(1,'coba','coba@gmail.com','coba','coba','read','2025-12-19 22:05:22','2025-12-20 12:06:39');

/*Table structure for table `course_features` */

CREATE TABLE `course_features` (
  `id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `feature_text` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `course_features_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `course_features` */

insert  into `course_features`(`id`,`course_id`,`feature_text`,`icon`,`created_at`) values 
(1,1,'8 Materi','bi-book','2025-12-19 21:24:36'),
(2,1,'40+ Siswa','bi-people','2025-12-19 21:24:36'),
(3,1,'Sertifikat','bi-award','2025-12-19 21:24:36'),
(4,9,'45 Materi','bi-book','2025-12-19 21:24:36'),
(5,9,'50+ Siswa','bi-people','2025-12-19 21:24:36'),
(6,9,'Sertifikat','bi-award','2025-12-19 21:24:36'),
(7,8,'35 Materi','bi-book','2025-12-19 21:24:36'),
(8,8,'54+ Siswa','bi-people','2025-12-19 21:24:36'),
(9,8,'Sertifikat','bi-award','2025-12-19 21:24:36'),
(10,1,'8 Materi','bi-book','2025-12-19 21:24:40'),
(11,1,'40+ Siswa','bi-people','2025-12-19 21:24:40'),
(12,1,'Sertifikat','bi-award','2025-12-19 21:24:40'),
(13,9,'45 Materi','bi-book','2025-12-19 21:24:40'),
(14,9,'50+ Siswa','bi-people','2025-12-19 21:24:40'),
(15,9,'Sertifikat','bi-award','2025-12-19 21:24:40'),
(16,8,'35 Materi','bi-book','2025-12-19 21:24:40'),
(17,8,'54+ Siswa','bi-people','2025-12-19 21:24:40'),
(18,8,'Sertifikat','bi-award','2025-12-19 21:24:40'),
(19,1,'8 Materi','bi-book','2025-12-19 21:24:43'),
(20,1,'40+ Siswa','bi-people','2025-12-19 21:24:43'),
(21,1,'Sertifikat','bi-award','2025-12-19 21:24:43'),
(22,9,'45 Materi','bi-book','2025-12-19 21:24:43'),
(23,9,'50+ Siswa','bi-people','2025-12-19 21:24:43'),
(24,9,'Sertifikat','bi-award','2025-12-19 21:24:43'),
(25,8,'35 Materi','bi-book','2025-12-19 21:24:43'),
(26,8,'54+ Siswa','bi-people','2025-12-19 21:24:43'),
(27,8,'Sertifikat','bi-award','2025-12-19 21:24:43');

/*Table structure for table `course_modules` */

CREATE TABLE `course_modules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `module_title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `module_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `duration` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_position` int DEFAULT '0',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `course_modules_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `course_modules` */

insert  into `course_modules`(`id`,`course_id`,`module_title`,`module_description`,`duration`,`order_position`,`status`,`created_at`,`updated_at`) values 
(1,1,'Pengenalan Teknologi Informasi','Memahami dasar-dasar teknologi informasi dan komunikasi','2 jam',1,'active','2025-12-20 10:00:00','2025-12-20 10:00:00'),
(2,1,'Perangkat Keras Komputer','Mengenal komponen-komponen perangkat keras komputer','3 jam',2,'active','2025-12-20 10:00:00','2025-12-20 10:00:00'),
(3,1,'Sistem Operasi','Memahami berbagai sistem operasi dan fungsinya','2.5 jam',3,'active','2025-12-20 10:00:00','2025-12-20 10:00:00'),
(4,9,'Pengenalan Digital Marketing','Dasar-dasar pemasaran digital dan strateginya','2 jam',1,'active','2025-12-20 10:00:00','2025-12-20 10:00:00'),
(5,9,'SEO dan SEM','Optimasi mesin pencari dan iklan berbayar','3 jam',2,'active','2025-12-20 10:00:00','2025-12-20 10:00:00'),
(6,8,'Konsep Dasar Game Design','Memahami prinsip-prinsip desain game','2 jam',1,'active','2025-12-20 10:00:00','2025-12-20 10:00:00'),
(7,8,'Level Design Fundamentals','Teknik mendesain level yang menarik','3 jam',2,'active','2025-12-20 10:00:00','2025-12-20 10:00:00');

/*Table structure for table `courses` */

CREATE TABLE `courses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `duration` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instructor` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_popular` tinyint(1) DEFAULT '0',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `courses` */

insert  into `courses`(`id`,`category_id`,`title`,`slug`,`description`,`price`,`duration`,`level`,`instructor`,`image`,`is_popular`,`status`,`created_at`,`updated_at`) values 
(1,4,'Konsep Teknologi','konsep-teknologi','Mempelajari konsep dasar teknologi informasi dan komunikasi yang menjadi fondasi dalam dunia digital modern.',200000.00,'8 Materi','Beginner','Ashafiul Fauzan Dharta',NULL,1,'active','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(2,8,'HTML 5 - Magang','html-5-magang','Pelajari HTML5 dari dasar hingga mahir untuk membangun website modern dan responsif.',200000.00,'Belum ada ulasan','Beginner','Ashafiul Fauzan Dharta',NULL,0,'active','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(3,1,'Workshop Audio Visual Media (Kelas B)','workshop-audio-visual-media-b','Workshop praktis membuat konten audio visual yang menarik dan profesional.',100000.00,'Belum ada ulasan','Intermediate','Ashafiul Fauzan Dharta',NULL,0,'active','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(4,2,'Workshop Produksi Game 1 (Kelas C)','workshop-produksi-game-1-c','Belajar membuat game dari konsep hingga produksi dengan tools modern.',100000.00,'Belum ada ulasan','Intermediate','Ashafiul Fauzan Dharta',NULL,0,'active','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(5,2,'Workshop Audio Visual Media (Kelas A)','workshop-audio-visual-media-a','Workshop audio visual media dengan pendekatan praktis dan project-based.',100000.00,'Belum ada ulasan','Intermediate','Ashafiul Fauzan Dharta',NULL,0,'active','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(6,1,'Piranti Multimedia Interaktif','piranti-multimedia-interaktif','Menguasai berbagai piranti dan tools untuk membuat multimedia interaktif.',100000.00,'2 ulasan','Intermediate','Ashafiul Fauzan Dharta',NULL,0,'active','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(7,2,'Workshop Produksi Game 1 (Kelas D)','workshop-produksi-game-1-d','Kelas lanjutan workshop produksi game dengan studi kasus nyata.',100000.00,'Belum ada ulasan','Advanced','Ashafiul Fauzan Dharta',NULL,0,'active','2025-12-19 21:24:36','2025-12-19 21:24:36'),
(8,2,'Game Design','game-design','Mempelajari teknik mendesain level game yang engaging dan fun to play.',100000.00,'Belum ada ulasan','Intermediate','Ashafiul Fauzan Dharta',NULL,1,'active','2025-12-19 21:24:36','2025-12-20 11:54:29'),
(9,3,'Digital Marketing','digital-marketing','Strategi digital marketing khusus untuk industri multimedia kreatif.',100000.00,'45 Materi','Beginner','Ashafiul Fauzan Dharta',NULL,1,'active','2025-12-19 21:24:36','2025-12-20 11:54:38');

/*Table structure for table `faqs` */

CREATE TABLE `faqs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_position` int DEFAULT '0',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `faqs` */

insert  into `faqs`(`id`,`question`,`answer`,`order_position`,`status`,`created_at`,`updated_at`) values 
(1,'Bagaimana cara mendaftar di platform ini?','Cukup klik tombol \"Daftar\" di pojok kanan atas, lalu isi data yang diminta. Setelah itu kami akan mengirimkan email konfirmasi email kamu. Setelah itu, kamu bisa langsung mulai belajar atau mencari kursus yang kamu inginkan.',1,'active','2025-12-19 21:26:40','2025-12-19 21:26:40'),
(2,'Apakah tersedia versi gratis dan berbayar?','Kami menyediakan versi gratis dan berbayar. Versi gratis punya akses terbatas, sementara versi berbayar memberikan kamu akses ke semua fitur premium tanpa batas.',2,'active','2025-12-19 21:26:40','2025-12-19 21:26:40'),
(3,'Bagaimana cara menghubungi tim support?','Kamu bisa menghubungi kami lewat menu \"Kontak\" di website, atau langsung kirim email ke support@domain.com. Kami berusaha balas dalam waktu 24 jam.',3,'active','2025-12-19 21:26:40','2025-12-19 21:26:40'),
(4,'coba lagi','coba lagi',4,'active','2025-12-19 21:26:40','2025-12-20 11:54:07'),
(7,'coba','coba',5,'active','2025-12-19 22:04:24','2025-12-19 22:31:37');

/*Table structure for table `newsletter_subscribers` */

CREATE TABLE `newsletter_subscribers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `subscribed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `newsletter_subscribers` */

/*Table structure for table `reviews` */

CREATE TABLE `reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `user_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` int NOT NULL,
  `review_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `reviews` */

insert  into `reviews`(`id`,`course_id`,`user_id`,`user_name`,`rating`,`review_text`,`status`,`created_at`,`updated_at`) values 
(1,1,NULL,'Ahmad Rizki',5,'Materi sangat mudah dipahami dan instruktur sangat membantu!','approved','2025-12-20 10:00:00','2025-12-20 10:00:00'),
(2,1,NULL,'Siti Nurhaliza',4,'Kursus yang bagus untuk pemula. Penjelasan sangat detail.','approved','2025-12-20 10:00:00','2025-12-20 10:00:00'),
(3,9,NULL,'Budi Santoso',5,'Sangat membantu untuk memahami digital marketing dari nol!','approved','2025-12-20 10:00:00','2025-12-20 10:00:00'),
(4,8,NULL,'Diana Puspita',5,'Materi game design sangat lengkap dan mudah diikuti.','approved','2025-12-20 10:00:00','2025-12-20 10:00:00');

/*Table structure for table `testimonials` */

CREATE TABLE `testimonials` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `testimonial` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` int DEFAULT '5',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `testimonials` */

insert  into `testimonials`(`id`,`name`,`role`,`company`,`testimonial`,`rating`,`image`,`status`,`created_at`,`updated_at`) values 
(2,'Citra Student','Web Developer','Freelancer','Guru atau instrukturnya menyampaikan materi dengan jelas dan mudah dimengerti. Sangat recommended!',5,NULL,'active','2025-12-19 21:26:25','2025-12-19 21:26:25'),
(3,'coba','Full Stack Developer','Steinlie','coba',3,'uploads/testimonials/testimonial_1766206411_69462bcb908d4.png','active','2025-12-19 22:31:08','2025-12-20 11:53:45');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
