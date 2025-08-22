<?php
require_once '../model/db.php';
require_once '../lib/fpdf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vente_id'])) {
    $client = $_POST['client'];
    $lieu_livraison = $_POST['lieu_livraison'];
    $ville = $_POST['ville'];
    $contact = $_POST['contact'];
    $bon_commande = isset($_POST['bon_commande']) ? $_POST['bon_commande'] : '';
    $bon_livraison = isset($_POST['bon_livraison']) ? $_POST['bon_livraison'] : '';
    $vente_id = intval($_POST['vente_id']);

    // Récupère uniquement la vente sélectionnée
    $stmt = $pdo->prepare("
        SELECT v.date_vente, v.client, v.categorie_client, d.quantite, d.prix_unitaire, d.prix_total, p.nom AS produit_nom, pf.nom AS parfum_nom
        FROM ventes v
        JOIN vente_details d ON v.id = d.vente_id
        JOIN produits p ON d.produit_id = p.id
        LEFT JOIN parfums pf ON p.parfum_id = pf.id
        WHERE v.id = ?
    ");
    $stmt->execute([$vente_id]);
    $ventes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($ventes)) {
        die('Aucune vente récente pour cette sélection.');
    }

    // Génération automatique du bon de livraison
    $date_bon = date('d/m/Y');
    $numero_bon = 'FA' . rand(1000, 9999) . '/' . date('mY') . ' du ' . $date_bon;

    // Infos facture
    $date_facture = date('d/m/Y');
    $numero_facture = 'FAC' . rand(100000, 999999);

    // Calcul du total
    $total = array_sum(array_column($ventes, 'prix_total'));
    $total_clean = floatval(str_replace([' ', ','], ['', '.'], $total));

    // Création PDF avec marges 25mm
    $pdf = new FPDF();
    $pdf->SetMargins(25, 25, 25);
    $pdf->SetTopMargin(25);
    $pdf->AddPage();

    // Logo décalé vers le bas (y = 18 par exemple)
    $logoPath = __DIR__ . '/../img/logo.png';
    if (file_exists($logoPath)) {
        $pdf->Image($logoPath, 25, 18, 30); // y=18 au lieu de 10
    }

    // Titre vert
    $pdf->SetTextColor(79, 209, 139);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'AFRIBIOPROD'), 0, 1, 'C');

    // Barre horizontale verte sous le titre
    $pdf->SetDrawColor(79, 209, 139);
    $pdf->SetLineWidth(3);
    $pdf->Line(25, $pdf->GetY(), $pdf->GetPageWidth() - 25, $pdf->GetY());
    $pdf->SetLineWidth(0.8); // Réinitialise l'épaisseur
    $pdf->SetDrawColor(0, 0, 0); // Bordures suivantes en noir

    $pdf->SetTextColor(0, 0, 0); // Texte noir pour la suite
    $pdf->Ln(5);

    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'FACTURE N° ' . $numero_facture), 0, 1, 'C');
    $pdf->Ln(2);

    // Infos client
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 8, 'Date : ' . $date_facture, 0, 1);
    $pdf->Cell(0, 8, 'Client : ' . $client, 0, 1);
    $pdf->Cell(0, 8, 'Ville : ' . $ville, 0, 1);
    $pdf->Cell(0, 8, 'Contact : ' . $contact, 0, 1);

    // Ajout des bons
    if ($lieu_livraison) {
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetFillColor(220, 220, 220);
        $pdf->Cell(0, 8, 'Lieu de livraison : ' . $lieu_livraison, 0, 1, 'L', true);
    }
    if ($bon_commande) {
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetFillColor(220, 220, 220);
        $pdf->Cell(0, 8, 'Bon de commande : ' . $bon_commande, 0, 1, 'L', true);
    }
    if ($bon_livraison) {
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetFillColor(220, 220, 220);
        $pdf->Cell(0, 8, 'Bon de livraison : ' . $bon_livraison, 0, 1, 'L', true);
    }

    $pdf->Ln(2);

    // Tableau centré
    $tableWidth = 155; // largeur du tableau
    $startX = ($pdf->GetPageWidth() - $tableWidth) / 2;
    $pdf->SetX($startX);

    // Bordures lisses (épaisseur fine)
    $pdf->SetLineWidth(0.3);

    // En-tête du tableau
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->SetFillColor(220, 220, 220);
    $pdf->Cell(10, 8, 'REF', 1, 0, 'C');
    $pdf->Cell(70, 8, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'Désignation'), 1, 0, 'C');
    $pdf->Cell(25, 8, 'Prix Unitaire', 1, 0, 'C');
    $pdf->Cell(20, 8, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'Quantité'), 1, 0, 'C');
    $pdf->Cell(30, 8, 'Prix Total', 1, 1, 'C');

    $pdf->SetFont('Arial', '', 10);
    foreach ($ventes as $i => $v) {
        $designation = $v['produit_nom'];
        if (!empty($v['parfum_nom']))
            $designation .= '-' . $v['parfum_nom'];
        $pdf->SetX($startX);
        $pdf->Cell(10, 8, $i + 1, 1, 0, 'C');
        $pdf->Cell(70, 8, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $designation), 1, 0, 'L');
        $pdf->Cell(25, 8, number_format($v['prix_unitaire'], 2, ',', ' '), 1, 0, 'R');
        $pdf->Cell(20, 8, $v['quantite'], 1, 0, 'C');
        $pdf->Cell(30, 8, number_format($v['prix_total'], 2, ',', ' '), 1, 1, 'R');
    }

    // Total
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetX($startX);
    $pdf->Cell(125, 8, 'TOTAL TTC', 1, 0, 'R');
    $pdf->Cell(30, 8, number_format($total, 2, ',', ' ') . ' F', 1, 1, 'R');
    $pdf->Ln(10);

    // Montant en lettres
    $pdf->SetFont('Arial', '', 11);
    $pdf->SetX($startX);
    $pdf->Cell(
        $tableWidth,
        8,
        iconv(
            'UTF-8',
            'ISO-8859-1//TRANSLIT',
            'Facture arrêtée au montant de : ' . ucfirst(convert_number_to_words($total_clean)) . ' FRANCS CFA'
        ),
        0,
        1,
        'L'
    );

    // Signature
    $pdf->Ln(15);
    $pdf->SetX($startX);
    $pdf->Cell($tableWidth, 8, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'Signature et cachet'), 0, 1, 'C');

    // Informations de contact en bas à gauche
    $pdf->SetY(-30); // Positionne à 30mm du bas
    $pdf->SetFont('Arial', '', 10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->SetX(25); // marge gauche
    $pdf->Cell(0, 6, 'afribioprod@gmail.com | TEL: 691.44.26.92 / 673.42.75.82', 0, 1, 'L');
    // $pdf->SetX(25);
    // $pdf->Cell(0,6,'691.44.26.92 / 673.42.75.82',0,1,'L');

    // Génère le PDF
    $pdf->Output('I', 'facture_' . $numero_facture . '.pdf');
    exit;
}

// Fonction pour convertir le montant en lettres (simple version)
function convert_number_to_words($number)
{
    if (!is_numeric($number))
        return $number;
    if (class_exists('NumberFormatter')) {
        $f = new NumberFormatter("fr", NumberFormatter::SPELLOUT);
        $text = $f->format($number);
        if ($text !== false) {
            return $text;
        }
    }
    // Fallback très basique
    $words = [
        0 => 'zéro',
        1 => 'un',
        2 => 'deux',
        3 => 'trois',
        4 => 'quatre',
        5 => 'cinq',
        6 => 'six',
        7 => 'sept',
        8 => 'huit',
        9 => 'neuf',
        10 => 'dix'
    ];
    if (isset($words[(int) $number]))
        return $words[(int) $number];
    return $number;
}
?>