<?php
session_start();

// Vérification de session améliorée
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    header('Location: /courrier_coud/index.php');
    exit();
}

require_once '../../traitement/suivi_courriercsa_fonctions.php';

// Initialisation de la connexion
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    die("Erreur de connexion à la base de données: " . $mysqli->connect_error);
}

// Récupération des paramètres
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?? 1;
$search_term = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING) ?? '';
$date_debut = filter_input(INPUT_GET, 'date_debut', FILTER_SANITIZE_STRING) ?? '';
$date_fin = filter_input(INPUT_GET, 'date_fin', FILTER_SANITIZE_STRING) ?? '';
$statut = filter_input(INPUT_GET, 'statut', FILTER_SANITIZE_STRING) ?? '';
$nature = filter_input(INPUT_GET, 'nature', FILTER_SANITIZE_STRING) ?? '';

$filters = [
    'search' => $search_term,
    'date_debut' => $date_debut,
    'date_fin' => $date_fin,
    'statut' => $statut,
    'nature' => $nature
];

// Récupération des données
$result = getSuivis($mysqli, $page, $filters);
if (!$result['success']) {
    $_SESSION['message'] = "Erreur: " . $result['error'];
    $_SESSION['message_type'] = 'danger';
}

$suivis = $result['data'] ?? [];
$pagination = $result['pagination'] ?? [];
$totalSuivis = getCountTotalSuiviCourrier($mysqli);

// Validation des données de session
$nom = htmlspecialchars($_SESSION['Nom'] ?? '', ENT_QUOTES, 'UTF-8');
$prenom = htmlspecialchars($_SESSION['Prenom'] ?? '', ENT_QUOTES, 'UTF-8');
$fonction = htmlspecialchars($_SESSION['Fonction'] ?? '', ENT_QUOTES, 'UTF-8');

