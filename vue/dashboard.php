<?php
// Vérification de session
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

require_once '../controller/user.php';
require_once '../controller/dashboard_controller.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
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
        <li class="active"><span>🏠</span> Dashboard</li>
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
  <div class="main">
    <div class="main-header">
      <button class="menu-btn">&#9776;</button>
      <h2>Dashboard</h2>
      <input type="text" class="search" placeholder="Recherche...">
      <div class="user-dropdown">
        <span class="user-name">
          <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Utilisateur' ?>
          <span style="font-size:0.9em;">&#9660;</span>
        </span>
      </div>
    </div>
    <div class="dashboard-cards">
      <div class="card">
        <div>achats</div>
        <div>
          <i class="fa-solid fa-cart-plus card-icon green"></i>
          <?= number_format($totalCommandes, 2, ',', ' ') ?> F
        </div>
        <div class="card-footer">↑ Depuis hier</div>
      </div>
      <div class="card">
        <div>Vente</div>
        <div>
          <i class="fa-solid fa-cash-register card-icon green"></i>
          <?= number_format($totalVentes, 2, ',', ' ') ?> F
        </div>
        <div class="card-footer">↑ Depuis hier</div>
      </div>
      <div class="card">
        <div>Profit</div>
        <div>
          <i class="fa-solid fa-coins card-icon yellow"></i>
          <?= number_format($profit, 2, ',', ' ') ?> F
        </div>
        <div class="card-footer">↑ Depuis hier</div>
      </div>
      <div class="card">
        <div>Revenu</div>
        <div>
          <i class="fa-solid fa-money-bill-trend-up card-icon red"></i>
          <?= number_format($revenuJour, 2, ',', ' ') ?> F
        </div>
        <div class="card-footer" style="color:#e74c3c;">↓ Aujourd'hui</div>
      </div>
      <div class="card">
        <div>Crédits en cours</div>
        <div>
          <i class="fa-solid fa-credit-card card-icon blue"></i>
          <?= number_format($totalCredits, 2, ',', ' ') ?> F
        </div>
        <div class="card-footer">Clients à relancer</div>
      </div>
    </div>
    <div class="dashboard-row">
      <div class="dashboard-table">
        <h3>Vente recentes</h3>
        <table>
          <tr>
            <th>Date</th>
            <th>Client</th>
            <th>Produit</th>
            <th>Prix</th>
          </tr>
          <?php foreach ($ventesRecentes as $v): ?>
            <tr>
              <td><?= date('d M Y', strtotime($v['date_vente'])) ?></td>
              <td><?= htmlspecialchars($v['client']) ?></td>
              <td>
                <?= htmlspecialchars($v['produit']) ?>
                <?php if (!empty($v['parfum_nom'])): ?>-<?= htmlspecialchars($v['parfum_nom']) ?><?php endif; ?>
              </td>
              <td><?= number_format($v['prix_total'], 2, ',', ' ') ?> F</td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
      <div class="dashboard-table">
        <h3>Produit le plus vendu</h3>
        <table>
          <?php foreach ($topProduits as $p): ?>
            <tr>
              <td>
                <?= htmlspecialchars($p['nom']) ?>
                <?php if (!empty($p['parfum_nom'])): ?>-<?= htmlspecialchars($p['parfum_nom']) ?><?php endif; ?>
              </td>
              <td><?= number_format($p['total'], 0, ',', ' ') ?> F</td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
    <table class="table-mois">
      <h3 style="color:#162447">Historiques mensuels</h3>
      <thead>
        <tr>
          <th style="background-color:#163a7d; color:white;">Mois</th>
          <th style="background-color:#163a7d; color:white;">Commandes</th>
          <th style="background-color:#163a7d; color:white;">Ventes</th>
          <th style="background-color:#163a7d; color:white;">Profit</th>
          <th style="background-color:#163a7d; color:white;">Revenu</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($statsParMois as $mois => $stat): ?>
          <tr>
            <td><?= htmlspecialchars($mois) ?></td>
            <td><?= number_format($stat['commandes'], 2, ',', ' ') ?> F</td>
            <td><?= number_format($stat['ventes'], 2, ',', ' ') ?> F</td>
            <td><?= number_format($stat['profit'], 2, ',', ' ') ?> F</td>
            <td><?= number_format($stat['revenu'], 2, ',', ' ') ?> F</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- Tableau des revenus journaliers de la semaine -->
    <table class="table-mois">
      <h3 style="color:#162447">Revenu journalier de la semaine</h3>
      <thead>
        <tr>
          <th style="background-color:#163a7d; color:white;">Jour</th>
          <th style="background-color:#163a7d; color:white;">Revenu</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($joursSemaine as $date => $info): ?>
          <tr>
            <td><?= htmlspecialchars($info['jour']) ?></td>
            <td><?= number_format($info['revenu'], 2, ',', ' ') ?> F</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <script>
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

      // Gestion du bouton menu sur mobile
      const menuBtn = document.querySelector('.menu-btn');
      const sidebar = document.querySelector('.sidebar');
      menuBtn.addEventListener('click', function () {
        sidebar.classList.toggle('open');
      });
    });
  </script>
</body>

</html>