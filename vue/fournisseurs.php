<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: connexion.php');
  exit;
}
if (isset($_SESSION['role']) && $_SESSION['role'] === 'gestionnaire_stock') {
  header('Location: stocks.php');
  exit;
}
if (isset($_SESSION['role']) && $_SESSION['role'] === 'commercial') {
  header('Location: stocks.php');
  exit;
}
if (isset($_SESSION['role']) && $_SESSION['role'] === 'magasinier') {
  header('Location: mouvements.php');
  exit;
}

require_once '../controller/fournisseur.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Gestion des Fournisseurs</title>
  <link rel="stylesheet" href="../css/fournisseur.css">
  <link rel="stylesheet" href="../css/styles.css">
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
            <li>Gestion des commandes</li>
          </a>
          <a href="fournisseurs.php">
            <li class="active">Fournisseurs</li>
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
    <h1>Gestion des Fournisseurs</h1>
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
      <form class="fournisseur-form-vertical" method="post" action="../controller/fournisseur.php">
        <input type="hidden" name="action" value="<?= isset($_GET['edit']) ? 'edit' : 'add' ?>">
        <?php if (isset($_GET['edit'])):
          $editId = intval($_GET['edit']);
          $editF = null;
          foreach ($fournisseurs as $f) {
            if ($f['id'] == $editId)
              $editF = $f;
          }
          ?>
          <input type="hidden" name="id" value="<?= $editF['id'] ?>">
        <?php endif; ?>
        <label>Nom du fournisseur
          <input type="text" name="nom" required value="<?= isset($editF) ? htmlspecialchars($editF['nom']) : '' ?>">
        </label>
        <label>Contact
          <input type="text" name="contact" required
            value="<?= isset($editF) ? htmlspecialchars($editF['contact']) : '' ?>">
        </label>
        <button type="submit"><?= isset($editF) ? 'Modifier' : 'Ajouter' ?></button>
        <?php if (isset($editF)): ?>
          <button type="button" class="cancel-btn visible"
            onclick="window.location.href='fournisseurs.php'">Annuler</button>
        <?php endif; ?>
      </form>
      <table class="fournisseur-table" id="mainTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Contact</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($fournisseurs as $f): ?>
            <tr>
              <!-- <td><?= $f['id'] ?></td> -->
              <td><?= 'FOUR' . $f['id'] ?></td>
              <td><?= htmlspecialchars($f['nom']) ?></td>
              <td><?= htmlspecialchars($f['contact']) ?></td>
              <td>
                <a href="fournisseurs.php?edit=<?= $f['id'] ?>" class="edit"><i class="fa-solid fa-pen"></i></a>
                <a href="../controller/fournisseur.php?delete=<?= $f['id'] ?>" class="delete"
                  onclick="return confirm('Supprimer ce fournisseur ?');"><i class="fa-solid fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert-success">
      <?= htmlspecialchars($_SESSION['success']) ?>
      <?php unset($_SESSION['success']); ?>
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
    document.addEventListener('DOMContentLoaded', function () {
      const submenuIds = ['stockMenu', 'articlesMenu', 'commandesMenu', 'ventesMenu', 'usersMenu'];
      submenuIds.forEach(function (menuId) {
        var menu = document.getElementById(menuId);
        if (menu) {
          menu.addEventListener('click', function (e) {
            // On déroule le sous-menu sur n'importe quel clic dans le <li>
            menu.classList.toggle('open');
            // Ferme les autres sous-menus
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

      // Ferme tous les sous-menus si on clique ailleurs
      document.addEventListener('click', function (e) {
        submenuIds.forEach(function (menuId) {
          var menu = document.getElementById(menuId);
          if (menu) menu.classList.remove('open');
        });
      });

      // Empêche la fermeture si on clique dans le sous-menu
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