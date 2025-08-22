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
INSERT INTO `categories` VALUES (6,'sachet'),(7,'bouteille');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commandes`
--

LOCK TABLES `commandes` WRITE;
/*!40000 ALTER TABLE `commandes` DISABLE KEYS */;
INSERT INTO `commandes` VALUES (8,'Gingimbre',6,100,100.00,10000.00,'2025-08-03','2025-08-03 12:42:06');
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
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `credits`
--

LOCK TABLES `credits` WRITE;
/*!40000 ALTER TABLE `credits` DISABLE KEYS */;
INSERT INTO `credits` VALUES (18,'Harol',56,5000.00,'credit','2025-08-03 13:26:46','Vente à crédit (ajoutée)'),(19,'Harol',NULL,1000.00,'paiement','2025-08-03 13:27:10',''),(20,'Gerrard',57,10000.00,'credit','2025-08-03 13:39:17','Vente à crédit (ajoutée)'),(21,'Leto',63,1000.00,'credit','2025-08-08 15:08:39','Vente à crédit (ajoutée)'),(22,'TEST',67,5500.00,'credit','2025-08-10 17:26:30','Vente à crédit (ajoutée)'),(23,'Gerrard',NULL,1000.00,'paiement','2025-08-12 15:07:12',''),(24,'Pedri',68,2500.00,'credit','2025-08-12 15:11:03','Vente à crédit (modifiée)');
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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fournisseurs`
--

LOCK TABLES `fournisseurs` WRITE;
/*!40000 ALTER TABLE `fournisseurs` DISABLE KEYS */;
INSERT INTO `fournisseurs` VALUES (1,'Afribio','658412532'),(6,'camerjus','69547584'),(8,'juscam','69547584'),(13,'camerjuice','69547584'),(14,'No name','658475214');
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
) ENGINE=InnoDB AUTO_INCREMENT=2830 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historique_operations`
--

LOCK TABLES `historique_operations` WRITE;
/*!40000 ALTER TABLE `historique_operations` DISABLE KEYS */;
INSERT INTO `historique_operations` VALUES (2784,2,'nono','connexion.php','Connexion','2025-08-03 11:13:47'),(2785,2,'nono','users.php','Modification','2025-08-03 11:14:10'),(2786,2,'nono','connexion.php','Connexion','2025-08-03 13:14:50'),(2787,6,'junior','connexion.php','Connexion','2025-08-03 13:31:06'),(2788,2,'nono','connexion.php','Connexion','2025-08-03 13:31:32'),(2789,4,'messi','connexion.php','Connexion','2025-08-03 13:58:16'),(2790,2,'nono','connexion.php','Connexion','2025-08-03 13:58:46'),(2791,3,'harol','connexion.php','Connexion','2025-08-03 13:59:36'),(2792,2,'nono','connexion.php','Connexion','2025-08-03 15:17:40'),(2793,2,'nono','connexion.php','Connexion','2025-08-03 21:04:13'),(2794,2,'nono','connexion.php','Connexion','2025-08-10 01:28:03'),(2795,2,'nono','connexion.php','Connexion','2025-08-10 17:23:10'),(2796,2,'nono','connexion.php','Connexion','2025-08-10 17:50:07'),(2797,2,'nono','connexion.php','Connexion','2025-08-13 09:14:51'),(2798,2,'nono','users.php','Modification','2025-08-13 09:15:10'),(2799,2,'nono','users.php','Modification','2025-08-13 09:58:48'),(2800,2,'nono','users.php','Modification','2025-08-13 09:59:16'),(2801,2,'nono','connexion.php','Connexion','2025-08-13 17:18:53'),(2802,2,'nono','articles.php','Modification d\'un produit','2025-08-14 08:26:56'),(2803,2,'nono','users.php','Modification','2025-08-14 08:27:15'),(2804,2,'nono','users.php','Modification','2025-08-14 08:31:11'),(2805,2,'nono','users.php','Ajout d\'un produit','2025-08-14 08:33:43'),(2806,2,'nono','articles.php','Ajout d\'un produit','2025-08-14 08:36:27'),(2807,NULL,'Inconnu','articles.php','Suppression d\'un produit','2025-08-14 08:36:44'),(2808,2,'nono','articles.php','Modification d\'un produit','2025-08-14 08:37:22'),(2809,NULL,'Inconnu','articles.php','Suppression d\'un produit','2025-08-14 08:37:59'),(2810,NULL,'Inconnu','articles.php','Suppression d\'un produit','2025-08-14 10:02:36'),(2811,2,'nono','articles.php','Suppression d\'un produit','2025-08-14 10:13:30'),(2812,2,'nono','ventes.php','Modification d\'une vente','2025-08-14 10:29:25'),(2813,2,'nono','ventes.php','Modification d\'une vente','2025-08-14 10:31:59'),(2814,2,'nono','ventes.php','Suppression d\'une vente','2025-08-14 10:33:02'),(2815,2,'nono','mouvements.php','Modification d\'un mouvement','2025-08-14 14:34:31'),(2816,2,'nono','connexion.php','Connexion','2025-08-16 09:38:47'),(2817,2,'nono','connexion.php','Connexion','2025-08-16 10:14:14'),(2818,2,'nono','connexion.php','Connexion','2025-08-16 10:17:24'),(2819,2,'nono','connexion.php','Connexion','2025-08-16 10:46:44'),(2820,2,'nono','connexion.php','Connexion','2025-08-16 11:13:06'),(2821,2,'nono','connexion.php','Connexion','2025-08-16 11:32:55'),(2822,2,'nono','connexion.php','Connexion','2025-08-18 08:13:40'),(2823,2,'nono','fournisseurs.php','Modification d\'un fournisseur','2025-08-18 08:36:54'),(2824,2,'nono','parfums.php','Modification d\'un parfum','2025-08-18 08:39:17'),(2825,2,'nono','categories.php','Modification d\'une catégorie','2025-08-18 08:49:04'),(2826,2,'nono','commandes.php','Modification d\'un achat','2025-08-18 08:49:21'),(2827,2,'nono','users.php','Modification d\'un utilisateur','2025-08-18 08:53:16'),(2828,2,'nono','fournisseurs.php','Ajout d\'un fournisseur','2025-08-19 09:43:30'),(2829,2,'nono','stocks.php','Modification d\'un stock','2025-08-19 09:45:39');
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
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventaire`
--

