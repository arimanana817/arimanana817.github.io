<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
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
$reference_id = isset($_POST['reference_id']) ? intval($_POST['reference_id']) : null;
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

try {
    if ($reference_id) {
        // Mise à jour d'une référence existante
        $stmt = $base->prepare("
            UPDATE reference 
            SET name = ?, category = ?, logo = ?, website = ?, description = ?, duration = ?, services = ?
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
        
        $message = 'Référence mise à jour avec succès';
    } else {
        // Création d'une nouvelle référence
        $stmt = $base->prepare("
            INSERT INTO reference (name, category, logo, website, description, duration, services, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        
        $result = $stmt->execute([
            $name,
            $category,
            $logo,
            $website,
            $description,
            $duration,
            $services
        ]);
        
        $message = 'Référence créée avec succès';
    }
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => $message
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de l\'opération'
        ]);
    }
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur de base de données: ' . $e->getMessage()
    ]);
}
?>