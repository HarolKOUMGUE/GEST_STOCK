<?php
require_once '../model/db.php';
require_once 'lot.php'; // pour sortieFIFO, restoreSortieMouvement, updateProduitQuantite
require_once 'log.php';

function sortieFEFO($produit_id, $quantite, $vente_id = null) {
    global $pdo;
    $reste = $quantite;
    $stmt = $pdo->prepare("SELECT id, quantite, date_expiration FROM lots WHERE produit_id = ? AND quantite > 0 AND date_expiration >= CURDATE() ORDER BY date_expiration ASC");
    $stmt->execute([$produit_id]);
    $lots = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($lots as $lot) {
        if ($reste <= 0) break;
        $quantite_a_prelever = min($reste, $lot['quantite']);
        $nouvelle_quantite = $lot['quantite'] - $quantite_a_prelever;
        $stmt_update = $pdo->prepare("UPDATE lots SET quantite = ? WHERE id = ?");
        $stmt_update->execute([$nouvelle_quantite, $lot['id']]);

        if ($vente_id !== null) {
            $stmt_detail = $pdo->prepare("INSERT INTO vente_lots (vente_id, lot_id, quantite) VALUES (?, ?, ?)");
            $stmt_detail->execute([$vente_id, $lot['id'], $quantite_a_prelever]);
        }

        $reste -= $quantite_a_prelever;
        file_put_contents('../debug.log', date('c') . " - sortieFEFO: lot_id={$lot['id']}, preleve=$quantite_a_prelever, reste=$reste\n", FILE_APPEND);
    }

    return $reste > 0 ? $reste : 0;
}

