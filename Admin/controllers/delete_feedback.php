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

try {
    // Récupérer le nom du feedback avant suppression
    $stmt = $base->prepare("SELECT fullname FROM feedbacks WHERE id = ?");
    $stmt->execute([$feedback_id]);
    $feedback = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$feedback) {
        echo json_encode(['success' => false, 'message' => 'Feedback non trouvé']);
        exit;
    }
    
    // Supprimer le feedback
    $stmt = $base->prepare("DELETE FROM feedbacks WHERE id = ?");
    $success = $stmt->execute([$feedback_id]);
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Feedback supprimé avec succès', 'feedback_name' => $feedback['fullname']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
    }
} catch (PDOException $e) {
    error_log("Erreur delete_feedback: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
}
?>