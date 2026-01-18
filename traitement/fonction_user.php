<?php
global $connexion;

/**
 * Récupère les utilisateurs de manière paginée, triés par ID décroissant
 * 
 * @param int $limit Nombre d'utilisateurs par page
 * @param int $offset Position de départ
 * @return array|false Tableau d'utilisateurs ou false en cas d'erreur
 */
function getAllUsersPaginated($limit, $offset) {
    global $connexion;
    
    // Validation des paramètres
    $limit = max(1, (int)$limit);  // Au moins 1
    $offset = max(0, (int)$offset); // Au moins 0
    
    try {
        $sql = "SELECT * FROM user ORDER BY id_user DESC LIMIT ? OFFSET ?";
        $stmt = mysqli_prepare($connexion, $sql);
        
        if (!$stmt) {
            error_log("Erreur de préparation de la requête: " . mysqli_error($connexion));
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
        
        if (!mysqli_stmt_execute($stmt)) {
            error_log("Erreur d'exécution de la requête: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return false;
        }
        
        $result = mysqli_stmt_get_result($stmt);
        $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
        
        mysqli_stmt_close($stmt);
        
        return $users;
    } catch (Exception $e) {
        error_log("Exception dans getAllUsersPaginated: " . $e->getMessage());
        return false;
    }
}

/**
 * Récupère le nombre total d'utilisateurs
 * @return int
 */
function getAllUsersCount() {
    global $connexion;
    
    try {
        $sql = "SELECT COUNT(*) as total FROM user";
        $stmt = mysqli_prepare($connexion, $sql);
        
        if (!$stmt) {
            error_log("Erreur de préparation: " . mysqli_error($connexion));
            return 0;
        }
        
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        
        mysqli_stmt_close($stmt);
        
        return (int)$row['total'];
    } catch (Exception $e) {
        error_log("Exception dans getAllUsersCount: " . $e->getMessage());
        return 0;
    }
}

/**
 * Récupère le nombre total d'utilisateurs correspondant à une recherche
 * @param string $search Terme de recherche
 * @return int
 */
function getSearchUsersCount($search) {
    global $connexion;
    
    try {
        $sql = "SELECT COUNT(*) as total FROM user 
                WHERE Nom LIKE ? 
                OR Prenom LIKE ?
                OR Username LIKE ?
                OR email LIKE ?";
        
        $stmt = mysqli_prepare($connexion, $sql);
        if (!$stmt) {
            error_log("Erreur de préparation: " . mysqli_error($connexion));
            return 0;
        }
        
        $searchTerm = "%" . trim($search) . "%";
        mysqli_stmt_bind_param($stmt, "ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        mysqli_stmt_execute($stmt);
        
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        
        mysqli_stmt_close($stmt);
        
        return (int)$row['total'];
    } catch (Exception $e) {
        error_log("Exception dans getSearchUsersCount: " . $e->getMessage());
        return 0;
    }
}

/**
 * Recherche des utilisateurs avec pagination
 */
function searchUsers($search, $limit, $offset) {
    global $connexion;
    
    try {
        $limit = max(1, (int)$limit);
        $offset = max(0, (int)$offset);
        $searchTerm = "%" . trim($search) . "%";
        
        $sql = "SELECT * FROM user 
                WHERE Nom LIKE ? 
                OR Prenom LIKE ?
                OR Username LIKE ?
                OR email LIKE ?
                ORDER BY id_user DESC 
                LIMIT ? OFFSET ?";
        
        $stmt = mysqli_prepare($connexion, $sql);
        if (!$stmt) {
            error_log("Erreur de préparation: " . mysqli_error($connexion));
            return [];
        }
        
        mysqli_stmt_bind_param($stmt, "ssssii", $searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit, $offset);
        mysqli_stmt_execute($stmt);
        
        $result = mysqli_stmt_get_result($stmt);
        $users = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
        
        mysqli_stmt_close($stmt);
        
        return $users;
    } catch (Exception $e) {
        error_log("Exception dans searchUsers: " . $e->getMessage());
        return [];
    }
}

/**
 * Fonction pour récupérer un utilisateur par son ID
 */
function getUserById($id) {
    global $connexion;
    
    try {
        $id = (int)$id;
        $sql = "SELECT * FROM user WHERE id_user = ?";
        $stmt = mysqli_prepare($connexion, $sql);
        
        if (!$stmt) {
            error_log("Erreur de préparation: " . mysqli_error($connexion));
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        
        mysqli_stmt_close($stmt);
        
        return $user;
    } catch (Exception $e) {
        error_log("Exception dans getUserById: " . $e->getMessage());
        return false;
    }
}

/**
 * Vérifie si un username ou email existe déjà (excluant un ID spécifique pour l'édition)
 */
function checkUserExists($username, $email, $excludeId = null) {
    global $connexion;
    
    try {
        $sql = "SELECT id_user FROM user WHERE (Username = ? OR email = ?)";
        $params = [$username, $email];
        $types = "ss";
        
        if ($excludeId !== null) {
            $sql .= " AND id_user != ?";
            $params[] = $excludeId;
            $types .= "i";
        }
        
        $sql .= " LIMIT 1";
        
        $stmt = mysqli_prepare($connexion, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
        
        return $exists;
    } catch (Exception $e) {
        error_log("Exception dans checkUserExists: " . $e->getMessage());
        return true; // Par sécurité, on considère que l'utilisateur existe
    }
}

/**
 * Ajoute un nouvel utilisateur dans la base de données
 */
function ajouterUtilisateur($nom, $prenom, $username, $password, $email, $tel, $fonction, $matricule, $actif) {
    global $connexion;
    
    // Validation des entrées
    if (empty($nom) || empty($prenom) || empty($username) || empty($password) || empty($email)) {
        throw new RuntimeException("Tous les champs obligatoires doivent être remplis");
    }
    
    // Validation de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException("L'adresse email n'est pas valide");
    }
    
    // Vérification de l'unicité
    if (checkUserExists($username, $email)) {
        throw new RuntimeException("Ce nom d'utilisateur ou email est déjà utilisé");
    }
    
    try {
        // Hashage sécurisé du mot de passe avec bcrypt
        $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        if ($passwordHash === false) {
            throw new RuntimeException("Erreur lors du hachage du mot de passe");
        }
        
        $sql = "INSERT INTO user (Nom, Prenom, Username, Password, email, Tel, Fonction, Matricule, Actif, CreatedAt) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = mysqli_prepare($connexion, $sql);
        if (!$stmt) {
            throw new RuntimeException("Erreur système lors de la création de l'utilisateur");
        }
        
        // Nettoyage des données
        $nom = trim($nom);
        $prenom = trim($prenom);
        $username = trim($username);
        $email = trim($email);
        $tel = trim($tel);
        $fonction = trim($fonction);
        $matricule = trim($matricule);
        $actif = (int)$actif;
        
        mysqli_stmt_bind_param($stmt, "ssssssssi", $nom, $prenom, $username, $passwordHash, $email, $tel, $fonction, $matricule, $actif);
        
        if (!mysqli_stmt_execute($stmt)) {
            // Gestion des erreurs d'unicité
            if (mysqli_stmt_errno($stmt) === 1062) {
                throw new RuntimeException("Ce nom d'utilisateur, email ou matricule est déjà utilisé");
            }
            throw new RuntimeException("Erreur lors de l'insertion dans la base de données");
        }
        
        $affected_rows = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        
        if ($affected_rows > 0) {
            logActivity($username, "Nouvel utilisateur créé");
            return true;
        }
        
        return false;
        
    } catch (mysqli_sql_exception $e) {
        error_log("Erreur SQL dans ajouterUtilisateur: " . $e->getMessage());
        
        if ($e->getCode() === 1062) {
            throw new RuntimeException("Une valeur existe déjà dans la base de données");
        }
        
        throw new RuntimeException("Erreur technique lors de la création de l'utilisateur");
    }
}

/**
 * Modifie un utilisateur existant
 */
function modifierUtilisateur($id, $nom, $prenom, $username, $email, $tel, $fonction, $matricule, $actif, $password = null) {
    global $connexion;
    
    try {
        // Validation des entrées
        if (empty($nom) || empty($prenom) || empty($username) || empty($email)) {
            throw new RuntimeException("Tous les champs obligatoires doivent être remplis");
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException("L'adresse email n'est pas valide");
        }
        
        // Vérification de l'unicité (en excluant l'utilisateur actuel)
        if (checkUserExists($username, $email, $id)) {
            throw new RuntimeException("Ce nom d'utilisateur ou email est déjà utilisé");
        }
        
        // Construction dynamique de la requête
        $query = "UPDATE user SET 
            Nom = ?, Prenom = ?, Username = ?, 
            email = ?, Tel = ?, Fonction = ?, 
            Matricule = ?, Actif = ?, UpdatedAt = NOW()";
        
        $params = [$nom, $prenom, $username, $email, $tel, $fonction, $matricule, $actif];
        $types = "sssssssi";
        
        if ($password !== null && !empty($password)) {
            $query .= ", Password = ?";
            $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $params[] = $passwordHash;
            $types .= "s";
        }
        
        $query .= " WHERE id_user = ?";
        $params[] = $id;
        $types .= "i";
        
        $stmt = mysqli_prepare($connexion, $query);
        if (!$stmt) {
            throw new RuntimeException("Erreur système lors de la mise à jour");
        }
        
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        
        if (!mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_errno($stmt) === 1062) {
                throw new RuntimeException("Une valeur existe déjà dans la base de données");
            }
            throw new RuntimeException("Erreur lors de la mise à jour de l'utilisateur");
        }
        
        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        
        if ($affected > 0) {
            logActivity($username, "Utilisateur modifié");
            return true;
        }
        
        return false;
        
    } catch (mysqli_sql_exception $e) {
        error_log("Erreur SQL dans modifierUtilisateur: " . $e->getMessage());
        
        if ($e->getCode() === 1062) {
            throw new RuntimeException("Une valeur existe déjà dans la base de données");
        }
        
        throw new RuntimeException("Erreur technique lors de la mise à jour");
    }
}

/**
 * Supprime un utilisateur de manière sécurisée
 */
function supprimerUtilisateur($id) {
    global $connexion;
    
    try {
        // Récupérer les informations de l'utilisateur avant suppression pour le log
        $user = getUserById($id);
        if (!$user) {
            throw new RuntimeException("Utilisateur introuvable");
        }
        
        $stmt = mysqli_prepare($connexion, "DELETE FROM user WHERE id_user = ?");
        if (!$stmt) {
            throw new RuntimeException("Erreur système");
        }
        
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new RuntimeException("Échec de la suppression");
        }
        
        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        
        if ($affected === 0) {
            throw new RuntimeException("Utilisateur introuvable");
        }
        
        logActivity($user['Username'], "Utilisateur supprimé");
        return true;
        
    } catch (Exception $e) {
        error_log("Exception dans supprimerUtilisateur: " . $e->getMessage());
        throw new RuntimeException("Erreur lors de la suppression de l'utilisateur");
    }
}

/**
 * Met à jour le mot de passe d'un utilisateur
 */
function updatePassword($id, $newPassword) {
    global $connexion;
    
    try {
        if (empty($newPassword)) {
            throw new RuntimeException("Le mot de passe ne peut pas être vide");
        }
        
        // Hashage sécurisé avec bcrypt
        $newPasswordHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        
        if ($newPasswordHash === false) {
            throw new RuntimeException("Erreur lors du hachage du mot de passe");
        }
        
        $sql = "UPDATE user SET Password = ? WHERE id_user = ?";
        $stmt = mysqli_prepare($connexion, $sql);
        
        if (!$stmt) {
            throw new RuntimeException("Erreur système");
        }
        
        mysqli_stmt_bind_param($stmt, "si", $newPasswordHash, $id);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new RuntimeException("Erreur lors de la mise à jour du mot de passe");
        }
        
        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        
        if ($affected > 0) {
            $user = getUserById($id);
            if ($user) {
                logActivity($user['Username'], "Mot de passe modifié");
            }
            return true;
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("Exception dans updatePassword: " . $e->getMessage());
        throw new RuntimeException("Erreur technique lors de la mise à jour du mot de passe");
    }
}

/**
 * Gère l'activation/désactivation d'un utilisateur
 */
function toggleUserStatus($userId, $currentStatus) {
    global $connexion;
    
    try {
        $newStatus = $currentStatus ? 0 : 1;
        $stmt = mysqli_prepare($connexion, "UPDATE user SET Actif = ? WHERE id_user = ?");
        
        if (!$stmt) {
            throw new RuntimeException("Erreur système");
        }
        
        mysqli_stmt_bind_param($stmt, "ii", $newStatus, $userId);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new RuntimeException("Erreur lors du changement de statut");
        }
        
        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        
        if ($affected > 0) {
            $user = getUserById($userId);
            $action = $newStatus ? "activé" : "désactivé";
            if ($user) {
                logActivity($user['Username'], "Utilisateur $action");
            }
            return $newStatus;
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("Exception dans toggleUserStatus: " . $e->getMessage());
        throw new RuntimeException("Erreur technique lors du changement de statut");
    }
}

/**
 * Fonction pour journaliser les activités (doit être définie ailleurs)
 */
/**function logActivity($username, $action) {
    // Implémentation de la journalisation
    // Cette fonction devrait être définie dans votre code principal
    error_log("Activity: $username - $action");
}
 */