try {
    file_put_contents('../debug.log', date('c') . " - Début ajout vente\n", FILE_APPEND);

    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        file_put_contents('../debug.log', date('c') . " - POST action=add\n", FILE_APPEND);

        if (empty($_POST['produit_id'])) {
            $error = urlencode("Aucun produit sélectionné.");
            header("Location: ../vue/ventes.php?error=$error");
            exit;
        }

        foreach ($_POST['produit_id'] as $i => $produit_id) {
            $quantite_demandee = (int)$_POST['quantite'][$i];
            $stmt = $pdo->prepare("SELECT s.quantite, p.nom FROM stocks s JOIN produits p ON s.produit_id = p.id WHERE s.produit_id = ?");
            $stmt->execute([$produit_id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $stock = $row ? (int)$row['quantite'] : 0;
            $nom = $row ? $row['nom'] : 'Produit inconnu';
            if ($quantite_demandee > $stock) {
                $error = urlencode("Stock insuffisant pour $nom (stock actuel : $stock, demandé : $quantite_demandee)");
                file_put_contents('../debug.log', date('c') . " - Stock insuffisant pour $nom (stock : $stock, demandé : $quantite_demandee)\n", FILE_APPEND);
                header("Location: ../vue/ventes.php?error=$error");
                exit;
            }
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO ventes (client, date_vente, categorie_client, vente_credit) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $_POST['client'],
                $_POST['date_vente'],
                $_POST['categorie_client'],
                isset($_POST['vente_credit']) && $_POST['vente_credit'] == 1 ? 1 : 0
            ]);
            $vente_id = $pdo->lastInsertId();
            file_put_contents('../debug.log', date('c') . " - Vente insérée ID $vente_id\n", FILE_APPEND);

            foreach ($_POST['produit_id'] as $i => $produit_id) {
                $stmt = $pdo->prepare("INSERT INTO vente_details (vente_id, produit_id, quantite, prix_unitaire, remise, prix_total) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $vente_id,
                    $produit_id,
                    $_POST['quantite'][$i],
                    $_POST['prix_unitaire'][$i],
                    $_POST['remise'][$i],
                    $_POST['prix_total'][$i]
                ]);
                file_put_contents('../debug.log', date('c') . " - Détail vente inséré produit $produit_id\n", FILE_APPEND);

                $reste = sortieFEFO($produit_id, $_POST['quantite'][$i], $vente_id);
                file_put_contents('../debug.log', date('c') . " - sortieFEFO reste=$reste\n", FILE_APPEND);

                if ($reste > 0) {
                    $stmt = $pdo->prepare("SELECT nom FROM produits WHERE id = ?");
                    $stmt->execute([$produit_id]);
                    $nom = $stmt->fetchColumn() ?: 'Produit inconnu';
                    throw new Exception("Stock insuffisant dans les lots pour le produit $nom (reste : $reste)");
                }
            }

            foreach ($_POST['produit_id'] as $i => $produit_id) {
                updateProduitQuantite($produit_id);
            }

            $montant_total = array_sum($_POST['prix_total']);
            $client = $_POST['client'];

            if (isset($_POST['vente_credit']) && $_POST['vente_credit'] == 1) {
                $stmt = $pdo->prepare("INSERT INTO credits (client, vente_id, montant, type, commentaire) VALUES (?, ?, ?, 'credit', ?)");
                $stmt->execute([$client, $vente_id, $montant_total, 'Vente à crédit (ajoutée)']);
                file_put_contents('../debug.log', date('c') . " - Crédit ajouté pour vente ID $vente_id, montant $montant_total\n", FILE_APPEND);
            }

            $pdo->commit();
            $success = urlencode("Vente enregistrée avec succès.");
            log_operation("Ajout d'une vente", "ventes.php", true); // Ajout du log
            file_put_contents('../debug.log', date('c') . " - Vente OK\n", FILE_APPEND);
            header("Location: ../vue/ventes.php?success=$success");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = urlencode("Erreur : " . $e->getMessage());
            file_put_contents('../debug.log', date('c') . " - Exception dans ajout vente : " . $e->getMessage() . "\n", FILE_APPEND);
            header("Location: ../vue/ventes.php?error=$error");
            exit;
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'edit' && isset($_POST['vente_id'])) {
        $vente_id = intval($_POST['vente_id']);
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("UPDATE ventes SET client=?, date_vente=?, categorie_client=?, vente_credit=? WHERE id=?");
            $stmt->execute([
                $_POST['client'],
                $_POST['date_vente'],
                $_POST['categorie_client'],
                isset($_POST['vente_credit']) && $_POST['vente_credit'] == 1 ? 1 : 0,
                $vente_id
            ]);

            $stmt = $pdo->prepare("SELECT produit_id, quantite FROM vente_details WHERE vente_id=?");
            $stmt->execute([$vente_id]);
            $old_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($old_details as $detail) {
                $stmt2 = $pdo->prepare("UPDATE stocks SET quantite = quantite + ? WHERE produit_id = ?");
                $stmt2->execute([$detail['quantite'], $detail['produit_id']]);

                $stmt_lots = $pdo->prepare("SELECT lot_id, quantite FROM vente_lots WHERE vente_id = ? AND lot_id IN (SELECT id FROM lots WHERE produit_id = ?)");
                $stmt_lots->execute([$vente_id, $detail['produit_id']]);
                $repartitions = $stmt_lots->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($repartitions)) {
                    foreach ($repartitions as $rep) {
                        $stmt_update = $pdo->prepare("UPDATE lots SET quantite = quantite + ? WHERE id = ?");
                        $stmt_update->execute([$rep['quantite'], $rep['lot_id']]);
                    }
                } else {
                    restoreSortieMouvement($detail['quantite']);
                }
            }

            $pdo->prepare("DELETE FROM vente_lots WHERE vente_id=?")->execute([$vente_id]);
            $pdo->prepare("DELETE FROM vente_details WHERE vente_id=?")->execute([$vente_id]);

            foreach ($_POST['produit_id'] as $i => $produit_id) {
                $stmt = $pdo->prepare("INSERT INTO vente_details (vente_id, produit_id, quantite, prix_unitaire, remise, prix_total) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $vente_id,
                    $produit_id,
                    $_POST['quantite'][$i],
                    $_POST['prix_unitaire'][$i],
                    $_POST['remise'][$i],
                    $_POST['prix_total'][$i]
                ]);
                $stmt2 = $pdo->prepare("UPDATE stocks SET quantite = quantite - ? WHERE produit_id = ?");
                $stmt2->execute([$_POST['quantite'][$i], $produit_id]);
                $reste = sortieFEFO($produit_id, $_POST['quantite'][$i], $vente_id);
                if ($reste > 0) {
                    $stmt = $pdo->prepare("SELECT nom FROM produits WHERE id = ?");
                    $stmt->execute([$produit_id]);
                    $nom = $stmt->fetchColumn() ?: 'Produit inconnu';
                    throw new Exception("Stock insuffisant dans les lots pour le produit $nom (reste : $reste)");
                }
            }

            foreach ($_POST['produit_id'] as $i => $produit_id) {
                updateProduitQuantite($produit_id);
            }

            $montant_total = array_sum($_POST['prix_total']);
            $client = $_POST['client'];

            $stmt = $pdo->prepare("SELECT id FROM credits WHERE vente_id = ? AND type = 'credit'");
            $stmt->execute([$vente_id]);
            $credit_existe = $stmt->fetchColumn();

            if (isset($_POST['vente_credit']) && $_POST['vente_credit'] == 1) {
                if ($credit_existe) {
                    $stmt = $pdo->prepare("UPDATE credits SET montant = ? WHERE vente_id = ? AND type = 'credit'");
                    $stmt->execute([$montant_total, $vente_id]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO credits (client, vente_id, montant, type, commentaire) VALUES (?, ?, ?, 'credit', ?)");
                    $stmt->execute([$client, $vente_id, $montant_total, 'Vente à crédit (modifiée)']);
                }
            } else {
                if ($credit_existe) {
                    $stmt = $pdo->prepare("DELETE FROM credits WHERE vente_id = ? AND type = 'credit'");
                    $stmt->execute([$vente_id]);
                }
            }

            $pdo->commit();
            $success = urlencode("Vente modifiée avec succès.");
            log_operation("Modification d'une vente", "ventes.php", true); // Ajout du log
            header("Location: ../vue/ventes.php?success=$success");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = urlencode("Erreur : " . $e->getMessage());
            file_put_contents('../debug.log', date('c') . " - Exception dans modification vente : " . $e->getMessage() . "\n", FILE_APPEND);
            header("Location: ../vue/ventes.php?error=$error");
            exit;
        }
    }

    if (isset($_GET['delete'])) {
        $vente_id = intval($_GET['delete']);
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("SELECT produit_id, quantite FROM vente_details WHERE vente_id=?");
            $stmt->execute([$vente_id]);
            $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($details as $detail) {
                $stmt2 = $pdo->prepare("UPDATE stocks SET quantite = quantite + ? WHERE produit_id = ?");
                $stmt2->execute([$detail['quantite'], $detail['produit_id']]);
                $stmt_lots = $pdo->prepare("SELECT lot_id, quantite FROM vente_lots WHERE vente_id = ? AND lot_id IN (SELECT id FROM lots WHERE produit_id = ?)");
                $stmt_lots->execute([$vente_id, $detail['produit_id']]);
                $repartitions = $stmt_lots->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($repartitions)) {
                    foreach ($repartitions as $rep) {
                        $stmt_update = $pdo->prepare("UPDATE lots SET quantite = quantite + ? WHERE id = ?");
                        $stmt_update->execute([$rep['quantite'], $rep['lot_id']]);
                    }
                } else {
                    restoreSortieMouvement($detail['quantite']);
                }
            }
            $pdo->prepare("DELETE FROM vente_lots WHERE vente_id = ?")->execute([$vente_id]);
            $pdo->prepare("DELETE FROM vente_details WHERE vente_id = ?")->execute([$vente_id]);
            $pdo->prepare("DELETE FROM ventes WHERE id = ?")->execute([$vente_id]);
            $pdo->commit();
            $success = urlencode("Vente supprimée avec succès.");
            log_operation("Suppression d'une vente", "ventes.php", true); // Ajout du log
            header("Location: ../vue/ventes.php?success=$success");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = urlencode("Erreur : " . $e->getMessage());
            file_put_contents('../debug.log', date('c') . " - Exception dans suppression vente : " . $e->getMessage() . "\n", FILE_APPEND);
            header("Location: ../vue/ventes.php?error=$error");
            exit;
        }
    }

    $ventes_raw = $pdo->query("
        SELECT v.id AS vente_id, v.client, v.date_vente, v.categorie_client, v.vente_credit,
               d.produit_id, d.quantite, d.prix_unitaire, d.remise, d.prix_total,
               p.nom AS produit_nom, pf.nom AS parfum_nom
        FROM ventes v
        LEFT JOIN vente_details d ON v.id = d.vente_id
        LEFT JOIN produits p ON d.produit_id = p.id
        LEFT JOIN parfums pf ON p.parfum_id = pf.id
        ORDER BY v.id DESC, d.id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $ventes = [];
    foreach ($ventes_raw as $row) {
        $id = $row['vente_id'];
        if (!isset($ventes[$id])) {
            $ventes[$id] = [
                'id' => $id,
                'client' => $row['client'],
                'date_vente' => $row['date_vente'],
                'categorie_client' => $row['categorie_client'],
                'vente_credit' => $row['vente_credit'],
                'produits' => []
            ];
        }
        if ($row['produit_id']) {
            $ventes[$id]['produits'][] = [
                'nom' => $row['produit_nom'],
                'parfum' => $row['parfum_nom'],
                'quantite' => $row['quantite'],
                'prix_unitaire' => $row['prix_unitaire'],
                'remise' => $row['remise'],
                'prix_total' => $row['prix_total']
            ];
        }
    }

    $produits = $pdo->query("
        SELECT p.id, p.nom, pf.nom AS parfum_nom, p.prix_unitaire
        FROM produits p
        LEFT JOIN parfums pf ON p.parfum_id = pf.id
        WHERE p.is_deleted = 0
        ORDER BY p.nom ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    if (!isset($ventes)) $ventes = [];
    if (!isset($produits)) $produits = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'paiement') {
        $stmt = $pdo->prepare("
            SELECT SUM(CASE WHEN type='credit' THEN montant ELSE 0 END) -
                   SUM(CASE WHEN type='paiement' THEN montant ELSE 0 END) AS solde
            FROM credits WHERE client = ? GROUP BY client
        ");
        $stmt->execute([$_POST['client']]);
        $solde_client = $stmt->fetchColumn() ?: 0;

        $montant = floatval($_POST['montant']);
        if ($montant > $solde_client) {
            header('Location: credits.php?client=' . urlencode($_POST['client']) . '&error=Montant trop élevé');
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO credits (client, montant, type, commentaire) VALUES (?, ?, 'paiement', ?)");
        $stmt->execute([$_POST['client'], $montant, $_POST['commentaire']]);
        header('Location: credits.php?success=1');
        exit;
    }

} catch (Throwable $e) {
    $error = urlencode("Erreur : " . $e->getMessage());
    file_put_contents('../debug.log', date('c') . " - Exception : " . $e->getMessage() . "\n", FILE_APPEND);
    header("Location: ../vue/ventes.php?error=$error");
    exit;
}
?>