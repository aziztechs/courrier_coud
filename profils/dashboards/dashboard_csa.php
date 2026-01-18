<?php
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['password'])) {
    header('Location: /courrier_coud/');
    session_destroy();
    exit();
}

// Connexion à la base de données
require('../../traitement/courriercsa_fonctions.php');
include('../../activite.php');

// Récupération des statistiques
$stats = [
    'total_courriers' => 0,
    'courriers_arrivee' => 0,
    'courriers_depart' => 0,
    'courriers_internes' => 0,
    'courriers_externes' => 0,
    'courriers_non_traites' => 0,
    'courriers_suivi' => 0
];

// Requêtes pour les statistiques
$queries = [
    'total_courriers' => "SELECT COUNT(*) as count FROM courriercsa",
    'courriers_arrivee' => "SELECT COUNT(*) as count FROM courriercsa WHERE Nature = 'arrive' OR Nature = 'Arrivée'",
    'courriers_depart' => "SELECT COUNT(*) as count FROM courriercsa WHERE Nature = 'depart' OR Nature = 'Départ'",
    'courriers_internes' => "SELECT COUNT(*) as count FROM courriercsa WHERE Type = 'interne' OR Type = 'Interne'",
    'courriers_externes' => "SELECT COUNT(*) as count FROM courriercsa WHERE Type = 'externe' OR Type = 'Externe'",
    'courriers_suivi' => "SELECT COUNT(*) as count FROM suivi_courriercsa WHERE destinataire IS NOT NULL AND destinataire != ''",
    'courriers_non_traites' => "SELECT COUNT(*) as count FROM courriercsa WHERE statut = 'non_traite' OR statut IS NULL OR statut = ''"
];

foreach ($queries as $key => $sql) {
    try {
        $result = $connexion->query($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            $stats[$key] = $row ? $row['count'] : 0;
            $result->free();
        } else {
            $stats[$key] = 0;
            error_log("Erreur requête $key: " . $connexion->error);
        }
    } catch (Exception $e) {
        $stats[$key] = 0;
        error_log("Exception requête $key: " . $e->getMessage());
    }
}

// Récupération des derniers courriers
$last_courriers = [];
try {
    $query = "SELECT c.* 
              FROM courriercsa c 
              ORDER BY c.date DESC, c.id_courriercsa DESC 
              LIMIT 8";
    $result = $connexion->query($query);
    if ($result) {
        $last_courriers = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    }
} catch (Exception $e) {
    error_log("Erreur récupération derniers courriers: " . $e->getMessage());
}

// Statistiques mensuelles pour le graphique
$monthly_stats = [];
try {
    for ($i = 5; $i >= 0; $i--) {
        $month = date('m', strtotime("-$i months"));
        $year = date('Y', strtotime("-$i months"));
        $month_name = date('M', strtotime("-$i months"));
        
        $query = "SELECT COUNT(*) as count FROM courriercsa 
                  WHERE MONTH(date) = ? AND YEAR(date) = ?";
        
        $stmt = $connexion->prepare($query);
        if ($stmt) {
            $stmt->bind_param('ii', $month, $year);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $count = $row ? $row['count'] : 0;
            $stmt->close();
        } else {
            $count = 0;
        }
        
        $monthly_stats[] = [
            'month' => $month_name,
            'count' => $count
        ];
    }
} catch (Exception $e) {
    error_log("Erreur statistiques mensuelles: " . $e->getMessage());
    // Valeurs par défaut si erreur
    $monthly_stats = [
        ['month' => 'Jan', 'count' => 0],
        ['month' => 'Fév', 'count' => 0],
        ['month' => 'Mar', 'count' => 0],
        ['month' => 'Avr', 'count' => 0],
        ['month' => 'Mai', 'count' => 0],
        ['month' => 'Juin', 'count' => 0]
    ];
}

