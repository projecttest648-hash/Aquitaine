-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: aquitiane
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
-- Current Database: `aquitiane`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `aquitiane` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `aquitiane`;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=115 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cashier_opening_balances`
--

DROP TABLE IF EXISTS `cashier_opening_balances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cashier_opening_balances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `cashier_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `business_date` date NOT NULL,
  `opening_balance` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cashier_opening_balances_user_id_business_date_unique` (`user_id`,`business_date`),
  CONSTRAINT `cashier_opening_balances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `archived` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint unsigned NOT NULL,
  `selling_price` int NOT NULL,
  `unit_price` int unsigned NOT NULL DEFAULT '0',
  `cost_price` int NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `expires_at` timestamp NULL DEFAULT NULL,
  `reorder_point` int NOT NULL DEFAULT '10',
  `archived` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category_archived` tinyint(1) NOT NULL DEFAULT '0',
  `volume_amount` decimal(8,2) DEFAULT NULL,
  `volume_unit` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sale_items`
--

DROP TABLE IF EXISTS `sale_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sale_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` int NOT NULL,
  `cost_price` int DEFAULT NULL,
  `line_total` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_items_sale_id_foreign` (`sale_id`),
  KEY `sale_items_product_id_foreign` (`product_id`),
  CONSTRAINT `sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `receipt_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `cashier_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Cash',
  `payment_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` int NOT NULL,
  `discount_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_amount` int NOT NULL DEFAULT '0',
  `total` int NOT NULL,
  `amount_tendered` int DEFAULT NULL,
  `change_given` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `voided_at` timestamp NULL DEFAULT NULL,
  `voided_by` bigint unsigned DEFAULT NULL,
  `voided_by_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `void_reason` text COLLATE utf8mb4_unicode_ci,
  `void_requested_at` timestamp NULL DEFAULT NULL,
  `void_request_reason` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_receipt_no_unique` (`receipt_no`),
  KEY `sales_user_id_foreign` (`user_id`),
  KEY `sales_voided_by_foreign` (`voided_by`),
  KEY `sales_voided_at_index` (`voided_at`),
  KEY `sales_void_requested_at_index` (`void_requested_at`),
  CONSTRAINT `sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sales_voided_by_foreign` FOREIGN KEY (`voided_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_movements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty_change` int NOT NULL,
  `stock_before` int NOT NULL,
  `stock_after` int NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_movements_product_id_foreign` (`product_id`),
  KEY `stock_movements_user_id_foreign` (`user_id`),
  CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_movements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=131 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cashier',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-17 13:44:42

