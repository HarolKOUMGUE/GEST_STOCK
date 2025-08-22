<?php
// controller/deconnexion.php
session_start();
require_once 'log.php';
require_once '../model/db.php'; // Assurer que $pdo est défini

// Vérifier la connexion PDO
global $pdo;
try {
    $pdo->query("SELECT 1"); // Test de connexion
} catch (PDOException $e) {
    file_put_contents('log_debug.txt', date('Y-m-d H:i:s') . " - Erreur de connexion PDO avant déconnexion: " . $e->getMessage() . "\n", FILE_APPEND);
    $pdo = new PDO("mysql:host=localhost;dbname=gest_stock;charset=utf8mb4", "root", "", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}

// Capture des données avant toute modification
$user_id = $_SESSION['user_id'] ?? 'null';
$username = $_SESSION['username'] ?? 'Inconnu';
file_put_contents('log_debug.txt', date('Y-m-d H:i:s') . " - Début déconnexion, user_id: $user_id, username: $username, session: " . print_r($_SESSION, true) . "\n", FILE_APPEND);

// Vérification de la session avant log
if (session_status() === PHP_SESSION_ACTIVE) {
    try {
        $log_data = [
            'utilisateur_id' => $user_id !== 'null' ? $user_id : null,
            'utilisateur_nom' => $username,
            'page' => 'connexion.php',
            'operation' => 'Déconnexion'
        ];
        file_put_contents('log_debug.txt', date('Y-m-d H:i:s') . " - Données envoyées à log_operation: " . print_r($log_data, true) . "\n", FILE_APPEND);
        log_operation("Déconnexion", "connexion.php", true);
        file_put_contents('log_debug.txt', date('Y-m-d H:i:s') . " - Log Déconnexion terminé, user_id: $user_id, username: $username\n", FILE_APPEND);
    } catch (Exception $e) {
        file_put_contents('log_debug.txt', date('Y-m-d H:i:s') . " - Erreur lors de log Déconnexion: " . $e->getMessage() . ", données: " . print_r($log_data, true) . "\n", FILE_APPEND);
        // Forcer un log minimal dans log_debug.txt
        file_put_contents('log_debug.txt', date('Y-m-d H:i:s') . " - Déconnexion échouée, user_id: $user_id, username: $username, page: connexion.php\n", FILE_APPEND);
    }
} else {
    file_put_contents('log_debug.txt', date('Y-m-d H:i:s') . " - Échec : Session inactive lors de la déconnexion, user_id: $user_id\n", FILE_APPEND);
}

// Destruction de la session
session_destroy();
header('Location: ../vue/connexion.php');
exit;
?>