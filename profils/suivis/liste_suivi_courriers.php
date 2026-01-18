<?php
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['password'])) {
    header('Location: /courrier_coud/');
    session_destroy();
    exit();
}

require_once '../../traitement/suivi_courrier_fonctions.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?? 1;
$filters = [
    'search' => filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING),
    'date_debut' => filter_input(INPUT_GET, 'date_debut', FILTER_SANITIZE_STRING),
    'date_fin' => filter_input(INPUT_GET, 'date_fin', FILTER_SANITIZE_STRING),
    'statut' => filter_input(INPUT_GET, 'statut', FILTER_SANITIZE_STRING),
    'nature' => filter_input(INPUT_GET, 'nature', FILTER_SANITIZE_STRING)
];

// Récupération des données
$result = getSuivis($mysqli, $page, $filters);
if (!$result['success']) {
    die("Erreur: " . $result['error']);
}

$suivis = $result['data'];
$pagination = $result['pagination'];
$statuts = getStatutsPossibles($mysqli);
$totalSuivis = getCountTotalSuiviCourrier($mysqli);

// Fonction pour déterminer la classe CSS du badge selon le statut
function getStatusBadgeClass($status) {
    $status = strtolower($status ?? '');
    
    if (strpos($status, 'reçu') !== false || strpos($status, 'réceptionné') !== false) {
        return 'badge-statut-recu';
    } elseif (strpos($status, 'en cours') !== false || strpos($status, 'en attente') !== false) {
        return 'badge-statut-attente';
    } elseif (strpos($status, 'traité') !== false || strpos($status, 'terminé') !== false) {
        return 'badge-statut-traite';
    } elseif (strpos($status, 'archivé') !== false) {
        return 'badge-statut-archive';
    } else {
        return 'badge-statut-default';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Suivis - Bureau Courrier</title>
    <link rel="icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/liste_suivi.css">
</head>

<body>
    <?php include('../../head.php'); ?>
    <!-- Header moderne -->
    <div class="dashboard-header">
        <div class="container-fluid py-3">  
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-2"><i class="fas fa-tasks me-2"></i>Gestion des Suivis</h1>
                    <div class="welcome-text">Suivi des courriers - Bureau Courrier</div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="user-info-section d-inline-block">
                        <p class="mb-0">
                            <i class="fas fa-user-circle me-2"></i>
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
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-modern alert-dismissible fade show">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-circle me-3"></i>
                    <div><?= htmlspecialchars($_SESSION['error_message']) ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <div class="main-card">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="fas fa-list me-2"></i>Liste des Suivis</h2>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge-count">
                        <i class="fas fa-database me-1"></i><?= $totalSuivis ?> suivi(s)
                    </span>
                    <a href="../courrier/liste_courriers.php" class="btn btn-courrier">
                        <i class="fas fa-list me-2"></i>Liste des Courriers
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Filtres -->
                <div class="filter-card">
                    <form method="GET" action="liste_suivi_courriers.php">
                        <div class="filter-row">
                            <div class="filter-group" style="flex: 3;">
                                <label for="search">Rechercher</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="<?= htmlspecialchars($filters['search'] ?? '') ?>" 
                                           placeholder="N° courrier, objet, expéditeur, destinataire...">
                                </div>
                            </div>
                            
                            <div class="filter-group-date">
                                <label for="date_debut">Date début</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <input type="date" class="form-control" id="date_debut" name="date_debut" 
                                           value="<?= htmlspecialchars($filters['date_debut'] ?? '') ?>">
                                </div>
                            </div>
                            
                            <div class="filter-group-date">
                                <label for="date_fin">Date fin</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <input type="date" class="form-control" id="date_fin" name="date_fin" 
                                           value="<?= htmlspecialchars($filters['date_fin'] ?? '') ?>">
                                </div>
                            </div>
                            
                            <div class="filter-group d-flex gap-2" style="flex: 0 0 auto;">
                                <button type="submit" class="btn btn-filter">
                                    <i class="fas fa-filter me-2"></i>Filtrer
                                </button>
                                <a href="liste_suivi_courriers.php" class="btn btn-reset">
                                    <i class="fas fa-redo me-2"></i>Réinitialiser
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Tableau -->
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th class="text-center">N° Courrier</th>
                                <th class="text-center">Date</th>
                                <th>Objet</th>
                                <th class="text-center">Expéditeur</th>
                                <th class="text-center">Destinataire</th>
                                <th class="text-center">Statut 1</th>
                                <th class="text-center">Statut 2</th>
                                <th class="text-center">Statut 3</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($suivis)): ?>
                                <tr>
                                    <td colspan="9" class="empty-state">
                                        <i class="fas fa-tasks"></i>
                                        <p>Aucun suivi trouvé</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($suivis as $suivi): ?>
                                    <tr>
                                        <td class="text-center fw-bold">
                                            <?= htmlspecialchars($suivi['Numero_Courrier']) ?>
                                        </td>
                                        <td class="text-center">
                                            <small class="text-muted">
                                                <?= date('d/m/Y', strtotime($suivi['date'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="fw-medium"><?= htmlspecialchars(substr($suivi['Objet'], 0, 30)) ?></div>
                                            <?php if (strlen($suivi['Objet']) > 30): ?>
                                                <small class="text-muted">...</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?= htmlspecialchars(substr($suivi['Expediteur'], 0, 15)) ?>
                                            <?php if (strlen($suivi['Expediteur']) > 15): ?>
                                                <small class="text-muted">...</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?= htmlspecialchars(substr($suivi['destinataire'], 0, 15)) ?>
                                            <?php if (strlen($suivi['destinataire']) > 15): ?>
                                                <small class="text-muted">...</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-custom <?= getStatusBadgeClass($suivi['statut_1']) ?>">
                                                <?= htmlspecialchars($suivi['statut_1'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-custom <?= getStatusBadgeClass($suivi['statut_2']) ?>">
                                                <?= htmlspecialchars($suivi['statut_2'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-custom <?= getStatusBadgeClass($suivi['statut_3']) ?>">
                                                <?= htmlspecialchars($suivi['statut_3'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="text-center table-actions">
                                            <div class="d-flex justify-content-center gap-2">
                                                <!-- Modifier -->
                                                <a href="modifier_suivi_courrier.php?id=<?= $suivi['id_suivi'] ?>" 
                                                   class="btn btn-action btn-edit"
                                                   title="Modifier">
                                                   <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <!-- Supprimer -->
                                                <button class="btn btn-action btn-delete delete-btn" 
                                                        data-id="<?= $suivi['id_suivi'] ?>"
                                                        data-num="<?= $suivi['Numero_Courrier'] ?>"
                                                        title="Supprimer">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination alignée -->
                <?php if ($pagination['total_pages'] > 1): ?>
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination pagination-custom justify-content-center">
                            <!-- Première page -->
                            <?php if ($pagination['page'] > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" 
                                       href="?<?= http_build_query(array_merge($filters, ['page' => 1])) ?>"
                                       aria-label="Première" title="Première page">
                                        <i class="fas fa-angle-double-left"></i>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" 
                                       href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['page'] - 1])) ?>"
                                       aria-label="Précédente" title="Page précédente">
                                        <i class="fas fa-angle-left"></i>
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled">
                                    <span class="page-link"><i class="fas fa-angle-double-left"></i></span>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link"><i class="fas fa-angle-left"></i></span>
                                </li>
                            <?php endif; ?>

                            <?php 
                            $start_page = max(1, $pagination['page'] - 2);
                            $end_page = min($pagination['total_pages'], $pagination['page'] + 2);
                            
                            if ($start_page > 1): ?>
                                <li class="page-item <?= 1 == $pagination['page'] ? 'active' : '' ?>">
                                    <a class="page-link" 
                                       href="?<?= http_build_query(array_merge($filters, ['page' => 1])) ?>"
                                       title="Page 1">1</a>
                                </li>
                                <?php if ($start_page > 2): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                            <?php endif; ?>

                            <!-- Pages numérotées -->
                            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                                <li class="page-item <?= $i == $pagination['page'] ? 'active' : '' ?>">
                                    <a class="page-link" 
                                       href="?<?= http_build_query(array_merge($filters, ['page' => $i])) ?>"
                                       title="Page <?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <!-- Affichage de la dernière page si nécessaire -->
                            <?php if ($end_page < $pagination['total_pages']): ?>
                                <?php if ($end_page < $pagination['total_pages'] - 1): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                                <li class="page-item <?= $pagination['total_pages'] == $pagination['page'] ? 'active' : '' ?>">
                                    <a class="page-link" 
                                       href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['total_pages']])) ?>"
                                       title="Page <?= $pagination['total_pages'] ?>"><?= $pagination['total_pages'] ?></a>
                                </li>
                            <?php endif; ?>

                            <!-- Dernière page -->
                            <?php if ($pagination['page'] < $pagination['total_pages']): ?>
                                <li class="page-item">
                                    <a class="page-link" 
                                       href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['page'] + 1])) ?>"
                                       aria-label="Suivante" title="Page suivante">
                                        <i class="fas fa-angle-right"></i>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" 
                                       href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['total_pages']])) ?>"
                                       aria-label="Dernière" title="Dernière page">
                                        <i class="fas fa-angle-double-right"></i>
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled">
                                    <span class="page-link"><i class="fas fa-angle-right"></i></span>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link"><i class="fas fa-angle-double-right"></i></span>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav><br>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- JavaScript pour la suppression avec confirmation -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion de la suppression avec confirmation
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const num = this.getAttribute('data-num');
                    
                    Swal.fire({
                        title: 'Confirmer la suppression',
                        html: `Voulez-vous vraiment supprimer le suivi du courrier <b>${num}</b> ?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fas fa-trash me-1"></i> Supprimer',
                        cancelButtonText: '<i class="fas fa-times me-1"></i> Annuler',
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        backdrop: true,
                        allowOutsideClick: false,
                        showLoaderOnConfirm: true,
                        preConfirm: () => {
                            return fetch(`supprimer_suivi_courrier.php?id=${id}`)
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error('Erreur réseau');
                                    }
                                    return response.text();
                                })
                                .catch(error => {
                                    Swal.showValidationMessage(`Erreur: ${error}`);
                                });
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Suppression réussie!',
                                html: `<i class="fas fa-check-circle text-success fa-2x mb-3"></i>
                                    <p>Le suivi du courrier ${num} a été supprimé avec succès.</p>`,
                                icon: 'success',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>