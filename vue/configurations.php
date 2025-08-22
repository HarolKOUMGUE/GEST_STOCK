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
require_once '../controller/config.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Configuration - StockMaster</title>
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../css/styles.css">
  <link rel="stylesheet" href="../css/config.css">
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
            <li>Gestion des Achats</li>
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
        <li class="active"><span>⚙️</span> Configuration</li>
      </a>
    </ul>
    <div class="sidebar-footer">
      <a href="../vue/connexion.php"><span>🚪</span> Déconnexion</a>
    </div>
  </div>


  <div class="container">
    <h1>Configuration</h1>
    <?php
    if (isset($_SESSION['config_success'])) {
      echo '<div class="alert-success" style="background:#e6ffed;color:#1a7f37;padding:10px 20px;border-radius:6px;margin:20px 0;text-align:center;">' . htmlspecialchars($_SESSION['config_success']) . '</div>';
      unset($_SESSION['config_success']);
    }
    if (isset($_SESSION['config_error'])) {
      echo '<div class="alert-error" style="background:#ffeaea;color:#b30000;padding:10px 20px;border-radius:6px;margin:20px 0;text-align:center;">' . htmlspecialchars($_SESSION['config_error']) . '</div>';
      unset($_SESSION['config_error']);
    }
    ?>
    <form action="../controller/save_config.php" method="POST">
      <div class="form-group">
        <label for="devise">Devise utilisée</label>
        <select name="devise" id="devise">
          <option value="F">Franc CFA (F)</option>
          <option value="$">Dollar ($)</option>
          <option value="€">Euro (€)</option>
        </select>
      </div>

      <div class="form-group">
        <label for="format_date">Format de la date</label>
        <select name="format_date" id="format_date">
          <option value="d/m/Y">JJ/MM/AAAA</option>
          <option value="m/d/Y">MM/JJ/AAAA</option>
          <option value="Y-m-d">AAAA-MM-JJ</option>
        </select>
      </div>

      <div class="form-group">
        <label for="format_heure">Format de l'heure</label>
        <select name="format_heure" id="format_heure">
          <option value="H:i">24 heures (HH:mm)</option>
          <option value="h:i A">12 heures (hh:mm AM/PM)</option>
        </select>
      </div>

      <input type="submit" value="Enregistrer les modifications">
    </form>
  </div>

  <script>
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