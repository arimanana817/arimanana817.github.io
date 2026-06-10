<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

// Vérifier que l'ID du contact est fourni
if (!isset($_GET['contact_id']) || empty($_GET['contact_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID de contact manquant']);
    exit;
}

$contact_id = intval($_GET['contact_id']);

try {
    // Récupérer les informations du contact
    $stmt = $base->prepare("SELECT * FROM contacts WHERE id = ?");
    $stmt->execute([$contact_id]);
    $contact = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($contact) {
        echo json_encode([
            'success' => true, 
            'contact' => $contact
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Contact non trouvé'
        ]);
    }

} catch (PDOException $e) {
    error_log("Erreur get_contact: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Erreur de base de données'
    ]);
}
?>