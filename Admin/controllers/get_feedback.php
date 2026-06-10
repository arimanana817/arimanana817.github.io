<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

if (!isset($_GET['feedback_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID du feedback manquant']);
    exit;
}

$feedback_id = intval($_GET['feedback_id']);

try {
    $stmt = $base->prepare("SELECT * FROM feedbacks WHERE id = ?");
    $stmt->execute([$feedback_id]);
    $feedback = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($feedback) {
        echo json_encode(['success' => true, 'feedback' => $feedback]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Feedback non trouvé']);
    }
} catch (PDOException $e) {
    error_log("Erreur get_feedback: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors du chargement']);
}
?>