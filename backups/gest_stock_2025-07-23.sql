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
INSERT INTO `categories` VALUES (1,'Jus');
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
  `produit` varchar(200) NOT NULL,
  `fournisseur_id` int(11) DEFAULT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(12,2) NOT NULL,
  `prix_total` decimal(12,2) NOT NULL,
  `date_commande` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fournisseur_id` (`fournisseur_id`),
  CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`fournisseur_id`) REFERENCES `fournisseurs` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commandes`
--

LOCK TABLES `commandes` WRITE;
/*!40000 ALTER TABLE `commandes` DISABLE KEYS */;
INSERT INTO `commandes` VALUES (5,'baobab',1,12,1000.00,12000.00,'2025-07-21','2025-07-21 10:02:13');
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
INSERT INTO `configurations` VALUES (1,'F','Y-m-d','H:i');
/*!40000 ALTER TABLE `configurations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `credits`
--

DROP TABLE IF EXISTS `credits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `credits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client` varchar(100) NOT NULL,
  `vente_id` int(11) DEFAULT NULL,
  `montant` decimal(12,2) NOT NULL,
  `type` enum('credit','paiement') NOT NULL,
  `date_operation` datetime NOT NULL DEFAULT current_timestamp(),
  `commentaire` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `credits`
--

LOCK TABLES `credits` WRITE;
/*!40000 ALTER TABLE `credits` DISABLE KEYS */;
INSERT INTO `credits` VALUES (1,'junior',33,500.00,'credit','2025-07-22 09:08:04','Vente à crédit'),(2,'junior',NULL,200.00,'paiement','2025-07-22 09:09:01','avance'),(3,'junior',NULL,300.00,'paiement','2025-07-22 09:10:41','avance'),(4,'papou',35,1000.00,'credit','2025-07-22 10:29:54','Vente à crédit'),(5,'papou',NULL,300.00,'paiement','2025-07-22 10:30:54','avance'),(7,'papou',NULL,100.00,'paiement','2025-07-22 12:44:27','');
/*!40000 ALTER TABLE `credits` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fournisseurs`
--

LOCK TABLES `fournisseurs` WRITE;
/*!40000 ALTER TABLE `fournisseurs` DISABLE KEYS */;
INSERT INTO `fournisseurs` VALUES (1,'Afribio','658412532'),(4,'camerdis','678212545'),(5,'camerdis','678212545'),(6,'camerjus','69547584'),(8,'juscam','69547584'),(9,'seljus','68575456'),(10,'youjus','699998877'),(12,'bhfcr','7498484894');
/*!40000 ALTER TABLE `fournisseurs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `historique_operations`
--

DROP TABLE IF EXISTS `historique_operations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `historique_operations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int(11) DEFAULT NULL,
  `utilisateur_nom` varchar(100) DEFAULT NULL,
  `page` varchar(100) DEFAULT NULL,
  `operation` varchar(255) DEFAULT NULL,
  `date_heure` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=769 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historique_operations`
--

LOCK TABLES `historique_operations` WRITE;
/*!40000 ALTER TABLE `historique_operations` DISABLE KEYS */;
INSERT INTO `historique_operations` VALUES (1,2,'Inconnu','connexion.php','Connexion','2025-07-19 22:12:55'),(2,NULL,'Inconnu','articles.php','Ajout d\'un produit','2025-07-19 22:19:13'),(3,2,'Inconnu','connexion.php','Connexion','2025-07-19 22:19:13'),(4,2,'Inconnu','connexion.php','Connexion','2025-07-19 22:20:36'),(5,2,'Inconnu','connexion.php','Connexion','2025-07-19 22:20:49'),(6,2,'Inconnu','connexion.php','Connexion','2025-07-19 22:20:52'),(7,2,'Inconnu','connexion.php','Connexion','2025-07-19 22:20:55'),(8,2,'Inconnu','connexion.php','Connexion','2025-07-19 22:21:00'),(9,2,'Inconnu','connexion.php','Connexion','2025-07-19 22:21:05'),(10,2,'Inconnu','connexion.php','Connexion','2025-07-19 22:21:09'),(11,2,'Inconnu','connexion.php','Connexion','2025-07-20 00:30:42'),(12,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-20 15:13:38'),(13,2,'Inconnu','connexion.php','Connexion','2025-07-20 15:13:38'),(14,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-20 15:13:43'),(15,2,'Inconnu','connexion.php','Connexion','2025-07-20 15:13:43'),(16,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-20 15:21:30'),(17,2,'Inconnu','connexion.php','Connexion','2025-07-20 15:21:30'),(18,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-20 20:47:27'),(19,2,'Inconnu','connexion.php','Connexion','2025-07-20 20:47:27'),(20,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 09:05:08'),(21,2,'Inconnu','connexion.php','Connexion','2025-07-21 09:05:08'),(22,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 09:38:16'),(23,2,'Inconnu','connexion.php','Connexion','2025-07-21 09:38:16'),(24,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 09:39:41'),(25,2,'Inconnu','connexion.php','Connexion','2025-07-21 09:39:41'),(26,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 09:44:51'),(27,2,'Inconnu','connexion.php','Connexion','2025-07-21 09:44:51'),(28,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 09:58:37'),(29,2,'Inconnu','connexion.php','Connexion','2025-07-21 09:58:37'),(30,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 09:58:44'),(31,2,'Inconnu','connexion.php','Connexion','2025-07-21 09:58:44'),(32,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 09:58:48'),(33,2,'Inconnu','connexion.php','Connexion','2025-07-21 09:58:48'),(34,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:00:09'),(35,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:00:09'),(36,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:00:20'),(37,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:00:20'),(38,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:04:05'),(39,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:04:05'),(40,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:04:33'),(41,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:04:33'),(42,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:04:35'),(43,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:04:35'),(44,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:08:56'),(45,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:08:56'),(46,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:12:03'),(47,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:12:03'),(48,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:12:09'),(49,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:12:09'),(50,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:22:32'),(51,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:22:32'),(52,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:22:39'),(53,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:22:39'),(54,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:23:17'),(55,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:23:17'),(56,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:48:57'),(57,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:48:57'),(58,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:49:02'),(59,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:49:02'),(60,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:49:30'),(61,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:49:30'),(62,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:49:40'),(63,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:49:40'),(64,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:50:26'),(65,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:50:26'),(66,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 10:57:41'),(67,2,'Inconnu','connexion.php','Connexion','2025-07-21 10:57:41'),(68,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:01:12'),(69,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:01:12'),(70,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:02:13'),(71,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:02:13'),(72,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:02:45'),(73,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:02:45'),(74,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:02:54'),(75,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:02:54'),(76,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:09:47'),(77,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:09:47'),(78,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:10:47'),(79,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:10:47'),(80,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:10:47'),(81,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:10:47'),(82,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:10:54'),(83,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:10:54'),(84,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:11:33'),(85,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:11:33'),(86,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:11:45'),(87,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:11:45'),(88,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:17:08'),(89,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:17:08'),(90,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:17:54'),(91,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:17:54'),(92,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:18:05'),(93,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:18:05'),(94,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:18:18'),(95,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:18:18'),(96,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:18:27'),(97,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:18:27'),(98,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:21:52'),(99,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:21:52'),(100,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:22:17'),(101,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:22:17'),(102,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:22:18'),(103,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:22:18'),(104,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:22:18'),(105,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:22:18'),(106,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:22:18'),(107,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:22:18'),(108,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:22:20'),(109,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:22:20'),(110,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:31:20'),(111,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:31:20'),(112,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:31:23'),(113,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:31:23'),(114,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:31:59'),(115,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:31:59'),(116,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:35:06'),(117,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:35:06'),(118,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:35:57'),(119,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:35:57'),(120,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:37:36'),(121,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:37:36'),(122,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:40:13'),(123,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:40:13'),(124,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:45:51'),(125,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:45:51'),(126,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 11:46:00'),(127,2,'Inconnu','connexion.php','Connexion','2025-07-21 11:46:00'),(128,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:00:17'),(129,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:00:17'),(130,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:00:21'),(131,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:00:22'),(132,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:00:31'),(133,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:00:31'),(134,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:00:31'),(135,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:19:35'),(136,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:19:35'),(137,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:23:31'),(138,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:23:31'),(139,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:29:16'),(140,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:29:16'),(141,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:33:09'),(142,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:33:09'),(143,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:34:07'),(144,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:34:07'),(145,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:34:11'),(146,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:34:11'),(147,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:34:13'),(148,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:34:13'),(149,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:34:27'),(150,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:34:27'),(151,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:34:30'),(152,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:34:30'),(153,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 12:35:56'),(154,2,'Inconnu','connexion.php','Connexion','2025-07-21 12:35:56'),(155,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 13:52:13'),(156,2,'Inconnu','connexion.php','Connexion','2025-07-21 13:52:13'),(157,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 14:13:20'),(158,2,'Inconnu','connexion.php','Connexion','2025-07-21 14:13:20'),(159,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 14:13:23'),(160,2,'Inconnu','connexion.php','Connexion','2025-07-21 14:13:23'),(161,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 14:13:29'),(162,2,'Inconnu','connexion.php','Connexion','2025-07-21 14:13:29'),(163,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 14:16:01'),(164,2,'Inconnu','connexion.php','Connexion','2025-07-21 14:16:01'),(165,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 14:16:23'),(166,2,'Inconnu','connexion.php','Connexion','2025-07-21 14:16:23'),(167,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 14:17:50'),(168,2,'Inconnu','connexion.php','Connexion','2025-07-21 14:17:50'),(169,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 14:49:35'),(170,2,'Inconnu','connexion.php','Connexion','2025-07-21 14:49:35'),(171,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 14:52:54'),(172,2,'Inconnu','connexion.php','Connexion','2025-07-21 14:52:54'),(173,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 14:59:24'),(174,2,'Inconnu','connexion.php','Connexion','2025-07-21 14:59:24'),(175,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 14:59:28'),(176,2,'Inconnu','connexion.php','Connexion','2025-07-21 14:59:28'),(177,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 15:13:47'),(178,2,'Inconnu','connexion.php','Connexion','2025-07-21 15:13:47'),(179,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 15:28:28'),(180,2,'Inconnu','connexion.php','Connexion','2025-07-21 15:28:28'),(181,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 15:28:35'),(182,2,'Inconnu','connexion.php','Connexion','2025-07-21 15:28:35'),(183,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 15:28:35'),(184,2,'Inconnu','connexion.php','Connexion','2025-07-21 15:28:35'),(185,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 15:29:21'),(186,2,'Inconnu','connexion.php','Connexion','2025-07-21 15:29:21'),(187,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 15:29:44'),(188,2,'Inconnu','connexion.php','Connexion','2025-07-21 15:29:44'),(189,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 15:30:45'),(190,2,'Inconnu','connexion.php','Connexion','2025-07-21 15:30:45'),(191,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 16:47:03'),(192,2,'Inconnu','connexion.php','Connexion','2025-07-21 16:47:03'),(193,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-21 16:48:40'),(194,2,'Inconnu','connexion.php','Connexion','2025-07-21 16:48:40'),(195,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 08:44:27'),(196,2,'Inconnu','connexion.php','Connexion','2025-07-22 08:44:27'),(197,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 08:44:51'),(198,2,'Inconnu','connexion.php','Connexion','2025-07-22 08:44:51'),(199,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:06:54'),(200,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:06:54'),(201,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:07:21'),(202,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:07:21'),(203,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:07:30'),(204,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:07:30'),(205,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:07:38'),(206,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:07:38'),(207,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:08:04'),(208,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:08:04'),(209,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:09:10'),(210,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:09:10'),(211,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:09:17'),(212,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:09:17'),(213,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:12:40'),(214,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:12:40'),(215,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:12:42'),(216,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:12:42'),(217,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:16:33'),(218,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:16:33'),(219,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:18:10'),(220,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:18:10'),(221,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:18:15'),(222,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:18:15'),(223,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 09:29:03'),(224,2,'Inconnu','connexion.php','Connexion','2025-07-22 09:29:03'),(225,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:05:10'),(226,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:05:10'),(227,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:07:08'),(228,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:07:08'),(229,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:10:00'),(230,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:10:00'),(231,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:10:06'),(232,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:10:06'),(233,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:10:33'),(234,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:10:33'),(235,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:10:34'),(236,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:10:34'),(237,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:11:09'),(238,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:11:09'),(239,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:12:24'),(240,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:12:24'),(241,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:14:57'),(242,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:14:57'),(243,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:24:18'),(244,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:24:18'),(245,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:24:20'),(246,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:24:20'),(247,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:24:22'),(248,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:24:22'),(249,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:24:46'),(250,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:24:46'),(251,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:24:58'),(252,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:24:58'),(253,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:29:01'),(254,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:29:01'),(255,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:29:04'),(256,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:29:04'),(257,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:29:36'),(258,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:29:36'),(259,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:29:54'),(260,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:29:54'),(261,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:29:58'),(262,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:29:58'),(263,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:30:29'),(264,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:30:29'),(265,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:31:03'),(266,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:31:03'),(267,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:31:04'),(268,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:31:04'),(269,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:31:19'),(270,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:31:19'),(271,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:39:16'),(272,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:39:16'),(273,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:39:19'),(274,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:39:19'),(275,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:43:55'),(276,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:43:55'),(277,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:48:26'),(278,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:48:26'),(279,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:52:39'),(280,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:52:39'),(281,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:52:45'),(282,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:52:45'),(283,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:52:46'),(284,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:52:46'),(285,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:52:47'),(286,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:52:47'),(287,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:52:47'),(288,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:52:47'),(289,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:52:47'),(290,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:52:47'),(291,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 10:53:58'),(292,2,'Inconnu','connexion.php','Connexion','2025-07-22 10:53:58'),(293,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:03:09'),(294,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:03:09'),(295,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:03:14'),(296,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:03:14'),(297,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:04:07'),(298,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:04:07'),(299,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:11:55'),(300,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:11:55'),(301,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:12:14'),(302,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:12:14'),(303,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:25:13'),(304,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:25:13'),(305,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:33:30'),(306,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:33:30'),(307,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:33:46'),(308,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:33:46'),(309,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:35:08'),(310,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:35:08'),(311,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:35:08'),(312,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:35:08'),(313,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:35:09'),(314,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:35:09'),(315,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:36:48'),(316,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:36:48'),(317,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:36:51'),(318,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:36:51'),(319,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:37:02'),(320,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:37:02'),(321,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:37:17'),(322,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:37:17'),(323,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:37:22'),(324,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:37:22'),(325,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:37:28'),(326,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:37:28'),(327,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:42:02'),(328,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:42:02'),(329,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:46:53'),(330,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:46:53'),(331,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:48:19'),(332,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:48:19'),(333,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:49:21'),(334,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:49:21'),(335,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:50:25'),(336,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:50:25'),(337,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:56:23'),(338,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:56:23'),(339,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:56:27'),(340,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:56:27'),(341,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:56:34'),(342,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:56:34'),(343,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:57:09'),(344,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:57:09'),(345,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 11:58:13'),(346,2,'Inconnu','connexion.php','Connexion','2025-07-22 11:58:13'),(347,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:05:16'),(348,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:05:16'),(349,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:05:33'),(350,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:05:33'),(351,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:09:55'),(352,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:09:55'),(353,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:10:43'),(354,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:10:43'),(355,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:46:10'),(356,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:46:10'),(357,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:46:19'),(358,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:46:19'),(359,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:54:31'),(360,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:54:31'),(361,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:54:37'),(362,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:54:37'),(363,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:55:53'),(364,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:55:53'),(365,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:56:08'),(366,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:56:08'),(367,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:56:14'),(368,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:56:14'),(369,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 12:56:22'),(370,2,'Inconnu','connexion.php','Connexion','2025-07-22 12:56:22'),(371,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:00:30'),(372,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:00:30'),(373,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:00:32'),(374,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:00:32'),(375,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:00:39'),(376,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:00:39'),(377,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:00:53'),(378,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:00:53'),(379,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:02:23'),(380,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:02:23'),(381,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:02:29'),(382,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:02:29'),(383,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:02:35'),(384,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:02:35'),(385,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:03:09'),(386,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:03:09'),(387,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:03:26'),(388,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:03:26'),(389,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:03:31'),(390,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:03:31'),(391,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:07:02'),(392,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:07:02'),(393,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:07:59'),(394,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:07:59'),(395,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:08:36'),(396,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:08:36'),(397,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 13:08:40'),(398,2,'Inconnu','connexion.php','Connexion','2025-07-22 13:08:40'),(399,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:28:57'),(400,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:28:57'),(401,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:29:32'),(402,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:29:32'),(403,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:29:41'),(404,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:29:41'),(405,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:29:42'),(406,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:29:42'),(407,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:29:47'),(408,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:29:47'),(409,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:42:41'),(410,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:42:41'),(411,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:42:43'),(412,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:42:43'),(413,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:42:46'),(414,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:42:46'),(415,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:47:38'),(416,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:47:38'),(417,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:47:50'),(418,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:47:50'),(419,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:47:57'),(420,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:47:57'),(421,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:52:25'),(422,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:52:25'),(423,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 14:57:33'),(424,2,'Inconnu','connexion.php','Connexion','2025-07-22 14:57:33'),(425,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:01:27'),(426,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:01:27'),(427,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:05:08'),(428,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:05:08'),(429,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:05:48'),(430,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:16:41'),(431,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:16:41'),(432,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:16:41'),(433,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:16:41'),(434,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:22:43'),(435,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:22:43'),(436,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:23:55'),(437,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:23:55'),(438,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:23:55'),(439,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:24:12'),(440,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:24:12'),(441,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:26:09'),(442,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:26:09'),(443,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:26:15'),(444,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:26:15'),(445,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:26:17'),(446,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:26:17'),(447,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:26:18'),(448,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:26:18'),(449,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:26:24'),(450,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:26:24'),(451,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:27:15'),(452,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:27:15'),(453,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:36:41'),(454,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:36:41'),(455,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:36:43'),(456,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:36:43'),(457,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:36:45'),(458,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:36:45'),(459,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:37:27'),(460,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:37:27'),(461,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:38:12'),(462,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:38:12'),(463,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:38:50'),(464,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:38:50'),(465,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:53:35'),(466,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:53:35'),(467,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:53:40'),(468,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:53:40'),(469,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:53:41'),(470,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:53:41'),(471,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:53:41'),(472,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:53:41'),(473,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:53:41'),(474,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:53:41'),(475,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:53:42'),(476,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:53:42'),(477,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:56:16'),(478,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:56:16'),(479,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:57:09'),(480,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:57:09'),(481,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:58:25'),(482,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 15:58:25'),(483,2,'Inconnu','connexion.php','Connexion','2025-07-22 15:58:25'),(484,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:00:22'),(485,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:00:22'),(486,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:00:22'),(487,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:00:27'),(488,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:00:27'),(489,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:00:27'),(490,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:00:33'),(491,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:00:33'),(492,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:00:37'),(493,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:00:37'),(494,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:01:29'),(495,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:01:29'),(496,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:13:55'),(497,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:13:55'),(498,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:14:05'),(499,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:14:05'),(500,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:14:54'),(501,2,'Inconnu','articles.php','Modification d\'un produit','2025-07-22 16:14:54'),(502,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:14:54'),(503,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:14:54'),(504,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:15:05'),(505,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:15:05'),(506,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:15:28'),(507,2,'Inconnu','articles.php','Modification d\'un produit','2025-07-22 16:15:28'),(508,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:15:28'),(509,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:15:28'),(510,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:17:04'),(511,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:17:04'),(512,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:17:04'),(513,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:17:04'),(514,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:17:29'),(515,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:17:29'),(516,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:17:41'),(517,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:17:41'),(518,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:23:37'),(519,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:23:37'),(520,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:24:31'),(521,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:24:31'),(522,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:31:26'),(523,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:31:26'),(524,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:52:46'),(525,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:52:46'),(526,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:53:40'),(527,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:53:40'),(528,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:58:54'),(529,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:58:54'),(530,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:59:17'),(531,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:59:17'),(532,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 16:59:33'),(533,2,'Inconnu','connexion.php','Connexion','2025-07-22 16:59:33'),(534,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:06:23'),(535,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:06:23'),(536,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:10:42'),(537,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:10:42'),(538,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:11:45'),(539,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:11:45'),(540,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:12:27'),(541,2,'Inconnu','articles.php','Modification d\'un produit','2025-07-22 17:12:27'),(542,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:12:27'),(543,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:12:27'),(544,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:12:44'),(545,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:12:44'),(546,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:12:51'),(547,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:12:51'),(548,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:14:26'),(549,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:14:26'),(550,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:16:56'),(551,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:16:56'),(552,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:16:58'),(553,2,'Inconnu','articles.php','Modification d\'un produit','2025-07-22 17:16:58'),(554,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:16:58'),(555,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:16:58'),(556,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:17:15'),(557,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:17:15'),(558,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:23:13'),(559,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:23:13'),(560,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:28:38'),(561,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:28:38'),(562,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:29:51'),(563,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:29:51'),(564,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:29:55'),(565,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:29:55'),(566,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:30:22'),(567,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:30:22'),(568,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:32:09'),(569,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:32:09'),(570,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:32:49'),(571,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:32:49'),(572,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:32:50'),(573,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:32:50'),(574,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:42:28'),(575,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:42:28'),(576,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:46:24'),(577,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:46:24'),(578,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:48:50'),(579,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:48:50'),(580,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:51:28'),(581,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:55:34'),(582,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:55:34'),(583,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:55:34'),(584,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:55:34'),(585,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:55:46'),(586,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:55:46'),(587,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:55:49'),(588,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:55:49'),(589,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:55:55'),(590,2,'Inconnu','articles.php','Modification d\'un produit','2025-07-22 17:55:55'),(591,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:55:55'),(592,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:55:55'),(593,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:55:59'),(594,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:55:59'),(595,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:56:00'),(596,2,'Inconnu','articles.php','Modification d\'un produit','2025-07-22 17:56:01'),(597,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:56:01'),(598,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:56:01'),(599,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:56:33'),(600,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:56:33'),(601,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:57:16'),(602,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:57:16'),(603,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:57:47'),(604,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:57:47'),(605,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 17:58:31'),(606,2,'Inconnu','connexion.php','Connexion','2025-07-22 17:58:31'),(607,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 18:00:00'),(608,2,'Inconnu','connexion.php','Connexion','2025-07-22 18:00:00'),(609,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 18:00:33'),(610,2,'Inconnu','connexion.php','Connexion','2025-07-22 18:00:33'),(611,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 18:00:58'),(612,2,'Inconnu','connexion.php','Connexion','2025-07-22 18:00:58'),(613,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 19:51:39'),(614,2,'Inconnu','connexion.php','Connexion','2025-07-22 19:51:39'),(615,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 19:57:03'),(616,2,'Inconnu','connexion.php','Connexion','2025-07-22 19:57:03'),(617,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 19:57:16'),(618,2,'Inconnu','connexion.php','Connexion','2025-07-22 19:57:16'),(619,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 19:57:40'),(620,2,'Inconnu','connexion.php','Connexion','2025-07-22 19:57:40'),(621,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:00:01'),(622,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:00:01'),(623,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:00:31'),(624,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:00:31'),(625,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:00:32'),(626,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:00:32'),(627,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:01:33'),(628,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:01:33'),(629,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:02:17'),(630,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:02:17'),(631,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:03:06'),(632,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:03:06'),(633,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:03:12'),(634,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:03:12'),(635,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:05:29'),(636,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:05:29'),(637,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:05:31'),(638,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:05:31'),(639,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:13:44'),(640,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:13:44'),(641,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:13:53'),(642,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:13:53'),(643,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:14:03'),(644,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:14:03'),(645,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:22:04'),(646,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:22:04'),(647,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:22:38'),(648,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:22:38'),(649,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:23:00'),(650,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:23:00'),(651,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:25:29'),(652,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:25:29'),(653,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:26:50'),(654,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:26:50'),(655,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:28:41'),(656,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:28:41'),(657,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:28:53'),(658,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:28:53'),(659,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-22 20:59:42'),(660,2,'Inconnu','connexion.php','Connexion','2025-07-22 20:59:42'),(661,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 05:55:38'),(662,2,'Inconnu','connexion.php','Connexion','2025-07-23 05:55:38'),(663,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 05:55:48'),(664,2,'Inconnu','connexion.php','Connexion','2025-07-23 05:55:48'),(665,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:00:33'),(666,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:00:33'),(667,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:01:05'),(668,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:01:05'),(669,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:01:32'),(670,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:01:32'),(671,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:04:29'),(672,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:04:29'),(673,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:20:03'),(674,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:20:03'),(675,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:21:58'),(676,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:21:58'),(677,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:22:04'),(678,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:22:04'),(679,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:32:01'),(680,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:32:01'),(681,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:32:04'),(682,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:32:04'),(683,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:32:28'),(684,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:32:28'),(685,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:32:39'),(686,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:32:39'),(687,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:48:00'),(688,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:48:00'),(689,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 06:52:04'),(690,2,'Inconnu','connexion.php','Connexion','2025-07-23 06:52:04'),(691,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:00:20'),(692,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:00:20'),(693,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:01:08'),(694,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:01:08'),(695,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:01:26'),(696,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:01:26'),(697,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:01:34'),(698,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:01:34'),(699,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:01:38'),(700,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:01:38'),(701,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:01:43'),(702,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:01:43'),(703,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:01:52'),(704,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:01:52'),(705,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:03:04'),(706,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:03:04'),(707,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:03:41'),(708,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:03:41'),(709,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:04:08'),(710,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:04:08'),(711,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:06:32'),(712,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:06:32'),(713,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:13:25'),(714,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:13:25'),(715,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:13:37'),(716,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:13:37'),(717,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:21:54'),(718,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:21:54'),(719,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:21:56'),(720,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:21:56'),(721,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:22:23'),(722,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:22:23'),(723,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 07:23:08'),(724,2,'Inconnu','connexion.php','Connexion','2025-07-23 07:23:08'),(725,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 10:11:21'),(726,2,'Inconnu','connexion.php','Connexion','2025-07-23 10:11:21'),(727,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 10:11:30'),(728,2,'Inconnu','connexion.php','Connexion','2025-07-23 10:11:30'),(729,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:21:35'),(730,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:21:35'),(731,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:23:34'),(732,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:23:34'),(733,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:23:37'),(734,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:23:37'),(735,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:26:35'),(736,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:26:35'),(737,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:27:23'),(738,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:27:23'),(739,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:27:27'),(740,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:27:27'),(741,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:32:55'),(742,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:32:55'),(743,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:35:42'),(744,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:35:42'),(745,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:39:03'),(746,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:39:03'),(747,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:44:59'),(748,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:44:59'),(749,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:45:47'),(750,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:45:47'),(751,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 11:47:30'),(752,2,'Inconnu','connexion.php','Connexion','2025-07-23 11:47:30'),(753,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 13:09:39'),(754,2,'Inconnu','connexion.php','Connexion','2025-07-23 13:09:39'),(755,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 13:27:34'),(756,2,'Inconnu','connexion.php','Connexion','2025-07-23 13:27:34'),(757,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 13:27:37'),(758,2,'Inconnu','connexion.php','Connexion','2025-07-23 13:27:37'),(759,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 13:27:46'),(760,2,'Inconnu','connexion.php','Connexion','2025-07-23 13:27:46'),(761,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 14:35:25'),(762,2,'Inconnu','connexion.php','Connexion','2025-07-23 14:35:25'),(763,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 14:35:27'),(764,2,'Inconnu','connexion.php','Connexion','2025-07-23 14:35:27'),(765,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 14:35:29'),(766,2,'Inconnu','connexion.php','Connexion','2025-07-23 14:35:29'),(767,2,'Inconnu','articles.php','Ajout d\'un produit','2025-07-23 14:35:47'),(768,2,'Inconnu','connexion.php','Connexion','2025-07-23 14:35:47');
/*!40000 ALTER TABLE `historique_operations` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventaire`
--

LOCK TABLES `inventaire` WRITE;
/*!40000 ALTER TABLE `inventaire` DISABLE KEYS */;
INSERT INTO `inventaire` VALUES (14,'2025-07-23',2,'','2025-07-23 05:00:51');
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
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventaire_details`
--

LOCK TABLES `inventaire_details` WRITE;
/*!40000 ALTER TABLE `inventaire_details` DISABLE KEYS */;
INSERT INTO `inventaire_details` VALUES (68,14,25,200,200,0),(69,14,24,550,550,0);
/*!40000 ALTER TABLE `inventaire_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lots`
--

DROP TABLE IF EXISTS `lots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lots` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produit_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `date_production` date DEFAULT NULL,
  `date_expiration` date DEFAULT NULL,
  `emplacement` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_lot_produit` (`produit_id`),
  CONSTRAINT `fk_lot_produit` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lots`
--

LOCK TABLES `lots` WRITE;
/*!40000 ALTER TABLE `lots` DISABLE KEYS */;
INSERT INTO `lots` VALUES (7,24,450,'2025-07-23','2025-11-22','entrepot1 '),(8,24,0,'2025-07-22','2025-07-31','frigo1'),(9,25,200,'2025-07-24','2025-07-31','frigo1'),(10,25,50,'2025-07-27','2026-01-23','');
/*!40000 ALTER TABLE `lots` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mouvements_stock`
--

