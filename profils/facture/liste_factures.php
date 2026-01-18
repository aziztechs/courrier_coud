<?php
session_start();
if (empty($_SESSION['username'])) {
    header('Location: /courrier_coud/');
    exit();
}

require_once '../../traitement/fonction_facture.php';
require_once '../../traitement/factures/traitement_liste_facture.php';

// Génération d'un token CSRF si inexistant
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Factures - Bureau Courrier</title>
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
                    <h1 class="mb-2"><i class="fas fa-file-invoice me-2"></i>Gestion des Factures</h1>
                    <div class="welcome-text">Liste des factures - Bureau Courrier</div>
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

    <div class="container-fluid my-4">
        <div class="main-card">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-list me-2"></i>Liste des Factures</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge-count">
                        <i class="fas fa-database me-1"></i><?= $total_factures ?> facture(s)
                    </span>
                    <a href="ajouter_facture.php" class="btn btn-add">
                        <i class="fas fa-plus-circle me-2"></i>Nouvelle Facture
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Filtres -->
                <div class="filter-card">
                    <form method="get" action="liste_factures.php">
                        <div class="filter-row">
                            <div class="filter-group" style="flex: 3;">
                                <label for="search">Rechercher</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="<?= htmlspecialchars($filters['search'] ?? '') ?>" 
                                           placeholder="N° courrier, N° facture, expéditeur...">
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
                                <a href="liste_factures.php" class="btn btn-reset">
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
                                <th class="text-center">Date réception</th>
                                <th>Expéditeur</th>
                                <th class="text-center">N° Facture</th>
                                <th class="text-center">Décade</th>
                                <th class="text-center">Montant TTC</th>
                                <th class="text-center">Statut</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($factures)): ?>
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <i class="fas fa-file-invoice"></i>
                                        <p>Aucune facture trouvée</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($factures as $facture): 
                                    $badge_class = ($facture['type_facture'] === 'Payée') ? 'badge-payee' : 
                                                   (($facture['type_facture'] === 'En attente') ? 'badge-attente' : 'badge-other');
                                ?>
                                    <tr>
                                        <td class="text-center fw-bold">
                                            <?= htmlspecialchars($facture['numero_courrier']) ?>
                                        </td>
                                        <td class="text-center">
                                            <small class="text-muted">
                                                <?= date('d/m/Y', strtotime($facture['date_arrive'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="fw-medium"><?= htmlspecialchars(substr($facture['expediteur'], 0, 30)) ?></div>
                                            <?php if (strlen($facture['expediteur']) > 30): ?>
                                                <small class="text-muted">...</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?= htmlspecialchars($facture['numero_facture']) ?>
                                        </td>
                                        <td class="text-center">
                                            <?= htmlspecialchars($facture['decade']) ?>
                                        </td>
                                        <td class="text-center montant-cell">
                                            <?= number_format($facture['montant_ttc'], 2, ',', ' ') ?> FCFA
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex flex-column gap-1 align-items-center">
                                               
                                                <?php if (!empty($facture['facture_pdf'])): ?>
                                                    <a href="../../uploads/factures/<?= htmlspecialchars($facture['facture_pdf']) ?>" 
                                                       target="_blank" 
                                                       class="btn btn-action btn-pdf mt-1"
                                                       title="Voir le PDF">
                                                       <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="text-center table-actions">
                                            <div class="d-flex justify-content-center gap-2">
                                                <!-- Modifier -->
                                                <a href="modifier_facture.php?id=<?= $facture['id_facture'] ?>" 
                                                   class="btn btn-action btn-edit"
                                                   title="Modifier">
                                                   <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <?php if ($_SESSION['Fonction'] !== 'assistant_courrier'): ?>
                                                <!-- Supprimer -->
                                                <button class="btn btn-action btn-delete delete-facture" 
                                                        data-id="<?= $facture['id_facture'] ?>" 
                                                        title="Supprimer">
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
                
                <!-- Pagination alignée -->
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination pagination-custom justify-content-center">
                            <!-- Première page -->
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => 1])) ?>" 
                                       aria-label="Première" title="Première page">
                                        <i class="fas fa-angle-double-left"></i>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => max(1, $page - 1)])) ?>" 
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
                            $start_page = max(1, $page - 2);
                            $end_page = min($total_pages, $page + 2);
                            
                            if ($start_page > 1): ?>
                                <li class="page-item <?= 1 == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => 1])) ?>" 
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
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" 
                                       title="Page <?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <!-- Affichage de la dernière page si nécessaire -->
                            <?php if ($end_page < $total_pages): ?>
                                <?php if ($end_page < $total_pages - 1): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                                <li class="page-item <?= $total_pages == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $total_pages])) ?>" 
                                       title="Page <?= $total_pages ?>"><?= $total_pages ?></a>
                                </li>
                            <?php endif; ?>

                            <!-- Dernière page -->
                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => min($total_pages, $page + 1)])) ?>" 
                                       aria-label="Suivante" title="Page suivante">
                                        <i class="fas fa-angle-right"></i>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $total_pages])) ?>" 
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

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Gestion de la suppression avec confirmation
            $('.delete-facture').on('click', function() {
                const factureId = $(this).data('id');
                const csrfToken = '<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES) ?>';
                const baseUrl = '<?= dirname($_SERVER['PHP_SELF']) ?>';
                
                Swal.fire({
                    title: 'Confirmer la suppression',
                    html: `Êtes-vous sûr de vouloir supprimer cette facture ?<br>
                        <small class="text-danger">Cette action supprimera définitivement :</small>
                        <ul class="text-start small mt-2">
                            <li>La fiche facture</li>
                            <li>Le fichier PDF associé</li>
                            <li>Toutes les données liées</li>
                        </ul>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '<i class="fas fa-trash"></i> Confirmer',
                    cancelButtonText: '<i class="fas fa-times"></i> Annuler',
                    backdrop: true,
                    allowOutsideClick: false,
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        return $.ajax({
                            url: `${baseUrl}/supprimer_facture.php`,
                            type: 'POST',
                            data: {
                                id_facture: factureId,
                                csrf_token: csrfToken
                            },
                            dataType: 'json'
                        }).fail(error => {
                            Swal.showValidationMessage(
                                `Erreur: ${error.statusText || 'Erreur réseau'}`
                            );
                        });
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const response = result.value;
                        if (response.success) {
                            Swal.fire({
                                title: 'Suppression réussie!',
                                html: `<i class="fas fa-check-circle text-success fa-2x mb-3"></i>
                                    <p>${response.message}</p>`,
                                icon: 'success',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Erreur',
                                html: `<i class="fas fa-exclamation-triangle text-danger fa-2x mb-3"></i>
                                    <p>${response.message || 'Erreur lors de la suppression'}</p>`,
                                icon: 'error'
                            });
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>