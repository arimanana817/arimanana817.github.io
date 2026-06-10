<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

try {
    $stmt = $base->query("SELECT * FROM contacts ORDER BY created_at DESC");
    $contacts = $stmt->fetchAll();

    $csv = "Nom,Email,Sujet,Message,Statut,Date\n";
    foreach ($contacts as $c) {
        $csv .= implode(',', [
            htmlspecialchars($c['name'] ?? ''),
            htmlspecialchars($c['email'] ?? ''),
            htmlspecialchars($c['subject'] ?? ''),
            '"' . str_replace('"', '""', ($c['message'] ?? '')) . '"',
            $c['status'] ?? '',
            $c['created_at'] ?? ''
        ]) . "\n";
    }

    $filename = 'contacts_' . date('Y-m-d') . '.csv';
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