LOCK TABLES `mouvements_stock` WRITE;
/*!40000 ALTER TABLE `mouvements_stock` DISABLE KEYS */;
INSERT INTO `mouvements_stock` VALUES (25,25,'sortie',20,'2025-07-22','sortie','2025-07-22 19:02:53'),(26,24,'sortie',50,'2025-07-23','','2025-07-23 06:04:01'),(27,24,'entree',50,'2025-07-23','entree','2025-07-23 06:06:22'),(28,24,'sortie',100,'2025-07-23','','2025-07-23 06:22:20');
/*!40000 ALTER TABLE `mouvements_stock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parfums`
--

DROP TABLE IF EXISTS `parfums`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `parfums` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parfums`
--

LOCK TABLES `parfums` WRITE;
/*!40000 ALTER TABLE `parfums` DISABLE KEYS */;
INSERT INTO `parfums` VALUES (5,'ananas');
/*!40000 ALTER TABLE `parfums` ENABLE KEYS */;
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
  `parfum_id` int(11) NOT NULL,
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
  KEY `parfum_id` (`parfum_id`),
  CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `produits_ibfk_2` FOREIGN KEY (`parfum_id`) REFERENCES `parfums` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produits`
--

LOCK TABLES `produits` WRITE;
/*!40000 ALTER TABLE `produits` DISABLE KEYS */;
INSERT INTO `produits` VALUES (24,'NOOKYS',5,500.00,450,225000,1,NULL,NULL,15,'entrepot1 ','2025-07-22 16:55:34'),(25,'TARNEC',5,300.00,250,75000,1,NULL,NULL,15,'entrepot1 ','2025-07-22 19:00:31');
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
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stocks`
--

