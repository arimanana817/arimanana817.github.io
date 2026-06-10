<?php
session_start();
require_once 'database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupération des données
$fullname = trim($_POST['fullname'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$position = $_POST['position'] ?? '';
$birthdate = $_POST['birthdate'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';

// Validation des données
$errors = [];

if (empty($fullname)) $errors[] = 'Le nom complet est obligatoire';
if (empty($username)) $errors[] = "Le nom d'utilisateur est obligatoire";
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide';
if (empty($position)) $errors[] = 'Le poste est obligatoire';
if (empty($birthdate)) $errors[] = 'La date de naissance est obligatoire';
if (empty($phone)) $errors[] = 'Le numéro de téléphone est obligatoire';
if (empty($password)) $errors[] = 'Le mot de passe est obligatoire';
if ($password !== $confirmPassword) $errors[] = 'Les mots de passe ne correspondent pas';
if (strlen($password) < 6) $errors[] = 'Le mot de passe doit contenir au moins 6 caractères';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

try {
    // Vérification si l'utilisateur existe déjà
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
    $stmt->execute([':username' => $username, ':email' => $email]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Un utilisateur avec ce nom ou email existe déjà']);
        exit;
    }

    // Hash du mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Gestion de l'upload de l'image
    $profilePicture = null;
    if (isset($_FILES['profilePicture']) && $_FILES['profilePicture']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/profiles/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileExtension = pathinfo($_FILES['profilePicture']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $fileExtension;
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['profilePicture']['tmp_name'], $filePath)) {
            $profilePicture = $fileName;
        }
    }

    // Insertion de l'utilisateur
    $stmt = $pdo->prepare("
        INSERT INTO users (fullname, username, email, position, birthdate, phone, profile_picture, password) 
        VALUES (:fullname, :username, :email, :position, :birthdate, :phone, :profile_picture, :password)
    ");
    
    $stmt->execute([
        ':fullname' => $fullname,
        ':username' => $username,
        ':email' => $email,
        ':position' => $position,
        ':birthdate' => $birthdate,
        ':phone' => $phone,
        ':profile_picture' => $profilePicture,
        ':password' => $hashedPassword
    ]);
    
    $userId = $pdo->lastInsertId();
    
    // Connexion automatique après inscription
    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $username;
    $_SESSION['fullname'] = $fullname;
    $_SESSION['email'] = $email;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Compte créé avec succès!',
        'user' => [
            'id' => $userId,
            'username' => $username,
            'fullname' => $fullname,
            'email' => $email
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Erreur d'inscription: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la création du compte']);
}
?>