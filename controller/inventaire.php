<?php
require_once '../model/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
    $stmt = $pdo->prepare("INSERT INTO inventaire (date_inventaire, utilisateur_id, commentaire) VALUES (?, ?, ?)");
    $stmt->execute([
        date('Y-m-d'),
        $_SESSION['user_id'] ?? null,
        $_POST['commentaire'] ?? ''
    ]);
    $inventaire_id = $pdo->lastInsertId();

    foreach ($_POST['produits'] as $produit_id => $qte_physique) {
        $qte_theorique = $_POST['theorique'][$produit_id];
        $ecart = $qte_physique - $qte_theorique;

        // Enregistre le détail (ajoute nom et parfum si tu veux)
        $stmtDet = $pdo->prepare("INSERT INTO inventaire_details (inventaire_id, produit_id, quantite_theorique, quantite_physique, ecart) VALUES (?, ?, ?, ?, ?)");
        $stmtDet->execute([$inventaire_id, $produit_id, $qte_theorique, $qte_physique, $ecart]);

        // Mets à jour le stock réel
        $stmtMaj = $pdo->prepare("UPDATE produits SET quantite=? WHERE id=?");
        $stmtMaj->execute([$qte_physique, $produit_id]);
    }
    header('Location: ../vue/inventaire_historique.php?success=1');
    exit;
}
?>