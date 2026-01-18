<?php
session_start();

// Génération du token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Vérification de l'ID utilisateur
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['error'] = "ID utilisateur invalide";
    header('Location: users.php');
    exit();
}

// Initialisation des variables
$user = null;
$errors = [];

// Récupération de l'utilisateur
try {
    $userResult = getUserById($id);
    
    if (!$userResult || $userResult->num_rows === 0) {
        $_SESSION['error'] = "Erreur : Utilisateur introuvable avec cet ID";
        header('Location: users.php');
        exit();
    }
    
    $user = $userResult->fetch_assoc();
} catch (Exception $e) {
    $_SESSION['error'] = "Erreur lors de la récupération de l'utilisateur";
    error_log("Erreur getUserById: " . $e->getMessage());
    header('Location: users.php');
    exit();
}

// Traitement du formulaire POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['form_errors'] = ["Erreur de sécurité CSRF - Token invalide"];
        $_SESSION['form_data'] = $_POST;
        header('Location: editUser.php?id=' . $id);
        exit();
    }
    
    // Vérifier la confirmation
    if (!isset($_POST['confirmed']) || $_POST['confirmed'] != '1') {
        $_SESSION['form_errors'] = ["Veuillez confirmer la modification"];
        $_SESSION['form_data'] = $_POST;
        header('Location: editUser.php?id=' . $id);
        exit();
    }
    
    // Récupération et validation des données
    $data = [
        'nom' => trim($_POST['Nom'] ?? ''),
        'prenom' => trim($_POST['Prenom'] ?? ''),
        'username' => trim($_POST['Username'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'tel' => trim($_POST['Tel'] ?? ''),
        'fonction' => trim($_POST['Fonction'] ?? ''),
        'matricule' => trim($_POST['Matricule'] ?? ''),
        'actif' => isset($_POST['Actif']) ? 1 : 0,
        'password' => !empty($_POST['password']) ? $_POST['password'] : null
    ];
    
    // Validation des champs obligatoires
    if (empty($data['nom'])) $errors[] = "Le champ Nom est obligatoire";
    if (empty($data['prenom'])) $errors[] = "Le champ Prénom est obligatoire";
    if (empty($data['username'])) $errors[] = "Le champ Nom d'utilisateur est obligatoire";
    if (empty($data['fonction'])) $errors[] = "Le champ Fonction est obligatoire";
    
    // Validation email
    if (empty($data['email'])) {
        $errors[] = "L'email est obligatoire";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format d'email invalide";
    }
    
    // Validation téléphone
    if (!empty($data['tel'])) {
        $cleanTel = preg_replace('/[^0-9+]/', '', $data['tel']);
        if (strlen($cleanTel) < 8) {
            $errors[] = "Le numéro de téléphone doit contenir au moins 8 chiffres";
        }
        $data['tel'] = $cleanTel;
    }
    
    // Validation du mot de passe (si fourni)
    if (!empty($data['password']) && strlen($data['password']) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères";
    }
    
    // Si pas d'erreurs de validation, vérifier les doublons
    if (empty($errors)) {
        try {
            // Vérification des doublons
            $checkStmt = $connexion->prepare("
                SELECT 
                    (SELECT COUNT(*) FROM users WHERE Username = ? AND id != ?) as username_count,
                    (SELECT COUNT(*) FROM users WHERE email = ? AND id != ?) as email_count
            ");
            
            // Ajouter la vérification du matricule si besoin
            if (!empty($data['matricule'])) {
                $checkStmt = $connexion->prepare("
                    SELECT 
                        (SELECT COUNT(*) FROM users WHERE Username = ? AND id != ?) as username_count,
                        (SELECT COUNT(*) FROM users WHERE email = ? AND id != ?) as email_count,
                        (SELECT COUNT(*) FROM users WHERE Matricule = ? AND id != ?) as matricule_count
                ");
                $checkStmt->bind_param("sisisi", 
                    $data['username'], $id,
                    $data['email'], $id,
                    $data['matricule'], $id
                );
            } else {
                $checkStmt->bind_param("sisi", 
                    $data['username'], $id,
                    $data['email'], $id
                );
            }
            
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();
            $checkStmt->close();
            
            // Vérifier les doublons
            if ($result['username_count'] > 0) $errors[] = "Ce nom d'utilisateur est déjà utilisé";
            if ($result['email_count'] > 0) $errors[] = "Cette adresse email est déjà utilisée";
            if (isset($result['matricule_count']) && $result['matricule_count'] > 0) {
                $errors[] = "Ce matricule est déjà attribué";
            }
            
        } catch (Exception $e) {
            $errors[] = "Erreur lors de la vérification des doublons";
            error_log("Erreur vérification doublons: " . $e->getMessage());
        }
    }
    
    // Si toujours pas d'erreurs, procéder à la modification
    if (empty($errors)) {
        try {
            // Préparer les données pour la fonction modifierUtilisateur
            $success = modifierUtilisateur(
                $id,
                $data['nom'],
                $data['prenom'],
                $data['username'],
                $data['email'],
                $data['tel'],
                $data['fonction'],
                $data['matricule'],
                $data['actif'],
                $data['password']
            );
            
            if ($success) {
                // Succès - créer le message de confirmation
                $_SESSION['swal'] = [
                    'title' => 'Succès',
                    'text' => "L'utilisateur a été modifié avec succès",
                    'icon' => 'success',
                    'timer' => 3000,
                    'redirect' => 'editUser.php?id=' . $id
                ];
                
                // Regénérer le token CSRF après succès
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                
                header('Location: editUser.php?id=' . $id);
                exit();
            } else {
                $errors[] = "Erreur lors de la modification de l'utilisateur";
            }
            
        } catch (Exception $e) {
            $errors[] = "Erreur technique : " . $e->getMessage();
            error_log("Erreur modifierUtilisateur: " . $e->getMessage());
        }
    }
    
    // Si erreurs, stocker en session et rediriger
    if (!empty($errors)) {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header('Location: editUser.php?id=' . $id);
        exit();
    }
}

// Fonction pour récupérer un utilisateur par ID
function getUserById($id) {
    global $connexion;
    
    try {
        $stmt = $connexion->prepare("SELECT * FROM users WHERE id = ?");
        if (!$stmt) {
            throw new Exception("Erreur de préparation de la requête: " . $connexion->error);
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        return $result;
        
    } catch (Exception $e) {
        error_log("Erreur dans getUserById: " . $e->getMessage());
        return false;
    }
}

// Fonction pour modifier un utilisateur (à adapter selon votre structure)
function modifierUtilisateur($id, $nom, $prenom, $username, $email, $tel, $fonction, $matricule, $actif, $password = null) {
    global $connexion;
    
    try {
        if ($password) {
            // Si mot de passe fourni, le hasher et mettre à jour
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $connexion->prepare("
                UPDATE users SET 
                    Nom = ?, 
                    Prenom = ?, 
                    Username = ?, 
                    email = ?, 
                    Tel = ?, 
                    Fonction = ?, 
                    Matricule = ?, 
                    Actif = ?, 
                    Password = ?,
                    updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->bind_param("sssssssisi", $nom, $prenom, $username, $email, $tel, $fonction, $matricule, $actif, $hashedPassword, $id);
        } else {
            // Sans mot de passe
            $stmt = $connexion->prepare("
                UPDATE users SET 
                    Nom = ?, 
                    Prenom = ?, 
                    Username = ?, 
                    email = ?, 
                    Tel = ?, 
                    Fonction = ?, 
                    Matricule = ?, 
                    Actif = ?,
                    updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->bind_param("sssssssii", $nom, $prenom, $username, $email, $tel, $fonction, $matricule, $actif, $id);
        }
        
        $success = $stmt->execute();
        $stmt->close();
        
        return $success;
        
    } catch (Exception $e) {
        error_log("Erreur dans modifierUtilisateur: " . $e->getMessage());
        return false;
    }
}
?>