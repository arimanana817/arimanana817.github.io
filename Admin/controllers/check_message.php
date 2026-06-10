<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

$from = date('Y-m-d 00:00:00');
$to = date('Y-m-d 23:59:59');

try {
    $stmt = $base->prepare("SELECT COUNT(*) as count FROM contacts WHERE created_at >= ? AND created_at <= ?");
    $stmt->execute([$from, $to]);
    $messages_count = $stmt->fetch()['count'];
    
    echo json_encode([
        'success' => true,
        'has_new_messages' => $messages_count > 0,
        'total_messages' => $messages_count
    ]);
    
} catch (PDOException $e) {
    error_log("Erreur check_message: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la vérification'
    ]);
}
?>