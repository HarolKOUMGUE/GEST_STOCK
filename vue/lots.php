<?php
// lots.php
require_once '../controller/lot.php';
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
$produit_id = intval($_GET['produit_id']);
$lots = getLotsByProduit($produit_id);
$alertes_expiration = [];
foreach ($lots as $lot) {
  if (strtotime($lot['date_expiration']) < strtotime(date('Y-m-d'))) {
    $alertes_expiration[] = $lot;
  }
}
// Simplification de la condition pour $showSuccess
$showSuccess = isset($_GET['showSuccess']) && $_GET['showSuccess'] === 'true';
// Débogage
file_put_contents('../debug.log', date('c') . " - showSuccess: " . ($showSuccess ? 'true' : 'false') . ", GET: " . json_encode($_GET) . ", SESSION: " . json_encode($_SESSION) . "\n", FILE_APPEND);

// Détermination du lot à modifier si modal=edit
$editLot = null;
if (isset($_GET['modal']) && $_GET['modal'] === 'edit' && isset($_GET['id'])) {
  foreach ($lots as $lot) {
    if ($lot['id'] == intval($_GET['id'])) {
      $editLot = $lot;
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lots du produit</title>
  <link rel="stylesheet" href="../css/lot.css">
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
</head>

<body>
  <div class="lots-container">
    <h2 class="lots-title">Lots du produit <?= htmlspecialchars(getNomProduitAvecParfum($produit_id)) ?></h2>
    <div class="lots-table-wrapper">
      <table class="lots-table">
        <thead>
          <tr>
            <th>Date de production</th>
            <th>Date d'expiration</th>
            <th>Quantité</th>
            <th>Emplacement</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($lots as $lot): ?>
            <tr <?php
            $diff = (strtotime($lot['date_expiration']) - strtotime(date('Y-m-d'))) / (60 * 60 * 24);
            if ($diff < 0)
              echo 'class="expired"';
            elseif ($diff <= 7)
              echo 'class="warning"';
            ?>>
              <td><?= $lot['date_production'] ?></td>
              <td><?= $lot['date_expiration'] ?></td>
              <td><?= $lot['quantite'] ?></td>
              <td><?= htmlspecialchars($lot['emplacement']) ?></td>
              <td class="lots-actions">
                <a href="lots.php?produit_id=<?= $produit_id ?>&modal=edit&id=<?= $lot['id'] ?>" class="btn-action edit"
                  title="Modifier"><i class="fa-solid fa-pen"></i></a>
                <a href="../controller/lot.php?delete=<?= $lot['id'] ?>&produit_id=<?= $produit_id ?>"
                  class="btn-action delete" title="Supprimer" onclick="return confirm('Supprimer ce lot ?')"><i
                    class="fa-solid fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Formulaire unique pour ajout et modification directement sur la page -->
    <div class="lots-form-container">
      <h3 class="form-title">
        <?php echo isset($_GET['modal']) && $_GET['modal'] === 'edit' && $editLot ? 'Modifier le lot' : 'Ajouter un lot'; ?>
      </h3>
      <?php if (!empty($_SESSION['lot_erreur'])): ?>
        <div class="lots-error"><?= $_SESSION['lot_erreur'];
        unset($_SESSION['lot_erreur']); ?></div>
      <?php endif; ?>
      <form method="post" action="../controller/lot.php" class="lots-form">
        <input type="hidden" name="produit_id" value="<?= $produit_id ?>">
        <?php if (isset($_GET['modal']) && $_GET['modal'] === 'edit' && $editLot): ?>
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" value="<?= $editLot['id'] ?>">
        <?php else: ?>
          <input type="hidden" name="action" value="add">
        <?php endif; ?>
        <div class="form-group">
          <label for="date_production">Date de production</label>
          <input type="date" id="date_production" name="date_production" required
            value="<?php echo $editLot ? $editLot['date_production'] : ''; ?>">
        </div>
        <div class="form-group">
          <label for="date_expiration">Date d'expiration</label>
          <input type="date" id="date_expiration" name="date_expiration" required
            value="<?php echo $editLot ? $editLot['date_expiration'] : ''; ?>">
        </div>
        <div class="form-group">
          <label for="quantite">Quantité</label>
          <input type="number" id="quantite" name="quantite" min="1" required
            value="<?php echo $editLot ? $editLot['quantite'] : ''; ?>">
        </div>
        <div class="form-group">
          <label for="emplacement">Emplacement</label>
          <input type="text" id="emplacement" name="emplacement"
            value="<?php echo $editLot ? htmlspecialchars($editLot['emplacement']) : ''; ?>">
        </div>
        <div class="form-actions">
          <button type="submit" class="btn-submit">
            <?php echo isset($_GET['modal']) && $_GET['modal'] === 'edit' && $editLot ? '<i class="fa-solid fa-check"></i> Enregistrer' : 'Ajouter'; ?>
          </button>
          <?php if (isset($_GET['modal']) && $_GET['modal'] === 'edit' && $editLot): ?>
            <a href="lots.php?produit_id=<?= $produit_id ?>" class="btn-cancel">Annuler</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Modal de succès -->
    <?php if ($showSuccess): ?>
      <?php
      // Débogage pour vérifier si le bloc est atteint
      file_put_contents('../debug.log', date('c') . " - Modal de succès généré, message: " . ($_SESSION['lot_success'] ?? 'non défini') . "\n", FILE_APPEND);
      ?>
      <div id="successModal" class="modal" style="display: block;">
        <div class="modal-content">
          <span class="close-modal">&times;</span>
          <h3 class="form-title">Succès</h3>
          <div class="lots-success"><?= $_SESSION['lot_success'] ?? 'Opération réussite!' ?></div>
          <div class="form-actions" style="margin-top: 20px;">
            <button type="button" class="btn-submit" onclick="closeModal('successModal')">OK</button>
          </div>
        </div>
      </div>
      <?php unset($_SESSION['lot_success']); ?>
    <?php endif; ?>

    <?php if (!empty($alertes_expiration)): ?>
      <div class="lots-alert">
        <strong>Alertes d'expiration :</strong>
        <ul class="alert-list">
          <?php foreach ($alertes_expiration as $lot): ?>
            <li>
              Lot du produit <?= htmlspecialchars(getNomProduitAvecParfum($lot['produit_id'])) ?> :
              Expire le <?= htmlspecialchars($lot['date_expiration']) ?>
              <?php if (strtotime($lot['date_expiration']) < strtotime(date('Y-m-d'))): ?>
                <span class="alert-expired">(Expiré)</span>
              <?php else: ?>
                <span class="alert-warning">(Expire bientôt)</span>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    <div class="btn-container">
      <a href="articles.php" class="btn btn-primary">⬅️ Retour aux produits</a>
    </div>
  </div>

  <script>
    function closeModal(modalId) {
      document.getElementById(modalId).style.display = 'none';
      // Ne redirige pas automatiquement, laisse l'utilisateur interagir avec le formulaire
      // window.location.href = 'lots.php?produit_id=<?= $produit_id ?>';
    }

    document.querySelectorAll('.close-modal').forEach(close => {
      close.addEventListener('click', () => {
        closeModal(close.closest('.modal').id);
      });
    });

    window.addEventListener('click', (event) => {
      document.querySelectorAll('.modal').forEach(modal => {
        if (event.target == modal) {
          closeModal(modal.id);
        }
      });
    });
  </script>
</body>

</html>