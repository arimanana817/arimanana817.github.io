<?php
session_start();
require_once 'db.php';

class ProfileController {
    private $base;
    
    public function __construct($db) {
        $this->base = $db;
    }
    
    // Mettre à jour le profil
    public function updateProfile($data, $files) {
        try {
            $user_id = $_SESSION['user_id'];
            
            // Vérifier si l'utilisateur existe
            $user = $this->getUserById($user_id);
            if (!$user) {
                return ['success' => false, 'message' => 'Utilisateur non trouvé'];
            }
            
            // Validation des données
            $validation = $this->validateProfileData($data);
            if (!$validation['valid']) {
                return ['success' => false, 'message' => $validation['message']];
            }
            
            // Gérer l'upload de l'image de profil
            $profile_picture = $user['profile_picture'];
            if (isset($files['profile_image']) && $files['profile_image']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = $this->handleProfileImageUpload($files['profile_image']);
                if (!$uploadResult['success']) {
                    return $uploadResult;
                }
                $profile_picture = $uploadResult['filename'];
            }
            
            // Mettre à jour dans la base de données
            $query = "UPDATE users SET fullname = :fullname, username = :username, email = :email, phone = :phone, profile_picture = :profile_picture WHERE id = :id";
            $stmt = $this->base->prepare($query);
            $stmt->bindValue(':fullname', trim($data['fullname']));
            $stmt->bindValue(':username', trim($data['username']));
            $stmt->bindValue(':email', trim($data['email']));
            $stmt->bindValue(':phone', trim($data['phone']));
            $stmt->bindValue(':profile_picture', $profile_picture);
            $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                return [
                    'success' => true, 
                    'message' => 'Profil mis à jour avec succès',
                    'user' => [
                        'fullname' => trim($data['fullname']),
                        'username' => trim($data['username']),
                        'email' => trim($data['email']),
                        'phone' => trim($data['phone']),
                        'profile_picture' => $profile_picture
                    ]
                ];
            } else {
                return ['success' => false, 'message' => 'Erreur lors de la mise à jour'];
            }
            
        } catch (PDOException $e) {
            error_log("Profile update error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur de base de données'];
        }
    }
    
    // Changer le mot de passe
    public function changePassword($data) {
        try {
            $user_id = $_SESSION['user_id'];
            
            // Validation des données
            $validation = $this->validatePasswordData($data);
            if (!$validation['valid']) {
                return ['success' => false, 'message' => $validation['message']];
            }
            
            // Vérifier l'utilisateur et le mot de passe actuel
            $user = $this->getUserById($user_id);
            if (!$user) {
                return ['success' => false, 'message' => 'Utilisateur non trouvé'];
            }
            
            // Vérifier le mot de passe actuel
            if (!password_verify($data['current_password'], $user['password'])) {
                return ['success' => false, 'message' => 'Mot de passe actuel incorrect'];
            }
            
            // Vérifier que le nouveau mot de passe est différent
            if (password_verify($data['new_password'], $user['password'])) {
                return ['success' => false, 'message' => 'Le nouveau mot de passe doit être différent de l\'actuel'];
            }
            
            // Hasher le nouveau mot de passe
            $hashed_password = password_hash($data['new_password'], PASSWORD_DEFAULT);
            
            // Mettre à jour le mot de passe
            $query = "UPDATE users SET password = :password WHERE id = :id";
            $stmt = $this->base->prepare($query);
            $stmt->bindValue(':password', $hashed_password);
            $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Mot de passe changé avec succès'];
            } else {
                return ['success' => false, 'message' => 'Erreur lors du changement de mot de passe'];
            }
            
        } catch (PDOException $e) {
            error_log("Password change error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur de base de données'];
        }
    }
    
    // Récupérer l'utilisateur par ID
    private function getUserById($user_id) {
        $query = "SELECT id, username, fullname, email, phone, position, profile_picture, password FROM users WHERE id = :id";
        $stmt = $this->base->prepare($query);
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Valider les données du profil
    private function validateProfileData($data) {
        if (empty($data['fullname']) || empty($data['username']) || empty($data['email'])) {
            return ['valid' => false, 'message' => 'Tous les champs obligatoires doivent être remplis'];
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['valid' => false, 'message' => 'Format d\'email invalide'];
        }
        
        // Vérifier si l'email existe déjà pour un autre utilisateur
        if (!$this->isEmailUnique($data['email'], $_SESSION['user_id'])) {
            return ['valid' => false, 'message' => 'Cet email est déjà utilisé par un autre utilisateur'];
        }
        
        // Vérifier si le nom d'utilisateur existe déjà pour un autre utilisateur
        if (!$this->isUsernameUnique($data['username'], $_SESSION['user_id'])) {
            return ['valid' => false, 'message' => 'Ce nom d\'utilisateur est déjà utilisé'];
        }
        
        return ['valid' => true];
    }
    
    // Valider les données du mot de passe
    private function validatePasswordData($data) {
        if (empty($data['current_password']) || empty($data['new_password']) || empty($data['confirm_password'])) {
            return ['valid' => false, 'message' => 'Tous les champs doivent être remplis'];
        }
        
        if (strlen($data['new_password']) < 6) {
            return ['valid' => false, 'message' => 'Le mot de passe doit contenir au moins 6 caractères'];
        }
        
        if ($data['new_password'] !== $data['confirm_password']) {
            return ['valid' => false, 'message' => 'Les mots de passe ne correspondent pas'];
        }
        
        return ['valid' => true];
    }
    
    // Gérer l'upload de l'image de profil
    private function handleProfileImageUpload($file) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        // Vérifier le type de fichier
        if (!in_array($file['type'], $allowed_types)) {
            return ['success' => false, 'message' => 'Format de fichier non autorisé. Formats acceptés: JPG, PNG, GIF'];
        }
        
        // Vérifier la taille
        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'L\'image ne doit pas dépasser 2MB'];
        }
        
        // Créer le dossier s'il n'existe pas
        $upload_dir = '../uploads/profiles/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Générer un nom de fichier unique
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.' . $extension;
        $filepath = $upload_dir . $filename;
        
        // Déplacer le fichier
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Supprimer l'ancienne image si ce n'est pas l'image par défaut
            $old_image = $this->getUserById($_SESSION['user_id'])['profile_picture'];
            if ($old_image && $old_image !== 'default-avatar.jpg' && file_exists($upload_dir . $old_image)) {
                unlink($upload_dir . $old_image);
            }
            
            return ['success' => true, 'filename' => $filename];
        } else {
            return ['success' => false, 'message' => 'Erreur lors de l\'upload de l\'image'];
        }
    }
    
    // Vérifier si l'email est unique
    private function isEmailUnique($email, $user_id) {
        $query = "SELECT id FROM users WHERE email = :email AND id != :id";
        $stmt = $this->base->prepare($query);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() === 0;
    }
    
    // Vérifier si le nom d'utilisateur est unique
    private function isUsernameUnique($username, $user_id) {
        $query = "SELECT id FROM users WHERE username = :username AND id != :id";
        $stmt = $this->base->prepare($query);
        $stmt->bindValue(':username', $username);
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() === 0;
    }
}

// Traitement des requêtes AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Non authentifié']);
        exit();
    }
    
    $profileController = new ProfileController($base);
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'update_profile':
            $result = $profileController->updateProfile($_POST, $_FILES);
            echo json_encode($result);
            break;
            
        case 'change_password':
            $result = $profileController->changePassword($_POST);
            echo json_encode($result);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
            break;
    }
}
?>