// Fonction pour générer les liens de pagination
function buildPaginationLink($page, $queryParams) {
    $queryParams['page'] = $page;
    return 'liste_suivi_courrierscsa.php?' . http_build_query($queryParams);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COUD: GESTION DES SUIVIS CSA</title>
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
                    <h1 class="mb-2"><i class="fas fa-tasks me-2"></i>Gestion des Suivis CSA</h1>
                    <div class="welcome-text">Liste complète des suivis - Service CSA</div>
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
                    <h1><i class="fas fa-clipboard-list me-2"></i>Liste des Suivis CSA</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge-count">
                        <i class="fas fa-database me-1"></i><?= $totalSuivis ?> suivi(s)
                    </span>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Filtres -->
                <div class="filter-card">
                    <form method="get" action="liste_suivi_courrierscsa.php">
                        <div class="filter-row">
                            <div class="filter-group" style="flex: 3;">
                                <label for="search">Rechercher</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" class="form-control" id="search" name="search" 
                                        value="<?= htmlspecialchars($search_term) ?>" 
                                        placeholder="N° courrier, objet, destinataire...">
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
                                <a href="liste_suivi_courrierscsa.php" class="btn btn-reset">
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
                                    <td colspan="8" class="empty-state">
                                        <i class="fas fa-clipboard-list"></i>
                                        <p>Aucun suivi trouvé</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($suivis as $suivi): ?>
                                    <tr>
                                        <td class="text-center fw-bold">
                                            <a href="../courrierscsa/view_csa.php?id=<?= $suivi['Numero_Courrier'] ?>" 
                                               class="text-decoration-none text-primary"
                                               title="Voir les détails du courrier">
                                                <?= htmlspecialchars($suivi['Numero_Courrier']) ?>
                                            </a>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <small class="text-muted">
                                                <?= date('d/m/Y', strtotime($suivi['date'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="fw-medium" title="<?= htmlspecialchars($suivi['Objet']) ?>">
                                                <?= strlen($suivi['Objet']) > 50 ? htmlspecialchars(substr($suivi['Objet'], 0, 47)) . '...' : htmlspecialchars($suivi['Objet']) ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="fw-medium"><?= htmlspecialchars($suivi['destinataire']) ?></div>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($suivi['statut_1'])): ?>
                                                <span class="badge-custom bg-<?= getStatusBadgeClass($suivi['statut_1']) ?>" 
                                                      title="<?= htmlspecialchars($suivi['statut_1']) ?>">
                                                    <?= strlen($suivi['statut_1']) > 20 ? htmlspecialchars(substr($suivi['statut_1'], 0, 17)) . '...' : htmlspecialchars($suivi['statut_1']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($suivi['statut_2'])): ?>
                                                <span class="badge-custom bg-<?= getStatusBadgeClass($suivi['statut_2']) ?>" 
                                                      title="<?= htmlspecialchars($suivi['statut_2']) ?>">
                                                    <?= strlen($suivi['statut_2']) > 20 ? htmlspecialchars(substr($suivi['statut_2'], 0, 17)) . '...' : htmlspecialchars($suivi['statut_2']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($suivi['statut_3'])): ?>
                                                <span class="badge-custom bg-<?= getStatusBadgeClass($suivi['statut_3']) ?>" 
                                                      title="<?= htmlspecialchars($suivi['statut_3']) ?>">
                                                    <?= strlen($suivi['statut_3']) > 20 ? htmlspecialchars(substr($suivi['statut_3'], 0, 17)) . '...' : htmlspecialchars($suivi['statut_3']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center table-actions">
                                            <div class="d-flex justify-content-center gap-2">
                                                <!-- Modifier -->
                                                <a href="modifier_suivi_courriercsa.php?id=<?= $suivi['id_suivi'] ?>" 
                                                   class="btn btn-action btn-edit"
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <!-- Supprimer -->
                                                <button class="btn btn-action btn-delete delete-btn" 
                                                        data-id="<?= $suivi['id_suivi'] ?>"
                                                        data-num="<?= htmlspecialchars($suivi['Numero_Courrier']) ?>"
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
                
                <!-- Pagination -->
                <?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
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
                        $endPage = min($page + 2, $pagination['total_pages']);
                        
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
                        <?php if ($endPage < $pagination['total_pages']): ?>
                            <?php if ($endPage < $pagination['total_pages'] - 1): ?>
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            <?php endif; ?>
                            <li class="page-item <?= $pagination['total_pages'] == $page ? 'active' : '' ?>">
                                <a class="page-link" href="<?= buildPaginationLink($pagination['total_pages'], $_GET) ?>" title="Page <?= $pagination['total_pages'] ?>"><?= $pagination['total_pages'] ?></a>
                            </li>
                        <?php endif; ?>

                        <!-- Dernière page -->
                        <?php if ($page < $pagination['total_pages']): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= buildPaginationLink($page + 1, $_GET) ?>" aria-label="Suivante" title="Page suivante">
                                    <i class="fas fa-angle-right"></i>
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="<?= buildPaginationLink($pagination['total_pages'], $_GET) ?>" aria-label="Dernière" title="Dernière page">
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
                    <p class="mb-0" id="deleteMessage">Êtes-vous sûr de vouloir supprimer ce suivi ? Cette action est irréversible.</p>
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
                    const suiviId = this.getAttribute('data-id');
                    const courrierNum = this.getAttribute('data-num');
                    
                    // Mettre à jour le message
                    deleteMessage.textContent = `Êtes-vous sûr de vouloir supprimer le suivi du courrier ${courrierNum} ? Cette action est irréversible.`;
                    
                    // Mettre à jour le lien de suppression
                    confirmDeleteBtn.href = `supprimer_suivi_courriercsa.php?id=${suiviId}`;
                    
                    // Afficher le modal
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
            
            // Validation des dates
            const dateDebut = document.getElementById('date_debut');
            const dateFin = document.getElementById('date_fin');
            
            if (dateDebut && dateFin) {
                dateDebut.addEventListener('change', function() {
                    if (dateFin.value && this.value > dateFin.value) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Dates invalides',
                            text: 'La date de début ne peut pas être postérieure à la date de fin.',
                            confirmButtonColor: '#3498db'
                        });
                        this.value = '';
                    }
                });
                
                dateFin.addEventListener('change', function() {
                    if (dateDebut.value && this.value < dateDebut.value) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Dates invalides',
                            text: 'La date de fin ne peut pas être antérieure à la date de début.',
                            confirmButtonColor: '#3498db'
                        });
                        this.value = '';
                    }
                });
            }
        });
    </script>
</body>
</html>