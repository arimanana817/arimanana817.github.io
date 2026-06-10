<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

if (!isset($_POST['feedback_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID du feedback manquant']);
    exit;
}

$feedback_id = intval($_POST['feedback_id']);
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
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

try {
    $stmt = $base->prepare("
        UPDATE feedbacks 
        SET fullname = ?, user_type = ?, email = ?, company = ?, position = ?, 
            domain = ?, rating = ?, feedback = ?
        WHERE id = ?
    ");
    
    $success = $stmt->execute([
        $fullname, $user_type, $email, $company, $position, 
        $domain, $rating, $feedback_text, $feedback_id
    ]);
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Feedback modifié avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la modification']);
    }
} catch (PDOException $e) {
    error_log("Erreur update_feedback: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
}
?>