<?php
require_once '../model/db.php';

function log_operation($operation, $page, $loggable = false) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Liste des opérations autorisées à être loggées
    $loggable_operations = [
        'Connexion', 'Déconnexion', 'Ajout d\'un utilisateur', 'Modification d\'un utilisateur', 'Suppression d\'un utilisateur',
        'Ajout d\'un produit', 'Modification d\'un produit', 'Suppression d\'un produit',
        'Ajout d\'une vente', 'Modification d\'une vente', 'Suppression d\'une vente',
        'Ajout d\'un mouvement', 'Modification d\'un mouvement', 'Suppression d\'un mouvement',
        'Ajout d\'un fournisseur', 'Modification d\'un fournisseur', 'Suppression d\'un fournisseur',
        'Ajout d\'un parfum', 'Modification d\'un parfum', 'Suppression d\'un parfum', 
        'Ajout d\'une catégorie', 'Modification d\'une catégorie', 'Suppression d\'une catégorie',
        'Ajout d\'un achat', 'Modification d\'un achat', 'Suppression d\'un achat',
        'Ajout d\'un stock', 'Modification d\'un stock', 'Suppression d\'un stock'
    ];

    // Vérification si l'opération doit être loggée
    if (!$loggable || !in_array($operation, $loggable_operations)) {
        return;
    }

    $utilisateur_id = $_SESSION['user_id'] ?? null;
    $utilisateur_nom = 'Inconnu';

    // Récupération du nom d'utilisateur si l'ID est disponible
    if ($utilisateur_id) {
        global $pdo;
        try {
            $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$utilisateur_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $utilisateur_nom = $user ? $user['username'] : 'Inconnu';
        } catch (PDOException $e) {
            $utilisateur_nom = 'Inconnu (Erreur DB)';
            file_put_contents('log_errors.txt', date('Y-m-d H:i:s') . " - Erreur récupération utilisateur: " . $e->getMessage() . "\n", FILE_APPEND);
        }
    } elseif (isset($_SESSION['username'])) {
        $utilisateur_nom = $_SESSION['username'];
    }

    // Enregistrement de l'opération dans la base de données
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO historique_operations (utilisateur_id, utilisateur_nom, page, operation, date_heure) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$utilisateur_id, $utilisateur_nom, $page, $operation]);
        file_put_contents('log_debug.txt', date('Y-m-d H:i:s') . " - Log opération réussie: $operation, user_id: " . ($utilisateur_id ?? 'null') . ", page: $page, date_heure: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);
    } catch (PDOException $e) {
        file_put_contents('log_debug.txt', date('Y-m-d H:i:s') . " - Erreur log_operation: " . $e->getMessage() . ", user_id: " . ($utilisateur_id ?? 'null') . ", page: $page\n", FILE_APPEND);
        file_put_contents('log_errors.txt', date('Y-m-d H:i:s') . " - Erreur log_operation: " . $e->getMessage() . "\n", FILE_APPEND);
    }
}

function log_error($error_message) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $utilisateur_id = $_SESSION['user_id'] ?? null;
    $utilisateur_nom = $_SESSION['username'] ?? ($_SESSION['user_nom'] ?? 'Inconnu');

    // Enregistrement de l'erreur dans la base de données
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO historique_erreurs (utilisateur_id, utilisateur_nom, message, date_heure) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$utilisateur_id, $utilisateur_nom, $error_message]);
    } catch (PDOException $e) {
        file_put_contents('log_errors.txt', date('Y-m-d H:i:s') . " - Erreur log_error: " . $e->getMessage() . "\n", FILE_APPEND);
    }
}
?>