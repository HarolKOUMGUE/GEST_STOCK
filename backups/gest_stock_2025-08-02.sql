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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Jus'),(5,'jhgtf'),(6,'sachets'),(7,'bouteille'),(8,'hgf');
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
INSERT INTO `commandes` VALUES (5,'baobab',1,10,1000.00,10000.00,'2025-07-21','2025-07-21 10:02:13');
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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `credits`
--

LOCK TABLES `credits` WRITE;
/*!40000 ALTER TABLE `credits` DISABLE KEYS */;
INSERT INTO `credits` VALUES (1,'junior',33,500.00,'credit','2025-07-22 09:08:04','Vente à crédit'),(2,'junior',NULL,200.00,'paiement','2025-07-22 09:09:01','avance'),(3,'junior',NULL,300.00,'paiement','2025-07-22 09:10:41','avance'),(4,'papou',35,1000.00,'credit','2025-07-22 10:29:54','Vente à crédit'),(5,'papou',NULL,300.00,'paiement','2025-07-22 10:30:54','avance'),(7,'papou',NULL,100.00,'paiement','2025-07-22 12:44:27',''),(10,'Gerrard',43,5000.00,'credit','2025-07-29 15:45:27','Vente à crédit (modifiée)'),(11,'papou',45,25000.00,'credit','2025-07-29 16:03:42','Vente à crédit (ajoutée)'),(12,'Gerrard',46,3000.00,'credit','2025-07-29 17:15:52','Vente à crédit (ajoutée)'),(13,'chief',48,500.00,'credit','2025-07-31 00:12:43','Vente à crédit (modifiée)'),(15,'harol',51,1000.00,'credit','2025-07-31 00:31:22','Vente à crédit (ajoutée)');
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
-- Table structure for table `historique_erreurs`
--

DROP TABLE IF EXISTS `historique_erreurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `historique_erreurs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int(11) DEFAULT NULL,
  `utilisateur_nom` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `date_heure` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historique_erreurs`
--

LOCK TABLES `historique_erreurs` WRITE;
/*!40000 ALTER TABLE `historique_erreurs` DISABLE KEYS */;
INSERT INTO `historique_erreurs` VALUES (1,3,'harol','Échec de la connexion pour l\'utilisateur : nono','2025-08-01 10:21:54'),(2,2,'nono','Échec de la connexion pour l\'utilisateur : junior','2025-08-01 10:23:27'),(3,6,'junior','Échec de la connexion pour l\'utilisateur : nono','2025-08-02 10:40:09');
/*!40000 ALTER TABLE `historique_erreurs` ENABLE KEYS */;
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
  `utilisateur_nom` varchar(100) NOT NULL DEFAULT 'Inconnu',
  `page` varchar(100) NOT NULL DEFAULT 'Inconnue',
  `operation` varchar(255) NOT NULL DEFAULT 'Inconnue',
  `date_heure` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2781 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historique_operations`
--

