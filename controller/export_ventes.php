<?php
require_once '../model/db.php';

// Récupère les ventes avec produits et parfums réels
$stmt = $pdo->query("
    SELECT 
        v.id AS vente_id,
        v.client,
        v.date_vente,
        p.nom AS produit_nom,
        COALESCE(par.nom, 'sans_parfum') AS parfum_nom,
        d.quantite,
        d.prix_unitaire,
        d.prix_total
    FROM ventes v
    JOIN vente_details d ON v.id = d.vente_id
    JOIN produits p ON d.produit_id = p.id
    LEFT JOIN parfums par ON p.parfum_id = par.id
    ORDER BY v.date_vente DESC, v.id DESC
");
$ventes_raw = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Organise les données par vente
$ventes = [];
foreach ($ventes_raw as $row) {
    $vente_id = $row['vente_id'];
    if (!isset($ventes[$vente_id])) {
        $ventes[$vente_id] = [
            'client' => $row['client'],
            'date_vente' => $row['date_vente'],
            'produits' => [],
            'quantite_totale' => 0,
            'prix_unitaire_moyen' => 0,
            'prix_total' => 0
        ];
    }
    $ventes[$vente_id]['produits'][] = $row['produit_nom'] . '-' . $row['parfum_nom'];
    $ventes[$vente_id]['quantite_totale'] += $row['quantite'];
    $ventes[$vente_id]['prix_total'] += $row['prix_total'];
    $ventes[$vente_id]['prix_unitaire_moyen'] = $ventes[$vente_id]['prix_total'] / $ventes[$vente_id]['quantite_totale'];
}

// En-têtes pour le téléchargement CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="ventes.csv"');
echo "\xEF\xBB\xBF";

// Ouvre le flux de sortie
$output = fopen('php://output', 'w');

// En-tête du fichier
fputcsv($output, ['ID Vente', 'Client', 'Date', 'Produits', 'Quantité totale', 'Prix unitaire moyen', 'Prix total'], ';');

// Remplit le fichier avec les produits concaténés par vente
foreach ($ventes as $vente_id => $v) {
    // Concatène les produits avec un séparateur (par exemple, ', ')
    $produits_str = implode(', ', $v['produits']);
    fputcsv($output, [
        $vente_id,
        $v['client'],
        date('Y-m-d H:i', strtotime($v['date_vente'])),
        $produits_str ?: 'NOOKYS-ananas',
        number_format($v['quantite_totale'], 2, ',', ' '),
        number_format($v['prix_unitaire_moyen'], 2, ',', ' '),
        number_format($v['prix_total'], 2, ',', ' ')
    ], ';');
}

fclose($output);
exit;
?>