// Récupération des courriers urgents
$urgent_courriers = [];
try {
    // Vérifiez si la colonne 'priorite' existe
    $check_column = $connexion->query("SHOW COLUMNS FROM courriercsa LIKE 'priorite'");
    if ($check_column && $check_column->num_rows > 0) {
        $query_urgent = "SELECT * FROM courriercsa 
                         WHERE priorite = 'urgent' OR priorite = 'Urgent' 
                         ORDER BY date DESC 
                         LIMIT 5";
        $result = $connexion->query($query_urgent);
        if ($result) {
            $urgent_courriers = $result->fetch_all(MYSQLI_ASSOC);
            $result->free();
        }
    }
} catch (Exception $e) {
    error_log("Erreur récupération courriers urgents: " . $e->getMessage());
}

// Statistiques pour aujourd'hui
$today_stats = [
    'today_courriers' => 0,
    'today_traites' => 0
];

try {
    $today = date('Y-m-d');
    $query_today = "SELECT COUNT(*) as count FROM courriercsa WHERE DATE(date) = ?";
    $stmt = $connexion->prepare($query_today);
    if ($stmt) {
        $stmt->bind_param('s', $today);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $today_stats['today_courriers'] = $row ? $row['count'] : 0;
        $stmt->close();
    }
} catch (Exception $e) {
    error_log("Erreur statistiques aujourd'hui: " . $e->getMessage());
}

