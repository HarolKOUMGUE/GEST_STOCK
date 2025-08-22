<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: connexion.php');
  exit;
}
if (isset($_SESSION['role']) && $_SESSION['role'] === 'magasinier') {
  header('Location: mouvements.php');
  exit;
}
$readonly = (isset($_SESSION['role']) && $_SESSION['role'] === 'commercial');
require_once '../controller/user.php';
require_once '../controller/stock.php';
$editStock = null;
if (isset($_GET['edit'])) {
  $id = intval($_GET['edit']);
  foreach ($stocks as $s) {
    if ($s['id'] == $id) {
      $editStock = $s;
      break;
    }
  }
}
$alertes = [];
foreach ($stocks as $stock) {
  if ($stock['quantite'] <= $stock['seuil_alerte']) {
    $alertes[] = $stock;
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion du Stock</title>
  <link rel="stylesheet" href="../css/article.css">
  <link rel="stylesheet" href="../css/stock.css">
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
</head>

<body>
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
            <li>Gestion des achats</li>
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
            <li class="active">Gestion du stock</li>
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

  <!-- Header principal -->
  <div class="main-header">
    <div class="main-header-left">
      <span class="page-title">Gestion du Stock</span>
    </div>
    <div class="main-header-right">
      <input type="text" class="header-search" id="searchInput" placeholder="Recherche...">
      <span class="user-name">
        <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Utilisateur' ?>
        <span style="font-size:0.9em;">&#9660;</span>
      </span>
    </div>
  </div>

  <?php if (count($alertes) > 0): ?>
    <div class="stock-alert">
      <strong>Attention :</strong> Les produits suivants ont atteint ou dépassé leur seuil d'alerte :
      <ul>
        <?php foreach ($alertes as $a): ?>
          <li>
            <b><?= htmlspecialchars($a['produit']) ?></b> (Stock : <?= $a['quantite'] ?>, Seuil : <?= $a['seuil_alerte'] ?>)
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="container">
    <div class="main-flex">
      <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'commercial'): ?>
        <form class="product-form-vertical" method="post" action="../controller/stock.php">
          <input type="hidden" name="action" value="<?= $editStock ? 'edit' : 'add' ?>">
          <?php if ($editStock): ?>
            <input type="hidden" name="id" value="<?= $editStock['id'] ?>">
          <?php endif; ?>
          <label>Emplacement
            <input type="text" name="emplacement" placeholder="Emplacement" 
              value="<?= $editStock ? htmlspecialchars($editStock['emplacement']) : '' ?>">
          </label>
          <label>Seuil d'alerte
            <input type="number" name="seuil_alerte" placeholder="Seuil d'alerte" min="0" required
              value="<?= $editStock ? $editStock['seuil_alerte'] : '' ?>">
          </label>
          <?php if ($editStock): ?>
            <button type="submit" <?= $readonly ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : '' ?>>
              <i class="fa-solid fa-pen"></i> Modifier
            </button>
            <a href="stocks.php" class="btn-cancel" style="margin-left:10px;">Annuler</a>
          <?php endif; ?>
        </form>
      <?php endif; ?>

      <table class="product-table" id="mainTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Produit</th>
            <th>Catégorie</th>
            <th>Quantité</th>
            <th>Seuil d'alerte</th>
            <th>Emplacement</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($stocks as $stock): ?>
            <tr>
              <td data-label="ID"><?= 'STOCK' . $stock['id'] ?></td>
              <td data-label="Produit">
                <?= htmlspecialchars($stock['produit']) ?>
                <?php if (!empty($stock['parfum'])): ?>
                  - <?= htmlspecialchars($stock['parfum']) ?>
                <?php endif; ?>
              </td>
              <td data-label="Catégorie"><?= htmlspecialchars($stock['categorie']) ?></td>
              <td data-label="Quantité"><?= $stock['quantite'] ?></td>
              <td data-label="Seuil d'alerte"><?= $stock['seuil_alerte'] ?></td>
              <td data-label="Emplacement"><?= htmlspecialchars($stock['emplacement']) ?></td>
              <td data-label="Actions">
                <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'commercial'): ?>
                  <a href="stocks.php?edit=<?= $stock['id'] ?>" class="edit"><i class="fa-solid fa-pen"></i></a>
                  <!-- <a href="../controller/stock.php?delete=<?= $stock['id'] ?>" class="delete"
                    onclick="return confirm('Supprimer ce stock ?');"><i class="fa-solid fa-trash"></i></a> -->
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <a href="../controller/export_stock.php" class="btn-export"
    style="display:inline-block;margin-bottom:18px;padding:8px 18px;background:#1f7a54;color:#fff;border-radius:6px;text-decoration:none;font-weight:600; margin-left: 20%;">
    <i class="fa-solid fa-file-csv"></i> Exporter le stock (CSV)
  </a>

  <script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
      let filter = this.value.toLowerCase();
      let rows = document.querySelectorAll('#mainTable tbody tr');
      rows.forEach(function (row) {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
      });
    });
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
    });
  </script>
</body>

</html>