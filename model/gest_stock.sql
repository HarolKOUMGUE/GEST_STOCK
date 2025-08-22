-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 01 août 2025 à 13:34
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gest_stock`
--

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `nom`) VALUES
(1, 'Jus'),
(5, 'jhgtf'),
(6, 'sachets'),
(7, 'bouteille'),
(8, 'hgf');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id` int(11) NOT NULL,
  `produit` varchar(200) NOT NULL,
  `fournisseur_id` int(11) DEFAULT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(12,2) NOT NULL,
  `prix_total` decimal(12,2) NOT NULL,
  `date_commande` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id`, `produit`, `fournisseur_id`, `quantite`, `prix_unitaire`, `prix_total`, `date_commande`, `created_at`) VALUES
(5, 'baobab', 1, 10, 1000.00, 10000.00, '2025-07-21', '2025-07-21 10:02:13');

-- --------------------------------------------------------

--
-- Structure de la table `configurations`
--

CREATE TABLE `configurations` (
  `id` int(11) NOT NULL DEFAULT 1,
  `devise` varchar(10) DEFAULT 'F',
  `format_date` varchar(20) DEFAULT 'd/m/Y',
  `format_heure` varchar(20) DEFAULT 'H:i'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `configurations`
--

INSERT INTO `configurations` (`id`, `devise`, `format_date`, `format_heure`) VALUES
(1, 'F', 'd/m/Y', 'H:i');

-- --------------------------------------------------------

--
-- Structure de la table `credits`
--

CREATE TABLE `credits` (
  `id` int(11) NOT NULL,
  `client` varchar(100) NOT NULL,
  `vente_id` int(11) DEFAULT NULL,
  `montant` decimal(12,2) NOT NULL,
  `type` enum('credit','paiement') NOT NULL,
  `date_operation` datetime NOT NULL DEFAULT current_timestamp(),
  `commentaire` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `credits`
--

INSERT INTO `credits` (`id`, `client`, `vente_id`, `montant`, `type`, `date_operation`, `commentaire`) VALUES
(1, 'junior', 33, 500.00, 'credit', '2025-07-22 09:08:04', 'Vente à crédit'),
(2, 'junior', NULL, 200.00, 'paiement', '2025-07-22 09:09:01', 'avance'),
(3, 'junior', NULL, 300.00, 'paiement', '2025-07-22 09:10:41', 'avance'),
(4, 'papou', 35, 1000.00, 'credit', '2025-07-22 10:29:54', 'Vente à crédit'),
(5, 'papou', NULL, 300.00, 'paiement', '2025-07-22 10:30:54', 'avance'),
(7, 'papou', NULL, 100.00, 'paiement', '2025-07-22 12:44:27', ''),
(10, 'Gerrard', 43, 5000.00, 'credit', '2025-07-29 15:45:27', 'Vente à crédit (modifiée)'),
(11, 'papou', 45, 25000.00, 'credit', '2025-07-29 16:03:42', 'Vente à crédit (ajoutée)'),
(12, 'Gerrard', 46, 3000.00, 'credit', '2025-07-29 17:15:52', 'Vente à crédit (ajoutée)'),
(13, 'chief', 48, 500.00, 'credit', '2025-07-31 00:12:43', 'Vente à crédit (modifiée)'),
(15, 'harol', 51, 1000.00, 'credit', '2025-07-31 00:31:22', 'Vente à crédit (ajoutée)');

-- --------------------------------------------------------

--
-- Structure de la table `factures`
--

CREATE TABLE `factures` (
  `id` int(11) NOT NULL,
  `numero` varchar(50) NOT NULL,
  `client` varchar(100) NOT NULL,
  `montant` decimal(12,2) NOT NULL,
  `date_facture` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `fournisseurs`
--

CREATE TABLE `fournisseurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `contact` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `fournisseurs`
--

INSERT INTO `fournisseurs` (`id`, `nom`, `contact`) VALUES
(1, 'Afribio', '658412532'),
(4, 'camerdis', '678212545'),
(5, 'camerdis', '678212545'),
(6, 'camerjus', '69547584'),
(8, 'juscam', '69547584'),
(9, 'seljus', '68575456'),
(10, 'youjus', '699998877'),
(12, 'bhfcr', '7498484894');

