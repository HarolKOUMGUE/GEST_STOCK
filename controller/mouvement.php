<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../model/db.php';
require_once 'lot.php'; // pour avoir accès à sortieFIFO, restoreSortieMouvement, updateProduitQuantite
require_once 'log.php';

// Ajouter un mouvement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
    $produit_id = $_POST['produit_id'];
    $type = $_POST['type'];
    $quantite = intval($_POST['quantite']);
    $date = !empty($_POST['date']) ? str_replace('T', ' ', $_POST['date']) : date('Y-m-d H:i');
    $commentaire = $_POST['commentaire'];
    $date_production = isset($_POST['date_production']) ? $_POST['date_production'] : $date;
    $date_expiration = isset($_POST['date_expiration']) ? $_POST['date_expiration'] : null;
    $emplacement = isset($_POST['emplacement']) ? $_POST['emplacement'] : '';

    if ($type === 'entree') {
        $stmt = $pdo->prepare("SELECT id, quantite FROM lots WHERE produit_id=? AND date_production=? AND (date_expiration IS NULL OR date_expiration=?)");
        $stmt->execute([$produit_id, $date_production, $date_expiration ?? null]);
        $lot = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($lot) {
            $stmt = $pdo->prepare("UPDATE lots SET quantite = quantite + ?, emplacement = ? WHERE id = ?");
            $stmt->execute([$quantite, $emplacement, $lot['id']]);
            $lot_id = $lot['id'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO lots (produit_id, date_production, date_expiration, quantite, emplacement) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$produit_id, $date_production, $date_expiration, $quantite, $emplacement]);
            $lot_id = $pdo->lastInsertId();
        }
    } else {
        $lot_id = null;
        if ($type === 'sortie') {
            $stmt = $pdo->prepare("SELECT quantite FROM stocks WHERE produit_id = ?");
            $stmt->execute([$produit_id]);
            $stock_dispo = $stmt->fetchColumn();
            file_put_contents('../debug.log', date('c') . " - Vérification stock pour produit_id $produit_id : stock_dispo = " . ($stock_dispo ?? 'null') . "\n", FILE_APPEND);
            if ($stock_dispo === null || $quantite > $stock_dispo) {
                $_SESSION['stock_error'] = "La quantité demandée ($quantite) dépasse le stock disponible (" . ($stock_dispo ?? '0') . ")";
                header('Location: ../vue/mouvements.php');
                exit;
            }
        }
    }

    $stmt = $pdo->prepare("INSERT INTO mouvements_stock (produit_id, type, quantite, date_mouvement, commentaire, lot_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$produit_id, $type, $quantite, $date, $commentaire, $lot_id]);
    $mouvement_id = $pdo->lastInsertId();

    if ($type === 'sortie') {
        $reste = sortieFIFO($produit_id, $quantite, $mouvement_id);
        if ($reste > 0) {
            $_SESSION['mouvement_erreur'] = "Stock insuffisant dans les lots";
            header('Location: ../vue/mouvements.php');
            exit;
        }
    }

    updateProduitQuantite($produit_id);

    log_operation("Ajout d'un mouvement", "mouvements.php", true); // Ajout du log
    header('Location: ../vue/mouvements.php?success=' . $type);
    exit;
}