LOCK TABLES `inventaire` WRITE;
/*!40000 ALTER TABLE `inventaire` DISABLE KEYS */;
INSERT INTO `inventaire` VALUES (19,'2025-08-03',2,'','2025-08-03 12:35:05'),(20,'2025-08-03',2,'','2025-08-03 14:19:55'),(21,'2025-08-03',2,'','2025-08-03 20:06:49'),(22,'2025-08-03',2,'','2025-08-03 20:07:06'),(23,'2025-08-04',2,'','2025-08-03 23:09:06'),(24,'2025-08-08',2,'','2025-08-08 10:44:49'),(25,'2025-08-08',2,'','2025-08-08 12:32:08'),(26,'2025-08-10',2,'','2025-08-10 00:02:16'),(27,'2025-08-10',2,'','2025-08-10 00:02:37'),(28,'2025-08-10',2,'','2025-08-10 15:24:51'),(29,'2025-08-10',2,'','2025-08-10 15:34:01'),(30,'2025-08-12',2,'','2025-08-12 14:13:26'),(31,'2025-08-13',2,'','2025-08-13 08:29:10'),(32,'2025-08-18',2,'','2025-08-18 08:04:47');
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
) ENGINE=InnoDB AUTO_INCREMENT=112 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventaire_details`
--

LOCK TABLES `inventaire_details` WRITE;
/*!40000 ALTER TABLE `inventaire_details` DISABLE KEYS */;
INSERT INTO `inventaire_details` VALUES (88,19,32,150,140,-10),(89,20,32,140,120,-20),(90,21,32,70,70,0),(91,22,32,70,70,0),(92,23,32,2,2,0),(93,24,33,100,100,0),(94,24,32,0,0,0),(95,25,35,100,100,0),(96,26,35,100,100,0),(97,26,40,114,120,6),(98,27,35,100,100,0),(99,27,40,120,120,0),(100,28,35,100,100,0),(101,28,40,120,120,0),(102,29,35,100,100,0),(103,29,40,120,120,0),(104,30,35,90,90,0),(105,30,41,0,0,0),(106,30,40,114,114,0),(107,31,35,90,90,0),(108,31,41,0,0,0),(109,31,40,114,114,0),(110,32,35,90,90,0),(111,32,40,127,127,0);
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
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lots`
--

