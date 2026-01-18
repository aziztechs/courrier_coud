<?php
session_start();

// Vérification de session améliorée
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    header('Location: /courrier_coud/index.php');
    exit();
}

// Protection CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require('../../traitement/fonction.php');
include('../../activite.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['message'] = "ID de courrier invalide";
    $_SESSION['message_type'] = 'danger';
    header('Location: dashboard.php');
    exit();
}

$courrier_id = intval($_GET['id']);

// Récupérer les informations du courrier
$query = "SELECT * FROM courrier WHERE id_courrier = ?";
$stmt = $connexion->prepare($query);
$stmt->bind_param("i", $courrier_id);
$stmt->execute();
$courrier = $stmt->get_result()->fetch_assoc();

if (!$courrier) {
    $_SESSION['message'] = "Courrier non trouvé";
    $_SESSION['message_type'] = 'danger';
    header('Location: dashboard.php');
    exit();
}

// Récupérer l'utilisateur connecté
$user_id = $_SESSION['user_id'] ?? 0;
$user = null;
if ($user_id) {
    $query = "SELECT * FROM user WHERE id_user = ?";
    $stmt = $connexion->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
}

// Validation des données de session
$nom = htmlspecialchars($_SESSION['Nom'] ?? '', ENT_QUOTES, 'UTF-8');
$prenom = htmlspecialchars($_SESSION['Prenom'] ?? '', ENT_QUOTES, 'UTF-8');
$fonction = htmlspecialchars($_SESSION['Fonction'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COUD: DÉTAILS COURRIER</title>
    <link rel="shortcut icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/form_courrier.css">
    <!-- View CSS -->
    <link rel="stylesheet" href="../../assets/css/view.css">
</head>

<body>
    <?php 
    $headFile = '../../head.php';
    if (file_exists($headFile) && is_readable($headFile)) {
        include($headFile);
    }
    ?>
    
    <!-- Header moderne -->
    <div class="dashboard-header">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-2"><i class="fas fa-envelope-open-text me-2"></i>Détails Courrier</h1>
                    <div class="welcome-text">Consultation détaillée du courrier - Bureau Courrier</div>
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

    <div class="container-fluid py-4 view-animate-fade-in">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Actions -->
                <div class="view-action-buttons mb-4">
                    <a href="dashboard.php" class="btn view-action-btn view-back-btn">
                        <i class="fas fa-arrow-left me-2"></i> Retour à la liste
                    </a>
                    <a href="../uploads/<?= htmlspecialchars($courrier['pdf']) ?>" target="_blank" class="btn view-action-btn view-pdf-btn">
                        <i class="fas fa-file-pdf me-2"></i> Ouvrir le PDF
                    </a>
                </div>

                <!-- Carte principale -->
                <div class="view-detail-card mb-5">
                    <div class="view-detail-header py-4 px-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="h3 mb-1">Détails du courrier</h2>
                                <small class="text-white-80">Informations complètes et document associé</small>
                            </div>
                            <div class="d-flex gap-2">
                                <span class="view-badge-nature bg-<?= $courrier['Nature'] === 'arrivee' ? 'success' : 'info' ?>">
                                    <i class="fas fa-<?= $courrier['Nature'] === 'arrivee' ? 'inbox' : 'share' ?> me-1"></i>
                                    <?= htmlspecialchars(ucfirst($courrier['Nature'])) ?>
                                </span>
                                <span class="view-badge-nature bg-<?= $courrier['Type'] === 'interne' ? 'warning' : 'secondary' ?>">
                                    <i class="fas fa-<?= $courrier['Type'] === 'interne' ? 'building' : 'globe' ?> me-1"></i>
                                    <?= htmlspecialchars(ucfirst($courrier['Type'])) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body p-4">
                        <!-- Informations principales -->
                        <div class="view-info-grid mb-4">
                            <div class="view-info-card">
                                <h5 class="view-section-title">Informations générales</h5>
                                <div class="view-detail-item">
                                    <div class="view-detail-icon">
                                        <i class="fas fa-hashtag"></i>
                                    </div>
                                    <div>
                                        <div class="view-detail-label">Numéro de courrier</div>
                                        <div class="view-detail-value fw-bold text-primary">
                                            <?= htmlspecialchars($courrier['Numero_Courrier']) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="view-detail-item">
                                    <div class="view-detail-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div>
                                        <div class="view-detail-label">Date de réception</div>
                                        <div class="view-detail-value">
                                            <?= date('d/m/Y H:i', strtotime($courrier['date'])) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="view-info-card">
                                <h5 class="view-section-title">Coordonnées</h5>
                                <div class="view-detail-item">
                                    <div class="view-detail-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div class="view-detail-label">Expéditeur</div>
                                        <div class="view-detail-value">
                                            <?= htmlspecialchars($courrier['Expediteur']) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="view-detail-item">
                                    <div class="view-detail-icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div>
                                        <div class="view-detail-label">Objet</div>
                                        <div class="view-detail-value">
                                            <?= htmlspecialchars($courrier['Objet']) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Fichier PDF -->
                        <div class="mb-4">
                            <h5 class="view-section-title">Document joint</h5>
                            <div class="view-file-card">
                                <div class="view-pdf-icon">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                                <div class="view-file-name mb-2">
                                    <?= htmlspecialchars($courrier['pdf']) ?>
                                </div>
                                <div class="view-file-size mb-4">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Document PDF
                                </div>
                                <a href="../uploads/<?= htmlspecialchars($courrier['pdf']) ?>" 
                                   target="_blank" 
                                   class="btn btn-primary px-4 py-2">
                                    <i class="fas fa-eye me-2"></i>Visualiser le document
                                </a>
                                <a href="../uploads/<?= htmlspecialchars($courrier['pdf']) ?>" 
                                   download
                                   class="btn btn-outline-primary px-4 py-2 ms-2">
                                    <i class="fas fa-download me-2"></i>Télécharger
                                </a>
                            </div>
                        </div>
                        
                        <!-- Métadonnées -->
                        <div class="view-metadata mb-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="view-metadata-item">
                                        <i class="fas fa-plus-circle"></i>
                                        <span>Créé le: <?= date('d/m/Y H:i', strtotime($courrier['date_creation'] ?? $courrier['date'])) ?></span>
                                    </div>
                                    <div class="view-metadata-item">
                                        <i class="fas fa-edit"></i>
                                        <span>Dernière modification: <?= date('d/m/Y H:i', strtotime($courrier['date_modification'] ?? $courrier['date'])) ?></span>
                                    </div>
                                </div>
                        
                            </div>
                        </div>
                        
                        <!-- Notes et observations -->
                        <?php if (!empty($courrier['Observations'])): ?>
                        <div class="mb-4">
                            <h5 class="view-section-title">Observations</h5>
                            <div class="alert alert-info">
                                <div class="d-flex">
                                    <i class="fas fa-sticky-note me-3 fs-4"></i>
                                    <div><?= nl2br(htmlspecialchars($courrier['Observations'])) ?></div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Actions supplémentaires -->
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="view-action-buttons">
                            <a href="modifier_courrier.php?id=<?= $courrier_id ?>" class="btn btn-warning view-action-btn">
                                <i class="fas fa-edit me-2"></i> Modifier
                            </a>
                            <a href="../suivis/ajouter_suivi_courrier.php?courrier_id=<?= $courrier_id ?>" class="btn btn-info view-action-btn">
                                <i class="fas fa-tasks me-2"></i> Ajouter un suivi
                            </a>
                            <a href="../suivis/liste_suivi_courriers.php?courrier_id=<?= $courrier_id ?>" class="btn btn-secondary view-action-btn">
                                <i class="fas fa-history me-2"></i> Voir les suivis
                            </a>
                        </div>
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
            // Animation pour les éléments
            const elements = document.querySelectorAll('.view-detail-card, .view-info-card, .view-file-card');
            elements.forEach((el, index) => {
                el.style.setProperty('--animation-order', index);
                el.classList.add('view-card-animation');
            });
            
            // Gestion des alertes
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    if (bsAlert) bsAlert.close();
                }, 5000);
            });
            
            // Amélioration de l'expérience utilisateur
            const pdfLinks = document.querySelectorAll('a[href$=".pdf"]');
            pdfLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (!this.target || this.target === '_self') {
                        e.preventDefault();
                        window.open(this.href, '_blank');
                    }
                });
            });
            
            // Ajout d'une animation de chargement pour les boutons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') {
                        e.preventDefault();
                    }
                });
            });
            
            // Affichage d'un toast pour les téléchargements
            const downloadButtons = document.querySelectorAll('a[download]');
            downloadButtons.forEach(button => {
                button.addEventListener('click', function() {
                    showToast('Téléchargement du PDF en cours...', 'info');
                });
            });
            
            // Fonction pour afficher des notifications toast
            function showToast(message, type = 'info') {
                const toastContainer = document.getElementById('toast-container') || createToastContainer();
                const toastId = 'toast-' + Date.now();
                
                const toast = document.createElement('div');
                toast.className = `toast align-items-center text-white bg-${type} border-0`;
                toast.setAttribute('id', toastId);
                toast.setAttribute('role', 'alert');
                toast.setAttribute('aria-live', 'assertive');
                toast.setAttribute('aria-atomic', 'true');
                
                toast.innerHTML = `
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas fa-${type === 'info' ? 'info-circle' : (type === 'success' ? 'check-circle' : 'exclamation-circle')} me-2"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                `;
                
                toastContainer.appendChild(toast);
                
                const bsToast = new bootstrap.Toast(toast);
                bsToast.show();
                
                toast.addEventListener('hidden.bs.toast', function () {
                    toast.remove();
                });
            }
            
            function createToastContainer() {
                const container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'toast-container position-fixed top-0 end-0 p-3';
                document.body.appendChild(container);
                return container;
            }
        });
    </script>
</body>
</html>