// Édition d'un mouvement
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = intval($_POST['id']);
    $produit_id = $_POST['produit_id'];
    $type = $_POST['type'];
    $quantite = intval($_POST['quantite']);
    $date = !empty($_POST['date']) ? str_replace('T', ' ', $_POST['date']) : date('Y-m-d H:i');
    $commentaire = $_POST['commentaire'];
    $date_production = isset($_POST['date_production']) ? $_POST['date_production'] : $date;
    $date_expiration = isset($_POST['date_expiration']) ? $_POST['date_expiration'] : null;
    $emplacement = isset($_POST['emplacement']) ? $_POST['emplacement'] : '';

    $stmt = $pdo->prepare("SELECT * FROM mouvements_stock WHERE id=?");
    $stmt->execute([$id]);
    $old = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($old) {
        $needsUpdate = (
            $old['type'] !== $type ||
            $old['quantite'] !== $quantite ||
            $old['date_mouvement'] !== $date ||
            $old['commentaire'] !== $commentaire ||
            $old['produit_id'] !== $produit_id
        );

        if ($type === 'entree' && $old['type'] === 'entree' && $old['lot_id']) {
            $stmt = $pdo->prepare("SELECT date_production, date_expiration, emplacement FROM lots WHERE id = ?");
            $stmt->execute([$old['lot_id']]);
            $old_lot = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($old_lot) {
                $needsUpdate = $needsUpdate || (
                    $old_lot['date_production'] !== $date_production ||
                    ($old_lot['date_expiration'] ?? null) !== ($date_expiration ?? null) ||
                    ($old_lot['emplacement'] ?? '') !== $emplacement
                );
            }
        }

        if ($type === 'sortie') {
            $stmt = $pdo->prepare("SELECT quantite FROM stocks WHERE produit_id = ?");
            $stmt->execute([$produit_id]);
            $stock_dispo = $stmt->fetchColumn();
            file_put_contents('../debug.log', date('c') . " - Vérification stock (edit) pour produit_id $produit_id : stock_dispo = " . ($stock_dispo ?? 'null') . "\n", FILE_APPEND);
            if ($stock_dispo === null || $quantite > $stock_dispo) {
                $_SESSION['stock_error'] = "La quantité demandée ($quantite) dépasse le stock disponible (" . ($stock_dispo ?? '0') . ")";
                header('Location: ../vue/mouvements.php');
                exit;
            }
        }

        if ($needsUpdate) {
            if ($old['type'] === 'entree' && $old['lot_id']) {
                $stmt = $pdo->prepare("UPDATE lots SET quantite = quantite - ? WHERE id = ?");
                $stmt->execute([$old['quantite'], $old['lot_id']]);
            } else if ($old['type'] === 'sortie') {
                $stmt = $pdo->prepare("SELECT lot_id, quantite FROM mouvement_lots WHERE mouvement_id=?");
                $stmt->execute([$id]);
                $repartitions = $stmt->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($repartitions)) {
                    foreach ($repartitions as $rep) {
                        $stmtUpdate = $pdo->prepare("UPDATE lots SET quantite = quantite + ? WHERE id = ?");
                        $stmtUpdate->execute([$rep['quantite'], $rep['lot_id']]);
                    }
                }
            }
            updateProduitQuantite($old['produit_id']);
        }

        if ($needsUpdate) {
            if ($type === 'entree') {
                $stmt = $pdo->prepare("SELECT id, quantite FROM lots WHERE produit_id=? AND date_production=? AND (date_expiration IS NULL OR date_expiration=?)");
                $stmt->execute([$produit_id, $date_production, $date_expiration ?? null]);
                $lot = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($lot) {
                    $stmt = $pdo->prepare("UPDATE lots SET quantite = quantite + ?, date_expiration = ?, emplacement = ? WHERE id = ?");
                    $stmt->execute([$quantite, $date_expiration, $emplacement, $lot['id']]);
                    $lot_id = $lot['id'];
                } else {
                    $stmt = $pdo->prepare("INSERT INTO lots (produit_id, date_production, date_expiration, quantite, emplacement) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$produit_id, $date_production, $date_expiration, $quantite, $emplacement]);
                    $lot_id = $pdo->lastInsertId();
                }
            } else {
                $lot_id = null;
                if ($type === 'sortie') {
                    $stmt = $pdo->prepare("DELETE FROM mouvement_lots WHERE mouvement_id=?");
                    $stmt->execute([$id]);
                    $reste = sortieFIFO($produit_id, $quantite, $id);
                    if ($reste > 0) {
                        $_SESSION['mouvement_erreur'] = "Stock insuffisant dans les lots";
                        if ($old['type'] === 'sortie') {
                            $stmt = $pdo->prepare("SELECT lot_id, quantite FROM mouvement_lots WHERE mouvement_id=?");
                            $stmt->execute([$id]);
                            $repartitions = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            if (!empty($repartitions)) {
                                foreach ($repartitions as $rep) {
                                    $stmtUpdate = $pdo->prepare("UPDATE lots SET quantite = quantite - ? WHERE id = ?");
                                    $stmtUpdate->execute([$rep['quantite'], $rep['lot_id']]);
                                }
                            }
                        }
                        updateProduitQuantite($produit_id);
                        header('Location: ../vue/mouvements.php');
                        exit;
                    }
                }
            }
            updateProduitQuantite($produit_id);
        }

        $stmt = $pdo->prepare("UPDATE mouvements_stock SET produit_id=?, type=?, quantite=?, date_mouvement=?, commentaire=?, lot_id=? WHERE id=?");
        $success = $stmt->execute([$produit_id, $type, $quantite, $date, $commentaire, $type === 'entree' ? $lot_id : null, $id]);
        if ($success === false) {
            $errorInfo = $stmt->errorInfo();
            file_put_contents('../debug.log', date('c') . " - Erreur UPDATE mouvement ID $id : " . json_encode($errorInfo) . "\n", FILE_APPEND);
            $_SESSION['mouvement_erreur'] = "Erreur lors de la mise à jour du mouvement";
            header('Location: ../vue/mouvements.php');
            exit;
        } elseif ($stmt->rowCount() === 0 && $needsUpdate) {
            file_put_contents('../debug.log', date('c') . " - Aucune ligne modifiée pour mouvement ID $id\n", FILE_APPEND);
            $_SESSION['mouvement_erreur'] = "Aucune modification appliquée au mouvement";
            header('Location: ../vue/mouvements.php');
            exit;
        }

        log_operation("Modification d'un mouvement", "mouvements.php", true); // Ajout du log
        header('Location: ../vue/mouvements.php?success=' . $type);
        exit;
    }
}