// Vérification du mode débogage
$debug_mode = false;
if ($debug_mode) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestion Courrier CSA</title>
    <link rel="icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <?php include('../../headcsa.php'); ?>
    
    <!-- Alerte d'erreur (seulement en mode débogage) -->
    <?php if ($debug_mode && $connexion->error): ?>
    <div class="error-alert alert alert-warning alert-dismissible fade show" role="alert">
        <strong>Erreur base de données :</strong> <?php echo htmlspecialchars($connexion->error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
    
    <div class="dashboard-header">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-2"><i class="bi bi-speedometer2 me-2"></i>Tableau de Bord</h1>
                    <div class="welcome-text">Gestion du Courrier - Secrétariat CSA</div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="user-info-section d-inline-block">
                        <p class="mb-0">
                            <i class="bi bi-person-circle me-2"></i>
                            <strong><?= htmlspecialchars($_SESSION['Prenom'] . ' ' . $_SESSION['Nom']) ?></strong>
                            <br>
                            <small><?= htmlspecialchars($_SESSION['Fonction']) ?></small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Cartes de statistiques -->
        <div class="row mb-4 g-4">
            <div class="col-xl-2 col-lg-4 col-md-6">
                <a href="../courrierscsa/liste_courrierscsa.php?filter=all" class="text-decoration-none">
                    <div class="card text-white bg-primary stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="stat-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="trend-indicator">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                            </div>
                            <div class="card-title">TOTAL COURRIERS</div>
                            <div class="stat-number"><?= number_format($stats['total_courriers']) ?></div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-xl-2 col-lg-4 col-md-6">
                <a href="../courrierscsa/liste_courrierscsa.php?search=arrive" class="text-decoration-none">
                    <div class="card text-white bg-success stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="stat-icon">
                                    <i class="bi bi-download"></i>
                                </div>
                            </div>
                            <div class="card-title">ARRIVÉS</div>
                            <div class="stat-number"><?= number_format($stats['courriers_arrivee']) ?></div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-xl-2 col-lg-4 col-md-6">
                <a href="../courrierscsa/liste_courrierscsa.php?search=depart" class="text-decoration-none">
                    <div class="card text-white bg-info stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="stat-icon">
                                    <i class="bi bi-upload"></i>
                                </div>
                            </div>
                            <div class="card-title">DÉPARTS</div>
                            <div class="stat-number"><?= number_format($stats['courriers_depart']) ?></div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-xl-2 col-lg-4 col-md-6">
                <a href="../courrierscsa/liste_courrierscsa.php?search=interne" class="text-decoration-none">
                    <div class="card text-white bg-warning stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="stat-icon">
                                    <i class="bi bi-house-door"></i>
                                </div>
                            </div>
                            <div class="card-title">INTERNES</div>
                            <div class="stat-number"><?= number_format($stats['courriers_internes']) ?></div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-xl-2 col-lg-4 col-md-6">
                <a href="../courrierscsa/liste_courrierscsa.php?search=externe" class="text-decoration-none">
                    <div class="card text-white bg-secondary stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="stat-icon">
                                    <i class="bi bi-globe"></i>
                                </div>
                            </div>
                            <div class="card-title">EXTERNES</div>
                            <div class="stat-number"><?= number_format($stats['courriers_externes']) ?></div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-xl-2 col-lg-4 col-md-6">
                <a href="../suiviscourcsa/liste_suivi_courrierscsa.php" class="text-decoration-none">
                    <div class="card text-white bg-danger stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="stat-icon">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                            </div>
                            <div class="card-title">EN SUIVI</div>
                            <div class="stat-number"><?= number_format($stats['courriers_suivi']) ?></div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Derniers courriers -->
            <div class="col-xl-8">
                <div class="dashboard-section">
                    <div class="section-header">
                        <h5><i class="bi bi-envelope-paper"></i> Derniers Courriers</h5>
                    </div>
                    <?php if (!empty($last_courriers)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center">N° Courrier</th>
                                    <th class="text-center">Date</th>
                                    <th>Objet</th>
                                    <th class="text-center">Type</th>
                                    <th class="text-center">Nature</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($last_courriers as $courrier): 
                                    $nature = isset($courrier['Nature']) ? strtolower($courrier['Nature']) : '';
                                    $nature_class = (strpos($nature, 'arriv') !== false) ? 'success' : 'info';
                                    $type = isset($courrier['Type']) ? strtolower($courrier['Type']) : '';
                                    $type_class = (strpos($type, 'intern') !== false) ? 'warning' : 'secondary';
                                ?>
                                <tr>
                                    <td class="text-center fw-bold">
                                        <?= htmlspecialchars($courrier['Numero_Courrier'] ?? 'N/A') ?>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-muted">
                                            <?= isset($courrier['date']) ? date('d/m/Y', strtotime($courrier['date'])) : 'N/A' ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(substr($courrier['Objet'] ?? 'Sans objet', 0, 40)) ?>
                                        <?php if (isset($courrier['Objet']) && strlen($courrier['Objet']) > 40): ?>...<?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $type_class ?> badge-custom">
                                            <?= htmlspecialchars($courrier['Type'] ?? 'N/A') ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $nature_class ?> badge-custom">
                                            <?= htmlspecialchars($courrier['Nature'] ?? 'N/A') ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if (isset($courrier['id_courriercsa'])): ?>
                                        <a href="../courrierscsa/view_courriercsa.php?id=<?= $courrier['id_courriercsa'] ?>" 
                                           class="btn btn-sm btn-primary btn-action" 
                                           title="Voir détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="no-data">
                        <i class="bi bi-envelope-x"></i>
                        <p>Aucun courrier trouvé</p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Graphique des statistiques -->
                <div class="dashboard-section mt-4">
                    <div class="section-header">
                        <h5><i class="bi bi-bar-chart"></i> Activité des 6 derniers mois</h5>
                    </div>
                    <div class="chart-container">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Colonne latérale -->
            <div class="col-xl-4">
                <!-- Courriers urgents -->
                <?php if (!empty($urgent_courriers)): ?>
                <div class="dashboard-section">
                    <div class="section-header">
                        <h5><i class="bi bi-exclamation-triangle"></i> Courriers Urgents</h5>
                    </div>
                    <div class="p-3">
                        <?php foreach ($urgent_courriers as $urgent): ?>
                        <div class="urgent-item">
                            <div class="urgent-title">
                                <?= htmlspecialchars(substr($urgent['Objet'] ?? 'Sans objet', 0, 30)) ?>
                                <?php if (isset($urgent['Objet']) && strlen($urgent['Objet']) > 30): ?>...<?php endif; ?>
                            </div>
                            <div class="urgent-date">
                                N° <?= htmlspecialchars($urgent['Numero_Courrier'] ?? 'N/A') ?> • 
                                <?= isset($urgent['date']) ? date('d/m/Y', strtotime($urgent['date'])) : 'N/A' ?>
                            </div>
                            <div class="mt-2">
                                <?php if (isset($urgent['id_courriercsa'])): ?>
                                <a href="../courrierscsa/view_courriercsa.php?id=<?= $urgent['id_courriercsa'] ?>" 
                                   class="btn btn-sm btn-outline-danger">
                                    Traiter
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Résumé rapide -->
                <div class="dashboard-summary">
                    <h6 class="mb-3 fw-bold text-primary"><i class="bi bi-info-circle me-2"></i>Résumé du Jour</h6>
                    <div class="summary-item">
                        <span>Courriers aujourd'hui</span>
                        <span class="fw-bold"><?= number_format($today_stats['today_courriers']) ?></span>
                    </div>
                    <div class="summary-item">
                        <span>À traiter</span>
                        <span class="fw-bold text-warning"><?= number_format($stats['courriers_non_traites']) ?></span>
                    </div>
                    <div class="summary-item">
                        <span>En retard</span>
                        <span class="fw-bold text-danger">0</span>
                    </div>
                    <div class="summary-item">
                        <span>Terminés</span>
                        <span class="fw-bold text-success"><?= number_format($stats['courriers_suivi']) ?></span>
                    </div>
                </div>
                
                <!-- Actions rapides -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h5><i class="bi bi-lightning"></i> Actions Rapides</h5>
                    </div>
                    <div class="p-3">
                        <div class="d-grid gap-2">
                            <a href="../courrierscsa/ajout_courriercsa.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Nouveau Courrier
                            </a>
                            <a href="../courrierscsa/liste_courrierscsa.php" class="btn btn-outline-primary">
                                <i class="bi bi-list-ul me-2"></i>Tous les Courriers
                            </a>
                            <a href="../suiviscourcsa/liste_suivi_courrierscsa.php" class="btn btn-outline-success">
                                <i class="bi bi-clock-history me-2"></i>Suivi des Courriers
                            </a>
                            <a href="../rapports/rapport_courriercsa.php" class="btn btn-outline-info">
                                <i class="bi bi-file-earmark-text me-2"></i>Générer Rapport
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Graphique des statistiques mensuelles
            const ctx = document.getElementById('monthlyChart').getContext('2d');
            
            // Données PHP converties en JSON
            const monthlyData = <?= json_encode($monthly_stats) ?>;
            
            const monthlyChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: monthlyData.map(item => item.month),
                    datasets: [{
                        label: 'Nombre de courriers',
                        data: monthlyData.map(item => item.count),
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#3498db',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            borderColor: '#3498db',
                            borderWidth: 1
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            },
                            ticks: {
                                stepSize: 1
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            }
                        }
                    }
                }
            });
            
            // Mise à jour de l'heure en temps réel
            function updateTime() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('fr-FR', { 
                    hour: '2-digit', 
                    minute: '2-digit'
                });
                const dateString = now.toLocaleDateString('fr-FR', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                
                // Créer ou mettre à jour l'élément d'heure
                let timeElement = document.getElementById('currentTime');
                if (!timeElement) {
                    timeElement = document.createElement('div');
                    timeElement.id = 'currentTime';
                    timeElement.className = 'text-center text-white small mt-2 opacity-75';
                    document.querySelector('.welcome-text').appendChild(timeElement);
                }
                
                timeElement.innerHTML = `<i class="bi bi-clock me-1"></i>${dateString} - ${timeString}`;
            }
            
            updateTime();
            setInterval(updateTime, 60000); // Mise à jour chaque minute
            
            // Tooltip Bootstrap
            const tooltipTriggerList = document.querySelectorAll('[title]');
            tooltipTriggerList.forEach(tooltipTriggerEl => {
                new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>