LOCK TABLES `stocks` WRITE;
/*!40000 ALTER TABLE `stocks` DISABLE KEYS */;
INSERT INTO `stocks` VALUES (21,24,1,450,15,'entrepot1 ','2025-07-22 16:55:34'),(22,25,1,240,15,'entrepot1 ','2025-07-22 19:00:31');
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
INSERT INTO `users` VALUES (2,'nono','harolkoumgue200@outlook.com','$2y$10$mhUCzJHiyZRg3WOAeiywSeibsbVlEhgzpowFNpPcS1n90tcWOa3C.','utilisateur','2025-07-03 15:52:31'),(3,'harol','harolkoumgue200@gmail.com','$2y$10$os2.RZwoRJ.qLgJeXSzGIOEb/doSZCHVQpd.71WRbZ8blzT7y345e','admin','2025-07-03 16:30:51'),(4,'curtis','pereiraharolinho@gmail.com','$2y$10$7noFWv/CEvn5qz3bS514BeMVYBqFb2D.X8XOe2naW78Nk/loMmKhK','admin','2025-07-12 20:14:09');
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
  `remise` int(11) NOT NULL,
  `prix_total` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `vente_id` (`vente_id`),
  KEY `produit_id` (`produit_id`),
  CONSTRAINT `vente_details_ibfk_1` FOREIGN KEY (`vente_id`) REFERENCES `ventes` (`id`),
  CONSTRAINT `vente_details_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vente_details`
--

LOCK TABLES `vente_details` WRITE;
/*!40000 ALTER TABLE `vente_details` DISABLE KEYS */;
INSERT INTO `vente_details` VALUES (52,36,25,10,300.00,0,3000.00);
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
  `categorie_client` varchar(30) DEFAULT 'standard',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ventes`
--

LOCK TABLES `ventes` WRITE;
/*!40000 ALTER TABLE `ventes` DISABLE KEYS */;
INSERT INTO `ventes` VALUES (36,'Gerrard','2025-07-23 07:01:00','2025-07-23 06:01:26','standard');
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

-- Dump completed on 2025-07-23 19:26:03
