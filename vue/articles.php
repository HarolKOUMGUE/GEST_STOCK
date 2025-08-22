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

require_once '../controller/user.php';
require_once '../controller/produit.php';

// Par défaut, aucun produit à éditer
$editProduit = null;
$editLots = [];

// Si on clique sur "modifier", on récupère le produit à éditer
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    foreach ($produits as $p) {
        if ($p['id'] == $id) {
            $editProduit = $p;
            break;
        }
    }
    if ($editProduit) {
        $stmt = $pdo->prepare("SELECT * FROM lots WHERE produit_id = ?");
        $stmt->execute([$id]);
        $editLots = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

function produit_a_lot_expire($pdo, $produit_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lots WHERE produit_id = ? AND date_expiration < CURDATE()");
    $stmt->execute([$produit_id]);
    return $stmt->fetchColumn() > 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Produits</title>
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
            <a href="dashboard.php"><li><span>🏠</span> Dashboard</li></a>
            <li class="has-submenu" id="articlesMenu">
                <span>📦</span> Produits
                <span class="submenu-arrow" style="float:right;">&#9662;</span>
                <ul class="submenu">
                    <a href="articles.php"><li class="active">Gestion des produits</li></a>
                    <a href="parfums.php"><li>Parfums</li></a>
                    <a href="categories.php"><li>Catégories</li></a>
                </ul>
            </li>
            <li class="has-submenu" id="commandesMenu">
                <span>📝</span> Achats
                <span class="submenu-arrow" style="float:right;">&#9662;</span>
                <ul class="submenu">
                    <a href="commandes.php"><li>Gestion des achats</li></a>
                    <a href="fournisseurs.php"><li>Fournisseurs</li></a>
                </ul>
            </li>
            <a href="analyses.php"><li><span>📊</span> Analyses</li></a>
            <li class="has-submenu" id="stockMenu">
                <span>📁</span> Stock
                <span class="submenu-arrow" style="float:right;">&#9662;</span>
                <ul class="submenu">
                    <a href="stocks.php"><li>Gestion du stock</li></a>
                    <a href="mouvements.php"><li>Mouvements</li></a>
                    <a href="inventaires.php"><li>Inventaires</li></a>
                    <a href="inventaire_historique.php"><li>Historiques_inventaires</li></a>
                </ul>
            </li>
            <li class="has-submenu" id="ventesMenu">
                <span>💰</span> Ventes
                <span class="submenu-arrow" style="float:right;">&#9662;</span>
                <ul class="submenu">
                    <a href="ventes.php"><li>Ventes</li></a>
                    <a href="facture_pdf.php"><li>Facturation</li></a>
                    <a href="credits.php"><li>Crédits</li></a>
                </ul>
            </li>
            <li class="has-submenu" id="usersMenu">
                <span>👤</span> Utilisateur
                <span class="submenu-arrow" style="float:right;">&#9662;</span>
                <ul class="submenu">
                    <a href="users.php"><li>Utilisateur</li></a>
                    <a href="historique.php"><li>Historiques des operations</li></a>
                </ul>
            </li>
            <a href="configurations.php"><li><span>⚙️</span> Configuration</li></a>
        </ul>
        <div class="sidebar-footer">
            <a href="../vue/connexion.php"><span>🚪</span> Déconnexion</a>
        </div>
    </div>

    <div class="main-header">
        <div class="main-header-left">
            <span class="page-title">Gestion des Produits</span>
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
            <form class="product-form-vertical" method="post" action="../controller/produit.php">
                <input type="hidden" name="action" value="<?= $editProduit ? 'edit' : 'add' ?>">
                <?php if ($editProduit): ?>
                    <input type="hidden" name="id" value="<?= $editProduit['id'] ?>">
                <?php endif; ?>

                <label>Nom du produit
                    <input type="text" name="nom" required value="<?= $editProduit ? htmlspecialchars($editProduit['nom'] ?? '') : '' ?>">
                </label>

                <label>Parfum
                    <select name="parfum_id" required>
                        <option value="">Sélectionner un parfum</option>
                        <?php foreach ($parfums as $parf): ?>
                            <option value="<?= $parf['id'] ?>" <?= ($editProduit && isset($editProduit['parfum_id']) && $editProduit['parfum_id'] == $parf['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($parf['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>Prix unitaire
                    <input type="number" name="prix_unitaire" min="0" step="0.01" required value="<?= $editProduit ? ($editProduit['prix_unitaire'] ?? '') : '' ?>">
                </label>

                <label>Catégorie
                    <select name="categorie_id" required>
                        <option value="">Sélectionner une catégorie</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($editProduit && isset($editProduit['categorie_id']) && $editProduit['categorie_id'] == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>Seuil d'alerte
                    <input type="number" name="seuil_alerte" min="0" value="<?= $editProduit ? htmlspecialchars($editProduit['seuil_alerte'] ?? '') : '' ?>">
                </label>

                <label>Emplacement
                    <input type="text" name="emplacement" value="<?= $editProduit ? htmlspecialchars($editProduit['emplacement'] ?? '') : '' ?>">
                </label>

                <!-- Section pour les lots -->
                <div id="lots-container">
                    <h3>Lots</h3>
                    <?php foreach ($editLots as $index => $lot): ?>
                        <div class="lot-fields">
                            <label>Date de production
                                <input type="date" name="lots[<?= $index ?>][date_production]" required value="<?= $lot['date_production'] ?>">
                            </label>
                            <label>Date d'expiration
                                <input type="date" name="lots[<?= $index ?>][date_expiration]" required value="<?= $lot['date_expiration'] ?>">
                            </label>
                            <label>Quantité
                                <input type="number" name="lots[<?= $index ?>][quantite]" min="1" required value="<?= $lot['quantite'] ?>">
                            </label>
                            <label>Emplacement
                                <input type="text" name="lots[<?= $index ?>][emplacement]" value="<?= htmlspecialchars($lot['emplacement'] ?? '') ?>">
                            </label>
                            <div class="button-group">
                                <input type="hidden" name="lots[<?= $index ?>][id]" value="<?= $lot['id'] ?>">
                                <button type="button" class="remove-lot-btn styled-remove-lot">Supprimer ce lot</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if ($editProduit): ?>
                        <button type="button" id="add-lot-btn" class="add-lot-btn">Ajouter un lot</button>
                    <?php endif; ?>
                </div>

                <button type="submit"><?= $editProduit ? 'Modifier' : 'Ajouter' ?></button>
                <?php if ($editProduit): ?>
                    <div class="button-group">
                        <a href="articles.php" class="btn-cancel" style="display: inline-block; margin-left:10px; color:#fff; background:#888; padding:8px 16px; border-radius:4px; text-decoration:none;">Annuler</a>
                    </div>
                <?php endif; ?>
            </form>
            <table class="product-table" id="productTable">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Prix total</th>
                        <th>Catégorie</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($produits)): ?>
                        <?php foreach ($produits as $produit): ?>
                            <tr data-id="<?= $produit['id'] ?>">
                                <td><?= 'PROD' . $produit['id'] ?></td>
                                <td>
                                    <?= htmlspecialchars($produit['nom_complet'] ?? '') ?>
                                    <?php if (produit_a_lot_expire($pdo, $produit['id'])): ?>
                                        <span class="expired-label" title="Au moins un lot expiré"><i class="fa-solid fa-triangle-exclamation"></i> Expiré</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= number_format($produit['prix_unitaire'], 2, ',', ' ') ?> F</td>
                                <td><?= $produit['quantite'] ?? 0 ?></td>
                                <td><?= number_format($produit['prix_unitaire'] * ($produit['quantite'] ?? 0), 2, ',', ' ') ?> F</td>
                                <td><?= htmlspecialchars($produit['categorie'] ?? '') ?></td>
                                <td>
                                    <a href="articles.php?edit=<?= $produit['id'] ?>" class="edit"><i class="fa-solid fa-pen"></i></a>
                                    <a href="#" class="delete" data-id="<?= $produit['id'] ?>"><i class="fa-solid fa-trash"></i></a>
                                    <a href="lots.php?produit_id=<?= $produit['id'] ?>" class="see-lots-btn">
                                        <i class="fa-solid fa-boxes-stacked"></i> Voir les lots
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align:center;">Aucun produit trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de succès pour l'ajout -->
    <div id="successModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" id="closeSuccessModal">&times;</span>
            <h3>Opération réussie </h3>
            <p id="successMessage"></p>
            <button id="okSuccessBtn">OK</button>
        </div>
    </div>

    <!-- Modal de succès pour la modification -->
    <div id="successEditModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" id="closeSuccessEditModal">&times;</span>
            <h3>Modifié avec succès</h3>
            <p id="successEditMessage"></p>
            <button id="okSuccessEditBtn">OK</button>
        </div>
    </div>

    <!-- Modal d'erreur pour la suppression -->
    <div id="errorModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" id="closeErrorModal">&times;</span>
            <h3>Erreur</h3>
            <p id="errorMessage"></p>
            <button id="okErrorBtn">OK</button>
        </div>
    </div>

    <?php if (!empty($_SESSION['produit_erreur'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const errorModal = document.getElementById('errorModal');
                const errorMessage = document.getElementById('errorMessage');
                const okErrorBtn = document.getElementById('okErrorBtn');
                const closeErrorModal = document.getElementById('closeErrorModal');
                if (errorModal && errorMessage && okErrorBtn && closeErrorModal) {
                    errorMessage.textContent = "<?= addslashes(htmlspecialchars($_SESSION['produit_erreur'])) ?>";
                    errorModal.style.display = 'flex';
                    errorModal.style.justifyContent = 'center';
                    errorModal.style.alignItems = 'center';
                    okErrorBtn.onclick = function() { 
                        errorModal.style.display = 'none';
                        window.location.href = window.location.pathname + (window.location.search.includes('edit') ? '?edit=' + <?= isset($_GET['edit']) ? intval($_GET['edit']) : '0' ?> : '');
                    };
                    closeErrorModal.onclick = function() { 
                        errorModal.style.display = 'none';
                        window.location.href = window.location.pathname + (window.location.search.includes('edit') ? '?edit=' + <?= isset($_GET['edit']) ? intval($_GET['edit']) : '0' ?> : '');
                    };
                    window.onclick = function(event) {
                        if (event.target == errorModal) { 
                            errorModal.style.display = 'none';
                            window.location.href = window.location.pathname + (window.location.search.includes('edit') ? '?edit=' + <?= isset($_GET['edit']) ? intval($_GET['edit']) : '0' ?> : '');
                        }
                    };
                }
                <?php unset($_SESSION['produit_erreur']); ?>
            });
        </script>
    <?php endif; ?>
    <?php if (!empty($_SESSION['produit_succes'])): ?>
        <div class="success-message"><?= $_SESSION['produit_succes']; unset($_SESSION['produit_succes']); ?></div>
    <?php endif; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sidebar sous-menus
        const submenuIds = ['stockMenu', 'articlesMenu', 'commandesMenu', 'ventesMenu', 'usersMenu'];
        submenuIds.forEach(function(menuId) {
            var menu = document.getElementById(menuId);
            if (menu) {
                menu.addEventListener('click', function(e) {
                    menu.classList.toggle('open');
                    submenuIds.forEach(function(otherId) {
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
        document.addEventListener('click', function(e) {
            submenuIds.forEach(function(menuId) {
                var menu = document.getElementById(menuId);
                if (menu) menu.classList.remove('open');
            });
        });

        // Empêche la fermeture si on clique dans le sous-menu
        submenuIds.forEach(function(menuId) {
            var menu = document.getElementById(menuId);
            if (menu) {
                var submenu = menu.querySelector('.submenu');
                if (submenu) {
                    submenu.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                }
            }
        });

        // Recherche dans le tableau produits
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                let filter = this.value.toLowerCase();
                let rows = document.querySelectorAll('#productTable tbody tr');
                rows.forEach(function(row) {
                    let text = row.textContent.toLowerCase();
                    row.style.display = text.includes(filter) ? '' : 'none';
                });
            });
        }

        // Bouton "Ajouter un lot" (uniquement en mode modification)
        let lotIndex = <?= count($editLots) ?>;
        const addLotBtn = document.getElementById('add-lot-btn');
        const lotsContainer = document.getElementById('lots-container');
        if (addLotBtn && lotsContainer) {
            addLotBtn.onclick = function() {
                const div = document.createElement('div');
                div.className = 'lot-fields';
                div.innerHTML = `
                    <label>Date de production
                        <input type="date" name="lots[${lotIndex}][date_production]" required>
                    </label>
                    <label>Date d'expiration
                        <input type="date" name="lots[${lotIndex}][date_expiration]" required>
                    </label>
                    <label>Quantité
                        <input type="number" name="lots[${lotIndex}][quantite]" min="1" required>
                    </label>
                    <label>Emplacement
                        <input type="text" name="lots[${lotIndex}][emplacement]">
                    </label>
                    <div class="button-group">
                        <button type="button" class="remove-lot-btn styled-remove-lot">Supprimer ce lot</button>
                    </div>
                `;
                lotsContainer.appendChild(div);
                lotIndex++;
            };

            lotsContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-lot-btn')) {
                    e.target.parentNode.parentNode.remove();
                }
            });
        }

        // Gestion des modals de succès
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success')) {
            const successModal = document.getElementById('successModal');
            const successMessage = document.getElementById('successMessage');
            const okSuccessBtn = document.getElementById('okSuccessBtn');
            const closeSuccessModal = document.getElementById('closeSuccessModal');
            if (successModal && successMessage && okSuccessBtn && closeSuccessModal) {
                successMessage.textContent = decodeURIComponent(urlParams.get('success'));
                successModal.style.display = 'flex';
                successModal.style.justifyContent = 'center';
                successModal.style.alignItems = 'center';
                okSuccessBtn.onclick = function() { successModal.style.display = 'none'; };
                closeSuccessModal.onclick = function() { successModal.style.display = 'none'; };
                window.onclick = function(event) {
                    if (event.target == successModal) { successModal.style.display = 'none'; }
                };
            }
        }
        if (urlParams.has('success_edit')) {
            const successEditModal = document.getElementById('successEditModal');
            const successEditMessage = document.getElementById('successEditMessage');
            const okSuccessEditBtn = document.getElementById('okSuccessEditBtn');
            const closeSuccessEditModal = document.getElementById('closeSuccessEditModal');
            if (successEditModal && successEditMessage && okSuccessEditBtn && closeSuccessEditModal) {
                successEditMessage.textContent = decodeURIComponent(urlParams.get('success_edit'));
                successEditModal.style.display = 'flex';
                successEditModal.style.justifyContent = 'center';
                successEditModal.style.alignItems = 'center';
                okSuccessEditBtn.onclick = function() { successEditModal.style.display = 'none'; };
                closeSuccessEditModal.onclick = function() { successEditModal.style.display = 'none'; };
                window.onclick = function(event) {
                    if (event.target == successEditModal) { successEditModal.style.display = 'none'; }
                };
            }
        }

        // Gestion de la suppression visuelle
        document.querySelectorAll('.delete').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                if (confirm('Voulez-vous vraiment supprimer ce produit ?')) {
                    const id = this.getAttribute('data-id');
                    const row = this.closest('tr');
                    fetch('../controller/produit.php?delete=' + id, { credentials: 'same-origin' })
                        .then(response => response.ok ? response.text() : Promise.reject('Erreur'))
                        .then(() => {
                            row.style.display = 'none';
                            const successModal = document.getElementById('successModal');
                            const successMessage = document.getElementById('successMessage');
                            const okSuccessBtn = document.getElementById('okSuccessBtn');
                            const closeSuccessModal = document.getElementById('closeSuccessModal');
                            if (successModal && successMessage && okSuccessBtn && closeSuccessModal) {
                                successMessage.textContent = "Produit supprimé avec succès.";
                                successModal.style.display = 'flex';
                                successModal.style.justifyContent = 'center';
                                successModal.style.alignItems = 'center';
                                okSuccessBtn.onclick = function() { successModal.style.display = 'none'; };
                                closeSuccessModal.onclick = function() { successModal.style.display = 'none'; };
                                window.onclick = function(event) {
                                    if (event.target == successModal) { successModal.style.display = 'none'; }
                                };
                            }
                        })
                        .catch(error => {
                            const errorModal = document.getElementById('errorModal');
                            const errorMessage = document.getElementById('errorMessage');
                            const okErrorBtn = document.getElementById('okErrorBtn');
                            const closeErrorModal = document.getElementById('closeErrorModal');
                            if (errorModal && errorMessage && okErrorBtn && closeErrorModal) {
                                errorMessage.textContent = "Erreur lors du masquage : " + error;
                                errorModal.style.display = 'flex';
                                errorModal.style.justifyContent = 'center';
                                errorModal.style.alignItems = 'center';
                                okErrorBtn.onclick = function() { errorModal.style.display = 'none'; };
                                closeErrorModal.onclick = function() { errorModal.style.display = 'none'; };
                                window.onclick = function(event) {
                                    if (event.target == errorModal) { errorModal.style.display = 'none'; }
                                };
                            }
                        });
                }
            });
        });

        // Afficher le modal d'erreur si paramètre URL ?error=1
        if (urlParams.has('error')) {
            const errorModal = document.getElementById('errorModal');
            const errorMessage = document.getElementById('errorMessage');
            const okErrorBtn = document.getElementById('okErrorBtn');
            const closeErrorModal = document.getElementById('closeErrorModal');
            if (errorModal && errorMessage && okErrorBtn && closeErrorModal) {
                errorMessage.textContent = "<?= addslashes(htmlspecialchars($_SESSION['produit_erreur'] ?? 'Une erreur est survenue.')) ?>";
                errorModal.style.display = 'flex';
                errorModal.style.justifyContent = 'center';
                errorModal.style.alignItems = 'center';
                okErrorBtn.onclick = function() { 
                    errorModal.style.display = 'none';
                    window.location.href = window.location.pathname + (window.location.search.includes('edit') ? '?edit=' + <?= isset($_GET['edit']) ? intval($_GET['edit']) : '0' ?> : '');
                };
                closeErrorModal.onclick = function() { 
                    errorModal.style.display = 'none';
                    window.location.href = window.location.pathname + (window.location.search.includes('edit') ? '?edit=' + <?= isset($_GET['edit']) ? intval($_GET['edit']) : '0' ?> : '');
                };
                window.onclick = function(event) {
                    if (event.target == errorModal) { 
                        errorModal.style.display = 'none';
                        window.location.href = window.location.pathname + (window.location.search.includes('edit') ? '?edit=' + <?= isset($_GET['edit']) ? intval($_GET['edit']) : '0' ?> : '');
                    }
                };
                <?php unset($_SESSION['produit_erreur']); ?>
            }
        }
    });
    </script>
</body>
</html>