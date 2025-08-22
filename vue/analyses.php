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

require_once '../controller/analyse.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <link rel="stylesheet" href="../css/fonts.css">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../css/analyse.css">
    <link rel="stylesheet" href="../css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Analyse des stocks</title>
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
                <li class="active"><span>📊</span> Analyses</li>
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
            <a href="../vue/connexion.php" class="logout-link"><span>🚪</span> Déconnexion</a>
        </div>
    </div>

    <!-- En-tête principal -->
    <div class="main-header">
        <button class="menu-btn">&#9776;</button>
        <div class="main-header-left">
            <span class="page-title">Analyse des stocks</span>
        </div>
        <div class="main-header-right">
            <input type="text" class="header-search" id="searchInput" placeholder="Recherche...">
            <span class="user-name">
                <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Utilisateur' ?>
                <span style="font-size:0.9em;">&#9660;</span>
            </span>
        </div>
    </div>

    <div class="main" id="mainContent">
        <h1>Analyse des stocks</h1>
        <section>
            <div class="card-analyse">
                <h2>Valeur totale du stock</h2>
                <div class="stat"><?= number_format($valeurStock, 2, ',', ' ') ?> F</div>
            </div>
            <div class="card-analyse">
                <h2>Total crédits en cours</h2>
                <div class="stat"><?= number_format($totalCredits, 2, ',', ' ') ?> F</div>
            </div>
        </section>

        <section>
            <h2>Top 5 produits vendus</h2>
            <table>
                <tr>
                    <th>Produit</th>
                    <th>Quantité vendue</th>
                </tr>
                <?php foreach ($topVentes as $vente): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($vente['nom']) ?>
                            <?php if (!empty($vente['parfum_nom'])): ?>-<?= htmlspecialchars($vente['parfum_nom']) ?><?php endif; ?>
                        </td>
                        <td><?= $vente['total_vendu'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>

        <section>
            <h2>Evolution des mouvements</h2>
            <div class="chart-container">
                <canvas id="evolutionChart"></canvas>
            </div>
            <script>
                <?php
                $mois_fr = ['janv', 'fév', 'mars', 'avril', 'mai', 'juin', 'juil', 'aout', 'sept', 'oct', 'nov', 'déc'];
                $entrees_par_mois = array_fill(0, 12, 0);
                $sorties_par_mois = array_fill(0, 12, 0);
                foreach ($evolution as $row) {
                    $date = explode('-', $row['mois']);
                    $mois_index = intval($date[1]) - 1;
                    $entrees_par_mois[$mois_index] = (int) $row['entrees'];
                    $sorties_par_mois[$mois_index] = (int) $row['sorties'];
                }
                ?>
                const labels = <?php echo json_encode($mois_fr); ?>;
                const data = {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Entrées',
                            backgroundColor: 'rgba(54, 162, 235, 0.7)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1,
                            data: <?php echo json_encode($entrees_par_mois); ?>,
                        },
                        {
                            label: 'Sorties',
                            backgroundColor: 'rgba(255, 99, 132, 0.7)',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 1,
                            data: <?php echo json_encode($sorties_par_mois); ?>,
                        }
                    ]
                };
                const config = {
                    type: 'bar',
                    data: data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        aspectRatio: 2,
                        plugins: {
                            legend: { display: true },
                            title: {
                                display: true,
                                text: 'Évolution des mouvements de stock par mois'
                            }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                };
                new Chart(document.getElementById('evolutionChart'), config);
            </script>
        </section>

        <section>
            <h2>Alertes stock bas</h2>
            <table>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Seuil d'alerte</th>
                </tr>
                <?php foreach ($alertes as $a): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($a['nom']) ?>
                            <?php if (!empty($a['parfum_nom'])): ?>-<?= htmlspecialchars($a['parfum_nom']) ?><?php endif; ?>
                        </td>
                        <td><?= $a['quantite'] ?></td>
                        <td><?= $a['seuil_alerte'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>

        <section>
            <h2>Ventes par catégorie de client</h2>
            <table>
                <tr>
                    <th>Catégorie</th>
                    <th>Nombre de ventes</th>
                    <th>Somme des ventes</th>
                </tr>
                <?php foreach ($statsCategories as $cat): ?>
                    <tr>
                        <td><?= ucfirst($cat['categorie_client']) ?></td>
                        <td><?= $cat['nb_ventes'] ?></td>
                        <td><?= number_format($cat['total_ventes'], 2, ',', ' ') ?> F</td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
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
            if (menuBtn && sidebar) {
                menuBtn.addEventListener('click', function () {
                    sidebar.classList.toggle('open');
                });
            }
        });

        // rechercher les elements des tableaux

        document.getElementById('searchInput').addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            const tables = document.querySelectorAll('section table');
            tables.forEach(table => {
                const rows = table.querySelectorAll('tr');
                rows.forEach(row => {
                    const cells = row.querySelectorAll('td, th');
                    let found = false;
                    cells.forEach(cell => {
                        if (cell.textContent.toLowerCase().includes(searchTerm)) {
                            found = true;
                        }
                    });
                    row.style.display = found ? '' : 'none';
                });
            });
        });
    </script>
</body>

</html>