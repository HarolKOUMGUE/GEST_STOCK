<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: connexion.php');
  exit;
}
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
require_once '../controller/user.php';
$editUser = null;
if (isset($_GET['edit'])) {
  $id = intval($_GET['edit']);
  foreach ($users as $u) {
    if ($u['id'] == $id) {
      $editUser = $u;
      break;
    }
  }
}
$showSuccessModal = isset($_GET['success']) && ($_GET['success'] === 'add' || $_GET['success'] === 'edit');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Gestion des Utilisateurs</title>
  <link rel="stylesheet" href="../css/article.css">
  <link rel="stylesheet" href="../css/user.css">
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
  <style>
    /* Styles pour le modal */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 1003;
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background: #fff;
      padding: 2rem;
      border-radius: 12px;
      text-align: center;
      max-width: 400px;
      width: 90%;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .modal-content h2 {
      color: #4fd18b;
      font-size: 1.5rem;
      margin-bottom: 1rem;
    }

    .modal-content p {
      color: #0a2259;
      margin-bottom: 1.5rem;
    }

    .modal-content button {
      background: #4fd18b;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 0.7rem 1.5rem;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
    }

    .modal-content button:hover {
      background: #38b87c;
    }
  </style>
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
            <li class="active">Utilisateur</li>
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
      <span class="page-title">Gestion des Utilisateurs</span>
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
      <form class="product-form-vertical" method="post" action="../controller/user.php">
        <input type="hidden" name="action" value="<?= $editUser ? 'edit' : 'add' ?>">
        <?php if ($editUser): ?>
          <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
        <?php endif; ?>
        <label>Nom d'utilisateur
          <input type="text" name="username" placeholder="Nom d'utilisateur" required
            value="<?= $editUser ? htmlspecialchars($editUser['username']) : '' ?>">
        </label>
        <label>Email
          <input type="email" name="email" placeholder="Email" required
            value="<?= $editUser ? htmlspecialchars($editUser['email']) : '' ?>">
        </label>
        <label>Rôle
          <select name="role" required>
            <option value="">Sélectionner un rôle</option>
            <option value="admin" <?= $editUser && $editUser['role'] === 'admin' ? 'selected' : '' ?>>Administrateur
            </option>
            <option value="commercial" <?= $editUser && $editUser['role'] === 'commercial' ? 'selected' : '' ?>>Commercial
            </option>
            <option value="gestionnaire_stock" <?= $editUser && $editUser['role'] === 'gestionnaire_stock' ? 'selected' : '' ?>>Gestionnaire_stock</option>
            <option value="magasinier" <?= $editUser && $editUser['role'] === 'magasinier' ? 'selected' : '' ?>>Magasinier
            </option>
          </select>
        </label>
        <label>Mot de passe
          <input type="password" name="password" placeholder="Mot de passe" <?= $editUser ? '' : 'required' ?>>
          <?php if ($editUser): ?>
            <small>Laisser vide pour ne pas changer le mot de passe</small>
          <?php endif; ?>
        </label>
        <button type="submit">
          <?= $editUser ? '<i class="fa-solid fa-pen"></i> Modifier' : '<i class="fa-solid fa-plus"></i> Ajouter' ?>
        </button>
        <?php if ($editUser): ?>
          <button type="button" class="cancel-btn visible" onclick="window.location.href='users.php'">Annuler</button>
        <?php endif; ?>
      </form>
      <?php if (isset($_GET['error']) && $_GET['error'] === 'duplicate'): ?>
        <div class="login-error" style="color:red;margin-bottom:10px;">
          Cet email ou nom d'utilisateur existe déjà.
        </div>
      <?php endif; ?>
      <table class="product-table" id="mainTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nom d'utilisateur</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><?= 'USER' . $user['id'] ?></td>
              <td><?= htmlspecialchars($user['username']) ?></td>
              <td><?= htmlspecialchars($user['email']) ?></td>
              <td>
                <?php
                if ($user['role'] === 'admin')
                  echo 'Administrateur';
                elseif ($user['role'] === 'commercial')
                  echo 'Commercial';
                elseif ($user['role'] === 'gestionnaire_stock')
                  echo 'Gestionnaire de stock';
                elseif ($user['role'] === 'magasinier')
                  echo 'Magasinier';
                else
                  echo 'Utilisateur';
                ?>
              </td>
              <td>
                <a href="users.php?edit=<?= $user['id'] ?>" class="edit" title="Modifier"><i
                    class="fa-solid fa-pen"></i></a>
                <a href="../controller/user.php?delete=<?= $user['id'] ?>" class="delete" title="Supprimer"
                  onclick="return confirm('Supprimer cet utilisateur ?');"><i class="fa-solid fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal de succès -->
  <div id="successModal" class="modal">
    <div class="modal-content">
      <h2>Succès !</h2>
      <p id="modalMessage"></p>
      <button onclick="closeModal()">OK</button>
    </div>
  </div>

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

      // Gestion du modal de succès
      const modal = document.getElementById('successModal');
      const modalMessage = document.getElementById('modalMessage');
      const showSuccessModal = <?= json_encode($showSuccessModal) ?>;
      if (showSuccessModal) {
        const successType = '<?= isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '' ?>';
        if (successType === 'add') {
          modalMessage.textContent = 'L\'utilisateur a été ajouté avec succès !';
        } else if (successType === 'edit') {
          modalMessage.textContent = 'L\'utilisateur a été modifié avec succès !';
        }
        modal.style.display = 'flex';
        setTimeout(closeModal, 2000); // Ferme automatiquement après 3 secondes
      }

      function closeModal() {
        modal.style.display = 'none';
        // Supprime le paramètre success de l'URL pour éviter que le modal ne réapparaisse au rafraîchissement
        window.history.replaceState({}, document.title, window.location.pathname);
      }
    });
  </script>
</body>

</html>