LOCK TABLES `lots` WRITE;
/*!40000 ALTER TABLE `lots` DISABLE KEYS */;
INSERT INTO `lots` VALUES (47,40,100,'2025-08-09','2025-08-09',''),(49,40,14,'2025-08-23','2025-09-02',''),(51,35,90,'2025-08-10','2025-10-10',''),(52,40,13,'2025-08-14','2025-09-07','');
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
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mouvement_lots`
--

LOCK TABLES `mouvement_lots` WRITE;
/*!40000 ALTER TABLE `mouvement_lots` DISABLE KEYS */;
INSERT INTO `mouvement_lots` VALUES (51,77,51,150);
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
  `lot_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `produit_id` (`produit_id`),
  KEY `lot_id` (`lot_id`),
  CONSTRAINT `mouvements_stock_ibfk_1` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  CONSTRAINT `mouvements_stock_ibfk_2` FOREIGN KEY (`lot_id`) REFERENCES `lots` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mouvements_stock`
--

LOCK TABLES `mouvements_stock` WRITE;
/*!40000 ALTER TABLE `mouvements_stock` DISABLE KEYS */;
INSERT INTO `mouvements_stock` VALUES (66,32,'entree',50,'2025-08-03','','2025-08-03 20:14:42',NULL),(68,33,'entree',100,'2025-08-08','','2025-08-08 10:32:44',NULL),(69,32,'entree',200,'2025-08-08','','2025-08-08 11:34:25',NULL),(70,35,'entree',100,'2025-08-08','','2025-08-08 12:30:55',NULL),(71,35,'sortie',20,'2025-08-08','','2025-08-08 12:37:17',NULL),(72,40,'entree',100,'2025-08-09','','2025-08-09 21:40:48',NULL),(73,35,'entree',20,'2025-08-09','','2025-08-09 22:40:44',NULL),(74,40,'entree',20,'2025-08-09','','2025-08-09 22:59:42',49),(77,35,'sortie',150,'2025-08-10','','2025-08-09 23:08:12',NULL),(79,40,'entree',13,'2025-08-14','','2025-08-14 13:14:42',52);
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parfums`
--

LOCK TABLES `parfums` WRITE;
/*!40000 ALTER TABLE `parfums` DISABLE KEYS */;
INSERT INTO `parfums` VALUES (5,'ananas-baobab'),(6,'baobab');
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
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `categorie_id` (`categorie_id`),
  KEY `parfum_id` (`parfum_id`),
  CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `produits_ibfk_2` FOREIGN KEY (`parfum_id`) REFERENCES `parfums` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produits`
--

LOCK TABLES `produits` WRITE;
/*!40000 ALTER TABLE `produits` DISABLE KEYS */;
INSERT INTO `produits` VALUES (32,'Neonec',5,500.00,0,0,7,NULL,NULL,15,'','2025-08-03 12:23:37',1),(33,'Neonec',6,500.00,100,0,7,NULL,NULL,10,'entrepot1 ','2025-08-08 10:31:57',1),(35,'camerjus',5,500.00,90,0,6,NULL,NULL,15,'','2025-08-08 12:29:58',0),(37,'camerjus',5,500.00,0,0,7,NULL,NULL,15,'','2025-08-08 12:58:40',1),(39,'camerjus',6,300.00,0,0,7,NULL,NULL,2,'','2025-08-08 14:05:59',1),(40,'TARNEC',6,500.00,127,0,7,NULL,NULL,15,'','2025-08-09 21:39:01',0),(41,'NOOKYS',5,600.00,0,0,7,NULL,NULL,20,'','2025-08-10 16:38:25',1),(43,'camerjuice',6,500.00,0,0,6,NULL,NULL,15,'','2025-08-14 07:36:27',1);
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
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stocks`
--

