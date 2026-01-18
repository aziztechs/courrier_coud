<?php
// Fonctions pour générer les rapports PDF et Excel

// Fonction pour vérifier et charger TCPDF (DÉFINIE AU NIVEAU GLOBAL)
function chargerTCPDF() {
    $tcpdf_paths = [
        '../../vendor/tcpdf/tcpdf.php',  // Composer install
        '../../tcpdf/tcpdf.php',                    // Ancien emplacement
        '../../../tcpdf/tcpdf.php',                 // Autre emplacement possible
        '../../lib/tcpdf/tcpdf.php',                // Autre emplacement
        '../../TCPDF/tcpdf.php',                    // Autre emplacement
    ];
    
    foreach ($tcpdf_paths as $path) {
        if (file_exists($path)) {
            require_once($path);
            return true;
        }
    }
    
    return false;
}

function genererRapportPDF($type, $type_rapport, $mois, $annee, $statistiques, $details, $titre_periode) {
    // Essayer de charger TCPDF
    if (!chargerTCPDF()) {
        // Si TCPDF n'est pas disponible, générer un rapport HTML simple
        genererRapportPDFSimple($type, $type_rapport, $mois, $annee, $statistiques, $details, $titre_periode);
        return;
    }
    
    // Créer une instance de TCPDF
    $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
    
    // Configuration du document
    $pdf->SetCreator('COUD - Système de Gestion des Courriers');
    $pdf->SetAuthor('Centre des Oeuvres Universitaires de Dakar (COUD)');
    $pdf->SetTitle('Rapport ' . ($type == 'csa' ? 'CSA' : '') . ' - ' . $titre_periode);
    $pdf->SetSubject('Rapport statistique des courriers');
    
    // Supprimer le header et footer par défaut
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(true); // Activer le footer pour le numéro de page
    
    // Définir les marges (réduites pour maximiser l'espace)
    $pdf->SetMargins(10, 10, 10); // Gauche, Haut, Droite
    $pdf->SetAutoPageBreak(true, 15); // Bas avec marge de 15mm (pour le footer)
    
    // Pied de page personnalisé
    $pdf->SetFooterMargin(10);
    $pdf->setFooterFont(Array('helvetica', 'I', 8));
    
    // Ajouter une page
    $pdf->AddPage();
    
    // Couleurs
    $color_primary = $type == 'csa' ? array(107, 70, 193) : array(102, 126, 234);
    $color_secondary = array(59, 130, 246);
    $color_success = array(16, 185, 129);
    $color_warning = array(245, 158, 11);
    $color_danger = array(239, 68, 68);
    
    // Header personnalisé (hauteur réduite)
    $pdf->SetFillColor($color_primary[0], $color_primary[1], $color_primary[2]);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 12, 'CENTRE DES OEUVRES UNIVERSITAIRES DE DAKAR (COUD)', 0, 1, 'C', true);
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 8, 'RAPPORT DES COURRIERS ' . ($type == 'csa' ? 'CSA' : ''), 0, 1, 'C', true);
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Cell(0, 7, $titre_periode, 0, 1, 'C', true);
    
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln(2);
    
    // Informations de génération
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(0, 5, 'Généré le: ' . date('d/m/Y à H:i:s'), 0, 1);
    $pdf->Cell(0, 5, 'Type de rapport: ' . ($type_rapport == 'mensuel' ? 'Mensuel' : 'Annuel'), 0, 1);
    $pdf->Ln(2);
    
    // Statistiques
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(0, 8, 'STATISTIQUES', 0, 1, 'L', true);
    $pdf->Ln(1);
    
    // Calcul des totaux
    $total_arrive = array_sum(array_column(array_filter($statistiques, function($s) { return $s['Nature'] == 'arrive'; }), 'total'));
    $total_depart = array_sum(array_column(array_filter($statistiques, function($s) { return $s['Nature'] == 'depart'; }), 'total'));
    $total_interne = array_sum(array_column(array_filter($statistiques, function($s) { return $s['Type'] == 'interne'; }), 'total'));
    $total_externe = array_sum(array_column(array_filter($statistiques, function($s) { return $s['Type'] == 'externe'; }), 'total'));
    $total_general = $total_arrive + $total_depart;
    
    // Tableau des statistiques
    $pdf->SetFont('helvetica', '', 9);
    
    $headers = array('Nature', 'Type', 'Total');
    $widths = array(60, 60, 40);
    
    // En-tête du tableau
    $pdf->SetFillColor(220, 220, 220);
    for($i = 0; $i < count($headers); $i++) {
        $pdf->Cell($widths[$i], 6, $headers[$i], 1, 0, 'C', true);
    }
    $pdf->Ln();
    
    // Données
    $pdf->SetFillColor(245, 255, 245);
    $pdf->Cell($widths[0], 6, 'Arrivés', 1, 0, 'L', true);
    $pdf->Cell($widths[1], 6, '-', 1, 0, 'C', true);
    $pdf->Cell($widths[2], 6, $total_arrive, 1, 1, 'C', true);
    
    $pdf->SetFillColor(245, 245, 255);
    $pdf->Cell($widths[0], 6, 'Départ', 1, 0, 'L', true);
    $pdf->Cell($widths[1], 6, '-', 1, 0, 'C', true);
    $pdf->Cell($widths[2], 6, $total_depart, 1, 1, 'C', true);
    
    $pdf->SetFillColor(255, 255, 245);
    $pdf->Cell($widths[0], 6, '-', 1, 0, 'C', true);
    $pdf->Cell($widths[1], 6, 'Internes', 1, 0, 'L', true);
    $pdf->Cell($widths[2], 6, $total_interne, 1, 1, 'C', true);
    
    $pdf->SetFillColor(255, 245, 245);
    $pdf->Cell($widths[0], 6, '-', 1, 0, 'C', true);
    $pdf->Cell($widths[1], 6, 'Externes', 1, 0, 'L', true);
    $pdf->Cell($widths[2], 6, $total_externe, 1, 1, 'C', true);
    
    $pdf->SetFillColor($color_primary[0], $color_primary[1], $color_primary[2]);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('helvetica', 'B', 9);
    $pdf->Cell(array_sum($widths), 7, 'TOTAL GÉNÉRAL: ' . $total_general, 1, 1, 'C', true);
    
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln(3);
    
    // Détails des courriers - seulement si nous avons des données
    if (!empty($details)) {
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Cell(0, 8, 'DÉTAILS DES COURRIERS (' . count($details) . ' enregistrements)', 0, 1, 'L', true);
        $pdf->Ln(1);
        
        // Vérifier si on peut afficher des détails sur cette page ou si on doit aller à la page suivante
        $y_after_title = $pdf->GetY();
        $rows_per_page = 0;
        
        // Calculer combien de lignes peuvent tenir sur la page actuelle
        $page_height = 190; // Hauteur utilisable en mode paysage
        $row_height = 5; // Hauteur d'une ligne
        $available_height = $page_height - $y_after_title;
        $rows_fit_on_page = floor($available_height / $row_height) - 1;
        
        // Si on a trop peu d'espace pour afficher au moins 5 lignes, on passe à une nouvelle page
        if ($rows_fit_on_page < 5) {
            $pdf->AddPage();
            $pdf->SetFont('helvetica', 'B', 11);
            $pdf->SetFillColor(240, 240, 240);
            $pdf->Cell(0, 8, 'DÉTAILS DES COURRIERS (suite) (' . count($details) . ' enregistrements)', 0, 1, 'L', true);
            $pdf->Ln(1);
        }
        
        // En-têtes du tableau détaillé
        $pdf->SetFont('helvetica', 'B', 7);
        $pdf->SetFillColor(220, 220, 220);
        
        $headers_det = array('N° Courrier', 'Date', 'Objet', 'Expéditeur', 'Nature', 'Type', 'Destinataire');
        $widths_det = array(28, 18, 58, 38, 18, 18, 40);
        
        for($i = 0; $i < count($headers_det); $i++) {
            $pdf->Cell($widths_det[$i], 5, $headers_det[$i], 1, 0, 'C', true);
        }
        $pdf->Ln();
        
        // Données détaillées
        $pdf->SetFont('helvetica', '', 6.5);
        $fill = false;
        $fill_color = array(245, 245, 245);
        
        foreach ($details as $index => $courrier) {
            if ($index % 2 == 0) {
                $pdf->SetFillColor($fill_color[0], $fill_color[1], $fill_color[2]);
                $fill = true;
            } else {
                $pdf->SetFillColor(255, 255, 255);
                $fill = false;
            }
            
            // Gestion du texte trop long
            $objet = strlen($courrier['Objet']) > 60 ? substr($courrier['Objet'], 0, 57) . '...' : $courrier['Objet'];
            $expediteur = strlen($courrier['Expediteur']) > 25 ? substr($courrier['Expediteur'], 0, 22) . '...' : $courrier['Expediteur'];
            $destinataire = isset($courrier['destinataire']) && strlen($courrier['destinataire']) > 25 ? 
                          substr($courrier['destinataire'], 0, 22) . '...' : 
                          ($courrier['destinataire'] ?? '-');
            
            $pdf->Cell($widths_det[0], 5, $courrier['Numero_Courrier'], 1, 0, 'L', $fill);
            $pdf->Cell($widths_det[1], 5, date('d/m/Y', strtotime($courrier['date'])), 1, 0, 'C', $fill);
            $pdf->Cell($widths_det[2], 5, $objet, 1, 0, 'L', $fill);
            $pdf->Cell($widths_det[3], 5, $expediteur, 1, 0, 'L', $fill);
            $pdf->Cell($widths_det[4], 5, $courrier['Nature'], 1, 0, 'C', $fill);
            $pdf->Cell($widths_det[5], 5, $courrier['Type'], 1, 0, 'C', $fill);
            $pdf->Cell($widths_det[6], 5, $destinataire, 1, 1, 'L', $fill);
            
            // Vérifier si on a besoin d'une nouvelle page
            // On vérifie si la prochaine ligne dépassera la marge basse
            if ($pdf->GetY() + 10 > 190) { // 190 est proche du bas, laissant de la place pour une ligne
                // S'il reste des données, ajouter une nouvelle page
                if ($index < count($details) - 1) {
                    $pdf->AddPage();
                    // Réafficher les en-têtes sur la nouvelle page
                    $pdf->SetFont('helvetica', 'B', 11);
                    $pdf->SetFillColor(240, 240, 240);
                    $pdf->Cell(0, 8, 'DÉTAILS DES COURRIERS (suite) (' . count($details) . ' enregistrements)', 0, 1, 'L', true);
                    $pdf->Ln(1);
                    
                    $pdf->SetFont('helvetica', 'B', 7);
                    $pdf->SetFillColor(220, 220, 220);
                    for($i = 0; $i < count($headers_det); $i++) {
                        $pdf->Cell($widths_det[$i], 5, $headers_det[$i], 1, 0, 'C', true);
                    }
                    $pdf->Ln();
                    $pdf->SetFont('helvetica', '', 6.5);
                }
            }
        }
    } else {
        // Aucun détail à afficher
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Cell(0, 8, 'DÉTAILS DES COURRIERS (0 enregistrement)', 0, 1, 'L', true);
        $pdf->Ln(1);
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 10, 'Aucun courrier trouvé pour cette période.', 0, 1, 'C');
    }
    
    // Générer le PDF
    $filename = 'rapport_' . $type . '_' . ($type_rapport == 'mensuel' ? $mois . '_' : '') . $annee . '_' . date('Ymd_His') . '.pdf';
    $pdf->Output($filename, 'D');
    exit;
}