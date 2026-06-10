<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

if (!isset($_POST['reference_id']) || empty($_POST['reference_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID de référence manquant']);
    exit;
}

$reference_id = intval($_POST['reference_id']);

try {
    // Récupérer le nom de la référence avant suppression pour le message de confirmation
    $stmt = $base->prepare("SELECT name FROM reference WHERE id = ?");
    $stmt->execute([$reference_id]);
    $reference = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$reference) {
        echo json_encode(['success' => false, 'message' => 'Référence non trouvée']);
        exit;
    }
    
    // Supprimer la référence
    $stmt = $base->prepare("DELETE FROM reference WHERE id = ?");
    $stmt->execute([$reference_id]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Référence supprimée avec succès',
            'reference_name' => $reference['name']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de la suppression'
        ]);
    }
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur de base de données: ' . $e->getMessage()
    ]);
}
?>