LOCK TABLES `historique_operations` WRITE;
/*!40000 ALTER TABLE `historique_operations` DISABLE KEYS */;
INSERT INTO `historique_operations` VALUES (2736,2,'nono','connexion.php','Connexion','2025-07-31 13:45:26'),(2737,2,'nono','connexion.php','Connexion','2025-07-31 13:46:24'),(2738,2,'nono','users.php','Ajout','2025-07-31 13:47:38'),(2739,2,'nono','users.php','Suppression','2025-07-31 13:48:40'),(2740,2,'nono','connexion.php','Connexion','2025-07-31 14:02:55'),(2741,2,'nono','connexion.php','Connexion','2025-07-31 14:08:45'),(2742,2,'nono','users.php','Ajout','2025-07-31 14:09:45'),(2743,2,'nono','users.php','Modification','2025-07-31 14:10:48'),(2744,2,'nono','users.php','Suppression','2025-07-31 14:11:41'),(2745,2,'nono','connexion.php','Connexion','2025-07-31 14:13:05'),(2746,2,'nono','connexion.php','Connexion','2025-07-31 14:52:43'),(2747,2,'nono','connexion.php','Connexion','2025-07-31 14:59:20'),(2748,2,'nono','users.php','Modification','2025-07-31 15:00:48'),(2749,2,'nono','connexion.php','Connexion','2025-07-31 15:17:20'),(2750,2,'nono','users.php','Modification','2025-07-31 15:19:31'),(2751,2,'nono','connexion.php','Connexion','2025-07-31 15:20:19'),(2752,2,'nono','connexion.php','Connexion','2025-07-31 15:26:50'),(2753,2,'nono','connexion.php','Connexion','2025-07-31 15:28:31'),(2754,3,'harol','connexion.php','Connexion','2025-08-01 10:21:28'),(2755,2,'nono','connexion.php','Connexion','2025-08-01 10:22:11'),(2756,2,'nono','connexion.php','Connexion','2025-08-01 10:23:07'),(2757,6,'junior','connexion.php','Connexion','2025-08-01 10:23:33'),(2758,2,'nono','connexion.php','Connexion','2025-08-01 10:23:47'),(2759,2,'nono','connexion.php','Connexion','2025-08-01 10:26:18'),(2760,2,'nono','connexion.php','Connexion','2025-08-01 10:37:17'),(2761,2,'nono','connexion.php','Connexion','2025-08-01 11:09:10'),(2762,2,'nono','connexion.php','Connexion','2025-08-01 11:12:24'),(2763,2,'nono','connexion.php','Connexion','2025-08-01 11:52:24'),(2764,2,'nono','connexion.php','Connexion','2025-08-01 12:09:48'),(2765,2,'nono','connexion.php','Connexion','2025-08-01 20:26:37'),(2766,2,'nono','connexion.php','Connexion','2025-08-01 20:43:15'),(2767,2,'nono','connexion.php','Connexion','2025-08-01 21:18:02'),(2768,2,'nono','connexion.php','Connexion','2025-08-01 21:48:52'),(2769,2,'nono','connexion.php','Connexion','2025-08-01 21:49:28'),(2770,2,'nono','connexion.php','Connexion','2025-08-01 21:56:46'),(2771,2,'nono','connexion.php','Connexion','2025-08-01 21:57:33'),(2772,2,'nono','users.php','Modification','2025-08-01 21:58:09'),(2773,2,'nono','connexion.php','Connexion','2025-08-01 22:03:32'),(2774,2,'nono','users.php','Modification','2025-08-01 22:04:00'),(2775,2,'nono','connexion.php','Connexion','2025-08-01 22:27:41'),(2776,2,'nono','connexion.php','Connexion','2025-08-02 10:37:22'),(2777,6,'junior','connexion.php','Connexion','2025-08-02 10:39:10'),(2778,2,'nono','connexion.php','Connexion','2025-08-02 10:40:22'),(2779,6,'junior','connexion.php','Connexion','2025-08-02 10:41:50'),(2780,2,'nono','connexion.php','Connexion','2025-08-02 10:43:55');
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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventaire`
--

LOCK TABLES `inventaire` WRITE;
/*!40000 ALTER TABLE `inventaire` DISABLE KEYS */;
INSERT INTO `inventaire` VALUES (16,'2025-07-31',2,'','2025-07-31 01:12:26'),(17,'2025-07-31',2,'','2025-07-31 01:13:45'),(18,'2025-08-01',2,'','2025-08-01 11:32:45');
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
) ENGINE=InnoDB AUTO_INCREMENT=88 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventaire_details`
--

