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

require_once '../../traitement/suivi_courriercsa_fonctions.php';

// Initialisation de la connexion
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    die("Erreur de connexion à la base de données: " . $mysqli->connect_error);
}

// Récupérer l'ID du courrier depuis l'URL
$courrier_id = filter_input(INPUT_GET, 'courrier_id', FILTER_VALIDATE_INT);

// Si un ID de courrier est fourni, récupérer ses informations
$courrier_info = [];
if ($courrier_id) {
    $query = "SELECT id_courriercsa, Numero_Courrier, date, Objet, Expediteur FROM courriercsa WHERE id_courriercsa = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $courrier_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $courrier_info = $result->fetch_assoc();
}

// Initialisation des variables
$errors = [];
$data = [
    'id_courriercsa' => $courrier_id ?? '',
    'destinataire' => '',
    'statut_1' => [],
    'statut_2' => [],
    'statut_3' => [],
    'autre_statut_1' => '',
    'autre_statut_2' => '',
    'autre_statut_3' => ''
];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors['general'] = "Token de sécurité invalide.";
    } else {
        // Récupération et nettoyage des données
        $data = [
            'id_courriercsa' => filter_input(INPUT_POST, 'id_courriercsa', FILTER_SANITIZE_NUMBER_INT),
            'destinataire' => trim(filter_input(INPUT_POST, 'destinataire', FILTER_SANITIZE_STRING)),
            'statut_1' => isset($_POST['statut_1']) ? explode(',', $_POST['statut_1']) : [],
            'statut_2' => isset($_POST['statut_2']) ? explode(',', $_POST['statut_2']) : [],
            'statut_3' => isset($_POST['statut_3']) ? explode(',', $_POST['statut_3']) : [],
            'autre_statut_1' => trim(filter_input(INPUT_POST, 'autre_statut_1', FILTER_SANITIZE_STRING)),
            'autre_statut_2' => trim(filter_input(INPUT_POST, 'autre_statut_2', FILTER_SANITIZE_STRING)),
            'autre_statut_3' => trim(filter_input(INPUT_POST, 'autre_statut_3', FILTER_SANITIZE_STRING))
        ];

        // Nettoyer les tableaux de statuts
        $data['statut_1'] = array_filter(array_map('trim', $data['statut_1']));
        $data['statut_2'] = array_filter(array_map('trim', $data['statut_2']));
        $data['statut_3'] = array_filter(array_map('trim', $data['statut_3']));

        // Ajouter le statut personnalisé s'il est renseigné
        if (!empty($data['autre_statut_1'])) {
            $data['statut_1'][] = $data['autre_statut_1'];
        }
        if (!empty($data['autre_statut_2'])) {
            $data['statut_2'][] = $data['autre_statut_2'];
        }
        if (!empty($data['autre_statut_3'])) {
            $data['statut_3'][] = $data['autre_statut_3'];
        }

        // Préparer les données pour la base de données
        $dataForDb = [
            'id_courriercsa' => $data['id_courriercsa'],
            'destinataire' => $data['destinataire'],
            'statut_1' => !empty($data['statut_1']) ? implode(', ', $data['statut_1']) : '',
            'statut_2' => !empty($data['statut_2']) ? implode(', ', $data['statut_2']) : '',
            'statut_3' => !empty($data['statut_3']) ? implode(', ', $data['statut_3']) : ''
        ];

        // Validation des données
        if (empty($dataForDb['id_courriercsa'])) {
            $errors['id_courriercsa'] = "Veuillez sélectionner un courrier";
        }

        if (empty($dataForDb['destinataire'])) {
            $errors['destinataire'] = "Le destinataire est obligatoire";
        } elseif (strlen($dataForDb['destinataire']) > 100) {
            $errors['destinataire'] = "Le destinataire ne doit pas dépasser 100 caractères";
        }

        // Si pas d'erreurs, enregistrement
        if (empty($errors)) {
            $result = ajouterSuivi($mysqli, $dataForDb);
            
            if ($result['success']) {
                $_SESSION['message'] = "Le suivi a été ajouté avec succès.";
                $_SESSION['message_type'] = 'success';
                header('Location: ajouter_suivi_courriercsa.php?success=1');
                exit();
            } else {
                $errors['general'] = $result['error'] ?? "Une erreur est survenue lors de l'ajout";
            }
        }
    }
}

// Récupérer les statuts possibles
$statuts = getStatutsPossibles();

// Récupérer les courriers pour la liste déroulante
$courriers_list = $courrier_id ? [] : getCourriersForSelect($mysqli);

