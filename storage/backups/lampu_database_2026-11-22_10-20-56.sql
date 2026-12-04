/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: lampu_database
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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'LED Bulb',NULL,'2026-11-21 16:14:46','2026-11-21 16:14:46'),
(2,'Downlight',NULL,'2026-11-21 16:14:46','2026-11-21 16:14:46'),
(3,'Panel Light',NULL,'2026-11-21 16:14:46','2026-11-21 16:14:46'),
(4,'Strip LED',NULL,'2026-11-21 16:14:46','2026-11-21 16:14:46'),
(5,'Floodlight',NULL,'2026-11-21 16:14:46','2026-11-21 16:14:46'),
(6,'Street Light',NULL,'2026-11-21 16:14:46','2026-11-21 16:14:46'),
(7,'Industrial Light',NULL,'2026-11-21 16:14:46','2026-11-21 16:14:46'),
(8,'Decorative Light',NULL,'2026-11-21 16:14:46','2026-11-21 16:14:46');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lamps`
--

DROP TABLE IF EXISTS `lamps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lamps` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sku` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `supplier_id` bigint(20) unsigned DEFAULT NULL,
  `lamp_type` varchar(255) DEFAULT NULL,
  `watt` int(11) NOT NULL DEFAULT 0,
  `light_color` varchar(255) DEFAULT NULL,
  `kelvin` int(10) unsigned DEFAULT NULL COMMENT 'Suhu warna cahaya dalam Kelvin',
  `purchase_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `minimum_stock` int(11) NOT NULL DEFAULT 5,
  `unit` varchar(255) NOT NULL DEFAULT 'pcs',
  `photo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lamps_code_unique` (`sku`),
  KEY `lamps_supplier_id_foreign` (`supplier_id`),
  KEY `lamps_brand_lamp_type_index` (`brand`,`lamp_type`),
  KEY `lamps_category_id_foreign` (`category_id`),
  CONSTRAINT `lamps_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `lamps_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lamps`
--

