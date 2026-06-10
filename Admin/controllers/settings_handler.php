<?php
session_start();
require_once 'db.php';

// Désactiver la mise en cache et définir l'encodage
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'update_company':
            updateCompanyInfo($base);
            break;
            
        case 'update_logo':
            updateCompanyLogo($base);
            break;
            
        case 'update_profile':
            updateUserProfile($base);
            break;
            
        case 'change_password':
            changePassword($base);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Action non reconnue: ' . $action]);
            exit();
    }
} catch (PDOException $e) {
    error_log("PDO Error in settings_handler: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
    exit();
} catch (Exception $e) {
    error_log("General Error in settings_handler: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
    exit();
}

function updateCompanyInfo($pdo) {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $website = trim($_POST['website'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    // Validation basique
    if (empty($nom) || empty($email) || empty($contact) || empty($adresse)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis']);
        return;
    }
    
    try {
        // Vérifier si l'entreprise existe déjà
        $checkQuery = "SELECT id FROM info WHERE id = 1";
        $checkStmt = $pdo->prepare($checkQuery);
        $checkStmt->execute();
        $exists = $checkStmt->fetch();
        
        if ($exists) {
            // Mise à jour
            $query = "UPDATE info SET nom = :nom, email = :email, contact = :contact, adresse = :adresse, website = :website, description = :description, updated_at = NOW() WHERE id = 1";
        } else {
            // Insertion
            $query = "INSERT INTO info (id, nom, email, contact, adresse, website, description, created_at, updated_at) VALUES (1, :nom, :email, :contact, :adresse, :website, :description, NOW(), NOW())";
        }
        
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':contact', $contact);
        $stmt->bindValue(':adresse', $adresse);
        $stmt->bindValue(':website', $website ?: null);
        $stmt->bindValue(':description', $description ?: null);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Informations de l\'entreprise mises à jour avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'exécution de la requête']);
        }
    } catch (PDOException $e) {
        error_log("PDO Error in updateCompanyInfo: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
    }
}

function updateCompanyLogo($pdo) {
    if (!isset($_FILES['logo']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Aucun fichier logo sélectionné']);
        return;
    }
    
    $uploadDir = '../uploads/logo/';
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            echo json_encode(['success' => false, 'message' => 'Impossible de créer le dossier de destination']);
            return;
        }
    }
    
    $file = $_FILES['logo'];
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    
    if (!in_array($fileExtension, $allowedExtensions)) {
        echo json_encode(['success' => false, 'message' => 'Format de fichier non supporté']);
        return;
    }
    
    if ($file['size'] > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'Le fichier est trop volumineux (max 5MB)']);
        return;
    }
    
    // Générer un nom de fichier unique
    $fileName = 'logo_' . time() . '.' . $fileExtension;
    $filePath = $uploadDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        try {
            // Récupérer l'ancien logo pour le supprimer
            $oldLogoQuery = "SELECT logo FROM info WHERE id = 1";
            $oldLogoStmt = $pdo->prepare($oldLogoQuery);
            $oldLogoStmt->execute();
            $oldLogo = $oldLogoStmt->fetchColumn();
            
            // Supprimer l'ancien logo s'il existe
            if ($oldLogo && file_exists($uploadDir . $oldLogo) && $oldLogo !== 'default-logo.png') {
                unlink($uploadDir . $oldLogo);
            }
            
            // Vérifier si l'enregistrement existe
            $checkQuery = "SELECT id FROM info WHERE id = 1";
            $checkStmt = $pdo->prepare($checkQuery);
            $checkStmt->execute();
            $exists = $checkStmt->fetch();
            
            if ($exists) {
                $updateQuery = "UPDATE info SET logo = :logo, updated_at = NOW() WHERE id = 1";
            } else {
                $updateQuery = "INSERT INTO info (id, logo, created_at, updated_at) VALUES (1, :logo, NOW(), NOW())";
            }
            
            $updateStmt = $pdo->prepare($updateQuery);
            $updateStmt->bindValue(':logo', $fileName);
            
            if ($updateStmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Logo mis à jour avec succès']);
            } else {
                unlink($filePath);
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour en base']);
            }
        } catch (PDOException $e) {
            unlink($filePath);
            error_log("PDO Error in updateCompanyLogo: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'upload du fichier']);
    }
}

function updateUserProfile($pdo) {
    $user_id = $_SESSION['user_id'];
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $birthdate = $_POST['birthdate'] ?? null;
    
    if (empty($fullname) || empty($username) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Les champs obligatoires doivent être remplis']);
        return;
    }
    
    try {
        // Vérifier si le nom d'utilisateur ou l'email existe déjà
        $checkQuery = "SELECT id FROM users WHERE (username = :username OR email = :email) AND id != :id";
        $checkStmt = $pdo->prepare($checkQuery);
        $checkStmt->bindValue(':username', $username);
        $checkStmt->bindValue(':email', $email);
        $checkStmt->bindValue(':id', $user_id);
        $checkStmt->execute();
        
        if ($checkStmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Le nom d\'utilisateur ou l\'email est déjà utilisé']);
            return;
        }
        
        // Gestion de l'upload de l'image de profil
        $profile_picture = null;
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/profiles/';
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0755, true)) {
                    echo json_encode(['success' => false, 'message' => 'Impossible de créer le dossier de destination']);
                    return;
                }
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                $fileName = 'profile_' . $user_id . '_' . time() . '.' . $fileExtension;
                $filePath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $filePath)) {
                    $profile_picture = $fileName;
                    
                    // Supprimer l'ancienne image si elle existe
                    $oldImageQuery = "SELECT profile_picture FROM users WHERE id = :id";
                    $oldImageStmt = $pdo->prepare($oldImageQuery);
                    $oldImageStmt->bindValue(':id', $user_id);
                    $oldImageStmt->execute();
                    $oldImage = $oldImageStmt->fetchColumn();
                    
                    if ($oldImage && file_exists($uploadDir . $oldImage) && $oldImage !== 'default-avatar.jpg') {
                        unlink($uploadDir . $oldImage);
                    }
                }
            }
        }
        
        // Mise à jour du profil
        if ($profile_picture) {
            $query = "UPDATE users SET fullname = :fullname, username = :username, email = :email, phone = :phone, birthdate = :birthdate, profile_picture = :profile_picture WHERE id = :id";
        } else {
            $query = "UPDATE users SET fullname = :fullname, username = :username, email = :email, phone = :phone, birthdate = :birthdate WHERE id = :id";
        }
        
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(':fullname', $fullname);
        $stmt->bindValue(':username', $username);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':phone', $phone);
        $stmt->bindValue(':birthdate', $birthdate ?: null);
        $stmt->bindValue(':id', $user_id);
        
        if ($profile_picture) {
            $stmt->bindValue(':profile_picture', $profile_picture);
        }
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Profil mis à jour avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour du profil']);
        }
    } catch (PDOException $e) {
        error_log("PDO Error in updateUserProfile: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
    }
}

function changePassword($pdo) {
    $user_id = $_SESSION['user_id'];
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    
    if (empty($current_password) || empty($new_password)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs doivent être remplis']);
        return;
    }
    
    if (strlen($new_password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Le nouveau mot de passe doit contenir au moins 6 caractères']);
        return;
    }
    
    try {
        // Récupérer le mot de passe actuel
        $query = "SELECT password FROM users WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(':id', $user_id);
        $stmt->execute();
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($current_password, $user['password'])) {
            echo json_encode(['success' => false, 'message' => 'Mot de passe actuel incorrect']);
            return;
        }
        
        // Mettre à jour le mot de passe
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $updateQuery = "UPDATE users SET password = :password WHERE id = :id";
        $updateStmt = $pdo->prepare($updateQuery);
        $updateStmt->bindValue(':password', $hashed_password);
        $updateStmt->bindValue(':id', $user_id);
        
        if ($updateStmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Mot de passe changé avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors du changement de mot de passe']);
        }
    } catch (PDOException $e) {
        error_log("PDO Error in changePassword: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
    }
}
?>