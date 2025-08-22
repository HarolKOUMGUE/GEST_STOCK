<?php
require_once '../model/db.php';

// Obtenir le mois et l'année courants
$moisCourant = date('Y-m');

// Total commandes du mois courant
$totalCommandes = $pdo->prepare("
    SELECT SUM(prix_total) FROM commandes
    WHERE DATE_FORMAT(date_commande, '%Y-%m') = ?
");
$totalCommandes->execute([$moisCourant]);
$totalCommandes = $totalCommandes->fetchColumn() ?: 0;

// Total ventes du mois courant
$totalVentes = $pdo->prepare("
    SELECT SUM(d.prix_total)
    FROM ventes v
    JOIN vente_details d ON v.id = d.vente_id
    WHERE DATE_FORMAT(v.date_vente, '%Y-%m') = ?
");
$totalVentes->execute([$moisCourant]);
$totalVentes = $totalVentes->fetchColumn() ?: 0;

// Profit du mois courant
$profit = $totalVentes - $totalCommandes;

// Revenu du jour (ventes du jour)
$revenuJour = $pdo->prepare("
    SELECT SUM(d.prix_total)
    FROM ventes v
    JOIN vente_details d ON v.id = d.vente_id
    WHERE DATE(v.date_vente) = CURDATE()
");
$revenuJour->execute();
$revenuJour = $revenuJour->fetchColumn() ?: 0;

// Ventes récentes du mois courant (8 dernières)
$ventesRecentes = $pdo->prepare("
    SELECT v.date_vente, v.client, p.nom AS produit, pf.nom AS parfum_nom, d.prix_total
    FROM ventes v
    JOIN vente_details d ON v.id = d.vente_id
    JOIN produits p ON d.produit_id = p.id
    LEFT JOIN parfums pf ON p.parfum_id = pf.id
    WHERE DATE_FORMAT(v.date_vente, '%Y-%m') = ?
    ORDER BY v.date_vente DESC, v.id DESC
    LIMIT 8
");
$ventesRecentes->execute([$moisCourant]);
$ventesRecentes = $ventesRecentes->fetchAll(PDO::FETCH_ASSOC);

// Top produits vendus du mois courant
$topProduits = $pdo->prepare("
    SELECT p.nom, pf.nom AS parfum_nom, SUM(d.prix_total) AS total
    FROM produits p
    LEFT JOIN parfums pf ON p.parfum_id = pf.id
    JOIN vente_details d ON d.produit_id = p.id
    JOIN ventes v ON v.id = d.vente_id
    WHERE DATE_FORMAT(v.date_vente, '%Y-%m') = ?
    GROUP BY d.produit_id
    ORDER BY total DESC
    LIMIT 8
");
$topProduits->execute([$moisCourant]);
$topProduits = $topProduits->fetchAll(PDO::FETCH_ASSOC);

// Statistiques par mois (inchangé)
$commandesParMois = $pdo->query("
    SELECT DATE_FORMAT(date_commande, '%Y-%m') AS mois, SUM(prix_total) AS total_commandes
    FROM commandes
    GROUP BY mois
    ORDER BY mois DESC
    LIMIT 12
")->fetchAll(PDO::FETCH_ASSOC);

$ventesParMois = $pdo->query("
    SELECT DATE_FORMAT(v.date_vente, '%Y-%m') AS mois, SUM(d.prix_total) AS total_ventes
    FROM ventes v
    JOIN vente_details d ON v.id = d.vente_id
    GROUP BY mois
    ORDER BY mois DESC
    LIMIT 12
")->fetchAll(PDO::FETCH_ASSOC);

$statsParMois = [];
foreach ($commandesParMois as $c) {
    $statsParMois[$c['mois']]['commandes'] = $c['total_commandes'];
}
foreach ($ventesParMois as $v) {
    $statsParMois[$v['mois']]['ventes'] = $v['total_ventes'];
}
foreach ($statsParMois as $mois => &$stat) {
    $stat['commandes'] = $stat['commandes'] ?? 0;
    $stat['ventes'] = $stat['ventes'] ?? 0;
    $stat['profit'] = $stat['ventes'] - $stat['commandes'];
    $stat['revenu'] = $stat['ventes']; // Ajout revenu = ventes du mois
}
unset($stat);
krsort($statsParMois);

// Total crédits en cours (non soldés)
$totalCredits = $pdo->query("
    SELECT 
      SUM(CASE WHEN type='credit' THEN montant ELSE 0 END) -
      SUM(CASE WHEN type='paiement' THEN montant ELSE 0 END) AS solde
    FROM credits
")->fetchColumn();
$totalCredits = $totalCredits ?: 0;

// Revenu par jour de la semaine en cours
$revenuSemaine = [];
$debutSemaine = date('Y-m-d', strtotime('monday this week'));
$finSemaine = date('Y-m-d', strtotime('sunday this week'));
$stmt = $pdo->prepare("
    SELECT 
        DAYNAME(v.date_vente) as jour,
        DATE(v.date_vente) as date_jour,
        SUM(d.prix_total) as revenu
    FROM ventes v
    JOIN vente_details d ON v.id = d.vente_id
    WHERE DATE(v.date_vente) BETWEEN ? AND ?
    GROUP BY date_jour
    ORDER BY date_jour ASC
");
$stmt->execute([$debutSemaine, $finSemaine]);
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $revenuSemaine[$row['date_jour']] = [
        'jour' => $row['jour'],
        'revenu' => $row['revenu']
    ];
}

// Liste des jours de la semaine (lundi à dimanche)
setlocale(LC_TIME, 'fr_FR.UTF-8', 'fr_FR', 'french', 'fr'); // Ajoutez plusieurs variantes ici
$joursSemaine = [];
for ($i = 0; $i < 7; $i++) {
    $date = date('Y-m-d', strtotime("$debutSemaine +$i day"));
    $joursSemaine[$date] = [
        'jour' => ucfirst(strftime('%A', strtotime($date))),
        'revenu' => isset($revenuSemaine[$date]) ? $revenuSemaine[$date]['revenu'] : 0
    ];
}
?>
