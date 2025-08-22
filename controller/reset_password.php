<?php
require_once '../model/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier']);
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();

    if ($user) {
        // Générer un nouveau mot de passe temporaire
        $newPass = substr(str_shuffle('abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789'), 0, 8);
        $hash = password_hash($newPass, PASSWORD_DEFAULT);

        // Mettre à jour le mot de passe
        $stmt = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->execute([$hash, $user['id']]);

        // Ici, tu peux envoyer le mot de passe par email (mail($user['email'], ...))
        // Pour test, on l'affiche à l'écran :
        header('Location: ../vue/reset_password.php?success=1&newpass=' . urlencode($newPass));
        exit;
    } else {
        header('Location: ../vue/reset_password.php?error=1');
        exit;
    }
} else {
    header('Location: ../vue/reset_password.php');
    exit;
}
?>