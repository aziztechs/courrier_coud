<?php
session_start();
if (empty($_SESSION['username'])) {
    header('Location: /courrier_coud/');
    exit();
}

require '../../traitement/fonction_user.php';
require '../../traitement/connect.php';
require '../../traitement/users/traitement_addUser.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COUD - Ajout Utilisateur</title>
    <link rel="icon" href="../../assets/img/log.gif" type="image/x-icon">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    
    <style>
        :root {
            --primary-color: #0056b3;
            --primary-light: #e3f2fd;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --border-radius: 10px;
            --box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .info-banner {
            background: linear-gradient(135deg, var(--primary-color) 0%, #007bff 100%);
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            box-shadow: var(--box-shadow);
            position: relative;
            overflow: hidden;
        }
        
        .info-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ffc107, #28a745, #17a2b8);
        }
        
        .user-info-section {
            text-align: center;
        }
        
        .user-info-section .lead {
            font-size: 1.1rem;
            margin-bottom: 0;
            font-weight: 500;
        }
        
        .user-info-section span {
            font-size: 0.9rem;
            opacity: 0.9;
            font-weight: normal;
        }
        
        .form-container {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2.5rem;
            margin-top: -30px;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(0,0,0,0.05);
            transition: var(--transition);
        }
        
        .form-container:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }
        
        .form-header {
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--primary-light);
            margin-bottom: 2rem;
        }
        
        .form-header h2 {
            color: var(--primary-color);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-header h2 i {
            background: var(--primary-light);
            padding: 0.8rem;
            border-radius: 50%;
            color: var(--primary-color);
        }
        
        .btn-back {
            border-radius: 50px;
            padding: 0.5rem 1.2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }
        
        .btn-back:hover {
            transform: translateX(-5px);
            background: var(--primary-light);
            color: var(--primary-color);
        }
        
        .form-section-title {
            color: var(--primary-color);
            border-bottom: 2px solid var(--primary-light);
            padding-bottom: 0.8rem;
            margin: 2rem 0 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-section-title i {
            width: 30px;
            height: 30px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .required-field::after {
            content: " *";
            color: var(--danger-color);
            font-weight: bold;
        }
        
        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: var(--transition);
            font-size: 0.95rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 86, 179, 0.1);
        }
        
        .form-control.is-invalid, .form-select.is-invalid {
            border-color: var(--danger-color);
        }
        
        .input-group .form-control {
            border-right: none;
        }
        
        .password-toggle {
            border: 2px solid #e9ecef;
            border-left: none;
            background: white;
            border-radius: 0 8px 8px 0;
            color: var(--secondary-color);
            transition: var(--transition);
        }
        
        .password-toggle:hover {
            color: var(--primary-color);
            background: var(--primary-light);
        }
        
        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .form-check-input:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 86, 179, 0.25);
        }
        
        .form-check-label {
            cursor: pointer;
            user-select: none;
        }
        
        .form-switch .form-check-input {
            width: 3em;
            height: 1.5em;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, #007bff 100%);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 86, 179, 0.3);
        }
        
        .btn-outline-secondary {
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-outline-secondary:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
        }
        
        .form-actions {
            background: linear-gradient(to right, transparent, var(--primary-light), transparent);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            margin-top: 3rem;
        }
        
        .alert {
            border: none;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border-left: 4px solid var(--danger-color);
        }
        
        .alert-danger ul {
            margin: 0.5rem 0 0 0;
            padding-left: 1.2rem;
        }
        
        .alert-danger li {
            margin-bottom: 0.3rem;
        }
        
        /* Animation pour les champs obligatoires */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        .required-field:focus-within {
            animation: pulse 2s infinite;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .form-container {
                padding: 1.5rem;
                margin-top: -20px;
            }
            
            .form-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 1rem;
            }
            
            .form-actions button {
                width: 100%;
            }
        }
        
        /* Animation de chargement */
        .spinner-container {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .spinner-container.active {
            display: flex;
        }
        
        .custom-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid var(--primary-light);
            border-top: 5px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>

<body>
    <!-- Spinner de chargement -->
    <div id="loadingSpinner" class="spinner-container">
        <div class="custom-spinner"></div>
    </div>
    
    <?php include '../../head.php'; ?>
    
    <div class="main-container">
        <div class="info-banner text-white d-flex justify-content-center align-items-center py-4 mb-5">
            <div class="user-info-section">
                <h4 class="mb-2"><i class="fas fa-user-cog me-2"></i>Espace Administration: Gestion des Utilisateurs</p></h4>
                <h1 class="small opacity-100 " style="font-size: large; color: #dc3545; margin-left: auto;">
                    <i class="fas fa-user me-1"></i>
                    <?= htmlspecialchars($_SESSION['Prenom'] . ' ' . $_SESSION['Nom']) ?> - 
                    <?= htmlspecialchars($_SESSION['Fonction']) ?>
                </h1>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">
                <div class="form-container">
                    <div class="form-header">
                        <h2><i class="fas fa-user-plus"></i>Nouvel Utilisateur</h2>
                        <a href="users.php" class="btn btn-back btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                    
                    <?php if (isset($_SESSION['form_errors'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                                <div>
                                    <h6 class="alert-heading mb-2">Veuillez corriger les erreurs suivantes :</h6>
                                    <ul class="mb-0">
                                        <?php foreach ($_SESSION['form_errors'] as $error): ?>
                                            <li><?= htmlspecialchars($error) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['form_errors']); ?>
                    <?php endif; ?>
                    
                    <form id="addUserForm" method="post" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                        <input type="hidden" name="confirmed" id="confirmed" value="0">

                        <!-- Section Informations personnelles -->
                        <h5 class="form-section-title"><i class="fas fa-id-card"></i>Informations personnelles</h5>
                        <div class="row g-4 mb-4">
                            <div class="col-md-6 col-lg-4">
                                <label for="Nom" class="form-label required-field">
                                    <i class="fas fa-user-tag"></i>Nom
                                </label>
                                <input type="text" name="Nom" id="Nom" class="form-control" 
                                    value="<?= htmlspecialchars($_SESSION['form_data']['Nom'] ?? '') ?>" 
                                    required placeholder="Entrez le nom">
                                <div class="invalid-feedback">
                                    Le nom est obligatoire.
                                </div>
                            </div>
                            
                            <div class="col-md-6 col-lg-4">
                                <label for="Prenom" class="form-label required-field">
                                    <i class="fas fa-user"></i>Prénom
                                </label>
                                <input type="text" name="Prenom" id="Prenom" class="form-control" 
                                    value="<?= htmlspecialchars($_SESSION['form_data']['Prenom'] ?? '') ?>"
                                    required placeholder="Entrez le prénom">
                                <div class="invalid-feedback">
                                    Le prénom est obligatoire.
                                </div>
                            </div>
                            
                            <div class="col-md-6 col-lg-4">
                                <label for="email" class="form-label required-field">
                                    <i class="fas fa-envelope"></i>Email
                                </label>
                                <input type="email" name="email" id="email" class="form-control" 
                                    value="<?= htmlspecialchars($_SESSION['form_data']['email'] ?? '') ?>"
                                    required placeholder="exemple@organisation.com">
                                <div class="invalid-feedback">
                                    Veuillez saisir un email valide.
                                </div>
                            </div>
                            
                            <div class="col-md-6 col-lg-4">
                                <label for="Tel" class="form-label required-field">
                                    <i class="fas fa-phone"></i>Téléphone
                                </label>
                                <input type="tel" name="Tel" id="Tel" class="form-control" 
                                    value="<?= htmlspecialchars($_SESSION['form_data']['Tel'] ?? '') ?>"
                                    required placeholder="XX XXX XX XX"
                                    pattern="[+0-9\s\-\(\)]{8,20}">
                                <div class="invalid-feedback">
                                    Format : XX XXX XX XX
                                </div>
                            </div>
                            
                            <div class="col-md-6 col-lg-4">
                                <label for="Matricule" class="form-label">
                                    <i class="fas fa-id-badge"></i>Matricule
                                </label>
                                <input type="text" name="Matricule" id="Matricule" class="form-control" 
                                    value="<?= htmlspecialchars($_SESSION['form_data']['Matricule'] ?? '') ?>"
                                    placeholder="Optionnel">
                            </div>
                        </div>

                        <!-- Section Compte -->
                        <h5 class="form-section-title"><i class="fas fa-user-lock"></i>Informations de compte</h5>
                        <div class="row g-4">
                            <div class="col-md-6 col-lg-4">
                                <label for="Username" class="form-label required-field">
                                    <i class="fas fa-user-circle"></i>Nom d'utilisateur
                                </label>
                                <input type="text" name="Username" id="Username" class="form-control" 
                                    value="<?= htmlspecialchars($_SESSION['form_data']['Username'] ?? '') ?>"
                                    required placeholder="Nom pour la connexion">
                                <div class="invalid-feedback">
                                    Le nom d'utilisateur est obligatoire.
                                </div>
                            </div>
                            
                            <div class="col-md-6 col-lg-4">
                                <label for="Password" class="form-label required-field">
                                    <i class="fas fa-key"></i>Mot de passe
                                </label>
                                <div class="input-group">
                                    <input type="password" name="Password" id="Password" class="form-control" required
                                        minlength="8" placeholder="Minimum 8 caractères">
                                    <button class="btn password-toggle" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted mt-1 d-block">
                                    <i class="fas fa-info-circle"></i> Doit contenir au moins 8 caractères
                                </small>
                                <div class="invalid-feedback">
                                    Le mot de passe doit contenir au moins 8 caractères.
                                </div>
                            </div>
                            
                            <div class="col-md-6 col-lg-4">
                                <label for="Fonction" class="form-label required-field">
                                    <i class="fas fa-briefcase"></i>Fonction
                                </label>
                                <select class="form-select" id="Fonction" name="Fonction" required>
                                    <option value="" disabled selected>-- Sélectionnez --</option>
                                    <option value="chef_courrier" <?= ($_SESSION['form_data']['Fonction'] ?? '') === 'chef_courrier' ? 'selected' : '' ?>>Chef de service</option>
                                    <option value="assistant_courrier" <?= ($_SESSION['form_data']['Fonction'] ?? '') === 'assistant_courrier' ? 'selected' : '' ?>>Assistant</option>
                                    <option value="secretaiat_csa" <?= ($_SESSION['form_data']['Fonction'] ?? '') === 'secretaiat_csa' ? 'selected' : '' ?>>Assistant CSA</option>
                                    <option value="secretariat_service_social" <?= ($_SESSION['form_data']['Fonction'] ?? '') === 'secretariat_service_social' ? 'selected' : '' ?>>Assistant SC</option>
                                    <option value="directeur" <?= ($_SESSION['form_data']['Fonction'] ?? '') === 'directeur' ? 'selected' : '' ?>>Directeur</option>
                                    <option value="superadmin" <?= ($_SESSION['form_data']['Fonction'] ?? '') === 'superadmin' ? 'selected' : '' ?>>Administrateur système</option>
                                </select>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner une fonction.
                                </div>
                            </div>
                            
                            <div class="col-md-6 col-lg-4 d-flex align-items-end">
                                <div class="form-check form-switch mt-3">
                                    <input class="form-check-input" type="checkbox" role="switch" 
                                           name="Actif" id="actifCheck" <?= isset($_SESSION['form_data']['Actif']) ? 'checked' : 'checked' ?>>
                                    <label class="form-check-label ms-2" for="actifCheck">
                                        <i class="fas fa-toggle-on me-1"></i> Compte actif
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Boutons -->
                        <div class="form-actions d-flex justify-content-end gap-3">
                            <a href="users.php" class="btn btn-back btn-outline-info">
                                <i class="fas fa-arrow-left"></i> Retour à la liste
                            </a>
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="fas fa-undo me-1"></i> Réinitialiser
                            </button>
                            <button type="button" id="submitBtn" class="btn btn-primary">
                                <i class="fas fa-user-plus me-1"></i> Créer l'utilisateur
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title">
                        <i class="fas fa-user-check me-2"></i>Confirmer la création
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-plus text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h6 class="text-center mb-3">Créer ce nouvel utilisateur ?</h6>
                    <div class="alert alert-info border-0 bg-light">
                        <div class="d-flex">
                            <i class="fas fa-info-circle text-primary mt-1 me-3"></i>
                            <div>
                                <small>
                                    Un email contenant les identifiants sera envoyé à l'adresse spécifiée.<br>
                                    Cette action ne peut pas être annulée.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Annuler
                    </button>
                    <button type="button" class="btn btn-primary" id="confirmSubmitBtn">
                        <i class="fas fa-check me-1"></i> Confirmer la création
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('addUserForm');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const confirmModal = new bootstrap.Modal('#confirmationModal');
        
        // Validation du formulaire
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
        
        // Toggle mot de passe
        const togglePassword = document.getElementById('togglePassword');
        togglePassword.addEventListener('click', function() {
            const input = document.getElementById('Password');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
                this.setAttribute('title', 'Cacher le mot de passe');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
                this.setAttribute('title', 'Afficher le mot de passe');
            }
        });
        
        // Confirmation avant soumission
        document.getElementById('submitBtn').addEventListener('click', function() {
            if (form.checkValidity()) {
                // Afficher un résumé
                const userData = {
                    nom: document.getElementById('Nom').value,
                    prenom: document.getElementById('Prenom').value,
                    email: document.getElementById('email').value,
                    fonction: document.getElementById('Fonction').options[document.getElementById('Fonction').selectedIndex].text
                };
                
                document.querySelector('#confirmationModal .modal-body h6').innerHTML = 
                    `Créer l'utilisateur <strong>${userData.prenom} ${userData.nom}</strong> ?`;
                
                confirmModal.show();
            } else {
                form.classList.add('was-validated');
                // Scroll vers le premier champ invalide
                const invalidField = form.querySelector(':invalid');
                if (invalidField) {
                    invalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    invalidField.focus();
                    // Animation sur le champ invalide
                    invalidField.classList.add('animate__animated', 'animate__shakeX');
                    setTimeout(() => {
                        invalidField.classList.remove('animate__animated', 'animate__shakeX');
                    }, 1000);
                }
            }
        });
        
        // Soumission AJAX
        document.getElementById('confirmSubmitBtn').addEventListener('click', function() {
            const btn = this;
            const originalText = btn.innerHTML;
            
            // Afficher le spinner et désactiver le bouton
            loadingSpinner.classList.add('active');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Création en cours...';
            btn.disabled = true;
            
            // Fermer le modal
            confirmModal.hide();
            
            // Marquer comme confirmé et soumettre
            setTimeout(() => {
                document.getElementById('confirmed').value = '1';
                form.submit();
            }, 500);
        });
        
        // Réinitialisation du formulaire
        form.querySelector('button[type="reset"]').addEventListener('click', function() {
            form.classList.remove('was-validated');
            // Réinitialiser le toggle du mot de passe
            const passwordInput = document.getElementById('Password');
            const toggleIcon = document.querySelector('#togglePassword i');
            passwordInput.type = 'password';
            toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
        });
        
        // Affichage des messages de session
        <?php if (isset($_SESSION['swal'])): ?>
            Swal.fire({
                title: '<?= addslashes($_SESSION['swal']['title']) ?>',
                html: '<?= addslashes($_SESSION['swal']['text']) ?>',
                icon: '<?= $_SESSION['swal']['icon'] ?>',
                timer: <?= $_SESSION['swal']['timer'] ?>,
                timerProgressBar: true,
                showConfirmButton: false,
                backdrop: true,
                allowOutsideClick: false,
                willClose: () => {
                    <?php if (isset($_SESSION['swal']['redirect'])): ?>
                        window.location.href = '<?= $_SESSION['swal']['redirect'] ?>';
                    <?php endif; ?>
                }
            });
            <?php unset($_SESSION['swal']); ?>
        <?php endif; ?>
        
        // Tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    </script>
    
    <!-- Ajouter animate.css pour les animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
</body>
</html>