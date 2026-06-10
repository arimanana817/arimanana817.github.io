<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

$fullname = trim($_POST['fullname']);
$user_type = trim($_POST['user_type']);
$email = trim($_POST['email'] ?? '');
$company = trim($_POST['company'] ?? '');
$position = trim($_POST['position'] ?? '');
$domain = trim($_POST['domain'] ?? '');
$rating = intval($_POST['rating']);
$feedback_text = trim($_POST['feedback']);

// Validation des données
if (empty($fullname) || empty($user_type) || empty($feedback_text) || $rating < 1 || $rating > 10) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis']);
    exit;
}

try {
    $stmt = $base->prepare("
        INSERT INTO feedbacks (fullname, user_type, email, company, position, domain, rating, feedback, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $success = $stmt->execute([
        $fullname, $user_type, $email, $company, $position, 
        $domain, $rating, $feedback_text
    ]);
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Feedback créé avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la création']);
    }
} catch (PDOException $e) {
    error_log("Erreur create_feedback: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la création']);
}
?>