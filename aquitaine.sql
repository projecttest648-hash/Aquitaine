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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00001 · 8 items · ₱68.00','2026-11-30 16:42:00','2026-11-30 16:42:00'),(2,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00002 · 3 items · ₱82.00','2026-11-30 17:18:00','2026-11-30 17:18:00'),(3,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00003 · 5 items · ₱96.00','2026-11-30 20:26:00','2026-11-30 20:26:00'),(4,1,'Store Administrator','admin','Completed sale','Receipt AQ-00004 · 3 items · ₱212.00','2026-12-01 02:37:00','2026-12-01 02:37:00'),(5,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00005 · 3 items · ₱94.00','2026-12-01 16:05:00','2026-12-01 16:05:00'),(6,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00006 · 6 items · ₱97.00','2026-12-01 18:44:00','2026-12-01 18:44:00'),(7,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00007 · 3 items · ₱125.00','2026-12-01 21:12:00','2026-12-01 21:12:00'),(8,1,'Store Administrator','admin','Completed sale','Receipt AQ-00008 · 11 items · ₱185.00','2026-12-02 03:21:00','2026-12-02 03:21:00'),(9,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00009 · 8 items · ₱58.00','2026-12-02 16:36:00','2026-12-02 16:36:00'),(10,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00010 · 6 items · ₱152.00','2026-12-02 19:08:00','2026-12-02 19:08:00'),(11,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00011 · 3 items · ₱129.00','2026-12-02 23:47:00','2026-12-02 23:47:00'),(12,1,'Store Administrator','admin','Completed sale','Receipt AQ-00012 · 4 items · ₱269.00','2026-12-03 02:54:00','2026-12-03 02:54:00'),(13,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00013 · 5 items · ₱79.00','2026-12-03 16:22:00','2026-12-03 16:22:00'),(14,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00014 · 3 items · ₱145.00','2026-12-03 20:18:00','2026-12-03 20:18:00'),(15,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00015 · 8 items · ₱108.00','2026-12-04 00:39:00','2026-12-04 00:39:00'),(16,1,'Store Administrator','admin','Completed sale','Receipt AQ-00016 · 4 items · ₱193.00','2026-12-04 04:08:00','2026-12-04 04:08:00'),(17,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00017 · 8 items · ₱88.00','2026-12-04 16:51:00','2026-12-04 16:51:00'),(18,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00018 · 6 items · ₱246.00','2026-12-04 18:27:00','2026-12-04 18:27:00'),(19,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00019 · 3 items · ₱103.00','2026-12-04 21:34:00','2026-12-04 21:34:00'),(20,2,'Store Cashier','cashier','Completed sale','Receipt AQ-00020 · 10 items · ₱185.00','2026-12-05 03:46:00','2026-12-05 03:46:00'),(21,1,'Store Administrator','admin','Completed sale','Receipt AQ-00021 · 1 items · ₱75.00','2026-12-05 06:31:00','2026-12-05 06:31:00'),(22,1,'Store Administrator','admin','Adjusted stock','Product: Coke Mismo 295ml · Stock: 2 → 17 · Change: +15','2026-12-08 07:41:59','2026-12-08 07:41:59'),(23,1,'Store Administrator','admin','Restored product','Product: Argentina Corned Beef 150g · Stock: 35 → 30','2026-12-08 07:42:27','2026-12-08 07:42:27');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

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
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Drinks','2026-12-07 13:15:02','2026-12-07 13:15:02'),(2,'Snacks','2026-12-07 13:15:02','2026-12-07 13:15:02'),(3,'Bread & Bakery','2026-12-07 13:15:02','2026-12-07 13:15:02'),(4,'Noodles','2026-12-07 13:15:02','2026-12-07 13:15:02'),(5,'Fresh & Produce','2026-12-07 13:15:02','2026-12-07 13:15:02'),(6,'Ready-to-Eat','2026-12-07 13:15:02','2026-12-07 13:15:02'),(7,'Canned Goods','2026-12-07 13:15:02','2026-12-07 13:15:02'),(8,'Personal Care','2026-12-07 13:15:02','2026-12-07 13:15:02'),(9,'Household','2026-12-07 13:15:02','2026-12-07 13:15:02');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_06_000001_create_categories_table',1),(5,'2026_12_06_000002_create_products_table',1),(6,'2026_12_06_000003_create_sales_table',1),(7,'2026_12_06_000004_create_sale_items_table',1),(8,'2026_12_06_000005_create_stock_movements_table',1),(9,'2026_12_06_000006_create_audit_logs_table',1),(10,'2026_12_06_000007_add_cost_price_to_sale_items_table',1),(11,'2026_12_07_000808_add_discount_and_payment_reference_to_sales_table',1),(12,'2026_12_07_225058_add_unit_price_to_products_table',2);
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
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint unsigned NOT NULL,
  `selling_price` int NOT NULL,
  `unit_price` int unsigned NOT NULL DEFAULT '0',
  `cost_price` int NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `reorder_point` int NOT NULL DEFAULT '0',
  `archived` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Coca-Cola 1.5L','DRI-0001','4800012001501',1,7500,7500,5200,41,12,0,'2026-12-07 13:15:02','2026-12-08 07:41:34'),(2,'Coke Mismo 295ml','DRI-0002','4800012000290',1,2200,2200,1400,17,12,0,'2026-12-07 13:15:02','2026-12-08 07:41:59'),(3,'Wilkins Distilled 1L','DRI-0003','4800012110001',1,2800,2800,1800,56,15,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(4,'San Mig Light 330ml','DRI-0004','4800012440330',1,6000,6000,4200,34,12,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(5,'Gatorade Blue Bolt 500ml','DRI-0005','4800012550500',1,5500,5500,3800,22,10,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(6,'Lucky Me! Pancit Canton Original','NOO-0006','4800012770065',4,1600,1600,1100,108,30,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(7,'Nissin Cup Noodles Seafood','NOO-0007','4800012771070',4,3500,3500,2400,37,12,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(8,'Argentina Corned Beef 150g','CAN-0008','4800012880150',7,5800,5800,4200,30,10,0,'2026-12-07 13:15:02','2026-12-08 07:42:27'),(9,'Century Tuna Flakes in Oil 180g','CAN-0009','4800012881180',7,5200,5200,3800,39,10,1,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(10,'Ligo Sardines 155g','CAN-0010','4800012882155',7,2700,2700,1900,50,15,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(11,'Piattos Cheese 85g','SNA-0011','4800012990085',2,3800,3800,2600,44,15,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(12,'Nova Country Cheddar 78g','SNA-0012','4800012991078',2,3500,3500,2400,42,15,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(13,'Oishi Prawn Crackers 90g','SNA-0013','4800012992090',2,3200,3200,2200,5,15,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(14,'SkyFlakes Crackers 25g','SNA-0014','4800012993025',2,1000,1000,700,77,25,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(15,'Gardenia Classic White Bread 600g','BRE-0015','4800013100600',3,8500,8500,6200,11,6,0,'2026-12-07 13:15:02','2026-12-08 00:54:57'),(16,'Pandesal (per piece)','BRE-0016',NULL,3,500,500,250,16,10,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(17,'Siopao Asado','REA-0018',NULL,6,4000,4000,2200,6,6,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(18,'Hotdog Sandwich','REA-0019',NULL,6,4500,4500,2500,11,6,0,'2026-12-07 13:15:02','2026-12-08 07:36:41'),(19,'Magnum Classic Ice Cream','SNA-0020','4800013220100',2,7500,7500,5500,19,8,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(20,'Fresh Eggs (per piece)','FRE-0021',NULL,5,1200,1200,800,47,20,0,'2026-12-07 13:15:02','2026-12-08 07:40:21'),(21,'Banana Lakatan (per kg)','FRE-0022',NULL,5,8000,8000,5500,17,5,1,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(22,'Kopiko Brown Coffee (twin pack)','DRI-0023','4800013330010',1,1400,1400,900,72,25,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(23,'Safeguard Soap 90g','PER-0024','4800013440090',8,4500,4500,3200,27,10,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(24,'Head & Shoulders Shampoo Sachet 12ml','PER-0025',NULL,8,800,800,500,2,20,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(25,'Surf Detergent Powder 65g','HOU-0026',NULL,9,900,900,600,43,15,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(26,'Zonrox Bleach 250ml','HOU-0027','4800013550250',9,3500,3500,2400,21,8,0,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(27,'Marlboro Red (per stick)','HOU-0028',NULL,9,1000,1000,700,39,15,0,'2026-12-07 13:15:02','2026-12-08 07:36:41'),(28,'danny','DRI-0029',NULL,1,7000,7000,6700,1,10,1,'2026-12-07 13:15:02','2026-12-07 13:15:02');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_items`
