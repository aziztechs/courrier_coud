<?php
// Configuration de la base de données (devrait être dans un fichier de configuration séparé)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_courrier');
define('DB_CHARSET', 'utf8mb4');

// Connexion à la base de données MySQL avec gestion d'erreur améliorée
function connexionBD() {
    $connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($connexion === false) {
        error_log("Erreur de connexion MySQL: " . mysqli_connect_error());
        throw new Exception("Impossible de se connecter à la base de données");
    }
    
    // Utilisation de utf8mb4 pour un meilleur support Unicode
    if (!mysqli_set_charset($connexion, DB_CHARSET)) {
        error_log("Erreur lors du chargement du jeu de caractères ".DB_CHARSET." : ".mysqli_error($connexion));
        throw new Exception("Erreur de configuration de la base de données");
    }
    
    return $connexion;
}

try {
    $connexion = connexionBD();
} catch (Exception $e) {
    // Ne pas afficher les détails d'erreur en production
    error_log($e->getMessage());
    die("Erreur critique: Impossible de se connecter à la base de données");
}

// Fonction pour hacher un mot de passe avec bcrypt
function hashPassword($password) {
    if (empty($password) || !is_string($password)) {
        throw new InvalidArgumentException("Le mot de passe doit être une chaîne non vide");
    }
    
    $options = [
        'cost' => 12, // Coût de hachage (12 est un bon équilibre entre sécurité et performance)
    ];
    
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT, $options);
    
    if ($hashedPassword === false) {
        throw new Exception("Erreur lors du hachage du mot de passe");
    }
    
    return $hashedPassword;
}

// Fonction pour vérifier si un mot de passe doit être rehaché (si les options ont changé)
function passwordNeedsRehash($hash) {
    return password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12]);
}

// Fonction de connexion sécurisée avec protection contre les attaques par force brute
function login($username, $password) {
    global $connexion;
    
    // Validation des entrées
    if (empty($username) || empty($password) || !is_string($username) || !is_string($password)) {
        return ['error' => 'Veuillez fournir un nom d\'utilisateur et un mot de passe valides'];
    }
    
    // Nettoyage des entrées
    $username = trim($username);
    
    try {
        $stmt = $connexion->prepare("SELECT * FROM `user` WHERE `Username` = ? LIMIT 1");
        if (!$stmt) {
            error_log("Erreur de préparation de requête: " . $connexion->error);
            return ['error' => 'Une erreur technique est survenue, veuillez réessayer plus tard'];
        }
        
        $stmt->bind_param("s", $username);
        if (!$stmt->execute()) {
            error_log("Erreur d'exécution de requête: " . $stmt->error);
            return ['error' => 'Une erreur technique est survenue, veuillez réessayer plus tard'];
        }
        
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            // Vérification du mot de passe avec password_verify
            if (password_verify($password, $row['Password'])) {
                
                // Vérifier si le mot de passe doit être rehaché (si les options ont changé)
                if (passwordNeedsRehash($row['Password'])) {
                    $newHash = hashPassword($password);
                    updatePasswordHash($username, $newHash);
                }
                
                // Journalisation de la connexion réussie
                logActivity($username, "Connexion réussie");
                return $row; // Retourne les données utilisateur si succès
            } else {
                // Mot de passe incorrect
                logActivity($username, "Tentative de connexion échouée (mot de passe incorrect)");
                usleep(rand(200000, 500000));
                return ['error' => 'Mot de passe incorrect'];
            }
        }
        
        // Utilisateur non trouvé
        logActivity($username, "Tentative de connexion échouée (utilisateur inexistant)");
        usleep(rand(200000, 500000)); // Délai aléatoire entre 200ms et 500ms
        
        return ['error' => 'Nom d\'utilisateur incorrect ou compte inexistant'];
    } catch (Exception $e) {
        error_log("Exception dans la fonction login: " . $e->getMessage());
        return ['error' => 'Une erreur inattendue est survenue, veuillez réessayer'];
    }
}

