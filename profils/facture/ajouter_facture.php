<?php
session_start();

// Vérification de l'authentification améliorée
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    header('Location: /courrier_coud/index.php');
    exit();
}

// Protection CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../../traitement/fonction_facture.php';

// Initialisation des variables
$errors = [];
$formData = [
    'date_arrive' => date('Y-m-d'),
    'numero_courrier' => '',
    'expediteur' => '',
    'numero_facture' => '',
    'decade' => '',
    'montant_ttc' => '',
    'type_facture' => '',
    'facture_pdf' => ''
];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors['general'] = "Token de sécurité invalide.";
    } else {
        // Récupération et nettoyage des données
        $formData = [
            'date_arrive' => trim($_POST['date_arrive'] ?? ''),
            'numero_courrier' => trim($_POST['numero_courrier'] ?? ''),
            'expediteur' => trim($_POST['expediteur'] ?? ''),
            'numero_facture' => trim($_POST['numero_facture'] ?? ''),
            'decade' => trim($_POST['decade'] ?? ''),
            'montant_ttc' => str_replace(',', '.', trim($_POST['montant_ttc'] ?? '')),
            'type_facture' => trim($_POST['type_facture'] ?? ''),
            'facture_pdf' => ''
        ];

        // Validation des données
        if (empty($formData['date_arrive'])) {
            $errors['date_arrive'] = 'La date est obligatoire';
        }

        if (empty($formData['numero_courrier'])) {
            $errors['numero_courrier'] = 'Le numéro de courrier est obligatoire';
        } elseif (!preg_match('/^[A-Z]{2,4}-\d{4}-\d{3}$/', $formData['numero_courrier'])) {
            $errors['numero_courrier'] = 'Format invalide (ex: COUR-2025-001)';
        }

        if (empty($formData['expediteur'])) {
            $errors['expediteur'] = "L'expéditeur est obligatoire";
        }

        if (empty($formData['numero_facture'])) {
            $errors['numero_facture'] = 'Le numéro de facture est obligatoire';
        } elseif (!preg_match('/^[A-Z]{2,4}-\d{4}-\d{3}$/', $formData['numero_facture'])) {
            $errors['numero_facture'] = 'Format invalide (ex: FACT-2025-001)';
        }

        if (empty($formData['montant_ttc']) || !is_numeric($formData['montant_ttc'])) {
            $errors['montant_ttc'] = 'Montant invalide';
        }

        if (empty($formData['type_facture'])) {
            $errors['type_facture'] = 'Le type de facture est obligatoire';
        }

        // Gestion du fichier PDF
        if (empty($errors) && isset($_FILES['facture_pdf']) && $_FILES['facture_pdf']['error'] === UPLOAD_ERR_OK) {
            $upload = uploaderPDF($_FILES['facture_pdf']);
            if (isset($upload['error'])) {
                $errors['facture_pdf'] = $upload['error'];
            } else {
                $formData['facture_pdf'] = basename($upload['success']);
            }
        }

        // Si aucune erreur, procéder à l'insertion
        if (empty($errors)) {
            $id = ajouterFacture($formData);
            if ($id) {
                $_SESSION['nouvelle_facture'] = $id;
                $_SESSION['message'] = 'La facture a été ajoutée avec succès !';
                $_SESSION['message_type'] = 'success';
                header('Location: ajouter_facture.php?success=1');
                exit();
            } else {
                $errors['general'] = "Une erreur est survenue lors de l'ajout";
            }
        }
    }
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
    <title>COUD: NOUVELLE FACTURE</title>
    <link rel="shortcut icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/form_courrier.css">
</head>

