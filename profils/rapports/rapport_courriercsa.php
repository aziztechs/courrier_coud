<?php
session_start();

// Vérification de session améliorée
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    header('Location: /courrier_coud/login.php');
    exit();
}

require_once '../../traitement/fonction.php';
require_once '../../traitement/traitement_rapport_courriercsa.php';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COUD: RAPPORT COURRIERS CSA</title>
    <link rel="shortcut icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/liste.css">
    <link rel="stylesheet" href="../../assets/css/liste_rapport.css">

</head>

<body>
    <?php 
    $headFile = '../../headcsa.php';
    if (file_exists($headFile) && is_readable($headFile)) {
        include($headFile);
    }
    ?>
    
    <!-- Header moderne -->
    <div class="dashboard-header">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-2"><i class="fas fa-chart-bar me-2"></i>Rapport des Courriers CSA</h1>
                    <div class="welcome-text">Statistiques et rapports détaillés des courriers CSA</div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="user-info-section d-inline-block">
                        <p class="mb-0">
                            <i class="fas fa-user-circle me-2"></i>
                            <strong><?= $prenom . ' ' . $nom ?></strong>
                            <br>
                            <small><?= $fonction ?></small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid py-4">
        <!-- Section Filtres -->
        <div class="filter-section">
            <form method="GET" action="" class="row g-3 align-items-end">
                <input type="hidden" name="page" value="1"> <!-- Réinitialiser à la page 1 lors du filtrage -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Type de rapport</label>
                    <select name="type_rapport" class="form-select" onchange="this.form.submit()">
                        <option value="mensuel" <?= $type_rapport == 'mensuel' ? 'selected' : '' ?>>Mensuel</option>
                        <option value="annuel" <?= $type_rapport == 'annuel' ? 'selected' : '' ?>>Annuel</option>
                    </select>
                </div>
                
                <?php if ($type_rapport == 'mensuel'): ?>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Mois</label>
                    <select name="mois" class="form-select">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>" <?= $mois == $i ? 'selected' : '' ?>>
                                <?= getMonthName($i) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <div class="col-md-3">
                    <label class="form-label fw-bold">Année</label>
                    <select name="annee" class="form-select">
                        <?php foreach ($years as $year): ?>
                            <option value="<?= $year ?>" <?= $annee == $year ? 'selected' : '' ?>>
                                <?= $year ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i>Appliquer les filtres
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Section Statistiques -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="main-card">
                    <div class="card-header-modern d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Statistiques - <?= $titre_periode ?></h5>
                        <div class="export-buttons">
                            <a href="?<?= http_build_query(array_merge($_GET, ['format' => 'pdf', 'page' => 1])) ?>" 
                               class="btn btn-danger me-2">
                                <i class="fas fa-file-pdf me-2"></i>PDF
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Statistiques par nature -->
                            <div class="col-md-6">
                                <div class="stat-card arrive">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="stat-number">
                                                <?= array_sum(array_column(array_filter($statistiques, fn($s) => $s['Nature'] == 'arrive'), 'total')) ?>
                                            </div>
                                            <div class="stat-label">Courriers Arrivés</div>
                                        </div>
                                        <i class="fas fa-inbox fa-3x text-success opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="stat-card depart">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="stat-number">
                                                <?= array_sum(array_column(array_filter($statistiques, fn($s) => $s['Nature'] == 'depart'), 'total')) ?>
                                            </div>
                                            <div class="stat-label">Courriers Départ</div>
                                        </div>
                                        <i class="fas fa-paper-plane fa-3x text-primary opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Statistiques par type -->
                            <div class="col-md-6">
                                <div class="stat-card interne">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="stat-number">
                                                <?= array_sum(array_column(array_filter($statistiques, fn($s) => $s['Type'] == 'interne'), 'total')) ?>
                                            </div>
                                            <div class="stat-label">Courriers Internes</div>
                                        </div>
                                        <i class="fas fa-building fa-3x text-warning opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="stat-card externe">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="stat-number">
                                                <?= array_sum(array_column(array_filter($statistiques, fn($s) => $s['Type'] == 'externe'), 'total')) ?>
                                            </div>
                                            <div class="stat-label">Courriers Externes</div>
                                        </div>
                                        <i class="fas fa-exchange-alt fa-3x text-danger opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total général -->
                        <div class="text-center mt-4">
                            <div class="display-4 fw-bold text-primary"><?= $total_general ?></div>
                            <div class="text-muted">Total des courriers CSA</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Détails -->
        <div class="row">
            <div class="col-12">
                <div class="main-card">
                    <div class="card-header-modern d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Détails des courriers CSA</h5>
                        <?php if ($total_details > 0): ?>
                            <div class="pagination-info">
                                Affichage de <?= ($offset + 1) ?> à <?= min($offset + $per_page, $total_details) ?> 
                                sur <?= $total_details ?> courriers CSA
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php if (empty($details)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                                <h5>Aucun courrier CSA trouvé pour cette période</h5>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>N° Courrier</th>
                                            <th>Date</th>
                                            <th>Objet</th>
                                            <th>Expéditeur</th>
                                            <th>Nature</th>
                                            <th>Type</th>
                                            <th>Destinataire</th>
                                            <th>Statut 1</th>
                                            <th>Statut 2</th>
                                            <th>Statut 3</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($details as $courrier): ?>
                                            <tr>
                                                <td>
                                                    <span class="fw-bold"><?= htmlspecialchars($courrier['Numero_Courrier']) ?></span>
                                                </td>
                                                <td><?= date('d/m/Y', strtotime($courrier['date'])) ?></td>
                                                <td><?= htmlspecialchars($courrier['Objet']) ?></td>
                                                <td><?= htmlspecialchars($courrier['Expediteur']) ?></td>
                                                <td>
                                                    <span class="badge <?= $courrier['Nature'] == 'arrive' ? 'badge-arrive' : 'badge-depart' ?>">
                                                        <?= $courrier['Nature'] ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge <?= $courrier['Type'] == 'interne' ? 'badge-interne' : 'badge-externe' ?>">
                                                        <?= $courrier['Type'] ?>
                                                    </span>
                                                </td>
                                                <td><?= htmlspecialchars($courrier['destinataire'] ?? 'Non spécifié') ?></td>
                                                <td class="text-center">
                                                    <?php if (!empty($courrier['statut_1'])): ?>
                                                        <span class="badge bg-light text-dark border">
                                                            <?= htmlspecialchars($courrier['statut_1']) ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if (!empty($courrier['statut_2'])): ?>
                                                        <span class="badge bg-light text-dark border">
                                                            <?= htmlspecialchars($courrier['statut_2']) ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if (!empty($courrier['statut_3'])): ?>
                                                        <span class="badge bg-light text-dark border">
                                                            <?= htmlspecialchars($courrier['statut_3']) ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination -->
                            <?php if ($total_pages > 1): ?>
                                <nav aria-label="Pagination des courriers CSA" class="mt-4">
                                    <ul class="pagination justify-content-center">
                                        <?php
                                        $pagination_links = generatePaginationLinks($page, $total_pages, $base_url);
                                        foreach ($pagination_links as $link):
                                        ?>
                                            <li class="page-item <?= $link['active'] ? 'active' : '' ?> <?= $link['disabled'] ? 'disabled' : '' ?>">
                                                <a class="page-link" href="<?= $link['url'] ?>" <?= $link['disabled'] ? 'tabindex="-1" aria-disabled="true"' : '' ?>>
                                                    <?= $link['label'] ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </nav>
                                
                                <div class="text-center mt-2">
                                    <small class="text-muted">
                                        Page <?= $page ?> sur <?= $total_pages ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        'use strict';
        
        document.addEventListener('DOMContentLoaded', function() {
            // Désactiver le bouton export pendant le chargement
            document.querySelectorAll('.export-buttons a').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    const btn = this;
                    const originalHtml = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Génération...';
                    btn.classList.add('disabled');
                    
                    setTimeout(function() {
                        btn.innerHTML = originalHtml;
                        btn.classList.remove('disabled');
                    }, 3000);
                });
            });
            
            // Réinitialiser à la page 1 quand on change les filtres
            document.querySelectorAll('select[name="type_rapport"], select[name="mois"], select[name="annee"]').forEach(function(select) {
                select.addEventListener('change', function() {
                    // Trouver le formulaire parent
                    const form = this.closest('form');
                    const pageInput = form.querySelector('input[name="page"]');
                    if (pageInput) {
                        pageInput.value = 1;
                    }
                });
            });
        });
    </script>
</body>
</html>