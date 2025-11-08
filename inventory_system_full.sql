-- MySQL dump 10.13  Distrib 8.0.43, for Linux (x86_64)
--
-- Host: localhost    Database: inventory_system
-- ------------------------------------------------------
-- Server version	8.0.43-0ubuntu0.22.04.1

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
-- Table structure for table `cash_deposits`
--

DROP TABLE IF EXISTS `cash_deposits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cash_deposits` (
  `deposit_id` int NOT NULL AUTO_INCREMENT,
  `amount` decimal(10,2) NOT NULL,
  `deposit_date` date NOT NULL,
  `notes` text,
  `user_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`deposit_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `cash_deposits_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cash_deposits`
--

LOCK TABLES `cash_deposits` WRITE;
/*!40000 ALTER TABLE `cash_deposits` DISABLE KEYS */;
/*!40000 ALTER TABLE `cash_deposits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `client_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`client_id`),
  UNIQUE KEY `cedula` (`cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,'Juan Pérez','Av. Principal 123, Caracas','0212-1234567','juan.perez@email.com',NULL),(2,'María González','Calle 45 #67-89, Valencia','0241-9876543','maria.gonzalez@email.com',NULL),(3,'Carlos Rodríguez','Urb. Los Pinos, Casa 15, Maracay','0243-5555555','carlos.rodriguez@email.com',NULL),(4,'Ana Martínez','Centro Comercial Plaza, Local 23','0212-7777777','ana.martinez@email.com',NULL),(5,'yako','la concordia','12345678','yak@yahoo.es',NULL),(6,'pedro','guasdualito','027833210000','pd@hotmail.com','11823488'),(7,'zoleyda quintero','manzanares tariba','04147144780','zol_quit@hotmail.com','12817333');
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_note_details`
--

DROP TABLE IF EXISTS `delivery_note_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery_note_details` (
  `delivery_note_detail_id` int NOT NULL AUTO_INCREMENT,
  `delivery_note_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  PRIMARY KEY (`delivery_note_detail_id`),
  KEY `delivery_note_id` (`delivery_note_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `delivery_note_details_ibfk_1` FOREIGN KEY (`delivery_note_id`) REFERENCES `delivery_notes` (`delivery_note_id`),
  CONSTRAINT `delivery_note_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_note_details`
--

LOCK TABLES `delivery_note_details` WRITE;
/*!40000 ALTER TABLE `delivery_note_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `delivery_note_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_notes`
--

DROP TABLE IF EXISTS `delivery_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery_notes` (
  `delivery_note_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `user_id` int NOT NULL,
  `delivery_date` date NOT NULL,
  `status` varchar(50) DEFAULT 'activa',
  `cancellation_reason` text,
  `cancelled_by` int DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`delivery_note_id`),
  KEY `client_id` (`client_id`),
  KEY `user_id` (`user_id`),
  KEY `cancelled_by` (`cancelled_by`),
  CONSTRAINT `delivery_notes_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`),
  CONSTRAINT `delivery_notes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `delivery_notes_ibfk_3` FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_notes`
--

LOCK TABLES `delivery_notes` WRITE;
/*!40000 ALTER TABLE `delivery_notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `delivery_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoice_details`
--

DROP TABLE IF EXISTS `invoice_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoice_details` (
  `detail_id` int NOT NULL AUTO_INCREMENT,
  `invoice_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`detail_id`),
  KEY `invoice_id` (`invoice_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `invoice_details_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`invoice_id`),
  CONSTRAINT `invoice_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_details`
--

LOCK TABLES `invoice_details` WRITE;
/*!40000 ALTER TABLE `invoice_details` DISABLE KEYS */;
INSERT INTO `invoice_details` VALUES (1,1,1,1,850.00,850.00),(2,1,2,1,35.50,35.50),(3,2,4,1,180.00,180.00),(4,2,3,1,120.00,120.00),(5,3,5,1,95.00,95.00),(6,3,6,1,65.00,65.00),(7,3,7,1,75.00,75.00),(8,3,8,1,150.00,150.00),(9,4,6,2,65.00,130.00),(10,4,2,1,35.50,35.50),(11,5,8,5,150.00,750.00),(12,6,8,1,150.00,150.00),(13,7,3,2,120.00,240.00);
/*!40000 ALTER TABLE `invoice_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoices` (
  `invoice_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `user_id` int NOT NULL,
  `invoice_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'activa',
  `cancellation_reason` text,
  `cancelled_by` int DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`invoice_id`),
  KEY `client_id` (`client_id`),
  KEY `user_id` (`user_id`),
  KEY `cancelled_by` (`cancelled_by`),
  CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`),
  CONSTRAINT `invoices_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `invoices_ibfk_3` FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
INSERT INTO `invoices` VALUES (1,1,1,'2025-09-07 18:11:51',885.50,'activa',NULL,NULL,NULL),(2,2,1,'2025-09-07 18:11:51',300.00,'activa',NULL,NULL,NULL),(3,3,1,'2025-09-07 18:11:51',245.00,'activa',NULL,NULL,NULL),(4,4,1,'2025-09-07 18:11:51',160.00,'activa',NULL,NULL,NULL),(5,4,2,'2025-09-07 18:17:20',750.00,'activa',NULL,NULL,NULL),(6,4,2,'2025-09-07 18:40:40',150.00,'activa',NULL,NULL,NULL),(7,7,2,'2025-09-07 18:42:58',240.00,'activa',NULL,NULL,NULL);
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_details`
--

DROP TABLE IF EXISTS `order_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_details` (
  `order_detail_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`order_detail_id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_details`
--

LOCK TABLES `order_details` WRITE;
/*!40000 ALTER TABLE `order_details` DISABLE KEYS */;
INSERT INTO `order_details` VALUES (1,1,2,1,35.50,35.50),(2,1,6,2,60.00,120.00),(3,2,1,1,850.00,850.00),(4,2,4,1,180.00,180.00),(5,3,7,1,75.00,75.00);
/*!40000 ALTER TABLE `order_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'pendiente',
  PRIMARY KEY (`order_id`),
  KEY `client_id` (`client_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,1,'2025-09-07 18:11:51',155.50,'completado'),(2,2,'2025-09-07 18:11:51',200.00,'pendiente'),(3,3,'2025-09-07 18:11:51',75.00,'completado');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_movements`
--

DROP TABLE IF EXISTS `product_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_movements` (
  `movement_id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `movement_type` varchar(50) NOT NULL,
  `reason` text NOT NULL,
  `user_id` int NOT NULL,
  `movement_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`movement_id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `product_movements_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  CONSTRAINT `product_movements_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_movements`
--

LOCK TABLES `product_movements` WRITE;
/*!40000 ALTER TABLE `product_movements` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `product_code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `category` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`product_id`),
  UNIQUE KEY `product_code` (`product_code`),
  UNIQUE KEY `product_code_2` (`product_code`)
) ENGINE=InnoDB AUTO_INCREMENT=131 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'PROD-1','Laptop HP Pavilion','Laptop HP Pavilion 15.6\" Intel Core i5, 8GB RAM, 256GB SSD',850.00,13,NULL),(2,'PROD-2','Mouse Inalámbrico Logitech','Mouse inalámbrico Logitech M705 con receptor USB',35.50,47,NULL),(3,'PROD-3','Teclado Mecánico','Teclado mecánico RGB con switches Cherry MX Blue',120.00,22,NULL),(4,'PROD-4','Monitor Samsung 24\"','Monitor Samsung 24\" Full HD 1920x1080 IPS',180.00,18,NULL),(5,'PROD-5','Impresora Canon','Impresora multifuncional Canon PIXMA con WiFi',95.00,11,NULL),(6,'PROD-6','Disco Duro Externo 1TB','Disco duro externo Western Digital 1TB USB 3.0',65.00,25,NULL),(7,'PROD-7','Webcam Logitech C920','Webcam Logitech C920 HD 1080p con micrófono',75.00,16,NULL),(8,'PROD-8','Auriculares Sony','Auriculares Sony WH-CH720N con cancelación de ruido',150.00,15,NULL),(9,'PROD-9','SHIMGE  PERIF','110/220V PERIF',0.00,4,NULL),(10,'PROD-10','PEARL PERIF','110V PERIF',0.00,5,NULL),(11,'PROD-11','GLADIATOR PERIF','110V',0.00,3,NULL),(12,'PROD-12','SHIMGE ALIMENTO ACERO','110V',0.00,2,NULL),(13,'PROD-13','LEO PERIF','110V',0.00,6,NULL),(14,'PROD-14','SHIMGE  AUTOCEBANTE','110V',0.00,1,NULL),(15,'PROD-15','BOMBA 3/4 -  0,8 HP nan','nan',0.00,0,NULL),(16,'PROD-16','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(17,'PROD-17','INGCO 110 V PERIF','nan',0.00,2,NULL),(18,'PROD-18','BOMBA 1 HP nan','nan',0.00,0,NULL),(19,'PROD-19','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(20,'PROD-20','PEARL  CENTRIFUGA','110 220',0.00,2,NULL),(21,'PROD-21','SHIMGE PERIF  PERIFERICA','0.5',0.00,4,NULL),(22,'PROD-22','GC  TIPO JET','110',0.00,1,NULL),(23,'PROD-23','SHIMGE  TIPO JET','110 220',0.00,1,NULL),(24,'PROD-24','LEO TIPO JET','110',0.00,7,NULL),(25,'PROD-25','SHIMGE  ALIMENTO ACERO','220',0.00,0,NULL),(26,'PROD-26','SOUTHERN  ALIMENTO ACERO','110',0.00,6,NULL),(27,'PROD-27','ESPA 110 MULTIETAPA','110V',0.00,1,NULL),(28,'PROD-28','Baico   MULTIETAPA','110 v',0.00,1,NULL),(29,'PROD-29','SHIMGE  MULTIETAPA','220',0.00,0,NULL),(30,'PROD-30','INGCO PERIFERICA','110-220',0.00,4,NULL),(31,'PROD-31','EVOL  PERIFERICA','110',0.00,1,NULL),(32,'PROD-32','TRUE POWER  PERIFERICA','110',0.00,1,NULL),(33,'PROD-33','LEO PERIFERICA','110',0.00,2,NULL),(34,'PROD-34','LEO DI','220',0.00,5,NULL),(35,'PROD-35','LEO CENTRIFUGA','0.5',0.00,3,NULL),(36,'PROD-36','BOMBA 1 1/2 HP nan','nan',0.00,0,NULL),(37,'PROD-37','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(38,'PROD-38','SHIMGE  TIPO JET','110/220',0.00,2,NULL),(39,'PROD-39','SAER  CENTRIF','110',0.00,1,NULL),(40,'PROD-40','SHIMGE MULTIETAPA','110 220',0.00,1,NULL),(41,'PROD-41','PEARL ALIMENTO','0.5',0.00,1,NULL),(42,'PROD-42','BOMBA 2 HP nan','nan',0.00,0,NULL),(43,'PROD-43','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(44,'PROD-44','GC  CENTRIFUGA','110/220',0.00,2,NULL),(45,'PROD-45','BOMBAGUA  CENTRIFUGA','110/220',0.00,2,NULL),(46,'PROD-46','IHM SIEMENS  CENTRIFUGA','110/220',0.00,1,NULL),(47,'PROD-47','PEDROLLO  CENTRIFUGA','220V',0.00,0,NULL),(48,'PROD-48','LEO CENTRIFUGA','220V',0.00,0,NULL),(49,'PROD-49','LEO DI','220',0.00,4,NULL),(50,'PROD-50','LEO AUTOCEBANTE','220',0.00,0,NULL),(51,'PROD-51','BOMBA 3 HP nan','nan',0.00,0,NULL),(52,'PROD-52','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(53,'PROD-53','FAMAC  CENTRIF','110/220 V',0.00,1,NULL),(54,'PROD-54','GC   DI','220V',0.00,3,NULL),(55,'PROD-55','IHM  SIEMENS  CENTRIF','110/220 V',0.00,2,NULL),(56,'PROD-56','BOMBAGUA USA  CENTRIF','220 V',0.00,2,NULL),(57,'PROD-57','GOULDS ALIMENTOS A PRESIÓN  CENTRIFUGA','440V',0.00,1,NULL),(58,'PROD-58','BOOSTER  CENTRIF','110V',0.00,3,NULL),(59,'PROD-59','PEARL DI DI','440',0.00,1,NULL),(60,'PROD-60','SAER DI DI','440V',0.00,1,NULL),(61,'PROD-61','BOMBA 4 HP nan','nan',0.00,0,NULL),(62,'PROD-62','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(63,'PROD-63','LEO DI','220V',0.00,3,NULL),(64,'PROD-64','BOMBA 5 HP nan','nan',0.00,0,NULL),(65,'PROD-65','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(66,'PROD-66','IHM SIEMENS REGENERATIVA','TRIF',0.00,3,NULL),(67,'PROD-67','IHM SIEMENS REGENERATIVA','220 V MONOF',0.00,1,NULL),(68,'PROD-68','IHM SIEMENS CENTRIFUGA','TRIF',0.00,3,NULL),(69,'PROD-69','IHM SIEMENS CENTRIFUGA','220 V MONOF',0.00,3,NULL),(70,'PROD-70','BOMBAGUA  AUTOCEBANTE','TRIF',0.00,1,NULL),(71,'PROD-71','BOMBA 5,5 HP nan','nan',0.00,0,NULL),(72,'PROD-72','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(73,'PROD-73','PEDROLLO  CENTRIFUGA','TRIF 2\"X2\"',0.00,2,NULL),(74,'PROD-74','SAER  DI','440V',0.00,1,NULL),(75,'PROD-75','PEARL  CENTRIFUGA','440V 1 1/2\"X 1 1/2\"',0.00,1,NULL),(76,'PROD-76','BOMBAGUA  AUTOCEB','TRIFV 2\"X2\"',0.00,1,NULL),(77,'PROD-77','BOMBA 7,5 HP nan','nan',0.00,0,NULL),(78,'PROD-78','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(79,'PROD-79','SAER  BRIAS CENTRIFUGA','1 1/2\" X 1 1/2\" TRIF',0.00,1,NULL),(80,'PROD-80','SIEMENS  CENTRIFUGA','1 1/2\" X 1 1/2\" TRIF',0.00,3,NULL),(81,'PROD-81','BOMBA 10 HP nan','nan',0.00,0,NULL),(82,'PROD-82','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(83,'PROD-83','SIEMENS  CENTRIFUGA','2\" X 2\"  TRIF',0.00,1,NULL),(84,'PROD-84','PEARL  CENTRIFUGA','2\"X2\" 108 MTS',0.00,2,NULL),(85,'PROD-85','IHM SIEMENS AUTOCEBANTE','nan',0.00,0,NULL),(86,'PROD-86','BOMBAS ALTA PRESION nan','nan',0.00,0,NULL),(87,'PROD-87','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(88,'PROD-88','SAER 12,5 HP   CENTRIFUGA','TRIF 2\" X 2\"',0.00,2,NULL),(89,'PROD-89','SIEMENS 15 HP   CENTRIFUGA','TRIF 3\" X 3\"',0.00,1,NULL),(90,'PROD-90','SAER 20 HP  CENTRIFUGA','TRIF 3\" X 2\"',0.00,1,NULL),(91,'PROD-91','BOMBAS SUMERGIBLES nan','nan',0.00,0,NULL),(92,'PROD-92','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(93,'PROD-93','AQUANET BP-265 PECERA','1,20 MTS',0.00,3,NULL),(94,'PROD-94','HS BAO 950B PECERA','2,2 MTS',0.00,1,NULL),(95,'PROD-95','HS BAO 1200B PECERA','3 MTS',0.00,0,NULL),(96,'PROD-96','HS BAO 2000B PECERA','4 MTS',0.00,0,NULL),(97,'PROD-97','ATOUAN  ACHIQUE','2HP',0.00,1,NULL),(98,'PROD-98','PEARL   AGUAS SERVIDAS','1/2 HP',0.00,6,NULL),(99,'PROD-99','PEARL 1 HP  AGUAS SERVIDAS','1 HP',0.00,2,NULL),(100,'PROD-100','TRUPER AGUAS SERVIDAS','1/2 HP',0.00,1,NULL),(101,'PROD-101','SHIMGE  ACHIQUE','0,75 HP',0.00,1,NULL),(102,'PROD-102','SHIMGE ACHIQUE','1 HP',0.00,0,NULL),(103,'PROD-103','SHIMGE CASA PARA TANQUE','1 HP',0.00,4,NULL),(104,'PROD-104','SHIMGE CASA PARA TANQUE','1,5 HP',0.00,0,NULL),(105,'PROD-105','SHIMGE POZO PROFUNDO','4 HP',0.00,0,NULL),(106,'PROD-106','ANAUGER 900  ACHIQUE nan','nan',0.00,1,NULL),(107,'PROD-107','ANAUGER 700 E ACHIQUE1/2 nan','nan',0.00,1,NULL),(108,'PROD-108','ATOUAN 2 HP AGUAS NEGRAS nan','nan',0.00,1,NULL),(109,'PROD-109','PEARL CASA TANQUE','0,75 HP',0.00,0,NULL),(110,'PROD-110','PEARL CASA TANQUE','1 HP',0.00,0,NULL),(111,'PROD-111','LEO nan','1/2 HP 220V',0.00,0,NULL),(112,'PROD-112','LEO nan','1 HP 220V',0.00,0,NULL),(113,'PROD-113','nan BOMBAS POZO PROFUNDO','nan',0.00,0,NULL),(114,'PROD-114','GOULD 1/2 HP 220 V 13 GAL 52 LIB 50 LTS/MIN  nan','nan',0.00,1,NULL),(115,'PROD-115','ALTURA MAX 33 MTS nan','nan',0.00,0,NULL),(116,'PROD-116','GOULD 1 HP 220 V 33 GALXMIN 47 LIB 125 LTS/MIN  nan','nan',0.00,1,NULL),(117,'PROD-117','ALTURA MAX 36 MTS nan','nan',0.00,0,NULL),(118,'PROD-118','GOULD 1 HP 220 V 5 GAL 207 LIB 19 LTS/SEG  nan','nan',0.00,1,NULL),(119,'PROD-119','ALTURA MAX 36 MTS nan','nan',0.00,0,NULL),(120,'PROD-120','AUTO 106 1 HP ETAPA 12 41 LTS/MIN - 60 MTS nan','nan',0.00,1,NULL),(121,'PROD-121','50 LTS/MIN- 55 MTS Y 58 LTS/MIN - 45 MTS nan','nan',0.00,0,NULL),(122,'PROD-122','DIAMETRO 4\" PESO 21 KG nan','nan',0.00,0,NULL),(123,'PROD-123','AUTO 107 1,5 HP ETAPA 14 41 LTS/MIN - 90 MTS nan','nan',0.00,2,NULL),(124,'PROD-124','50 LTS/MIN- 75 MTS Y 58 LTS/MIN - 67 MTS nan','nan',0.00,0,NULL),(125,'PROD-125','DIAMETRO 4\" PESO 22 KG nan','nan',0.00,0,NULL),(126,'PROD-126','SHIMGE POZO PROFUNDO','4 HP',0.00,0,NULL),(127,'PROD-127','OTRAS BOMBAS  nan','nan',0.00,0,NULL),(128,'PROD-128','MARCA nan','CARACTERISTCAS',0.00,0,NULL),(129,'PROD-68bdd9565bcec','botas deportivas nike','botas',10.00,50,'Otros'),(130,'PROD-68bdd9bc261ec','botas deportivas nike','botas',10.00,50,'Otros');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchases` (
  `purchase_id` int NOT NULL AUTO_INCREMENT,
  `supplier_id` int NOT NULL,
  `user_id` int NOT NULL,
  `purchase_date` date NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`purchase_id`),
  KEY `supplier_id` (`supplier_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`supplier_id`),
  CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchases`
--

LOCK TABLES `purchases` WRITE;
/*!40000 ALTER TABLE `purchases` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) NOT NULL,
  PRIMARY KEY (`role_id`),
  UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'administrador'),(2,'operador');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `session_id` varchar(255) NOT NULL,
  `user_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`session_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `supplier_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`supplier_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'Tech Solutions Inc.','Roberto Gómez','555-1111','roberto.gomez@techsol.com','123 Tech Ave, City A'),(2,'Office Supplies Co.','Laura Fernández','555-2222','laura.f@officesupplies.com','456 Office Rd, City B'),(3,'Global Electronics','Pedro Martínez','555-3333','pedro.m@globalelectronics.com','789 Global St, City C');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'invitado','a6ae8a143d440ab8c006d799f682d48d',1,'2025-09-07 18:11:42','2025-09-07 18:11:42'),(2,'admin','0192023a7bbd73250516f069df18b500',1,'2025-09-07 18:11:51','2025-09-07 18:11:51'),(3,'operador1','07d430ce23ec43ba6a631dde9b17fc2d',2,'2025-09-07 18:11:51','2025-09-07 18:11:51');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendors`
--

DROP TABLE IF EXISTS `vendors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vendors` (
  `vendor_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`vendor_id`),
  UNIQUE KEY `cedula` (`cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendors`
--

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;
INSERT INTO `vendors` VALUES (1,'Vendedor A','555-4444','vendedorA@email.com',NULL),(2,'Vendedor B','555-5555','vendedorB@email.com',NULL);
/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-09-07 15:36:42