LOCK TABLES `lamps` WRITE;
/*!40000 ALTER TABLE `lamps` DISABLE KEYS */;
INSERT INTO `lamps` VALUES
(1,'LED-001','LED Bulb Lumina 20W','Lumina',1,3,'Bulb',20,'Putih Terang',6500,65000.00,85000.00,120,10,'pcs',NULL,'LED Bulb Lumina 20W - produk pencahayaan hemat energi Lumina.','2026-11-21 16:14:46','2026-11-21 20:06:59'),
(3,'LED-002','LED Bulb Lumina 12W','Lumina',1,3,'Bulb',12,'Kuning Hangat',3000,42000.00,58000.00,180,15,'pcs',NULL,'LED Bulb Lumina 12W - produk pencahayaan hemat energi Lumina.','2026-11-21 19:05:03','2026-11-21 20:06:59'),
(4,'LED-003','LED Bulb Philips 9W','Philips',1,5,'Bulb',9,'Netral',4000,38000.00,52000.00,60,10,'pcs',NULL,'LED Bulb Philips 9W - produk pencahayaan hemat energi Lumina.','2026-11-21 19:05:03','2026-11-21 20:10:23'),
(5,'DL-101','Downlight LED 7W','Lumina',2,4,'Downlight',7,'Putih',6500,55000.00,75000.00,95,12,'pcs',NULL,'Downlight LED 7W - produk pencahayaan hemat energi Lumina.','2026-11-21 19:05:03','2026-11-21 20:06:59'),
(6,'DL-102','Downlight LED 15W','Panasonic',2,4,'Downlight',15,'Kuning',3000,92000.00,120000.00,50,8,'pcs',NULL,'Downlight LED 15W - produk pencahayaan hemat energi Lumina.','2026-11-21 19:05:03','2026-11-21 20:10:23'),
(7,'PL-201','Panel LED 36W 60x60','Lumina',3,3,'Panel',36,'Putih Netral',5000,185000.00,245000.00,60,8,'pcs',NULL,'Panel LED 36W 60x60 - produk pencahayaan hemat energi Lumina.','2026-11-21 19:05:03','2026-11-21 20:06:59'),
(8,'ST-301','Strip LED 5050 5M','Lumina',4,5,'Strip',25,'Cool White',8000,78000.00,105000.00,140,15,'pcs',NULL,'Strip LED 5050 5M - produk pencahayaan hemat energi Lumina.','2026-11-21 19:05:03','2026-11-21 20:06:59'),
(9,'FL-401','Floodlight LED 100W','Osram',5,4,'Floodlight',100,'Putih',6500,320000.00,410000.00,35,6,'pcs',NULL,'Floodlight LED 100W - produk pencahayaan hemat energi Lumina.','2026-11-21 19:05:03','2026-11-21 20:06:59'),
(10,'SL-501','Street Light LED 150W','Lumina',6,3,'Street Light',150,'Netral',4000,540000.00,690000.00,24,4,'pcs',NULL,'Street Light LED 150W - produk pencahayaan hemat energi Lumina.','2026-11-21 19:05:03','2026-11-21 20:06:59'),
(11,'DC-601','Lampu Hias LED Decor 6W','Lumina',8,5,'Decorative',6,'Warm White',2700,45000.00,65000.00,40,6,'pcs',NULL,'Lampu Hias LED Decor 6W - produk pencahayaan hemat energi Lumina.','2026-11-21 19:05:03','2026-11-21 20:10:24'),
(12,'LED-004','LED Bulb Lumina 15W','Lumina',1,4,'Bulb',15,'Putih Netral',4000,50000.00,68000.00,150,12,'pcs',NULL,'LED Bulb Lumina 15W - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(13,'LED-005','LED Bulb Philips 14W','Philips',1,5,'Bulb',14,'Putih Terang',6500,55000.00,75000.00,90,10,'pcs',NULL,'LED Bulb Philips 14W - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(14,'DL-103','Downlight Lumina 18W','Lumina',2,3,'Downlight',18,'Putih Netral',4000,110000.00,145000.00,70,10,'pcs',NULL,'Downlight Lumina 18W - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(15,'DL-104','Downlight Lumina 24W','Lumina',2,4,'Downlight',24,'Putih',6500,135000.00,175000.00,55,8,'pcs',NULL,'Downlight Lumina 24W - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(16,'PL-202','Panel LED 48W 120x30','Lumina',3,5,'Panel',48,'Putih Terang',6500,240000.00,310000.00,40,6,'pcs',NULL,'Panel LED 48W 120x30 - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(17,'PL-203','Panel LED 18W 30x30','Panasonic',3,3,'Panel',18,'Kuning Hangat',3000,95000.00,125000.00,85,10,'pcs',NULL,'Panel LED 18W 30x30 - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(18,'ST-302','Strip LED 2835 5M','Lumina',4,4,'Strip',18,'Putih Netral',4000,55000.00,75000.00,200,20,'pcs',NULL,'Strip LED 2835 5M - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(19,'FL-402','Floodlight LED 200W','Lumina',5,3,'Floodlight',200,'Putih Terang',6500,520000.00,670000.00,28,5,'pcs',NULL,'Floodlight LED 200W - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(20,'SL-502','Street Light LED 100W','Osram',6,5,'Street Light',100,'Putih Netral',5000,380000.00,490000.00,32,5,'pcs',NULL,'Street Light LED 100W - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(21,'IL-701','Industrial Highbay LED 150W','Osram',7,3,'Industrial',150,'Putih Netral',5000,680000.00,850000.00,18,4,'pcs',NULL,'Industrial Highbay LED 150W - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(22,'DC-602','Lampu Hias LED Decor 12W','Lumina',8,4,'Decorative',12,'Warm White',2700,68000.00,92000.00,65,8,'pcs',NULL,'Lampu Hias LED Decor 12W - produk pencahayaan hemat energi Lumina.','2026-11-21 20:06:59','2026-11-21 20:06:59');
/*!40000 ALTER TABLE `lamps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_11_17_175917_create_categories_table',1),
(5,'2026_11_17_175918_create_suppliers_table',1),
(6,'2026_11_17_175919_create_lamps_table',1),
(7,'2026_11_17_175920_create_sales_table',1),
(8,'2026_11_17_175921_create_sale_details_table',1),
(9,'2026_11_17_175922_create_stock_transactions_table',1),
(10,'2026_11_22_000001_refine_lamps_schema',2),
(11,'2026_11_22_023747_create_payment_transactions_table',3),
(12,'2026_11_22_023800_add_pending_to_sales_status',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_transactions`
--

DROP TABLE IF EXISTS `payment_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `payment_number` varchar(255) NOT NULL,
  `sale_id` bigint(20) unsigned NOT NULL,
  `method` enum('transfer','ewallet','qris','va','other') NOT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `gateway` enum('manual','midtrans','xendit') NOT NULL DEFAULT 'manual',
  `reference` varchar(255) NOT NULL,
  `amount` decimal(14,2) NOT NULL,
  `status` enum('pending','success','failed','expired') NOT NULL DEFAULT 'pending',
  `checkout_url` varchar(500) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `gateway_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gateway_payload`)),
  `expires_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `stock_released_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `verification_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_transactions_payment_number_unique` (`payment_number`),
  UNIQUE KEY `payment_transactions_sale_id_unique` (`sale_id`),
  UNIQUE KEY `payment_transactions_reference_unique` (`reference`),
  KEY `payment_transactions_verified_by_foreign` (`verified_by`),
  KEY `payment_transactions_status_created_at_index` (`status`,`created_at`),
  KEY `payment_transactions_method_status_index` (`method`,`status`),
  CONSTRAINT `payment_transactions_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payment_transactions_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_transactions`
--

LOCK TABLES `payment_transactions` WRITE;
/*!40000 ALTER TABLE `payment_transactions` DISABLE KEYS */;
INSERT INTO `payment_transactions` VALUES
(1,'PAY-DEMO-0001',1,'qris',NULL,'manual','DEMO-GW-0001',405000.00,'success',NULL,'Pembayaran demo telah diverifikasi oleh administrator.','{\"source\":\"seeder\"}',NULL,NULL,'2026-11-20 19:05:03',NULL,2,'2026-11-20 19:05:03','Data demo untuk simulasi laporan pembayaran.','2026-11-21 19:46:49','2026-11-21 19:46:49'),
(2,'PAY-DEMO-0002',2,'va',NULL,'manual','DEMO-GW-0002',595000.00,'success',NULL,'Pembayaran demo telah diverifikasi oleh administrator.','{\"source\":\"seeder\"}',NULL,NULL,'2026-11-18 19:05:03',NULL,2,'2026-11-18 19:05:03','Data demo untuk simulasi laporan pembayaran.','2026-11-21 19:46:49','2026-11-21 19:46:49'),
(3,'PAY-DEMO-0003',3,'ewallet','dana','manual','DEMO-GW-0003',700000.00,'success',NULL,'Pembayaran demo telah diverifikasi oleh administrator.','{\"source\":\"seeder\"}',NULL,NULL,'2026-11-15 19:05:03',NULL,2,'2026-11-15 19:05:03','Data demo untuk simulasi laporan pembayaran.','2026-11-21 19:46:49','2026-11-21 19:46:49'),
(4,'PAY-DEMO-PENDING',4,'va',NULL,'manual','DEMO-GW-PENDING',170000.00,'pending',NULL,'Bayar melalui Virtual Account BCA dengan nomor:\n8808123456789\nGunakan kode PAY-DEMO-PENDING pada keterangan.','{\"va_number\":\"8808123456789\",\"va_bank\":\"BCA\",\"source\":\"seeder\"}',NULL,'2026-11-22 19:46:49',NULL,NULL,NULL,NULL,NULL,'2026-11-21 19:46:49','2026-11-21 19:46:49'),
(5,'PAY-INVDEMOGAGAL',5,'ewallet','gopay','manual','DEMO-GW-FAILED',85000.00,'failed',NULL,'Pembayaran demo gagal.','{\"source\":\"seeder\"}',NULL,NULL,NULL,NULL,2,'2026-11-19 19:46:49','Pembayaran demo gagal.','2026-11-21 19:46:49','2026-11-21 19:46:49'),
(6,'PAY-INVDEMOEXPIRED',6,'ewallet','gopay','manual','DEMO-GW-EXPIRED',85000.00,'expired',NULL,'Pembayaran demo kedaluwarsa.','{\"source\":\"seeder\"}',NULL,NULL,NULL,NULL,2,'2026-11-19 19:46:49','Pembayaran demo kedaluwarsa.','2026-11-21 19:46:49','2026-11-21 19:46:49');
/*!40000 ALTER TABLE `payment_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sale_details`
--

DROP TABLE IF EXISTS `sale_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sale_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint(20) unsigned NOT NULL,
  `lamp_id` bigint(20) unsigned NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(14,2) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_details_sale_id_foreign` (`sale_id`),
  KEY `sale_details_lamp_id_foreign` (`lamp_id`),
  CONSTRAINT `sale_details_lamp_id_foreign` FOREIGN KEY (`lamp_id`) REFERENCES `lamps` (`id`),
  CONSTRAINT `sale_details_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_details`
--

LOCK TABLES `sale_details` WRITE;
/*!40000 ALTER TABLE `sale_details` DISABLE KEYS */;
INSERT INTO `sale_details` VALUES
(1,1,1,3,85000.00,255000.00,'2026-11-21 19:05:03','2026-11-21 19:05:03'),
(2,1,5,2,75000.00,150000.00,'2026-11-21 19:05:03','2026-11-21 19:05:03'),
(3,2,7,2,245000.00,490000.00,'2026-11-21 19:05:03','2026-11-21 19:05:03'),
(4,2,8,1,105000.00,105000.00,'2026-11-21 19:05:03','2026-11-21 19:05:03'),
(5,3,3,5,58000.00,290000.00,'2026-11-21 19:05:03','2026-11-21 19:05:03'),
(6,3,9,1,410000.00,410000.00,'2026-11-21 19:05:03','2026-11-21 19:05:03'),
(7,4,1,2,85000.00,170000.00,'2026-11-21 19:46:49','2026-11-21 19:46:49');
/*!40000 ALTER TABLE `sale_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `sale_date` datetime NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  `discount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total` decimal(14,2) NOT NULL,
  `payment` decimal(14,2) NOT NULL,
  `change` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','completed','cancelled') NOT NULL DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_invoice_number_unique` (`invoice_number`),
  KEY `sales_user_id_foreign` (`user_id`),
  CONSTRAINT `sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES
(1,'INV-DEMO-0001',2,'2026-11-21 02:05:03','Toko Bangunan A',405000.00,0.00,405000.00,405000.00,0.00,'completed','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(2,'INV-DEMO-0002',2,'2026-11-19 02:05:03','PT Maju Jaya',595000.00,0.00,595000.00,595000.00,0.00,'completed','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(3,'INV-DEMO-0003',2,'2026-11-16 02:05:03',NULL,700000.00,0.00,700000.00,700000.00,0.00,'completed','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(4,'INV-DEMO-PENDING',2,'2026-11-22 02:46:49','Pelanggan Demo',170000.00,0.00,170000.00,0.00,0.00,'pending','2026-11-21 19:46:49','2026-11-21 19:46:49'),
(5,'INV-DEMO-GAGAL',2,'2026-11-20 02:46:49','Pelanggan Demo',85000.00,0.00,85000.00,0.00,0.00,'cancelled','2026-11-21 19:46:49','2026-11-21 19:46:49'),
(6,'INV-DEMO-EXPIRED',2,'2026-11-20 02:46:49','Pelanggan Demo',85000.00,0.00,85000.00,0.00,0.00,'cancelled','2026-11-21 19:46:49','2026-11-21 19:46:49');
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_transactions`
--

DROP TABLE IF EXISTS `stock_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lamp_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `type` enum('in','out','adjustment','sale') NOT NULL,
  `quantity` int(11) NOT NULL,
  `stock_before` int(11) NOT NULL,
  `stock_after` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `transaction_date` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_transactions_lamp_id_foreign` (`lamp_id`),
  KEY `stock_transactions_user_id_foreign` (`user_id`),
  CONSTRAINT `stock_transactions_lamp_id_foreign` FOREIGN KEY (`lamp_id`) REFERENCES `lamps` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_transactions`
--

LOCK TABLES `stock_transactions` WRITE;
/*!40000 ALTER TABLE `stock_transactions` DISABLE KEYS */;
INSERT INTO `stock_transactions` VALUES
(1,1,1,'adjustment',5,25,30,'lampu led baru saja sampai','2026-11-21 23:38:00','2026-11-21 16:39:42','2026-11-21 16:39:42'),
(2,3,1,'in',60,0,60,'Stok awal seeder','2026-11-15 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(3,4,1,'in',4,0,4,'Stok awal seeder','2026-11-15 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(4,5,1,'in',18,0,18,'Stok awal seeder','2026-11-15 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(5,6,1,'in',3,0,3,'Stok awal seeder','2026-11-15 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(6,7,1,'in',12,0,12,'Stok awal seeder','2026-11-15 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(7,8,1,'in',30,0,30,'Stok awal seeder','2026-11-15 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(8,9,1,'in',7,0,7,'Stok awal seeder','2026-11-15 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(9,10,1,'in',5,0,5,'Stok awal seeder','2026-11-15 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(10,11,1,'in',2,0,2,'Stok awal seeder','2026-11-15 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(11,1,2,'sale',3,25,22,'Penjualan INV-DEMO-0001','2026-11-21 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(12,5,2,'sale',2,18,16,'Penjualan INV-DEMO-0001','2026-11-21 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(13,7,2,'sale',2,12,10,'Penjualan INV-DEMO-0002','2026-11-19 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(14,8,2,'sale',1,30,29,'Penjualan INV-DEMO-0002','2026-11-19 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(15,3,2,'sale',5,60,55,'Penjualan INV-DEMO-0003','2026-11-16 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(16,9,2,'sale',1,7,6,'Penjualan INV-DEMO-0003','2026-11-16 02:05:03','2026-11-21 19:05:03','2026-11-21 19:05:03'),
(17,1,2,'sale',2,25,23,'Reservasi checkout INV-DEMO-PENDING','2026-11-22 02:46:49','2026-11-21 19:46:49','2026-11-21 19:46:49'),
(18,1,1,'in',97,23,120,'Penambahan stok seeder','2026-11-22 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(19,3,1,'in',120,60,180,'Penambahan stok seeder','2026-11-22 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(20,4,1,'in',4,4,8,'Penambahan stok seeder','2026-11-22 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(21,12,1,'in',150,0,150,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(22,13,1,'in',90,0,90,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(23,5,1,'in',77,18,95,'Penambahan stok seeder','2026-11-22 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(24,6,1,'in',2,3,5,'Penambahan stok seeder','2026-11-22 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(25,14,1,'in',70,0,70,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(26,15,1,'in',55,0,55,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(27,7,1,'in',48,12,60,'Penambahan stok seeder','2026-11-22 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(28,16,1,'in',40,0,40,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(29,17,1,'in',85,0,85,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(30,8,1,'in',110,30,140,'Penambahan stok seeder','2026-11-22 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(31,18,1,'in',200,0,200,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(32,9,1,'in',28,7,35,'Penambahan stok seeder','2026-11-22 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(33,19,1,'in',28,0,28,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(34,10,1,'in',19,5,24,'Penambahan stok seeder','2026-11-22 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(35,20,1,'in',32,0,32,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(36,21,1,'in',18,0,18,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(37,11,1,'in',2,2,4,'Penambahan stok seeder','2026-11-22 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(38,22,1,'in',65,0,65,'Stok awal seeder','2026-11-15 03:06:59','2026-11-21 20:06:59','2026-11-21 20:06:59'),
(39,4,1,'in',52,8,60,'Penambahan stok seeder','2026-11-22 03:10:23','2026-11-21 20:10:23','2026-11-21 20:10:23'),
(40,6,1,'in',45,5,50,'Penambahan stok seeder','2026-11-22 03:10:23','2026-11-21 20:10:23','2026-11-21 20:10:23'),
(41,11,1,'in',36,4,40,'Penambahan stok seeder','2026-11-22 03:10:24','2026-11-21 20:10:24','2026-11-21 20:10:24');
/*!40000 ALTER TABLE `stock_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `supplied_products` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES
(2,'PT.SR.ELECTRIC','ELECTRIC','08103450372',NULL,NULL,NULL,'2026-11-21 16:54:47','2026-11-21 16:54:47'),
(3,'PT Cahaya Nusantara','PT Cahaya Nusantara','021-555-6555','ptcahayanusantara@lumina.com','Jakarta, Indonesia','Produk pencahayaan LED','2026-11-21 19:05:02','2026-11-21 19:05:02'),
(4,'CV Sinar Abadi','CV Sinar Abadi','021-555-2803','cvsinarabadi@lumina.com','Jakarta, Indonesia','Produk pencahayaan LED','2026-11-21 19:05:02','2026-11-21 19:05:02'),
(5,'Lumina Trading','Lumina Trading','021-555-7975','luminatrading@lumina.com','Jakarta, Indonesia','Produk pencahayaan LED','2026-11-21 19:05:02','2026-11-21 19:05:02');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `role` enum('admin','cashier') NOT NULL DEFAULT 'cashier',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Administrator','admin@lumina.com',NULL,'$2y$12$YZxX.Ypxj4pZEn9w1mvcdexANDFosoefk82djbLSbWpRPSPSvM65S','admin','admin',NULL,'2026-11-21 16:14:46','2026-11-21 20:10:23'),
(2,'Kasir','kasir@lumina.com',NULL,'$2y$12$B/IXIwsE5ZL6sPQ689uOZOykyNVMbZ9M0oa.UJ8vSqQxtP55zpi5e','kasir','cashier',NULL,'2026-11-21 16:14:46','2026-11-21 20:10:23');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'lampu_database'
--

--
-- Dumping routines for database 'lampu_database'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-22 10:20:57
