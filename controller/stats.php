<?php
header('Content-Type: application/json');
require_once 'config.php'; // Assure-toi que $pdo est bien défini

$type = $_GET['type'] ?? '';

switch ($type) {
    case 'ventes_mois':
        $stmt = $pdo->query("SELECT DATE_FORMAT(date_vente, '%b %Y') mois, SUM(prix_total) total
                             FROM ventes GROUP BY mois ORDER BY date_vente");
        $labels = [];
        $values = [];
        foreach ($stmt as $row) {
            $labels[] = $row['mois'];
            $values[] = (float)$row['total'];
        }
        echo json_encode(['labels' => $labels, 'values' => $values]);
        break;

    case 'stock_critique':
        $stmt = $pdo->query("SELECT nom, quantite FROM produits WHERE quantite < seuil_critique");
        $labels = [];
        $values = [];
        foreach ($stmt as $row) {
            $labels[] = $row['nom'];
            $values[] = (int)$row['quantite'];
        }
        echo json_encode(['labels' => $labels, 'values' => $values]);
        break;

    case 'approvisionnement':
        $stmt = $pdo->query("SELECT DATE_FORMAT(date_achat, '%b %Y') mois, SUM(quantite) total
                             FROM achats GROUP BY mois ORDER BY date_achat");
        $labels = [];
        $values = [];
        foreach ($stmt as $row) {
            $labels[] = $row['mois'];
            $values[] = (int)$row['total'];
        }
        echo json_encode(['labels' => $labels, 'values' => $values]);
        break;

    default:
        echo json_encode(['labels' => [], 'values' => []]);
}