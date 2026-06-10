<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

try {
    $stmt = $base->query("SELECT * FROM reference ORDER BY created_at DESC");
    $references = $stmt->fetchAll();

    $csv = "Nom,Entreprise,Email,Téléphone,Date\n";
    foreach ($references as $ref) {
        $csv .= implode(',', [
            htmlspecialchars($ref['name'] ?? ''),
            htmlspecialchars($ref['company'] ?? ''),
            htmlspecialchars($ref['email'] ?? ''),
            htmlspecialchars($ref['phone'] ?? ''),
            $ref['created_at'] ?? ''
        ]) . "\n";
    }

    $filename = 'references_' . date('Y-m-d') . '.csv';
    file_put_contents(__DIR__ . '/../exports/' . $filename, $csv);

    echo json_encode([
        'success' => true,
        'file_url' => 'exports/' . $filename,
        'file_name' => $filename,
        'message' => 'Export réussi'
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'export']);
}
