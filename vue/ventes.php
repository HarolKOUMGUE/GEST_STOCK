<?php
session_start();
date_default_timezone_set('Africa/Douala');

if (!isset($_SESSION['user_id'])) {
  header('Location: connexion.php');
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
require_once '../controller/user.php';
require_once '../controller/vente.php';
require_once '../controller/config.php';

// Correction : garantir que $produits et $ventes existent
if (!isset($produits) || !is_array($produits))
  $produits = [];
if (!isset($ventes) || !is_array($ventes))
  $ventes = [];

$editVente = null;
if (isset($_GET['edit'])) {
  $id = intval($_GET['edit']);
  foreach ($ventes as $v) {
    if ($v['id'] == $id) {
      $editVente = $v;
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
  <title>Gestion des Ventes</title>
  <link rel="stylesheet" href="../css/article.css">
  <link rel="stylesheet" href="../css/vente.css">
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
            <li class="active">Ventes</li>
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
    <button class="menu-btn">&#9776;</button>
    <div class="main-header-left">
      <span class="page-title">Gestion des ventes</span>
    </div>
    <div class="main-header-right">
      <input type="text" class="header-search" id="searchInput" placeholder="Recherche...">
      <button id="calcBtn" title="Calculatrice"
        style="background:none;border:none;cursor:pointer;font-size:1.4em;vertical-align:middle;">
        <i class="fa fa-calculator"></i>
      </button>
      <span class="user-name">
        <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Utilisateur' ?>
        <span style="font-size:0.9em;">&#9660;</span>
      </span>
    </div>
  </div>
  <div class="container">
    <h2>Renseignez les informations de la vente</h2>
    <form class="vente-form" method="post" action="../controller/vente.php">
      <div class="vente-info">
        <label>Client
          <input type="text" name="client" placeholder="Nom du client" required
            value="<?= $editVente ? htmlspecialchars($editVente['client']) : '' ?>">
        </label>
        <label>Date de vente
          <input type="datetime-local" name="date_vente" required
            value="<?= $editVente ? date('Y-m-d\TH:i', strtotime($editVente['date_vente'])) : date('Y-m-d\TH:i') ?>">
        </label>
        <label>Catégorie de client
          <select name="categorie_client" required>
            <option value="">Sélectionner</option>
            <option value="standard" <?= ($editVente && isset($editVente['categorie_client']) && $editVente['categorie_client'] == 'standard') ? 'selected' : '' ?>>Standard</option>
            <option value="boutiquier" <?= ($editVente && isset($editVente['categorie_client']) && $editVente['categorie_client'] == 'boutiquier') ? 'selected' : '' ?>>Boutiquier</option>
            <option value="restaurant" <?= ($editVente && isset($editVente['categorie_client']) && $editVente['categorie_client'] == 'restaurant') ? 'selected' : '' ?>>Restaurant</option>
            <option value="supermarche" <?= ($editVente && isset($editVente['categorie_client']) && $editVente['categorie_client'] == 'supermarche') ? 'selected' : '' ?>>Supermarché</option>
          </select>
        </label>
        <label style="margin-top:10px;display:inline-block;">
          <input type="checkbox" name="vente_credit" value="1" <?= ($editVente && isset($editVente['vente_credit']) && $editVente['vente_credit'] == 1) ? 'checked' : '' ?>>
          Vente à crédit (dépôt-vente)
        </label>
      </div>
      <div class="vente-produits">
        <table id="produitsTable">
          <thead>
            <tr>
              <th>Produit</th>
              <th>Quantité</th>
              <th>Prix unitaire</th>
              <th>Remise</th>
              <th>Prix total</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php
            $produitsVente = $editVente ? $editVente['produits'] : [[]];
            foreach ($produitsVente as $idx => $prod):
              ?>
              <tr>
                <td>
                  <select name="produit_id[]" required onchange="updatePrixUnitaire(this)">
                    <option value="">Sélectionner</option>
                    <?php foreach ($produits as $p): ?>
                      <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix_unitaire'] ?>" <?= isset($prod['nom']) && $p['nom'] == $prod['nom'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nom']) ?>
                        <?php if (!empty($p['parfum_nom'])): ?>-<?= htmlspecialchars($p['parfum_nom']) ?><?php endif; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </td>
                <td>
                  <input type="number" name="quantite[]" min="1"
                    value="<?= isset($prod['quantite']) ? $prod['quantite'] : 1 ?>" required
                    onchange="updatePrixTotal(this)">
                </td>
                <td>
                  <input type="number" name="prix_unitaire[]" min="0" step="0.01"
                    value="<?= isset($prod['prix_unitaire']) ? $prod['prix_unitaire'] : '' ?>" required
                    onchange="updatePrixTotal(this)">
                </td>
                <td>
                  <input type="number" name="remise[]" min="0" value="<?= isset($prod['remise']) ? $prod['remise'] : 0 ?>"
                    style="width:70px;" onchange="updatePrixTotal(this)">
                </td>
                <td>
                  <input type="number" name="prix_total[]" min="0" step="0.01"
                    value="<?= isset($prod['prix_total']) ? $prod['prix_total'] : '' ?>" required readonly>
                </td>
                <td>
                  <button type="button" class="remove-btn" onclick="removeRow(this)">🗑️</button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <button type="button" id="addRowBtn">+ Ajouter un produit</button>
        <div class="total-general">
          Total général : <span id="totalGeneral">0</span> F
          <a href="../controller/export_ventes.php" class="submit-btn"
            style="margin-bottom:12px; margin-left:25%;">Exporter les ventes</a>
        </div>
      </div>
      <button type="submit" name="action" value="<?= $editVente ? 'edit' : 'add' ?>" class="submit-btn">
        <?= $editVente ? 'Modifier la vente' : '+ Ajouter la vente' ?>
      </button>
      <?php if ($editVente): ?>
        <input type="hidden" name="vente_id" value="<?= $editVente['id'] ?>">
        <a href="ventes.php" class="submit-btn"
          style="background: #ff4d4f; margin-top: 10px; width: 94%; text-align: center; text-decoration: none; color: #fff;">Annuler</a>
      <?php endif; ?>
    </form>

    <table class="product-table" id="mainTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Client</th>
          <th>Date de vente</th>
          <th>Produits</th>
          <th>Total vente</th>
          <th>Catégorie client</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($ventes as $id => $vente): ?>
          <tr>
            <td><?= 'VEN' . $vente['id'] ?></td>
            <td><?= htmlspecialchars($vente['client']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($vente['date_vente'])) ?></td>
            <td>
              <?php if (!empty($vente['produits'])): ?>
                <table style="width:100%; border-collapse:collapse; background:#f8fafc;">
                  <thead>
                    <tr style="background:#e3e8f0;">
                      <th style="padding:4px 8px;">Produit</th>
                      <th style="padding:4px 8px;">Quantité</th>
                      <th style="padding:4px 8px;">Prix unitaire</th>
                      <th style="padding:4px 8px;">Remise</th>
                      <th style="padding:4px 8px;">Prix total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($vente['produits'] as $prod): ?>
                      <tr>
                        <td style="padding:4px 8px;"><?= htmlspecialchars($prod['nom']) ?>
                          <?php if (!empty($prod['parfum'])): ?>
                            - <?= htmlspecialchars($prod['parfum']) ?>
                          <?php endif; ?>
                        </td>
                        <td style="padding:4px 8px;"><?= $prod['quantite'] ?></td>
                        <td style="padding:4px 8px;"><?= number_format($prod['prix_unitaire'], 2, ',', ' ') ?> F</td>
                        <td style="padding:4px 8px;">
                          <?= isset($prod['remise']) ? number_format($prod['remise'], 2, ',', ' ') : '0,00' ?> F
                        </td>
                        <td style="padding:4px 8px;"><?= number_format($prod['prix_total'], 2, ',', ' ') ?> F</td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              <?php else: ?>
                <em>Aucun produit</em>
              <?php endif; ?>
            </td>
            <td>
              <b>
                <?php
                $total = array_sum(array_column($vente['produits'], 'prix_total'));
                echo number_format($total, 2, ',', ' ') . ' F';
                ?>
              </b>
            </td>
            <td><?= isset($vente['categorie_client']) ? ucfirst($vente['categorie_client']) : 'Standard' ?></td>
            <td>
              <a href="?edit=<?= $id ?>" class="edit" title="Modifier">
                <i class="fa fa-edit"></i>
              </a>
              <a href="../controller/vente.php?delete=<?= $id ?>" class="delete" title="Supprimer"
                onclick="return confirm('Supprimer cette vente ?')">
                <i class="fa fa-trash"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Mini Calculatrice -->
  <div id="miniCalculator"
    style="display:none;position:absolute;top:70px;right:60px;z-index:9999;background:#fff;border-radius:8px;box-shadow:0 2px 16px #0002;padding:16px;width:220px;">
    <div style="font-weight:600;margin-bottom:8px;">Calculatrice</div>
    <input type="text" id="calcDisplay" readonly
      style="width:93%;height:36px;background:#aeb6bd;color:#222;font-size:1.2em;text-align:right;border-radius:5px;border:none;margin-bottom:8px;padding:4px 8px;">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px;">
      <button class="calc-btn" data-action="ac" style="background:#b71c1c;color:#fff;">AC</button>
      <button class="calc-btn" data-action="ce" style="background:#f39c12;color:#fff;">CE</button>
      <button class="calc-btn" data-value="%" style="background:#e0e0e0;">%</button>
      <button class="calc-btn" data-value="/" style="background:#e0e0e0;">÷</button>
      <button class="calc-btn" data-value="7">7</button>
      <button class="calc-btn" data-value="8">8</button>
      <button class="calc-btn" data-value="9">9</button>
      <button class="calc-btn" data-value="*" style="background:#e0e0e0;">×</button>
      <button class="calc-btn" data-value="4">4</button>
      <button class="calc-btn" data-value="5">5</button>
      <button class="calc-btn" data-value="6">6</button>
      <button class="calc-btn" data-value="-" style="background:#e0e0e0;">-</button>
      <button class="calc-btn" data-value="1">1</button>
      <button class="calc-btn" data-value="2">2</button>
      <button class="calc-btn" data-value="3">3</button>
      <button class="calc-btn" data-value="+" style="background:#e0e0e0;">+</button>
      <button class="calc-btn" data-value="0" style="grid-column:span 2;">0</button>
      <button class="calc-btn" data-value=".">.</button>
      <button class="calc-btn" data-action="eq" style="background:#16a34a;color:#fff;grid-column:span 1;">=</button>
    </div>
  </div>

  <div id="successModal" class="modal" style="display:none;">
    <div class="modal-content">
      <span class="close" id="closeModal">&times;</span>
      <h3 id="successTitle"></h3>
      <p id="successMessage"></p>
      <button id="okBtn">OK</button>
    </div>
  </div>

  <div id="errorModal" class="modal" style="display:none;">
    <div class="modal-content">
      <span class="close" id="closeErrorModal">&times;</span>
      <h3>Erreur</h3>
      <p id="errorMessage"></p>
      <button id="okErrorBtn">OK</button>
    </div>
  </div>

  <script>
    var searchInput = document.getElementById('searchInput');
    if (searchInput) {
      searchInput.addEventListener('keyup', function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#mainTable tbody tr');
        rows.forEach(function (row) {
          let text = row.textContent.toLowerCase();
          row.style.display = text.includes(filter) ? '' : 'none';
        });
      });
    }
  </script>
  <script>
    // Associe chaque produit à son prix unitaire
    const produitsPrix = {};
    <?php foreach ($produits as $p): ?>
      produitsPrix[<?= $p['id'] ?>] = <?= $p['prix_unitaire'] ?>;
    <?php endforeach; ?>

    // Fonction pour mettre à jour le prix unitaire
    function updatePrixUnitaire(select) {
      const row = select.closest('tr');
      const id = select.value;
      const prixUnitaireInput = row.querySelector('input[name="prix_unitaire[]"]');
      if (id && produitsPrix[id] !== undefined) {
        prixUnitaireInput.value = produitsPrix[id];
      } else {
        prixUnitaireInput.value = '';
      }
      updatePrixTotal(row.querySelector('input[name="quantite[]"]'));
    }

    // Met à jour le prix total si quantité, prix unitaire ou remise change
    function updatePrixTotal(input) {
      const row = input.closest('tr');
      const qte = parseFloat(row.querySelector('input[name="quantite[]"]').value) || 0;
      const pu = parseFloat(row.querySelector('input[name="prix_unitaire[]"]').value) || 0;
      const remise = parseFloat(row.querySelector('input[name="remise[]"]').value) || 0;
      const total = (qte * pu) - remise;
      row.querySelector('input[name="prix_total[]"]').value = total.toFixed(2);
      updateTotalGeneral();
    }

    // Met à jour le total général
    function updateTotalGeneral() {
      let total = 0;
      document.querySelectorAll('input[name="prix_total[]"]').forEach(input => {
        total += parseFloat(input.value) || 0;
      });
      document.getElementById('totalGeneral').textContent = total.toLocaleString('fr-FR', { minimumFractionDigits: 2 });
    }

    // Ajoute une nouvelle ligne de produit
    const addRowBtn = document.getElementById('addRowBtn');
    if (addRowBtn) {
      addRowBtn.addEventListener('click', function () {
        const table = document.getElementById('produitsTable').getElementsByTagName('tbody')[0];
        const newRow = table.rows[0].cloneNode(true);
        newRow.querySelectorAll('input').forEach(input => input.value = '');
        newRow.querySelector('select').selectedIndex = 0;
        table.appendChild(newRow);

        // Ajoute l'écouteur d'événements à la nouvelle ligne
        newRow.querySelector('select[name="produit_id[]"]').addEventListener('change', function () {
          updatePrixUnitaire(this);
          updateProduitSelects();
        });
        newRow.querySelector('input[name="quantite[]"]').addEventListener('input', function () {
          updatePrixTotal(this);
        });
        newRow.querySelector('input[name="prix_unitaire[]"]').addEventListener('input', function () {
          updatePrixTotal(this);
        });
        newRow.querySelector('input[name="remise[]"]').addEventListener('input', function () {
          updatePrixTotal(this);
        });
        updateProduitSelects(); // <-- Ajout ici
      });
    }

    // Supprime une ligne de produit
    function removeRow(btn) {
      const row = btn.closest('tr');
      const tbody = row.parentNode;
      if (tbody.rows.length > 1) {
        row.remove();
        updateTotalGeneral();
        updateProduitSelects();
      }
    }

    // Initialise les prix au chargement
    window.onload = function () {
      document.querySelectorAll('tr').forEach(function (row) {
        if (row.querySelector('input[name="quantite[]"]')) {
          updatePrixTotal(row.querySelector('input[name="quantite[]"]'));
        }
      });
      // Ajoute les écouteurs d'événements pour les lignes existantes
      document.querySelectorAll('select[name="produit_id[]"]').forEach(select => {
        select.addEventListener('change', function () {
          updatePrixUnitaire(this);
          updateProduitSelects();
        });
      });
      document.querySelectorAll('input[name="quantite[]"], input[name="prix_unitaire[]"], input[name="remise[]"]').forEach(input => {
        input.addEventListener('input', function () {
          updatePrixTotal(this);
        });
      });
      updateProduitSelects(); // <-- Ajout ici
    };

    // Gestion des sous-menus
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

    // Gestion des modales
    document.addEventListener('DOMContentLoaded', function () {
      // Gestion de la modale de succès
      <?php if (isset($_GET['success'])): ?>
        var modal = document.getElementById('successModal');
        var okBtn = document.getElementById('okBtn');
        var closeBtn = document.getElementById('closeModal');
        if (modal && okBtn && closeBtn) {
          document.querySelector('#successModal h3').textContent = "Ajouté";
          document.querySelector('#successModal p').textContent = "<?= htmlspecialchars(urldecode($_GET['success'])) ?>";
          modal.style.display = 'flex';
          okBtn.onclick = function () { modal.style.display = 'none'; };
          closeBtn.onclick = function () { modal.style.display = 'none'; };
          window.onclick = function (event) {
            if (event.target == modal) { modal.style.display = 'none'; }
          };
        } else {
          console.error('Un ou plusieurs éléments de la modale de succès sont introuvables.');
        }
      <?php endif; ?>

      // Gestion de la modale d'erreur
      <?php if (isset($_GET['error'])): ?>
        console.log('Erreur détectée dans l\'URL : <?= htmlspecialchars(urldecode($_GET['error'])) ?>'); // Débogage
        var modal = document.getElementById('errorModal');
        var errorMessage = document.getElementById('errorMessage');
        var okBtn = document.getElementById('okErrorBtn');
        var closeBtn = document.getElementById('closeErrorModal');
        if (modal && errorMessage && okBtn && closeBtn) {
          errorMessage.textContent = "<?= htmlspecialchars(urldecode($_GET['error'])) ?>";
          modal.style.display = 'flex';
          okBtn.onclick = function () { modal.style.display = 'none'; };
          closeBtn.onclick = function () { modal.style.display = 'none'; };
          window.onclick = function (event) {
            if (event.target == modal) { modal.style.display = 'none'; }
          };
        } else {
          console.error('Un ou plusieurs éléments de la modale d\'erreur sont introuvables.');
        }
      <?php else: ?>
        console.log('Aucune erreur dans l\'URL'); // Débogage
      <?php endif; ?>
    });

    // Gestion du bouton menu sur mobile
    const menuBtn = document.querySelector('.menu-btn');
    const sidebar = document.querySelector('.sidebar');
    menuBtn.addEventListener('click', function () {
      sidebar.classList.toggle('open');
    });

    function updateProduitSelects() {
      // Récupère tous les selects de produits
      const selects = document.querySelectorAll('select[name="produit_id[]"]');
      // Récupère les valeurs déjà sélectionnées
      const selectedValues = Array.from(selects).map(s => s.value).filter(v => v);

      selects.forEach(select => {
        const currentValue = select.value;
        Array.from(select.options).forEach(option => {
          if (option.value === "" || option.value === currentValue) {
            option.disabled = false;
          } else if (selectedValues.includes(option.value)) {
            option.disabled = true;
          } else {
            option.disabled = false;
          }
        });
      });
    }
  </script>

  <!-- Calculatrice -->
  <script>
    document.getElementById('calcBtn').onclick = function (e) {
      e.stopPropagation();
      const calc = document.getElementById('miniCalculator');
      calc.style.display = (calc.style.display === 'none' || !calc.style.display) ? 'block' : 'none';
      // Positionne sous le bouton
      const btnRect = this.getBoundingClientRect();
      calc.style.top = (btnRect.bottom + window.scrollY + 10) + 'px';
      calc.style.right = (window.innerWidth - btnRect.right + 10) + 'px';
    };
    document.addEventListener('click', function (e) {
      const calc = document.getElementById('miniCalculator');
      if (calc && !calc.contains(e.target) && e.target.id !== 'calcBtn') {
        calc.style.display = 'none';
      }
    });

    // Calculatrice JS
    (function () {
      const display = document.getElementById('calcDisplay');
      let current = '';
      let last = '';
      let operator = '';
      let resetNext = false;

      function updateDisplay(val) {
        display.value = val;
      }
      document.querySelectorAll('.calc-btn').forEach(btn => {
        btn.onclick = function () {
          const val = btn.getAttribute('data-value');
          const action = btn.getAttribute('data-action');
          if (action === 'ac') {
            current = '';
            last = '';
            operator = '';
            updateDisplay('');
          } else if (action === 'ce') {
            current = current.slice(0, -1);
            updateDisplay(current);
          } else if (action === 'eq') {
            try {
              let result = eval(current.replace(/÷/g, '/').replace(/×/g, '*'));
              if (typeof result === 'number' && !isNaN(result)) {
                updateDisplay(result);
                current = result.toString();
                resetNext = true;
              }
            } catch {
              updateDisplay('Syntax error');
              current = '';
            }
          } else {
            if (resetNext && !isNaN(val)) {
              current = '';
              resetNext = false;
            }
            current += val;
            updateDisplay(current);
          }
        };
      });
    })();
  </script>
</body>

</html>