<?php
session_start();
if (empty($_SESSION['username'])) {
    header('Location: /courrier_coud/');
    exit();
}

require_once('../../traitement/fonction_archive.php');
require_once('../../traitement/fonction.php');

// Configuration de la pagination
$perPage = 5;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, $currentPage);
$offset = ($currentPage - 1) * $perPage;

// Récupération des valeurs ENUM
$enumValues = getEnumValuesFromDatabase();

// Définition des filtres avec validation
$filters = [
    'search' => isset($_GET['search']) ? trim($_GET['search']) : '',
    'type_archivage' => isset($_GET['type_archivage']) && in_array($_GET['type_archivage'], $enumValues) 
        ? $_GET['type_archivage'] : '',
    'date_debut' => isset($_GET['date_debut']) ? $_GET['date_debut'] : '',
    'date_fin' => isset($_GET['date_fin']) ? $_GET['date_fin'] : ''
];

// Validation des dates
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

// Nettoyage des dates invalides
if (!empty($filters['date_debut']) && !validateDate($filters['date_debut'])) {
    $filters['date_debut'] = '';
}

if (!empty($filters['date_fin']) && !validateDate($filters['date_fin'])) {
    $filters['date_fin'] = '';
}

// Correction si date_debut > date_fin
if (!empty($filters['date_debut']) && !empty($filters['date_fin']) 
    && $filters['date_debut'] > $filters['date_fin']) {
    list($filters['date_fin'], $filters['date_debut']) = [$filters['date_debut'], $filters['date_fin']];
}

// Adaptation des filtres pour utiliser nos fonctions
$adaptedFilters = [
    'search' => $filters['search'],
    'type_archivage' => $filters['type_archivage']
];

// Ajout du filtre de date si valide
if (!empty($filters['date_debut'])) {
    $adaptedFilters['date_archivage'] = $filters['date_debut'];
}

// Récupération des données avec nos fonctions
try {
    // Récupération des archives filtrées
    $archives = getArchivesWithFilters($adaptedFilters, $offset, $perPage);
    
    // Comptage total des archives filtrées
    $totalArchives = countArchivesWithFilters($adaptedFilters);
    
    // Calcul du nombre total de pages
    $totalPages = max(1, ceil($totalArchives / $perPage));
    
    // Correction de la page courante si nécessaire
    if ($currentPage > $totalPages && $totalPages > 0) {
        $currentPage = $totalPages;
        $offset = ($currentPage - 1) * $perPage;
        $archives = getArchivesWithFilters($adaptedFilters, $offset, $perPage);
    }
    
    $errorMessage = '';
} catch (Exception $e) {
    $errorMessage = "Erreur lors de la récupération des archives: " . $e->getMessage();
    $archives = [];
    $totalArchives = 0;
    $totalPages = 1;
}