--

LOCK TABLES `sale_items` WRITE;
/*!40000 ALTER TABLE `sale_items` DISABLE KEYS */;
INSERT INTO `sale_items` VALUES (1,1,22,'Kopiko Brown Coffee (twin pack)',2,1400,900,2800,'2026-11-30 16:42:00','2026-11-30 16:42:00'),(2,1,16,'Pandesal (per piece)',4,500,250,2000,'2026-11-30 16:42:00','2026-11-30 16:42:00'),(3,1,14,'SkyFlakes Crackers 25g',2,1000,700,2000,'2026-11-30 16:42:00','2026-11-30 16:42:00'),(4,2,2,'Coke Mismo 295ml',2,2200,1400,4400,'2026-11-30 17:18:00','2026-11-30 17:18:00'),(5,2,11,'Piattos Cheese 85g',1,3800,2600,3800,'2026-11-30 17:18:00','2026-11-30 17:18:00'),(6,3,6,'Lucky Me! Pancit Canton Original',3,1600,1100,4800,'2026-11-30 20:26:00','2026-11-30 20:26:00'),(7,3,3,'Wilkins Distilled 1L',1,2800,1800,2800,'2026-11-30 20:26:00','2026-11-30 20:26:00'),(8,3,NULL,'Banana Cue (per stick)',1,2000,800,2000,'2026-11-30 20:26:00','2026-11-30 20:26:00'),(9,4,1,'Coca-Cola 1.5L',1,7500,5200,7500,'2026-12-01 02:37:00','2026-12-01 02:37:00'),(10,4,9,'Century Tuna Flakes in Oil 180g',1,5200,3800,5200,'2026-12-01 02:37:00','2026-12-01 02:37:00'),(11,4,15,'Gardenia Classic White Bread 600g',1,8500,6200,8500,'2026-12-01 02:37:00','2026-12-01 02:37:00'),(12,5,22,'Kopiko Brown Coffee (twin pack)',1,1400,900,1400,'2026-12-01 16:05:00','2026-12-01 16:05:00'),(13,5,17,'Siopao Asado',2,4000,2200,8000,'2026-12-01 16:05:00','2026-12-01 16:05:00'),(14,6,14,'SkyFlakes Crackers 25g',4,1000,700,4000,'2026-12-01 18:44:00','2026-12-01 18:44:00'),(15,6,2,'Coke Mismo 295ml',1,2200,1400,2200,'2026-12-01 18:44:00','2026-12-01 18:44:00'),(16,6,12,'Nova Country Cheddar 78g',1,3500,2400,3500,'2026-12-01 18:44:00','2026-12-01 18:44:00'),(17,7,7,'Nissin Cup Noodles Seafood',2,3500,2400,7000,'2026-12-01 21:12:00','2026-12-01 21:12:00'),(18,7,5,'Gatorade Blue Bolt 500ml',1,5500,3800,5500,'2026-12-01 21:12:00','2026-12-01 21:12:00'),(19,8,10,'Ligo Sardines 155g',3,2700,1900,8100,'2026-12-02 03:21:00','2026-12-02 03:21:00'),(20,8,6,'Lucky Me! Pancit Canton Original',2,1600,1100,3200,'2026-12-02 03:21:00','2026-12-02 03:21:00'),(21,8,20,'Fresh Eggs (per piece)',6,1200,800,7200,'2026-12-02 03:21:00','2026-12-02 03:21:00'),(22,9,16,'Pandesal (per piece)',6,500,250,3000,'2026-12-02 16:36:00','2026-12-02 16:36:00'),(23,9,22,'Kopiko Brown Coffee (twin pack)',2,1400,900,2800,'2026-12-02 16:36:00','2026-12-02 16:36:00'),(24,10,11,'Piattos Cheese 85g',2,3800,2600,7600,'2026-12-02 19:08:00','2026-12-02 19:08:00'),(25,10,3,'Wilkins Distilled 1L',2,2800,1800,5600,'2026-12-02 19:08:00','2026-12-02 19:08:00'),(26,10,14,'SkyFlakes Crackers 25g',2,1000,700,2000,'2026-12-02 19:08:00','2026-12-02 19:08:00'),(27,11,19,'Magnum Classic Ice Cream',1,7500,5500,7500,'2026-12-02 23:47:00','2026-12-02 23:47:00'),(28,11,13,'Oishi Prawn Crackers 90g',1,3200,2200,3200,'2026-12-02 23:47:00','2026-12-02 23:47:00'),(29,11,2,'Coke Mismo 295ml',1,2200,1400,2200,'2026-12-02 23:47:00','2026-12-02 23:47:00'),(30,12,9,'Century Tuna Flakes in Oil 180g',2,5200,3800,10400,'2026-12-03 02:54:00','2026-12-03 02:54:00'),(31,12,15,'Gardenia Classic White Bread 600g',1,8500,6200,8500,'2026-12-03 02:54:00','2026-12-03 02:54:00'),(32,12,21,'Banana Lakatan (per kg)',1,8000,5500,8000,'2026-12-03 02:54:00','2026-12-03 02:54:00'),(33,13,24,'Head & Shoulders Shampoo Sachet 12ml',2,800,500,1600,'2026-12-03 16:22:00','2026-12-03 16:22:00'),(34,13,23,'Safeguard Soap 90g',1,4500,3200,4500,'2026-12-03 16:22:00','2026-12-03 16:22:00'),(35,13,25,'Surf Detergent Powder 65g',2,900,600,1800,'2026-12-03 16:22:00','2026-12-03 16:22:00'),(36,14,18,'Hotdog Sandwich',2,4500,2500,9000,'2026-12-03 20:18:00','2026-12-03 20:18:00'),(37,14,5,'Gatorade Blue Bolt 500ml',1,5500,3800,5500,'2026-12-03 20:18:00','2026-12-03 20:18:00'),(38,15,6,'Lucky Me! Pancit Canton Original',4,1600,1100,6400,'2026-12-04 00:39:00','2026-12-04 00:39:00'),(39,15,14,'SkyFlakes Crackers 25g',3,1000,700,3000,'2026-12-04 00:39:00','2026-12-04 00:39:00'),(40,15,22,'Kopiko Brown Coffee (twin pack)',1,1400,900,1400,'2026-12-04 00:39:00','2026-12-04 00:39:00'),(41,16,4,'San Mig Light 330ml',2,6000,4200,12000,'2026-12-04 04:08:00','2026-12-04 04:08:00'),(42,16,12,'Nova Country Cheddar 78g',1,3500,2400,3500,'2026-12-04 04:08:00','2026-12-04 04:08:00'),(43,16,11,'Piattos Cheese 85g',1,3800,2600,3800,'2026-12-04 04:08:00','2026-12-04 04:08:00'),(44,17,22,'Kopiko Brown Coffee (twin pack)',2,1400,900,2800,'2026-12-04 16:51:00','2026-12-04 16:51:00'),(45,17,16,'Pandesal (per piece)',4,500,250,2000,'2026-12-04 16:51:00','2026-12-04 16:51:00'),(46,17,NULL,'Banana Cue (per stick)',2,2000,800,4000,'2026-12-04 16:51:00','2026-12-04 16:51:00'),(47,18,1,'Coca-Cola 1.5L',2,7500,5200,15000,'2026-12-04 18:27:00','2026-12-04 18:27:00'),(48,18,11,'Piattos Cheese 85g',2,3800,2600,7600,'2026-12-04 18:27:00','2026-12-04 18:27:00'),(49,18,14,'SkyFlakes Crackers 25g',2,1000,700,2000,'2026-12-04 18:27:00','2026-12-04 18:27:00'),(50,19,7,'Nissin Cup Noodles Seafood',1,3500,2400,3500,'2026-12-04 21:34:00','2026-12-04 21:34:00'),(51,19,3,'Wilkins Distilled 1L',1,2800,1800,2800,'2026-12-04 21:34:00','2026-12-04 21:34:00'),(52,19,17,'Siopao Asado',1,4000,2200,4000,'2026-12-04 21:34:00','2026-12-04 21:34:00'),(53,20,10,'Ligo Sardines 155g',2,2700,1900,5400,'2026-12-05 03:46:00','2026-12-05 03:46:00'),(54,20,6,'Lucky Me! Pancit Canton Original',3,1600,1100,4800,'2026-12-05 03:46:00','2026-12-05 03:46:00'),(55,20,20,'Fresh Eggs (per piece)',4,1200,800,4800,'2026-12-05 03:46:00','2026-12-05 03:46:00'),(56,20,26,'Zonrox Bleach 250ml',1,3500,2400,3500,'2026-12-05 03:46:00','2026-12-05 03:46:00'),(57,21,1,'Coca-Cola 1.5L',1,7500,5200,7500,'2026-12-05 06:31:00','2026-12-05 06:31:00'),(58,22,15,'Gardenia Classic White Bread 600g',1,8500,6200,8500,'2026-12-08 00:54:57','2026-12-08 00:54:57'),(59,22,20,'Fresh Eggs (per piece)',1,1200,800,1200,'2026-12-08 00:54:57','2026-12-08 00:54:57'),(60,23,18,'Hotdog Sandwich',1,4500,2500,4500,'2026-12-08 01:01:39','2026-12-08 01:01:39'),(61,24,1,'Coca-Cola 1.5L',2,7500,5200,15000,'2026-12-08 01:04:23','2026-12-08 01:04:23'),(62,25,2,'Coke Mismo 295ml',1,2200,1400,2200,'2026-12-08 07:36:41','2026-12-08 07:36:41'),(63,25,18,'Hotdog Sandwich',1,4500,2500,4500,'2026-12-08 07:36:41','2026-12-08 07:36:41'),(64,25,20,'Fresh Eggs (per piece)',1,1200,800,1200,'2026-12-08 07:36:41','2026-12-08 07:36:41'),(65,25,27,'Marlboro Red (per stick)',1,1000,700,1000,'2026-12-08 07:36:41','2026-12-08 07:36:41'),(66,26,2,'Coke Mismo 295ml',1,2200,1400,2200,'2026-12-08 07:40:21','2026-12-08 07:40:21'),(67,26,20,'Fresh Eggs (per piece)',1,1200,800,1200,'2026-12-08 07:40:21','2026-12-08 07:40:21'),(68,27,1,'Coca-Cola 1.5L',1,7500,5200,7500,'2026-12-08 07:41:34','2026-12-08 07:41:34');
/*!40000 ALTER TABLE `sale_items` ENABLE KEYS */;
UNLOCK TABLES;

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
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_receipt_no_unique` (`receipt_no`),
  KEY `sales_user_id_foreign` (`user_id`),
  CONSTRAINT `sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES (1,'AQ-00001',2,'Store Cashier','Cash',NULL,6800,NULL,0,6800,10000,3200,'2026-11-30 16:42:00','2026-11-30 16:42:00'),(2,'AQ-00002',2,'Store Cashier','Cash',NULL,8200,NULL,0,8200,10000,1800,'2026-11-30 17:18:00','2026-11-30 17:18:00'),(3,'AQ-00003',2,'Store Cashier','Cash',NULL,9600,NULL,0,9600,10000,400,'2026-11-30 20:26:00','2026-11-30 20:26:00'),(4,'AQ-00004',1,'Store Administrator','Cash',NULL,21200,NULL,0,21200,50000,28800,'2026-12-01 02:37:00','2026-12-01 02:37:00'),(5,'AQ-00005',2,'Store Cashier','Cash',NULL,9400,NULL,0,9400,10000,600,'2026-12-01 16:05:00','2026-12-01 16:05:00'),(6,'AQ-00006',2,'Store Cashier','Cash',NULL,9700,NULL,0,9700,10000,300,'2026-12-01 18:44:00','2026-12-01 18:44:00'),(7,'AQ-00007',2,'Store Cashier','Cash',NULL,12500,NULL,0,12500,20000,7500,'2026-12-01 21:12:00','2026-12-01 21:12:00'),(8,'AQ-00008',1,'Store Administrator','Cash',NULL,18500,NULL,0,18500,20000,1500,'2026-12-02 03:21:00','2026-12-02 03:21:00'),(9,'AQ-00009',2,'Store Cashier','Cash',NULL,5800,NULL,0,5800,10000,4200,'2026-12-02 16:36:00','2026-12-02 16:36:00'),(10,'AQ-00010',2,'Store Cashier','Cash',NULL,15200,NULL,0,15200,20000,4800,'2026-12-02 19:08:00','2026-12-02 19:08:00'),(11,'AQ-00011',2,'Store Cashier','Cash',NULL,12900,NULL,0,12900,20000,7100,'2026-12-02 23:47:00','2026-12-02 23:47:00'),(12,'AQ-00012',1,'Store Administrator','Cash',NULL,26900,NULL,0,26900,50000,23100,'2026-12-03 02:54:00','2026-12-03 02:54:00'),(13,'AQ-00013',2,'Store Cashier','Cash',NULL,7900,NULL,0,7900,10000,2100,'2026-12-03 16:22:00','2026-12-03 16:22:00'),(14,'AQ-00014',2,'Store Cashier','Cash',NULL,14500,NULL,0,14500,20000,5500,'2026-12-03 20:18:00','2026-12-03 20:18:00'),(15,'AQ-00015',2,'Store Cashier','Cash',NULL,10800,NULL,0,10800,20000,9200,'2026-12-04 00:39:00','2026-12-04 00:39:00'),(16,'AQ-00016',1,'Store Administrator','Cash',NULL,19300,NULL,0,19300,20000,700,'2026-12-04 04:08:00','2026-12-04 04:08:00'),(17,'AQ-00017',2,'Store Cashier','Cash',NULL,8800,NULL,0,8800,10000,1200,'2026-12-04 16:51:00','2026-12-04 16:51:00'),(18,'AQ-00018',2,'Store Cashier','Cash',NULL,24600,NULL,0,24600,20000,25400,'2026-12-04 18:27:00','2026-12-04 18:27:00'),(19,'AQ-00019',2,'Store Cashier','Cash',NULL,10300,NULL,0,10300,20000,9700,'2026-12-04 21:34:00','2026-12-04 21:34:00'),(20,'AQ-00020',2,'Store Cashier','Cash',NULL,18500,NULL,0,18500,20000,1500,'2026-12-05 03:46:00','2026-12-05 03:46:00'),(21,'AQ-00021',1,'Store Administrator','Cash',NULL,7500,NULL,0,7500,NULL,NULL,'2026-12-05 06:31:00','2026-12-05 06:31:00'),(22,'AQ-00022',2,'Store Cashier','Cash',NULL,9700,NULL,0,9700,10000,300,'2026-12-08 00:54:57','2026-12-08 00:54:57'),(23,'AQ-00023',2,'Store Cashier','GCash','4444',4500,NULL,0,4500,4500,0,'2026-12-08 01:01:39','2026-12-08 01:01:39'),(24,'AQ-00024',2,'Store Cashier','Cash',NULL,15000,NULL,0,15000,20000,5000,'2026-12-08 01:04:23','2026-12-08 01:04:23'),(25,'AQ-00025',2,'Store Cashier','Cash',NULL,8900,NULL,0,8900,9000,100,'2026-12-08 07:36:41','2026-12-08 07:36:41'),(26,'AQ-00026',2,'Store Cashier','GCash','52566',3400,'PWD',680,2720,2720,0,'2026-12-08 07:40:21','2026-12-08 07:40:21'),(27,'AQ-00027',2,'Store Cashier','Cash',NULL,7500,NULL,0,7500,8000,500,'2026-12-08 07:41:34','2026-12-08 07:41:34');
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_movements`
--

LOCK TABLES `stock_movements` WRITE;
/*!40000 ALTER TABLE `stock_movements` DISABLE KEYS */;
INSERT INTO `stock_movements` VALUES (1,1,'Coca-Cola 1.5L','initial',48,0,48,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(2,2,'Coke Mismo 295ml','initial',8,0,8,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(3,3,'Wilkins Distilled 1L','initial',60,0,60,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(4,4,'San Mig Light 330ml','initial',36,0,36,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(5,5,'Gatorade Blue Bolt 500ml','initial',24,0,24,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(6,6,'Lucky Me! Pancit Canton Original','initial',120,0,120,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(7,7,'Nissin Cup Noodles Seafood','initial',40,0,40,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(8,8,'Argentina Corned Beef 150g','initial',35,0,35,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(9,9,'Century Tuna Flakes in Oil 180g','initial',42,0,42,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(10,10,'Ligo Sardines 155g','initial',55,0,55,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(11,11,'Piattos Cheese 85g','initial',50,0,50,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(12,12,'Nova Country Cheddar 78g','initial',44,0,44,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(13,13,'Oishi Prawn Crackers 90g','initial',6,0,6,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(14,14,'SkyFlakes Crackers 25g','initial',90,0,90,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(15,15,'Gardenia Classic White Bread 600g','initial',14,0,14,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(16,16,'Pandesal (per piece)','initial',30,0,30,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(17,NULL,'Banana Cue (per stick)','initial',12,0,12,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(18,17,'Siopao Asado','initial',9,0,9,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(19,18,'Hotdog Sandwich','initial',15,0,15,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(20,19,'Magnum Classic Ice Cream','initial',20,0,20,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(21,20,'Fresh Eggs (per piece)','initial',60,0,60,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(22,21,'Banana Lakatan (per kg)','initial',18,0,18,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(23,22,'Kopiko Brown Coffee (twin pack)','initial',80,0,80,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(24,23,'Safeguard Soap 90g','initial',28,0,28,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(25,24,'Head & Shoulders Shampoo Sachet 12ml','initial',4,0,4,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(26,25,'Surf Detergent Powder 65g','initial',45,0,45,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(27,26,'Zonrox Bleach 250ml','initial',22,0,22,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(28,27,'Marlboro Red (per stick)','initial',40,0,40,'Opening stock',NULL,'2026-12-03 08:08:00','2026-12-03 08:08:00'),(29,28,'danny','initial',1,0,1,'Opening stock',NULL,'2026-12-04 04:25:00','2026-12-04 04:25:00'),(30,22,'Kopiko Brown Coffee (twin pack)','sale',-2,80,78,'Sample sale · Receipt AQ-00001',2,'2026-11-30 16:42:00','2026-11-30 16:42:00'),(31,16,'Pandesal (per piece)','sale',-4,30,26,'Sample sale · Receipt AQ-00001',2,'2026-11-30 16:42:00','2026-11-30 16:42:00'),(32,14,'SkyFlakes Crackers 25g','sale',-2,90,88,'Sample sale · Receipt AQ-00001',2,'2026-11-30 16:42:00','2026-11-30 16:42:00'),(33,2,'Coke Mismo 295ml','sale',-2,8,6,'Sample sale · Receipt AQ-00002',2,'2026-11-30 17:18:00','2026-11-30 17:18:00'),(34,11,'Piattos Cheese 85g','sale',-1,50,49,'Sample sale · Receipt AQ-00002',2,'2026-11-30 17:18:00','2026-11-30 17:18:00'),(35,6,'Lucky Me! Pancit Canton Original','sale',-3,120,117,'Sample sale · Receipt AQ-00003',2,'2026-11-30 20:26:00','2026-11-30 20:26:00'),(36,3,'Wilkins Distilled 1L','sale',-1,60,59,'Sample sale · Receipt AQ-00003',2,'2026-11-30 20:26:00','2026-11-30 20:26:00'),(37,NULL,'Banana Cue (per stick)','sale',-1,12,11,'Sample sale · Receipt AQ-00003',2,'2026-11-30 20:26:00','2026-11-30 20:26:00'),(38,1,'Coca-Cola 1.5L','sale',-1,48,47,'Sample sale · Receipt AQ-00004',1,'2026-12-01 02:37:00','2026-12-01 02:37:00'),(39,9,'Century Tuna Flakes in Oil 180g','sale',-1,42,41,'Sample sale · Receipt AQ-00004',1,'2026-12-01 02:37:00','2026-12-01 02:37:00'),(40,15,'Gardenia Classic White Bread 600g','sale',-1,14,13,'Sample sale · Receipt AQ-00004',1,'2026-12-01 02:37:00','2026-12-01 02:37:00'),(41,22,'Kopiko Brown Coffee (twin pack)','sale',-1,78,77,'Sample sale · Receipt AQ-00005',2,'2026-12-01 16:05:00','2026-12-01 16:05:00'),(42,17,'Siopao Asado','sale',-2,9,7,'Sample sale · Receipt AQ-00005',2,'2026-12-01 16:05:00','2026-12-01 16:05:00'),(43,14,'SkyFlakes Crackers 25g','sale',-4,88,84,'Sample sale · Receipt AQ-00006',2,'2026-12-01 18:44:00','2026-12-01 18:44:00'),(44,2,'Coke Mismo 295ml','sale',-1,6,5,'Sample sale · Receipt AQ-00006',2,'2026-12-01 18:44:00','2026-12-01 18:44:00'),(45,12,'Nova Country Cheddar 78g','sale',-1,44,43,'Sample sale · Receipt AQ-00006',2,'2026-12-01 18:44:00','2026-12-01 18:44:00'),(46,7,'Nissin Cup Noodles Seafood','sale',-2,40,38,'Sample sale · Receipt AQ-00007',2,'2026-12-01 21:12:00','2026-12-01 21:12:00'),(47,5,'Gatorade Blue Bolt 500ml','sale',-1,24,23,'Sample sale · Receipt AQ-00007',2,'2026-12-01 21:12:00','2026-12-01 21:12:00'),(48,10,'Ligo Sardines 155g','sale',-3,55,52,'Sample sale · Receipt AQ-00008',1,'2026-12-02 03:21:00','2026-12-02 03:21:00'),(49,6,'Lucky Me! Pancit Canton Original','sale',-2,117,115,'Sample sale · Receipt AQ-00008',1,'2026-12-02 03:21:00','2026-12-02 03:21:00'),(50,20,'Fresh Eggs (per piece)','sale',-6,60,54,'Sample sale · Receipt AQ-00008',1,'2026-12-02 03:21:00','2026-12-02 03:21:00'),(51,16,'Pandesal (per piece)','sale',-6,26,20,'Sample sale · Receipt AQ-00009',2,'2026-12-02 16:36:00','2026-12-02 16:36:00'),(52,22,'Kopiko Brown Coffee (twin pack)','sale',-2,77,75,'Sample sale · Receipt AQ-00009',2,'2026-12-02 16:36:00','2026-12-02 16:36:00'),(53,11,'Piattos Cheese 85g','sale',-2,49,47,'Sample sale · Receipt AQ-00010',2,'2026-12-02 19:08:00','2026-12-02 19:08:00'),(54,3,'Wilkins Distilled 1L','sale',-2,59,57,'Sample sale · Receipt AQ-00010',2,'2026-12-02 19:08:00','2026-12-02 19:08:00'),(55,14,'SkyFlakes Crackers 25g','sale',-2,84,82,'Sample sale · Receipt AQ-00010',2,'2026-12-02 19:08:00','2026-12-02 19:08:00'),(56,19,'Magnum Classic Ice Cream','sale',-1,20,19,'Sample sale · Receipt AQ-00011',2,'2026-12-02 23:47:00','2026-12-02 23:47:00'),(57,13,'Oishi Prawn Crackers 90g','sale',-1,6,5,'Sample sale · Receipt AQ-00011',2,'2026-12-02 23:47:00','2026-12-02 23:47:00'),(58,2,'Coke Mismo 295ml','sale',-1,5,4,'Sample sale · Receipt AQ-00011',2,'2026-12-02 23:47:00','2026-12-02 23:47:00'),(59,9,'Century Tuna Flakes in Oil 180g','sale',-2,41,39,'Sample sale · Receipt AQ-00012',1,'2026-12-03 02:54:00','2026-12-03 02:54:00'),(60,15,'Gardenia Classic White Bread 600g','sale',-1,13,12,'Sample sale · Receipt AQ-00012',1,'2026-12-03 02:54:00','2026-12-03 02:54:00'),(61,21,'Banana Lakatan (per kg)','sale',-1,18,17,'Sample sale · Receipt AQ-00012',1,'2026-12-03 02:54:00','2026-12-03 02:54:00'),(62,24,'Head & Shoulders Shampoo Sachet 12ml','sale',-2,4,2,'Sample sale · Receipt AQ-00013',2,'2026-12-03 16:22:00','2026-12-03 16:22:00'),(63,23,'Safeguard Soap 90g','sale',-1,28,27,'Sample sale · Receipt AQ-00013',2,'2026-12-03 16:22:00','2026-12-03 16:22:00'),(64,25,'Surf Detergent Powder 65g','sale',-2,45,43,'Sample sale · Receipt AQ-00013',2,'2026-12-03 16:22:00','2026-12-03 16:22:00'),(65,18,'Hotdog Sandwich','sale',-2,15,13,'Sample sale · Receipt AQ-00014',2,'2026-12-03 20:18:00','2026-12-03 20:18:00'),(66,5,'Gatorade Blue Bolt 500ml','sale',-1,23,22,'Sample sale · Receipt AQ-00014',2,'2026-12-03 20:18:00','2026-12-03 20:18:00'),(67,6,'Lucky Me! Pancit Canton Original','sale',-4,115,111,'Sample sale · Receipt AQ-00015',2,'2026-12-04 00:39:00','2026-12-04 00:39:00'),(68,14,'SkyFlakes Crackers 25g','sale',-3,82,79,'Sample sale · Receipt AQ-00015',2,'2026-12-04 00:39:00','2026-12-04 00:39:00'),(69,22,'Kopiko Brown Coffee (twin pack)','sale',-1,75,74,'Sample sale · Receipt AQ-00015',2,'2026-12-04 00:39:00','2026-12-04 00:39:00'),(70,4,'San Mig Light 330ml','sale',-2,36,34,'Sample sale · Receipt AQ-00016',1,'2026-12-04 04:08:00','2026-12-04 04:08:00'),(71,12,'Nova Country Cheddar 78g','sale',-1,43,42,'Sample sale · Receipt AQ-00016',1,'2026-12-04 04:08:00','2026-12-04 04:08:00'),(72,11,'Piattos Cheese 85g','sale',-1,47,46,'Sample sale · Receipt AQ-00016',1,'2026-12-04 04:08:00','2026-12-04 04:08:00'),(73,22,'Kopiko Brown Coffee (twin pack)','sale',-2,74,72,'Sample sale · Receipt AQ-00017',2,'2026-12-04 16:51:00','2026-12-04 16:51:00'),(74,16,'Pandesal (per piece)','sale',-4,20,16,'Sample sale · Receipt AQ-00017',2,'2026-12-04 16:51:00','2026-12-04 16:51:00'),(75,NULL,'Banana Cue (per stick)','sale',-2,11,9,'Sample sale · Receipt AQ-00017',2,'2026-12-04 16:51:00','2026-12-04 16:51:00'),(76,1,'Coca-Cola 1.5L','sale',-2,47,45,'Sample sale · Receipt AQ-00018',2,'2026-12-04 18:27:00','2026-12-04 18:27:00'),(77,11,'Piattos Cheese 85g','sale',-2,46,44,'Sample sale · Receipt AQ-00018',2,'2026-12-04 18:27:00','2026-12-04 18:27:00'),(78,14,'SkyFlakes Crackers 25g','sale',-2,79,77,'Sample sale · Receipt AQ-00018',2,'2026-12-04 18:27:00','2026-12-04 18:27:00'),(79,7,'Nissin Cup Noodles Seafood','sale',-1,38,37,'Sample sale · Receipt AQ-00019',2,'2026-12-04 21:34:00','2026-12-04 21:34:00'),(80,3,'Wilkins Distilled 1L','sale',-1,57,56,'Sample sale · Receipt AQ-00019',2,'2026-12-04 21:34:00','2026-12-04 21:34:00'),(81,17,'Siopao Asado','sale',-1,7,6,'Sample sale · Receipt AQ-00019',2,'2026-12-04 21:34:00','2026-12-04 21:34:00'),(82,10,'Ligo Sardines 155g','sale',-2,52,50,'Sample sale · Receipt AQ-00020',2,'2026-12-05 03:46:00','2026-12-05 03:46:00'),(83,6,'Lucky Me! Pancit Canton Original','sale',-3,111,108,'Sample sale · Receipt AQ-00020',2,'2026-12-05 03:46:00','2026-12-05 03:46:00'),(84,20,'Fresh Eggs (per piece)','sale',-4,54,50,'Sample sale · Receipt AQ-00020',2,'2026-12-05 03:46:00','2026-12-05 03:46:00'),(85,26,'Zonrox Bleach 250ml','sale',-1,22,21,'Sample sale · Receipt AQ-00020',2,'2026-12-05 03:46:00','2026-12-05 03:46:00'),(86,1,'Coca-Cola 1.5L','sale',-1,45,44,'Receipt AQ-00021',1,'2026-12-05 06:31:00','2026-12-05 06:31:00'),(87,15,'Gardenia Classic White Bread 600g','sale',-1,12,11,'Receipt AQ-00022',2,'2026-12-08 00:54:57','2026-12-08 00:54:57'),(88,20,'Fresh Eggs (per piece)','sale',-1,50,49,'Receipt AQ-00022',2,'2026-12-08 00:54:57','2026-12-08 00:54:57'),(89,18,'Hotdog Sandwich','sale',-1,13,12,'Receipt AQ-00023',2,'2026-12-08 01:01:39','2026-12-08 01:01:39'),(90,1,'Coca-Cola 1.5L','sale',-2,44,42,'Receipt AQ-00024',2,'2026-12-08 01:04:23','2026-12-08 01:04:23'),(91,2,'Coke Mismo 295ml','sale',-1,4,3,'Receipt AQ-00025',2,'2026-12-08 07:36:41','2026-12-08 07:36:41'),(92,18,'Hotdog Sandwich','sale',-1,12,11,'Receipt AQ-00025',2,'2026-12-08 07:36:41','2026-12-08 07:36:41'),(93,20,'Fresh Eggs (per piece)','sale',-1,49,48,'Receipt AQ-00025',2,'2026-12-08 07:36:41','2026-12-08 07:36:41'),(94,27,'Marlboro Red (per stick)','sale',-1,40,39,'Receipt AQ-00025',2,'2026-12-08 07:36:41','2026-12-08 07:36:41'),(95,2,'Coke Mismo 295ml','sale',-1,3,2,'Receipt AQ-00026',2,'2026-12-08 07:40:21','2026-12-08 07:40:21'),(96,20,'Fresh Eggs (per piece)','sale',-1,48,47,'Receipt AQ-00026',2,'2026-12-08 07:40:21','2026-12-08 07:40:21'),(97,1,'Coca-Cola 1.5L','sale',-1,42,41,'Receipt AQ-00027',2,'2026-12-08 07:41:34','2026-12-08 07:41:34'),(98,2,'Coke Mismo 295ml','adjustment',15,2,17,NULL,1,'2026-12-08 07:41:59','2026-12-08 07:41:59'),(99,8,'Argentina Corned Beef 150g','adjustment',-5,35,30,'Stock set during product restore',1,'2026-12-08 07:42:27','2026-12-08 07:42:27');
/*!40000 ALTER TABLE `stock_movements` ENABLE KEYS */;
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
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cashier',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Store Administrator','admin','$2y$12$IpOUBn3K.FiepgV6rEJcoOT8NheRuCJ90J/NrObPUJCF8wwaE1yCK','admin',1,NULL,'2026-12-07 13:15:01','2026-12-07 13:15:01'),(2,'Store Cashier','cashier','$2y$12$NcHfwf6YkraMN.o.wEyY7Obm48ghdgMEu53cLj56y0M6sw4XqBWiq','cashier',1,NULL,'2026-12-07 13:15:01','2026-12-07 13:15:01'),(3,'Maria Santos','maria.santos','$2y$12$q5Ni/oEvIhYCkhu2nJGMmusz3uKFm.3ONks0wXeWKN58PhJnePlr6','cashier',1,NULL,'2026-12-07 13:15:01','2026-12-07 13:15:01'),(4,'Jose Reyes','jose.reyes','$2y$12$XnDLIPddhCyNrzR8AyDY.epg9GFTrDMlKtL8VgOCq80qraR4re6vO','cashier',1,NULL,'2026-12-07 13:15:01','2026-12-07 13:15:01'),(5,'Ana Cruz','ana.cruz','$2y$12$jwbvpVKMQruy.F3.uR5WHOGAAbmvTlWH9tbPl0vxv7nAmXpoLGscG','cashier',1,NULL,'2026-12-07 13:15:01','2026-12-07 23:48:13'),(6,'Mark Dela Rosa','mark.delarosa','$2y$12$rV6G1kjAcG5t3saroyp2pe77Ec/VDgKxGXtd.C5.jJggBj1w5DZi6','cashier',1,NULL,'2026-12-07 13:15:02','2026-12-07 13:15:02'),(7,'Paolo Garcia','paolo.garcia','$2y$12$JoWUL.T2UzCF45/d/osWEe.W2OLhy8osbtBp8UoCS7i4d2Y5MVqJ2','cashier',1,NULL,'2026-12-07 13:15:02','2026-12-07 13:15:02');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'aquitiane'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-08 16:10:51
