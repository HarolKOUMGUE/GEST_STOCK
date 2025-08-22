<?php
require_once '../model/db.php';
require_once 'log.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Bloquer SEULEMENT les actions de modification pour les commerciaux
if (
    isset($_SESSION['role']) && $_SESSION['role'] === 'commercial' &&
    (
        (isset($_POST['action']) && in_array($_POST['action'], ['add', 'edit'])) ||
        isset($_GET['delete'])
    )
) {
    header('Location: ../vue/stocks.php?error=readonly');
    exit;
}

// Ajouter un stock (désactivé via l'interface, mais laissé pour compatibilité)
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $stmt = $pdo->prepare("INSERT INTO stocks (produit_id, categorie_id, quantite, seuil_alerte, emplacement) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['produit_id'],
        $_POST['categorie_id'],
        $_POST['quantite'],
        $_POST['seuil_alerte'],
        $_POST['emplacement']
    ]);
    log_operation("Ajout d'un stock", "stocks.php", true);
    header('Location: ../vue/stocks.php');
    exit;
}

// Modifier un stock
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = $_POST['id'];
    // Récupérer les valeurs existantes pour produit_id, categorie_id, et quantite
    $stmt_select = $pdo->prepare("SELECT produit_id, categorie_id, quantite FROM stocks WHERE id = ?");
    $stmt_select->execute([$id]);
    $existing_stock = $stmt_select->fetch(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("UPDATE stocks SET seuil_alerte=?, emplacement=? WHERE id=?");
    $stmt->execute([
        $_POST['seuil_alerte'],
        $_POST['emplacement'],
        $id
    ]);
    log_operation("Modification d'un stock", "stocks.php", true);
    header('Location: ../vue/stocks.php');
    exit;
}

// Supprimer un stock
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM stocks WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    log_operation("Suppression d'un stock", "stocks.php", true);
    header('Location: ../vue/stocks.php');
    exit;
}

// Lister les stocks (avec jointure pour afficher les noms)
$stmt = $pdo->query("
    SELECT s.*, p.nom AS produit, pf.nom AS parfum, c.nom AS categorie
    FROM stocks s
    LEFT JOIN produits p ON s.produit_id = p.id
    LEFT JOIN parfums pf ON p.parfum_id = pf.id
    LEFT JOIN categories c ON s.categorie_id = c.id
    ORDER BY s.id DESC
");
$stocks = $stmt->fetchAll();

// Pour remplir les listes déroulantes dans le formulaire (non utilisé ici, mais conservé)
$produits = $pdo->query("
    SELECT p.*, pf.nom AS parfum_nom
    FROM produits p
    LEFT JOIN parfums pf ON p.parfum_id = pf.id
    ORDER BY p.nom ASC
")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT id, nom FROM categories ORDER BY nom ASC")->fetchAll();