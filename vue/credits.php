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

// Enregistrement d'un paiement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'paiement') {
  $stmt = $pdo->prepare("INSERT INTO credits (client, montant, type, commentaire) VALUES (?, ?, 'paiement', ?)");
  $stmt->execute([$_POST['client'], $_POST['montant'], $_POST['commentaire']]);
  header('Location: credits.php?success=1');
  exit;
}

// Liste des clients avec solde
$clients = $pdo->query("
    SELECT client,
      SUM(CASE WHEN type='credit' THEN montant ELSE 0 END) -
      SUM(CASE WHEN type='paiement' THEN montant ELSE 0 END) AS solde
    FROM credits
    GROUP BY client
    HAVING solde > 0
    ORDER BY client
")->fetchAll(PDO::FETCH_ASSOC);

// Historique des crédits/paiements pour un client sélectionné
$historique = [];
if (isset($_GET['client'])) {
  $stmt = $pdo->prepare("SELECT * FROM credits WHERE client=? ORDER BY date_operation DESC");
  $stmt->execute([$_GET['client']]);
  $historique = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$solde_client = 0;
if (isset($_GET['client'])) {
  $stmt = $pdo->prepare("
        SELECT 
          SUM(CASE WHEN type='credit' THEN montant ELSE 0 END) -
          SUM(CASE WHEN type='paiement' THEN montant ELSE 0 END) AS solde
        FROM credits
        WHERE client = ?
        GROUP BY client
    ");
  $stmt->execute([$_GET['client']]);
  $solde_client = $stmt->fetchColumn() ?: 0;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Gestion des crédits</title>
  <link rel="stylesheet" href="../css/facture.css">
  <style>
    .credit-table th,
    .credit-table td {
      text-align: center;
    }

    .credit-table .credit {
      color: #c0392b;
    }

    .credit-table .paiement {
      color: #1f7a54;
    }

    .solde {
      font-weight: bold;
      color: #143774;
    }

    .paiement-form {
      margin: 18px 0;
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>Gestion des crédits (dépôts-ventes)</h2>
    <div>
      <table class="facture-table credit-table">
        <thead>
          <tr>
            <th>Client</th>
            <th>Solde actuel</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($clients as $c): ?>
            <tr>
              <td><?= htmlspecialchars($c['client']) ?></td>
              <td class="solde"><?= number_format($c['solde'], 0, ',', ' ') ?> F</td>
              <td>
                <a href="?client=<?= urlencode($c['client']) ?>">Voir détail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if (isset($_GET['client'])): ?>
      <h3 style="margin-top:32px;">Historique pour <?= htmlspecialchars($_GET['client']) ?></h3>
      <table class="facture-table credit-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Montant</th>
            <th>Commentaire</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($historique as $h): ?>
            <tr>
              <td><?= date('d/m/Y H:i', strtotime($h['date_operation'])) ?></td>
              <td class="<?= $h['type'] ?>"><?= ucfirst($h['type']) ?></td>
              <td><?= number_format($h['montant'], 0, ',', ' ') ?> F</td>
              <td><?= htmlspecialchars($h['commentaire']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <form class="paiement-form" method="post" action="">
        <input type="hidden" name="client" value="<?= htmlspecialchars($_GET['client']) ?>">
        <input type="number" name="montant" step="0.01" min="0.01" max="<?= $solde_client ?>" required
          placeholder="Montant du paiement"
          oninput="if (parseFloat(this.value) > <?= $solde_client ?>) this.value = <?= $solde_client ?>;">
        <input type="text" name="commentaire" placeholder="Commentaire">
        <button type="submit" name="action" value="paiement">Enregistrer paiement</button>
      </form>
      <?php if ($solde_client > 0): ?>
        <div style="font-size:0.95rem;color:#888;margin-top:4px;">
          Montant maximum autorisé : <b><?= number_format($solde_client, 0, ',', ' ') ?> F</b>
        </div>
      <?php endif; ?>
      <a href="credits.php" class="btn btn-secondary"
        style="margin-top: 16px; display: inline-block; background-color:rgb(255, 255, 255); color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px;">⬆️</a>
    <?php endif; ?>
  </div>
  <div class="btn-container" style="text-align: center; margin-top: 20px;">
    <a href="ventes.php" class="btn btn-primary"
      style="background-color: #162447; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">Retour
      aux ventes</a>
  </div>
</body>

</html>