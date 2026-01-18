<?php
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['password'])) {
    header('Location: /courier_coud/');
    session_destroy();
    exit();
}

unset($_SESSION['classe']);
require_once('../../traitement/courriercsa_fonctions.php');
require_once('../../traitement/courriercsa/traitement_liste_courriercsa.php');
include('../../activite.php');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COUD: GESTION DES COURRIERS CSA</title>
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
    <?php include('../../headcsa.php'); ?>
    
    <!-- Header moderne -->
    <div class="dashboard-header">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-2"><i class="fas fa-envelope me-2"></i>Gestion des Courriers</h1>
                    <div class="welcome-text">Liste des courriers - Secrétariat CSA</div>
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
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-modern alert-dismissible fade show">
                <div class="d-flex align-items-center">
                    <i class="fas <?= $_SESSION['message_type'] == 'success' ? 'fa-check-circle' : ($_SESSION['message_type'] == 'danger' ? 'fa-exclamation-circle' : 'fa-info-circle') ?> me-3"></i>
                    <div><?= $_SESSION['message'] ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>

        <div class="main-card">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-list me-2"></i>Liste des Courriers</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge-count">
                        <i class="fas fa-database me-1"></i><?= $totalCourriers ?> courrier(s)
                    </span>
                    <a href="ajouter_courriercsa.php" class="btn btn-add">
                        <i class="fas fa-plus-circle me-2"></i>Nouveau Courrier
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Filtres -->
                <div class="filter-card">
                    <form method="get" action="liste_courrierscsa.php">
                        <div class="filter-row">
                            <div class="filter-group" style="flex: 3;">
                                <label for="search">Rechercher</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" class="form-control" id="search" name="search" 
                                        value="<?= htmlspecialchars($search_term) ?>" 
                                        placeholder="N° courrier, nature, type, expéditeur...">
                                </div>
                            </div>
                            
                            <div class="filter-group-date">
                                <label for="date_debut">Date début</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <input type="date" class="form-control" id="date_debut" name="date_debut" 
                                        value="<?= htmlspecialchars($date_debut) ?>">
                                </div>
                            </div>
                            
                            <div class="filter-group-date">
                                <label for="date_fin">Date fin</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <input type="date" class="form-control" id="date_fin" name="date_fin" 
                                        value="<?= htmlspecialchars($date_fin) ?>">
                                </div>
                            </div>
                            
                            <div class="filter-group d-flex gap-2" style="flex: 0 0 auto;">
                                <button type="submit" class="btn btn-filter">
                                    <i class="fas fa-filter me-2"></i>Filtrer
                                </button>
                                <a href="liste_courrierscsa.php" class="btn btn-reset">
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
                                <th class="text-center">Nature</th>
                                <th class="text-center">Type</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($courriers)): ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="fas fa-envelope-open-text"></i>
                                        <p>Aucun courrier trouvé</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($courriers as $courrier): ?>
                                    <tr>
                                        <td class="text-center fw-bold">
                                            <?= htmlspecialchars($courrier['Numero_Courrier']) ?>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <small class="text-muted">
                                                <?= date('d/m/Y', strtotime($courrier['date'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="fw-medium"><?= htmlspecialchars(substr($courrier['Objet'], 0, 50)) ?></div>
                                            <?php if (strlen($courrier['Objet']) > 50): ?>
                                                <small class="text-muted">...</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($courrier['Nature'] == 'arrive'): ?>
                                                <span class="badge-custom badge-arrive">
                                                    <i class="fas fa-download me-1"></i>Arrivée
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-custom badge-depart">
                                                    <i class="fas fa-upload me-1"></i>Départ
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($courrier['Type'] == 'interne'): ?>
                                                <span class="badge-custom badge-interne">
                                                    <i class="fas fa-home me-1"></i>Interne
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-custom badge-externe">
                                                    <i class="fas fa-globe me-1"></i>Externe
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center table-actions">
                                            <div class="d-flex justify-content-center gap-2">
                                                <!-- Voir -->
                                                <a href="view_courriercsa.php?id=<?= $courrier['id_courriercsa'] ?>" 
                                                   class="btn btn-action btn-view"
                                                   title="Voir détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                <!-- Modifier -->
                                                <a href="modifier_courriercsa.php?id=<?= $courrier['id_courriercsa'] ?>" 
                                                   class="btn btn-action btn-edit <?= $courrier['has_suivi'] ? 'disabled btn-disabled' : '' ?>"
                                                   title="Modifier"
                                                   <?= $courrier['has_suivi'] ? 'onclick="return false;"' : '' ?>>
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <!-- Supprimer -->
                                                <button class="btn btn-action btn-delete delete-btn <?= $courrier['has_suivi'] ? 'disabled btn-disabled' : '' ?>" 
                                                        data-id="<?= $courrier['id_courriercsa'] ?>"
                                                        title="Supprimer"
                                                        <?= $courrier['has_suivi'] ? 'disabled' : '' ?>>
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>

                                                <?php if ($courrier['has_suivi']): ?>
                                                    <!-- Suivi déjà effectué -->
                                                    <button class="btn btn-action btn-disabled"
                                                            title="Déjà suivi" disabled>
                                                        <i class="fas fa-check-double"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <!-- Suivre -->
                                                    <a href="../suiviscourcsa/ajouter_suivi_courriercsa.php?courrier_id=<?= $courrier['id_courriercsa'] ?>" 
                                                       class="btn btn-action btn-suivi"
                                                       title="Suivre ce courrier">
                                                        <i class="fas fa-tasks"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($courrier['pdf'])): ?>
                                                    <!-- PDF -->
                                                    <a href="<?= htmlspecialchars($courrier['pdf']) ?>" 
                                                       class="btn btn-action btn-pdf"
                                                       target="_blank"
                                                       title="Voir PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination alignée -->
                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination pagination-custom justify-content-center">
                            <!-- Première page -->
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?= buildPaginationLink(1, $_GET) ?>" aria-label="Première" title="Première page">
                                        <i class="fas fa-angle-double-left"></i>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="<?= buildPaginationLink($page - 1, $_GET) ?>" aria-label="Précédente" title="Page précédente">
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
                            $startPage = max(1, $page - 2);
                            $endPage = min($page + 2, $totalPages);
                            
                            // Affichage de la première page si nécessaire
                            if ($startPage > 1): ?>
                                <li class="page-item <?= 1 == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= buildPaginationLink(1, $_GET) ?>" title="Page 1">1</a>
                                </li>
                                <?php if ($startPage > 2): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                            <?php endif; ?>

                            <!-- Pages numérotées -->
                            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= buildPaginationLink($i, $_GET) ?>" title="Page <?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <!-- Affichage de la dernière page si nécessaire -->
                            <?php if ($endPage < $totalPages): ?>
                                <?php if ($endPage < $totalPages - 1): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                                <li class="page-item <?= $totalPages == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= buildPaginationLink($totalPages, $_GET) ?>" title="Page <?= $totalPages ?>"><?= $totalPages ?></a>
                                </li>
                            <?php endif; ?>

                            <!-- Dernière page -->
                            <?php if ($page < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?= buildPaginationLink($page + 1, $_GET) ?>" aria-label="Suivante" title="Page suivante">
                                        <i class="fas fa-angle-right"></i>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="<?= buildPaginationLink($totalPages, $_GET) ?>" aria-label="Dernière" title="Dernière page">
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
                    <p class="mb-0">Êtes-vous sûr de vouloir supprimer ce courrier ? Cette action est irréversible.</p>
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
            const deleteButtons = document.querySelectorAll('.delete-btn:not(.disabled)');
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const confirmDeleteBtn = document.getElementById('confirmDelete');
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const courrierId = this.getAttribute('data-id');
                    confirmDeleteBtn.href = `liste_courrierscsa.php?action=supprimer&id=${courrierId}`;
                    deleteModal.show();
                });
            });
            
            // Fermeture automatique des alertes
            const alerts = document.querySelectorAll('.alert-modern');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
            
            // Confirmation pour les boutons désactivés
            document.querySelectorAll('.btn-edit.disabled, .btn-delete.disabled').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (this.classList.contains('disabled')) {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'info',
                            title: 'Action impossible',
                            text: 'Ce courrier est déjà suivi et ne peut pas être modifié ou supprimé.',
                            confirmButtonColor: '#3498db'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>

<?php
function buildPaginationLink($page, $queryParams) {
    $queryParams['page'] = $page;
    return 'liste_courrierscsa.php?' . http_build_query($queryParams);
}