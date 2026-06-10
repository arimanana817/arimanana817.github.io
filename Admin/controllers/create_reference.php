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

// Vérifier les champs obligatoires
$required_fields = ['name', 'category', 'description', 'duration'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        echo json_encode(['success' => false, 'message' => "Le champ '$field' est obligatoire"]);
        exit;
    }
}

// Vérifier les services
if (!isset($_POST['services']) || empty($_POST['services'])) {
    echo json_encode(['success' => false, 'message' => 'Au moins un service doit être sélectionné']);
    exit;
}

// Récupérer et nettoyer les données
$reference_id = intval($_POST['reference_id']);
$name = trim($_POST['name']);
$category = trim($_POST['category']);
$logo = isset($_POST['logo']) ? trim($_POST['logo']) : '';
$website = isset($_POST['website']) ? trim($_POST['website']) : '';
$description = trim($_POST['description']);
$duration = trim($_POST['duration']);
$services = $_POST['services'];

// Valider la catégorie
$allowed_categories = ['entreprise', 'institution', 'particulier'];
if (!in_array($category, $allowed_categories)) {
    echo json_encode(['success' => false, 'message' => 'Catégorie invalide']);
    exit;
}

// Valider les services
$allowed_services = ['securite-humaine', 'securite-electronique', 'escorte'];
$services_array = json_decode($services, true);
if (!is_array($services_array)) {
    echo json_encode(['success' => false, 'message' => 'Format de services invalide']);
    exit;
}

foreach ($services_array as $service) {
    if (!in_array($service, $allowed_services)) {
        echo json_encode(['success' => false, 'message' => 'Service invalide: ' . $service]);
        exit;
    }
}

// Nettoyer l'URL du site web si vide
if (empty($website)) {
    $website = '#';
}

try {
    // Vérifier si la référence existe
    $check_stmt = $base->prepare("SELECT id FROM reference WHERE id = ?");
    $check_stmt->execute([$reference_id]);
    
    if (!$check_stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Référence non trouvée']);
        exit;
    }

    // Mise à jour de la référence
    $stmt = $base->prepare("
        UPDATE reference 
        SET name = ?, category = ?, logo = ?, website = ?, description = ?, duration = ?, services = ?, updated_at = NOW()
        WHERE id = ?
    ");
    
    $result = $stmt->execute([
        $name,
        $category,
        $logo,
        $website,
        $description,
        $duration,
        $services,
        $reference_id
    ]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Référence mise à jour avec succès'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de la mise à jour de la référence'
        ]);
    }
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur de base de données: ' . $e->getMessage()
    ]);
}
?>