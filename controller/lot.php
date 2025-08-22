<?php
require_once '../model/db.php';

// Vérifier si le script est appelé directement
if (basename($_SERVER['SCRIPT_FILENAME']) === 'lot.php') {
    // Ajouter un lot
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $produit_id = intval($_POST['produit_id']);
        $date_production = isset($_POST['date_production']) ? $_POST['date_production'] : null;
        $date_expiration = isset($_POST['date_expiration']) ? $_POST['date_expiration'] : null;
        $quantite = isset($_POST['quantite']) ? intval($_POST['quantite']) : 0;
        $emplacement = isset($_POST['emplacement']) ? $_POST['emplacement'] : '';

        $stmt = $pdo->prepare("SELECT id FROM produits WHERE id=?");
        $stmt->execute([$produit_id]);
        if (!$stmt->fetch()) {
            $_SESSION['lot_erreur'] = "Produit inexistant : impossible d’ajouter le lot.";
            header('Location: ../vue/lots.php?produit_id=' . $produit_id . '&modal=add');
            exit;
        }

        $stmt = $pdo->prepare("SELECT id FROM lots WHERE produit_id=? AND date_production=? AND date_expiration=? AND emplacement=?");
        $stmt->execute([$produit_id, $date_production, $date_expiration, $emplacement]);
        $existing = $stmt->fetch();
        if ($existing) {
            $_SESSION['lot_erreur'] = "Ce lot existe déjà pour ce produit.";
            header('Location: ../vue/lots.php?produit_id=' . $produit_id . '&modal=add');
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO lots (produit_id, quantite, date_production, date_expiration, emplacement) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$produit_id, $quantite, $date_production, $date_expiration, $emplacement]);
        updateProduitQuantite($produit_id);
        $_SESSION['lot_success'] = "Le lot a été ajouté avec succès.";
        file_put_contents('../debug.log', date('c') . " - Succès ajout lot, redirection vers: ../vue/lots.php?produit_id=$produit_id&showSuccess=true, SESSION: " . json_encode($_SESSION) . "\n", FILE_APPEND);
        header('Location: ../vue/lots.php?produit_id=' . $produit_id . '&showSuccess=true');
        exit;
    }

    // Supprimer un lot
    if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);
        $produit_id = intval($_GET['produit_id']);
        $stmt = $pdo->prepare("DELETE FROM lots WHERE id=?");
        $stmt->execute([$id]);
        updateProduitQuantite($produit_id);
        header('Location: ../vue/lots.php?produit_id=' . $produit_id);
        exit;
    }

    // Modifier un lot
    if (isset($_POST['action']) && $_POST['action'] === 'edit') {
        $id = intval($_POST['id']);
        $produit_id = intval($_POST['produit_id']);
        $date_production = $_POST['date_production'];
        $date_expiration = $_POST['date_expiration'];
        $quantite = intval($_POST['quantite']);
        $emplacement = $_POST['emplacement'] ?? '';

        $stmt = $pdo->prepare("SELECT id FROM lots WHERE produit_id=? AND date_production=? AND date_expiration=? AND emplacement=? AND id<>?");
        $stmt->execute([$produit_id, $date_production, $date_expiration, $emplacement, $id]);
        $existing = $stmt->fetch();
        if ($existing) {
            $_SESSION['lot_erreur'] = "Un autre lot identique existe déjà pour ce produit.";
            header('Location: ../vue/lots.php?produit_id=' . $produit_id . '&modal=edit&id=' . $id);
            exit;
        }

        $stmt = $pdo->prepare("UPDATE lots SET quantite=?, date_production=?, date_expiration=?, emplacement=? WHERE id=?");
        $stmt->execute([$quantite, $date_production, $date_expiration, $emplacement, $id]);
        updateProduitQuantite($produit_id);
        $_SESSION['lot_success'] = "Le lot a été modifié avec succès.";
        file_put_contents('../debug.log', date('c') . " - Succès modification lot, redirection vers: ../vue/lots.php?produit_id=$produit_id&showSuccess=true, SESSION: " . json_encode($_SESSION) . "\n", FILE_APPEND);
        header('Location: ../vue/lots.php?produit_id=' . $produit_id . '&showSuccess=true');
        exit;
    }

    // Récupérer les lots pour affichage
    $lots = $pdo->query("SELECT * FROM lots")->fetchAll(PDO::FETCH_ASSOC);

    $alertes_expiration = [];
    $date_today = date('Y-m-d');
    foreach ($lots as $lot) {
        $date_exp = $lot['date_expiration'];
        $diff = (strtotime($date_exp) - strtotime($date_today)) / (60 * 60 * 24);
        if ($diff <= 7 && $diff >= 0) {
            $alertes_expiration[] = $lot;
        }
        if ($diff < 0) {
            $alertes_expiration[] = $lot;
        }
    }
}

