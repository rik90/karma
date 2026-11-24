/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: dkarma_db
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `admin_activity_logs`
--

DROP TABLE IF EXISTS `admin_activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint(20) unsigned NOT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(50) NOT NULL,
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_admin_logs_admin` (`admin_id`),
  KEY `idx_admin_logs_module_action` (`module`,`action`),
  CONSTRAINT `fk_admin_logs_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_activity_logs`
--

LOCK TABLES `admin_activity_logs` WRITE;
/*!40000 ALTER TABLE `admin_activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `admin_activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('super_admin','catalog_manager','order_operator','purohit_coordinator') NOT NULL DEFAULT 'order_operator',
  `avatar_url` varchar(500) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime(3) DEFAULT NULL,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  `deleted_at` datetime(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admins_email` (`email`),
  KEY `idx_admins_role_active` (`role`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES
(1,'Super Admin','admin@karma.local','$2y$10$P/EqvQ3gVmpkoE/MX1IdNePpg22mblIhGxoDfakAU26P4jMgHMeve','super_admin',NULL,'+919830000001',1,'2026-11-24 20:42:47.000','2026-11-24 17:33:15.000','2026-11-25 02:12:47.660',NULL),
(2,'Catalog Manager','catalog@karma.local','$2y$10$P/EqvQ3gVmpkoE/MX1IdNePpg22mblIhGxoDfakAU26P4jMgHMeve','catalog_manager',NULL,'+919830000002',1,NULL,'2026-11-24 17:33:15.000','2026-11-25 00:27:38.070',NULL),
(3,'Order Operator','operator@karma.local','$2y$10$P/EqvQ3gVmpkoE/MX1IdNePpg22mblIhGxoDfakAU26P4jMgHMeve','order_operator',NULL,'+919830000003',1,NULL,'2026-11-24 17:33:15.000','2026-11-25 00:27:38.070',NULL),
(4,'Purohit Coordinator','purohit@karma.local','$2y$10$P/EqvQ3gVmpkoE/MX1IdNePpg22mblIhGxoDfakAU26P4jMgHMeve','purohit_coordinator',NULL,'+919830000004',1,NULL,'2026-11-24 17:33:15.000','2026-11-25 00:27:38.070',NULL);
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `app_settings`
--

DROP TABLE IF EXISTS `app_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(80) NOT NULL,
  `setting_value` text NOT NULL,
  `setting_type` enum('string','number','boolean','json') NOT NULL DEFAULT 'string',
  `description` varchar(255) DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settings_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `app_settings`
--

LOCK TABLES `app_settings` WRITE;
/*!40000 ALTER TABLE `app_settings` DISABLE KEYS */;
INSERT INTO `app_settings` VALUES
(1,'delivery_sla_en','We are ready to deliver your Trusted Puja Kit within 2 to 3 days at your door','string','Delivery SLA text in English',1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(2,'delivery_sla_bn','আমরা ২ থেকে ৩ দিনের মধ্যে আপনার দ্বারে খাঁটি পূজা কিট পৌঁছে দিতে প্রস্তুত','string','Delivery SLA text in Bengali',1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(3,'min_order_free_delivery','999.00','number','Minimum order amount for free delivery (INR)',1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(4,'base_delivery_fee','49.00','number','Standard delivery charge (INR)',1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(5,'support_phone','+91 98300 12345','string','Customer support phone number',1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(6,'support_whatsapp','+91 98300 12345','string','Customer support WhatsApp number',1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(7,'maintenance_mode','0','boolean','Maintenance mode flag (0 = active, 1 = maintenance)',1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000');
/*!40000 ALTER TABLE `app_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `app_translations`
--

DROP TABLE IF EXISTS `app_translations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_translations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lang` enum('en','bn') NOT NULL,
  `namespace` varchar(50) NOT NULL DEFAULT 'common',
  `translation_key` varchar(120) NOT NULL,
  `translation_value` text NOT NULL,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_translations_lang_key` (`lang`,`namespace`,`translation_key`),
  KEY `idx_translations_lang_ns` (`lang`,`namespace`)
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `app_translations`
--

LOCK TABLES `app_translations` WRITE;
/*!40000 ALTER TABLE `app_translations` DISABLE KEYS */;
INSERT INTO `app_translations` VALUES
(1,'en','welcome','welcome.title','Welcome to Karma','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(2,'bn','welcome','welcome.title','কর্মে আপনাকে স্বাগতম','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(3,'en','welcome','welcome.subtitle','Your most trusted Dashakarma Kit delivery Partner','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(4,'bn','welcome','welcome.subtitle','আপনার সবচেয়ে বিশ্বস্ত দশকর্মা সামগ্রী ডেলিভারি পার্টনার','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(5,'en','welcome','welcome.choose_language','Choose your Language','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(6,'bn','welcome','welcome.choose_language','আপনার ভাষা নির্বাচন করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(7,'en','utilities','util.panjika','Bengali Panjika','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(8,'bn','utilities','util.panjika','বাংলা পঞ্জিকা','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(9,'en','utilities','util.horoscope','Daily Horoscope','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(10,'bn','utilities','util.horoscope','দৈনিক রাশিফল','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(11,'en','utilities','util.calendar','Bengali Calendar','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(12,'bn','utilities','util.calendar','বাংলা ক্যালেন্ডার','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(13,'en','choice','choice.headline','Select your puja kit or upload your custom puja list','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(14,'bn','choice','choice.headline','আপনার পূজা কিট বেছে নিন অথবা নিজস্ব ফর্দ আপলোড করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(15,'en','choice','choice.btn_select_kit','Select Your Puja Kit','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(16,'bn','choice','choice.btn_select_kit','আপনার পূজা কিট নির্বাচন করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(17,'en','choice','choice.btn_upload_list','Upload Custom puja List','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(18,'bn','choice','choice.btn_upload_list','পূজার নিজস্ব ফর্দ আপলোড করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(19,'en','choice','choice.sub_caption','Ganesh Puja, Laxmi Puja, Durga Puja, Kali Puja, Satya Narayan Puja and Others ..','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(20,'bn','choice','choice.sub_caption','গণেশ পূজা, লক্ষ্মী পূজা, দুর্গা পূজা, কালী পূজা, সত্যনারায়ণ পূজা এবং অন্যান্য ..','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(21,'en','choice','sla.banner','We are ready to deliver your Trusted Puja Kit within 2 to 3 days at your door','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(22,'bn','choice','sla.banner','আমরা ২ থেকে ৩ দিনের মধ্যে আপনার দ্বারে খাঁটি পূজা কিট পৌঁছে দিতে প্রস্তুত','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(23,'en','catalog','catalog.all_puja_kit','All Puja Kit','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(24,'bn','catalog','catalog.all_puja_kit','সকল পূজা কিট','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(25,'en','catalog','catalog.check_inside','Check Inside the kit','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(26,'bn','catalog','catalog.check_inside','কিটের ভিতরের সামগ্রী দেখুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(27,'en','catalog','catalog.other_kriya_karma','Other Kriya Karma','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(28,'bn','catalog','catalog.other_kriya_karma','অন্যান্য ক্রিয়া কর্ম','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(29,'en','catalog','detail.select_kit_type','Select Puja kit type','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(30,'bn','catalog','detail.select_kit_type','পূজা কিটের ধরণ নির্বাচন করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(31,'en','catalog','detail.download_list','Download Puja List','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(32,'bn','catalog','detail.download_list','পূজার ফর্দ ডাউনলোড করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(33,'en','catalog','detail.view_kit_details','View Kit Details','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(34,'bn','catalog','detail.view_kit_details','কিটের বিস্তারিত দেখুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(35,'en','catalog','detail.inside_the_kit','Inside the kit','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(36,'bn','catalog','detail.inside_the_kit','কিটের ভিতরের সামগ্রী','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(37,'en','catalog','detail.order_kit','Order Kit','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(38,'bn','catalog','detail.order_kit','কিট অর্ডার করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(39,'en','catalog','detail.add_to_bag','Add to Bag','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(40,'bn','catalog','detail.add_to_bag','ব্যাগে যোগ করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(41,'en','catalog','addon.section_title','Do you need anything?','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(42,'bn','catalog','addon.section_title','আপনার কি আর কিছু দরকার?','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(43,'en','upload','upload.title','Upload Custom puja List','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(44,'bn','upload','upload.title','পূজার নিজস্ব ফর্দ আপলোড করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(45,'en','upload','upload.subtitle','Upload from Device or Capture photo','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(46,'bn','upload','upload.subtitle','ডিভাইস থেকে আপলোড করুন বা ছবি তুলুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(47,'en','upload','upload.browse_device','Browse Device','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(48,'bn','upload','upload.browse_device','ফাইল খুঁজুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(49,'en','upload','upload.capture_photo','Capture Photo','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(50,'bn','upload','upload.capture_photo','ছবি তুলুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(51,'en','upload','upload.add_more','Add More','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(52,'bn','upload','upload.add_more','আরও যোগ করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(53,'en','upload','upload.view','View','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(54,'bn','upload','upload.view','দেখুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(55,'en','upload','upload.delete','Delete','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(56,'bn','upload','upload.delete','মুছুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(57,'en','cart','cart.my_bag','My Bag','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(58,'bn','cart','cart.my_bag','আমার ব্যাগ','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(59,'en','cart','cart.subtotal','Subtotal','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(60,'bn','cart','cart.subtotal','মোট মূল্য','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(61,'en','cart','cart.delivery_fee','Delivery Charge','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(62,'bn','cart','cart.delivery_fee','ডেলিভারি চার্জ','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(63,'en','cart','cart.place_order','Place Order','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(64,'bn','cart','cart.place_order','অর্ডার সম্পূর্ণ করুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(65,'en','cart','checkout.type_details','Type your details','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(66,'bn','cart','checkout.type_details','আপনার বিবরণ লিখুন','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(67,'en','cart','checkout.phone','Mobile Number','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(68,'bn','cart','checkout.phone','মোবাইল নম্বর','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(69,'en','cart','checkout.name','Your Name','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(70,'bn','cart','checkout.name','আপনার নাম','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(71,'en','cart','checkout.address','Full Address','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(72,'bn','cart','checkout.address','সম্পূর্ণ ঠিকানা','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(73,'en','cart','checkout.pincode','PIN Code','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(74,'bn','cart','checkout.pincode','পিন কোড','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(75,'en','cart','checkout.referral','If any referral ID','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724'),
(76,'bn','cart','checkout.referral','রেফারেল আইডি (যদি থাকে)','2026-11-24 23:03:15.724','2026-11-24 23:03:15.724');
/*!40000 ALTER TABLE `app_translations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bengali_calendar_events`
--

DROP TABLE IF EXISTS `bengali_calendar_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bengali_calendar_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_date` date NOT NULL,
  `bengali_date_str_en` varchar(100) NOT NULL,
  `bengali_date_str_bn` varchar(100) NOT NULL,
  `title_en` varchar(150) NOT NULL,
  `title_bn` varchar(150) NOT NULL,
  `description_en` text DEFAULT NULL,
  `description_bn` text DEFAULT NULL,
  `event_type` enum('major_puja','tithi_parba','holiday') NOT NULL DEFAULT 'major_puja',
  `puja_id` bigint(20) unsigned DEFAULT NULL,
  `is_major` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_cal_events_date` (`event_date`),
  KEY `idx_cal_events_puja` (`puja_id`),
  CONSTRAINT `fk_cal_events_puja` FOREIGN KEY (`puja_id`) REFERENCES `pujas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bengali_calendar_events`
--

LOCK TABLES `bengali_calendar_events` WRITE;
/*!40000 ALTER TABLE `bengali_calendar_events` DISABLE KEYS */;
INSERT INTO `bengali_calendar_events` VALUES
(1,'2026-10-18','2nd Kartik, 1433','২রা কার্তিক, ১৪৩৩','Maha Shashthi (Durga Puja)','মহাষষ্ঠী (দুর্গোৎসব আরম্ভ)',NULL,NULL,'major_puja',3,1,'2026-11-24 23:03:15.837','2026-11-24 23:03:15.837'),
(2,'2026-10-22','6th Kartik, 1433','৬ই কার্তিক, ১৪৩৩','Bijoya Dashami','শুভ বিজয়া দশমী',NULL,NULL,'major_puja',3,1,'2026-11-24 23:03:15.837','2026-11-24 23:03:15.837'),
(3,'2026-10-26','10th Kartik, 1433','১০ই কার্তিক, ১৪৩৩','Kojagari Laxmi Puja','শ্রীশ্রী কোজাগরী লক্ষ্মী পূজা',NULL,NULL,'major_puja',2,1,'2026-11-24 23:03:15.837','2026-11-24 23:03:15.837'),
(4,'2026-11-09','24th Kartik, 1433','২৪শে কার্তিক, ১৪৩৩','Deepavali & Kali Puja','দীপাবলি ও শ্রীশ্রী শ্যামা পূজা',NULL,NULL,'major_puja',4,1,'2026-11-24 23:03:15.837','2026-11-24 23:03:15.837'),
(5,'2026-11-17','1st Agrahayan, 1433','১লা অগ্রহায়ণ, ১৪৩৩','Kartik Puja','শ্রীশ্রী কার্তিক পূজা',NULL,NULL,'major_puja',6,1,'2026-11-24 23:03:15.837','2026-11-24 23:03:15.837');
/*!40000 ALTER TABLE `bengali_calendar_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('fixed','percentage') NOT NULL DEFAULT 'fixed',
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_discount_amount` decimal(10,2) DEFAULT NULL,
  `usage_limit_total` int(10) unsigned DEFAULT NULL,
  `usage_limit_per_user` int(10) unsigned NOT NULL DEFAULT 1,
  `used_count` int(10) unsigned NOT NULL DEFAULT 0,
  `starts_at` datetime(3) DEFAULT NULL,
  `expires_at` datetime(3) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_coupons_code` (`code`),
  KEY `idx_coupons_active_dates` (`is_active`,`starts_at`,`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES
(1,'PUJA100','fixed',100.00,799.00,100.00,500,1,12,'2026-10-24 17:33:15.000','2027-05-24 17:33:15.000',1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(2,'KARMA50','fixed',50.00,499.00,50.00,1000,2,45,'2026-10-24 17:33:15.000','2027-05-24 17:33:15.000',1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `custom_list_attachments`
--

DROP TABLE IF EXISTS `custom_list_attachments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `custom_list_attachments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `custom_list_id` bigint(20) unsigned NOT NULL,
  `file_url` varchar(500) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `file_mime_type` varchar(100) NOT NULL,
  `file_size_bytes` bigint(20) unsigned NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_custom_attachments_list` (`custom_list_id`),
  CONSTRAINT `fk_custom_attachments_list` FOREIGN KEY (`custom_list_id`) REFERENCES `custom_lists` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `custom_list_attachments`
--

LOCK TABLES `custom_list_attachments` WRITE;
/*!40000 ALTER TABLE `custom_list_attachments` DISABLE KEYS */;
/*!40000 ALTER TABLE `custom_list_attachments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `custom_list_quote_items`
--

DROP TABLE IF EXISTS `custom_list_quote_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `custom_list_quote_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `custom_list_id` bigint(20) unsigned NOT NULL,
  `item_name_en` varchar(150) NOT NULL,
  `item_name_bn` varchar(150) NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit_label_en` varchar(50) NOT NULL DEFAULT 'pack',
  `unit_label_bn` varchar(50) NOT NULL DEFAULT 'প্যাক',
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_quote_items_list` (`custom_list_id`),
  CONSTRAINT `fk_quote_items_list` FOREIGN KEY (`custom_list_id`) REFERENCES `custom_lists` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `custom_list_quote_items`
--

LOCK TABLES `custom_list_quote_items` WRITE;
/*!40000 ALTER TABLE `custom_list_quote_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `custom_list_quote_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `custom_lists`
--

DROP TABLE IF EXISTS `custom_lists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `custom_lists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `delivery_pincode` varchar(10) NOT NULL,
  `preferred_delivery_date` date DEFAULT NULL,
  `customer_notes` text DEFAULT NULL,
  `status` enum('submitted','reviewing','quoted','approved','rejected','converted_to_order') NOT NULL DEFAULT 'submitted',
  `admin_notes` text DEFAULT NULL,
  `quote_subtotal` decimal(10,2) DEFAULT NULL,
  `quote_delivery_fee` decimal(10,2) DEFAULT 0.00,
  `quote_total` decimal(10,2) DEFAULT NULL,
  `quote_expires_at` datetime(3) DEFAULT NULL,
  `reviewed_by_admin_id` bigint(20) unsigned DEFAULT NULL,
  `reviewed_at` datetime(3) DEFAULT NULL,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  `deleted_at` datetime(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_custom_lists_user` (`user_id`),
  KEY `idx_custom_lists_phone` (`customer_phone`),
  KEY `idx_custom_lists_status` (`status`),
  KEY `idx_custom_lists_reviewed_by` (`reviewed_by_admin_id`),
  CONSTRAINT `fk_custom_lists_admin` FOREIGN KEY (`reviewed_by_admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_custom_lists_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `custom_lists`
--

LOCK TABLES `custom_lists` WRITE;
/*!40000 ALTER TABLE `custom_lists` DISABLE KEYS */;
/*!40000 ALTER TABLE `custom_lists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `horoscope_entries`
--

DROP TABLE IF EXISTS `horoscope_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `horoscope_entries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `entry_date` date NOT NULL,
  `rashi_slug` enum('mesh','brishabh','mithun','karkat','singha','kanya','tula','brischik','dhanu','makar','kumbha','meen') NOT NULL,
  `rashi_name_en` varchar(50) NOT NULL,
  `rashi_name_bn` varchar(50) NOT NULL,
  `symbol_icon_url` varchar(500) DEFAULT NULL,
  `general_prediction_en` text NOT NULL,
  `general_prediction_bn` text NOT NULL,
  `career_en` text DEFAULT NULL,
  `career_bn` text DEFAULT NULL,
  `health_en` text DEFAULT NULL,
  `health_bn` text DEFAULT NULL,
  `lucky_number` int(11) DEFAULT NULL,
  `lucky_color_en` varchar(50) DEFAULT NULL,
  `lucky_color_bn` varchar(50) DEFAULT NULL,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_horoscope_date_rashi` (`entry_date`,`rashi_slug`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `horoscope_entries`
--

LOCK TABLES `horoscope_entries` WRITE;
/*!40000 ALTER TABLE `horoscope_entries` DISABLE KEYS */;
INSERT INTO `horoscope_entries` VALUES
(1,'2026-11-24','mesh','Aries (Mesh)','মেষ রাশি','https://karma.local/icons/rashi/mesh.png','Auspicious day for family prayers. Business ventures prosper.','পারিবারিক পূজার্চনার জন্য দিনটি শুভ। ব্যবসায় সাফল্য লাভ হবে।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',9,'Crimson Red','গাঢ় লাল','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(2,'2026-11-24','brishabh','Taurus (Brishabh)','বৃষ রাশি','https://karma.local/icons/rashi/brishabh.png','Peace of mind prevails. Financial gains indicated.','মানসিক শান্তি বজায় থাকবে। আর্থিক ক্ষেত্রে অগ্রগতির যোগ।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',6,'White','সাদা','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(3,'2026-11-24','mithun','Gemini (Mithun)','মিথুন রাশি','https://karma.local/icons/rashi/mithun.png','Communication brings prosperity. Good news from relatives.','যোগাযোগে সুফল পাবেন। গুরুজনের আশীর্বাদে বাধা কাটবে।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',5,'Green','সবুজ','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(4,'2026-11-24','karkat','Cancer (Karkat)','কর্কট রাশি','https://karma.local/icons/rashi/karkat.png','Spiritual inclination increases. Favorable for home puja.','আধ্যাত্মিক কাজে আগ্রহ বৃদ্ধি পাবে। গৃহে পূজার্চনার জন্য উত্তম দিন।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',2,'Silver','রূপালী','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(5,'2026-11-24','singha','Leo (Singha)','সিংহ রাশি','https://karma.local/icons/rashi/singha.png','High energy and leadership. Success in spiritual rituals.','উৎসাহ ও নেতৃত্বের যোগ। মা ভগবতীর কৃপায় বাধা দূর হবে।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',1,'Golden Orange','সোনালী কমলা','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(6,'2026-11-24','kanya','Virgo (Kanya)','কন্যা রাশি','https://karma.local/icons/rashi/kanya.png','Careful planning leads to success. Good health.','সুপরিকল্পিত কাজে সাফল্য মিলবে। স্বাস্থ্য ভালো থাকবে।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',5,'Emerald Green','পান্না সবুজ','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(7,'2026-11-24','tula','Libra (Tula)','তুলা রাশি','https://karma.local/icons/rashi/tula.png','Harmony in relationships. Goddess Lakshmi brings grace.','পারিবারিক শান্তি ও সৌহার্দ্য বৃদ্ধি পাবে। মা লক্ষ্মীর কৃপা লাভ।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',7,'Pastel Rose','গোলাপী','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(8,'2026-11-24','brischik','Scorpio (Brischik)','বৃশ্চিক রাশি','https://karma.local/icons/rashi/brischik.png','Overcome challenges with determination and prayer.','ইচ্ছাশক্তি ও প্রার্থনায় জটিলতা দূর হবে। আর্থিক লাভ।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',9,'Deep Crimson','রক্তিম লাল','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(9,'2026-11-24','dhanu','Sagittarius (Dhanu)','ধনু রাশি','https://karma.local/icons/rashi/dhanu.png','Wisdom and higher learning favored. Sacred journey blessed.','জ্ঞানচর্চা ও তীর্থদর্শনের জন্য শুভ সময়। পরম শান্তি লাভ।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',3,'Yellow','হলুদ','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(10,'2026-11-24','makar','Capricorn (Makar)','মকর রাশি','https://karma.local/icons/rashi/makar.png','Steady progress in work. Patience brings divine blessings.','কর্মক্ষেত্রে ধারাবাহিক সাফল্য। ধৈর্য্য বজায় রাখলে শুভ ফল।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',8,'Royal Blue','নীল','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(11,'2026-11-24','kumbha','Aquarius (Kumbha)','কুম্ভ রাশি','https://karma.local/icons/rashi/kumbha.png','Helpful encounters. Charitable deeds bring fulfillment.','সজ্জন সান্নিধ্যে আনন্দ। দানকার্যে আত্মতৃপ্তি মিলবে।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',4,'Cyan Blue','আকাশি','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000'),
(12,'2026-11-24','meen','Pisces (Meen)','মীন রাশি','https://karma.local/icons/rashi/meen.png','Deep spiritual connection. All obstacles melt away.','গভীর আধ্যাত্মিক সংযোগ। ঈশ্বর প্রার্থনায় সকল বাধা দূর হবে।','Favorable conditions with new opportunities.','নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।','Good health and vitality.','সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',3,'Golden Yellow','সোনালী হলুদ','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000');
/*!40000 ALTER TABLE `horoscope_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kriya_karma_items`
--

DROP TABLE IF EXISTS `kriya_karma_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kriya_karma_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `package_id` bigint(20) unsigned NOT NULL,
  `item_name_en` varchar(150) NOT NULL,
  `item_name_bn` varchar(150) NOT NULL,
  `quantity_label_en` varchar(80) NOT NULL,
  `quantity_label_bn` varchar(80) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_kriya_items_package` (`package_id`,`sort_order`),
  CONSTRAINT `fk_kriya_items_package` FOREIGN KEY (`package_id`) REFERENCES `kriya_karma_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kriya_karma_items`
--

LOCK TABLES `kriya_karma_items` WRITE;
/*!40000 ALTER TABLE `kriya_karma_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `kriya_karma_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kriya_karma_packages`
--

DROP TABLE IF EXISTS `kriya_karma_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kriya_karma_packages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) NOT NULL,
  `package_type` enum('annaprason','marriage','shradhyanusthan','poita','other') NOT NULL DEFAULT 'other',
  `title_en` varchar(150) NOT NULL,
  `title_bn` varchar(150) NOT NULL,
  `desc_en` text DEFAULT NULL,
  `desc_bn` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `mrp` decimal(10,2) DEFAULT NULL,
  `item_count` int(11) NOT NULL DEFAULT 45,
  `banner_url` varchar(500) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  `deleted_at` datetime(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_kriya_karma_slug` (`slug`),
  KEY `idx_kriya_karma_active_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kriya_karma_packages`
--

LOCK TABLES `kriya_karma_packages` WRITE;
/*!40000 ALTER TABLE `kriya_karma_packages` DISABLE KEYS */;
INSERT INTO `kriya_karma_packages` VALUES
(1,'annaprason','annaprason','Annaprason (First Rice Ceremony)','মুখেভাত / অন্নপ্রাশন সংস্কার','Complete Vedic baby rice feeding ceremony kit with silver bowl samagri, homa items, and purohit ritual checklist.','শিশুর মুখেভাত অনুষ্ঠানের বৈদিক হোম, কাসা ও রূপার পাত্রের উপাচার এবং শাস্ত্রীয় সকল সামগ্রীর পূর্ণাঙ্গ প্যাকেজ।',2450.00,2899.00,45,'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600',1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(2,'bibaha','marriage','Bibaha (Bengali Wedding Kit)','শুভ বিবাহ সংস্কার সামগ্রী','Auspicious Bengali marriage ceremony pack: Boron dala items, Sindoor daan box, Gachh kouto, and Saptapadi samagri.','বাঙালি বিয়ের বরণ ডালা, গাছ কৌটো, সাতপাক ও সিঁদুরদানের পরম পবিত্র সকল উপাচারের রাজকীয় সম্ভার।',6800.00,7999.00,85,'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600',2,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(3,'shradhyanusthan','shradhyanusthan','Shradhyanusthan (Ancestral Rites)','শ্রাদ্ধানুষ্ঠান ও পিণ্ডদান সামগ্রী','Vedic shraddha rituals: Til, kusha grass, pinda items, raw earthen pots, and ancestral donation samagri.','শাস্ত্রসম্মত পারলৌকিক ক্রিয়া, পিণ্ডদান ও শান্তিহোমের জন্য খাঁটি তিল, কুশ, ঘৃত ও দানসামগ্রী।',3200.00,3750.00,52,'https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?w=600',3,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(4,'poita','poita','Poita (Upanayan Ceremony)','পৈতে / উপনয়ন সংস্কার','Sacred sacred thread investiture kit: Mrigacharma, palash danda, mekhala, and gayatri homa essentials.','উপনয়ন সংস্কারের জন্য পৈতে, পলাশ দণ্ড, মেখলা, কুশাসন ও গায়ত্রী যজ্ঞের সামগ্রী।',2850.00,3300.00,48,'https://images.unsplash.com/photo-1544717305-2782549b5136?w=600',4,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL);
/*!40000 ALTER TABLE `kriya_karma_packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `title_en` varchar(150) NOT NULL,
  `title_bn` varchar(150) NOT NULL,
  `message_en` text NOT NULL,
  `message_bn` text NOT NULL,
  `notification_type` varchar(50) NOT NULL DEFAULT 'order_update',
  `action_route` varchar(200) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `sent_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user_read` (`user_id`,`is_read`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `item_type` enum('puja_kit_variant','kriya_karma_package','addon_samagri','custom_list_quote') NOT NULL,
  `reference_id` bigint(20) unsigned DEFAULT NULL,
  `item_name_en` varchar(150) NOT NULL,
  `item_name_bn` varchar(150) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit_label_en` varchar(50) NOT NULL DEFAULT 'pack',
  `unit_label_bn` varchar(50) NOT NULL DEFAULT 'প্যাক',
  `subtotal_price` decimal(10,2) NOT NULL,
  `snapshot_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`snapshot_data`)),
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_history`
--

DROP TABLE IF EXISTS `order_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_status_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `from_status` varchar(50) DEFAULT NULL,
  `to_status` varchar(50) NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `changed_by_admin_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_status_history_order` (`order_id`),
  KEY `fk_status_history_admin` (`changed_by_admin_id`),
  CONSTRAINT `fk_status_history_admin` FOREIGN KEY (`changed_by_admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_status_history_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_history`
--

LOCK TABLES `order_status_history` WRITE;
/*!40000 ALTER TABLE `order_status_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_status_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(32) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `custom_list_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `delivery_address` text NOT NULL,
  `delivery_landmark` varchar(150) DEFAULT NULL,
  `delivery_city` varchar(100) NOT NULL DEFAULT 'Kolkata',
  `delivery_pincode` varchar(10) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(10,2) NOT NULL,
  `coupon_id` bigint(20) unsigned DEFAULT NULL,
  `referral_code` varchar(50) DEFAULT NULL,
  `payment_method` enum('cod','razorpay','phonepe') NOT NULL DEFAULT 'cod',
  `payment_status` enum('pending','authorized','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `gateway_order_id` varchar(100) DEFAULT NULL,
  `gateway_payment_id` varchar(100) DEFAULT NULL,
  `paid_at` datetime(3) DEFAULT NULL,
  `order_status` enum('pending','confirmed','packing_samagri','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `estimated_delivery_at` datetime(3) DEFAULT NULL,
  `delivered_at` datetime(3) DEFAULT NULL,
  `cancelled_at` datetime(3) DEFAULT NULL,
  `cancellation_reason` varchar(255) DEFAULT NULL,
  `customer_notes` text DEFAULT NULL,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  `deleted_at` datetime(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_orders_number` (`order_number`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_phone` (`customer_phone`),
  KEY `idx_orders_status` (`order_status`),
  KEY `idx_orders_created` (`created_at`),
  KEY `fk_orders_custom_list` (`custom_list_id`),
  KEY `fk_orders_coupon` (`coupon_id`),
  CONSTRAINT `fk_orders_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_orders_custom_list` FOREIGN KEY (`custom_list_id`) REFERENCES `custom_lists` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `panjika_entries`
--

DROP TABLE IF EXISTS `panjika_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `panjika_entries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `entry_date` date NOT NULL,
  `bengali_year` int(11) NOT NULL DEFAULT 1433,
  `bengali_month_en` varchar(50) NOT NULL,
  `bengali_month_bn` varchar(50) NOT NULL,
  `bengali_day` int(11) NOT NULL,
  `tithi_en` varchar(100) NOT NULL,
  `tithi_bn` varchar(100) NOT NULL,
  `tithi_end_time` varchar(50) DEFAULT NULL,
  `nakshatra_en` varchar(100) NOT NULL,
  `nakshatra_bn` varchar(100) NOT NULL,
  `nakshatra_end_time` varchar(50) DEFAULT NULL,
  `yoga_en` varchar(100) DEFAULT NULL,
  `yoga_bn` varchar(100) DEFAULT NULL,
  `karana_en` varchar(100) DEFAULT NULL,
  `karana_bn` varchar(100) DEFAULT NULL,
  `sunrise_time` varchar(20) NOT NULL DEFAULT '05:45 AM',
  `sunset_time` varchar(20) NOT NULL DEFAULT '05:15 PM',
  `rahu_kalam_start` varchar(20) DEFAULT NULL,
  `rahu_kalam_end` varchar(20) DEFAULT NULL,
  `amrita_yoga_periods` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amrita_yoga_periods`)),
  `puja_muhurat_en` varchar(255) DEFAULT NULL,
  `puja_muhurat_bn` varchar(255) DEFAULT NULL,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_panjika_date` (`entry_date`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `panjika_entries`
--

LOCK TABLES `panjika_entries` WRITE;
/*!40000 ALTER TABLE `panjika_entries` DISABLE KEYS */;
INSERT INTO `panjika_entries` VALUES
(1,'2026-11-24',1433,'Agrahayan','অগ্রহায়ণ',8,'Shukla Paksha Dashami','শুক্লপক্ষ দশমী','11:42 PM','Rohini Nakshatra','রোহিণী নক্ষত্র','04:15 PM','Harshana Yoga','হর্ষণ যোগ','Gara Karana','গর করণ','05:52 AM','04:58 PM','01:30 PM','02:54 PM','[\"06:40 AM - 08:50 AM\",\"11:15 AM - 01:20 PM\"]','06:15 AM to 08:30 AM & 05:20 PM to 07:15 PM','সকাল ০৬:১৫ হইতে ০৮:৩০ এবং সন্ধ্যা ০৫:২০ হইতে ০৭:১৫','2026-11-24 17:33:15.000','2026-11-24 17:33:15.000');
/*!40000 ALTER TABLE `panjika_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pincodes`
--

DROP TABLE IF EXISTS `pincodes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pincodes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pincode` varchar(10) NOT NULL,
  `area_name_en` varchar(100) NOT NULL,
  `area_name_bn` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL DEFAULT 'Kolkata',
  `delivery_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `min_order_free_delivery` decimal(10,2) NOT NULL DEFAULT 999.00,
  `estimated_days_min` tinyint(3) unsigned NOT NULL DEFAULT 2,
  `estimated_days_max` tinyint(3) unsigned NOT NULL DEFAULT 3,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_pincodes_pincode` (`pincode`),
  KEY `idx_pincodes_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pincodes`
--

LOCK TABLES `pincodes` WRITE;
/*!40000 ALTER TABLE `pincodes` DISABLE KEYS */;
INSERT INTO `pincodes` VALUES
(1,'700001','BBD Bagh / Dalhousie','বিবাদী বাগ / ডালহৌসি','Kolkata',0.00,499.00,1,2,1,'2026-11-24 23:03:15.733','2026-11-24 23:03:15.733'),
(2,'700019','Ballygunge','বালিগঞ্জ','Kolkata',0.00,499.00,1,2,1,'2026-11-24 23:03:15.733','2026-11-24 23:03:15.733'),
(3,'700029','Gariahat','গড়িয়াহাট','Kolkata',0.00,499.00,1,2,1,'2026-11-24 23:03:15.733','2026-11-24 23:03:15.733'),
(4,'700032','Jadavpur','যাদবপুর','Kolkata',0.00,499.00,1,2,1,'2026-11-24 23:03:15.733','2026-11-24 23:03:15.733'),
(5,'700064','Salt Lake Sector 1-3','সল্টলেক সেক্টর ১-৩','Kolkata',0.00,499.00,1,2,1,'2026-11-24 23:03:15.733','2026-11-24 23:03:15.733'),
(6,'700091','Salt Lake Sector 5','সল্টলেক সেক্টর ৫','Kolkata',0.00,499.00,1,2,1,'2026-11-24 23:03:15.733','2026-11-24 23:03:15.733'),
(7,'700156','New Town Action Area 1-3','নিউ টাউন অ্যাকশন এরিয়া ১-৩','Kolkata',0.00,499.00,1,2,1,'2026-11-24 23:03:15.733','2026-11-24 23:03:15.733'),
(8,'711101','Howrah Central','হাওড়া সেন্ট্রাল','Howrah',49.00,799.00,2,3,1,'2026-11-24 23:03:15.733','2026-11-24 23:03:15.733'),
(9,'712201','Serampore','শ্রীরামপুর','Hooghly',49.00,799.00,2,3,1,'2026-11-24 23:03:15.733','2026-11-24 23:03:15.733');
/*!40000 ALTER TABLE `pincodes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_reviews`
--

DROP TABLE IF EXISTS `product_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `puja_id` bigint(20) unsigned DEFAULT NULL,
  `variant_id` bigint(20) unsigned DEFAULT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `review_text` text DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_reviews_variant` (`variant_id`,`is_approved`),
  KEY `idx_reviews_puja` (`puja_id`,`is_approved`),
  KEY `fk_reviews_user` (`user_id`),
  CONSTRAINT `fk_reviews_puja` FOREIGN KEY (`puja_id`) REFERENCES `pujas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_variant` FOREIGN KEY (`variant_id`) REFERENCES `puja_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_reviews`
--

LOCK TABLES `product_reviews` WRITE;
/*!40000 ALTER TABLE `product_reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `puja_addon_items`
--

DROP TABLE IF EXISTS `puja_addon_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `puja_addon_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `puja_id` bigint(20) unsigned NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_puja_addon` (`puja_id`,`item_id`),
  KEY `fk_addon_item` (`item_id`),
  CONSTRAINT `fk_addon_item` FOREIGN KEY (`item_id`) REFERENCES `samagri_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_addon_puja` FOREIGN KEY (`puja_id`) REFERENCES `pujas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `puja_addon_items`
--

LOCK TABLES `puja_addon_items` WRITE;
/*!40000 ALTER TABLE `puja_addon_items` DISABLE KEYS */;
INSERT INTO `puja_addon_items` VALUES
(1,3,1,1,'2026-11-25 00:30:59'),
(2,3,4,2,'2026-11-25 00:30:59'),
(3,3,2,3,'2026-11-25 00:30:59'),
(4,1,1,1,'2026-11-25 00:30:59'),
(5,1,4,2,'2026-11-25 00:30:59'),
(6,1,2,3,'2026-11-25 00:30:59'),
(7,4,3,1,'2026-11-25 00:30:59'),
(8,4,4,2,'2026-11-25 00:30:59'),
(9,6,1,1,'2026-11-25 00:30:59'),
(10,6,4,2,'2026-11-25 00:30:59'),
(11,6,2,3,'2026-11-25 00:30:59'),
(12,2,2,1,'2026-11-25 00:30:59'),
(13,2,3,2,'2026-11-25 00:30:59'),
(14,2,4,3,'2026-11-25 00:30:59'),
(15,5,1,1,'2026-11-25 00:30:59'),
(16,5,4,2,'2026-11-25 00:30:59'),
(17,5,2,3,'2026-11-25 00:30:59');
/*!40000 ALTER TABLE `puja_addon_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `puja_variant_items`
--

DROP TABLE IF EXISTS `puja_variant_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `puja_variant_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `variant_id` bigint(20) unsigned NOT NULL,
  `item_id` bigint(20) unsigned DEFAULT NULL,
  `item_name_en` varchar(150) NOT NULL,
  `item_name_bn` varchar(150) NOT NULL,
  `quantity_label_en` varchar(80) NOT NULL,
  `quantity_label_bn` varchar(80) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_variant_items_variant` (`variant_id`,`sort_order`),
  KEY `fk_variant_item_samagri` (`item_id`),
  CONSTRAINT `fk_variant_item_samagri` FOREIGN KEY (`item_id`) REFERENCES `samagri_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_variant_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `puja_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `puja_variant_items`
--

LOCK TABLES `puja_variant_items` WRITE;
/*!40000 ALTER TABLE `puja_variant_items` DISABLE KEYS */;
INSERT INTO `puja_variant_items` VALUES
(1,1,3,'Pure Cow Ghee','খাঁটি গাওয়া ঘি','100 gm pouch','১০০ গ্রাম পাউচ',1,'2026-11-24 23:03:15.774','2026-11-25 00:30:59.191'),
(2,1,4,'Maa Kali Vermilion (Sindur)','মা কালীর খাঁটি সিঁদুর','1 pack (50 gm)','১ প্যাকেট (৫০ গ্রাম)',2,'2026-11-24 23:03:15.774','2026-11-25 00:30:59.197'),
(3,1,NULL,'Traditional Alta','রক্তিম আলতা','1 bottle','১ শিশি',3,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(4,1,NULL,'Haritaki','হরিতকী','5 pieces','৫টি',4,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(5,1,NULL,'Pure Camphor (Karpoor)','বিশুদ্ধ কর্পূর','25 gm','২৫ গ্রাম',5,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(6,1,NULL,'Panchapradip Wicks','পঞ্চপ্রদীপ পলিতা','1 bundle','১ বান্ডিল',6,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(7,1,NULL,'Natural Dhoop & Incense','সুগন্ধি ধূপকাঠি','1 box','১ বাক্স',7,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(8,1,NULL,'White Sandalwood (Chandan)','শ্বেত চন্দন কাঠ ও পাথর','1 piece','১ টুকরো',8,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(9,1,NULL,'Black Sesame Seeds (Til)','কালো তিল','50 gm','৫০ গ্রাম',9,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(10,1,NULL,'Barley (Jau)','যব','50 gm','৫০ গ্রাম',10,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(11,1,NULL,'Sacred Cowrie Shells (Kori)','হলুদ কড়ি','5 pieces','৫টি',11,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(12,1,NULL,'Sacred Thread (Poita)','পৈতে','2 pairs','২ জোড়া',12,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(13,1,NULL,'Whole Betel Nut (Supari)','গোটা সুপারি','9 pieces','৯টি',13,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(14,1,NULL,'Madhuparka Clay Cup','মধুপর্ক মাটির বাটি','1 piece','১টি',14,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(15,1,NULL,'Roli & Chandan Paste','রোলি ও চন্দন পেস্ট','1 pack','১ প্যাকেট',15,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(16,2,3,'Pure Cow Ghee','খাঁটি গাওয়া ঘি','250 gm jar','২৫০ গ্রাম জার',1,'2026-11-24 23:03:15.774','2026-11-25 00:30:59.191'),
(17,2,4,'Maa Kali Vermilion (Sindur)','মা কালীর খাঁটি সিঁদুর','100 gm box','১০০ গ্রাম বাক্স',2,'2026-11-24 23:03:15.774','2026-11-25 00:30:59.197'),
(18,2,NULL,'Goddess Saree & Chador','লক্ষ্মী দেবীর পাটবস্ত্র / শাড়ি','1 set','১ সেট',3,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(19,2,NULL,'Homa Samagri & Wood','হোম সামগ্রী ও যজ্ঞকাষ্ঠ','1 kg box','১ কেজি বাক্স',4,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(20,2,NULL,'Natural Alta','রক্তিম আলতা','2 bottles','২ শিশি',5,'2026-11-24 23:03:15.774','2026-11-24 23:03:15.774'),
(21,1,3,'Pure Cow Ghee','খাঁটি গাওয়া ঘি','1 kg','১ কেজি',16,'2026-11-24 20:04:42.000','2026-11-24 20:04:42.000'),
(22,1,2,'Narkel Naru','নারকেল নাড়ু','1 piece','১ পিস',17,'2026-11-24 20:05:13.000','2026-11-24 20:05:13.000');
/*!40000 ALTER TABLE `puja_variant_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `puja_variants`
--

DROP TABLE IF EXISTS `puja_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `puja_variants` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `puja_id` bigint(20) unsigned NOT NULL,
  `slug` varchar(120) NOT NULL,
  `tier_code` varchar(50) NOT NULL DEFAULT 'homely',
  `tier_name_en` varchar(100) NOT NULL,
  `tier_name_bn` varchar(100) NOT NULL,
  `subtitle_en` varchar(255) DEFAULT NULL,
  `subtitle_bn` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `mrp` decimal(10,2) DEFAULT NULL,
  `stock_qty` int(11) NOT NULL DEFAULT 100,
  `item_count` int(11) NOT NULL DEFAULT 28,
  `box_image_url` varchar(500) NOT NULL,
  `gallery_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery_images`)),
  `rating_avg` decimal(3,2) NOT NULL DEFAULT 5.00,
  `review_count` int(10) unsigned NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  `deleted_at` datetime(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_puja_variants_slug` (`slug`),
  KEY `idx_puja_variants_puja` (`puja_id`,`is_active`,`sort_order`),
  CONSTRAINT `fk_puja_variants_puja` FOREIGN KEY (`puja_id`) REFERENCES `pujas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `puja_variants`
--

LOCK TABLES `puja_variants` WRITE;
/*!40000 ALTER TABLE `puja_variants` DISABLE KEYS */;
INSERT INTO `puja_variants` VALUES
(1,2,'laxmi-puja-homely','homely','Homely Puja','ঘরোয়া পূজা','Standard essential 28 samagri items','প্রয়োজনীয় ২৮টি বিশুদ্ধ দশকর্মা সামগ্রী',850.00,999.00,150,17,'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',NULL,5.00,8,1,1,'2026-11-24 17:33:15.000','2026-11-25 01:35:13.726',NULL),
(2,2,'laxmi-puja-idol','idol','Idol Puja','প্রতিমা পূজা','Grand idol worship 42 samagri kit','প্রতিমা পূজার ৪২টি সমৃদ্ধ দশকর্মা সামগ্রী',1550.00,1899.00,90,42,'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',NULL,5.00,14,2,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(3,1,'ganesh-puja-homely','homely','Homely Puja','ঘরোয়া পূজা','Essential 25 items for home ritual','বাড়ি ও অফিসের জন্য ২৫টি মৌলিক সামগ্রী',750.00,899.00,120,25,'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',NULL,4.90,6,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(4,1,'ganesh-puja-idol','idol','Idol Puja','প্রতিমা পূজা','Complete idol & business opening kit','প্রতিমা পূজা ও হালখাতা বিশেষ কিট',1350.00,1600.00,80,38,'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',NULL,5.00,9,2,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(5,3,'durga-puja-homely','homely','Homely Puja','ঘরোয়া পূজা','Complete household Durga Puja kit','বাড়ির দুর্গোৎসবের সম্পূর্ণ সামগ্রী',1450.00,1799.00,60,45,'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',NULL,5.00,18,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(6,4,'kali-puja-homely','homely','Homely Puja','ঘরোয়া পূজা','Amavasya evening puja kit','অমাবস্যা শ্যামাপূজার খাঁটি কিট',950.00,1150.00,110,32,'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',NULL,4.85,11,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(7,5,'satya-narayan-homely','homely','Standard Vrat Kit','স্ট্যান্ডার্ড ব্রত কিট','Purnima Satyanarayan vrat essentials','পূর্ণিমা সত্যনারায়ণ ব্রতের সামগ্রী',650.00,799.00,140,24,'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',NULL,4.95,16,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL);
/*!40000 ALTER TABLE `puja_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pujas`
--

DROP TABLE IF EXISTS `pujas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pujas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `name_en` varchar(150) NOT NULL,
  `name_bn` varchar(150) NOT NULL,
  `short_desc_en` varchar(255) DEFAULT NULL,
  `short_desc_bn` varchar(255) DEFAULT NULL,
  `full_desc_en` text DEFAULT NULL,
  `full_desc_bn` text DEFAULT NULL,
  `icon_url` varchar(500) NOT NULL,
  `banner_url` varchar(500) DEFAULT NULL,
  `pdf_list_url` varchar(500) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  `deleted_at` datetime(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_pujas_slug` (`slug`),
  KEY `idx_pujas_active_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pujas`
--

LOCK TABLES `pujas` WRITE;
/*!40000 ALTER TABLE `pujas` DISABLE KEYS */;
INSERT INTO `pujas` VALUES
(1,'ganesh-puja','Ganesh Puja','গণেশ পূজা','Sacred kit for Vignaharta Ganesha worship','বিঘ্নহর্তা শ্রী গণেশ পূজার বিশুদ্ধ সামগ্রী কিট','Comprehensive Dashakarma kit with fresh Durba grass, modak ingredients, pure red sandalwood, and sacred puja samagri.','ভগবান গণেশের পূজার জন্য প্রয়োজনীয় দূর্বা, রক্তচন্দন, যজ্ঞোপবীত এবং সকল প্রামাণ্য দশকর্মা সামগ্রীর বিশেষ সমন্বয়।','https://images.unsplash.com/photo-1567591414240-e144a77ba119?w=150','https://images.unsplash.com/photo-1567591414240-e144a77ba119?w=800','https://karma.local/downloads/ganesh_puja_list.pdf',1,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(2,'laxmi-puja','Laxmi Puja','লক্ষ্মী পূজা','Complete homely and idol worship kits','ঘরোয়া ও প্রতিমা পূজার সম্পূর্ণ দশকর্মা কিট','Sacred Kojagari and weekly Laxmi Puja Dashakarma samagri box. Contains pure cow ghee, vermilion, sacred paddy grains, cowrie shells, and authentic ingredients.','শ্রীশ্রী কোজাগরী ও বৃহস্পতিবারের লক্ষ্মীপূজার জন্য খাঁটি গাওয়া ঘি, সিঁদুর, ধান-দূর্বা, কড়ি ও সম্পূর্ণ শাস্ত্রীয় দশকর্মা সামগ্রীর পবিত্র কিট।','https://images.unsplash.com/photo-1603555501671-8f96b3fce8b4?w=150','https://images.unsplash.com/photo-1603555501671-8f96b3fce8b4?w=800','https://karma.local/downloads/laxmi_puja_list.pdf',2,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(3,'durga-puja','Durga Puja','দুর্গা পূজা','Grand festive Sharadotsav kits for Shashthi to Dashami','মহাষষ্ঠী থেকে বিজয়া দশমীর মহিমান্বিত দুর্গোৎসব কিট','Complete ritual package for Sharadiya Durga Puja including Nabapatrika samagri, Sandhi Puja 108 lotuses samagri, and Havan kit.','শারদীয়া দুর্গোৎসবের নবপত্রিকা প্রবেশ, সন্ধিপূজা, হোমযজ্ঞ ও বিসর্জনের সকল প্রকার শুদ্ধ দশকর্মা সামগ্রীর পূর্ণাঙ্গ প্যাকেজ।','https://images.unsplash.com/photo-1601662528567-526cd06f6582?w=150','https://images.unsplash.com/photo-1601662528567-526cd06f6582?w=800','https://karma.local/downloads/durga_puja_list.pdf',3,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(4,'kali-puja','Kali Puja','কালী পূজা','Deepavali & Amavasya Shyama Puja kit','দীপাবলি ও অমাবস্যা শ্যামা পূজার বিশেষ কিট','Sacred items for Maa Shyama Puja: red hibiscus garland threads, pure earthen lamps, camphor, homa wood, and tantric worship essentials.','মা কালীর নিশিপূজা ও দীপাবলির জন্য জবা মালা সুতো, মাটির প্রদীপ, কর্পূর, যজ্ঞকাষ্ঠ ও বিশেষ তান্ত্রিক ও বৈদিক সামগ্রী।','https://images.unsplash.com/photo-1509198397868-475647b2a1e5?w=150','https://images.unsplash.com/photo-1509198397868-475647b2a1e5?w=800','https://karma.local/downloads/kali_puja_list.pdf',4,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(5,'satya-narayan-puja','Satya Narayan Puja','সত্যনারায়ণ পূজা','Purnima & auspicious family vrat puja kit','পূর্ণিমা ও শুভ পারিবারিক ব্রতের পূজা কিট','Authentic samagri for Lord Satyanarayan Katha and Puja with Shirni ingredients, panchagavya items, and sacred threads.','শ্রী সত্যনারায়ণ ব্রতকথা ও পূজার শিন্নি সামগ্রী, পঞ্চগব্য, পৈতে ও পূর্ণাঙ্গ হোম পূজার সামগ্রী।','https://images.unsplash.com/photo-1514565131-fce0801e5785?w=150','https://images.unsplash.com/photo-1514565131-fce0801e5785?w=800','https://karma.local/downloads/satyanarayan_puja_list.pdf',5,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(6,'kartik-puja','Kartik Puja','কার্তিক পূজা','Son-blessing and Kartikeya puja essentials','সন্তান কল্যাণ ও দেব সেনাপতি কার্তিক পূজার কিট','Complete Dashakarma ingredients for Devsenapati Kartik Puja celebrated across Bengal.','বাংলায় প্রচলিত নিয়মনিষ্ঠ কার্তিক পূজার সকল বিশুদ্ধ দশকর্মা উপাচারের নির্ভরযোগ্য কিট।','https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=150','https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=800','https://karma.local/downloads/kartik_puja_list.pdf',6,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL);
/*!40000 ALTER TABLE `pujas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `samagri_categories`
--

DROP TABLE IF EXISTS `samagri_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `samagri_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `name_en` varchar(100) NOT NULL,
  `name_bn` varchar(100) NOT NULL,
  `icon_url` varchar(500) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_samagri_cat_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `samagri_categories`
--

LOCK TABLES `samagri_categories` WRITE;
/*!40000 ALTER TABLE `samagri_categories` DISABLE KEYS */;
INSERT INTO `samagri_categories` VALUES
(1,'sacred-wood','Sacred Wood & Havan','পবিত্র কাঠ ও হোম সামগ্রী',NULL,1,1,'2026-11-24 23:03:15.789','2026-11-24 23:03:15.789'),
(2,'dairy-ghee','Pure Dairy & Ghee','খাঁটি ঘি ও দুগ্ধজাত সামগ্রী',NULL,2,1,'2026-11-24 23:03:15.789','2026-11-24 23:03:15.789'),
(3,'sweets-prasad','Sweets & Puja Prasad','মিষ্টান্ন ও পূজার প্রসাদ',NULL,3,1,'2026-11-24 23:03:15.789','2026-11-24 23:03:15.789'),
(4,'vermilion-fragrance','Sindur & Fragrance','সিঁদুর, ধূপ ও সুগন্ধি',NULL,4,1,'2026-11-24 23:03:15.789','2026-11-24 23:03:15.789');
/*!40000 ALTER TABLE `samagri_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `samagri_items`
--

DROP TABLE IF EXISTS `samagri_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `samagri_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `slug` varchar(120) NOT NULL,
  `name_en` varchar(150) NOT NULL,
  `name_bn` varchar(150) NOT NULL,
  `desc_en` varchar(255) DEFAULT NULL,
  `desc_bn` varchar(255) DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `mrp` decimal(10,2) DEFAULT NULL,
  `unit_label_en` varchar(50) NOT NULL DEFAULT 'kg',
  `unit_label_bn` varchar(50) NOT NULL DEFAULT 'কেজি',
  `qty_suffix_en` varchar(30) NOT NULL DEFAULT 'kg',
  `qty_suffix_bn` varchar(30) NOT NULL DEFAULT 'কেজি',
  `step_qty` int(11) NOT NULL DEFAULT 1,
  `default_qty` int(11) NOT NULL DEFAULT 1,
  `min_qty` int(11) NOT NULL DEFAULT 1,
  `max_qty` int(11) NOT NULL DEFAULT 50,
  `image_url` varchar(500) NOT NULL,
  `stock_qty` int(11) NOT NULL DEFAULT 500,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  `deleted_at` datetime(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_samagri_items_slug` (`slug`),
  KEY `idx_samagri_category` (`category_id`),
  KEY `idx_samagri_active_sort` (`is_active`,`sort_order`),
  CONSTRAINT `fk_samagri_category` FOREIGN KEY (`category_id`) REFERENCES `samagri_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `samagri_items`
--

LOCK TABLES `samagri_items` WRITE;
/*!40000 ALTER TABLE `samagri_items` DISABLE KEYS */;
INSERT INTO `samagri_items` VALUES
(1,1,'bael-wood-for-puja','Bael Wood for Puja','পূজার বেল কাঠ','Authentic dry bael tree wood cut for sacred homa','হোমের জন্য বিশেষভাবে কাটা শুকনো বেল কাঠ',120.00,150.00,'kg','কেজি','kg','কেজি',1,1,1,20,'https://images.unsplash.com/photo-1520038410233-7141be7e6f97?w=300',500,1,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(2,3,'narkel-naru','Narkel Naru','নারকেল নাড়ু','Fresh homemade coconut jaggery sweets for prasad','পূজার নৈবেদ্যর জন্য তৈরি সুস্বাদু নারকেল নাড়ু',6.00,8.00,'piece','পিস','piece','পিস',5,10,5,100,'https://images.unsplash.com/photo-1599785209707-a456fc1337bb?w=300',1000,2,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(3,2,'pure-cow-ghee','Pure Cow Ghee','খাঁটি গাওয়া ঘি','Aromatic pure cow ghee for sacred lamps and homa','প্রদীপ ও যজ্ঞের জন্য তৈরি সুবাসিত গাওয়া ঘি',400.00,450.00,'kg','কেজি','kg','কেজি',1,1,1,10,'https://images.unsplash.com/photo-1628088062854-d1870b4553da?w=300',300,3,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(4,4,'maa-kali-sindur','Maa Kali Sindur','মা কালীর খাঁটি সিঁদুর','Auspicious blood-red traditional puja vermilion','পবিত্র রক্তিম লাল খাঁটি পূজার সিঁদুর',85.00,100.00,'pack','প্যাক','pack','প্যাক',1,1,1,20,'https://images.unsplash.com/photo-1544717305-2782549b5136?w=300',450,4,1,1,'2026-11-24 17:33:15.000','2026-11-24 17:33:15.000',NULL),
(5,4,'chand-mala-80','Chand Mala','চাঁদমালা','Most commonly a traditional Bengali ritual ornament and decorative piece used during pujas (such as Durga Puja and Lakshmi Puja), made with circular discs or flower-like motifs joined by thread or string','চাঁদমালা হলো বাঙালির পূজা-পার্বণের সঙ্গে যুক্ত একটি ঐতিহ্যবাহী অলংকার ও সাজসজ্জার উপকরণ, যা দুর্গাপূজা বা লক্ষ্মীপূজার মতো উৎসবে দেব-দেবীকে পরানো বা নিবেদন করা হয়। সাধারণত এতে তিনটি গোলাকার চাকতি বা অংশ সুতো বা দড়ি দিয়ে যুক্ত থাকে।',150.00,130.00,'1 piece','১ টা','kg','কেজি',1,1,1,50,'',100,0,0,1,'2026-11-24 20:28:46.000','2026-11-24 20:28:46.000',NULL);
/*!40000 ALTER TABLE `samagri_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_addresses`
--

DROP TABLE IF EXISTS `user_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_addresses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `contact_name` varchar(100) NOT NULL,
  `contact_phone` varchar(20) NOT NULL,
  `address_line` text NOT NULL,
  `landmark` varchar(150) DEFAULT NULL,
  `city` varchar(100) NOT NULL DEFAULT 'Kolkata',
  `state` varchar(100) NOT NULL DEFAULT 'West Bengal',
  `pincode` varchar(10) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  `deleted_at` datetime(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_addresses_user` (`user_id`),
  KEY `idx_user_addresses_pincode` (`pincode`),
  CONSTRAINT `fk_user_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_addresses`
--

LOCK TABLES `user_addresses` WRITE;
/*!40000 ALTER TABLE `user_addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_otps`
--

DROP TABLE IF EXISTS `user_otps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_otps` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `phone` varchar(20) NOT NULL,
  `otp_hash` varchar(255) NOT NULL,
  `attempt_count` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `expires_at` datetime(3) NOT NULL,
  `verified_at` datetime(3) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  PRIMARY KEY (`id`),
  KEY `idx_user_otps_phone_expires` (`phone`,`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_otps`
--

LOCK TABLES `user_otps` WRITE;
/*!40000 ALTER TABLE `user_otps` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_otps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `phone` varchar(20) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `preferred_lang` enum('en','bn') NOT NULL DEFAULT 'bn',
  `referral_code` varchar(20) DEFAULT NULL,
  `referred_by_id` bigint(20) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime(3) DEFAULT NULL,
  `created_at` datetime(3) NOT NULL DEFAULT current_timestamp(3),
  `updated_at` datetime(3) NOT NULL DEFAULT current_timestamp(3) ON UPDATE current_timestamp(3),
  `deleted_at` datetime(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_phone` (`phone`),
  UNIQUE KEY `uk_users_referral_code` (`referral_code`),
  KEY `idx_users_referred_by` (`referred_by_id`),
  CONSTRAINT `fk_users_referred_by` FOREIGN KEY (`referred_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'dkarma_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-25  2:19:45
