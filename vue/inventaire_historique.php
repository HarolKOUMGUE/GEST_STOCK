<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] === 'commercial') {
  header('Location: stocks.php');
  exit;
}

if (isset($_SESSION['role']) && $_SESSION['role'] === 'magasinier') {
  header('Location: mouvements.php');
  exit;
}

if (!isset($_SESSION['user_id'])) {
  header('Location: connexion.php');
  exit;
}

require_once '../model/db.php';
// Requête ajustée pour inclure le nom d'utilisateur
$inventaires = $pdo->query("
    SELECT i.*, u.username 
    FROM inventaire i 
    LEFT JOIN users u ON i.utilisateur_id = u.id 
    ORDER BY date_inventaire DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Historique des inventaires</title>
  <link rel="stylesheet" href="../css/inventaire.css">
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
</head>

<body>
  <h2>Historique des inventaires</h2>
  <table>
    <thead>
      <tr>
        <th>Date</th>
        <th>Utilisateur</th>
        <th>Commentaire</th>
        <th>Détail</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($inventaires as $inv): ?>
        <tr>
          <td><?= htmlspecialchars($inv['date_inventaire']) ?></td>
          <td><?= htmlspecialchars($inv['username']) ?></td>
          <td><?= htmlspecialchars($inv['commentaire']) ?></td>
          <td><a href="inventaire_detail.php?id=<?= $inv['id'] ?>">Voir</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div class="btn-container" style="text-align: center; margin-top: 20px;">
    <a href="stocks.php" class="btn btn-primary"
      style="background-color: #162447; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">⬅️Retour</a>
  </div>
</body>

</html>