// Fermer la connexion
$mysqli->close();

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
    <title>COUD: NOUVEAU SUIVI CSA</title>
    <link rel="shortcut icon" href="/courrier_coud/assets/images/log.gif" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/form_courrier.css">
    
    <style>
        .statut-selection {
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
            min-height: 80px;
        }
        .statut-tag {
            display: inline-block;
            background-color: #0d6efd;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            margin-right: 5px;
            margin-bottom: 5px;
            font-size: 0.85em;
        }
        .statut-container {
            max-height: 200px;
            overflow-y: auto;
            padding: 10px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .statut-container .form-check {
            padding: 8px 10px;
            margin: 2px 0;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.2s;
        }
        .statut-container .form-check:hover {
            background-color: #e9ecef;
        }
        .info-courrier {
            background-color: #f8f9fa;
            border-left: 4px solid #0d6efd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .statut-col {
            margin-bottom: 20px;
        }
        .autre-statut-input {
            margin-top: 10px;
        }
        .modal-custom .modal-content {
            border-radius: 10px;
            border: none;
        }
    </style>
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
                    <h1 class="mb-2"><i class="fas fa-plus-circle me-2"></i>Nouveau Suivi CSA</h1>
                    <div class="welcome-text">Ajouter un nouveau suivi de courrier - Service CSA</div>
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
                <h3><i class="fas fa-clipboard-list me-2"></i>Nouveau Suivi de Courrier CSA</h3>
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

                <!-- Afficher les infos du courrier si ID fourni -->
                <?php if ($courrier_id && !empty($courrier_info)): ?>
                <div class="info-courrier mb-4">
                    <h5><i class="fas fa-envelope me-2"></i>Informations du courrier</h5>
                    <div class="row mt-3">
                        <div class="col-md-3">
                            <p><strong>N° Courrier:</strong><br>
                            <span class="fw-bold text-primary"><?= htmlspecialchars($courrier_info['Numero_Courrier']) ?></span></p>
                        </div>
                        <div class="col-md-3">
                            <p><strong>Date:</strong><br>
                            <?= date('d/m/Y', strtotime($courrier_info['date'])) ?></p>
                        </div>
                        <div class="col-md-3">
                            <p><strong>Objet:</strong><br>
                            <?= htmlspecialchars($courrier_info['Objet']) ?></p>
                        </div>
                        <div class="col-md-3">
                            <p><strong>Expéditeur:</strong><br>
                            <?= htmlspecialchars($courrier_info['Expediteur']) ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <form id="suiviForm" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    
                    <div class="row g-3">
                        <!-- Champ Courrier (caché si déjà fourni) -->
                        <?php if ($courrier_id): ?>
                            <input type="hidden" name="id_courriercsa" value="<?= $courrier_id ?>">
                        <?php else: ?>
                            <div class="col-md-12">
                                <label for="id_courriercsa" class="form-label required-field">
                                    <i class="fas fa-envelope me-1"></i>Courrier à suivre
                                </label>
                                <select class="form-select <?= !empty($errors['id_courriercsa']) ? 'is-invalid' : '' ?>" 
                                        id="id_courriercsa" name="id_courriercsa" required>
                                    <option value="">Sélectionner un courrier...</option>
                                    <?php foreach ($courriers_list as $courrier): 
                                        $safeId = htmlspecialchars($courrier['id_courriercsa'], ENT_QUOTES, 'UTF-8');
                                        $safeText = htmlspecialchars($courrier['Numero_Courrier'] . ' - ' . $courrier['Objet'], ENT_QUOTES, 'UTF-8');
                                    ?>
                                        <option value="<?= $safeId ?>" 
                                            <?= $data['id_courriercsa'] == $courrier['id_courriercsa'] ? 'selected' : '' ?>>
                                            <?= $safeText ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (!empty($errors['id_courriercsa'])): ?>
                                    <div class="invalid-feedback"><?= htmlspecialchars($errors['id_courriercsa']) ?></div>
                                <?php else: ?>
                                    <div class="invalid-feedback">
                                        Veuillez sélectionner un courrier.
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Champ Destinataire -->
                        <div class="col-md-12">
                            <label for="destinataire" class="form-label required-field">
                                <i class="fas fa-user-tag me-1"></i>Destinataire
                            </label>
                            <input type="text" class="form-control <?= !empty($errors['destinataire']) ? 'is-invalid' : '' ?>" 
                                   id="destinataire" name="destinataire" 
                                   value="<?= htmlspecialchars($data['destinataire']) ?>" 
                                   placeholder="Nom du destinataire" required maxlength="100">
                            <?php if (!empty($errors['destinataire'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['destinataire']) ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">
                                    Veuillez saisir un destinataire (max 100 caractères).
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Section Statuts -->
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Statuts de suivi</h5>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#statutModal">
                                    <i class="fas fa-edit me-2"></i>Gérer les statuts
                                </button>
                            </div>
                            
                            <!-- Affichage des statuts sélectionnés -->
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">Statut Niveau 1</label>
                                    <div class="statut-selection" id="statut1-selection">
                                        <?php foreach ((array)$data['statut_1'] as $statut): 
                                            $safeStatut = htmlspecialchars($statut, ENT_QUOTES, 'UTF-8');
                                        ?>
                                            <span class="statut-tag"><?= $safeStatut ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <input type="hidden" id="statut_1" name="statut_1" value="<?= implode(',', (array)$data['statut_1']) ?>">
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label">Statut Niveau 2</label>
                                    <div class="statut-selection" id="statut2-selection">
                                        <?php foreach ((array)$data['statut_2'] as $statut): 
                                            $safeStatut = htmlspecialchars($statut, ENT_QUOTES, 'UTF-8');
                                        ?>
                                            <span class="statut-tag"><?= $safeStatut ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <input type="hidden" id="statut_2" name="statut_2" value="<?= implode(',', (array)$data['statut_2']) ?>">
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label">Statut Niveau 3</label>
                                    <div class="statut-selection" id="statut3-selection">
                                        <?php foreach ((array)$data['statut_3'] as $statut): 
                                            $safeStatut = htmlspecialchars($statut, ENT_QUOTES, 'UTF-8');
                                        ?>
                                            <span class="statut-tag"><?= $safeStatut ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <input type="hidden" id="statut_3" name="statut_3" value="<?= implode(',', (array)$data['statut_3']) ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="col-12 mt-4">
                            <div class="d-flex justify-content-end gap-3">
                                <a href="liste_suivi_courrierscsa.php" class="btn btn-cancel">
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

    <!-- Modal pour le choix des statuts -->
    <div class="modal fade modal-custom" id="statutModal" tabindex="-1" aria-labelledby="statutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-tasks me-2"></i>Sélection des statuts
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Colonne Statut 1 -->
                        <div class="col-md-4 statut-col">
                            <label class="form-label fw-bold">Statut Niveau 1</label>
                            <div class="statut-container">
                                <?php foreach ($statuts as $value => $label): 
                                    $safeValue = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                                    $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
                                ?>
                                    <div class="form-check">
                                        <input class="form-check-input statut-checkbox" type="checkbox" 
                                               id="modal_statut1_<?= $safeValue ?>" 
                                               value="<?= $safeValue ?>"
                                               <?= in_array($value, (array)$data['statut_1']) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="modal_statut1_<?= $safeValue ?>">
                                            <?= $safeLabel ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="autre-statut-input">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="modal_autre_statut_1" 
                                           placeholder="Autre statut..." value="<?= htmlspecialchars($data['autre_statut_1']) ?>">
                                    <button class="btn btn-outline-primary" type="button" onclick="ajouterAutreStatut(1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Colonne Statut 2 -->
                        <div class="col-md-4 statut-col">
                            <label class="form-label fw-bold">Statut Niveau 2</label>
                            <div class="statut-container">
                                <?php foreach ($statuts as $value => $label): 
                                    $safeValue = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                                    $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
                                ?>
                                    <div class="form-check">
                                        <input class="form-check-input statut-checkbox" type="checkbox" 
                                               id="modal_statut2_<?= $safeValue ?>" 
                                               value="<?= $safeValue ?>"
                                               <?= in_array($value, (array)$data['statut_2']) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="modal_statut2_<?= $safeValue ?>">
                                            <?= $safeLabel ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="autre-statut-input">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="modal_autre_statut_2" 
                                           placeholder="Autre statut..." value="<?= htmlspecialchars($data['autre_statut_2']) ?>">
                                    <button class="btn btn-outline-primary" type="button" onclick="ajouterAutreStatut(2)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Colonne Statut 3 -->
                        <div class="col-md-4 statut-col">
                            <label class="form-label fw-bold">Statut Niveau 3</label>
                            <div class="statut-container">
                                <?php foreach ($statuts as $value => $label): 
                                    $safeValue = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                                    $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
                                ?>
                                    <div class="form-check">
                                        <input class="form-check-input statut-checkbox" type="checkbox" 
                                               id="modal_statut3_<?= $safeValue ?>" 
                                               value="<?= $safeValue ?>"
                                               <?= in_array($value, (array)$data['statut_3']) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="modal_statut3_<?= $safeValue ?>">
                                            <?= $safeLabel ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="autre-statut-input">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="modal_autre_statut_3" 
                                           placeholder="Autre statut..." value="<?= htmlspecialchars($data['autre_statut_3']) ?>">
                                    <button class="btn btn-outline-primary" type="button" onclick="ajouterAutreStatut(3)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Fermer
                    </button>
                    <button type="button" class="btn btn-primary" onclick="validerSelectionStatuts()">
                        <i class="fas fa-check me-1"></i>Valider
                    </button>
                </div>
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
                    <p>Voulez-vous vraiment enregistrer ce suivi de courrier ?</p>
                    <div class="alert alert-info mt-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fs-4"></i>
                            <div>
                                <strong>Courrier :</strong> 
                                <div id="courrierPreview" class="fw-bold mt-1"><?= $courrier_id ? htmlspecialchars($courrier_info['Numero_Courrier']) : '(non sélectionné)' ?></div>
                                <strong>Destinataire :</strong>
                                <div id="destinatairePreview" class="fw-bold mt-1"></div>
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
                    <h3 class="text-success mb-3">Suivi enregistré !</h3>
                    <p>Le suivi de courrier a été enregistré avec succès dans le système.</p>
                    <div class="mt-4 d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-plus me-1"></i>Nouveau
                        </button>
                        <a href="liste_suivi_courrierscsa.php" class="btn btn-primary">
                            <i class="fas fa-list me-1"></i>Liste des suivis
                        </a>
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
            // Gestion de la confirmation
            document.getElementById('confirmSave').addEventListener('click', function() {
                const form = document.getElementById('suiviForm');
                
                // Validation côté client
                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
                    modal.hide();
                    return;
                }
                
                // Soumettre le formulaire
                form.submit();
            });

            // Mise à jour de la prévisualisation
            function updatePreview() {
                const destinataireInput = document.getElementById('destinataire');
                const courrierSelect = document.getElementById('id_courriercsa');
                
                // Destinataire
                document.getElementById('destinatairePreview').textContent = 
                    destinataireInput.value ? destinataireInput.value : '(non spécifié)';
                
                // Courrier (si pas déjà sélectionné via URL)
                <?php if (!$courrier_id): ?>
                    if (courrierSelect && courrierSelect.value) {
                        const selectedOption = courrierSelect.options[courrierSelect.selectedIndex];
                        document.getElementById('courrierPreview').textContent = selectedOption.text;
                    } else {
                        document.getElementById('courrierPreview').textContent = '(non sélectionné)';
                    }
                <?php endif; ?>
            }

            // Écouter les changements pour la prévisualisation
            document.getElementById('destinataire').addEventListener('input', updatePreview);
            <?php if (!$courrier_id): ?>
                document.getElementById('id_courriercsa').addEventListener('change', updatePreview);
            <?php endif; ?>

            // Initialiser la prévisualisation
            updatePreview();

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

            // Validation en temps réel
            const form = document.getElementById('suiviForm');
            form.addEventListener('input', function(e) {
                if (e.target.classList.contains('form-control') || 
                    e.target.classList.contains('form-select')) {
                    e.target.classList.remove('is-invalid');
                }
            });
        });

        // Fonction pour ajouter un statut personnalisé
        function ajouterAutreStatut(numero) {
            const input = document.getElementById(`modal_autre_statut_${numero}`);
            const valeur = input.value.trim();
            
            if (valeur) {
                const container = document.querySelector(`#statutModal .col-md-4:nth-child(${numero}) .statut-container`);
                
                // Vérifier si la valeur existe déjà
                const existingCheckbox = container.querySelector(`input[value="${valeur}"]`);
                if (!existingCheckbox) {
                    // Créer un nouvel élément checkbox
                    const id = `modal_statut${numero}_custom_${Date.now()}`;
                    const div = document.createElement('div');
                    div.className = 'form-check';
                    div.innerHTML = `
                        <input class="form-check-input statut-checkbox" type="checkbox" 
                               id="${id}" value="${valeur}" checked>
                        <label class="form-check-label" for="${id}">
                            ${valeur}
                        </label>
                    `;
                    
                    container.appendChild(div);
                }
                input.value = '';
            }
        }

        // Fonction pour valider la sélection et mettre à jour le formulaire principal
        function validerSelectionStatuts() {
            // Pour chaque colonne de statut
            for (let i = 1; i <= 3; i++) {
                const container = document.querySelector(`#statutModal .col-md-4:nth-child(${i})`);
                const checkboxes = container.querySelectorAll('.statut-checkbox:checked');
                const valeurs = Array.from(checkboxes).map(cb => cb.value);
                
                // Mettre à jour le champ caché correspondant
                document.getElementById(`statut_${i}`).value = valeurs.join(',');
                
                // Mettre à jour l'affichage des statuts sélectionnés
                const selectionContainer = document.getElementById(`statut${i}-selection`);
                selectionContainer.innerHTML = '';
                
                valeurs.forEach(statut => {
                    const tag = document.createElement('span');
                    tag.className = 'statut-tag';
                    tag.textContent = statut;
                    selectionContainer.appendChild(tag);
                });
            }
            
            // Fermer le modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('statutModal'));
            modal.hide();
            
            // Afficher un message de confirmation
            showToast('Statuts mis à jour avec succès', 'success');
        }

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
    </script>
</body>
</html>