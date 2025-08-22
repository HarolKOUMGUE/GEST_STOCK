<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] === 'commercial') {
  header('Location: stocks.php');
  exit;
}
if (!isset($_SESSION['user_id'])) {
  header('Location: connexion.php');
  exit;
}

if (isset($_SESSION['role']) && $_SESSION['role'] === 'magasinier') {
  header('Location: mouvements.php');
  exit;
}

require_once '../model/db.php';

// 1. Récupérer le client de la vente la plus récente
$recent_client = $pdo->query("
    SELECT client FROM ventes ORDER BY date_vente DESC LIMIT 1
")->fetchColumn();

// 2. Récupérer tous les clients (hors doublon) par date de vente décroissante
$clients = $pdo->query("
    SELECT client
    FROM ventes
    GROUP BY client
    ORDER BY MAX(date_vente) DESC
    LIMIT 20
")->fetchAll(PDO::FETCH_COLUMN);

// 3. Mettre le client récent en premier dans la liste
if ($recent_client && ($key = array_search($recent_client, $clients)) !== false) {
  unset($clients[$key]);
  array_unshift($clients, $recent_client);
}

// Historique des factures (ventes récentes)
$factures = $pdo->query("
    SELECT v.id, v.client, v.date_vente, SUM(d.prix_total) AS montant
    FROM ventes v
    JOIN vente_details d ON v.id = d.vente_id
    GROUP BY v.id
    ORDER BY v.date_vente DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Générer une facture PDF</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
  <link rel="stylesheet" href="../css/facture.css">
</head>

<body>
  <div class="container">
    <h2>Générer une facture PDF</h2>
    <form method="post" action="../controller/facture_pdf.php" target="_blank" class="facture-form">
      <div class="form-row">
        <div class="form-group">
          <label for="client">Client :</label>
          <select name="client" id="client" required>
            <option value="">Sélectionner un client</option>
            <?php foreach ($clients as $c): ?>
              <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="vente_id">Vente :</label>
          <select name="vente_id" id="vente_id" required>
            <option value="">Sélectionner une vente</option>
            <?php foreach ($factures as $f): ?>
              <option value="<?= $f['id'] ?>">
                <?= htmlspecialchars($f['client']) ?> - <?= date('d/m/Y', strtotime($f['date_vente'])) ?> -
                <?= number_format($f['montant'], 0, ',', ' ') ?> F
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="ville">Ville :</label>
          <input type="text" name="ville" id="ville" required placeholder="Ex: Douala">
        </div>
        <div class="form-group">
          <label for="contact">Contact :</label>
          <input type="text" name="contact" id="contact" required placeholder="Ex: 677 123 456">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="bon_commande">Bon de commande :</label>
          <input type="text" name="bon_commande" id="bon_commande" placeholder="Ex: BC123456">
        </div>
        <div class="form-group">
          <label for="bon_livraison">Bon de livraison :</label>
          <input type="text" name="bon_livraison" id="bon_livraison" placeholder="Ex: BL789012">
        </div>
      </div>
      <div class="form-group">
        <label for="lieu_livraison">Lieu de livraison :</label>
        <input type="text" name="lieu_livraison" id="lieu_livraison" required placeholder="Ex: YATIKA">
      </div>
      <button type="submit">Générer la facture PDF</button>
    </form>

    <div class="history-title">Historique des factures</div>
    <table class="facture-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Client</th>
          <th>Date</th>
          <th>Montant</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($factures as $i => $f): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($f['client']) ?></td>
            <td><?= date('d/m/Y', strtotime($f['date_vente'])) ?></td>
            <td><?= number_format($f['montant'], 0, ',', ' ') ?> F</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="btn-container" style="text-align: center; margin-top: 20px;">
    <a href="ventes.php" class="btn btn-primary"
      style="background-color: #162447; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">Retour
      aux ventes</a>
  </div>
</body>

</html>