// Liste des produits
$produits = $pdo->query("
    SELECT p.*, pf.nom AS parfum_nom
    FROM produits p
    LEFT JOIN parfums pf ON p.parfum_id = pf.id
    WHERE p.is_deleted = 0
    ORDER BY p.nom ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Liste des mouvements avec nom du produit
$mouvements = $pdo->query("
    SELECT 
        m.id, 
        m.produit_id, 
        m.type, 
        m.quantite, 
        m.date_mouvement, 
        m.commentaire,
        p.nom AS produit,
        pf.nom AS parfum
    FROM mouvements_stock m
    LEFT JOIN produits p ON m.produit_id = p.id
    LEFT JOIN parfums pf ON p.parfum_id = pf.id
    ORDER BY m.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("SELECT * FROM mouvements_stock WHERE id=?");
    $stmt->execute([$id]);
    $mvt = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($mvt) {
        if ($mvt['type'] === 'entree' && $mvt['lot_id']) {
            $stmt = $pdo->prepare("UPDATE lots SET quantite = quantite - ? WHERE id = ?");
            $stmt->execute([$mvt['quantite'], $mvt['lot_id']]);
        } else {
            restoreSortieMouvement($mvt['id']);
        }
        $pdo->prepare("DELETE FROM mouvements_stock WHERE id=?")->execute([$id]);
        updateProduitQuantite($mvt['produit_id']);
    }
    log_operation("Suppression d'un mouvement", "mouvements.php", true); // Ajout du log
    header('Location: ../vue/mouvements.php?deleted=1');
    exit;
}

// Récupérer un mouvement pour édition
$editMouvement = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT m.*, l.date_production, l.date_expiration, l.emplacement FROM mouvements_stock m LEFT JOIN lots l ON m.lot_id = l.id WHERE m.id=?");
    $stmt->execute([$id]);
    $editMouvement = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>