<?php
require_once '../model/db.php';
require_once 'log.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ajout d'un fournisseur
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $nom = trim($_POST['nom']);
    $contact = trim($_POST['contact']);
    if ($nom) {
        $stmt = $pdo->prepare("INSERT INTO fournisseurs (nom, contact) VALUES (?, ?)");
        $stmt->execute([$nom, $contact]);
        $_SESSION['success'] = "Fournisseur ajouté avec succès.";
        log_operation("Ajout d'un fournisseur", "fournisseurs.php", true);
    }
    header('Location: ../vue/fournisseurs.php');
    exit;
}

// Modification
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = intval($_POST['id']);
    $nom = trim($_POST['nom']);
    $contact = trim($_POST['contact']);
    if ($id && $nom) {
        $stmt = $pdo->prepare("UPDATE fournisseurs SET nom=?, contact=? WHERE id=?");
        $stmt->execute([$nom, $contact, $id]);
        $_SESSION['success'] = "Fournisseur modifié avec succès.";
        log_operation("Modification d'un fournisseur", "fournisseurs.php", true);
    }
    header('Location: ../vue/fournisseurs.php');
    exit;
}

// Suppression
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM fournisseurs WHERE id=?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Fournisseur supprimé avec succès.";
    log_operation("Suppression d'un fournisseur", "fournisseurs.php", true);
    header('Location: ../vue/fournisseurs.php');
    exit;
}

// Liste des fournisseurs
$fournisseurs = $pdo->query("SELECT * FROM fournisseurs ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);