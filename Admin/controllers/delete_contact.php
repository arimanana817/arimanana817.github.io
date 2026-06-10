<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

// Vérifier que la requête est de type POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupérer et valider l'ID du contact
$contact_id = isset($_POST['contact_id']) ? intval($_POST['contact_id']) : 0;

if ($contact_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID de contact invalide']);
    exit;
}

try {
    // Récupérer le nom du contact avant suppression (pour le message de confirmation)
    $stmt = $base->prepare("SELECT name FROM contacts WHERE id = ?");
    $stmt->execute([$contact_id]);
    $contact = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$contact) {
        echo json_encode(['success' => false, 'message' => 'Contact non trouvé']);
        exit;
    }

    $contact_name = $contact['name'];

    // Supprimer le contact
    $delete_stmt = $base->prepare("DELETE FROM contacts WHERE id = ?");
    $delete_stmt->execute([$contact_id]);

    if ($delete_stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true, 
            'message' => 'Contact supprimé avec succès',
            'contact_name' => $contact_name
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Erreur lors de la suppression du contact'
        ]);
    }

} catch (PDOException $e) {
    error_log("Erreur delete_contact: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Erreur de base de données: ' . $e->getMessage()
    ]);
}
?>