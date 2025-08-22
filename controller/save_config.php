<?php
session_start();
require_once '../model/db.php';

$devise = $_POST['devise'] ?? 'F';
$format_date = $_POST['format_date'] ?? 'd/m/Y';
$format_heure = $_POST['format_heure'] ?? 'H:i';

try {
    $stmt = $pdo->prepare("UPDATE configurations SET devise=?, format_date=?, format_heure=? WHERE id=1");
    $stmt->execute([$devise, $format_date, $format_heure]);
    $_SESSION['config_success'] = "Configuration enregistrée avec succès.";
} catch (Exception $e) {
    $_SESSION['config_error'] = "Erreur lors de l'enregistrement.";
}

header('Location: ../vue/configurations.php');
exit;