LOCK TABLES `inventaire_details` WRITE;
/*!40000 ALTER TABLE `inventaire_details` DISABLE KEYS */;
INSERT INTO `inventaire_details` VALUES (73,16,31,200,200,0),(74,16,24,365,365,0),(75,16,25,265,265,0),(76,16,27,45,30,-15),(77,16,28,210,210,0),(78,17,31,200,200,0),(79,17,24,365,365,0),(80,17,25,265,265,0),(81,17,27,30,30,0),(82,17,28,210,210,0),(83,18,31,200,200,0),(84,18,24,365,365,0),(85,18,25,265,265,0),(86,18,27,30,30,0),(87,18,28,210,210,0);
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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lots`
--

LOCK TABLES `lots` WRITE;
/*!40000 ALTER TABLE `lots` DISABLE KEYS */;
INSERT INTO `lots` VALUES (10,25,80,'2025-07-27','2026-01-23',''),(20,31,50,'2025-07-29','2025-08-10',''),(21,31,50,'2025-07-29','2025-08-17',''),(22,31,100,'2025-07-29','2025-08-01',''),(23,24,275,'2025-07-25','2025-07-31',''),(26,27,30,'2025-07-30','2025-08-30',''),(28,24,50,'2025-07-30','2025-08-16',''),(29,28,210,'2025-07-30','2025-07-30','entrepot1 '),(32,25,160,'2025-07-30','2025-09-07',''),(33,25,10,'2025-07-31','2025-08-23',''),(36,27,10,'2025-07-30','2025-08-22',''),(38,25,0,'2025-08-30','2025-10-25',''),(39,25,15,'2025-08-01','2025-08-23','');
/*!40000 ALTER TABLE `lots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mouvement_lots`
--

DROP TABLE IF EXISTS `mouvement_lots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mouvement_lots` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mouvement_id` int(11) NOT NULL,
  `lot_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `mouvement_id` (`mouvement_id`),
  KEY `lot_id` (`lot_id`),
  CONSTRAINT `mouvement_lots_ibfk_1` FOREIGN KEY (`mouvement_id`) REFERENCES `mouvements_stock` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mouvement_lots_ibfk_2` FOREIGN KEY (`lot_id`) REFERENCES `lots` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mouvement_lots`
--

LOCK TABLES `mouvement_lots` WRITE;
/*!40000 ALTER TABLE `mouvement_lots` DISABLE KEYS */;
INSERT INTO `mouvement_lots` VALUES (8,51,10,10),(9,51,32,40),(11,52,10,30),(15,54,32,10),(16,55,32,30),(17,55,32,20),(18,56,32,30),(19,56,10,10),(20,56,32,20),(21,56,32,20),(22,56,32,20),(31,56,32,20),(35,57,23,5),(36,28,23,10),(37,34,23,10);
/*!40000 ALTER TABLE `mouvement_lots` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mouvements_stock`
--

