<?php
session_start();
if (empty($_SESSION['username'])) {
    header('Location: /courrier_coud/');
    exit();
}


// Correction 2: Protection CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Correction 3: Chargement sécurisé des fonctions
require_once('../../traitement/fonction.php');
require_once('../../traitement/fonction_archive.php');
require_once('../../traitement/archive/traitement_ajouter_archive.php');

// Correction 4: Validation des entrées existantes
$nom = htmlspecialchars($_SESSION['Nom'] ?? '', ENT_QUOTES, 'UTF-8');
$prenom = htmlspecialchars($_SESSION['Prenom'] ?? '', ENT_QUOTES, 'UTF-8');
$fonction = htmlspecialchars($_SESSION['Fonction'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COUD: NOUVELLE ARCHIVE</title>
    <link rel="shortcut icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/form_courrier.css">
</head>

<body>
    <?php 
    // Correction 5: Vérification du fichier avant inclusion
    $headFile = '../../head.php';
    if (file_exists($headFile) && is_readable($headFile)) {
        include($headFile);
    } else {
        error_log("Fichier head.php non trouvé: " . $headFile);
    }
    ?>
    
    <!-- Header moderne -->
    <div class="dashboard-header">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-2"><i class="fas fa-plus-circle me-2"></i>Nouvelle Archive</h1>
                    <div class="welcome-text">Ajouter une nouvelle archive - Bureau Archives</div>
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
                <h3><i class="fas fa-archive me-2"></i>Nouvelle Archive</h3>
            </div>

            <div class="form-body">
                <?php 
                // Correction 6: Gestion sécurisée des messages de session
                if (isset($_SESSION['message'])): 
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
                ?>

                <!-- Correction 7: Ajout du token CSRF -->
                <form id="archiveForm" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    
                    <div class="row g-3">
                        <!-- Type d'archivage -->
                        <div class="col-md-6">
                            <label for="type_archivage" class="form-label required-field">
                                <i class="fas fa-tag me-1"></i>Type d'archivage
                            </label>
                            <select class="form-select" id="type_archivage" name="type_archivage" required>
                                <option value="">Sélectionner...</option>
                                <?php 
                                // Correction 8: Validation des données dynamiques
                                if (isset($enumValues) && is_array($enumValues)):
                                    foreach ($enumValues as $value): 
                                        $safeValue = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                                        $label = ucfirst(str_replace('_', ' ', $safeValue));
                                ?>
                                    <option value="<?= $safeValue ?>">
                                        <?= $label ?>
                                    </option>
                                <?php 
                                    endforeach;
                                endif; 
                                ?>
                            </select>
                            <div class="invalid-feedback">
                                Veuillez sélectionner un type d'archivage.
                            </div>
                        </div>
                        
                        <!-- Numéro de correspondance -->
                        <div class="col-md-6">
                            <label for="num_correspondance" class="form-label required-field">
                                <i class="fas fa-hashtag me-1"></i>N° Correspondance
                            </label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="num_correspondance" 
                                    name="num_correspondance" list="correspondanceList" required
                                    placeholder="Ex: ARCH-2023-001" 
                                    pattern="[A-Za-z0-9\-_]{3,50}" 
                                    title="Format: lettres, chiffres, tirets et underscores (3-50 caractères)">
                                <?php if (isset($correspondances) && is_array($correspondances)): ?>
                                <datalist id="correspondanceList">
                                    <?php foreach ($correspondances as $corresp): 
                                        $safeCorresp = htmlspecialchars($corresp, ENT_QUOTES, 'UTF-8');
                                    ?>
                                        <option value="<?= $safeCorresp ?>">
                                    <?php endforeach; ?>
                                </datalist>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted">Format recommandé: XXX-AAAA-NNN</small>
                            <div class="invalid-feedback">
                                Veuillez saisir un numéro de correspondance valide (3-50 caractères).
                            </div>
                        </div>
                        
                        <!-- Commentaire -->
                        <div class="col-12">
                            <label for="commentaire" class="form-label">
                                <i class="fas fa-comment me-1"></i>Commentaire
                            </label>
                            <textarea class="form-control" id="commentaire" name="commentaire" 
                                    rows="4" placeholder="Description ou notes supplémentaires..."
                                    maxlength="500"></textarea>
                            <small class="text-muted">500 caractères maximum</small>
                        </div>
                        
                        <!-- Fichier PDF -->
                        <div class="col-12">
                            <label for="pdf_archive" class="form-label required-field">
                                <i class="fas fa-file-pdf me-1"></i>Document PDF
                            </label>
                            <div class="file-upload">
                                <label class="file-upload-label" id="file-label">
                                    <i class="fas fa-cloud-upload-alt me-2"></i>
                                    <span id="file-text">Glissez-déposez ou cliquez pour choisir un fichier</span>
                                    <small class="text-muted mt-2" id="file-info">PDF uniquement (max 5MB)</small>
                                </label>
                                <input type="file" class="file-upload-input" id="pdf_archive" 
                                    name="pdf_archive" accept=".pdf" required>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">Format PDF uniquement</small>
                                <small class="text-muted">Taille max: 5MB</small>
                            </div>
                            <div class="invalid-feedback">
                                Veuillez sélectionner un fichier PDF valide (max 5MB).
                            </div>
                        </div>
                        
                        <!-- Boutons -->
                        <div class="col-12 mt-4">
                            <div class="d-flex justify-content-end gap-3">
                                <a href="liste_archive.php" class="btn btn-cancel">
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

    <!-- Modal de confirmation -->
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
                    <p>Voulez-vous vraiment enregistrer cette nouvelle archive ?</p>
                    <div class="alert alert-info mt-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fs-4"></i>
                            <div>
                                <strong>Type d'archive :</strong> 
                                <div id="typePreview" class="fw-bold mt-1">Sélectionnez un type</div>
                                <strong>Numéro :</strong>
                                <div id="numeroPreview" class="fw-bold mt-1"></div>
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

    <!-- Modal de succès -->
    <div class="modal fade modal-custom" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body success-modal">
                    <div class="success-modal-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="text-success mb-3">Archive enregistrée !</h3>
                    <p>L'archive a été enregistrée avec succès dans le système.</p>
                    <?php if (isset($_SESSION['nouvelle_archive'])): 
                        $archiveNum = htmlspecialchars($_SESSION['nouvelle_archive'], ENT_QUOTES, 'UTF-8');
                    ?>
                        <div class="alert alert-success mt-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-hashtag me-3"></i>
                                <div>
                                    <strong>Numéro attribué :</strong>
                                    <div class="fw-bold mt-1"><?= $archiveNum ?></div>
                                </div>
                            </div>
                        </div>
                        <?php unset($_SESSION['nouvelle_archive']); ?>
                    <?php endif; ?>
                    <div class="mt-4 d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-plus me-1"></i>Nouvelle
                        </button>
                        <a href="liste_archive.php" class="btn btn-primary">
                            <i class="fas fa-list me-1"></i>Liste des archives
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Correction 9: JavaScript en mode strict
        'use strict';
        
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion de l'affichage du nom du fichier
            const fileInput = document.getElementById('pdf_archive');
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

            // Formatage de la taille du fichier
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Fonction d'affichage d'alerte
            function showAlert(type, message) {
                const alertType = type === 'error' ? 'danger' : type;
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${alertType} alert-dismissible fade show`;
                alertDiv.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                const formBody = document.querySelector('.form-body');
                formBody.insertBefore(alertDiv, formBody.firstChild);
                
                // Auto-close après 5 secondes
                setTimeout(() => {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alertDiv);
                    bsAlert.close();
                }, 5000);
            }

            // Gestion de la confirmation
            document.getElementById('confirmSave').addEventListener('click', function() {
                const form = document.getElementById('archiveForm');
                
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
                const typeSelect = document.getElementById('type_archivage');
                const numeroInput = document.getElementById('num_correspondance');
                
                // Type d'archive
                if (typeSelect.value) {
                    const typeLabel = typeSelect.options[typeSelect.selectedIndex].text;
                    document.getElementById('typePreview').textContent = typeLabel;
                } else {
                    document.getElementById('typePreview').textContent = 'Sélectionnez un type';
                }
                
                // Numéro
                document.getElementById('numeroPreview').textContent = 
                    numeroInput.value ? numeroInput.value : '(non spécifié)';
            }

            // Écouter les changements
            document.getElementById('type_archivage').addEventListener('change', updatePreview);
            document.getElementById('num_correspondance').addEventListener('input', updatePreview);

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
            form.addEventListener('input', function(e) {
                if (e.target.classList.contains('form-control') || 
                    e.target.classList.contains('form-select')) {
                    e.target.classList.remove('is-invalid');
                }
            });
        });
    </script>
</body>
</html>