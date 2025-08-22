<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// session_start(); // Supprimé
require_once '../model/db.php';
require_once 'log.php';

$categories = $pdo->query("SELECT * FROM categories ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
$parfums = $pdo->query("SELECT * FROM parfums ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);

// Ajouter un produit
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    // Vérifier l'unicité nom + parfum (hors produits masqués)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM produits WHERE nom = ? AND parfum_id = ? AND is_deleted = 0");
    $stmt->execute([$_POST['nom'], $_POST['parfum_id']]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['produit_erreur'] = "Un produit avec ce nom et ce parfum existe déjà.";
        header("Location: ../vue/articles.php?error=1");
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO produits (nom, parfum_id, prix_unitaire, quantite, prix_total, categorie_id, seuil_alerte, emplacement) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nom'],
        $_POST['parfum_id'],
        $_POST['prix_unitaire'],
        0, // quantité initiale à 0
        0, // prix_total initial à 0
        $_POST['categorie_id'],
        $_POST['seuil_alerte'] ?? 0,
        $_POST['emplacement'] ?? ''
    ]);
    $produit_id = $pdo->lastInsertId();

    $quantite_totale = 0;
    if (!empty($_POST['lots']) && is_array($_POST['lots'])) {
        foreach ($_POST['lots'] as $lot) {
            $quantite = intval($lot['quantite']);
            $quantite_totale += $quantite;
            $stmtLot = $pdo->prepare("INSERT INTO lots (produit_id, quantite, date_production, date_expiration, emplacement) VALUES (?, ?, ?, ?, ?)");
            $stmtLot->execute([
                $produit_id,
                $quantite,
                $lot['date_production'],
                $lot['date_expiration'],
                $lot['emplacement'] ?? ''
            ]);
        }
    }

    $stmt = $pdo->prepare("UPDATE produits SET quantite=? WHERE id=?");
    $stmt->execute([$quantite_totale, $produit_id]);

    $stmt = $pdo->prepare("SELECT id FROM stocks WHERE produit_id=?");
    $stmt->execute([$produit_id]);
    $stock = $stmt->fetch();
    if ($stock) {
        $stmt = $pdo->prepare("UPDATE stocks SET quantite=?, seuil_alerte=?, emplacement=? WHERE produit_id=?");
        $stmt->execute([
            $quantite_totale,
            $_POST['seuil_alerte'] ?? 0,
            $_POST['emplacement'] ?? '',
            $produit_id
        ]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO stocks (produit_id, categorie_id, quantite, seuil_alerte, emplacement) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $produit_id,
            $_POST['categorie_id'],
            $quantite_totale,
            $_POST['seuil_alerte'] ?? 0,
            $_POST['emplacement'] ?? ''
        ]);
    }

    $success = urlencode("Le produit a bien été ajouté.");
    log_operation("Ajout d'un produit", "articles.php", true); // Ajout du log avec $loggable = true
    header("Location: ../vue/articles.php?success=$success");
    exit;
}