// Gestion des messages
$alertMessage = '';
$alertClass = '';
if (isset($_SESSION['delete_success'])) {
    $alertMessage = $_SESSION['delete_success'];
    $alertClass = 'alert-success';
    unset($_SESSION['delete_success']);
} elseif (isset($_SESSION['delete_error'])) {
    $alertMessage = $_SESSION['delete_error'];
    $alertClass = 'alert-danger';
    unset($_SESSION['delete_error']);
} elseif (isset($_SESSION['operation_success'])) {
    $alertMessage = $_SESSION['operation_success'];
    $alertClass = 'alert-success';
    unset($_SESSION['operation_success']);
} elseif (isset($errorMessage)) {
    $alertMessage = $errorMessage;
    $alertClass = 'alert-danger';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COUD: LISTE DES ARCHIVES</title>
    <link rel="shortcut icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    <link rel="icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/liste.css">
</head>

<body>
    <?php include('../../head.php'); ?>
    
    <!-- Header moderne -->
    <div class="dashboard-header">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-2"><i class="fas fa-archive me-2"></i>Gestion des Archives</h1>
                    <div class="welcome-text">Liste des archives du système - Bureau Archives</div>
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
        <?php if ($alertMessage): ?>
            <div class="alert alert-<?= str_replace('alert-', '', $alertClass) ?> alert-modern alert-dismissible fade show">
                <div class="d-flex align-items-center">
                    <i class="fas <?= $alertClass == 'alert-success' ? 'fa-check-circle' : ($alertClass == 'alert-danger' ? 'fa-exclamation-circle' : 'fa-info-circle') ?> me-3"></i>
                    <div><?= htmlspecialchars($alertMessage) ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php 
            unset($_SESSION['delete_success'], $_SESSION['delete_error'], $_SESSION['operation_success']); 
            ?>
        <?php endif; ?>

        <div class="main-card">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-list me-2"></i>Liste des Archives</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge-count">
                        <i class="fas fa-database me-1"></i><?= $totalArchives ?> archive(s)
                    </span>
                    <a href="ajouter_archive.php" class="btn btn-add">
                        <i class="fas fa-plus-circle me-2"></i>Nouvelle Archive
                    </a>
                    <?php if(!isset($_SESSION['Fonction']) || $_SESSION['Fonction'] !== 'assistant_courrier'): ?>
                    <a href="../facture/liste_factures.php" class="btn btn-factures">
                        <i class="fas fa-file-invoice me-2"></i>Gestion Factures
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Filtres -->
                <div class="filter-card">
                    <form method="get" action="liste_archive.php">
                        <div class="filter-row">
                            <div class="filter-group" style="flex: 3;">
                                <label for="search">Rechercher</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" class="form-control" id="search" name="search" 
                                        value="<?= htmlspecialchars($filters['search']) ?>" 
                                        placeholder="N° correspondance, type archive, description...">
                                </div>
                            </div>
                            
                            <div class="filter-group">
                                <label for="type_archivage">Type archivage</label>
                                <select class="form-select" id="type_archivage" name="type_archivage">
                                    <option value="">Tous les types</option>
                                    <?php foreach ($enumValues as $value): 
                                        $label = ucfirst(str_replace('_', ' ', $value));
                                    ?>
                                        <option value="<?= htmlspecialchars($value) ?>" 
                                            <?= $filters['type_archivage'] === $value ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="filter-group-date">
                                <label for="date_debut">Date début</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <input type="date" class="form-control" id="date_debut" name="date_debut" 
                                        value="<?= htmlspecialchars($filters['date_debut']) ?>"
                                        max="<?= date('Y-m-d') ?>">
                                </div>
                            </div>
                            
                            <div class="filter-group-date">
                                <label for="date_fin">Date fin</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <input type="date" class="form-control" id="date_fin" name="date_fin" 
                                        value="<?= htmlspecialchars($filters['date_fin']) ?>"
                                        max="<?= date('Y-m-d') ?>">
                                </div>
                            </div>
                            
                            <div class="filter-group d-flex gap-2" style="flex: 0 0 auto;">
                                <button type="submit" class="btn btn-filter">
                                    <i class="fas fa-filter me-2"></i>Filtrer
                                </button>
                                <a href="liste_archive.php" class="btn btn-reset">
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
                                <th class="text-center">N° Correspondance</th>
                                <th class="text-center">Date archivage</th>
                                <th>Description</th>
                                <th class="text-center">Type</th>
                                <th class="text-center">Document</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($archives)): ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="fas fa-archive"></i>
                                        <p>Aucune archive trouvée</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($archives as $archive): ?>
                                    <tr>
                                        <td class="text-center fw-bold">
                                            <?= htmlspecialchars($archive['num_correspondance']) ?>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <div class="fw-medium"><?= date('d/m/Y', strtotime($archive['date_archivage'])) ?></div>
                                            <small class="text-muted"><?= date('H:i', strtotime($archive['date_archivage'])) ?></small>
                                        </td>
                                        <td>
                                            <?php if ($archive['commentaire']): ?>
                                                <div class="fw-medium"><?= htmlspecialchars(substr($archive['commentaire'], 0, 60)) ?></div>
                                                <?php if (strlen($archive['commentaire']) > 60): ?>
                                                    <small class="text-muted">...</small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted fst-italic">Aucune description</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php $typeClass = str_replace(['_', ' '], '', $archive['type_archivage']); ?>
                                            <span class="badge-custom badge-<?= $typeClass ?>">
                                                <i class="fas fa-tag me-1"></i>
                                                <?= ucfirst(str_replace('_', ' ', htmlspecialchars($archive['type_archivage']))) ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($archive['pdf_archive'])): ?>
                                                <a href="../../uploads/<?= htmlspecialchars($archive['pdf_archive']) ?>" 
                                                   target="_blank" 
                                                   class="btn btn-action btn-pdf"
                                                   title="Voir le document PDF">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="badge-custom badge-secondary">
                                                    <i class="fas fa-file-alt me-1"></i>Aucun
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center table-actions">
                                            <div class="d-flex justify-content-center gap-2">
                                                <!-- Modifier -->
                                                <a href="modifier_archive.php?id=<?= $archive['id_archive'] ?>" 
                                                   class="btn btn-action btn-edit"
                                                   title="Modifier cette archive">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <?php if ($_SESSION['Fonction'] !== 'assistant_courrier'): ?>
                                                <!-- Supprimer -->
                                                <button class="btn btn-action btn-delete delete-btn" 
                                                        data-id="<?= $archive['id_archive'] ?>"
                                                        data-num="<?= htmlspecialchars($archive['num_correspondance']) ?>"
                                                        title="Supprimer cette archive">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination pagination-custom justify-content-center">
                        <!-- Première page -->
                        <?php if ($currentPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= buildPaginationLink(1, $filters) ?>" aria-label="Première" title="Première page">
                                    <i class="fas fa-angle-double-left"></i>
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="<?= buildPaginationLink($currentPage - 1, $filters) ?>" aria-label="Précédente" title="Page précédente">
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
                        // Calcul des pages à afficher
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($currentPage + 2, $totalPages);
                        
                        // Affichage de la première page si nécessaire
                        if ($startPage > 1): ?>
                            <li class="page-item <?= 1 == $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="<?= buildPaginationLink(1, $filters) ?>" title="Page 1">1</a>
                            </li>
                            <?php if ($startPage > 2): ?>
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Pages numérotées -->
                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="<?= buildPaginationLink($i, $filters) ?>" title="Page <?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <!-- Affichage de la dernière page si nécessaire -->
                        <?php if ($endPage < $totalPages): ?>
                            <?php if ($endPage < $totalPages - 1): ?>
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            <?php endif; ?>
                            <li class="page-item <?= $totalPages == $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="<?= buildPaginationLink($totalPages, $filters) ?>" title="Page <?= $totalPages ?>"><?= $totalPages ?></a>
                            </li>
                        <?php endif; ?>

                        <!-- Dernière page -->
                        <?php if ($currentPage < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= buildPaginationLink($currentPage + 1, $filters) ?>" aria-label="Suivante" title="Page suivante">
                                    <i class="fas fa-angle-right"></i>
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="<?= buildPaginationLink($totalPages, $filters) ?>" aria-label="Dernière" title="Dernière page">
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
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation -->
    <div class="modal fade modal-custom" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirmer la suppression
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="deleteMessage" class="mb-0"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Annuler
                    </button>
                    <a id="confirmDelete" href="#" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-1"></i>Supprimer
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion des boutons de suppression
            const deleteButtons = document.querySelectorAll('.delete-btn');
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const confirmDeleteBtn = document.getElementById('confirmDelete');
            const deleteMessage = document.getElementById('deleteMessage');
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const archiveId = this.getAttribute('data-id');
                    const archiveNum = this.getAttribute('data-num');
                    
                    // Mettre à jour le message
                    deleteMessage.textContent = `Êtes-vous sûr de vouloir supprimer l'archive "${archiveNum}" ? Cette action est irréversible.`;
                    
                    // Mettre à jour le lien de suppression
                    confirmDeleteBtn.href = `supprimer_archive.php?id=${archiveId}`;
                    
                    // Afficher le modal
                    deleteModal.show();
                });
            });
            
            // Fermeture automatique des alertes
            const alerts = document.querySelectorAll('.alert-modern');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                }, 5000);
            });
            
            // Validation des dates dans le formulaire
            const dateDebut = document.getElementById('date_debut');
            const dateFin = document.getElementById('date_fin');
            
            if (dateDebut && dateFin) {
                dateDebut.addEventListener('change', function() {
                    if (this.value && dateFin.value && this.value > dateFin.value) {
                        dateFin.value = this.value;
                    }
                });
                
                dateFin.addEventListener('change', function() {
                    if (this.value && dateDebut.value && this.value < dateDebut.value) {
                        dateDebut.value = this.value;
                    }
                });
            }
            
            // SweetAlert2 pour les suppressions réussies dans l'URL
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('delete_success')) {
                Swal.fire({
                    icon: 'success',
                    title: 'Suppression réussie',
                    text: 'L\'archive a été supprimée avec succès.',
                    confirmButtonColor: '#3498db',
                    timer: 3000,
                    timerProgressBar: true
                }).then(() => {
                    // Nettoyer l'URL
                    urlParams.delete('delete_success');
                    window.history.replaceState({}, '', `${window.location.pathname}?${urlParams}`);
                });
            }
        });
        
        // Fonction pour construire les liens de pagination
        function buildPaginationLink(page, filters) {
            filters['page'] = page;
            return 'liste_archive.php?' + new URLSearchParams(filters).toString();
        }
    </script>
</body>
</html>