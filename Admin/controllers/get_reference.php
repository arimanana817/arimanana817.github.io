<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

if (!isset($_GET['reference_id']) || empty($_GET['reference_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID de référence manquant']);
    exit;
}

$reference_id = intval($_GET['reference_id']);

try {
    $stmt = $base->prepare("SELECT * FROM reference WHERE id = ?");
    $stmt->execute([$reference_id]);
    $reference = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($reference) {
        echo json_encode([
            'success' => true,
            'reference' => $reference
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Référence non trouvée'
        ]);
    }
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur de base de données: ' . $e->getMessage()
    ]);
}
?>