<body>
    <?php 
    $headFile = '../../head.php';
    if (file_exists($headFile) && is_readable($headFile)) {
        include($headFile);
    }
    ?>
    
    <!-- Header moderne (même design que archive) -->
    <div class="dashboard-header">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-2"><i class="fas fa-file-invoice-dollar me-2"></i>Nouvelle Facture</h1>
                    <div class="welcome-text">Ajouter une nouvelle facture - Service Comptabilité</div>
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
        <div class="form-container">
            <div class="form-header">
                <h3><i class="fas fa-file-invoice me-2"></i>Nouvelle Facture</h3>
            </div>

            <div class="form-body">
                <?php if (isset($_SESSION['message'])): 
                    $message_type = $_SESSION['message_type'] ?? 'info';
                    $message = htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8');
                    $icon = 'fa-info-circle';
                    
                    switch($message_type) {
                        case 'success': $icon = 'fa-check-circle'; break;
                        case 'danger': $icon = 'fa-exclamation-circle'; break;
                        case 'warning': $icon = 'fa-exclamation-triangle'; break;
                    }
                ?>
                    <div class="alert alert-<?= $message_type ?> alert-modern alert-dismissible fade show">
                        <div class="d-flex align-items-center">
                            <i class="fas <?= $icon ?> me-3"></i>
                            <div><?= $message ?></div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php 
                    unset($_SESSION['message'], $_SESSION['message_type']); 
                endif; 
                
                if (isset($errors['general'])): ?>
                    <div class="alert alert-danger alert-modern alert-dismissible fade show">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-circle me-3"></i>
                            <div><?= htmlspecialchars($errors['general']) ?></div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form id="factureForm" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    
                    <div class="row g-3">
                        <!-- Date d'arrivée -->
                        <div class="col-md-6">
                            <label for="date_arrive" class="form-label required-field">
                                <i class="fas fa-calendar-alt me-1"></i>Date d'arrivée
                            </label>
                            <input type="date" class="form-control <?= isset($errors['date_arrive']) ? 'is-invalid' : '' ?>" 
                                id="date_arrive" name="date_arrive" 
                                value="<?= htmlspecialchars($formData['date_arrive']) ?>" required>
                            <?php if (isset($errors['date_arrive'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['date_arrive']) ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner une date.
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Numéro de Courrier -->
                        <div class="col-md-6">
                            <label for="numero_courrier" class="form-label required-field">
                                <i class="fas fa-hashtag me-1"></i>N° Courrier
                            </label>
                            <input type="text" class="form-control <?= isset($errors['numero_courrier']) ? 'is-invalid' : '' ?>" 
                                id="numero_courrier" name="numero_courrier" 
                                value="<?= htmlspecialchars($formData['numero_courrier']) ?>" 
                                pattern="[A-Z]{2,4}-\d{4}-\d{3}" required
                                placeholder="Ex: COUR-2025-001">
                            <?php if (isset($errors['numero_courrier'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['numero_courrier']) ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">
                                    Format invalide. Exemple: COUR-2025-001
                                </div>
                            <?php endif; ?>
                            <small class="text-muted">Format: XXX-AAAA-NNN</small>
                        </div>
                        
                        <!-- Expéditeur -->
                        <div class="col-md-6">
                            <label for="expediteur" class="form-label required-field">
                                <i class="fas fa-user-tie me-1"></i>Expéditeur
                            </label>
                            <input type="text" class="form-control <?= isset($errors['expediteur']) ? 'is-invalid' : '' ?>" 
                                id="expediteur" name="expediteur" 
                                value="<?= htmlspecialchars($formData['expediteur']) ?>" required
                                placeholder="Nom de l'expéditeur">
                            <?php if (isset($errors['expediteur'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['expediteur']) ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">
                                    Veuillez saisir un expéditeur.
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Numéro de Facture -->
                        <div class="col-md-6">
                            <label for="numero_facture" class="form-label required-field">
                                <i class="fas fa-file-invoice me-1"></i>N° Facture
                            </label>
                            <input type="text" class="form-control <?= isset($errors['numero_facture']) ? 'is-invalid' : '' ?>" 
                                id="numero_facture" name="numero_facture" 
                                value="<?= htmlspecialchars($formData['numero_facture']) ?>" 
                                pattern="[A-Z]{2,4}-\d{4}-\d{3}" required
                                placeholder="Ex: FACT-2025-001">
                            <?php if (isset($errors['numero_facture'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['numero_facture']) ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">
                                    Format invalide. Exemple: FACT-2025-001
                                </div>
                            <?php endif; ?>
                            <small class="text-muted">Format: XXX-AAAA-NNN</small>
                        </div>
                        
                        <!-- Décade/Période -->
                        <div class="col-md-4">
                            <label for="decade" class="form-label">
                                <i class="fas fa-calendar-week me-1"></i>Période/Décade
                            </label>
                            <input type="text" class="form-control <?= isset($errors['decade']) ? 'is-invalid' : '' ?>" 
                                id="decade" name="decade" 
                                value="<?= htmlspecialchars($formData['decade']) ?>"
                                placeholder="Ex: Du 01-01-2025 au 31-01-2025">
                            <?php if (isset($errors['decade'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['decade']) ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Optionnel</small>
                        </div>
                        
                        <!-- Montant TTC -->
                        <div class="col-md-4">
                            <label for="montant_ttc" class="form-label required-field">
                                <i class="fas fa-money-bill-wave me-1"></i>Montant TTC
                            </label>
                            <div class="input-group">
                                <input type="text" class="form-control <?= isset($errors['montant_ttc']) ? 'is-invalid' : '' ?>" 
                                    id="montant_ttc" name="montant_ttc" 
                                    value="<?= htmlspecialchars($formData['montant_ttc']) ?>" 
                                    pattern="^\d+(\.\d{1,2})?$" required
                                    placeholder="Ex: 15000.00">
                                <span class="input-group-text">FCFA</span>
                            </div>
                            <?php if (isset($errors['montant_ttc'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['montant_ttc']) ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">
                                    Montant invalide. Format: 9999.99
                                </div>
                            <?php endif; ?>
                            <small class="text-muted">Format: 9999.99 (2 décimales max)</small>
                        </div>
                        
                        <!-- Type de Facture -->
                        <div class="col-md-4">
                            <label for="type_facture" class="form-label required-field">
                                <i class="fas fa-tag me-1"></i>Type de facture
                            </label>
                            <select class="form-select <?= isset($errors['type_facture']) ? 'is-invalid' : '' ?>" 
                                id="type_facture" name="type_facture" required>
                                <option value="">Sélectionner...</option>
                                <option value="Electricité" <?= $formData['type_facture'] === 'Electricité' ? 'selected' : '' ?>>Électricité</option>
                                <option value="Eau" <?= $formData['type_facture'] === 'Eau' ? 'selected' : '' ?>>Eau</option>
                                <option value="Téléphone" <?= $formData['type_facture'] === 'Téléphone' ? 'selected' : '' ?>>Téléphone</option>
                                <option value="Internet" <?= $formData['type_facture'] === 'Internet' ? 'selected' : '' ?>>Internet</option>
                                <option value="Fournitures" <?= $formData['type_facture'] === 'Fournitures' ? 'selected' : '' ?>>Fournitures</option>
                                <option value="Restaurant" <?= $formData['type_facture'] === 'Restaurant' ? 'selected' : '' ?>>Restaurant</option>
                                <option value="Transport" <?= $formData['type_facture'] === 'Transport' ? 'selected' : '' ?>>Transport</option>
                                <option value="Maintenance" <?= $formData['type_facture'] === 'Maintenance' ? 'selected' : '' ?>>Maintenance</option>
                                <option value="Autre" <?= $formData['type_facture'] === 'Autre' ? 'selected' : '' ?>>Autre</option>
                            </select>
                            <?php if (isset($errors['type_facture'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['type_facture']) ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner un type de facture.
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Fichier PDF -->
                        <div class="col-12">
                            <label for="facture_pdf" class="form-label required-field">
                                <i class="fas fa-file-pdf me-1"></i>Document PDF
                            </label>
                            <div class="file-upload">
                                <label class="file-upload-label" id="file-label">
                                    <i class="fas fa-cloud-upload-alt me-2"></i>
                                    <span id="file-text">Glissez-déposez ou cliquez pour choisir un fichier</span>
                                    <small class="text-muted mt-2" id="file-info">PDF uniquement (max 5MB)</small>
                                </label>
                                <input type="file" class="file-upload-input" id="facture_pdf" 
                                    name="facture_pdf" accept=".pdf" required>
                            </div>
                            <?php if (isset($errors['facture_pdf'])): ?>
                                <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['facture_pdf']) ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner un fichier PDF valide.
                                </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">Format PDF uniquement</small>
                                <small class="text-muted">Taille max: 5MB</small>
                            </div>
                        </div>
                        
                        <!-- Boutons -->
                        <div class="col-12 mt-4">
                            <div class="d-flex justify-content-end gap-3">
                                <a href="liste_factures.php" class="btn btn-cancel">
                                    <i class="fas fa-times me-2"></i>Annuler
                                </a>
                                <button type="button" class="btn btn-submit" data-bs-toggle="modal" data-bs-target="#confirmModal">
                                    <i class="fas fa-save me-2"></i>Enregistrer
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation (même design que archive) -->
    <div class="modal fade modal-custom" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle me-2"></i>Confirmer l'enregistrement
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous vraiment enregistrer cette nouvelle facture ?</p>
                    <div class="alert alert-info mt-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fs-4"></i>
                            <div>
                                <strong>Type :</strong> 
                                <div id="typePreview" class="fw-bold mt-1">Sélectionnez un type</div>
                                <strong>Numéro Facture :</strong>
                                <div id="numeroPreview" class="fw-bold mt-1"></div>
                                <strong>Montant :</strong>
                                <div id="montantPreview" class="fw-bold mt-1"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Annuler
                    </button>
                    <button type="button" class="btn btn-success" id="confirmSave">
                        <i class="fas fa-check me-1"></i>Confirmer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de succès (même design que archive) -->
    <div class="modal fade modal-custom" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body success-modal">
                    <div class="success-modal-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="text-success mb-3">Facture enregistrée !</h3>
                    <p>La facture a été enregistrée avec succès dans le système.</p>
                    <?php if (isset($_SESSION['nouvelle_facture'])): 
                        $factureNum = htmlspecialchars($_SESSION['nouvelle_facture'], ENT_QUOTES, 'UTF-8');
                    ?>
                        <div class="alert alert-success mt-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-hashtag me-3"></i>
                                <div>
                                    <strong>Numéro attribué :</strong>
                                    <div class="fw-bold mt-1"><?= $factureNum ?></div>
                                </div>
                            </div>
                        </div>
                        <?php unset($_SESSION['nouvelle_facture']); ?>
                    <?php endif; ?>
                    <div class="mt-4 d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-plus me-1"></i>Nouvelle
                        </button>
                        <a href="liste_factures.php" class="btn btn-primary">
                            <i class="fas fa-list me-1"></i>Liste des factures
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        'use strict';
        
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion de l'affichage du nom du fichier
            const fileInput = document.getElementById('facture_pdf');
            const fileText = document.getElementById('file-text');
            const fileInfo = document.getElementById('file-info');
            const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5MB
            
            fileInput.addEventListener('change', function(e) {
                if (this.files.length > 0) {
                    const file = this.files[0];
                    fileText.textContent = file.name;
                    fileInfo.textContent = `Taille: ${formatFileSize(file.size)}`;
                    
                    // Vérification du type de fichier
                    if (!file.name.toLowerCase().endsWith('.pdf')) {
                        showAlert('error', 'Veuillez sélectionner un fichier PDF uniquement.');
                        resetFileInput();
                        return;
                    }
                    
                    // Vérification de la taille
                    if (file.size > MAX_FILE_SIZE) {
                        showAlert('error', 'Le fichier est trop volumineux. Taille maximum: 5MB.');
                        resetFileInput();
                    }
                }
            });

            function resetFileInput() {
                fileInput.value = '';
                fileText.textContent = 'Glissez-déposez ou cliquez pour choisir un fichier';
                fileInfo.textContent = 'PDF uniquement (max 5MB)';
            }

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            function showAlert(type, message) {
                const alertType = type === 'error' ? 'danger' : type;
                Swal.fire({
                    icon: type,
                    title: 'Erreur',
                    text: message,
                    timer: 3000,
                    showConfirmButton: false
                });
            }

            // Gestion de la confirmation
            document.getElementById('confirmSave').addEventListener('click', function() {
                const form = document.getElementById('factureForm');
                
                // Validation côté client
                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
                    modal.hide();
                    return;
                }
                
                // Validation supplémentaire du fichier
                if (fileInput.files.length === 0) {
                    showAlert('error', 'Veuillez sélectionner un fichier PDF.');
                    return;
                }
                
                // Soumettre le formulaire
                form.submit();
            });

            // Mise à jour de la prévisualisation
            function updatePreview() {
                const typeSelect = document.getElementById('type_facture');
                const numeroInput = document.getElementById('numero_facture');
                const montantInput = document.getElementById('montant_ttc');
                
                // Type de facture
                if (typeSelect.value) {
                    const typeLabel = typeSelect.options[typeSelect.selectedIndex].text;
                    document.getElementById('typePreview').textContent = typeLabel;
                } else {
                    document.getElementById('typePreview').textContent = 'Sélectionnez un type';
                }
                
                // Numéro
                document.getElementById('numeroPreview').textContent = 
                    numeroInput.value ? numeroInput.value : '(non spécifié)';
                
                // Montant
                document.getElementById('montantPreview').textContent = 
                    montantInput.value ? montantInput.value + ' FCFA' : '(non spécifié)';
            }

            // Écouter les changements
            document.getElementById('type_facture').addEventListener('change', updatePreview);
            document.getElementById('numero_facture').addEventListener('input', updatePreview);
            document.getElementById('montant_ttc').addEventListener('input', updatePreview);

            // Initialiser la prévisualisation
            updatePreview();

            // Drag and drop pour le fichier
            const fileLabel = document.getElementById('file-label');
            
            fileLabel.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.style.backgroundColor = 'rgba(52, 152, 219, 0.15)';
                this.style.borderColor = '#2980b9';
            });
            
            fileLabel.addEventListener('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.style.backgroundColor = '';
                this.style.borderColor = '';
            });
            
            fileLabel.addEventListener('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.style.backgroundColor = '';
                this.style.borderColor = '';
                
                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    fileInput.dispatchEvent(new Event('change'));
                }
            });

            // Validation en temps réel
            const form = document.getElementById('factureForm');
            form.addEventListener('input', function(e) {
                if (e.target.classList.contains('form-control') || 
                    e.target.classList.contains('form-select')) {
                    e.target.classList.remove('is-invalid');
                }
            });

            // Formatage du montant
            const montantInput = document.getElementById('montant_ttc');
            montantInput.addEventListener('blur', function() {
                const value = parseFloat(this.value.replace(',', '.'));
                if (!isNaN(value)) {
                    this.value = value.toFixed(2);
                }
            });

            // Afficher le modal de succès si le paramètre est présent
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('success')) {
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            }
            
            // Fermer les alertes automatiquement après 5 secondes
            const alerts = document.querySelectorAll('.alert-modern');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    if (bsAlert) bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>