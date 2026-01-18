<?php
// diagnostic_login.php
session_start();
require_once 'traitement/fonction.php'; // Le fichier qui contient vos fonctions
//require_once 'traitement/fonction_user.php'; // Le fichier qui contient vos fonctions

echo "<!DOCTYPE html><html><head><title>Diagnostic Connexion</title></head><body>";
echo "<h2>Diagnostic du système de connexion</h2>";

// Vérifier si un test est demandé
if (isset($_POST['test_login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    diagnostiquerConnexion($username, $password);
}

// Afficher le formulaire de test
?>
<form method="POST">
    <h3>Tester une connexion</h3>
    <div>
        <label>Username:</label>
        <input type="text" name="username" value="<?php echo $_POST['username'] ?? ''; ?>" required>
    </div>
    <div>
        <label>Password:</label>
        <input type="password" name="password" required>
    </div>
    <button type="submit" name="test_login">Tester la connexion</button>
</form>

<hr>

<form method="POST">
    <h3>Corriger un mot de passe</h3>
    <div>
        <label>Username:</label>
        <input type="text" name="username_correct" required>
    </div>
    <div>
        <label>Nouveau mot de passe:</label>
        <input type="password" name="new_password" required>
    </div>
    <button type="submit" name="correct_password">Corriger le mot de passe</button>
</form>

<?php
// Gestion de la correction de mot de passe
if (isset($_POST['correct_password'])) {
    $username = $_POST['username_correct'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    
    if (!empty($username) && !empty($newPassword)) {
        corrigerMotDePasse($username, $newPassword);
    }
}

echo "</body></html>";

// Fonction de diagnostic
function diagnostiquerConnexion($username, $password) {
    global $connexion;
    
    echo "<div style='background: #f5f5f5; padding: 15px; margin: 15px 0; border-left: 4px solid #0073aa;'>";
    echo "<h4>Résultats du diagnostic pour: " . htmlspecialchars($username) . "</h4>";
    
    // 1. Vérifier si l'utilisateur existe
    $stmt = $connexion->prepare("SELECT * FROM user WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if (!$user) {
        echo "<p style='color: red'>❌ Utilisateur '$username' non trouvé dans la base de données</p>";
        echo "</div>";
        return false;
    }
    
    echo "<p style='color: green'>✅ Utilisateur trouvé dans la base de données</p>";
    echo "<p><strong>ID:</strong> " . $user['id_user'] . "</p>";
    echo "<p><strong>Nom complet:</strong> " . $user['Prenom'] . " " . $user['Nom'] . "</p>";
    echo "<p><strong>Email:</strong> " . $user['email'] . "</p>";
    echo "<p><strong>Statut Actif:</strong> " . ($user['Actif'] ? '✅ Actif' : '❌ Désactivé') . "</p>";
    
    // 2. Analyser le hash du mot de passe
    echo "<h5>Analyse du mot de passe:</h5>";
    echo "<p><strong>Hash stocké:</strong> <code>" . $user['Password'] . "</code></p>";
    echo "<p><strong>Longueur du hash:</strong> " . strlen($user['Password']) . " caractères</p>";
    
    // Vérifier le format du hash
    if (strlen($user['Password']) < 60) {
        echo "<p style='color: red'>❌ Le hash semble trop court pour être un hash bcrypt valide</p>";
        echo "<p>Les hashs bcrypt valides font généralement 60 caractères</p>";
    } else if (substr($user['Password'], 0, 4) === '$2y$') {
        echo "<p style='color: green'>✅ Format bcrypt détecté (\$2y\$)</p>";
    } else {
        echo "<p style='color: orange'>⚠️ Format de hash non reconnu</p>";
    }
    
    // 3. Tester password_verify
    echo "<h5>Test de vérification:</h5>";
    $verification = password_verify($password, $user['Password']);
    echo "<p><strong>password_verify result:</strong> " . ($verification ? '✅ TRUE' : '❌ FALSE') . "</p>";
    
    if (!$verification) {
        echo "<p style='color: red'>Le mot de passe fourni ne correspond pas au hash stocké</p>";
    }
    
    // 4. Vérifier si le hash a besoin d'être mis à jour
    if ($verification) {
        $needs_rehash = password_needs_rehash($user['Password'], PASSWORD_BCRYPT, ['cost' => 12]);
        echo "<p><strong>Nécessite rehash:</strong> " . ($needs_rehash ? '✅ OUI' : '❌ NON') . "</p>";
    }
    
    echo "</div>";
    return $verification;
}

// Fonction pour corriger un mot de passe
function corrigerMotDePasse($username, $nouveauMotDePasse) {
    global $connexion;
    
    echo "<div style='background: #fff3cd; padding: 15px; margin: 15px 0; border-left: 4px solid #ffc107;'>";
    echo "<h4>Correction du mot de passe pour: " . htmlspecialchars($username) . "</h4>";
    
    try {
        // Hachage correct avec bcrypt
        $hashCorrige = password_hash($nouveauMotDePasse, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $stmt = $connexion->prepare("UPDATE user SET Password = ? WHERE Username = ?");
        $stmt->bind_param("ss", $hashCorrige, $username);
        
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            echo "<p style='color: green'>✅ Mot de passe corrigé avec succès</p>";
            echo "<p><strong>Nouveau hash:</strong> <code>" . $hashCorrige . "</code></p>";
            echo "<p>Vous pouvez maintenant tester la connexion avec ce nouveau mot de passe</p>";
        } else {
            echo "<p style='color: red'>❌ Erreur lors de la correction. L'utilisateur existe-t-il ?</p>";
        }
        
        $stmt->close();
    } catch (Exception $e) {
        echo "<p style='color: red'>❌ Erreur: " . $e->getMessage() . "</p>";
    }
    
    echo "</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/assets/bootstrap/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="hero-buttons">
        <a href="login.php" class="btn btn-outline-custom">
            <i class="fas fa-sign-in-alt me-2"></i> SE CONNECTER
        </a>
    </div>
</body>
</html>