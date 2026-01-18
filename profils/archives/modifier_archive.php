<?php
session_start();
if (empty($_SESSION['username'])) {
    header('Location: /courrier_coud/');
    exit();
}

require_once('../../traitement/fonction_archive.php');
require_once('../../traitement/fonction.php');
require_once('../../traitement/archive/traitement_modifier_archive.php');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COUD: MODIFIER ARCHIVE</title>
    <link rel="shortcut icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/form_courrier.css">
</head>

<body>
    <?php include('../../head.php'); ?>
    <!-- Header moderne -->
    <div class="dashboard-header">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-2"><i class="fas fa-edit me-2"></i>Modifier Archive</h1>
                    <div class="welcome-text">Modifier une archive existante - Bureau Archives</div>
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
                <h3><i class="fas fa-edit me-2"></i>Modifier Archive</h3>
                <p class="text-muted">ID : <strong>#<?= htmlspecialchars($id_archive) ?></strong></p>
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

                <form id="archiveForm" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id_archive" value="<?= $id_archive ?>">
                    
                    <div class="row g-3">
                        <!-- Type d'archivage -->
                        <div class="col-md-6">
                            <label for="type_archivage" class="form-label required-field">
                                <i class="fas fa-tag me-1"></i>Type d'archivage
                            </label>
                            <select class="form-select" id="type_archivage" name="type_archivage" required>
                                <option value="">Sélectionner...</option>
                                <?php foreach ($enumValues as $value): 
                                    $label = ucfirst(str_replace('_', ' ', $value));
                                ?>
                                    <option value="<?= htmlspecialchars($value) ?>" 
                                        <?= $archive['type_archivage'] === $value ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label) ?>
                                    </option>
                                <?php endforeach; ?>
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
                                    name="num_correspondance" value="<?= htmlspecialchars($archive['num_correspondance']) ?>" 
                                    list="correspondanceList" required
                                    placeholder="Ex: ARCH-2023-001">
                                <datalist id="correspondanceList">
                                    <?php foreach ($correspondances as $corresp): ?>
                                        <option value="<?= htmlspecialchars($corresp) ?>">
                                    <?php endforeach; ?>
                                </datalist>
                            </div>
                            <small class="text-muted">Format recommandé: XXX-AAAA-NNN</small>
                            <div class="invalid-feedback">
                                Veuillez saisir un numéro de correspondance valide.
                            </div>
                        </div>
                        
                        <!-- Commentaire -->
                        <div class="col-12">
                            <label for="commentaire" class="form-label">
                                <i class="fas fa-comment me-1"></i>Commentaire
                            </label>
                            <textarea class="form-control" id="commentaire" name="commentaire" 
                                    rows="4" placeholder="Description ou notes supplémentaires..."><?= htmlspecialchars($archive['commentaire']) ?></textarea>
                        </div>
                        
                        <!-- Fichier PDF -->
                        <div class="col-12">
                            <label for="pdf_archive" class="form-label">
                                <i class="fas fa-file-pdf me-1"></i>Document PDF
                            </label>
                            <div class="file-upload">
                                <label class="file-upload-label" id="file-label">
                                    <i class="fas fa-cloud-upload-alt me-2"></i>
                                    <span id="file-text">Glissez-déposez ou cliquez pour changer le fichier</span>
                                    <small class="text-muted mt-2" id="file-info">PDF uniquement (max 5MB)</small>
                                </label>
                                <input type="file" class="file-upload-input" id="pdf_archive" 
                                    name="pdf_archive" accept=".pdf">
                            </div>
                            <?php if (!empty($archive['pdf_archive'])): ?>
                                <div class="mt-2">
                                    <p class="mb-1">
                                        <i class="fas fa-file-pdf text-danger me-1"></i>
                                        Fichier actuel : 
                                        <a href="../../uploads/<?= htmlspecialchars($archive['pdf_archive']) ?>" 
                                           target="_blank" 
                                           class="text-decoration-none">
                                            <?= htmlspecialchars(basename($archive['pdf_archive'])) ?>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger ms-2" id="removeFile">
                                            <i class="fas fa-trash-alt"></i> Supprimer
                                        </button>
                                    </p>
                                    <small class="text-muted">Laissez vide pour conserver le fichier actuel</small>
                                    <input type="hidden" name="current_pdf" value="<?= htmlspecialchars($archive['pdf_archive']) ?>">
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
                                <a href="liste_archive.php" class="btn btn-cancel">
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
                    <p>Voulez-vous vraiment modifier cette archive ?</p>
                    <div class="alert alert-info mt-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fs-4"></i>
                            <div>
                                <strong>Numéro :</strong> 
                                <div id="numeroPreview" class="fw-bold mt-1"><?= htmlspecialchars($archive['num_correspondance']) ?></div>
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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion de l'affichage du nom du fichier
            const fileInput = document.getElementById('pdf_archive');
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

            // Gestion de la confirmation - SIMPLIFIÉE
            document.getElementById('confirmSave').addEventListener('click', function() {
                // Valider le formulaire avant soumission
                const form = document.getElementById('archiveForm');
                if (form.checkValidity()) {
                    // Soumettre le formulaire directement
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
                const type = document.getElementById('type_archivage').value;
                const numero = document.getElementById('num_correspondance').value;
                
                let previewText = numero;
                if (type) {
                    const typeLabel = document.querySelector(`#type_archivage option[value="${type}"]`).textContent;
                    previewText += ` (${typeLabel})`;
                }
                
                document.getElementById('numeroPreview').textContent = previewText;
            }

            // Écouter les changements pour mettre à jour la prévisualisation
            document.getElementById('type_archivage').addEventListener('change', updateNumeroPreview);
            document.getElementById('num_correspondance').addEventListener('input', updateNumeroPreview);

            // Initialiser la prévisualisation
            updateNumeroPreview();
            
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
                        document.getElementById('archiveForm').appendChild(input);
                        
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