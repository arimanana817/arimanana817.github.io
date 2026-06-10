<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

try {
    $agent_id = $_GET['agent_id'] ?? '';

    if (empty($agent_id)) {
        echo json_encode(['success' => false, 'message' => 'ID agent manquant']);
        exit;
    }

    $stmt = $base->prepare("SELECT * FROM agents WHERE id = ?");
    $stmt->execute([$agent_id]);
    $agent = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$agent) {
        echo json_encode(['success' => false, 'message' => 'Agent non trouvé']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'agent' => $agent
    ]);

} catch (PDOException $e) {
    error_log("Erreur de récupération d'agent: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Erreur lors de la récupération: ' . $e->getMessage()
    ]);
}
?>