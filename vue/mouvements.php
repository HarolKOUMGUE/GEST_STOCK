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
require_once '../controller/mouvement.php';
// $editMouvement est maintenant disponible ici

// Afficher le modal en fonction de $_SESSION si nécessaire
$showSuccessModal = isset($_GET['success']) && ($_GET['success'] === 'entree' || $_GET['success'] === 'sortie');
$showErrorModal = isset($_SESSION['mouvement_erreur']);
$showStockErrorModal = isset($_SESSION['stock_error']); // Nouveau modal pour erreur de stock
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Mouvements de stock</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/mouvement.css">
  <link rel="stylesheet" href="../css/article.css">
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
            <li>Gestion du stock</li>
          </a>
          <a href="mouvements.php">
            <li class="active">Mouvements</li>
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
    <span class="page-title">Mouvements de stock</span>
    <div class="main-header-right">
      <input type="text" id="searchInput" class="searchbar" placeholder="Recherche...">
      <span class="user-name">
        <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Utilisateur' ?>
        <span style="font-size:0.9em;">&#9660;</span>
      </span>
    </div>
  </div>

  <div class="container">
    <div class="main-flex">
      <form method="post" action="../controller/mouvement.php" class="product-form-vertical">
        <?php if ($editMouvement): ?>
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" value="<?= $editMouvement['id'] ?>">
        <?php endif; ?>
        <label>Produit
          <select name="produit_id" required>
            <option value="">Sélectionner un produit</option>
            <?php foreach ($produits as $p): ?>
              <option value="<?= $p['id'] ?>" <?= $editMouvement && $editMouvement['produit_id'] == $p['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['nom']) ?>  <?php if (!empty($p['parfum_nom'])): ?>-<?= htmlspecialchars($p['parfum_nom']) ?><?php endif; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>Type de mouvement
          <select name="type" required>
            <option value="">Sélectionner</option>
            <option value="entree" <?= ($editMouvement && $editMouvement['type'] == 'entree') ? 'selected' : '' ?>>Entrée
            </option>
            <option value="sortie" <?= ($editMouvement && $editMouvement['type'] == 'sortie') ? 'selected' : '' ?>>Sortie
            </option>
          </select>
        </label>

        <label>Quantité
          <input type="number" name="quantite" min="1" required
            value="<?= $editMouvement ? $editMouvement['quantite'] : '' ?>">
        </label>

        <label>Date
          <input type="datetime-local" name="date" required
            value="<?= $editMouvement ? date('Y-m-d\TH:i', strtotime($editMouvement['date_mouvement'])) : '' ?>">
        </label>

        <label for="date_production">Date de production
          <input type="date" name="date_production"
            value="<?= $editMouvement && $editMouvement['type'] === 'entree' ? date('Y-m-d', strtotime($editMouvement['date_production'])) : '' ?>">
        </label>

        <label for="date_expiration">Date d'expiration
          <input type="date" name="date_expiration"
            value="<?= $editMouvement && $editMouvement['type'] === 'entree' ? date('Y-m-d', strtotime($editMouvement['date_expiration'] ?? '')) : '' ?>">
        </label>

        <label for="emplacement">Emplacement
          <input type="text" name="emplacement" placeholder="Entrepôt, rayon..."
            value="<?= $editMouvement ? htmlspecialchars($editMouvement['emplacement'] ?? '') : '' ?>">
        </label>

        <label>Commentaire
          <input type="text" name="commentaire"
            value="<?= $editMouvement ? htmlspecialchars($editMouvement['commentaire']) : '' ?>">
        </label>

        <button type="submit"><?= $editMouvement ? 'Mettre à jour' : 'Valider' ?></button>
        <?php if ($editMouvement): ?>
          <button type="button" class="cancel-btn visible"
            onclick="window.location.href='mouvements.php'">Annuler</button>
        <?php endif; ?>
      </form>

      <div class="history-section">
        <h3>Historique des mouvements</h3>
        <div class="table-wrapper">
          <table id="mainTable">
            <thead>
              <tr>
                <th>Produit</th>
                <th>Type</th>
                <th>Quantité</th>
                <th>Date</th>
                <th>Commentaire</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($mouvements as $m): ?>
                <tr>
                  <td><?= htmlspecialchars($m['produit']) ?><?php if (!empty($m['parfum'])): ?> -
                      <?= htmlspecialchars($m['parfum']) ?>  <?php endif; ?></td>
                  <td><?= $m['type'] ?></td>
                  <td><?= $m['quantite'] ?></td>
                  <td><?= htmlspecialchars($m['date_mouvement']) ?></td>
                  <td><?= htmlspecialchars($m['commentaire']) ?></td>
                  <td>
                    <a href="mouvements.php?edit=<?= $m['id'] ?>" class="edit" title="Modifier"><i
                        class="fa-solid fa-pen"></i></a>
                    <a href="../controller/mouvement.php?delete=<?= $m['id'] ?>" class="delete" title="Supprimer"
                      onclick="return confirm('Supprimer ce mouvement ?');"><i class="fa-solid fa-trash"></i></a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <?php if ($showSuccessModal): ?>
    <div id="successModal" class="modal">
      <div class="modal-content">
        <span class="close" id="closeModal">&times;</span>
        <p>
          <?php
          if (isset($_GET['success']) && $_GET['success'] === 'entree') {
            echo "Succès : L'entrée de stock a été enregistrée avec succès !";
          } elseif (isset($_GET['success']) && $_GET['success'] === 'sortie') {
            echo "Succès : La sortie de stock a été effectuée avec succès !";
          }
          ?>
        </p>
      </div>
    </div>
    <?php unset($_GET['success']); // Effacer après affichage ?>
  <?php endif; ?>

  <?php if ($showErrorModal): ?>
    <div id="errorModal" class="modal">
      <div class="modal-content">
        <span class="close" id="closeModal">&times;</span>
        <p><?= htmlspecialchars($_SESSION['mouvement_erreur']) ?></p>
      </div>
    </div>
    <?php unset($_SESSION['mouvement_erreur']); // Effacer après affichage ?>
  <?php endif; ?>

  <?php if ($showStockErrorModal): ?>
    <div id="stockErrorModal" class="modal" style="display: block;">
      <div class="modal-content">
        <span class="close" id="closeStockModal">&times;</span>
        <p><?= htmlspecialchars($_SESSION['stock_error']) ?></p>
        <button type="button" id="okStockBtn">OK</button>
      </div>
    </div>
    <?php unset($_SESSION['stock_error']); // Effacer après affichage ?>
  <?php endif; ?>

  <?php if (isset($_GET['deleted'])): ?>
    <div id="deletedModal" class="modal" style="display: block;">
      <div class="modal-content">
        <span class="close" id="closeDeletedModal">&times;</span>
        <p>Le mouvement a été supprimé avec succès.</p>
        <button type="button" id="okDeletedBtn">OK</button>
      </div>
    </div>
  <?php endif; ?>

  <script>
    // Filtre dynamique du tableau
    document.getElementById('searchInput').addEventListener('keyup', function () {
      let filter = this.value.toLowerCase();
      let rows = document.querySelectorAll('#mainTable tbody tr');
      rows.forEach(function (row) {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
      });
    });

    document.addEventListener('DOMContentLoaded', function () {
      var modals = document.querySelectorAll('.modal');
      var closeButtons = document.querySelectorAll('.close');
      var okStockBtn = document.getElementById('okStockBtn');
      var okDeletedBtn = document.getElementById('okDeletedBtn');

      modals.forEach(function (modal) {
        closeButtons.forEach(function (closeBtn) {
          closeBtn.onclick = function () {
            modal.style.display = "none";
          };
        });
        window.onclick = function (event) {
          if (event.target == modal) {
            modal.style.display = "none";
          }
        };
      });

      if (okStockBtn) {
        okStockBtn.onclick = function () {
          document.getElementById('stockErrorModal').style.display = "none";
        };
      }

      if (okDeletedBtn) {
        okDeletedBtn.onclick = function () {
          document.getElementById('deletedModal').style.display = "none";
          window.location.href = "mouvements.php"; // Nettoie l'URL
        };
      }
      var closeDeletedModal = document.getElementById('closeDeletedModal');
      if (closeDeletedModal) {
        closeDeletedModal.onclick = function () {
          document.getElementById('deletedModal').style.display = "none";
          window.location.href = "mouvements.php";
        };
      }
      // Afficher le modal automatiquement s'il est présent (redondant avec HTML mais pour sécurité)
      modals.forEach(function (modal) {
        if (modal.style.display === "block") {
          modal.style.display = "block"; // Force l'affichage
        }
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

    document.addEventListener('DOMContentLoaded', function () {
      const typeSelect = document.querySelector('select[name="type"]');
      const dateProdLabel = document.querySelector('label[for="date_production"]') || document.querySelector('label:has([name="date_production"])');
      const dateExpLabel = document.querySelector('label[for="date_expiration"]') || document.querySelector('label:has([name="date_expiration"])');
      const emplacementLabel = document.querySelector('label[for="emplacement"]') || document.querySelector('label:has([name="emplacement"])');

      function toggleFields() {
        const isSortie = typeSelect.value === 'sortie';
        if (dateProdLabel) {
          dateProdLabel.style.display = isSortie ? 'none' : '';
          const input = dateProdLabel.querySelector('input');
          if (input) input.required = !isSortie;
        }
        if (dateExpLabel) {
          dateExpLabel.style.display = isSortie ? 'none' : '';
          const input = dateExpLabel.querySelector('input');
          if (input) input.required = !isSortie;
        }
        if (emplacementLabel) emplacementLabel.style.display = isSortie ? 'none' : '';
      }

      typeSelect.addEventListener('change', toggleFields);
      toggleFields(); // Initial au chargement
    });
  </script>
</body>

</html>