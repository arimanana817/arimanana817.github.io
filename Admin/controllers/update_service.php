<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

if (!isset($_POST['service_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID du service manquant']);
    exit;
}

$service_id = intval($_POST['service_id']);
$title = trim($_POST['title']);
$subtitle = trim($_POST['subtitle'] ?? '');
$category = trim($_POST['category']);
$price = trim($_POST['price']);
$price_unit = trim($_POST['price_unit']);
$image_url = trim($_POST['image_url'] ?? '');
$description = trim($_POST['description'] ?? '');
$is_popular = isset($_POST['is_popular']) ? 1 : 0;
$is_new = isset($_POST['is_new']) ? 1 : 0;

// Validation des données
if (empty($title) || empty($category) || empty($price) || empty($price_unit)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis']);
    exit;
}

try {
    $stmt = $base->prepare("
        UPDATE services 
        SET title = ?, subtitle = ?, category = ?, price = ?, price_unit = ?, 
            image_url = ?, description = ?, is_popular = ?, is_new = ?, updated_at = NOW()
        WHERE id = ?
    ");
    
    $success = $stmt->execute([
        $title, $subtitle, $category, $price, $price_unit, 
        $image_url, $description, $is_popular, $is_new, $service_id
    ]);
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Service modifié avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la modification']);
    }
} catch (PDOException $e) {
    error_log("Erreur update_service: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
}
?>