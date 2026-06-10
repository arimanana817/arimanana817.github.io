<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    
    try {
        // Récupérer le nom du client avant suppression pour le message de confirmation
        $stmt = $base->prepare("SELECT full_name FROM bookings WHERE id = ?");
        $stmt->execute([$booking_id]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if(!$booking) {
            echo json_encode([
                'success' => false,
                'message' => 'Réservation non trouvée'
            ]);
            exit;
        }
        
        $client_name = $booking['full_name'];
        
        // Supprimer la réservation
        $stmt = $base->prepare("DELETE FROM bookings WHERE id = ?");
        $result = $stmt->execute([$booking_id]);
        
        if($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Réservation supprimée avec succès',
                'client_name' => $client_name
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur lors de la suppression'
            ]);
        }
    } catch (PDOException $e) {
        error_log("Erreur delete_booking: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de la suppression'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'ID de réservation manquant'
    ]);
}
?>