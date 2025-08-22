<?php
// filepath: c:\xampp\htdocs\GEST_STOCK\controller\export_stock.php
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=export_stock.csv');

// Ajoute le BOM UTF-8 pour Excel
echo "\xEF\xBB\xBF";

require_once '../model/db.php';

// En-têtes du tableau
$headers = [
    'Désignation', 'Code article', 'Stock min', 'Stock initial', 'Entrée', 'Sortie',
    'Alerte Stock', 'Stock Final', 'P.U', 'Montant du stock', 'Valeur du Stock'
];

$output = fopen('php://output', 'w');
fputcsv($output, $headers, ';');

// Récupère les produits et leur stock avec le parfum
$sql = "SELECT 
    p.id AS code_article,
    CONCAT(p.nom, IFNULL(CONCAT('-', pf.nom), '')) AS designation,
    p.seuil_alerte AS stock_min,
    p.prix_unitaire AS pu
FROM produits p
LEFT JOIN parfums pf ON p.parfum_id = pf.id
WHERE p.is_deleted = 0
ORDER BY p.nom";
$produits = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

foreach ($produits as $prod) {
    $id = $prod['code_article'];

    // Stock final = stock actuel (dans la table produits)
    $stock_final = $pdo->query("SELECT quantite FROM produits WHERE id = $id")->fetchColumn();
    $stock_final = $stock_final !== false ? (int)$stock_final : 0;

    // Entrées et sorties cumulées
    $entree = $pdo->query("SELECT SUM(quantite) FROM mouvements_stock WHERE produit_id=$id AND type='entree'")->fetchColumn();
    $sortie = $pdo->query("SELECT SUM(quantite) FROM mouvements_stock WHERE produit_id=$id AND type='sortie'")->fetchColumn();
    $entree = $entree ?: 0;
    $sortie = $sortie ?: 0;

    // Stock initial reconstitué
    $stock_initial = $stock_final - $entree + $sortie;

    // Alerte Stock
    $alerte = ($stock_final <= $prod['stock_min']) ? 'Oui' : 'Non';

    // Montant du stock = stock final * prix unitaire
    $montant_stock = $stock_final * $prod['pu'];

    // Valeur du stock (identique ici)
    $valeur_stock = $montant_stock;

    fputcsv($output, [
        $prod['designation'],
        $prod['code_article'],
        $prod['stock_min'],
        $stock_initial,
        $entree,
        $sortie,
        $alerte,
        $stock_final,
        number_format($prod['pu'], 2, ',', ' ') . ' ',
        number_format($montant_stock, 2, ',', ' ') . ' ',
        number_format($valeur_stock, 2, ',', ' ') . ' '
    ], ';');
}
fclose($output);
exit;
?>