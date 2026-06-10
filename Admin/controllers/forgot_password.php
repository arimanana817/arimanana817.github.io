<?php
require_once 'database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupération de l'identifiant
$identifier = trim($_POST['identifier'] ?? '');

if (empty($identifier)) {
    echo json_encode(['success' => false, 'message' => 'Veuillez entrer un nom d\'utilisateur ou email']);
    exit;
}

try {
    // Recherche de l'utilisateur
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :identifier OR email = :identifier");
    $stmt->execute([':identifier' => $identifier]);
    $user = $stmt->fetch();

    if ($user) {
        // Générer un token de réinitialisation
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Stocker le token en base de données
        $stmt = $pdo->prepare("UPDATE users SET reset_token = :token, reset_expires = :expires WHERE id = :id");
        $stmt->execute([
            ':token' => $token,
            ':expires' => $expires,
            ':id' => $user['id']
        ]);
        
        // Envoyer l'email de réinitialisation (simulé ici)
        // En production, vous enverriez un email avec un lien contenant le token
        
        echo json_encode([
            'success' => true, 
            'message' => 'Un lien de réinitialisation a été envoyé à votre email'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucun compte trouvé avec ces informations']);
    }
} catch (PDOException $e) {
    error_log("Erreur de mot de passe oublié: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur de serveur']);
}
?>