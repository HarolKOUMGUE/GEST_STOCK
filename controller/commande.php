<?php
require_once '../model/db.php';
require_once 'log.php';

// Ajouter une commande
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $stmt = $pdo->prepare("INSERT INTO commandes (fournisseur_id, produit, quantite, prix_unitaire, prix_total, date_commande) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['fournisseur_id'],
        $_POST['produit'],
        $_POST['quantite'],
        $_POST['prix_unitaire'],
        $_POST['prix_total'],
        $_POST['date_commande']
    ]);
    log_operation("Ajout d'un achat", "commandes.php", true);
    header('Location: ../vue/commandes.php?success=add');
    exit;
}

// Modifier une commande
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $stmt = $pdo->prepare("UPDATE commandes SET fournisseur_id=?, produit=?, quantite=?, prix_unitaire=?, prix_total=?, date_commande=? WHERE id=?");
    $stmt->execute([
        $_POST['fournisseur_id'],
        $_POST['produit'],
        $_POST['quantite'],
        $_POST['prix_unitaire'],
        $_POST['prix_total'],
        $_POST['date_commande'],
        $_POST['id']
    ]);
    log_operation("Modification d'un achat", "commandes.php", true);
    header('Location: ../vue/commandes.php?success=edit');
    exit;
}

// Supprimer une commande
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM commandes WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    log_operation("Suppression d'un achat", "commandes.php", true);
    header('Location: ../vue/commandes.php?success=delete');
    exit;
}

// Lister les commandes (avec jointure pour afficher les noms)
$stmt = $pdo->query("
    SELECT c.*, f.nom AS fournisseur
    FROM commandes c
    LEFT JOIN fournisseurs f ON c.fournisseur_id = f.id
    ORDER BY c.id DESC
");
$commandes = $stmt->fetchAll();

// Pour remplir les listes déroulantes dans le formulaire
$fournisseurs = $pdo->query("SELECT id, nom FROM fournisseurs ORDER BY nom ASC")->fetchAll();
// $produits = $pdo->query("SELECT id, nom FROM produits ORDER BY nom ASC")->fetchAll();