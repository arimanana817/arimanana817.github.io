<?php
require_once 'db.php';

header('Content-Type: application/json');

if(isset($_GET['booking_id'])) {
    $booking_id = intval($_GET['booking_id']);
    
    try {
        $stmt = $base->prepare("
            SELECT b.*, s.title as service_title 
            FROM bookings b 
            LEFT JOIN services s ON b.service_id = s.id 
            WHERE b.id = ?
        ");
        $stmt->execute([$booking_id]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($booking) {
            echo json_encode([
                'success' => true,
                'booking' => $booking
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Réservation non trouvée'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur de base de données: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'ID de réservation manquant'
    ]);
}
?>