LOCK TABLES `mouvements_stock` WRITE;
/*!40000 ALTER TABLE `mouvements_stock` DISABLE KEYS */;
INSERT INTO `mouvements_stock` VALUES (25,25,'sortie',20,'2025-07-22','sortie','2025-07-22 19:02:53'),(26,24,'sortie',50,'2025-07-23','','2025-07-23 06:04:01'),(27,24,'entree',50,'2025-07-23','entree','2025-07-23 06:06:22'),(28,24,'sortie',10,'2025-07-23','','2025-07-23 06:22:20'),(29,24,'entree',20,'2025-07-25','','2025-07-25 21:55:27'),(30,25,'entree',20,'2025-07-25','','2025-07-25 21:57:43'),(31,25,'entree',20,'2025-07-25','','2025-07-25 22:55:37'),(32,24,'entree',10,'2025-07-26','','2025-07-25 23:52:29'),(33,24,'sortie',99,'2025-07-26','','2025-07-26 00:00:07'),(34,24,'sortie',10,'2025-07-26','','2025-07-27 12:35:03'),(35,24,'sortie',90,'2025-07-26','','2025-07-27 12:35:48'),(36,24,'entree',80,'2025-07-27','','2025-07-27 13:18:25'),(37,24,'entree',80,'2025-07-27','','2025-07-27 13:48:07'),(38,24,'entree',10,'2025-07-30','','2025-07-30 00:02:14'),(39,24,'entree',10,'2025-07-30','','2025-07-30 00:03:21'),(40,28,'entree',10,'2025-07-30','','2025-07-30 00:22:56'),(41,27,'entree',10,'2025-07-30','','2025-07-30 00:35:07'),(42,27,'sortie',40,'2025-07-30','','2025-07-30 00:37:59'),(43,27,'sortie',10,'2025-07-30','','2025-07-30 01:00:08'),(44,27,'sortie',45,'2025-07-30','','2025-07-30 01:12:11'),(45,27,'sortie',20,'2025-07-30','','2025-07-30 09:55:00'),(46,27,'sortie',5,'2025-07-30','','2025-07-30 09:59:28'),(48,27,'sortie',10,'2025-07-30','','2025-07-30 10:53:40'),(49,25,'sortie',50,'2025-07-30','','2025-07-30 18:02:47'),(50,25,'sortie',50,'2025-07-30','','2025-07-30 18:04:33'),(51,25,'sortie',50,'2025-07-30','','2025-07-30 18:19:35'),(52,25,'sortie',30,'2025-07-30','','2025-07-30 18:29:27'),(54,25,'sortie',10,'2025-07-30','','2025-07-30 18:38:02'),(55,25,'sortie',20,'2025-07-30','','2025-07-30 18:58:03'),(56,25,'sortie',20,'2025-07-30','','2025-07-30 19:02:24'),(57,24,'sortie',5,'2025-08-10','','2025-07-30 19:46:51'),(58,25,'entree',10,'2025-07-30','','2025-07-30 19:51:23'),(59,27,'entree',20,'2025-07-30','','2025-07-30 20:10:49'),(60,27,'entree',10,'2025-07-30','','2025-07-30 20:13:02'),(62,25,'entree',15,'2025-07-30','','2025-07-30 21:03:38');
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parfums`
--

LOCK TABLES `parfums` WRITE;
/*!40000 ALTER TABLE `parfums` DISABLE KEYS */;
INSERT INTO `parfums` VALUES (5,'ananas'),(6,'baobab');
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
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produits`
--

LOCK TABLES `produits` WRITE;
/*!40000 ALTER TABLE `produits` DISABLE KEYS */;
INSERT INTO `produits` VALUES (24,'NOOKYS',6,500.00,325,0,7,NULL,NULL,0,'','2025-07-22 16:55:34'),(25,'TARNEC',5,300.00,265,75000,1,NULL,NULL,15,'entrepot1 ','2025-07-22 19:00:31'),(27,'TEOKYS',6,100.00,30,0,7,NULL,NULL,0,'','2025-07-28 23:24:58'),(28,'TOP',5,600.00,210,0,7,NULL,NULL,10,'','2025-07-29 17:16:52'),(31,'Neonec',5,500.00,200,0,7,NULL,NULL,10,'','2025-07-29 19:13:12');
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
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stocks`
--

LOCK TABLES `stocks` WRITE;
/*!40000 ALTER TABLE `stocks` DISABLE KEYS */;
INSERT INTO `stocks` VALUES (21,24,1,325,15,'entrepot1 ','2025-07-22 16:55:34'),(22,25,1,265,15,'entrepot1 ','2025-07-22 19:00:31'),(25,27,7,75,10,'frigo1','2025-07-28 23:24:58'),(26,28,7,210,10,'','2025-07-29 17:16:52'),(29,31,7,200,10,'entrepot1 ','2025-07-29 19:13:12');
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
  `role` enum('admin','utilisateur','commercial','gestionnaire_stock','magasinier') NOT NULL DEFAULT 'utilisateur',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (2,'nono','harolkoumgue200@outlook.com','$2y$10$mhUCzJHiyZRg3WOAeiywSeibsbVlEhgzpowFNpPcS1n90tcWOa3C.','admin','2025-07-03 15:52:31'),(3,'harol','harolkoumgue200@gmail.com','$2y$10$x1Cu0J3PRQqb0hEHN2LS5OfGJwaIBmUhmSEA7qTMcSrT3Pu2V/UYS','gestionnaire_stock','2025-07-03 16:30:51'),(4,'curtis','pereiraharolinho@gmail.com','$2y$10$PoBT9uW6VJxDyvgrb/H6gu8erBOa81l6N6A8irezOPr8OaYgM5jai','magasinier','2025-07-12 20:14:09'),(6,'junior','harolkoumgue@gmail.com','$2y$10$8f0Ll7S6rOO22xqJsWwNNeodCX4EToYrBjJdJEYz2lxRieX6L4OtK','commercial','2025-07-24 15:18:44'),(7,'yamal','kevindurant88@gmail.com','$2y$10$wztZXdCFNzIJYD2sYqF4KOFVl6G7RTx6rMDAgKtwpWFHLsFU9yjXy','commercial','2025-07-31 10:55:33');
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
) ENGINE=InnoDB AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vente_details`
--

