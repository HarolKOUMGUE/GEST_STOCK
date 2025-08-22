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
$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT d.*, p.nom, pf.nom AS parfum_nom FROM inventaire_details d JOIN produits p ON d.produit_id = p.id LEFT JOIN parfums pf ON p.parfum_id = pf.id WHERE d.inventaire_id=?");
$stmt->execute([$id]);
$details = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Détail inventaire</title>
  <link rel="stylesheet" href="../css/inventaire.css">
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
</head>

<body>
  <h2>Détail de l'inventaire #<?= $id ?></h2>
  <table>
    <thead>
      <tr>
        <th>Produit</th>
        <th>Théorique</th>
        <th>Physique</th>
        <th>Ecart</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($details as $d): ?>
        <tr>
          <td>
            <?= htmlspecialchars($d['nom']) ?>
            <?php if (!empty($d['parfum_nom'])): ?>-<?= htmlspecialchars($d['parfum_nom']) ?><?php endif; ?>
          </td>
          <td><?= intval($d['quantite_theorique']) ?></td>
          <td><?= intval($d['quantite_physique']) ?></td>
          <td><?= intval($d['ecart']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div class="btn-container" style="text-align: center; margin-top: 20px;">
    <a href="inventaire_historique.php" class="btn btn-primary"
      style="background-color: #162447; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">⬅️Retour</a>
  </div>
</body>

</html>