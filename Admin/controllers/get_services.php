<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

if (!isset($_GET['service_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID du service manquant']);
    exit;
}

$service_id = intval($_GET['service_id']);

try {
    $stmt = $base->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($service) {
        echo json_encode(['success' => true, 'service' => $service]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Service non trouvé']);
    }
} catch (PDOException $e) {
    error_log("Erreur get_services: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors du chargement du service']);
}
?>