// Modifier un produit
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    // Vérifier l'unicité nom + parfum (hors produits masqués et hors ce produit)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM produits WHERE nom = ? AND parfum_id = ? AND is_deleted = 0 AND id <> ?");
    $stmt->execute([$_POST['nom'], $_POST['parfum_id'], $_POST['id']]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['produit_erreur'] = "Un produit avec ce nom et ce parfum existe déjà.";
        header("Location: ../vue/articles.php?edit=" . intval($_POST['id']) . "&error=1");
        exit;
    }

    $stmt = $pdo->prepare("UPDATE produits SET nom=?, parfum_id=?, prix_unitaire=?, prix_total=?, categorie_id=?, seuil_alerte=?, emplacement=? WHERE id=?");
    $stmt->execute([
        $_POST['nom'],
        $_POST['parfum_id'],
        $_POST['prix_unitaire'],
        $_POST['prix_total'],
        $_POST['categorie_id'],
        $_POST['seuil_alerte'] ?? 0,
        $_POST['emplacement'] ?? '',
        $_POST['id']
    ]);

    $quantite_totale = 0;
    $ids_gardes = [];
    if (!empty($_POST['lots']) && is_array($_POST['lots'])) {
        foreach ($_POST['lots'] as $lot) {
            $quantite = intval($lot['quantite']);
            $quantite_totale += $quantite;
            if (!empty($lot['id'])) {
                $stmtLot = $pdo->prepare("UPDATE lots SET quantite=?, date_production=?, date_expiration=?, emplacement=? WHERE id=?");
                $stmtLot->execute([
                    $quantite,
                    $lot['date_production'],
                    $lot['date_expiration'],
                    $lot['emplacement'] ?? '',
                    $lot['id']
                ]);
                $ids_gardes[] = $lot['id'];
            } else {
                $stmtLot = $pdo->prepare("INSERT INTO lots (produit_id, quantite, date_production, date_expiration, emplacement) VALUES (?, ?, ?, ?, ?)");
                $stmtLot->execute([
                    $_POST['id'],
                    $quantite,
                    $lot['date_production'],
                    $lot['date_expiration'],
                    $lot['emplacement'] ?? ''
                ]);
                $ids_gardes[] = $pdo->lastInsertId();
            }
        }
    }
    $ids_gardes_str = implode(',', array_map('intval', $ids_gardes));
    $pdo->query("DELETE FROM lots WHERE produit_id = " . intval($_POST['id']) . ($ids_gardes_str ? " AND id NOT IN ($ids_gardes_str)" : ""));

    $stmt = $pdo->prepare("UPDATE produits SET quantite=? WHERE id=?");
    $stmt->execute([$quantite_totale, $_POST['id']]);

    $stmt = $pdo->prepare("UPDATE stocks SET quantite=? WHERE produit_id=?");
    $stmt->execute([$quantite_totale, $_POST['id']]);

    $success_edit = urlencode("Le produit a été modifié avec succès.");
    log_operation("Modification d'un produit", "articles.php", true); // Ajout du log avec $loggable = true
    header("Location: ../vue/articles.php?success_edit=$success_edit");
    exit;
}

// Masquer un produit (au lieu de supprimer)
if (isset($_GET['delete'])) {
    // Débogage de la session
    file_put_contents('debug_session.txt', date('Y-m-d H:i:s') . " - Session lors de la suppression: " . print_r($_SESSION, true) . "\n", FILE_APPEND);
    
    try {
        $id = $_GET['delete'];
        $stmt = $pdo->prepare("UPDATE produits SET is_deleted = 1 WHERE id = ?");
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            throw new PDOException("Aucune ligne mise à jour pour l'ID $id");
        }
        // Supprimer le stock lié à ce produit
        $stmt = $pdo->prepare("DELETE FROM stocks WHERE produit_id = ?");
        $stmt->execute([$id]);
        // Supprimer tous les lots liés à ce produit
        $stmt = $pdo->prepare("DELETE FROM lots WHERE produit_id = ?");
        $stmt->execute([$id]);

        $_SESSION['produit_succes'] = "Produit masqué, lots et stock supprimés avec succès.";
        log_operation("Suppression d'un produit", "articles.php", true); // Ajout du log avec $loggable = true
    } catch (PDOException $e) {
        file_put_contents('../debug.log', date('c') . " - Erreur masquage produit ID $id : " . $e->getCode() . " - " . $e->getMessage() . "\n", FILE_APPEND);
        $_SESSION['produit_erreur'] = "Une erreur est survenue lors du masquage : " . $e->getMessage();
    }
    header('Location: ../vue/articles.php');
    exit;
}

// Lister les produits (uniquement ceux non supprimés)
$produits = $pdo->query("
    SELECT 
        p.id, 
        p.nom, 
        p.parfum_id, 
        pf.nom AS parfum_nom, 
        p.prix_unitaire,
        p.categorie_id,
        c.nom AS categorie_nom,
        p.seuil_alerte,
        COALESCE(SUM(l.quantite), 0) AS quantite,
        p.emplacement
    FROM produits p
    LEFT JOIN parfums pf ON p.parfum_id = pf.id
    LEFT JOIN categories c ON p.categorie_id = c.id
    LEFT JOIN lots l ON l.produit_id = p.id
    WHERE p.is_deleted = 0
    GROUP BY p.id
    ORDER BY p.nom ASC
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($produits as &$p) {
    $p['nom_complet'] = $p['nom'];
    if (!empty($p['parfum_nom'])) {
        $p['nom_complet'] .= ' - ' . $p['parfum_nom'];
    }
    $p['categorie'] = $p['categorie_nom'] ?? '';
}
unset($p);

if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id=? AND is_deleted = 0");
    $stmt->execute([$id]);
    $editProduit = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmtLots = $pdo->prepare("SELECT * FROM lots WHERE produit_id=?");
    $stmtLots->execute([$id]);
    $editLots = $stmtLots->fetchAll(PDO::FETCH_ASSOC);
}
?>