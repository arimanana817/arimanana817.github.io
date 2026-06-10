<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $booking_id = intval($_POST['booking_id']);
    $status = $_POST['status'];
    
    // Valider le statut
    $allowed_statuses = ['pending', 'confirmed', 'cancelled'];
    if(!in_array($status, $allowed_statuses)) {
        echo json_encode([
            'success' => false,
            'message' => 'Statut invalide'
        ]);
        exit;
    }
    
    try {
        $stmt = $base->prepare("
            UPDATE bookings 
            SET status = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        $result = $stmt->execute([$status, $booking_id]);
        
        if($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Statut mis à jour avec succès'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour'
            ]);
        }
    } catch (PDOException $e) {
        error_log("Erreur update_booking_status: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de la mise à jour'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Données manquantes'
    ]);
}
?>