// Fonction pour mettre à jour le hachage du mot de passe
function updatePasswordHash($username, $newHash) {
    global $connexion;
    
    try {
        $stmt = $connexion->prepare("UPDATE `user` SET `Password` = ? WHERE `Username` = ?");
        if (!$stmt) {
            error_log("Erreur de préparation pour la mise à jour du mot de passe: " . $connexion->error);
            return false;
        }
        
        $stmt->bind_param("ss", $newHash, $username);
        
        if (!$stmt->execute()) {
            error_log("Erreur de mise à jour du mot de passe: " . $stmt->error);
            return false;
        }
        
        logActivity($username, "Mot de passe rehaché avec les nouvelles options de sécurité");
        return true;
    } catch (Exception $e) {
        error_log("Exception dans updatePasswordHash: " . $e->getMessage());
        return false;
    }
}

// Fonction pour créer un nouvel utilisateur avec mot de passe haché
function createUser($username, $password, $userData = []) {
    global $connexion;
    
    // Validation des entrées
    if (empty($username) || empty($password) || !is_string($username) || !is_string($password)) {
        return ['error' => 'Nom d\'utilisateur et mot de passe requis'];
    }
    
    $username = trim($username);
    
    // Vérifier si l'utilisateur existe déjà
    try {
        $stmt = $connexion->prepare("SELECT UserID FROM `user` WHERE `Username` = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            return ['error' => 'Ce nom d\'utilisateur existe déjà'];
        }
    } catch (Exception $e) {
        error_log("Erreur lors de la vérification de l'utilisateur: " . $e->getMessage());
        return ['error' => 'Erreur technique lors de la création du compte'];
    }
    
    // Hacher le mot de passe
    try {
        $hashedPassword = hashPassword($password);
    } catch (Exception $e) {
        error_log("Erreur de hachage: " . $e->getMessage());
        return ['error' => 'Erreur lors de la sécurisation du mot de passe'];
    }
    
    // Insérer le nouvel utilisateur
    try {
        $stmt = $connexion->prepare("INSERT INTO `user` (Username, Password, CreatedAt) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $username, $hashedPassword);
        
        if ($stmt->execute()) {
            logActivity($username, "Nouvel utilisateur créé");
            return ['success' => true, 'userID' => $stmt->insert_id];
        } else {
            error_log("Erreur d'insertion utilisateur: " . $stmt->error);
            return ['error' => 'Erreur lors de la création du compte'];
        }
    } catch (Exception $e) {
        error_log("Exception dans createUser: " . $e->getMessage());
        return ['error' => 'Erreur inattendue lors de la création du compte'];
    }
}

// Fonction pour journaliser les activités
function logActivity($username, $action) {
    global $connexion;
    
    if (!is_string($username)) {
        $username = 'system';
    }
    if (!is_string($action)) return false;
    
    try {
        $sql = "INSERT INTO activity_log (username, action, activity_date) VALUES (?, ?, NOW())";
        $stmt = $connexion->prepare($sql);
        
        if (!$stmt) {
            error_log("Erreur de préparation du log: " . $connexion->error);
            return false;
        }
        
        $stmt->bind_param("ss", $username, $action);
        
        if (!$stmt->execute()) {
            error_log("Erreur d'enregistrement du log: " . $stmt->error);
            return false;
        }
        
        return true;
    } catch (Exception $e) {
        error_log("Exception dans logActivity: " . $e->getMessage());
        return false;
    }
}

// Fonction pour vérifier les permissions de l'utilisateur
function checkPermission($requiredPermission) {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    
    if (empty($_SESSION['user_permissions'])) {
        return false;
    }
    
    return in_array($requiredPermission, $_SESSION['user_permissions'], true);
}

// Fonction pour sécuriser les sorties HTML
function escapeHtml($data) {
    if (is_array($data)) {
        return array_map('escapeHtml', $data);
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}