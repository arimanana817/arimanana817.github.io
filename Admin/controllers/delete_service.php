<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

if (!isset($_POST['service_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID du service manquant']);
    exit;
}

$service_id = intval($_POST['service_id']);

try {
    // Récupérer le nom du service avant suppression pour le message de confirmation
    $stmt = $base->prepare("SELECT title FROM services WHERE id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$service) {
        echo json_encode(['success' => false, 'message' => 'Service non trouvé']);
        exit;
    }
    
    // Supprimer le service
    $stmt = $base->prepare("DELETE FROM services WHERE id = ?");
    $success = $stmt->execute([$service_id]);
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Service supprimé avec succès', 'service_name' => $service['title']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
    }
} catch (PDOException $e) {
    error_log("Erreur delete_service: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
}
?>