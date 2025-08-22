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

require_once '../controller/user.php';
require_once '../controller/produit.php'; // pour $produits
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Inventaire</title>
  <link rel="stylesheet" href="../css/inventaire.css">
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
</head>

<body>
  <h2>Nouvel inventaire</h2>
  <form method="post" action="../controller/inventaire.php">
    <input type="hidden" name="action" value="add">
    <label>Commentaire : <input type="text" name="commentaire"></label>
    <table>
      <thead>
        <tr>
          <th>Produit</th>
          <th>Stock théorique</th>
          <th>Quantité physique</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produits as $p): ?>
          <tr>
            <td>
              <?= htmlspecialchars($p['nom']) ?>
              <?php if (!empty($p['parfum_nom'])): ?>-<?= htmlspecialchars($p['parfum_nom']) ?><?php endif; ?>
            </td>
            <td><?= intval($p['quantite']) ?></td>
            <td>
              <input type="hidden" name="theorique[<?= $p['id'] ?>]" value="<?= $p['quantite'] ?>">
              <input type="number" name="produits[<?= $p['id'] ?>]" min="0" value="<?= intval($p['quantite']) ?>">
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <button type="submit">Valider l'inventaire</button>
  </form>
  <div class="btn-container" style="text-align: center; margin-top: 20px;">
    <a href="stocks.php" class="btn btn-primary"
      style="background-color: #162447; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">⬅️Retour</a>
  </div>
</body>

</html>