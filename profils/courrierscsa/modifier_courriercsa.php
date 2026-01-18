<?php
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['password'])) {
    header('Location: /courier_coud/');
    session_destroy();
    exit();
}

require_once('../../traitement/courriercsa_fonctions.php');
require_once('../../traitement/courriercsa/traitement_modif_courriercsa.php');
include('../../activite.php');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COUD: MODIFIER COURRIER CSA</title>
    <link rel="shortcut icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/form_courrier.css">
</head>

<body>
    <?php include('../../headcsa.php'); ?>
    
    <!-- Header moderne -->
    <div class="dashboard-header">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-2"><i class="fas fa-edit me-2"></i>Modifier Courrier CSA</h1>
                    <div class="welcome-text">Modifier un courrier CSA existant - Bureau Courrier</div>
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

    <div class="container-fluid py-4">
        <div class="form-container">
            <div class="form-header">
                <h3><i class="fas fa-edit me-2"></i>Modifier Courrier CSA</h3>
                <?php if (!empty($courrier['Numero_Courrier'])): ?>
                    <p class="text-muted">Numéro : <strong><?= htmlspecialchars($courrier['Numero_Courrier']) ?></strong></p>
                <?php endif; ?>
            </div>

            <div class="form-body">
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

                <form id="courrierForm" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($courrier['id'] ?? '') ?>">
                    
                    <div class="row g-3">
                        <!-- Numéro du courrier CSA -->
                        <div class="col-md-6">
                            <label for="numero_courrier" class="form-label required-field">
                                <i class="fas fa-hashtag me-1"></i>Numéro du courrier CSA
                            </label>
                            <input type="text" class="form-control" id="numero_courrier" name="numero_courrier"
                                   value="<?= htmlspecialchars($courrier['Numero_Courrier'] ?? '') ?>"
                                   placeholder="Ex: CSA-2024-001" required>
                            <small class="text-muted">Format recommandé: CSA-AAAA-NNN</small>
                        </div>

                        <!-- Date -->
                        <div class="col-md-6">
                            <label for="date" class="form-label required-field">
                                <i class="fas fa-calendar-alt me-1"></i>Date
                            </label>
                            <input type="date" class="form-control" id="date" name="date" required
                                   value="<?= htmlspecialchars($courrier['date'] ?? date('Y-m-d')) ?>">
                        </div>

                        <!-- Nature -->
                        <div class="col-md-6">
                            <label for="nature" class="form-label required-field">
                                <i class="fas fa-exchange-alt me-1"></i>Nature
                            </label>
                            <select class="form-select" id="nature" name="nature" required>
                                <option value="">Sélectionner...</option>
                                <option value="arrive" <?= ($courrier['Nature'] ?? '') == 'arrive' ? 'selected' : '' ?>>Arrivée</option>
                                <option value="depart" <?= ($courrier['Nature'] ?? '') == 'depart' ? 'selected' : '' ?>>Départ</option>
                            </select>
                        </div>

                        <!-- Type -->
                        <div class="col-md-6">
                            <label for="type" class="form-label required-field">
                                <i class="fas fa-tag me-1"></i>Type
                            </label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Sélectionner...</option>
                                <option value="interne" <?= ($courrier['Type'] ?? '') == 'interne' ? 'selected' : '' ?>>Interne</option>
                                <option value="externe" <?= ($courrier['Type'] ?? '') == 'externe' ? 'selected' : '' ?>>Externe</option>
                            </select>
                        </div>

                        <!-- Expéditeur/Destinataire -->
                        <div class="col-6">
                            <label for="expediteur" class="form-label required-field">
                                <i class="fas fa-user me-1"></i>Expéditeur / Destinataire
                            </label>
                            <input type="text" class="form-control" id="expediteur" name="expediteur" 
                                   value="<?= htmlspecialchars($courrier['Expediteur'] ?? '') ?>"
                                   placeholder="Nom de l'expéditeur ou destinataire" required>
                        </div>

                        <!-- Objet -->
                        <div class="col-6">
                            <label for="objet" class="form-label required-field">
                                <i class="fas fa-file-alt me-1"></i>Objet
                            </label>
                            <textarea class="form-control" id="objet" name="objet" rows="3" 
                                      placeholder="Objet du courrier CSA" required><?= htmlspecialchars($courrier['Objet'] ?? '') ?></textarea>
                        </div>

                        <!-- Fichier PDF -->
                        <div class="col-12">
                            <label for="pdf" class="form-label">
                                <i class="fas fa-file-pdf me-1"></i>Fichier PDF
                            </label>
                            <div class="file-upload">
                                <label class="file-upload-label" id="file-label">
                                    <i class="fas fa-cloud-upload-alt me-2"></i>
                                    <span id="file-text">Glissez-déposez ou cliquez pour changer le fichier</span>
                                    <small class="text-muted mt-2" id="file-info">PDF uniquement (max 5MB)</small>
                                </label>
                                <input type="file" class="file-upload-input" id="pdf" name="pdf" accept=".pdf">
                            </div>
                            <?php if (!empty($courrier['pdf'])): ?>
                                <div class="mt-2">
                                    <p class="mb-1">
                                        <i class="fas fa-file-pdf text-danger me-1"></i>
                                        Fichier actuel : 
                                        <a href="<?= htmlspecialchars($courrier['pdf']) ?>" target="_blank" class="text-decoration-none">
                                            <?= htmlspecialchars(basename($courrier['pdf'])) ?>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger ms-2" id="removeFile">
                                            <i class="fas fa-trash-alt"></i> Supprimer
                                        </button>
                                    </p>
                                    <small class="text-muted">Laissez vide pour conserver le fichier actuel</small>
                                    <input type="hidden" name="current_pdf" value="<?= htmlspecialchars($courrier['pdf']) ?>">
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
                                <a href="liste_courrierscsa.php" class="btn btn-cancel">
                                    <i class="fas fa-times me-2"></i>Annuler
                                </a>
                                <button type="button" class="btn btn-submit" data-bs-toggle="modal" data-bs-target="#confirmModal">
                                    <i class="fas fa-save me-2"></i>Mettre à jour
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
                        <i class="fas fa-edit me-2"></i>Confirmer la modification
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous vraiment modifier ce courrier CSA ?</p>
                    <div class="alert alert-info mt-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fs-4"></i>
                            <div>
                                <strong>Numéro :</strong> 
                                <div id="numeroPreview" class="fw-bold mt-1"><?= htmlspecialchars($courrier['Numero_Courrier'] ?? '') ?></div>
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
                    <h3 class="text-success mb-3">Courrier CSA modifié !</h3>
                    <p>Le courrier CSA a été modifié avec succès dans le système.</p>
                    <?php if (isset($_SESSION['courriercsa_modifie'])): ?>
                        <div class="alert alert-success mt-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-hashtag me-3"></i>
                                <div>
                                    <strong>Numéro modifié :</strong>
                                    <div class="fw-bold mt-1"><?= htmlspecialchars($_SESSION['courriercsa_modifie']) ?></div>
                                </div>
                            </div>
                        </div>
                        <?php unset($_SESSION['courriercsa_modifie']); ?>
                    <?php endif; ?>
                    <div class="mt-4 d-flex justify-content-center gap-3">
                        <?php if (!empty($courrier['id'])): ?>
                            <a href="modifier_courriercsa.php?id=<?= $courrier['id'] ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-edit me-1"></i>Modifier à nouveau
                            </a>
                        <?php endif; ?>
                        <a href="liste_courrierscsa.php" class="btn btn-primary">
                            <i class="fas fa-list me-1"></i>Liste des courriers CSA
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion de l'affichage du nom du fichier
            const fileInput = document.getElementById('pdf');
            const fileText = document.getElementById('file-text');
            const fileInfo = document.getElementById('file-info');
            
            fileInput.addEventListener('change', function(e) {
                if (this.files.length > 0) {
                    const file = this.files[0];
                    fileText.textContent = file.name;
                    fileInfo.textContent = `Taille: ${formatFileSize(file.size)}`;
                    
                    // Vérification du type de fichier
                    if (!file.name.toLowerCase().endsWith('.pdf')) {
                        alert('Veuillez sélectionner un fichier PDF uniquement.');
                        this.value = '';
                        fileText.textContent = 'Glissez-déposez ou cliquez pour changer le fichier';
                        fileInfo.textContent = 'PDF uniquement (max 5MB)';
                    }
                    
                    // Vérification de la taille
                    if (file.size > 5 * 1024 * 1024) { // 5MB
                        alert('Le fichier est trop volumineux. Taille maximum: 5MB.');
                        this.value = '';
                        fileText.textContent = 'Glissez-déposez ou cliquez pour changer le fichier';
                        fileInfo.textContent = 'PDF uniquement (max 5MB)';
                    }
                }
            });

            // Formatage de la taille du fichier
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Gestion de la confirmation
            document.getElementById('confirmSave').addEventListener('click', function() {
                // Valider le formulaire avant soumission
                const form = document.getElementById('courrierForm');
                if (form.checkValidity()) {
                    form.submit();
                } else {
                    // Afficher les erreurs de validation
                    form.reportValidity();
                    const modal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
                    modal.hide();
                }
            });

            // Mise à jour de la prévisualisation
            function updateNumeroPreview() {
                const nature = document.getElementById('nature').value;
                const type = document.getElementById('type').value;
                const numero = document.getElementById('numero_courrier').value;
                
                let previewText = numero;
                if (nature && type) {
                    previewText += ` (${nature === 'arrive' ? 'Arrivée' : 'Départ'} ${type === 'interne' ? 'Interne' : 'Externe'})`;
                }
                
                document.getElementById('numeroPreview').textContent = previewText;
            }

            // Écouter les changements pour mettre à jour la prévisualisation
            document.getElementById('nature').addEventListener('change', updateNumeroPreview);
            document.getElementById('type').addEventListener('change', updateNumeroPreview);
            document.getElementById('numero_courrier').addEventListener('input', updateNumeroPreview);

            // Initialiser la prévisualisation
            updateNumeroPreview();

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
                    bsAlert.close();
                }, 5000);
            });

            // Gestion de la suppression du fichier
            const removeFileBtn = document.getElementById('removeFile');
            if (removeFileBtn) {
                removeFileBtn.addEventListener('click', function() {
                    if (confirm('Voulez-vous vraiment supprimer le fichier PDF actuel ?')) {
                        // Créer un champ caché pour indiquer la suppression
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'remove_pdf';
                        input.value = '1';
                        document.getElementById('courrierForm').appendChild(input);
                        
                        // Masquer l'affichage du fichier actuel
                        const currentFileDiv = this.closest('div');
                        if (currentFileDiv) {
                            currentFileDiv.style.display = 'none';
                        }
                        
                        // Mettre à jour le message
                        if (fileText) {
                            fileText.textContent = 'Aucun fichier sélectionné';
                        }
                        if (fileInfo) {
                            fileInfo.textContent = 'PDF uniquement (max 5MB)';
                        }
                    }
                });
            }

            // Drag and drop pour le fichier
            const fileLabel = document.getElementById('file-label');
            if (fileLabel) {
                fileLabel.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.style.backgroundColor = 'rgba(52, 152, 219, 0.15)';
                    this.style.borderColor = '#2980b9';
                });
                
                fileLabel.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    this.style.backgroundColor = 'rgba(52, 152, 219, 0.05)';
                    this.style.borderColor = '#3498db';
                });
                
                fileLabel.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.style.backgroundColor = 'rgba(52, 152, 219, 0.05)';
                    this.style.borderColor = '#3498db';
                    
                    if (e.dataTransfer.files.length) {
                        fileInput.files = e.dataTransfer.files;
                        fileInput.dispatchEvent(new Event('change'));
                    }
                });
            }
        });
    </script>
</body>
</html>