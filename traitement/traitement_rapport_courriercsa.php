<?php
 // Initialisation de la connexion
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    die("Erreur de connexion à la base de données: " . $mysqli->connect_error);
}

// Récupérer les données pour les filtres
$years = [];
$query_years = "SELECT DISTINCT YEAR(date) as year FROM courriercsa ORDER BY year DESC";
$result_years = $mysqli->query($query_years);
while ($row = $result_years->fetch_assoc()) {
    $years[] = $row['year'];
}

// Traitement des filtres
$type_rapport = $_GET['type_rapport'] ?? 'mensuel';
$mois = $_GET['mois'] ?? date('m');
$annee = $_GET['annee'] ?? date('Y');
$format = $_GET['format'] ?? 'html';

// Paramètres de pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 20; // Nombre d'éléments par page
$offset = ($page - 1) * $per_page;

// Validation des données
$mois = intval($mois);
$annee = intval($annee);
if ($page < 1) $page = 1;

// Construire la requête selon le type de rapport
$where_clause = "";
$group_by = "";
$titre_periode = "";

if ($type_rapport == 'mensuel') {
    $where_clause = "WHERE MONTH(date) = $mois AND YEAR(date) = $annee";
    $titre_periode = "Mois de " . getMonthName($mois) . " $annee";
    $group_by = "GROUP BY Nature, Type, DAY(date)";
} else {
    $where_clause = "WHERE YEAR(date) = $annee";
    $titre_periode = "Année $annee";
    $group_by = "GROUP BY Nature, Type, MONTH(date)";
}

// Requête pour les statistiques
$query_stats = "
    SELECT 
        Nature,
        Type,
        COUNT(*) as total,
        " . ($type_rapport == 'mensuel' ? "DAY(date)" : "MONTH(date)") . " as periode
    FROM courriercsa
    $where_clause
    $group_by
    ORDER BY date DESC
";

$result_stats = $mysqli->query($query_stats);
$statistiques = [];
$total_general = 0;

while ($row = $result_stats->fetch_assoc()) {
    $statistiques[] = $row;
    $total_general += $row['total'];
}

// Requête pour compter le total des détails (pour la pagination)
$query_count = "
    SELECT COUNT(*) as total
    FROM courriercsa c
    LEFT JOIN suivi_courriercsa sc ON c.id_courriercsa = sc.id_courriercsa
    $where_clause
";

$result_count = $mysqli->query($query_count);
$row_count = $result_count->fetch_assoc();
$total_details = $row_count['total'];
$total_pages = ceil($total_details / $per_page);

// Requête pour la liste détaillée avec pagination
$query_details = "
    SELECT 
        c.*,
        sc.destinataire,
        sc.statut_1,
        sc.statut_2,
        sc.statut_3
    FROM courriercsa c
    LEFT JOIN suivi_courriercsa sc ON c.id_courriercsa = sc.id_courriercsa
    $where_clause
    ORDER BY c.date DESC, c.Numero_Courrier DESC
    LIMIT $per_page OFFSET $offset
";

$result_details = $mysqli->query($query_details);
$details = [];
while ($row = $result_details->fetch_assoc()) {
    $details[] = $row;
}

// Pour les exports PDF/Excel, nous avons besoin de TOUS les détails
if ($format == 'pdf' || $format == 'excel') {
    $query_all_details = "
        SELECT 
            c.*,
            sc.destinataire,
            sc.statut_1,
            sc.statut_2,
            sc.statut_3
        FROM courriercsa c
        LEFT JOIN suivi_courriercsa sc ON c.id_courriercsa = sc.id_courriercsa
        $where_clause
        ORDER BY c.date DESC, c.Numero_Courrier DESC
    ";
    
    $result_all_details = $mysqli->query($query_all_details);
    $all_details = [];
    while ($row = $result_all_details->fetch_assoc()) {
        $all_details[] = $row;
    }
}

// Fermer la connexion
$mysqli->close();

// Fonction pour obtenir le nom du mois
function getMonthName($month) {
    $months = [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
        5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
        9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
    ];
    return $months[$month] ?? '';
}

// Fonction pour générer les liens de pagination
function generatePaginationLinks($current_page, $total_pages, $base_url) {
    $links = [];
    
    // Bouton Précédent
    if ($current_page > 1) {
        $links[] = [
            'url' => $base_url . '&page=' . ($current_page - 1),
            'label' => '&laquo; Précédent',
            'active' => false,
            'disabled' => false
        ];
    } else {
        $links[] = [
            'url' => '#',
            'label' => '&laquo; Précédent',
            'active' => false,
            'disabled' => true
        ];
    }
    
    // Pages
    $start_page = max(1, $current_page - 2);
    $end_page = min($total_pages, $current_page + 2);
    
    if ($start_page > 1) {
        $links[] = [
            'url' => $base_url . '&page=1',
            'label' => '1',
            'active' => false,
            'disabled' => false
        ];
        if ($start_page > 2) {
            $links[] = [
                'url' => '#',
                'label' => '...',
                'active' => false,
                'disabled' => true
            ];
        }
    }
    
    for ($i = $start_page; $i <= $end_page; $i++) {
        $links[] = [
            'url' => $base_url . '&page=' . $i,
            'label' => $i,
            'active' => ($i == $current_page),
            'disabled' => false
        ];
    }
    
    if ($end_page < $total_pages) {
        if ($end_page < $total_pages - 1) {
            $links[] = [
                'url' => '#',
                'label' => '...',
                'active' => false,
                'disabled' => true
            ];
        }
        $links[] = [
            'url' => $base_url . '&page=' . $total_pages,
            'label' => $total_pages,
            'active' => false,
            'disabled' => false
        ];
    }
    
    // Bouton Suivant
    if ($current_page < $total_pages) {
        $links[] = [
            'url' => $base_url . '&page=' . ($current_page + 1),
            'label' => 'Suivant &raquo;',
            'active' => false,
            'disabled' => false
        ];
    } else {
        $links[] = [
            'url' => '#',
            'label' => 'Suivant &raquo;',
            'active' => false,
            'disabled' => true
        ];
    }
    
    return $links;
}

// Validation des données de session
$nom = htmlspecialchars($_SESSION['Nom'] ?? '', ENT_QUOTES, 'UTF-8');
$prenom = htmlspecialchars($_SESSION['Prenom'] ?? '', ENT_QUOTES, 'UTF-8');
$fonction = htmlspecialchars($_SESSION['Fonction'] ?? '', ENT_QUOTES, 'UTF-8');

// Gestion des exports
if ($format == 'pdf' || $format == 'excel') {
    require_once '../../traitement/rapport_fonctions.php';
    
    if ($format == 'pdf') {
        genererRapportPDF('csa', $type_rapport, $mois, $annee, $statistiques, $all_details, $titre_periode);
        exit();
    } elseif ($format == 'excel') {
        genererRapportExcel('csa', $type_rapport, $mois, $annee, $statistiques, $all_details, $titre_periode);
        exit();
    }
}

// Construire l'URL de base pour la pagination (sans le paramètre page)
$base_url_params = $_GET;
unset($base_url_params['page']);
$base_url = '?' . http_build_query($base_url_params);