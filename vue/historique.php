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
require_once '../model/db.php';

$logs = [];
try {
  $logs = $pdo->query("SELECT * FROM historique_operations ORDER BY date_heure DESC")->fetchAll(PDO::FETCH_ASSOC);
  file_put_contents('log_debug.txt', date('Y-m-d H:i:s') . " - Logs récupérés: " . print_r($logs, true) . "\n", FILE_APPEND);
} catch (PDOException $e) {
  file_put_contents('log_errors.txt', date('Y-m-d H:i:s') . " - Erreur dans historique.php: " . $e->getMessage() . "\n", FILE_APPEND);
  echo "<p style='color: red;'>Erreur : Impossible de récupérer les logs. Veuillez contacter l'administrateur.</p>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Historique des opérations</title>
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
  <link rel="stylesheet" href="../css/historique.css">
  <link rel="stylesheet" href="../css/styles.css">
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
            <li class="active">Historiques des operations</li>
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
  <div class="container">
    <div class="main-header">
      <button class="menu-btn">&#9776;</button>
      <input type="text" class="search" placeholder="Recherche...">
      <div class="user-dropdown">
        <span class="user-name">
          <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Utilisateur' ?>
          <span style="font-size:0.9em;">&#9660;</span>
        </span>
      </div>
    </div>
    <h1>Historique des opérations</h1>
    <table>
      <thead>
        <tr>
          <th>Date & Heure</th>
          <th>Utilisateur</th>
          <th>Page</th>
          <th>Opération</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td><?= htmlspecialchars($log['date_heure']) ?></td>
            <td><?= htmlspecialchars($log['utilisateur_nom']) ?></td>
            <td><?= htmlspecialchars($log['page']) ?></td>
            <td><?= htmlspecialchars($log['operation']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const menuBtn = document.querySelector('.menu-btn');
      const sidebar = document.querySelector('.sidebar');
      menuBtn.addEventListener('click', function () {
        sidebar.classList.toggle('active');
      });

      document.querySelector('.search').addEventListener('keyup', function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('table tbody tr');
        rows.forEach(function (row) {
          let text = row.textContent.toLowerCase();
          row.style.display = text.includes(filter) ? '' : 'none';
        });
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