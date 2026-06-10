<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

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
        INSERT INTO services (title, subtitle, category, price, price_unit, image_url, description, is_popular, is_new, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");
    
    $success = $stmt->execute([
        $title, $subtitle, $category, $price, $price_unit, 
        $image_url, $description, $is_popular, $is_new
    ]);
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Service créé avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la création']);
    }
} catch (PDOException $e) {
    error_log("Erreur create_services: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la création du service']);
}
?>