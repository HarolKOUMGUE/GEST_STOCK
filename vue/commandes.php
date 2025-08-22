<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] === 'commercial') {
  header('Location: stocks.php');
  exit;
}
if (isset($_SESSION['role']) && $_SESSION['role'] === 'gestionnaire_stock') {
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
require_once '../controller/commande.php';

$editCommande = null;
if (isset($_GET['edit'])) {
  $id = intval($_GET['edit']);
  foreach ($commandes as $c) {
    if ($c['id'] == $id) {
      $editCommande = $c;
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Gestion des Commandes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/article.css">
  <link rel="stylesheet" href="../css/commande.css">
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
</head>

<body>
  <button class="toggle-btn" onclick="document.querySelector('.sidebar').classList.toggle('active')">&#9776;</button>
  <div class="sidebar">
    <div class="sidebar-header">
      <span class="logo">S</span>
      <span class="brand">StockMaster</span>
    </div>
    <ul class="sidebar-menu">
      <a href="dashboard.php">
        <li><span>🏠</span> Dashboard</li>
      </a>
      <li class="has-submenu" id="articlesMenu">
        <span>📦</span> Produits
        <span class="submenu-arrow" style="float:right;">&#9662;</span>
        <ul class="submenu">
          <a href="articles.php">
            <li>Gestion des produits</li>
          </a>
          <a href="parfums.php">
            <li>Parfums</li>
          </a>
          <a href="categories.php">
            <li>Catégories</li>
          </a>
        </ul>
      </li>
      <li class="has-submenu" id="commandesMenu">
        <span>📝</span> Achats
        <span class="submenu-arrow" style="float:right;">&#9662;</span>
        <ul class="submenu">
          <a href="commandes.php">
            <li class="active">Gestion des Achats</li>
          </a>
          <a href="fournisseurs.php">
            <li>Fournisseurs</li>
          </a>
        </ul>
      </li>
      <a href="analyses.php">
        <li><span>📊</span> Analyses</li>
      </a>
      <li class="has-submenu" id="stockMenu">
        <span>📁</span> Stock
        <span class="submenu-arrow" style="float:right;">&#9662;</span>
        <ul class="submenu">
          <a href="stocks.php">
            <li>Gestion du stock</li>
          </a>
          <a href="mouvements.php">
            <li>Mouvements</li>
          </a>
          <a href="inventaires.php">
            <li>Inventaires</li>
          </a>
          <a href="inventaire_historique.php">
            <li>Historiques_inventaires</li>
          </a>
        </ul>
      </li>
      <li class="has-submenu" id="ventesMenu">
        <span>💰</span> Ventes
        <span class="submenu-arrow" style="float:right;">&#9662;</span>
        <ul class="submenu">
          <a href="ventes.php">
            <li>Ventes</li>
          </a>
          <a href="facture_pdf.php">
            <li>Facturation</li>
          </a>
          <a href="credits.php">
            <li>Crédits</li>
          </a>
        </ul>
      </li>
      <li class="has-submenu" id="usersMenu">
        <span>👤</span> Utilisateur
        <span class="submenu-arrow" style="float:right;">&#9662;</span>
        <ul class="submenu">
          <a href="users.php">
            <li>Utilisateur</li>
          </a>
          <a href="historique.php">
            <li>Historiques des operations</li>
          </a>
        </ul>
      </li>
      <a href="configurations.php">
        <li><span>⚙️</span> Configuration</li>
      </a>
    </ul>
    <div class="sidebar-footer">
      <a href="../vue/connexion.php"><span>🚪</span> Déconnexion</a>
    </div>
  </div>

  <div class="main-header">
    <div class="main-header-left">
      <span class="page-title">Gestion des achats</span>
    </div>
    <div class="main-header-right">
      <input type="text" class="header-search" id="searchInput" placeholder="Recherche...">
      <span class="user-name">
        <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Utilisateur' ?>
        <span style="font-size:0.9em;">&#9660;</span>
      </span>
    </div>
  </div>
  <div class="container">
    <div class="main-flex">
      <form class="product-form-vertical" method="post" action="../controller/commande.php">
        <input type="hidden" name="action" value="<?= $editCommande ? 'edit' : 'add' ?>">
        <?php if ($editCommande): ?>
          <input type="hidden" name="id" value="<?= $editCommande['id'] ?>">
        <?php endif; ?>
        <label>Fournisseur
          <select name="fournisseur_id" required>
            <option value="">Sélectionner un fournisseur</option>
            <?php foreach ($fournisseurs as $f): ?>
              <option value="<?= $f['id'] ?>" <?= $editCommande && $editCommande['fournisseur_id'] == $f['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($f['nom']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Nom du produit
          <input type="text" name="produit" placeholder="Nom du produit" required
            value="<?= $editCommande ? htmlspecialchars($editCommande['produit']) : '' ?>">
        </label>
        <label>Quantité
          <input type="number" name="quantite" placeholder="Quantité" min="1" required
            value="<?= $editCommande ? $editCommande['quantite'] : '' ?>">
        </label>
        <label>Prix unitaire
          <input type="number" name="prix_unitaire" placeholder="Prix unitaire" min="0" step="0.01" required
            value="<?= $editCommande ? $editCommande['prix_unitaire'] : '' ?>">
        </label>
        <label>Prix total
          <input type="number" name="prix_total" placeholder="Prix total" min="0" step="0.01" required
            value="<?= $editCommande ? $editCommande['prix_total'] : '' ?>" readonly>
        </label>
        <label>Date d'achat
          <input type="date" name="date_commande" required
            value="<?= $editCommande ? $editCommande['date_commande'] : '' ?>">
        </label>
        <div class="button-group">
          <button type="submit"><?= $editCommande ? 'Modifier' : 'Ajouter' ?></button>
          <?php if ($editCommande): ?>
            <button type="button" class="cancel-btn" onclick="window.location.href='commandes.php'">Annuler</button>
          <?php endif; ?>
        </div>
      </form>
      <div class="product-table-wrapper">
        <table class="product-table" id="mainTable">
          <thead>
            <tr>
              <th>ID</th>
              <th>Fournisseur</th>
              <th>Produit</th>
              <th>Quantité</th>
              <th>Prix unitaire</th>
              <th>Prix total</th>
              <th>Date d'achat</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($commandes as $commande): ?>
              <tr>
                <td><?= 'COM' . $commande['id'] ?></td>
                <td><?= htmlspecialchars($commande['fournisseur']) ?></td>
                <td><?= htmlspecialchars($commande['produit']) ?></td>
                <td><?= $commande['quantite'] ?></td>
                <td><?= number_format($commande['prix_unitaire'], 2, ',', ' ') ?> F</td>
                <td><?= number_format($commande['prix_total'], 2, ',', ' ') ?> F</td>
                <td><?= $commande['date_commande'] ?></td>
                <td>
                  <a href="commandes.php?edit=<?= $commande['id'] ?>" class="edit"><i class="fa-solid fa-pen"></i></a>
                  <a href="../controller/commande.php?delete=<?= $commande['id'] ?>" class="delete"
                    onclick="return confirm('Supprimer cette commande ?');"><i class="fa-solid fa-trash"></i></a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <?php if (isset($_GET['success']) && $_GET['success'] === 'add'): ?>
    <div id="addModal" class="modal" style="display:block;">
      <div class="modal-content">
        <span class="close" id="closeAddModal">&times;</span>
        <p>Commande ajoutée avec succès.</p>
        <button type="button" id="okAddBtn">OK</button>
      </div>
    </div>
  <?php endif; ?>

  <?php if (isset($_GET['success']) && $_GET['success'] === 'edit'): ?>
    <div id="editModal" class="modal" style="display:block;">
      <div class="modal-content">
        <span class="close" id="closeEditModal">&times;</span>
        <p>Commande modifiée avec succès.</p>
        <button type="button" id="okEditBtn">OK</button>
      </div>
    </div>
  <?php endif; ?>

  <?php if (isset($_GET['success']) && $_GET['success'] === 'delete'): ?>
    <div id="deleteModal" class="modal" style="display:block;">
      <div class="modal-content">
        <span class="close" id="closeDeleteModal">&times;</span>
        <p>Commande supprimée avec succès.</p>
        <button type="button" id="okDeleteBtn">OK</button>
      </div>
    </div>
  <?php endif; ?>
  <script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
      let filter = this.value.toLowerCase();
      let rows = document.querySelectorAll('#mainTable tbody tr');
      rows.forEach(function (row) {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
      });
    });

    const quantiteInput = document.querySelector('input[name="quantite"]');
    const prixUnitaireInput = document.querySelector('input[name="prix_unitaire"]');
    const prixTotalInput = document.querySelector('input[name="prix_total"]');

    function updatePrixTotal() {
      const qte = parseFloat(quantiteInput.value) || 0;
      const pu = parseFloat(prixUnitaireInput.value) || 0;
      prixTotalInput.value = (qte * pu).toFixed(2);
    }

    quantiteInput.addEventListener('input', updatePrixTotal);
    prixUnitaireInput.addEventListener('input', updatePrixTotal);
    document.addEventListener('DOMContentLoaded', function () {
      const submenuIds = ['stockMenu', 'articlesMenu', 'commandesMenu', 'ventesMenu', 'usersMenu'];
      submenuIds.forEach(function (menuId) {
        var menu = document.getElementById(menuId);
        if (menu) {
          menu.addEventListener('click', function (e) {
            menu.classList.toggle('open');
            submenuIds.forEach(function (otherId) {
              if (otherId !== menuId) {
                var otherMenu = document.getElementById(otherId);
                if (otherMenu) otherMenu.classList.remove('open');
              }
            });
            e.stopPropagation();
          });
        }
      });

      document.addEventListener('click', function (e) {
        submenuIds.forEach(function (menuId) {
          var menu = document.getElementById(menuId);
          if (menu) menu.classList.remove('open');
        });
      });

      submenuIds.forEach(function (menuId) {
        var menu = document.getElementById(menuId);
        if (menu) {
          var submenu = menu.querySelector('.submenu');
          if (submenu) {
            submenu.addEventListener('click', function (e) {
              e.stopPropagation();
            });
          }
        }
      });

      function closeModal(modalId) {
        var modal = document.getElementById(modalId);
        if (modal) {
          modal.style.display = "none";
          window.location.href = "commandes.php";
        }
      }

      var okAddBtn = document.getElementById('okAddBtn');
      if (okAddBtn) okAddBtn.onclick = function () { closeModal('addModal'); };
      var closeAddModal = document.getElementById('closeAddModal');
      if (closeAddModal) closeAddModal.onclick = function () { closeModal('addModal'); };

      var okEditBtn = document.getElementById('okEditBtn');
      if (okEditBtn) okEditBtn.onclick = function () { closeModal('editModal'); };
      var closeEditModal = document.getElementById('closeEditModal');
      if (closeEditModal) closeEditModal.onclick = function () { closeModal('editModal'); };

      var okDeleteBtn = document.getElementById('okDeleteBtn');
      if (okDeleteBtn) okDeleteBtn.onclick = function () { closeModal('deleteModal'); };
      var closeDeleteModal = document.getElementById('closeDeleteModal');
      if (closeDeleteModal) closeDeleteModal.onclick = function () { closeModal('deleteModal'); };
    });
  </script>
</body>

</html>