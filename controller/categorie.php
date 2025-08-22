<?php
require_once '../model/db.php';
require_once 'log.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Ajouter une catégorie
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $nom = trim($_POST['nom']);
    if ($nom) {
        $stmt = $pdo->prepare("INSERT INTO categories (nom) VALUES (?)");
        $stmt->execute([$nom]);
        $_SESSION['success'] = "Catégorie ajoutée avec succès.";
        log_operation("Ajout d'une catégorie", "categories.php", true);
    }
    header('Location: ../vue/categories.php');
    exit;
}

// Modifier une catégorie
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = intval($_POST['id']);
    $nom = trim($_POST['nom']);
    if ($id && $nom) {
        $stmt = $pdo->prepare("UPDATE categories SET nom=? WHERE id=?");
        $stmt->execute([$nom, $id]);
        $_SESSION['success'] = "Catégorie modifiée avec succès.";
        log_operation("Modification d'une catégorie", "categories.php", true);
    }
    header('Location: ../vue/categories.php');
    exit;
}

// Supprimer une catégorie
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Catégorie supprimée avec succès.";
    log_operation("Suppression d'une catégorie", "categories.php", true);
    header('Location: ../vue/categories.php');
    exit;
}

// Liste des catégories
$categories = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);