LOCK TABLES `vente_details` WRITE;
/*!40000 ALTER TABLE `vente_details` DISABLE KEYS */;
INSERT INTO `vente_details` VALUES (52,36,25,10,300.00,0,3000.00),(53,37,24,1,500.00,0,500.00),(54,38,25,4,300.00,0,1200.00),(60,41,24,1,500.00,0,500.00),(61,42,25,1,300.00,0,300.00),(62,39,25,15,300.00,0,4500.00),(64,40,24,20,500.00,0,10000.00),(66,43,24,10,500.00,0,5000.00),(67,44,25,1,300.00,0,300.00),(68,45,24,50,500.00,0,25000.00),(69,46,25,10,300.00,0,3000.00),(79,49,27,15,100.00,0,1500.00),(83,48,27,5,100.00,0,500.00);
/*!40000 ALTER TABLE `vente_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vente_lots`
--

DROP TABLE IF EXISTS `vente_lots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vente_lots` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vente_id` int(11) NOT NULL,
  `lot_id` int(11) NOT NULL,
  `quantite` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `vente_id` (`vente_id`),
  KEY `lot_id` (`lot_id`),
  CONSTRAINT `vente_lots_ibfk_1` FOREIGN KEY (`vente_id`) REFERENCES `ventes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vente_lots_ibfk_2` FOREIGN KEY (`lot_id`) REFERENCES `lots` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vente_lots`
--

LOCK TABLES `vente_lots` WRITE;
/*!40000 ALTER TABLE `vente_lots` DISABLE KEYS */;
INSERT INTO `vente_lots` VALUES (5,49,36,15.00),(11,48,36,5.00);
/*!40000 ALTER TABLE `vente_lots` ENABLE KEYS */;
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
  `vente_credit` tinyint(4) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ventes`
--

LOCK TABLES `ventes` WRITE;
/*!40000 ALTER TABLE `ventes` DISABLE KEYS */;
INSERT INTO `ventes` VALUES (36,'Gerrard','2025-07-23 07:01:00','2025-07-23 06:01:26','standard',0),(37,'jr','2025-07-27 13:15:00','2025-07-27 12:15:17','boutiquier',0),(38,'zaza','2025-07-27 13:16:00','2025-07-27 12:16:34','standard',0),(39,'zaza','2025-07-27 13:31:00','2025-07-27 12:31:52','boutiquier',0),(40,'zaza','2025-07-27 13:33:00','2025-07-27 12:33:34','restaurant',0),(41,'zaza','2025-07-30 12:45:00','2025-07-28 11:46:10','standard',0),(42,'dada','2025-07-28 12:50:00','2025-07-28 11:50:44','standard',0),(43,'Gerrard','2025-07-29 15:44:00','2025-07-29 14:44:49','standard',1),(44,'junior','2025-07-29 15:45:00','2025-07-29 14:46:12','boutiquier',0),(45,'papou','2025-07-29 16:03:00','2025-07-29 15:03:42','standard',1),(46,'Gerrard','2025-07-29 17:15:00','2025-07-29 16:15:52','standard',1),(48,'chief','2025-07-30 23:15:00','2025-07-30 22:16:10','boutiquier',1),(49,'dada','2025-07-30 23:38:00','2025-07-30 22:38:49','standard',0);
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

-- Dump completed on 2025-08-02 12:03:10
