<?php
require_once '../model/db.php';
require_once 'log.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Ajouter un parfum
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $nom = trim($_POST['nom']);
    if ($nom) {
        $stmt = $pdo->prepare("INSERT INTO parfums (nom) VALUES (?)");
        $stmt->execute([$nom]);
        $_SESSION['success'] = "parfum ajouté avec succès.";
        log_operation("Ajout d'un parfum", "parfums.php", true);
    }
    header('Location: ../vue/parfums.php');
    exit;
}

// Modifier un parfum
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = intval($_POST['id']);
    $nom = trim($_POST['nom']);
    if ($id && $nom) {
        $stmt = $pdo->prepare("UPDATE parfums SET nom=? WHERE id=?"); // <-- CORRIGÉ
        $stmt->execute([$nom, $id]);
        $_SESSION['success'] = "parfum modifié avec succès.";
        log_operation("Modification d'un parfum", "parfums.php", true);
    }
    header('Location: ../vue/parfums.php');
    exit;
}

// Supprimer un parfum
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM parfums WHERE id=?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "parfum supprimé avec succès.";
    log_operation("Suppression d'un parfum", "parfums.php", true);
    header('Location: ../vue/parfums.php');
    exit;
}

// Liste des parfums
$parfums = $pdo->query("SELECT * FROM parfums ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);