// Définir les fonctions qui peuvent être utilisées par d'autres scripts
function getNomProduitAvecParfum($produit_id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.nom, pr.nom AS parfum FROM produits p LEFT JOIN parfums pr ON p.parfum_id = pr.id WHERE p.id = ?");
    $stmt->execute([$produit_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? ($row['nom'] . '-' . ($row['parfum'] ?: 'Sans parfum')) : '';
}

function updateProduitQuantite($produit_id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(quantite) AS total FROM lots WHERE produit_id=?");
    $stmt->execute([$produit_id]);
    $total = $stmt->fetchColumn() ?: 0;
    $stmt = $pdo->prepare("UPDATE produits SET quantite=? WHERE id=?");
    $stmt->execute([$total, $produit_id]);
    $stmt = $pdo->prepare("UPDATE stocks SET quantite=? WHERE produit_id=?");
    $stmt->execute([$total, $produit_id]);
}

function sortieFIFO($produit_id, $quantite_sortie, $mouvement_id = null)
{
    global $pdo;
    // Trier par date_expiration ASC (lots proches de l'expiration en premier)
    $stmt = $pdo->prepare("SELECT id, quantite, date_expiration FROM lots WHERE produit_id=? AND quantite > 0 ORDER BY date_expiration ASC, id ASC");
    $stmt->execute([$produit_id]);
    $lots = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $reste = $quantite_sortie;
    file_put_contents('../debug.log', date('c') . " - Début sortieFIFO: produit_id=$produit_id, quantite_sortie=$quantite_sortie, reste initial=$reste\n", FILE_APPEND);

    foreach ($lots as $lot) {
        if ($reste <= 0) break;
        $a_prendre = min($lot['quantite'], $reste);
        if ($a_prendre > 0) {
            $nouvelle_quantite = $lot['quantite'] - $a_prendre;
            $stmtUpdate = $pdo->prepare("UPDATE lots SET quantite = ? WHERE id = ?");
            $stmtUpdate->execute([$nouvelle_quantite, $lot['id']]);
            $reste -= $a_prendre;
            file_put_contents('../debug.log', date('c') . " - Lot ID={$lot['id']}: pris $a_prendre, nouvelle quantite=$nouvelle_quantite, reste=$reste, date_expiration={$lot['date_expiration']}\n", FILE_APPEND);

            // Enregistre la répartition si $mouvement_id fourni
            if ($mouvement_id) {
                $stmtRep = $pdo->prepare("INSERT INTO mouvement_lots (mouvement_id, lot_id, quantite) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE quantite = ?");
                $stmtRep->execute([$mouvement_id, $lot['id'], $a_prendre, $a_prendre]);
            }
        }
    }

    updateProduitQuantite($produit_id);
    file_put_contents('../debug.log', date('c') . " - Fin sortieFIFO: reste=$reste\n", FILE_APPEND);
    return $reste;
}

// Nouvelle fonction pour restaurer la répartition exacte d'une sortie
function restoreSortieMouvement($mouvement_id)
{
    global $pdo;
    // Récupère la répartition d'origine
    $stmt = $pdo->prepare("SELECT lot_id, quantite FROM mouvement_lots WHERE mouvement_id=?");
    $stmt->execute([$mouvement_id]);
    $repartitions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($repartitions as $rep) {
        $stmtUpdate = $pdo->prepare("UPDATE lots SET quantite = quantite + ? WHERE id = ?");
        $stmtUpdate->execute([$rep['quantite'], $rep['lot_id']]);
    }
    // Supprime la répartition après restauration
    $stmt = $pdo->prepare("DELETE FROM mouvement_lots WHERE mouvement_id=?");
    $stmt->execute([$mouvement_id]);
    // Met à jour le stock global du produit concerné
    if (!empty($repartitions)) {
        $stmt = $pdo->prepare("SELECT produit_id FROM lots WHERE id=?");
        $stmt->execute([$repartitions[0]['lot_id']]);
        $produit_id = $stmt->fetchColumn();
        if ($produit_id) updateProduitQuantite($produit_id);
    }
}

function restoreFIFO($produit_id, $quantite)
{
    global $pdo;
    $reste = $quantite;
    $stmt = $pdo->prepare("SELECT id, quantite FROM lots WHERE produit_id=? AND quantite >= 0 ORDER BY date_production DESC, id DESC");
    $stmt->execute([$produit_id]);
    $lots = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($lots)) {
        $stmt = $pdo->prepare("INSERT INTO lots (produit_id, quantite, date_production, date_expiration, emplacement) VALUES (?, ?, NULL, NULL, '')");
        $stmt->execute([$produit_id, $quantite]);
        updateProduitQuantite($produit_id);
        return 0;
    }

    foreach ($lots as $lot) {
        if ($reste <= 0) break;
        $a_restituer = min($reste, $quantite - $lot['quantite']);
        if ($a_restituer > 0) {
            $nouvelle_quantite = $lot['quantite'] + $a_restituer;
            $stmtUpdate = $pdo->prepare("UPDATE lots SET quantite = ? WHERE id = ?");
            $stmtUpdate->execute([$nouvelle_quantite, $lot['id']]);
            $reste -= $a_restituer;
        }
    }

    if ($reste > 0) {
        $stmt = $pdo->prepare("INSERT INTO lots (produit_id, quantite, date_production, date_expiration, emplacement) VALUES (?, ?, NULL, NULL, '')");
        $stmt->execute([$produit_id, $reste]);
        $reste = 0;
    }

    updateProduitQuantite($produit_id);
    return $reste;
}

function getLotsByProduit($produit_id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM lots WHERE produit_id = ?");
    $stmt->execute([$produit_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}