<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

try {
    // Récupérer tous les services
    $stmt = $base->query("SELECT * FROM services ORDER BY created_at DESC");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Générer le contenu CSV
    $csv_content = "ID;Titre;Sous-titre;Catégorie;Prix;Unité;Image;Description;Populaire;Nouveau;Créé le\n";
    
    foreach ($services as $service) {
        $csv_content .= implode(';', [
            $service['id'],
            $service['title'],
            $service['subtitle'],
            $service['category'],
            $service['price'],
            $service['price_unit'],
            $service['image_url'],
            str_replace(["\r", "\n", ";"], ['', ' ', ','], $service['description']),
            $service['is_popular'] ? 'Oui' : 'Non',
            $service['is_new'] ? 'Oui' : 'Non',
            $service['created_at']
        ]) . "\n";
    }
    
    // Créer le fichier
    $filename = 'services_export_' . date('Y-m-d_H-i-s') . '.csv';
    $filepath = 'exports/' . $filename;
    
    // Créer le dossier exports s'il n'existe pas
    if (!is_dir('exports')) {
        mkdir('exports', 0755, true);
    }
    
    file_put_contents($filepath, $csv_content);
    
    echo json_encode([
        'success' => true, 
        'file_url' => $filepath,
        'file_name' => $filename
    ]);
    
} catch (PDOException $e) {
    error_log("Erreur export_services: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'export']);
}
?>