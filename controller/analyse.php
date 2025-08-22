<?php
require_once '../model/db.php';

// Valeur totale du stock
$valeurStock = $pdo->query("
    SELECT SUM(p.prix_unitaire * s.quantite) AS total
    FROM stocks s
    JOIN produits p ON s.produit_id = p.id
")->fetchColumn();

// Top 5 produits vendus
$topVentes = $pdo->query("
    SELECT p.nom, pf.nom AS parfum_nom, SUM(d.quantite) as total_vendu
    FROM vente_details d
    JOIN produits p ON d.produit_id = p.id
    LEFT JOIN parfums pf ON p.parfum_id = pf.id
    GROUP BY d.produit_id
    ORDER BY total_vendu DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Evolution du stock (entrées/sorties par mois)
$evolution = $pdo->query("
    SELECT DATE_FORMAT(date_mouvement, '%Y-%m') as mois, 
           SUM(CASE WHEN type='entree' THEN quantite ELSE 0 END) as entrees,
           SUM(CASE WHEN type='sortie' THEN quantite ELSE 0 END) as sorties
    FROM mouvements_stock
    GROUP BY mois
    ORDER BY mois
")->fetchAll(PDO::FETCH_ASSOC);

// Alertes stock bas
$alertes = $pdo->query("
    SELECT p.nom, pf.nom AS parfum_nom, s.quantite, s.seuil_alerte
    FROM stocks s
    JOIN produits p ON s.produit_id = p.id
    LEFT JOIN parfums pf ON p.parfum_id = pf.id
    WHERE s.quantite <= s.seuil_alerte
")->fetchAll(PDO::FETCH_ASSOC);

// Statistiques par catégorie de client
$statsCategories = $pdo->query("
    SELECT v.categorie_client,
           COUNT(DISTINCT v.id) AS nb_ventes,
           SUM(d.prix_total) AS total_ventes 
    FROM ventes v
    LEFT JOIN vente_details d ON v.id = d.vente_id
    GROUP BY v.categorie_client
")->fetchAll(PDO::FETCH_ASSOC);

// Liste des produits avec leur parfum (si applicable)
$produitsParfum = $pdo->query("
    SELECT p.nom, pf.nom AS parfum_nom
    FROM produits p
    LEFT JOIN parfums pf ON p.parfum_id = pf.id
")->fetchAll(PDO::FETCH_ASSOC);

// Total crédits en cours (non soldés)
$totalCredits = $pdo->query("
    SELECT 
      SUM(CASE WHEN type='credit' THEN montant ELSE 0 END) -
      SUM(CASE WHEN type='paiement' THEN montant ELSE 0 END) AS solde
    FROM credits
")->fetchColumn();
$totalCredits = $totalCredits ?: 0;
?>