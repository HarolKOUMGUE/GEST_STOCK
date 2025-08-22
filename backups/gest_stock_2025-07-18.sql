-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: gest_stock
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Current Database: `gest_stock`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `gest_stock` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `gest_stock`;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Jus'),(3,'pereira'),(4,'camerjus');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `commandes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fournisseur_id` int(11) DEFAULT NULL,
  `produit_id` int(11) DEFAULT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(12,2) NOT NULL,
  `prix_total` decimal(12,2) NOT NULL,
  `date_commande` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `produit_id` (`produit_id`),
  KEY `fournisseur_id` (`fournisseur_id`),
  CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`fournisseur_id`) REFERENCES `fournisseurs` (`id`),
  CONSTRAINT `commandes_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commandes`
--

LOCK TABLES `commandes` WRITE;
/*!40000 ALTER TABLE `commandes` DISABLE KEYS */;
INSERT INTO `commandes` VALUES (2,1,7,64854,586.00,85896.00,'2025-07-19','2025-07-02 15:18:31');
/*!40000 ALTER TABLE `commandes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configurations`
--

DROP TABLE IF EXISTS `configurations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `configurations` (
  `id` int(11) NOT NULL DEFAULT 1,
  `devise` varchar(10) DEFAULT 'F',
  `format_date` varchar(20) DEFAULT 'd/m/Y',
  `format_heure` varchar(20) DEFAULT 'H:i',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configurations`
--

LOCK TABLES `configurations` WRITE;
/*!40000 ALTER TABLE `configurations` DISABLE KEYS */;
INSERT INTO `configurations` VALUES (1,'F','d/m/Y','H:i');
/*!40000 ALTER TABLE `configurations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `factures`
--

DROP TABLE IF EXISTS `factures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `factures` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero` varchar(50) NOT NULL,
  `client` varchar(100) NOT NULL,
  `montant` decimal(12,2) NOT NULL,
  `date_facture` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `factures`
--

LOCK TABLES `factures` WRITE;
/*!40000 ALTER TABLE `factures` DISABLE KEYS */;
/*!40000 ALTER TABLE `factures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fournisseurs`
--

DROP TABLE IF EXISTS `fournisseurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fournisseurs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `contact` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fournisseurs`
--

LOCK TABLES `fournisseurs` WRITE;
/*!40000 ALTER TABLE `fournisseurs` DISABLE KEYS */;
INSERT INTO `fournisseurs` VALUES (1,'Afribio','658412532'),(4,'camerdis','678212545'),(5,'camerdis','678212545'),(6,'camerjus','69547584'),(8,'juscam','69547584'),(9,'seljus','68575456'),(10,'youjus','699998877');
/*!40000 ALTER TABLE `fournisseurs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventaire`
--

DROP TABLE IF EXISTS `inventaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventaire` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date_inventaire` date NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `commentaire` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventaire`
--

LOCK TABLES `inventaire` WRITE;
/*!40000 ALTER TABLE `inventaire` DISABLE KEYS */;
INSERT INTO `inventaire` VALUES (1,'2025-07-09',NULL,'','2025-07-09 10:04:42'),(2,'2025-07-09',NULL,'','2025-07-09 10:04:59'),(3,'2025-07-09',NULL,'','2025-07-09 10:06:11'),(4,'2025-07-09',NULL,'','2025-07-09 10:07:48'),(5,'2025-07-09',NULL,'','2025-07-09 10:14:20'),(6,'2025-07-09',NULL,'','2025-07-09 13:53:27'),(7,'2025-07-09',2,'','2025-07-09 16:57:18'),(8,'2025-07-12',2,'','2025-07-12 17:13:09'),(9,'2025-07-12',2,'','2025-07-12 17:13:33');
/*!40000 ALTER TABLE `inventaire` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventaire_details`
--

DROP TABLE IF EXISTS `inventaire_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventaire_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventaire_id` int(11) DEFAULT NULL,
  `produit_id` int(11) DEFAULT NULL,
  `quantite_theorique` int(11) DEFAULT NULL,
  `quantite_physique` int(11) DEFAULT NULL,
  `ecart` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventaire_id` (`inventaire_id`),
  KEY `produit_id` (`produit_id`),
  CONSTRAINT `inventaire_details_ibfk_1` FOREIGN KEY (`inventaire_id`) REFERENCES `inventaire` (`id`),
  CONSTRAINT `inventaire_details_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventaire_details`
--

LOCK TABLES `inventaire_details` WRITE;
/*!40000 ALTER TABLE `inventaire_details` DISABLE KEYS */;
INSERT INTO `inventaire_details` VALUES (1,1,12,10,10,0),(2,1,11,50,50,0),(3,1,10,80,80,0),(4,1,8,14,14,0),(5,1,7,10,10,0),(6,2,12,10,10,0),(7,2,11,50,50,0),(8,2,10,80,80,0),(9,2,8,14,14,0),(10,2,7,10,10,0),(11,3,12,10,10,0),(12,3,11,50,50,0),(13,3,10,80,80,0),(14,3,8,14,14,0),(15,3,7,10,10,0),(16,4,12,10,7,-3),(17,4,11,50,50,0),(18,4,10,80,80,0),(19,4,8,14,14,0),(20,4,7,10,10,0),(21,5,12,7,7,0),(22,5,11,50,50,0),(23,5,10,80,80,0),(24,5,8,14,14,0),(25,5,7,10,10,0),(26,6,12,7,7,0),(27,6,11,50,50,0),(28,6,10,80,80,0),(29,6,8,14,14,0),(30,6,7,10,10,0),(31,7,12,7,7,0),(32,7,11,50,50,0),(33,7,10,80,80,0),(34,7,8,14,14,0),(35,7,7,10,10,0),(36,8,12,200,200,0),(37,8,11,50,50,0),(38,8,10,80,80,0),(39,8,8,14,14,0),(40,8,13,500,500,0),(41,8,7,10,10,0),(42,9,12,200,200,0),(43,9,11,50,50,0),(44,9,10,80,80,0),(45,9,8,14,14,0),(46,9,13,500,500,0),(47,9,7,10,10,0);
/*!40000 ALTER TABLE `inventaire_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mouvements_stock`
--

DROP TABLE IF EXISTS `mouvements_stock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mouvements_stock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produit_id` int(11) DEFAULT NULL,
  `type` enum('entree','sortie') NOT NULL,
  `quantite` int(11) NOT NULL,
  `date_mouvement` date NOT NULL,
  `commentaire` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `produit_id` (`produit_id`),
  CONSTRAINT `mouvements_stock_ibfk_1` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mouvements_stock`
--

LOCK TABLES `mouvements_stock` WRITE;
/*!40000 ALTER TABLE `mouvements_stock` DISABLE KEYS */;
INSERT INTO `mouvements_stock` VALUES (9,11,'sortie',15,'2025-07-07','sortie','2025-07-07 10:26:41'),(10,12,'sortie',15,'2025-07-09','sortie','2025-07-09 08:34:23'),(11,12,'entree',78,'2025-07-09','entree','2025-07-09 14:09:00'),(12,12,'entree',768,'2025-07-05','sortie','2025-07-09 14:31:09'),(13,10,'entree',13,'2025-07-18','sortie','2025-07-09 15:06:43'),(14,11,'entree',56,'2025-07-09','entree','2025-07-09 15:07:33'),(15,12,'sortie',100,'2025-07-09','sortie','2025-07-09 15:08:00'),(16,12,'sortie',50,'2025-07-09','sortie','2025-07-09 15:10:55'),(17,12,'sortie',200,'2025-07-09','sortie','2025-07-09 15:11:58'),(18,10,'sortie',80,'2025-07-09','sortie','2025-07-09 15:29:46'),(20,13,'sortie',100,'2025-07-19','sortie','2025-07-10 16:30:35');
/*!40000 ALTER TABLE `mouvements_stock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produits`
--

DROP TABLE IF EXISTS `produits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prix_unitaire` decimal(12,2) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 0,
  `prix_total` int(11) NOT NULL,
  `categorie_id` int(11) DEFAULT NULL,
  `date_production` date DEFAULT NULL,
  `date_expiration` date DEFAULT NULL,
  `seuil_alerte` int(11) DEFAULT 0,
  `emplacement` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `categorie_id` (`categorie_id`),
  CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produits`
--

LOCK TABLES `produits` WRITE;
/*!40000 ALTER TABLE `produits` DISABLE KEYS */;
INSERT INTO `produits` VALUES (7,'Tarnec',800.00,10,0,1,'2025-07-10','2025-07-19',45,'1','2025-07-02 10:36:26'),(8,'Nookys ',750.00,14,0,1,'2025-07-11','2025-07-27',3,'1','2025-07-02 11:04:27'),(10,'Neonec',500.00,80,0,1,'0000-00-00','0000-00-00',15,'6','2025-07-07 10:06:09'),(11,'Folere',200.00,50,0,1,'2025-07-04','2025-07-26',8,'entrepot1 ','2025-07-07 10:24:24'),(12,'Dakere',500.00,200,100000,1,'2025-07-01','2025-07-11',5,'entrepot2','2025-07-08 17:04:01'),(13,'pepsi',1000.00,500,500000,1,'2025-07-10','2025-07-27',15,'entrepot1 ','2025-07-10 14:10:52'),(14,'prodcurtis',400.00,16,6400,1,'2025-07-12','2025-07-26',5,'entrepot1 ','2025-07-12 20:18:34'),(16,'camjus',150.00,500,75000,1,'2025-07-17','2025-07-27',10,'entrepot','2025-07-17 10:01:54'),(17,'Tampico',800.00,150,120000,1,'2025-07-17','2025-07-27',12,'entrepot1 ','2025-07-17 10:09:22');
/*!40000 ALTER TABLE `produits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stocks`
--

DROP TABLE IF EXISTS `stocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stocks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produit_id` int(11) NOT NULL,
  `categorie_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 0,
  `seuil_alerte` int(11) DEFAULT 0,
  `emplacement` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `produit_id` (`produit_id`),
  KEY `categorie_id` (`categorie_id`),
  CONSTRAINT `stocks_ibfk_1` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  CONSTRAINT `stocks_ibfk_2` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stocks`
--

LOCK TABLES `stocks` WRITE;
/*!40000 ALTER TABLE `stocks` DISABLE KEYS */;
INSERT INTO `stocks` VALUES (10,13,1,400,15,'entrepot1 ','2025-07-10 14:10:52'),(13,16,1,500,10,'entrepot','2025-07-17 10:01:54'),(14,17,1,150,12,'entrepot1 ','2025-07-17 10:09:22');
/*!40000 ALTER TABLE `stocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','manager','utilisateur') NOT NULL DEFAULT 'utilisateur',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (2,'nono','harolkoumgue200@outlook.com','$2y$10$mhUCzJHiyZRg3WOAeiywSeibsbVlEhgzpowFNpPcS1n90tcWOa3C.','utilisateur','2025-07-03 15:52:31'),(3,'harol','harolkoumgue200@gmail.com','$2y$10$6hYyOxwUx4i8LQXUwFWh0eyQv3m8B1x7Ska5DO/N78KVB8Gz6uZEe','admin','2025-07-03 16:30:51'),(4,'curtis','pereiraharolinho@gmail.com','$2y$10$7noFWv/CEvn5qz3bS514BeMVYBqFb2D.X8XOe2naW78Nk/loMmKhK','admin','2025-07-12 20:14:09');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vente_details`
--

DROP TABLE IF EXISTS `vente_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vente_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vente_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `prix_total` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `vente_id` (`vente_id`),
  KEY `produit_id` (`produit_id`),
  CONSTRAINT `vente_details_ibfk_1` FOREIGN KEY (`vente_id`) REFERENCES `ventes` (`id`),
  CONSTRAINT `vente_details_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vente_details`
--

LOCK TABLES `vente_details` WRITE;
/*!40000 ALTER TABLE `vente_details` DISABLE KEYS */;
INSERT INTO `vente_details` VALUES (11,8,12,1,500.00,500.00),(12,9,11,1,200.00,200.00),(15,10,13,1,1000.00,1000.00),(18,11,13,1,1000.00,1000.00),(19,11,13,6,1000.00,6000.00),(20,12,14,2,400.00,800.00),(21,12,12,2,500.00,1000.00),(22,13,13,1,1000.00,1000.00),(23,14,14,1,400.00,400.00),(25,16,13,1,1000.00,1000.00),(26,17,13,1,1000.00,1000.00),(27,18,13,1,1000.00,1000.00),(28,19,14,1,400.00,400.00),(32,23,14,1,400.00,400.00),(35,25,14,1,400.00,400.00);
/*!40000 ALTER TABLE `vente_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ventes`
--

DROP TABLE IF EXISTS `ventes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ventes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client` varchar(100) DEFAULT NULL,
  `date_vente` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ventes`
--

LOCK TABLES `ventes` WRITE;
/*!40000 ALTER TABLE `ventes` DISABLE KEYS */;
INSERT INTO `ventes` VALUES (8,'Gerrard','2025-07-10 15:09:00','2025-07-10 14:09:27'),(9,'Gerrard','2025-07-10 15:09:00','2025-07-10 14:09:46'),(10,'francis','2025-07-10 17:04:00','2025-07-10 14:11:32'),(11,'hero','2025-07-11 08:26:00','2025-07-11 07:27:13'),(12,'CURTIS','2025-07-12 21:20:00','2025-07-12 20:21:16'),(13,'deco','2025-06-12 15:15:00','2025-07-14 14:16:21'),(14,'gaga','2025-07-14 16:17:00','2025-07-14 15:17:51'),(16,'jojo','2025-07-15 08:30:00','2025-07-15 07:30:23'),(17,'dada','2025-07-15 08:38:00','2025-07-15 07:38:19'),(18,'junior','2025-07-15 09:08:00','2025-07-15 08:08:16'),(19,'junior','2025-07-16 11:35:00','2025-07-16 10:35:50'),(23,'salah','2025-07-16 11:57:00','2025-07-16 10:57:53'),(25,'harol','2025-07-16 12:17:00','2025-07-16 11:17:55');
/*!40000 ALTER TABLE `ventes` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-07-18 14:38:59