LOCK TABLES `stocks` WRITE;
/*!40000 ALTER TABLE `stocks` DISABLE KEYS */;
INSERT INTO `stocks` VALUES (33,35,7,90,15,'','2025-08-08 12:29:58'),(38,40,7,127,16,'entrepot1 ','2025-08-09 21:39:01');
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (2,'nono','harolkoumgue200@outlook.com','$2y$10$mhUCzJHiyZRg3WOAeiywSeibsbVlEhgzpowFNpPcS1n90tcWOa3C.','admin','2025-07-03 15:52:31'),(3,'harol','harolkoumgue200@gmail.com','$2y$10$x1Cu0J3PRQqb0hEHN2LS5OfGJwaIBmUhmSEA7qTMcSrT3Pu2V/UYS','gestionnaire_stock','2025-07-03 16:30:51'),(4,'messi.','pereiraharolinho@gmail.com','$2y$10$PoBT9uW6VJxDyvgrb/H6gu8erBOa81l6N6A8irezOPr8OaYgM5jai','magasinier','2025-07-12 20:14:09'),(6,'junior','harolkoumgue@gmail.com','$2y$10$8f0Ll7S6rOO22xqJsWwNNeodCX4EToYrBjJdJEYz2lxRieX6L4OtK','commercial','2025-07-24 15:18:44'),(7,'yamal','kevindurant88@gmail.com','$2y$10$wztZXdCFNzIJYD2sYqF4KOFVl6G7RTx6rMDAgKtwpWFHLsFU9yjXy','commercial','2025-07-31 10:55:33'),(10,'God','harolkgue200@gmail.com','$2y$10$RiCJhvUaPFZVVq8ytcAoV.lZN5FAM7nLKqoOkEjDqfSlGDNMx395q','admin','2025-08-14 07:33:43');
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
) ENGINE=InnoDB AUTO_INCREMENT=145 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vente_details`
--

LOCK TABLES `vente_details` WRITE;
/*!40000 ALTER TABLE `vente_details` DISABLE KEYS */;
INSERT INTO `vente_details` VALUES (93,56,32,10,500.00,0,5000.00),(99,58,32,60,500.00,0,30000.00),(100,59,32,5,500.00,0,2500.00),(101,60,32,2,500.00,0,1000.00),(102,61,32,1,500.00,0,500.00),(106,63,39,1,500.00,0,500.00),(109,64,39,1,500.00,0,500.00),(142,68,35,5,500.00,0,2500.00),(143,67,40,6,500.00,0,3000.00),(144,67,35,5,500.00,0,2500.00);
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
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vente_lots`
--

LOCK TABLES `vente_lots` WRITE;
/*!40000 ALTER TABLE `vente_lots` DISABLE KEYS */;
INSERT INTO `vente_lots` VALUES (70,68,51,5.00),(71,67,49,6.00),(72,67,51,5.00);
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
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ventes`
--

LOCK TABLES `ventes` WRITE;
/*!40000 ALTER TABLE `ventes` DISABLE KEYS */;
INSERT INTO `ventes` VALUES (56,'Harol','2025-08-03 13:26:00','2025-08-03 12:26:46','standard',1),(58,'zaza','2025-08-03 21:15:00','2025-08-03 20:15:19','supermarche',0),(59,'papou','2025-08-03 21:20:00','2025-08-03 20:20:59','boutiquier',0),(60,'zaza','2025-08-04 00:05:00','2025-08-03 23:05:43','restaurant',0),(61,'chief','2025-08-04 00:08:00','2025-08-03 23:08:24','restaurant',0),(63,'Leto','2025-08-08 15:08:00','2025-08-08 14:08:39','standard',0),(64,'Leto','2025-08-08 15:14:00','2025-08-08 14:14:41','standard',0),(67,'TEST','2025-08-10 17:24:00','2025-08-10 16:26:30','standard',1),(68,'Pedri','2025-08-12 15:08:00','2025-08-12 14:09:33','standard',1);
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

-- Dump completed on 2025-08-19 17:00:07