-- --------------------------------------------------------

--
-- Structure de la table `historique_erreurs`
--

CREATE TABLE `historique_erreurs` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `utilisateur_nom` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `date_heure` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `historique_erreurs`
--

INSERT INTO `historique_erreurs` (`id`, `utilisateur_id`, `utilisateur_nom`, `message`, `date_heure`) VALUES
(1, 3, 'harol', 'Échec de la connexion pour l\'utilisateur : nono', '2025-08-01 10:21:54'),
(2, 2, 'nono', 'Échec de la connexion pour l\'utilisateur : junior', '2025-08-01 10:23:27');

-- --------------------------------------------------------

--
-- Structure de la table `historique_operations`
--

CREATE TABLE `historique_operations` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `utilisateur_nom` varchar(100) NOT NULL DEFAULT 'Inconnu',
  `page` varchar(100) NOT NULL DEFAULT 'Inconnue',
  `operation` varchar(255) NOT NULL DEFAULT 'Inconnue',
  `date_heure` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `historique_operations`
--

INSERT INTO `historique_operations` (`id`, `utilisateur_id`, `utilisateur_nom`, `page`, `operation`, `date_heure`) VALUES
(2736, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 13:45:26'),
(2737, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 13:46:24'),
(2738, 2, 'nono', 'users.php', 'Ajout', '2025-07-31 13:47:38'),
(2739, 2, 'nono', 'users.php', 'Suppression', '2025-07-31 13:48:40'),
(2740, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 14:02:55'),
(2741, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 14:08:45'),
(2742, 2, 'nono', 'users.php', 'Ajout', '2025-07-31 14:09:45'),
(2743, 2, 'nono', 'users.php', 'Modification', '2025-07-31 14:10:48'),
(2744, 2, 'nono', 'users.php', 'Suppression', '2025-07-31 14:11:41'),
(2745, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 14:13:05'),
(2746, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 14:52:43'),
(2747, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 14:59:20'),
(2748, 2, 'nono', 'users.php', 'Modification', '2025-07-31 15:00:48'),
(2749, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 15:17:20'),
(2750, 2, 'nono', 'users.php', 'Modification', '2025-07-31 15:19:31'),
(2751, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 15:20:19'),
(2752, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 15:26:50'),
(2753, 2, 'nono', 'connexion.php', 'Connexion', '2025-07-31 15:28:31'),
(2754, 3, 'harol', 'connexion.php', 'Connexion', '2025-08-01 10:21:28'),
(2755, 2, 'nono', 'connexion.php', 'Connexion', '2025-08-01 10:22:11'),
(2756, 2, 'nono', 'connexion.php', 'Connexion', '2025-08-01 10:23:07'),
(2757, 6, 'junior', 'connexion.php', 'Connexion', '2025-08-01 10:23:33'),
(2758, 2, 'nono', 'connexion.php', 'Connexion', '2025-08-01 10:23:47'),
(2759, 2, 'nono', 'connexion.php', 'Connexion', '2025-08-01 10:26:18'),
(2760, 2, 'nono', 'connexion.php', 'Connexion', '2025-08-01 10:37:17'),
(2761, 2, 'nono', 'connexion.php', 'Connexion', '2025-08-01 11:09:10'),
(2762, 2, 'nono', 'connexion.php', 'Connexion', '2025-08-01 11:12:24'),
(2763, 2, 'nono', 'connexion.php', 'Connexion', '2025-08-01 11:52:24'),
(2764, 2, 'nono', 'connexion.php', 'Connexion', '2025-08-01 12:09:48');

-- --------------------------------------------------------

--
-- Structure de la table `inventaire`
--

CREATE TABLE `inventaire` (
  `id` int(11) NOT NULL,
  `date_inventaire` date NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `commentaire` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inventaire`
--

INSERT INTO `inventaire` (`id`, `date_inventaire`, `utilisateur_id`, `commentaire`, `created_at`) VALUES
(16, '2025-07-31', 2, '', '2025-07-31 01:12:26'),
(17, '2025-07-31', 2, '', '2025-07-31 01:13:45'),
(18, '2025-08-01', 2, '', '2025-08-01 11:32:45');

-- --------------------------------------------------------

--
-- Structure de la table `inventaire_details`
--

CREATE TABLE `inventaire_details` (
  `id` int(11) NOT NULL,
  `inventaire_id` int(11) DEFAULT NULL,
  `produit_id` int(11) DEFAULT NULL,
  `quantite_theorique` int(11) DEFAULT NULL,
  `quantite_physique` int(11) DEFAULT NULL,
  `ecart` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inventaire_details`
--

INSERT INTO `inventaire_details` (`id`, `inventaire_id`, `produit_id`, `quantite_theorique`, `quantite_physique`, `ecart`) VALUES
(73, 16, 31, 200, 200, 0),
(74, 16, 24, 365, 365, 0),
(75, 16, 25, 265, 265, 0),
(76, 16, 27, 45, 30, -15),
(77, 16, 28, 210, 210, 0),
(78, 17, 31, 200, 200, 0),
(79, 17, 24, 365, 365, 0),
(80, 17, 25, 265, 265, 0),
(81, 17, 27, 30, 30, 0),
(82, 17, 28, 210, 210, 0),
(83, 18, 31, 200, 200, 0),
(84, 18, 24, 365, 365, 0),
(85, 18, 25, 265, 265, 0),
(86, 18, 27, 30, 30, 0),
(87, 18, 28, 210, 210, 0);

-- --------------------------------------------------------

--
-- Structure de la table `lots`
--

CREATE TABLE `lots` (
  `id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `date_production` date DEFAULT NULL,
  `date_expiration` date DEFAULT NULL,
  `emplacement` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `lots`
--

INSERT INTO `lots` (`id`, `produit_id`, `quantite`, `date_production`, `date_expiration`, `emplacement`) VALUES
(10, 25, 80, '2025-07-27', '2026-01-23', ''),
(20, 31, 50, '2025-07-29', '2025-08-10', ''),
(21, 31, 50, '2025-07-29', '2025-08-17', ''),
(22, 31, 100, '2025-07-29', '2025-08-01', ''),
(23, 24, 315, '2025-07-25', '2025-07-31', ''),
(26, 27, 30, '2025-07-30', '2025-08-30', ''),
(28, 24, 50, '2025-07-30', '2025-08-16', ''),
(29, 28, 210, '2025-07-30', '2025-07-30', 'entrepot1 '),
(32, 25, 160, '2025-07-30', '2025-09-07', ''),
(33, 25, 10, '2025-07-31', '2025-08-23', ''),
(36, 27, 0, '2025-07-30', '2025-08-22', ''),
(38, 25, 0, '2025-08-30', '2025-10-25', ''),
(39, 25, 15, '2025-08-01', '2025-08-23', '');

-- --------------------------------------------------------

--
-- Structure de la table `mouvements_stock`
--

CREATE TABLE `mouvements_stock` (
  `id` int(11) NOT NULL,
  `produit_id` int(11) DEFAULT NULL,
  `type` enum('entree','sortie') NOT NULL,
  `quantite` int(11) NOT NULL,
  `date_mouvement` date NOT NULL,
  `commentaire` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `mouvements_stock`
--

INSERT INTO `mouvements_stock` (`id`, `produit_id`, `type`, `quantite`, `date_mouvement`, `commentaire`, `created_at`) VALUES
(25, 25, 'sortie', 20, '2025-07-22', 'sortie', '2025-07-22 19:02:53'),
(26, 24, 'sortie', 50, '2025-07-23', '', '2025-07-23 06:04:01'),
(27, 24, 'entree', 50, '2025-07-23', 'entree', '2025-07-23 06:06:22'),
(28, 24, 'sortie', 100, '2025-07-23', '', '2025-07-23 06:22:20'),
(29, 24, 'entree', 20, '2025-07-25', '', '2025-07-25 21:55:27'),
(30, 25, 'entree', 20, '2025-07-25', '', '2025-07-25 21:57:43'),
(31, 25, 'entree', 20, '2025-07-25', '', '2025-07-25 22:55:37'),
(32, 24, 'entree', 10, '2025-07-26', '', '2025-07-25 23:52:29'),
(33, 24, 'sortie', 99, '2025-07-26', '', '2025-07-26 00:00:07'),
(34, 24, 'sortie', 99, '2025-07-26', '', '2025-07-27 12:35:03'),
(35, 24, 'sortie', 90, '2025-07-26', '', '2025-07-27 12:35:48'),
(36, 24, 'entree', 100, '2025-07-27', '', '2025-07-27 13:18:25'),
(37, 24, 'entree', 80, '2025-07-27', '', '2025-07-27 13:48:07'),
(38, 24, 'entree', 10, '2025-07-30', '', '2025-07-30 00:02:14'),
(39, 24, 'entree', 10, '2025-07-30', '', '2025-07-30 00:03:21'),
(40, 28, 'entree', 10, '2025-07-30', '', '2025-07-30 00:22:56'),
(41, 27, 'entree', 10, '2025-07-30', '', '2025-07-30 00:35:07'),
(42, 27, 'sortie', 40, '2025-07-30', '', '2025-07-30 00:37:59'),
(43, 27, 'sortie', 10, '2025-07-30', '', '2025-07-30 01:00:08'),
(44, 27, 'sortie', 45, '2025-07-30', '', '2025-07-30 01:12:11'),
(45, 27, 'sortie', 20, '2025-07-30', '', '2025-07-30 09:55:00'),
(46, 27, 'sortie', 5, '2025-07-30', '', '2025-07-30 09:59:28'),
(48, 27, 'sortie', 10, '2025-07-30', '', '2025-07-30 10:53:40'),
(49, 25, 'sortie', 50, '2025-07-30', '', '2025-07-30 18:02:47'),
(50, 25, 'sortie', 50, '2025-07-30', '', '2025-07-30 18:04:33'),
(51, 25, 'sortie', 50, '2025-07-30', '', '2025-07-30 18:19:35'),
(52, 25, 'sortie', 30, '2025-07-30', '', '2025-07-30 18:29:27'),
(54, 25, 'sortie', 10, '2025-07-30', '', '2025-07-30 18:38:02'),
(55, 25, 'sortie', 20, '2025-07-30', '', '2025-07-30 18:58:03'),
(56, 25, 'sortie', 20, '2025-07-30', '', '2025-07-30 19:02:24'),
(57, 24, 'sortie', 5, '2025-08-10', '', '2025-07-30 19:46:51'),
(58, 25, 'entree', 10, '2025-07-30', '', '2025-07-30 19:51:23'),
(59, 27, 'entree', 20, '2025-07-30', '', '2025-07-30 20:10:49'),
(60, 27, 'entree', 10, '2025-07-30', '', '2025-07-30 20:13:02'),
(62, 25, 'entree', 15, '2025-07-30', '', '2025-07-30 21:03:38');

-- --------------------------------------------------------

--
-- Structure de la table `mouvement_lots`
--

CREATE TABLE `mouvement_lots` (
  `id` int(11) NOT NULL,
  `mouvement_id` int(11) NOT NULL,
  `lot_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `mouvement_lots`
--

INSERT INTO `mouvement_lots` (`id`, `mouvement_id`, `lot_id`, `quantite`) VALUES
(8, 51, 10, 10),
(9, 51, 32, 40),
(11, 52, 10, 30),
(15, 54, 32, 10),
(16, 55, 32, 30),
(17, 55, 32, 20),
(18, 56, 32, 30),
(19, 56, 10, 10),
(20, 56, 32, 20),
(21, 56, 32, 20),
(22, 56, 32, 20),
(31, 56, 32, 20),
(35, 57, 23, 5);

-- --------------------------------------------------------

--
-- Structure de la table `parfums`
--

CREATE TABLE `parfums` (
  `id` int(11) NOT NULL,
  `nom` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `parfums`
--

INSERT INTO `parfums` (`id`, `nom`) VALUES
(5, 'ananas'),
(6, 'baobab');

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id` int(11) NOT NULL,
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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `nom`, `parfum_id`, `prix_unitaire`, `quantite`, `prix_total`, `categorie_id`, `date_production`, `date_expiration`, `seuil_alerte`, `emplacement`, `created_at`) VALUES
(24, 'NOOKYS', 6, 500.00, 365, 0, 7, NULL, NULL, 0, '', '2025-07-22 16:55:34'),
(25, 'TARNEC', 5, 300.00, 265, 75000, 1, NULL, NULL, 15, 'entrepot1 ', '2025-07-22 19:00:31'),
(27, 'TEOKYS', 6, 100.00, 30, 0, 7, NULL, NULL, 0, '', '2025-07-28 23:24:58'),
(28, 'TOP', 5, 600.00, 210, 0, 7, NULL, NULL, 10, '', '2025-07-29 17:16:52'),
(31, 'Neonec', 5, 500.00, 200, 0, 7, NULL, NULL, 10, '', '2025-07-29 19:13:12');

-- --------------------------------------------------------

--
-- Structure de la table `stocks`
--

CREATE TABLE `stocks` (
  `id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `categorie_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 0,
  `seuil_alerte` int(11) DEFAULT 0,
  `emplacement` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stocks`
--

INSERT INTO `stocks` (`id`, `produit_id`, `categorie_id`, `quantite`, `seuil_alerte`, `emplacement`, `created_at`) VALUES
(21, 24, 1, 365, 15, 'entrepot1 ', '2025-07-22 16:55:34'),
(22, 25, 1, 265, 15, 'entrepot1 ', '2025-07-22 19:00:31'),
(25, 27, 7, 65, 10, 'frigo1', '2025-07-28 23:24:58'),
(26, 28, 7, 210, 10, '', '2025-07-29 17:16:52'),
(29, 31, 7, 200, 10, 'entrepot1 ', '2025-07-29 19:13:12');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','utilisateur','commercial','gestionnaire_stock','magasinier') NOT NULL DEFAULT 'utilisateur',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(2, 'nono', 'harolkoumgue200@outlook.com', '$2y$10$mhUCzJHiyZRg3WOAeiywSeibsbVlEhgzpowFNpPcS1n90tcWOa3C.', 'admin', '2025-07-03 15:52:31'),
(3, 'harol', 'harolkoumgue200@gmail.com', '$2y$10$x1Cu0J3PRQqb0hEHN2LS5OfGJwaIBmUhmSEA7qTMcSrT3Pu2V/UYS', 'gestionnaire_stock', '2025-07-03 16:30:51'),
(4, 'curtis', 'pereiraharolinho@gmail.com', '$2y$10$PoBT9uW6VJxDyvgrb/H6gu8erBOa81l6N6A8irezOPr8OaYgM5jai', 'magasinier', '2025-07-12 20:14:09'),
(6, 'junior', 'harolkoumgue@gmail.com', '$2y$10$8f0Ll7S6rOO22xqJsWwNNeodCX4EToYrBjJdJEYz2lxRieX6L4OtK', 'commercial', '2025-07-24 15:18:44'),
(7, 'yamal', 'kevindurant88@gmail.com', '$2y$10$wztZXdCFNzIJYD2sYqF4KOFVl6G7RTx6rMDAgKtwpWFHLsFU9yjXy', 'commercial', '2025-07-31 10:55:33');

-- --------------------------------------------------------

--
-- Structure de la table `ventes`
--

CREATE TABLE `ventes` (
  `id` int(11) NOT NULL,
  `client` varchar(100) DEFAULT NULL,
  `date_vente` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `categorie_client` varchar(30) DEFAULT 'standard',
  `vente_credit` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ventes`
--

INSERT INTO `ventes` (`id`, `client`, `date_vente`, `created_at`, `categorie_client`, `vente_credit`) VALUES
(36, 'Gerrard', '2025-07-23 07:01:00', '2025-07-23 06:01:26', 'standard', 0),
(37, 'jr', '2025-07-27 13:15:00', '2025-07-27 12:15:17', 'boutiquier', 0),
(38, 'zaza', '2025-07-27 13:16:00', '2025-07-27 12:16:34', 'standard', 0),
(39, 'zaza', '2025-07-27 13:31:00', '2025-07-27 12:31:52', 'boutiquier', 0),
(40, 'zaza', '2025-07-27 13:33:00', '2025-07-27 12:33:34', 'restaurant', 0),
(41, 'zaza', '2025-07-30 12:45:00', '2025-07-28 11:46:10', 'standard', 0),
(42, 'dada', '2025-07-28 12:50:00', '2025-07-28 11:50:44', 'standard', 0),
(43, 'Gerrard', '2025-07-29 15:44:00', '2025-07-29 14:44:49', 'standard', 1),
(44, 'junior', '2025-07-29 15:45:00', '2025-07-29 14:46:12', 'boutiquier', 0),
(45, 'papou', '2025-07-29 16:03:00', '2025-07-29 15:03:42', 'standard', 1),
(46, 'Gerrard', '2025-07-29 17:15:00', '2025-07-29 16:15:52', 'standard', 1),
(48, 'chief', '2025-07-30 23:15:00', '2025-07-30 22:16:10', 'boutiquier', 1),
(49, 'dada', '2025-07-30 23:38:00', '2025-07-30 22:38:49', 'standard', 0),
(51, 'harol', '2025-07-31 00:31:00', '2025-07-30 23:31:22', 'standard', 1);

-- --------------------------------------------------------

--
-- Structure de la table `vente_details`
--

CREATE TABLE `vente_details` (
  `id` int(11) NOT NULL,
  `vente_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `remise` int(11) NOT NULL,
  `prix_total` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vente_details`
--

INSERT INTO `vente_details` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `remise`, `prix_total`) VALUES
(52, 36, 25, 10, 300.00, 0, 3000.00),
(53, 37, 24, 1, 500.00, 0, 500.00),
(54, 38, 25, 4, 300.00, 0, 1200.00),
(60, 41, 24, 1, 500.00, 0, 500.00),
(61, 42, 25, 1, 300.00, 0, 300.00),
(62, 39, 25, 15, 300.00, 0, 4500.00),
(64, 40, 24, 20, 500.00, 0, 10000.00),
(66, 43, 24, 10, 500.00, 0, 5000.00),
(67, 44, 25, 1, 300.00, 0, 300.00),
(68, 45, 24, 50, 500.00, 0, 25000.00),
(69, 46, 25, 10, 300.00, 0, 3000.00),
(79, 49, 27, 15, 100.00, 0, 1500.00),
(83, 48, 27, 5, 100.00, 0, 500.00),
(85, 51, 27, 10, 100.00, 0, 1000.00);

-- --------------------------------------------------------

--
-- Structure de la table `vente_lots`
--

CREATE TABLE `vente_lots` (
  `id` int(11) NOT NULL,
  `vente_id` int(11) NOT NULL,
  `lot_id` int(11) NOT NULL,
  `quantite` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vente_lots`
--

INSERT INTO `vente_lots` (`id`, `vente_id`, `lot_id`, `quantite`) VALUES
(5, 49, 36, 15.00),
(11, 48, 36, 5.00),
(14, 51, 36, 10.00);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fournisseur_id` (`fournisseur_id`);

--
-- Index pour la table `configurations`
--
ALTER TABLE `configurations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `credits`
--
ALTER TABLE `credits`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `factures`
--
ALTER TABLE `factures`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `fournisseurs`
--
ALTER TABLE `fournisseurs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `historique_erreurs`
--
ALTER TABLE `historique_erreurs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `historique_operations`
--
ALTER TABLE `historique_operations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `inventaire`
--
ALTER TABLE `inventaire`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `inventaire_details`
--
ALTER TABLE `inventaire_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inventaire_id` (`inventaire_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `lots`
--
ALTER TABLE `lots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_lot_produit` (`produit_id`);

--
-- Index pour la table `mouvements_stock`
--
ALTER TABLE `mouvements_stock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `mouvement_lots`
--
ALTER TABLE `mouvement_lots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mouvement_id` (`mouvement_id`),
  ADD KEY `lot_id` (`lot_id`);

--
-- Index pour la table `parfums`
--
ALTER TABLE `parfums`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categorie_id` (`categorie_id`),
  ADD KEY `parfum_id` (`parfum_id`);

--
-- Index pour la table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produit_id` (`produit_id`),
  ADD KEY `categorie_id` (`categorie_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `ventes`
--
ALTER TABLE `ventes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `vente_details`
--
ALTER TABLE `vente_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vente_id` (`vente_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `vente_lots`
--
ALTER TABLE `vente_lots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vente_id` (`vente_id`),
  ADD KEY `lot_id` (`lot_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `credits`
--
ALTER TABLE `credits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `factures`
--
ALTER TABLE `factures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `fournisseurs`
--
ALTER TABLE `fournisseurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `historique_erreurs`
--
ALTER TABLE `historique_erreurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `historique_operations`
--
ALTER TABLE `historique_operations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2765;

--
-- AUTO_INCREMENT pour la table `inventaire`
--
ALTER TABLE `inventaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `inventaire_details`
--
ALTER TABLE `inventaire_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT pour la table `lots`
--
ALTER TABLE `lots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT pour la table `mouvements_stock`
--
ALTER TABLE `mouvements_stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT pour la table `mouvement_lots`
--
ALTER TABLE `mouvement_lots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT pour la table `parfums`
--
ALTER TABLE `parfums`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT pour la table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `ventes`
--
ALTER TABLE `ventes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT pour la table `vente_details`
--
ALTER TABLE `vente_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT pour la table `vente_lots`
--
ALTER TABLE `vente_lots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`fournisseur_id`) REFERENCES `fournisseurs` (`id`);

--
-- Contraintes pour la table `inventaire_details`
--
ALTER TABLE `inventaire_details`
  ADD CONSTRAINT `inventaire_details_ibfk_1` FOREIGN KEY (`inventaire_id`) REFERENCES `inventaire` (`id`),
  ADD CONSTRAINT `inventaire_details_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`);

--
-- Contraintes pour la table `lots`
--
ALTER TABLE `lots`
  ADD CONSTRAINT `fk_lot_produit` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`);

--
-- Contraintes pour la table `mouvements_stock`
--
ALTER TABLE `mouvements_stock`
  ADD CONSTRAINT `mouvements_stock_ibfk_1` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`);

--
-- Contraintes pour la table `mouvement_lots`
--
ALTER TABLE `mouvement_lots`
  ADD CONSTRAINT `mouvement_lots_ibfk_1` FOREIGN KEY (`mouvement_id`) REFERENCES `mouvements_stock` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mouvement_lots_ibfk_2` FOREIGN KEY (`lot_id`) REFERENCES `lots` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `produits`
--
ALTER TABLE `produits`
  ADD CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `produits_ibfk_2` FOREIGN KEY (`parfum_id`) REFERENCES `parfums` (`id`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `stocks`
--
ALTER TABLE `stocks`
  ADD CONSTRAINT `stocks_ibfk_1` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  ADD CONSTRAINT `stocks_ibfk_2` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`);

--
-- Contraintes pour la table `vente_details`
--
ALTER TABLE `vente_details`
  ADD CONSTRAINT `vente_details_ibfk_1` FOREIGN KEY (`vente_id`) REFERENCES `ventes` (`id`),
  ADD CONSTRAINT `vente_details_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`);

--
-- Contraintes pour la table `vente_lots`
--
ALTER TABLE `vente_lots`
  ADD CONSTRAINT `vente_lots_ibfk_1` FOREIGN KEY (`vente_id`) REFERENCES `ventes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vente_lots_ibfk_2` FOREIGN KEY (`lot_id`) REFERENCES `lots` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
