<?php
require_once '../model/db.php';
require_once 'log.php';

// Ajouter un utilisateur
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    // Vérifier si l'email ou le username existe déjà
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$_POST['email'], $_POST['username']]);
    if ($stmt->fetchColumn() > 0) {
        header('Location: ../vue/users.php?error=duplicate');
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $_POST['username'],
        $_POST['email'],
        password_hash($_POST['password'], PASSWORD_DEFAULT),
        $_POST['role']
    ]);
    log_operation("Ajout d'un utilisateur", "users.php", true); // Utilise "Ajout" et $loggable = true
    header('Location: ../vue/users.php?success=add');
    exit;
}

// Modifier un utilisateur
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    if (!empty($_POST['password'])) {
        $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, password=?, role=? WHERE id=?");
        $stmt->execute([
            $_POST['username'],
            $_POST['email'],
            password_hash($_POST['password'], PASSWORD_DEFAULT),
            $_POST['role'],
            $_POST['id']
        ]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, role=? WHERE id=?");
        $stmt->execute([
            $_POST['username'],
            $_POST['email'],
            $_POST['role'],
            $_POST['id']
        ]);
    }
    log_operation("Modification d'un utilisateur", "users.php", true); // Utilise "Modification" et $loggable = true
    header('Location: ../vue/users.php?success=edit');
    exit;
}

// Supprimer un utilisateur
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    log_operation("Suppression d'un utilisateur", "users.php", true); // Utilise "Suppression" et $loggable = true
    header('Location: ../vue/users.php');
    exit;
}

// Lister les utilisateurs
$stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC");
$users = $stmt->fetchAll();
?>