-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: aquitiane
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
-- Current Database: `aquitiane`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `aquitiane` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `aquitiane`;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00001 · Items: Kopiko Brown Coffee (twin pack) × 2 @ ₱14.00, Pandesal (per piece) × 4 @ ₱5.00, SkyFlakes Crackers 25g × 2 @ ₱10.00 · Payment: Cash · Subtotal: ₱68.00 · Total: ₱68.00 · Amount Paid: ₱100.00 · Change: ₱32.00','2026-11-30 16:42:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (2,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00002 · Items: Coke Mismo 295ml × 2 @ ₱22.00, Piattos Cheese 85g × 1 @ ₱38.00 · Payment: Cash · Subtotal: ₱82.00 · Total: ₱82.00 · Amount Paid: ₱100.00 · Change: ₱18.00','2026-11-30 17:18:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (3,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00003 · Items: Lucky Me! Pancit Canton Original × 3 @ ₱16.00, Wilkins Distilled 1L × 1 @ ₱28.00, Banana Cue (per stick) × 1 @ ₱20.00 · Payment: Cash · Subtotal: ₱96.00 · Total: ₱96.00 · Amount Paid: ₱100.00 · Change: ₱4.00','2026-11-30 20:26:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (4,1,'Store Administrator','admin','Completed sale','Receipt: AQ-00004 · Items: Coca-Cola 1.5L × 1 @ ₱75.00, Century Tuna Flakes in Oil 180g × 1 @ ₱52.00, Gardenia Classic White Bread 600g × 1 @ ₱85.00 · Payment: Cash · Subtotal: ₱212.00 · Total: ₱212.00 · Amount Paid: ₱500.00 · Change: ₱288.00','2026-12-01 02:37:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (5,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00005 · Items: Kopiko Brown Coffee (twin pack) × 1 @ ₱14.00, Siopao Asado × 2 @ ₱40.00 · Payment: Cash · Subtotal: ₱94.00 · Total: ₱94.00 · Amount Paid: ₱100.00 · Change: ₱6.00','2026-12-01 16:05:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (6,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00006 · Items: SkyFlakes Crackers 25g × 4 @ ₱10.00, Coke Mismo 295ml × 1 @ ₱22.00, Nova Country Cheddar 78g × 1 @ ₱35.00 · Payment: Cash · Subtotal: ₱97.00 · Total: ₱97.00 · Amount Paid: ₱100.00 · Change: ₱3.00','2026-12-01 18:44:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (7,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00007 · Items: Nissin Cup Noodles Seafood × 2 @ ₱35.00, Gatorade Blue Bolt 500ml × 1 @ ₱55.00 · Payment: Cash · Subtotal: ₱125.00 · Total: ₱125.00 · Amount Paid: ₱200.00 · Change: ₱75.00','2026-12-01 21:12:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (8,1,'Store Administrator','admin','Completed sale','Receipt: AQ-00008 · Items: Ligo Sardines 155g × 3 @ ₱27.00, Lucky Me! Pancit Canton Original × 2 @ ₱16.00, Fresh Eggs (per piece) × 6 @ ₱12.00 · Payment: Cash · Subtotal: ₱185.00 · Total: ₱185.00 · Amount Paid: ₱200.00 · Change: ₱15.00','2026-12-02 03:21:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (9,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00009 · Items: Pandesal (per piece) × 6 @ ₱5.00, Kopiko Brown Coffee (twin pack) × 2 @ ₱14.00 · Payment: Cash · Subtotal: ₱58.00 · Total: ₱58.00 · Amount Paid: ₱100.00 · Change: ₱42.00','2026-12-02 16:36:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (10,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00010 · Items: Piattos Cheese 85g × 2 @ ₱38.00, Wilkins Distilled 1L × 2 @ ₱28.00, SkyFlakes Crackers 25g × 2 @ ₱10.00 · Payment: Cash · Subtotal: ₱152.00 · Total: ₱152.00 · Amount Paid: ₱200.00 · Change: ₱48.00','2026-12-02 19:08:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (11,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00011 · Items: Magnum Classic Ice Cream × 1 @ ₱75.00, Oishi Prawn Crackers 90g × 1 @ ₱32.00, Coke Mismo 295ml × 1 @ ₱22.00 · Payment: Cash · Subtotal: ₱129.00 · Total: ₱129.00 · Amount Paid: ₱200.00 · Change: ₱71.00','2026-12-02 23:47:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (12,1,'Store Administrator','admin','Completed sale','Receipt: AQ-00012 · Items: Century Tuna Flakes in Oil 180g × 2 @ ₱52.00, Gardenia Classic White Bread 600g × 1 @ ₱85.00, Banana Lakatan (per kg) × 1 @ ₱80.00 · Payment: Cash · Subtotal: ₱269.00 · Total: ₱269.00 · Amount Paid: ₱500.00 · Change: ₱231.00','2026-12-03 02:54:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (13,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00013 · Items: Head & Shoulders Shampoo Sachet 12ml × 2 @ ₱8.00, Safeguard Soap 90g × 1 @ ₱45.00, Surf Detergent Powder 65g × 2 @ ₱9.00 · Payment: Cash · Subtotal: ₱79.00 · Total: ₱79.00 · Amount Paid: ₱100.00 · Change: ₱21.00','2026-12-03 16:22:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (14,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00014 · Items: Hotdog Sandwich × 2 @ ₱45.00, Gatorade Blue Bolt 500ml × 1 @ ₱55.00 · Payment: Cash · Subtotal: ₱145.00 · Total: ₱145.00 · Amount Paid: ₱200.00 · Change: ₱55.00','2026-12-03 20:18:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (15,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00015 · Items: Lucky Me! Pancit Canton Original × 4 @ ₱16.00, SkyFlakes Crackers 25g × 3 @ ₱10.00, Kopiko Brown Coffee (twin pack) × 1 @ ₱14.00 · Payment: Cash · Subtotal: ₱108.00 · Total: ₱108.00 · Amount Paid: ₱200.00 · Change: ₱92.00','2026-12-04 00:39:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (16,1,'Store Administrator','admin','Completed sale','Receipt: AQ-00016 · Items: San Mig Light 330ml × 2 @ ₱60.00, Nova Country Cheddar 78g × 1 @ ₱35.00, Piattos Cheese 85g × 1 @ ₱38.00 · Payment: Cash · Subtotal: ₱193.00 · Total: ₱193.00 · Amount Paid: ₱200.00 · Change: ₱7.00','2026-12-04 04:08:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (17,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00017 · Items: Kopiko Brown Coffee (twin pack) × 2 @ ₱14.00, Pandesal (per piece) × 4 @ ₱5.00, Banana Cue (per stick) × 2 @ ₱20.00 · Payment: Cash · Subtotal: ₱88.00 · Total: ₱88.00 · Amount Paid: ₱100.00 · Change: ₱12.00','2026-12-04 16:51:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (18,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00018 · Items: Coca-Cola 1.5L × 2 @ ₱75.00, Piattos Cheese 85g × 2 @ ₱38.00, SkyFlakes Crackers 25g × 2 @ ₱10.00 · Payment: Cash · Subtotal: ₱246.00 · Total: ₱246.00 · Amount Paid: ₱200.00 · Change: ₱254.00','2026-12-04 18:27:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (19,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00019 · Items: Nissin Cup Noodles Seafood × 1 @ ₱35.00, Wilkins Distilled 1L × 1 @ ₱28.00, Siopao Asado × 1 @ ₱40.00 · Payment: Cash · Subtotal: ₱103.00 · Total: ₱103.00 · Amount Paid: ₱200.00 · Change: ₱97.00','2026-12-04 21:34:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (20,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00020 · Items: Ligo Sardines 155g × 2 @ ₱27.00, Lucky Me! Pancit Canton Original × 3 @ ₱16.00, Fresh Eggs (per piece) × 4 @ ₱12.00, Zonrox Bleach 250ml × 1 @ ₱35.00 · Payment: Cash · Subtotal: ₱185.00 · Total: ₱185.00 · Amount Paid: ₱200.00 · Change: ₱15.00','2026-12-05 03:46:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (21,1,'Store Administrator','admin','Completed sale','Receipt: AQ-00021 · Items: Coca-Cola 1.5L × 1 @ ₱75.00 · Payment: Cash · Subtotal: ₱75.00 · Total: ₱75.00 · Amount Paid: ₱0.00 · Change: ₱0.00','2026-12-05 06:31:00','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (22,1,'Store Administrator','admin','Adjusted stock','Product: Coke Mismo 295ml · Stock: 2 → 17 · Change: +15','2026-12-08 07:41:59','2026-12-08 07:41:59');
INSERT INTO `audit_logs` VALUES (23,1,'Store Administrator','admin','Restored product','Product: Argentina Corned Beef 150g · Stock: 35 → 30','2026-12-08 07:42:27','2026-12-08 07:42:27');
INSERT INTO `audit_logs` VALUES (24,1,'Store Administrator','admin','Renamed category','Category: Bread & Bakery → Bread','2026-12-11 06:33:30','2026-12-11 06:33:30');
INSERT INTO `audit_logs` VALUES (25,1,'Store Administrator','admin','Renamed category','Category: Bread → BABY CARE','2026-12-11 06:50:39','2026-12-11 06:50:39');
INSERT INTO `audit_logs` VALUES (26,1,'Store Administrator','admin','Archived category','Category: BABY CARE · Products moved to archive: 2','2026-12-11 06:50:54','2026-12-11 06:50:54');
INSERT INTO `audit_logs` VALUES (27,1,'Store Administrator','admin','Added category','Category: Beverage','2026-12-11 06:51:43','2026-12-11 06:51:43');
INSERT INTO `audit_logs` VALUES (28,1,'Store Administrator','admin','Added category','Category: Baking Supplies','2026-12-11 06:52:07','2026-12-11 06:52:07');
INSERT INTO `audit_logs` VALUES (29,1,'Store Administrator','admin','Added category','Category: Condiments  & Cooking Essential','2026-12-11 06:52:42','2026-12-11 06:52:42');
INSERT INTO `audit_logs` VALUES (30,1,'Store Administrator','admin','Added category','Category: Dairy & Refrigerated','2026-12-11 06:53:08','2026-12-11 06:53:08');
INSERT INTO `audit_logs` VALUES (31,1,'Store Administrator','admin','Added category','Category: Frozen Foods','2026-12-11 06:53:21','2026-12-11 06:53:21');
INSERT INTO `audit_logs` VALUES (32,1,'Store Administrator','admin','Added category','Category: Kitchen & Home Essentials','2026-12-11 06:54:19','2026-12-11 06:54:19');
INSERT INTO `audit_logs` VALUES (33,1,'Store Administrator','admin','Renamed category','Category: Household → Household Supplies','2026-12-11 06:54:34','2026-12-11 06:54:34');
INSERT INTO `audit_logs` VALUES (34,1,'Store Administrator','admin','Renamed category','Category: Noodles → Instant Food','2026-12-11 06:55:57','2026-12-11 06:55:57');
INSERT INTO `audit_logs` VALUES (35,1,'Store Administrator','admin','Added category','Category: Meat &Seafood','2026-12-11 06:56:36','2026-12-11 06:56:36');
INSERT INTO `audit_logs` VALUES (36,1,'Store Administrator','admin','Added category','Category: Grains & Pasta','2026-12-11 06:58:25','2026-12-11 06:58:25');
INSERT INTO `audit_logs` VALUES (37,1,'Store Administrator','admin','Added category','Category: Wine & Liquor','2026-12-11 06:58:45','2026-12-11 06:58:45');
INSERT INTO `audit_logs` VALUES (38,1,'Store Administrator','admin','Added product','Product: Magnolia  All Purpose Flour  (1kg) · Category: Baking Supplies · Stock: 10','2026-12-11 07:16:59','2026-12-11 07:16:59');
INSERT INTO `audit_logs` VALUES (39,1,'Store Administrator','admin','Added product','Product: Kopiko Blanca Twin Pack · Category: Beverage · Stock: 10','2026-12-11 07:17:55','2026-12-11 07:17:55');
INSERT INTO `audit_logs` VALUES (40,1,'Store Administrator','admin','Added product','Product: Mega Sardines in Tomato Sauce (155g) · Category: Canned Goods · Stock: 19','2026-12-11 07:18:43','2026-12-11 07:18:43');
INSERT INTO `audit_logs` VALUES (41,1,'Store Administrator','admin','Added product','Product: UFCC Banana Catsup (320g) · Category: Condiments  & Cooking Essential · Stock: 10','2026-12-11 07:19:47','2026-12-11 07:19:47');
INSERT INTO `audit_logs` VALUES (42,1,'Store Administrator','admin','Added product','Product: Bear Brand Fortified Powdered Milk (33g) · Category: Dairy & Refrigerated · Stock: 20','2026-12-11 07:20:56','2026-12-11 07:20:56');
INSERT INTO `audit_logs` VALUES (43,1,'Store Administrator','admin','Added product','Product: Onion (Per pack/100g) · Category: Frozen Foods · Stock: 10','2026-12-11 07:22:30','2026-12-11 07:22:30');
INSERT INTO `audit_logs` VALUES (44,1,'Store Administrator','admin','Added product','Product: C2 Apple Green Tea (500ml) · Category: Drinks · Stock: 25','2026-12-11 07:23:12','2026-12-11 07:23:12');
INSERT INTO `audit_logs` VALUES (45,1,'Store Administrator','admin','Added product','Product: Purefoods Tender Juicy Hotdog (1kg) · Category: Frozen Foods · Stock: 10','2026-12-11 07:27:49','2026-12-11 07:27:49');
INSERT INTO `audit_logs` VALUES (46,1,'Store Administrator','admin','Added product','Product: Royal Spaghetti Pasta (400g) · Category: Grains & Pasta · Stock: 10','2026-12-11 07:35:09','2026-12-11 07:35:09');
INSERT INTO `audit_logs` VALUES (47,1,'Store Administrator','admin','Added product','Product: Joy Dishwashing Liquid Lemon Sachet (40ml) · Category: Household Supplies · Stock: 20','2026-12-11 07:39:40','2026-12-11 07:39:40');
INSERT INTO `audit_logs` VALUES (48,1,'Store Administrator','admin','Added product','Product: Luck Me! Pancit Canton Chilimansi · Category: Instant Food · Stock: 20','2026-12-11 07:41:16','2026-12-11 07:41:16');
INSERT INTO `audit_logs` VALUES (49,1,'Store Administrator','admin','Added product','Product: Reynolds Wrap Aluminum Foil Refill (5m x 30cm) · Category: Kitchen & Home Essentials · Stock: 7','2026-12-11 07:42:58','2026-12-11 07:42:58');
INSERT INTO `audit_logs` VALUES (50,1,'Store Administrator','admin','Added product','Product: Sarangani Bay Prime Boneless Milkfish Belly 400g · Category: Meat &Seafood · Stock: 4','2026-12-11 07:45:11','2026-12-11 07:45:11');
INSERT INTO `audit_logs` VALUES (51,1,'Store Administrator','admin','Added product','Product: Colgate Greate Regular Flavor Toothpaste Sachet 20g · Category: Personal Care · Stock: 10','2026-12-11 07:48:18','2026-12-11 07:48:18');
INSERT INTO `audit_logs` VALUES (52,1,'Store Administrator','admin','Added product','Product: Piattos Cheese (40g) · Category: Snacks · Stock: 23','2026-12-11 07:50:48','2026-12-11 07:50:48');
INSERT INTO `audit_logs` VALUES (53,1,'Store Administrator','admin','Added product','Product: Red Horse Beer Much (1L) · Category: Wine & Liquor · Stock: 5','2026-12-11 07:52:42','2026-12-11 07:52:42');
INSERT INTO `audit_logs` VALUES (54,1,'Store Administrator','admin','Archived category','Category: Drinks · Products moved to archive: 7','2026-12-11 08:00:57','2026-12-11 08:00:57');
INSERT INTO `audit_logs` VALUES (55,1,'Store Administrator','admin','Updated product prices','Product: Fresh Eggs (per piece) · Unit Price: ₱12.00 → ₱9.00 · Selling Price: ₱12.00 → ₱12.00','2026-12-11 08:02:47','2026-12-11 08:02:47');
INSERT INTO `audit_logs` VALUES (56,1,'Store Administrator','admin','Updated product prices','Product: Joy Dishwashing Liquid Lemon Sachet (40ml) · Unit Price: ₱11.50 → ₱11.50 · Selling Price: ₱15.20 → ₱15.00','2026-12-11 08:03:27','2026-12-11 08:03:27');
INSERT INTO `audit_logs` VALUES (57,1,'Store Administrator','admin','Updated product prices','Product: Royal Spaghetti Pasta (400g) · Unit Price: ₱66.50 → ₱66.50 · Selling Price: ₱72.20 → ₱72.00','2026-12-11 08:03:44','2026-12-11 08:03:44');
INSERT INTO `audit_logs` VALUES (58,1,'Store Administrator','admin','Updated product prices','Product: Luck Me! Pancit Canton Chilimansi · Unit Price: ₱12.95 → ₱12.95 · Selling Price: ₱14.20 → ₱15.00','2026-12-11 08:04:39','2026-12-11 08:04:39');
INSERT INTO `audit_logs` VALUES (59,1,'Store Administrator','admin','Archived category','Category: Ready-to-Eat · Products moved to archive: 2','2026-12-11 08:05:33','2026-12-11 08:05:33');
INSERT INTO `audit_logs` VALUES (60,1,'Store Administrator','admin','Updated product prices','Product: Colgate Greate Regular Flavor Toothpaste Sachet 20g · Unit Price: ₱9.00 → ₱9.00 · Selling Price: ₱10.15 → ₱15.00','2026-12-11 08:05:50','2026-12-11 08:05:50');
INSERT INTO `audit_logs` VALUES (61,1,'Store Administrator','admin','Added product','Product: Water · Category: Beverage · Stock: 30','2026-12-11 08:49:52','2026-12-11 08:49:52');
INSERT INTO `audit_logs` VALUES (62,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00022 · Items: Gardenia Classic White Bread 600g × 1 @ ₱85.00, Fresh Eggs (per piece) × 1 @ ₱12.00 · Payment: Cash · Subtotal: ₱97.00 · Total: ₱97.00 · Amount Paid: ₱100.00 · Change: ₱3.00','2026-12-08 00:54:57','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (63,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00023 · Items: Hotdog Sandwich × 1 @ ₱45.00 · Payment: GCash · GCash Reference: 4444 · Subtotal: ₱45.00 · Total: ₱45.00 · Amount Paid: ₱45.00 · Change: ₱0.00','2026-12-08 01:01:39','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (64,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00024 · Items: Coca-Cola 1.5L × 2 @ ₱75.00 · Payment: Cash · Subtotal: ₱150.00 · Total: ₱150.00 · Amount Paid: ₱200.00 · Change: ₱50.00','2026-12-08 01:04:23','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (65,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00025 · Items: Coke Mismo 295ml × 1 @ ₱22.00, Hotdog Sandwich × 1 @ ₱45.00, Fresh Eggs (per piece) × 1 @ ₱12.00, Marlboro Red (per stick) × 1 @ ₱10.00 · Payment: Cash · Subtotal: ₱89.00 · Total: ₱89.00 · Amount Paid: ₱90.00 · Change: ₱1.00','2026-12-08 07:36:41','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (66,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00026 · Items: Coke Mismo 295ml × 1 @ ₱22.00, Fresh Eggs (per piece) × 1 @ ₱12.00 · Payment: GCash · GCash Reference: 52566 · Subtotal: ₱34.00 · Discount (PWD): ₱6.80 · Total: ₱27.20 · Amount Paid: ₱27.20 · Change: ₱0.00','2026-12-08 07:40:21','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (67,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00027 · Items: Coca-Cola 1.5L × 1 @ ₱75.00 · Payment: Cash · Subtotal: ₱75.00 · Total: ₱75.00 · Amount Paid: ₱80.00 · Change: ₱5.00','2026-12-08 07:41:34','2026-12-11 10:44:48');
INSERT INTO `audit_logs` VALUES (68,1,'Store Administrator','admin','Printed report','Report: Sales · Rows: 11 · From: Dec 05, 2026 · To: Dec 11, 2026 · Scope: all filtered rows','2026-12-11 11:05:22','2026-12-11 11:05:22');
INSERT INTO `audit_logs` VALUES (69,1,'Store Administrator','admin','Printed report','Report: Sales · Rows: 11 · From: Dec 05, 2026 · To: Dec 11, 2026 · Scope: all filtered rows','2026-12-11 11:05:48','2026-12-11 11:05:48');
INSERT INTO `audit_logs` VALUES (70,1,'Store Administrator','admin','Signed in','User signed in successfully.','2026-12-12 07:59:46','2026-12-12 07:59:46');
INSERT INTO `audit_logs` VALUES (71,1,'Store Administrator','admin','Adjusted stock','Product: Colgate Greate Regular Flavor Toothpaste Sachet 20g · Stock: 10 → 25 · Change: +15','2026-12-12 08:03:11','2026-12-12 08:03:11');
INSERT INTO `audit_logs` VALUES (72,1,'Store Administrator','admin','Adjusted stock','Product: Kopiko Blanca Twin Pack · Stock: 10 → 12 · Change: +2','2026-12-12 08:05:45','2026-12-12 08:05:45');
INSERT INTO `audit_logs` VALUES (73,1,'Store Administrator','admin','Signed out','User signed out.','2026-12-12 08:32:39','2026-12-12 08:32:39');
INSERT INTO `audit_logs` VALUES (74,2,'Store Cashier','cashier','Signed in','User signed in successfully.','2026-12-12 08:32:47','2026-12-12 08:32:47');
INSERT INTO `audit_logs` VALUES (75,2,'Store Cashier','cashier','Recorded initial cash balance','Initial cash balance: ₱545.00 · Business date: Dec 12, 2026','2026-12-12 09:07:07','2026-12-12 09:07:07');
INSERT INTO `audit_logs` VALUES (76,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00028 · Items: Joy Dishwashing Liquid Lemon Sachet (40ml) × 1 @ ₱15.00 · Payment: Cash · Subtotal: ₱15.00 · Total: ₱15.00 · Amount Paid: ₱20.00 · Change: ₱5.00','2026-12-12 09:07:17','2026-12-12 09:07:17');
INSERT INTO `audit_logs` VALUES (77,2,'Store Cashier','cashier','Signed out','User signed out.','2026-12-12 09:07:48','2026-12-12 09:07:48');
INSERT INTO `audit_logs` VALUES (78,NULL,'admin','guest','Failed sign-in attempt','Unsuccessful sign-in attempt for username: admin','2026-12-12 09:08:00','2026-12-12 09:08:00');
INSERT INTO `audit_logs` VALUES (79,1,'Store Administrator','admin','Signed in','User signed in successfully.','2026-12-12 09:08:08','2026-12-12 09:08:08');
INSERT INTO `audit_logs` VALUES (80,1,'Store Administrator','admin','Signed in','User signed in successfully.','2026-12-13 02:04:58','2026-12-13 02:04:58');
INSERT INTO `audit_logs` VALUES (81,1,'Store Administrator','admin','Signed out','User signed out.','2026-12-13 02:18:47','2026-12-13 02:18:47');
INSERT INTO `audit_logs` VALUES (82,NULL,'cashier','guest','Failed sign-in attempt','Unsuccessful sign-in attempt for username: cashier','2026-12-13 02:19:01','2026-12-13 02:19:01');
INSERT INTO `audit_logs` VALUES (83,NULL,'cashier','guest','Failed sign-in attempt','Unsuccessful sign-in attempt for username: cashier','2026-12-13 02:20:59','2026-12-13 02:20:59');
INSERT INTO `audit_logs` VALUES (84,2,'Store Cashier','cashier','Signed in','User signed in successfully.','2026-12-13 02:22:54','2026-12-13 02:22:54');
INSERT INTO `audit_logs` VALUES (85,2,'Store Cashier','cashier','Recorded initial cash balance','Initial cash balance: ₱228.00 · Business date: Dec 13, 2026','2026-12-13 02:23:16','2026-12-13 02:23:16');
INSERT INTO `audit_logs` VALUES (86,1,'Store Administrator','admin','Signed in','User signed in successfully.','2026-12-13 02:23:44','2026-12-13 02:23:44');
INSERT INTO `audit_logs` VALUES (87,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00029 · Items: Mega Sardines in Tomato Sauce (155g) × 1 @ ₱42.00, Colgate Greate Regular Flavor Toothpaste Sachet 20g × 1 @ ₱15.00 · Payment: Cash · Subtotal: ₱57.00 · Total: ₱57.00 · Amount Paid: ₱60.00 · Change: ₱3.00','2026-12-13 02:49:18','2026-12-13 02:49:18');
INSERT INTO `audit_logs` VALUES (88,2,'Store Cashier','cashier','Voided sale','Receipt: AQ-00029 · Total reversed: ₱57.00 · Payment: Cash · Amount paid: ₱60.00 · Change: ₱3.00 · Net sale amount reversed: ₱57.00 · Cash drawer: completed sale removed from expected net cash sales · Reason: wrong item · Stock restored: Mega Sardines in Tomato Sauce (155g) × 1, Colgate Greate Regular Flavor Toothpaste Sachet 20g × 1','2026-12-13 02:49:29','2026-12-13 02:49:29');
INSERT INTO `audit_logs` VALUES (89,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00030 · Items: Fresh Eggs (per piece) × 1 @ ₱12.00, Mega Sardines in Tomato Sauce (155g) × 1 @ ₱42.00 · Payment: Cash · Subtotal: ₱54.00 · Total: ₱54.00 · Amount Paid: ₱60.00 · Change: ₱6.00','2026-12-13 02:49:56','2026-12-13 02:49:56');
INSERT INTO `audit_logs` VALUES (90,2,'Store Cashier','cashier','Voided sale','Receipt: AQ-00030 · Total reversed: ₱54.00 · Payment: Cash · Amount paid: ₱60.00 · Change: ₱6.00 · Net sale amount reversed: ₱54.00 · Cash drawer: completed sale removed from expected net cash sales · Reason: wrong · Stock restored: Fresh Eggs (per piece) × 1, Mega Sardines in Tomato Sauce (155g) × 1','2026-12-13 02:50:27','2026-12-13 02:50:27');
INSERT INTO `audit_logs` VALUES (91,1,'Store Administrator','admin','Signed out','User signed out.','2026-12-13 03:03:18','2026-12-13 03:03:18');
INSERT INTO `audit_logs` VALUES (92,1,'Store Administrator','admin','Signed in','User signed in successfully.','2026-12-13 03:03:24','2026-12-13 03:03:24');
INSERT INTO `audit_logs` VALUES (93,1,'Store Administrator','admin','Signed in','User signed in successfully.','2026-12-17 04:57:12','2026-12-17 04:57:12');
INSERT INTO `audit_logs` VALUES (94,1,'Store Administrator','admin','Signed out','User signed out.','2026-12-17 05:05:54','2026-12-17 05:05:54');
INSERT INTO `audit_logs` VALUES (95,2,'Store Cashier','cashier','Signed in','User signed in successfully.','2026-12-17 05:06:05','2026-12-17 05:06:05');
INSERT INTO `audit_logs` VALUES (96,2,'Store Cashier','cashier','Requested sale void','Receipt: AQ-00028 · Total: ₱15.00 · Reason: change of mind','2026-12-17 05:06:30','2026-12-17 05:06:30');
INSERT INTO `audit_logs` VALUES (97,2,'Store Cashier','cashier','Signed out','User signed out.','2026-12-17 05:06:33','2026-12-17 05:06:33');
INSERT INTO `audit_logs` VALUES (98,1,'Store Administrator','admin','Signed in','User signed in successfully.','2026-12-17 05:06:41','2026-12-17 05:06:41');
INSERT INTO `audit_logs` VALUES (99,1,'Store Administrator','admin','Voided sale','Receipt: AQ-00028 · Total reversed: ₱15.00 · Payment: Cash · Amount paid: ₱20.00 · Change: ₱5.00 · Net sale amount reversed: ₱15.00 · Cash drawer: completed sale removed from expected net cash sales · Reason: change of mind · Stock restored: Joy Dishwashing Liquid Lemon Sachet (40ml) × 1','2026-12-17 05:06:56','2026-12-17 05:06:56');
INSERT INTO `audit_logs` VALUES (100,1,'Store Administrator','admin','Signed out','User signed out.','2026-12-17 05:08:09','2026-12-17 05:08:09');
INSERT INTO `audit_logs` VALUES (101,2,'Store Cashier','cashier','Signed in','User signed in successfully.','2026-12-17 05:08:16','2026-12-17 05:08:16');
INSERT INTO `audit_logs` VALUES (102,2,'Store Cashier','cashier','Recorded initial cash balance','Initial cash balance: ₱100.00 · Business date: Dec 17, 2026','2026-12-17 05:08:29','2026-12-17 05:08:29');
INSERT INTO `audit_logs` VALUES (103,2,'Store Cashier','cashier','Completed sale','Receipt: AQ-00031 · Items: Bear Brand Fortified Powdered Milk (33g) × 1 @ ₱25.00, Colgate Greate Regular Flavor Toothpaste Sachet 20g × 1 @ ₱15.00 · Payment: Cash · Subtotal: ₱40.00 · Total: ₱40.00 · Amount Paid: ₱100.00 · Change: ₱60.00','2026-12-17 05:14:16','2026-12-17 05:14:16');
INSERT INTO `audit_logs` VALUES (104,2,'Store Cashier','cashier','Signed out','User signed out.','2026-12-17 05:14:28','2026-12-17 05:14:28');
INSERT INTO `audit_logs` VALUES (105,NULL,'cashier','guest','Failed sign-in attempt','Unsuccessful sign-in attempt for username: cashier','2026-12-17 05:14:36','2026-12-17 05:14:36');
INSERT INTO `audit_logs` VALUES (106,2,'Store Cashier','cashier','Signed in','User signed in successfully.','2026-12-17 05:14:48','2026-12-17 05:14:48');
INSERT INTO `audit_logs` VALUES (107,2,'Store Cashier','cashier','Signed out','User signed out.','2026-12-17 05:16:33','2026-12-17 05:16:33');
INSERT INTO `audit_logs` VALUES (108,NULL,'admin','guest','Failed sign-in attempt','Unsuccessful sign-in attempt for username: admin','2026-12-17 05:16:39','2026-12-17 05:16:39');
INSERT INTO `audit_logs` VALUES (109,1,'Store Administrator','admin','Signed in','User signed in successfully.','2026-12-17 05:16:54','2026-12-17 05:16:54');
INSERT INTO `audit_logs` VALUES (110,1,'Store Administrator','admin','Updated product expiration','Product: Bear Brand Fortified Powdered Milk (33g) · Expiration Date: 2027-09-23 → 2027-09-21','2026-12-17 05:17:19','2026-12-17 05:17:19');
INSERT INTO `audit_logs` VALUES (111,1,'Store Administrator','admin','Signed out','User signed out.','2026-12-17 05:21:31','2026-12-17 05:21:31');
INSERT INTO `audit_logs` VALUES (112,2,'Store Cashier','cashier','Signed in','User signed in successfully.','2026-12-17 05:21:44','2026-12-17 05:21:44');
INSERT INTO `audit_logs` VALUES (113,2,'Store Cashier','cashier','Signed out','User signed out.','2026-12-17 05:36:31','2026-12-17 05:36:31');
INSERT INTO `audit_logs` VALUES (114,8,'Store Owner','owner','Signed in','User signed in successfully.','2026-12-17 05:36:46','2026-12-17 05:36:46');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `cashier_opening_balances`
--

LOCK TABLES `cashier_opening_balances` WRITE;
/*!40000 ALTER TABLE `cashier_opening_balances` DISABLE KEYS */;
INSERT INTO `cashier_opening_balances` VALUES (1,2,'Store Cashier','2026-12-12',54500,'2026-12-12 09:07:07','2026-12-12 09:07:07');
INSERT INTO `cashier_opening_balances` VALUES (2,2,'Store Cashier','2026-12-13',22800,'2026-12-13 02:23:16','2026-12-13 02:23:16');
INSERT INTO `cashier_opening_balances` VALUES (3,2,'Store Cashier','2026-12-17',10000,'2026-12-17 05:08:29','2026-12-17 05:08:29');
/*!40000 ALTER TABLE `cashier_opening_balances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Drinks','2026-12-07 13:15:02','2026-12-11 08:00:57',1);
INSERT INTO `categories` VALUES (2,'Snacks','2026-12-07 13:15:02','2026-12-07 13:15:02',0);
INSERT INTO `categories` VALUES (3,'BABY CARE','2026-12-07 13:15:02','2026-12-11 06:50:54',1);
INSERT INTO `categories` VALUES (4,'Instant Food','2026-12-07 13:15:02','2026-12-11 06:55:57',0);
INSERT INTO `categories` VALUES (5,'Fresh & Produce','2026-12-07 13:15:02','2026-12-07 13:15:02',0);
INSERT INTO `categories` VALUES (6,'Ready-to-Eat','2026-12-07 13:15:02','2026-12-11 08:05:33',1);
INSERT INTO `categories` VALUES (7,'Canned Goods','2026-12-07 13:15:02','2026-12-07 13:15:02',0);
INSERT INTO `categories` VALUES (8,'Personal Care','2026-12-07 13:15:02','2026-12-07 13:15:02',0);
INSERT INTO `categories` VALUES (9,'Household Supplies','2026-12-07 13:15:02','2026-12-11 06:54:34',0);
INSERT INTO `categories` VALUES (10,'Beverage','2026-12-11 06:51:43','2026-12-11 06:51:43',0);
INSERT INTO `categories` VALUES (11,'Baking Supplies','2026-12-11 06:52:07','2026-12-11 06:52:07',0);
INSERT INTO `categories` VALUES (12,'Condiments  & Cooking Essential','2026-12-11 06:52:42','2026-12-11 06:52:42',0);
INSERT INTO `categories` VALUES (13,'Dairy & Refrigerated','2026-12-11 06:53:08','2026-12-11 06:53:08',0);
INSERT INTO `categories` VALUES (14,'Frozen Foods','2026-12-11 06:53:21','2026-12-11 06:53:21',0);
INSERT INTO `categories` VALUES (15,'Kitchen & Home Essentials','2026-12-11 06:54:19','2026-12-11 06:54:19',0);
INSERT INTO `categories` VALUES (16,'Meat &Seafood','2026-12-11 06:56:36','2026-12-11 06:56:36',0);
INSERT INTO `categories` VALUES (17,'Grains & Pasta','2026-12-11 06:58:25','2026-12-11 06:58:25',0);
INSERT INTO `categories` VALUES (18,'Wine & Liquor','2026-12-11 06:58:45','2026-12-11 06:58:45',0);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` VALUES (4,'2026_12_06_000001_create_categories_table',1);
INSERT INTO `migrations` VALUES (5,'2026_12_06_000002_create_products_table',1);
INSERT INTO `migrations` VALUES (6,'2026_12_06_000003_create_sales_table',1);
INSERT INTO `migrations` VALUES (7,'2026_12_06_000004_create_sale_items_table',1);
INSERT INTO `migrations` VALUES (8,'2026_12_06_000005_create_stock_movements_table',1);
INSERT INTO `migrations` VALUES (9,'2026_12_06_000006_create_audit_logs_table',1);
INSERT INTO `migrations` VALUES (10,'2026_12_06_000007_add_cost_price_to_sale_items_table',1);
INSERT INTO `migrations` VALUES (11,'2026_12_07_000808_add_discount_and_payment_reference_to_sales_table',1);
INSERT INTO `migrations` VALUES (12,'2026_12_07_225058_add_unit_price_to_products_table',2);
INSERT INTO `migrations` VALUES (13,'2026_12_11_142631_add_archived_to_categories_table',3);
INSERT INTO `migrations` VALUES (14,'2026_12_11_161239_add_volume_to_products_table',4);
INSERT INTO `migrations` VALUES (15,'2026_12_11_161500_expand_volume_unit_column_on_products_table',5);
INSERT INTO `migrations` VALUES (16,'2026_12_11_161820_backfill_product_volume_from_name',5);
INSERT INTO `migrations` VALUES (17,'2026_12_11_162658_set_product_reorder_point_to_ten',6);
INSERT INTO `migrations` VALUES (18,'2026_12_11_164243_add_expires_at_to_products_table',7);
INSERT INTO `migrations` VALUES (19,'2026_12_12_164221_create_cashier_opening_balances_table',8);
INSERT INTO `migrations` VALUES (20,'2026_12_13_103836_add_voiding_fields_to_sales_table',9);
INSERT INTO `migrations` VALUES (21,'2026_12_17_130125_add_pending_void_request_to_sales_table',10);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Coca-Cola 1.5L','DRI-0001','4800012001501',1,7500,7500,5200,41,'2028-05-02 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',1,1.50,'L');
INSERT INTO `products` VALUES (2,'Coke Mismo 295ml','DRI-0002','4800012000290',1,2200,2200,1400,17,'2028-02-19 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',1,295.00,'mL');
INSERT INTO `products` VALUES (3,'Wilkins Distilled 1L','DRI-0003','4800012110001',1,2800,2800,1800,56,'2027-06-30 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',1,1.00,'L');
INSERT INTO `products` VALUES (4,'San Mig Light 330ml','DRI-0004','4800012440330',1,6000,6000,4200,34,'2028-03-20 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',1,330.00,'mL');
INSERT INTO `products` VALUES (5,'Gatorade Blue Bolt 500ml','DRI-0005','4800012550500',1,5500,5500,3800,22,'2027-09-23 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',1,500.00,'mL');
INSERT INTO `products` VALUES (6,'Lucky Me! Pancit Canton Original','NOO-0006','4800012770065',4,1600,1600,1100,108,'2027-10-21 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,NULL,NULL);
INSERT INTO `products` VALUES (7,'Nissin Cup Noodles Seafood','NOO-0007','4800012771070',4,3500,3500,2400,37,'2028-01-14 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,NULL,NULL);
INSERT INTO `products` VALUES (8,'Argentina Corned Beef 150g','CAN-0008','4800012880150',7,5800,5800,4200,30,'2028-01-31 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,150.00,'gram');
INSERT INTO `products` VALUES (9,'Century Tuna Flakes in Oil 180g','CAN-0009','4800012881180',7,5200,5200,3800,39,'2027-10-30 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,180.00,'gram');
INSERT INTO `products` VALUES (10,'Ligo Sardines 155g','CAN-0010','4800012882155',7,2700,2700,1900,50,'2027-09-11 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,155.00,'gram');
INSERT INTO `products` VALUES (11,'Piattos Cheese 85g','SNA-0011','4800012990085',2,3800,3800,2600,44,'2027-07-02 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,85.00,'gram');
INSERT INTO `products` VALUES (12,'Nova Country Cheddar 78g','SNA-0012','4800012991078',2,3500,3500,2400,42,'2028-04-02 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,78.00,'gram');
INSERT INTO `products` VALUES (13,'Oishi Prawn Crackers 90g','SNA-0013','4800012992090',2,3200,3200,2200,5,'2027-11-13 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,90.00,'gram');
INSERT INTO `products` VALUES (14,'SkyFlakes Crackers 25g','SNA-0014','4800012993025',2,1000,1000,700,77,'2027-08-29 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,25.00,'gram');
INSERT INTO `products` VALUES (15,'Gardenia Classic White Bread 600g','BRE-0015','4800013100600',3,8500,8500,6200,11,'2027-06-08 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',1,600.00,'gram');
INSERT INTO `products` VALUES (16,'Pandesal (per piece)','BRE-0016',NULL,3,500,500,250,16,'2027-08-12 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',1,NULL,NULL);
INSERT INTO `products` VALUES (17,'Siopao Asado','REA-0018',NULL,6,4000,4000,2200,6,'2028-01-15 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',1,NULL,NULL);
INSERT INTO `products` VALUES (18,'Hotdog Sandwich','REA-0019',NULL,6,4500,4500,2500,11,'2027-08-30 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',1,NULL,NULL);
INSERT INTO `products` VALUES (19,'Magnum Classic Ice Cream','SNA-0020','4800013220100',2,7500,7500,5500,19,'2027-12-01 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,NULL,NULL);
INSERT INTO `products` VALUES (20,'Fresh Eggs (per piece)','FRE-0021',NULL,5,1200,900,800,47,'2028-04-16 16:00:00',10,0,'2026-12-07 13:15:02','2026-12-13 02:50:27',0,NULL,NULL);
INSERT INTO `products` VALUES (21,'Banana Lakatan (per kg)','FRE-0022',NULL,5,8000,8000,5500,17,'2027-12-18 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,1000.00,'gram');
INSERT INTO `products` VALUES (22,'Kopiko Brown Coffee (twin pack)','DRI-0023','4800013330010',1,1400,1400,900,72,'2027-06-27 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',1,NULL,NULL);
INSERT INTO `products` VALUES (23,'Safeguard Soap 90g','PER-0024','4800013440090',8,4500,4500,3200,27,'2027-09-25 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,90.00,'gram');
INSERT INTO `products` VALUES (24,'Head & Shoulders Shampoo Sachet 12ml','PER-0025',NULL,8,800,800,500,2,'2028-05-18 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,12.00,'mL');
INSERT INTO `products` VALUES (25,'Surf Detergent Powder 65g','HOU-0026',NULL,9,900,900,600,43,'2027-09-10 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,65.00,'gram');
INSERT INTO `products` VALUES (26,'Zonrox Bleach 250ml','HOU-0027','4800013550250',9,3500,3500,2400,21,'2028-03-27 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,250.00,'mL');
INSERT INTO `products` VALUES (27,'Marlboro Red (per stick)','HOU-0028',NULL,9,1000,1000,700,39,'2027-06-10 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,NULL,NULL);
INSERT INTO `products` VALUES (28,'danny','DRI-0029',NULL,1,7000,7000,6700,1,'2027-08-30 16:00:00',10,1,'2026-12-07 13:15:02','2026-12-11 08:45:17',0,NULL,NULL);
INSERT INTO `products` VALUES (29,'Magnolia  All Purpose Flour  (1kg)','BAK-0001',NULL,11,4000,3000,0,10,'2027-08-29 16:00:00',10,0,'2026-12-11 07:16:59','2026-12-11 08:45:17',0,1000.00,'gram');
INSERT INTO `products` VALUES (30,'Kopiko Blanca Twin Pack','BEV-0001',NULL,10,1600,1200,0,12,'2028-03-07 16:00:00',10,0,'2026-12-11 07:17:55','2026-12-12 08:05:45',0,NULL,NULL);
INSERT INTO `products` VALUES (31,'Mega Sardines in Tomato Sauce (155g)','CAN-0011',NULL,7,4200,2600,0,19,'2028-01-26 16:00:00',10,0,'2026-12-11 07:18:43','2026-12-13 02:50:27',0,155.00,'gram');
INSERT INTO `products` VALUES (32,'UFCC Banana Catsup (320g)','CON-0001',NULL,12,1700,1200,0,10,'2027-09-03 16:00:00',10,0,'2026-12-11 07:19:47','2026-12-11 08:45:17',0,320.00,'gram');
INSERT INTO `products` VALUES (33,'Bear Brand Fortified Powdered Milk (33g)','DAI-0001',NULL,13,2500,2000,2000,19,'2027-09-20 16:00:00',10,0,'2026-12-11 07:20:56','2026-12-17 05:17:19',0,33.00,'gram');
INSERT INTO `products` VALUES (34,'Onion (Per pack/100g)','FRO-0001',NULL,14,2000,1500,0,10,'2027-12-07 16:00:00',10,0,'2026-12-11 07:22:30','2026-12-11 08:45:17',0,100.00,'gram');
INSERT INTO `products` VALUES (35,'C2 Apple Green Tea (500ml)','DRI-0030',NULL,1,2600,1500,0,25,'2028-02-25 16:00:00',10,1,'2026-12-11 07:23:12','2026-12-11 08:45:17',1,500.00,'mL');
INSERT INTO `products` VALUES (36,'Purefoods Tender Juicy Hotdog (1kg)','FRO-0002',NULL,14,21000,18900,0,10,'2027-12-30 16:00:00',10,0,'2026-12-11 07:27:49','2026-12-11 08:45:17',0,1000.00,'gram');
INSERT INTO `products` VALUES (37,'Royal Spaghetti Pasta (400g)','GRA-0001',NULL,17,7200,6650,0,10,'2027-07-19 16:00:00',10,0,'2026-12-11 07:35:09','2026-12-11 08:45:17',0,400.00,'gram');
INSERT INTO `products` VALUES (38,'Joy Dishwashing Liquid Lemon Sachet (40ml)','HOU-0029',NULL,9,1500,1150,0,20,'2027-10-25 16:00:00',10,0,'2026-12-11 07:39:40','2026-12-17 05:06:56',0,40.00,'mL');
INSERT INTO `products` VALUES (39,'Luck Me! Pancit Canton Chilimansi','INS-0001',NULL,4,1500,1295,0,20,'2028-05-08 16:00:00',10,0,'2026-12-11 07:41:16','2026-12-11 08:45:17',0,NULL,NULL);
INSERT INTO `products` VALUES (40,'Reynolds Wrap Aluminum Foil Refill (5m x 30cm)','KIT-0001',NULL,15,11000,9400,0,7,'2028-03-31 16:00:00',10,0,'2026-12-11 07:42:58','2026-12-11 08:45:17',0,NULL,NULL);
INSERT INTO `products` VALUES (41,'Sarangani Bay Prime Boneless Milkfish Belly 400g','MEA-0001',NULL,16,40500,35650,0,4,'2027-10-14 16:00:00',10,0,'2026-12-11 07:45:11','2026-12-11 08:45:17',0,400.00,'gram');
INSERT INTO `products` VALUES (42,'Colgate Greate Regular Flavor Toothpaste Sachet 20g','PER-0026',NULL,8,1500,900,0,24,'2027-07-22 16:00:00',10,0,'2026-12-11 07:48:18','2026-12-17 05:14:16',0,20.00,'gram');
INSERT INTO `products` VALUES (43,'Piattos Cheese (40g)','SNA-0021',NULL,2,2000,1625,0,23,'2027-09-24 16:00:00',10,0,'2026-12-11 07:50:48','2026-12-11 08:45:17',0,40.00,'gram');
INSERT INTO `products` VALUES (44,'Red Horse Beer Much (1L)','WIN-0001',NULL,18,13000,12500,0,5,'2028-03-30 16:00:00',10,0,'2026-12-11 07:52:42','2026-12-11 08:45:17',0,1.00,'L');
INSERT INTO `products` VALUES (45,'Water','BEV-0002',NULL,10,1500,1000,0,30,'2027-03-29 16:00:00',10,0,'2026-12-11 08:49:51','2026-12-11 08:49:51',0,1.00,'L');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `sale_items`
--

LOCK TABLES `sale_items` WRITE;
/*!40000 ALTER TABLE `sale_items` DISABLE KEYS */;
INSERT INTO `sale_items` VALUES (1,1,22,'Kopiko Brown Coffee (twin pack)',2,1400,900,2800,'2026-11-30 16:42:00','2026-11-30 16:42:00');
INSERT INTO `sale_items` VALUES (2,1,16,'Pandesal (per piece)',4,500,250,2000,'2026-11-30 16:42:00','2026-11-30 16:42:00');
INSERT INTO `sale_items` VALUES (3,1,14,'SkyFlakes Crackers 25g',2,1000,700,2000,'2026-11-30 16:42:00','2026-11-30 16:42:00');
INSERT INTO `sale_items` VALUES (4,2,2,'Coke Mismo 295ml',2,2200,1400,4400,'2026-11-30 17:18:00','2026-11-30 17:18:00');
INSERT INTO `sale_items` VALUES (5,2,11,'Piattos Cheese 85g',1,3800,2600,3800,'2026-11-30 17:18:00','2026-11-30 17:18:00');
INSERT INTO `sale_items` VALUES (6,3,6,'Lucky Me! Pancit Canton Original',3,1600,1100,4800,'2026-11-30 20:26:00','2026-11-30 20:26:00');
INSERT INTO `sale_items` VALUES (7,3,3,'Wilkins Distilled 1L',1,2800,1800,2800,'2026-11-30 20:26:00','2026-11-30 20:26:00');
INSERT INTO `sale_items` VALUES (8,3,NULL,'Banana Cue (per stick)',1,2000,800,2000,'2026-11-30 20:26:00','2026-11-30 20:26:00');
INSERT INTO `sale_items` VALUES (9,4,1,'Coca-Cola 1.5L',1,7500,5200,7500,'2026-12-01 02:37:00','2026-12-01 02:37:00');
INSERT INTO `sale_items` VALUES (10,4,9,'Century Tuna Flakes in Oil 180g',1,5200,3800,5200,'2026-12-01 02:37:00','2026-12-01 02:37:00');
INSERT INTO `sale_items` VALUES (11,4,15,'Gardenia Classic White Bread 600g',1,8500,6200,8500,'2026-12-01 02:37:00','2026-12-01 02:37:00');
INSERT INTO `sale_items` VALUES (12,5,22,'Kopiko Brown Coffee (twin pack)',1,1400,900,1400,'2026-12-01 16:05:00','2026-12-01 16:05:00');
INSERT INTO `sale_items` VALUES (13,5,17,'Siopao Asado',2,4000,2200,8000,'2026-12-01 16:05:00','2026-12-01 16:05:00');
INSERT INTO `sale_items` VALUES (14,6,14,'SkyFlakes Crackers 25g',4,1000,700,4000,'2026-12-01 18:44:00','2026-12-01 18:44:00');
INSERT INTO `sale_items` VALUES (15,6,2,'Coke Mismo 295ml',1,2200,1400,2200,'2026-12-01 18:44:00','2026-12-01 18:44:00');
INSERT INTO `sale_items` VALUES (16,6,12,'Nova Country Cheddar 78g',1,3500,2400,3500,'2026-12-01 18:44:00','2026-12-01 18:44:00');
INSERT INTO `sale_items` VALUES (17,7,7,'Nissin Cup Noodles Seafood',2,3500,2400,7000,'2026-12-01 21:12:00','2026-12-01 21:12:00');
INSERT INTO `sale_items` VALUES (18,7,5,'Gatorade Blue Bolt 500ml',1,5500,3800,5500,'2026-12-01 21:12:00','2026-12-01 21:12:00');
INSERT INTO `sale_items` VALUES (19,8,10,'Ligo Sardines 155g',3,2700,1900,8100,'2026-12-02 03:21:00','2026-12-02 03:21:00');
INSERT INTO `sale_items` VALUES (20,8,6,'Lucky Me! Pancit Canton Original',2,1600,1100,3200,'2026-12-02 03:21:00','2026-12-02 03:21:00');
INSERT INTO `sale_items` VALUES (21,8,20,'Fresh Eggs (per piece)',6,1200,800,7200,'2026-12-02 03:21:00','2026-12-02 03:21:00');
INSERT INTO `sale_items` VALUES (22,9,16,'Pandesal (per piece)',6,500,250,3000,'2026-12-02 16:36:00','2026-12-02 16:36:00');
INSERT INTO `sale_items` VALUES (23,9,22,'Kopiko Brown Coffee (twin pack)',2,1400,900,2800,'2026-12-02 16:36:00','2026-12-02 16:36:00');
INSERT INTO `sale_items` VALUES (24,10,11,'Piattos Cheese 85g',2,3800,2600,7600,'2026-12-02 19:08:00','2026-12-02 19:08:00');
INSERT INTO `sale_items` VALUES (25,10,3,'Wilkins Distilled 1L',2,2800,1800,5600,'2026-12-02 19:08:00','2026-12-02 19:08:00');
INSERT INTO `sale_items` VALUES (26,10,14,'SkyFlakes Crackers 25g',2,1000,700,2000,'2026-12-02 19:08:00','2026-12-02 19:08:00');
INSERT INTO `sale_items` VALUES (27,11,19,'Magnum Classic Ice Cream',1,7500,5500,7500,'2026-12-02 23:47:00','2026-12-02 23:47:00');
INSERT INTO `sale_items` VALUES (28,11,13,'Oishi Prawn Crackers 90g',1,3200,2200,3200,'2026-12-02 23:47:00','2026-12-02 23:47:00');
INSERT INTO `sale_items` VALUES (29,11,2,'Coke Mismo 295ml',1,2200,1400,2200,'2026-12-02 23:47:00','2026-12-02 23:47:00');
INSERT INTO `sale_items` VALUES (30,12,9,'Century Tuna Flakes in Oil 180g',2,5200,3800,10400,'2026-12-03 02:54:00','2026-12-03 02:54:00');
INSERT INTO `sale_items` VALUES (31,12,15,'Gardenia Classic White Bread 600g',1,8500,6200,8500,'2026-12-03 02:54:00','2026-12-03 02:54:00');
INSERT INTO `sale_items` VALUES (32,12,21,'Banana Lakatan (per kg)',1,8000,5500,8000,'2026-12-03 02:54:00','2026-12-03 02:54:00');
INSERT INTO `sale_items` VALUES (33,13,24,'Head & Shoulders Shampoo Sachet 12ml',2,800,500,1600,'2026-12-03 16:22:00','2026-12-03 16:22:00');
INSERT INTO `sale_items` VALUES (34,13,23,'Safeguard Soap 90g',1,4500,3200,4500,'2026-12-03 16:22:00','2026-12-03 16:22:00');
INSERT INTO `sale_items` VALUES (35,13,25,'Surf Detergent Powder 65g',2,900,600,1800,'2026-12-03 16:22:00','2026-12-03 16:22:00');
INSERT INTO `sale_items` VALUES (36,14,18,'Hotdog Sandwich',2,4500,2500,9000,'2026-12-03 20:18:00','2026-12-03 20:18:00');
INSERT INTO `sale_items` VALUES (37,14,5,'Gatorade Blue Bolt 500ml',1,5500,3800,5500,'2026-12-03 20:18:00','2026-12-03 20:18:00');
INSERT INTO `sale_items` VALUES (38,15,6,'Lucky Me! Pancit Canton Original',4,1600,1100,6400,'2026-12-04 00:39:00','2026-12-04 00:39:00');
INSERT INTO `sale_items` VALUES (39,15,14,'SkyFlakes Crackers 25g',3,1000,700,3000,'2026-12-04 00:39:00','2026-12-04 00:39:00');
INSERT INTO `sale_items` VALUES (40,15,22,'Kopiko Brown Coffee (twin pack)',1,1400,900,1400,'2026-12-04 00:39:00','2026-12-04 00:39:00');
INSERT INTO `sale_items` VALUES (41,16,4,'San Mig Light 330ml',2,6000,4200,12000,'2026-12-04 04:08:00','2026-12-04 04:08:00');
INSERT INTO `sale_items` VALUES (42,16,12,'Nova Country Cheddar 78g',1,3500,2400,3500,'2026-12-04 04:08:00','2026-12-04 04:08:00');
INSERT INTO `sale_items` VALUES (43,16,11,'Piattos Cheese 85g',1,3800,2600,3800,'2026-12-04 04:08:00','2026-12-04 04:08:00');
INSERT INTO `sale_items` VALUES (44,17,22,'Kopiko Brown Coffee (twin pack)',2,1400,900,2800,'2026-12-04 16:51:00','2026-12-04 16:51:00');
INSERT INTO `sale_items` VALUES (45,17,16,'Pandesal (per piece)',4,500,250,2000,'2026-12-04 16:51:00','2026-12-04 16:51:00');
INSERT INTO `sale_items` VALUES (46,17,NULL,'Banana Cue (per stick)',2,2000,800,4000,'2026-12-04 16:51:00','2026-12-04 16:51:00');
INSERT INTO `sale_items` VALUES (47,18,1,'Coca-Cola 1.5L',2,7500,5200,15000,'2026-12-04 18:27:00','2026-12-04 18:27:00');
INSERT INTO `sale_items` VALUES (48,18,11,'Piattos Cheese 85g',2,3800,2600,7600,'2026-12-04 18:27:00','2026-12-04 18:27:00');
INSERT INTO `sale_items` VALUES (49,18,14,'SkyFlakes Crackers 25g',2,1000,700,2000,'2026-12-04 18:27:00','2026-12-04 18:27:00');
INSERT INTO `sale_items` VALUES (50,19,7,'Nissin Cup Noodles Seafood',1,3500,2400,3500,'2026-12-04 21:34:00','2026-12-04 21:34:00');
INSERT INTO `sale_items` VALUES (51,19,3,'Wilkins Distilled 1L',1,2800,1800,2800,'2026-12-04 21:34:00','2026-12-04 21:34:00');
INSERT INTO `sale_items` VALUES (52,19,17,'Siopao Asado',1,4000,2200,4000,'2026-12-04 21:34:00','2026-12-04 21:34:00');
INSERT INTO `sale_items` VALUES (53,20,10,'Ligo Sardines 155g',2,2700,1900,5400,'2026-12-05 03:46:00','2026-12-05 03:46:00');
INSERT INTO `sale_items` VALUES (54,20,6,'Lucky Me! Pancit Canton Original',3,1600,1100,4800,'2026-12-05 03:46:00','2026-12-05 03:46:00');
INSERT INTO `sale_items` VALUES (55,20,20,'Fresh Eggs (per piece)',4,1200,800,4800,'2026-12-05 03:46:00','2026-12-05 03:46:00');
INSERT INTO `sale_items` VALUES (56,20,26,'Zonrox Bleach 250ml',1,3500,2400,3500,'2026-12-05 03:46:00','2026-12-05 03:46:00');
INSERT INTO `sale_items` VALUES (57,21,1,'Coca-Cola 1.5L',1,7500,5200,7500,'2026-12-05 06:31:00','2026-12-05 06:31:00');
INSERT INTO `sale_items` VALUES (58,22,15,'Gardenia Classic White Bread 600g',1,8500,6200,8500,'2026-12-08 00:54:57','2026-12-08 00:54:57');
INSERT INTO `sale_items` VALUES (59,22,20,'Fresh Eggs (per piece)',1,1200,800,1200,'2026-12-08 00:54:57','2026-12-08 00:54:57');
INSERT INTO `sale_items` VALUES (60,23,18,'Hotdog Sandwich',1,4500,2500,4500,'2026-12-08 01:01:39','2026-12-08 01:01:39');
INSERT INTO `sale_items` VALUES (61,24,1,'Coca-Cola 1.5L',2,7500,5200,15000,'2026-12-08 01:04:23','2026-12-08 01:04:23');
INSERT INTO `sale_items` VALUES (62,25,2,'Coke Mismo 295ml',1,2200,1400,2200,'2026-12-08 07:36:41','2026-12-08 07:36:41');
INSERT INTO `sale_items` VALUES (63,25,18,'Hotdog Sandwich',1,4500,2500,4500,'2026-12-08 07:36:41','2026-12-08 07:36:41');
INSERT INTO `sale_items` VALUES (64,25,20,'Fresh Eggs (per piece)',1,1200,800,1200,'2026-12-08 07:36:41','2026-12-08 07:36:41');
INSERT INTO `sale_items` VALUES (65,25,27,'Marlboro Red (per stick)',1,1000,700,1000,'2026-12-08 07:36:41','2026-12-08 07:36:41');
INSERT INTO `sale_items` VALUES (66,26,2,'Coke Mismo 295ml',1,2200,1400,2200,'2026-12-08 07:40:21','2026-12-08 07:40:21');
INSERT INTO `sale_items` VALUES (67,26,20,'Fresh Eggs (per piece)',1,1200,800,1200,'2026-12-08 07:40:21','2026-12-08 07:40:21');
INSERT INTO `sale_items` VALUES (68,27,1,'Coca-Cola 1.5L',1,7500,5200,7500,'2026-12-08 07:41:34','2026-12-08 07:41:34');
INSERT INTO `sale_items` VALUES (69,28,38,'Joy Dishwashing Liquid Lemon Sachet (40ml)',1,1500,1150,1500,'2026-12-12 09:07:17','2026-12-12 09:07:17');
INSERT INTO `sale_items` VALUES (70,29,31,'Mega Sardines in Tomato Sauce (155g)',1,4200,2600,4200,'2026-12-13 02:49:18','2026-12-13 02:49:18');
INSERT INTO `sale_items` VALUES (71,29,42,'Colgate Greate Regular Flavor Toothpaste Sachet 20g',1,1500,900,1500,'2026-12-13 02:49:18','2026-12-13 02:49:18');
INSERT INTO `sale_items` VALUES (72,30,20,'Fresh Eggs (per piece)',1,1200,900,1200,'2026-12-13 02:49:56','2026-12-13 02:49:56');
INSERT INTO `sale_items` VALUES (73,30,31,'Mega Sardines in Tomato Sauce (155g)',1,4200,2600,4200,'2026-12-13 02:49:56','2026-12-13 02:49:56');
INSERT INTO `sale_items` VALUES (74,31,33,'Bear Brand Fortified Powdered Milk (33g)',1,2500,2000,2500,'2026-12-17 05:14:16','2026-12-17 05:14:16');
INSERT INTO `sale_items` VALUES (75,31,42,'Colgate Greate Regular Flavor Toothpaste Sachet 20g',1,1500,900,1500,'2026-12-17 05:14:16','2026-12-17 05:14:16');
/*!40000 ALTER TABLE `sale_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES (1,'AQ-00001',2,'Store Cashier','Cash',NULL,6800,NULL,0,6800,10000,3200,'2026-11-30 16:42:00','2026-11-30 16:42:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (2,'AQ-00002',2,'Store Cashier','Cash',NULL,8200,NULL,0,8200,10000,1800,'2026-11-30 17:18:00','2026-11-30 17:18:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (3,'AQ-00003',2,'Store Cashier','Cash',NULL,9600,NULL,0,9600,10000,400,'2026-11-30 20:26:00','2026-11-30 20:26:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (4,'AQ-00004',1,'Store Administrator','Cash',NULL,21200,NULL,0,21200,50000,28800,'2026-12-01 02:37:00','2026-12-01 02:37:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (5,'AQ-00005',2,'Store Cashier','Cash',NULL,9400,NULL,0,9400,10000,600,'2026-12-01 16:05:00','2026-12-01 16:05:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (6,'AQ-00006',2,'Store Cashier','Cash',NULL,9700,NULL,0,9700,10000,300,'2026-12-01 18:44:00','2026-12-01 18:44:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (7,'AQ-00007',2,'Store Cashier','Cash',NULL,12500,NULL,0,12500,20000,7500,'2026-12-01 21:12:00','2026-12-01 21:12:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (8,'AQ-00008',1,'Store Administrator','Cash',NULL,18500,NULL,0,18500,20000,1500,'2026-12-02 03:21:00','2026-12-02 03:21:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (9,'AQ-00009',2,'Store Cashier','Cash',NULL,5800,NULL,0,5800,10000,4200,'2026-12-02 16:36:00','2026-12-02 16:36:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (10,'AQ-00010',2,'Store Cashier','Cash',NULL,15200,NULL,0,15200,20000,4800,'2026-12-02 19:08:00','2026-12-02 19:08:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (11,'AQ-00011',2,'Store Cashier','Cash',NULL,12900,NULL,0,12900,20000,7100,'2026-12-02 23:47:00','2026-12-02 23:47:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (12,'AQ-00012',1,'Store Administrator','Cash',NULL,26900,NULL,0,26900,50000,23100,'2026-12-03 02:54:00','2026-12-03 02:54:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (13,'AQ-00013',2,'Store Cashier','Cash',NULL,7900,NULL,0,7900,10000,2100,'2026-12-03 16:22:00','2026-12-03 16:22:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (14,'AQ-00014',2,'Store Cashier','Cash',NULL,14500,NULL,0,14500,20000,5500,'2026-12-03 20:18:00','2026-12-03 20:18:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (15,'AQ-00015',2,'Store Cashier','Cash',NULL,10800,NULL,0,10800,20000,9200,'2026-12-04 00:39:00','2026-12-04 00:39:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (16,'AQ-00016',1,'Store Administrator','Cash',NULL,19300,NULL,0,19300,20000,700,'2026-12-04 04:08:00','2026-12-04 04:08:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (17,'AQ-00017',2,'Store Cashier','Cash',NULL,8800,NULL,0,8800,10000,1200,'2026-12-04 16:51:00','2026-12-04 16:51:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (18,'AQ-00018',2,'Store Cashier','Cash',NULL,24600,NULL,0,24600,20000,25400,'2026-12-04 18:27:00','2026-12-04 18:27:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (19,'AQ-00019',2,'Store Cashier','Cash',NULL,10300,NULL,0,10300,20000,9700,'2026-12-04 21:34:00','2026-12-04 21:34:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (20,'AQ-00020',2,'Store Cashier','Cash',NULL,18500,NULL,0,18500,20000,1500,'2026-12-05 03:46:00','2026-12-05 03:46:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (21,'AQ-00021',1,'Store Administrator','Cash',NULL,7500,NULL,0,7500,NULL,NULL,'2026-12-05 06:31:00','2026-12-05 06:31:00',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (22,'AQ-00022',2,'Store Cashier','Cash',NULL,9700,NULL,0,9700,10000,300,'2026-12-08 00:54:57','2026-12-08 00:54:57',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (23,'AQ-00023',2,'Store Cashier','GCash','4444',4500,NULL,0,4500,4500,0,'2026-12-08 01:01:39','2026-12-08 01:01:39',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (24,'AQ-00024',2,'Store Cashier','Cash',NULL,15000,NULL,0,15000,20000,5000,'2026-12-08 01:04:23','2026-12-08 01:04:23',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (25,'AQ-00025',2,'Store Cashier','Cash',NULL,8900,NULL,0,8900,9000,100,'2026-12-08 07:36:41','2026-12-08 07:36:41',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (26,'AQ-00026',2,'Store Cashier','GCash','52566',3400,'PWD',680,2720,2720,0,'2026-12-08 07:40:21','2026-12-08 07:40:21',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (27,'AQ-00027',2,'Store Cashier','Cash',NULL,7500,NULL,0,7500,8000,500,'2026-12-08 07:41:34','2026-12-08 07:41:34',NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO `sales` VALUES (28,'AQ-00028',2,'Store Cashier','Cash',NULL,1500,NULL,0,1500,2000,500,'2026-12-12 09:07:17','2026-12-17 05:06:56','2026-12-17 05:06:56',1,'Store Administrator','change of mind',NULL,NULL);
INSERT INTO `sales` VALUES (29,'AQ-00029',2,'Store Cashier','Cash',NULL,5700,NULL,0,5700,6000,300,'2026-12-13 02:49:18','2026-12-13 02:49:29','2026-12-13 02:49:29',2,'Store Cashier','wrong item',NULL,NULL);
INSERT INTO `sales` VALUES (30,'AQ-00030',2,'Store Cashier','Cash',NULL,5400,NULL,0,5400,6000,600,'2026-12-13 02:49:56','2026-12-13 02:50:27','2026-12-13 02:50:27',2,'Store Cashier','wrong',NULL,NULL);
INSERT INTO `sales` VALUES (31,'AQ-00031',2,'Store Cashier','Cash',NULL,4000,NULL,0,4000,10000,6000,'2026-12-17 05:14:16','2026-12-17 05:14:16',NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `stock_movements`
--

LOCK TABLES `stock_movements` WRITE;
/*!40000 ALTER TABLE `stock_movements` DISABLE KEYS */;
INSERT INTO `stock_movements` VALUES (1,1,'Coca-Cola 1.5L','initial',48,0,48,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (2,2,'Coke Mismo 295ml','initial',8,0,8,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (3,3,'Wilkins Distilled 1L','initial',60,0,60,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (4,4,'San Mig Light 330ml','initial',36,0,36,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (5,5,'Gatorade Blue Bolt 500ml','initial',24,0,24,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (6,6,'Lucky Me! Pancit Canton Original','initial',120,0,120,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (7,7,'Nissin Cup Noodles Seafood','initial',40,0,40,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (8,8,'Argentina Corned Beef 150g','initial',35,0,35,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (9,9,'Century Tuna Flakes in Oil 180g','initial',42,0,42,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (10,10,'Ligo Sardines 155g','initial',55,0,55,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (11,11,'Piattos Cheese 85g','initial',50,0,50,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (12,12,'Nova Country Cheddar 78g','initial',44,0,44,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (13,13,'Oishi Prawn Crackers 90g','initial',6,0,6,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (14,14,'SkyFlakes Crackers 25g','initial',90,0,90,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (15,15,'Gardenia Classic White Bread 600g','initial',14,0,14,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (16,16,'Pandesal (per piece)','initial',30,0,30,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (17,NULL,'Banana Cue (per stick)','initial',12,0,12,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (18,17,'Siopao Asado','initial',9,0,9,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (19,18,'Hotdog Sandwich','initial',15,0,15,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (20,19,'Magnum Classic Ice Cream','initial',20,0,20,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (21,20,'Fresh Eggs (per piece)','initial',60,0,60,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (22,21,'Banana Lakatan (per kg)','initial',18,0,18,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (23,22,'Kopiko Brown Coffee (twin pack)','initial',80,0,80,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (24,23,'Safeguard Soap 90g','initial',28,0,28,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (25,24,'Head & Shoulders Shampoo Sachet 12ml','initial',4,0,4,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (26,25,'Surf Detergent Powder 65g','initial',45,0,45,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (27,26,'Zonrox Bleach 250ml','initial',22,0,22,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (28,27,'Marlboro Red (per stick)','initial',40,0,40,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00');
INSERT INTO `stock_movements` VALUES (29,28,'danny','initial',1,0,1,'Opening stock',NULL,'2026-12-04 04:25:00','2026-12-04 04:25:00');
INSERT INTO `stock_movements` VALUES (30,22,'Kopiko Brown Coffee (twin pack)','sale',-2,80,78,'Sample sale · Receipt AQ-00001',2,'2026-11-30 16:42:00','2026-11-30 16:42:00');
INSERT INTO `stock_movements` VALUES (31,16,'Pandesal (per piece)','sale',-4,30,26,'Sample sale · Receipt AQ-00001',2,'2026-11-30 16:42:00','2026-11-30 16:42:00');
INSERT INTO `stock_movements` VALUES (32,14,'SkyFlakes Crackers 25g','sale',-2,90,88,'Sample sale · Receipt AQ-00001',2,'2026-11-30 16:42:00','2026-11-30 16:42:00');
INSERT INTO `stock_movements` VALUES (33,2,'Coke Mismo 295ml','sale',-2,8,6,'Sample sale · Receipt AQ-00002',2,'2026-11-30 17:18:00','2026-11-30 17:18:00');
INSERT INTO `stock_movements` VALUES (34,11,'Piattos Cheese 85g','sale',-1,50,49,'Sample sale · Receipt AQ-00002',2,'2026-11-30 17:18:00','2026-11-30 17:18:00');
INSERT INTO `stock_movements` VALUES (35,6,'Lucky Me! Pancit Canton Original','sale',-3,120,117,'Sample sale · Receipt AQ-00003',2,'2026-11-30 20:26:00','2026-11-30 20:26:00');
INSERT INTO `stock_movements` VALUES (36,3,'Wilkins Distilled 1L','sale',-1,60,59,'Sample sale · Receipt AQ-00003',2,'2026-11-30 20:26:00','2026-11-30 20:26:00');
INSERT INTO `stock_movements` VALUES (37,NULL,'Banana Cue (per stick)','sale',-1,12,11,'Sample sale · Receipt AQ-00003',2,'2026-11-30 20:26:00','2026-11-30 20:26:00');
INSERT INTO `stock_movements` VALUES (38,1,'Coca-Cola 1.5L','sale',-1,48,47,'Sample sale · Receipt AQ-00004',1,'2026-12-01 02:37:00','2026-12-01 02:37:00');
INSERT INTO `stock_movements` VALUES (39,9,'Century Tuna Flakes in Oil 180g','sale',-1,42,41,'Sample sale · Receipt AQ-00004',1,'2026-12-01 02:37:00','2026-12-01 02:37:00');
INSERT INTO `stock_movements` VALUES (40,15,'Gardenia Classic White Bread 600g','sale',-1,14,13,'Sample sale · Receipt AQ-00004',1,'2026-12-01 02:37:00','2026-12-01 02:37:00');
INSERT INTO `stock_movements` VALUES (41,22,'Kopiko Brown Coffee (twin pack)','sale',-1,78,77,'Sample sale · Receipt AQ-00005',2,'2026-12-01 16:05:00','2026-12-01 16:05:00');
INSERT INTO `stock_movements` VALUES (42,17,'Siopao Asado','sale',-2,9,7,'Sample sale · Receipt AQ-00005',2,'2026-12-01 16:05:00','2026-12-01 16:05:00');
INSERT INTO `stock_movements` VALUES (43,14,'SkyFlakes Crackers 25g','sale',-4,88,84,'Sample sale · Receipt AQ-00006',2,'2026-12-01 18:44:00','2026-12-01 18:44:00');
INSERT INTO `stock_movements` VALUES (44,2,'Coke Mismo 295ml','sale',-1,6,5,'Sample sale · Receipt AQ-00006',2,'2026-12-01 18:44:00','2026-12-01 18:44:00');
INSERT INTO `stock_movements` VALUES (45,12,'Nova Country Cheddar 78g','sale',-1,44,43,'Sample sale · Receipt AQ-00006',2,'2026-12-01 18:44:00','2026-12-01 18:44:00');
INSERT INTO `stock_movements` VALUES (46,7,'Nissin Cup Noodles Seafood','sale',-2,40,38,'Sample sale · Receipt AQ-00007',2,'2026-12-01 21:12:00','2026-12-01 21:12:00');
INSERT INTO `stock_movements` VALUES (47,5,'Gatorade Blue Bolt 500ml','sale',-1,24,23,'Sample sale · Receipt AQ-00007',2,'2026-12-01 21:12:00','2026-12-01 21:12:00');
INSERT INTO `stock_movements` VALUES (48,10,'Ligo Sardines 155g','sale',-3,55,52,'Sample sale · Receipt AQ-00008',1,'2026-12-02 03:21:00','2026-12-02 03:21:00');
INSERT INTO `stock_movements` VALUES (49,6,'Lucky Me! Pancit Canton Original','sale',-2,117,115,'Sample sale · Receipt AQ-00008',1,'2026-12-02 03:21:00','2026-12-02 03:21:00');
INSERT INTO `stock_movements` VALUES (50,20,'Fresh Eggs (per piece)','sale',-6,60,54,'Sample sale · Receipt AQ-00008',1,'2026-12-02 03:21:00','2026-12-02 03:21:00');
INSERT INTO `stock_movements` VALUES (51,16,'Pandesal (per piece)','sale',-6,26,20,'Sample sale · Receipt AQ-00009',2,'2026-12-02 16:36:00','2026-12-02 16:36:00');
INSERT INTO `stock_movements` VALUES (52,22,'Kopiko Brown Coffee (twin pack)','sale',-2,77,75,'Sample sale · Receipt AQ-00009',2,'2026-12-02 16:36:00','2026-12-02 16:36:00');
INSERT INTO `stock_movements` VALUES (53,11,'Piattos Cheese 85g','sale',-2,49,47,'Sample sale · Receipt AQ-00010',2,'2026-12-02 19:08:00','2026-12-02 19:08:00');
INSERT INTO `stock_movements` VALUES (54,3,'Wilkins Distilled 1L','sale',-2,59,57,'Sample sale · Receipt AQ-00010',2,'2026-12-02 19:08:00','2026-12-02 19:08:00');
INSERT INTO `stock_movements` VALUES (55,14,'SkyFlakes Crackers 25g','sale',-2,84,82,'Sample sale · Receipt AQ-00010',2,'2026-12-02 19:08:00','2026-12-02 19:08:00');
INSERT INTO `stock_movements` VALUES (56,19,'Magnum Classic Ice Cream','sale',-1,20,19,'Sample sale · Receipt AQ-00011',2,'2026-12-02 23:47:00','2026-12-02 23:47:00');
INSERT INTO `stock_movements` VALUES (57,13,'Oishi Prawn Crackers 90g','sale',-1,6,5,'Sample sale · Receipt AQ-00011',2,'2026-12-02 23:47:00','2026-12-02 23:47:00');
INSERT INTO `stock_movements` VALUES (58,2,'Coke Mismo 295ml','sale',-1,5,4,'Sample sale · Receipt AQ-00011',2,'2026-12-02 23:47:00','2026-12-02 23:47:00');
INSERT INTO `stock_movements` VALUES (59,9,'Century Tuna Flakes in Oil 180g','sale',-2,41,39,'Sample sale · Receipt AQ-00012',1,'2026-12-03 02:54:00','2026-12-03 02:54:00');
INSERT INTO `stock_movements` VALUES (60,15,'Gardenia Classic White Bread 600g','sale',-1,13,12,'Sample sale · Receipt AQ-00012',1,'2026-12-03 02:54:00','2026-12-03 02:54:00');
INSERT INTO `stock_movements` VALUES (61,21,'Banana Lakatan (per kg)','sale',-1,18,17,'Sample sale · Receipt AQ-00012',1,'2026-12-03 02:54:00','2026-12-03 02:54:00');
INSERT INTO `stock_movements` VALUES (62,24,'Head & Shoulders Shampoo Sachet 12ml','sale',-2,4,2,'Sample sale · Receipt AQ-00013',2,'2026-12-03 16:22:00','2026-12-03 16:22:00');
INSERT INTO `stock_movements` VALUES (63,23,'Safeguard Soap 90g','sale',-1,28,27,'Sample sale · Receipt AQ-00013',2,'2026-12-03 16:22:00','2026-12-03 16:22:00');
INSERT INTO `stock_movements` VALUES (64,25,'Surf Detergent Powder 65g','sale',-2,45,43,'Sample sale · Receipt AQ-00013',2,'2026-12-03 16:22:00','2026-12-03 16:22:00');
INSERT INTO `stock_movements` VALUES (65,18,'Hotdog Sandwich','sale',-2,15,13,'Sample sale · Receipt AQ-00014',2,'2026-12-03 20:18:00','2026-12-03 20:18:00');
INSERT INTO `stock_movements` VALUES (66,5,'Gatorade Blue Bolt 500ml','sale',-1,23,22,'Sample sale · Receipt AQ-00014',2,'2026-12-03 20:18:00','2026-12-03 20:18:00');
INSERT INTO `stock_movements` VALUES (67,6,'Lucky Me! Pancit Canton Original','sale',-4,115,111,'Sample sale · Receipt AQ-00015',2,'2026-12-04 00:39:00','2026-12-04 00:39:00');
INSERT INTO `stock_movements` VALUES (68,14,'SkyFlakes Crackers 25g','sale',-3,82,79,'Sample sale · Receipt AQ-00015',2,'2026-12-04 00:39:00','2026-12-04 00:39:00');
INSERT INTO `stock_movements` VALUES (69,22,'Kopiko Brown Coffee (twin pack)','sale',-1,75,74,'Sample sale · Receipt AQ-00015',2,'2026-12-04 00:39:00','2026-12-04 00:39:00');
INSERT INTO `stock_movements` VALUES (70,4,'San Mig Light 330ml','sale',-2,36,34,'Sample sale · Receipt AQ-00016',1,'2026-12-04 04:08:00','2026-12-04 04:08:00');
INSERT INTO `stock_movements` VALUES (71,12,'Nova Country Cheddar 78g','sale',-1,43,42,'Sample sale · Receipt AQ-00016',1,'2026-12-04 04:08:00','2026-12-04 04:08:00');
INSERT INTO `stock_movements` VALUES (72,11,'Piattos Cheese 85g','sale',-1,47,46,'Sample sale · Receipt AQ-00016',1,'2026-12-04 04:08:00','2026-12-04 04:08:00');
INSERT INTO `stock_movements` VALUES (73,22,'Kopiko Brown Coffee (twin pack)','sale',-2,74,72,'Sample sale · Receipt AQ-00017',2,'2026-12-04 16:51:00','2026-12-04 16:51:00');
INSERT INTO `stock_movements` VALUES (74,16,'Pandesal (per piece)','sale',-4,20,16,'Sample sale · Receipt AQ-00017',2,'2026-12-04 16:51:00','2026-12-04 16:51:00');
INSERT INTO `stock_movements` VALUES (75,NULL,'Banana Cue (per stick)','sale',-2,11,9,'Sample sale · Receipt AQ-00017',2,'2026-12-04 16:51:00','2026-12-04 16:51:00');
INSERT INTO `stock_movements` VALUES (76,1,'Coca-Cola 1.5L','sale',-2,47,45,'Sample sale · Receipt AQ-00018',2,'2026-12-04 18:27:00','2026-12-04 18:27:00');
INSERT INTO `stock_movements` VALUES (77,11,'Piattos Cheese 85g','sale',-2,46,44,'Sample sale · Receipt AQ-00018',2,'2026-12-04 18:27:00','2026-12-04 18:27:00');
INSERT INTO `stock_movements` VALUES (78,14,'SkyFlakes Crackers 25g','sale',-2,79,77,'Sample sale · Receipt AQ-00018',2,'2026-12-04 18:27:00','2026-12-04 18:27:00');
INSERT INTO `stock_movements` VALUES (79,7,'Nissin Cup Noodles Seafood','sale',-1,38,37,'Sample sale · Receipt AQ-00019',2,'2026-12-04 21:34:00','2026-12-04 21:34:00');
INSERT INTO `stock_movements` VALUES (80,3,'Wilkins Distilled 1L','sale',-1,57,56,'Sample sale · Receipt AQ-00019',2,'2026-12-04 21:34:00','2026-12-04 21:34:00');
INSERT INTO `stock_movements` VALUES (81,17,'Siopao Asado','sale',-1,7,6,'Sample sale · Receipt AQ-00019',2,'2026-12-04 21:34:00','2026-12-04 21:34:00');
INSERT INTO `stock_movements` VALUES (82,10,'Ligo Sardines 155g','sale',-2,52,50,'Sample sale · Receipt AQ-00020',2,'2026-12-05 03:46:00','2026-12-05 03:46:00');
INSERT INTO `stock_movements` VALUES (83,6,'Lucky Me! Pancit Canton Original','sale',-3,111,108,'Sample sale · Receipt AQ-00020',2,'2026-12-05 03:46:00','2026-12-05 03:46:00');
INSERT INTO `stock_movements` VALUES (84,20,'Fresh Eggs (per piece)','sale',-4,54,50,'Sample sale · Receipt AQ-00020',2,'2026-12-05 03:46:00','2026-12-05 03:46:00');
INSERT INTO `stock_movements` VALUES (85,26,'Zonrox Bleach 250ml','sale',-1,22,21,'Sample sale · Receipt AQ-00020',2,'2026-12-05 03:46:00','2026-12-05 03:46:00');
INSERT INTO `stock_movements` VALUES (86,1,'Coca-Cola 1.5L','sale',-1,45,44,'Receipt AQ-00021',1,'2026-12-05 06:31:00','2026-12-05 06:31:00');
INSERT INTO `stock_movements` VALUES (87,15,'Gardenia Classic White Bread 600g','sale',-1,12,11,'Receipt AQ-00022',2,'2026-12-08 00:54:57','2026-12-08 00:54:57');
INSERT INTO `stock_movements` VALUES (88,20,'Fresh Eggs (per piece)','sale',-1,50,49,'Receipt AQ-00022',2,'2026-12-08 00:54:57','2026-12-08 00:54:57');
INSERT INTO `stock_movements` VALUES (89,18,'Hotdog Sandwich','sale',-1,13,12,'Receipt AQ-00023',2,'2026-12-08 01:01:39','2026-12-08 01:01:39');
INSERT INTO `stock_movements` VALUES (90,1,'Coca-Cola 1.5L','sale',-2,44,42,'Receipt AQ-00024',2,'2026-12-08 01:04:23','2026-12-08 01:04:23');
INSERT INTO `stock_movements` VALUES (91,2,'Coke Mismo 295ml','sale',-1,4,3,'Receipt AQ-00025',2,'2026-12-08 07:36:41','2026-12-08 07:36:41');
INSERT INTO `stock_movements` VALUES (92,18,'Hotdog Sandwich','sale',-1,12,11,'Receipt AQ-00025',2,'2026-12-08 07:36:41','2026-12-08 07:36:41');
INSERT INTO `stock_movements` VALUES (93,20,'Fresh Eggs (per piece)','sale',-1,49,48,'Receipt AQ-00025',2,'2026-12-08 07:36:41','2026-12-08 07:36:41');
INSERT INTO `stock_movements` VALUES (94,27,'Marlboro Red (per stick)','sale',-1,40,39,'Receipt AQ-00025',2,'2026-12-08 07:36:41','2026-12-08 07:36:41');
INSERT INTO `stock_movements` VALUES (95,2,'Coke Mismo 295ml','sale',-1,3,2,'Receipt AQ-00026',2,'2026-12-08 07:40:21','2026-12-08 07:40:21');
INSERT INTO `stock_movements` VALUES (96,20,'Fresh Eggs (per piece)','sale',-1,48,47,'Receipt AQ-00026',2,'2026-12-08 07:40:21','2026-12-08 07:40:21');
INSERT INTO `stock_movements` VALUES (97,1,'Coca-Cola 1.5L','sale',-1,42,41,'Receipt AQ-00027',2,'2026-12-08 07:41:34','2026-12-08 07:41:34');
INSERT INTO `stock_movements` VALUES (98,2,'Coke Mismo 295ml','adjustment',15,2,17,NULL,1,'2026-12-08 07:41:59','2026-12-08 07:41:59');
INSERT INTO `stock_movements` VALUES (99,8,'Argentina Corned Beef 150g','adjustment',-5,35,30,'Stock set during product restore',1,'2026-12-08 07:42:27','2026-12-08 07:42:27');
INSERT INTO `stock_movements` VALUES (100,29,'Magnolia  All Purpose Flour  (1kg)','initial',10,0,10,'Opening stock',1,'2026-12-11 07:16:59','2026-12-11 07:16:59');
INSERT INTO `stock_movements` VALUES (101,30,'Kopiko Blanca Twin Pack','initial',10,0,10,'Opening stock',1,'2026-12-11 07:17:55','2026-12-11 07:17:55');
INSERT INTO `stock_movements` VALUES (102,31,'Mega Sardines in Tomato Sauce (155g)','initial',19,0,19,'Opening stock',1,'2026-12-11 07:18:43','2026-12-11 07:18:43');
INSERT INTO `stock_movements` VALUES (103,32,'UFCC Banana Catsup (320g)','initial',10,0,10,'Opening stock',1,'2026-12-11 07:19:47','2026-12-11 07:19:47');
INSERT INTO `stock_movements` VALUES (104,33,'Bear Brand Fortified Powdered Milk (33g)','initial',20,0,20,'Opening stock',1,'2026-12-11 07:20:56','2026-12-11 07:20:56');
INSERT INTO `stock_movements` VALUES (105,34,'Onion (Per pack/100g)','initial',10,0,10,'Opening stock',1,'2026-12-11 07:22:30','2026-12-11 07:22:30');
INSERT INTO `stock_movements` VALUES (106,35,'C2 Apple Green Tea (500ml)','initial',25,0,25,'Opening stock',1,'2026-12-11 07:23:12','2026-12-11 07:23:12');
INSERT INTO `stock_movements` VALUES (107,36,'Purefoods Tender Juicy Hotdog (1kg)','initial',10,0,10,'Opening stock',1,'2026-12-11 07:27:49','2026-12-11 07:27:49');
INSERT INTO `stock_movements` VALUES (108,37,'Royal Spaghetti Pasta (400g)','initial',10,0,10,'Opening stock',1,'2026-12-11 07:35:09','2026-12-11 07:35:09');
INSERT INTO `stock_movements` VALUES (109,38,'Joy Dishwashing Liquid Lemon Sachet (40ml)','initial',20,0,20,'Opening stock',1,'2026-12-11 07:39:40','2026-12-11 07:39:40');
INSERT INTO `stock_movements` VALUES (110,39,'Luck Me! Pancit Canton Chilimansi','initial',20,0,20,'Opening stock',1,'2026-12-11 07:41:16','2026-12-11 07:41:16');
INSERT INTO `stock_movements` VALUES (111,40,'Reynolds Wrap Aluminum Foil Refill (5m x 30cm)','initial',7,0,7,'Opening stock',1,'2026-12-11 07:42:58','2026-12-11 07:42:58');
INSERT INTO `stock_movements` VALUES (112,41,'Sarangani Bay Prime Boneless Milkfish Belly 400g','initial',4,0,4,'Opening stock',1,'2026-12-11 07:45:11','2026-12-11 07:45:11');
INSERT INTO `stock_movements` VALUES (113,42,'Colgate Greate Regular Flavor Toothpaste Sachet 20g','initial',10,0,10,'Opening stock',1,'2026-12-11 07:48:18','2026-12-11 07:48:18');
INSERT INTO `stock_movements` VALUES (114,43,'Piattos Cheese (40g)','initial',23,0,23,'Opening stock',1,'2026-12-11 07:50:48','2026-12-11 07:50:48');
INSERT INTO `stock_movements` VALUES (115,44,'Red Horse Beer Much (1L)','initial',5,0,5,'Opening stock',1,'2026-12-11 07:52:42','2026-12-11 07:52:42');
INSERT INTO `stock_movements` VALUES (116,45,'Water','initial',30,0,30,'Opening stock',1,'2026-12-11 08:49:52','2026-12-11 08:49:52');
INSERT INTO `stock_movements` VALUES (117,42,'Colgate Greate Regular Flavor Toothpaste Sachet 20g','adjustment',15,10,25,NULL,1,'2026-12-12 08:03:11','2026-12-12 08:03:11');
INSERT INTO `stock_movements` VALUES (118,30,'Kopiko Blanca Twin Pack','adjustment',2,10,12,NULL,1,'2026-12-12 08:05:45','2026-12-12 08:05:45');
INSERT INTO `stock_movements` VALUES (119,38,'Joy Dishwashing Liquid Lemon Sachet (40ml)','sale',-1,20,19,'Receipt AQ-00028',2,'2026-12-12 09:07:17','2026-12-12 09:07:17');
INSERT INTO `stock_movements` VALUES (120,31,'Mega Sardines in Tomato Sauce (155g)','sale',-1,19,18,'Receipt AQ-00029',2,'2026-12-13 02:49:18','2026-12-13 02:49:18');
INSERT INTO `stock_movements` VALUES (121,42,'Colgate Greate Regular Flavor Toothpaste Sachet 20g','sale',-1,25,24,'Receipt AQ-00029',2,'2026-12-13 02:49:18','2026-12-13 02:49:18');
INSERT INTO `stock_movements` VALUES (122,31,'Mega Sardines in Tomato Sauce (155g)','sale_void',1,18,19,'Voided receipt AQ-00029',2,'2026-12-13 02:49:29','2026-12-13 02:49:29');
INSERT INTO `stock_movements` VALUES (123,42,'Colgate Greate Regular Flavor Toothpaste Sachet 20g','sale_void',1,24,25,'Voided receipt AQ-00029',2,'2026-12-13 02:49:29','2026-12-13 02:49:29');
INSERT INTO `stock_movements` VALUES (124,20,'Fresh Eggs (per piece)','sale',-1,47,46,'Receipt AQ-00030',2,'2026-12-13 02:49:56','2026-12-13 02:49:56');
INSERT INTO `stock_movements` VALUES (125,31,'Mega Sardines in Tomato Sauce (155g)','sale',-1,19,18,'Receipt AQ-00030',2,'2026-12-13 02:49:56','2026-12-13 02:49:56');
INSERT INTO `stock_movements` VALUES (126,20,'Fresh Eggs (per piece)','sale_void',1,46,47,'Voided receipt AQ-00030',2,'2026-12-13 02:50:27','2026-12-13 02:50:27');
INSERT INTO `stock_movements` VALUES (127,31,'Mega Sardines in Tomato Sauce (155g)','sale_void',1,18,19,'Voided receipt AQ-00030',2,'2026-12-13 02:50:27','2026-12-13 02:50:27');
INSERT INTO `stock_movements` VALUES (128,38,'Joy Dishwashing Liquid Lemon Sachet (40ml)','sale_void',1,19,20,'Voided receipt AQ-00028',1,'2026-12-17 05:06:56','2026-12-17 05:06:56');
INSERT INTO `stock_movements` VALUES (129,33,'Bear Brand Fortified Powdered Milk (33g)','sale',-1,20,19,'Receipt AQ-00031',2,'2026-12-17 05:14:16','2026-12-17 05:14:16');
INSERT INTO `stock_movements` VALUES (130,42,'Colgate Greate Regular Flavor Toothpaste Sachet 20g','sale',-1,25,24,'Receipt AQ-00031',2,'2026-12-17 05:14:16','2026-12-17 05:14:16');
/*!40000 ALTER TABLE `stock_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Store Administrator','admin','$2y$12$IpOUBn3K.FiepgV6rEJcoOT8NheRuCJ90J/NrObPUJCF8wwaE1yCK','admin',1,NULL,'2026-12-07 13:15:01','2026-12-07 13:15:01');
INSERT INTO `users` VALUES (2,'Store Cashier','cashier','$2y$12$NcHfwf6YkraMN.o.wEyY7Obm48ghdgMEu53cLj56y0M6sw4XqBWiq','cashier',1,NULL,'2026-12-07 13:15:01','2026-12-07 13:15:01');
INSERT INTO `users` VALUES (3,'Maria Santos','maria.santos','$2y$12$q5Ni/oEvIhYCkhu2nJGMmusz3uKFm.3ONks0wXeWKN58PhJnePlr6','cashier',1,NULL,'2026-12-07 13:15:01','2026-12-07 13:15:01');
INSERT INTO `users` VALUES (4,'Jose Reyes','jose.reyes','$2y$12$XnDLIPddhCyNrzR8AyDY.epg9GFTrDMlKtL8VgOCq80qraR4re6vO','cashier',1,NULL,'2026-12-07 13:15:01','2026-12-07 13:15:01');
INSERT INTO `users` VALUES (5,'Ana Cruz','ana.cruz','$2y$12$jwbvpVKMQruy.F3.uR5WHOGAAbmvTlWH9tbPl0vxv7nAmXpoLGscG','cashier',1,NULL,'2026-12-07 13:15:01','2026-12-07 23:48:13');
INSERT INTO `users` VALUES (6,'Mark Dela Rosa','mark.delarosa','$2y$12$rV6G1kjAcG5t3saroyp2pe77Ec/VDgKxGXtd.C5.jJggBj1w5DZi6','cashier',1,NULL,'2026-12-07 13:15:02','2026-12-07 13:15:02');
INSERT INTO `users` VALUES (7,'Paolo Garcia','paolo.garcia','$2y$12$JoWUL.T2UzCF45/d/osWEe.W2OLhy8osbtBp8UoCS7i4d2Y5MVqJ2','cashier',1,NULL,'2026-12-07 13:15:02','2026-12-07 13:15:02');
INSERT INTO `users` VALUES (8,'Store Owner','storeowner','$2y$12$ogDGpzpPCSB0QfG5L0FHPecJOXAlOm/vLbsKEpq2IGfmJVyro4qSS','owner',1,NULL,'2026-12-17 05:36:06','2026-12-17 05:37:23');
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

-- Dump completed on 2026-12-17 13:44:43
