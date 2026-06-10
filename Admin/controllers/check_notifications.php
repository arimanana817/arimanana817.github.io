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
    // Compter les réservations du jour
    $stmt = $base->prepare("SELECT COUNT(*) as count FROM bookings WHERE created_at >= ? AND created_at <= ?");
    $stmt->execute([$from, $to]);
    $bookings_count = $stmt->fetch()['count'];
    
    // Compter les feedbacks du jour
    $stmt = $base->prepare("SELECT COUNT(*) as count FROM feedbacks WHERE created_at >= ? AND created_at <= ?");
    $stmt->execute([$from, $to]);
    $feedbacks_count = $stmt->fetch()['count'];
    
    $total_notifications = $bookings_count + $feedbacks_count;
    
    // Récupérer les nouveaux éléments (pour l'alerte)
    $stmt = $base->prepare("
        SELECT id, full_name, service_name 
        FROM bookings 
        WHERE created_at >= ? AND created_at <= ?
        ORDER BY created_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$from, $to]);
    $new_bookings = $stmt->fetchAll();
    
    $stmt = $base->prepare("
        SELECT id, fullname, rating 
        FROM feedbacks 
        WHERE created_at >= ? AND created_at <= ?
        ORDER BY created_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$from, $to]);
    $new_feedbacks = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'has_new_notifications' => $total_notifications > 0,
        'total_notifications' => $total_notifications,
        'new_items' => [
            'bookings' => $new_bookings,
            'feedbacks' => $new_feedbacks
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Erreur check_notifications: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la vérification'
    ]);
}
?>