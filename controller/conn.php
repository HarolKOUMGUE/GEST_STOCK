<?php
session_start();
require_once '../model/db.php';
require_once 'log.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Chercher l'utilisateur par username
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Vérifier le mot de passe
    if ($user && password_verify($password, $user['password'])) {
        // Authentification réussie
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        log_operation("Connexion", "connexion.php", true); // Logue la connexion
        header('Location: ../vue/dashboard.php');
        exit;
    } else {
        // Erreur d'identifiants
        log_error("Échec de la connexion pour l'utilisateur : $username");
        header('Location: ../vue/connexion.php?error=1');
        exit;
    }
} else {
    header('Location: ../vue/connexion.php');
    exit;
}
?>