<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

try {
    $stmt = $base->query("SELECT * FROM feedbacks ORDER BY created_at DESC");
    $feedbacks = $stmt->fetchAll();

    $csv = "Nom complet,Note,Message,Date\n";
    foreach ($feedbacks as $fb) {
        $csv .= implode(',', [
            htmlspecialchars($fb['fullname'] ?? ''),
            $fb['rating'] ?? '',
            '"' . str_replace('"', '""', ($fb['message'] ?? '')) . '"',
            $fb['created_at'] ?? ''
        ]) . "\n";
    }

    $filename = 'feedbacks_' . date('Y-m-d') . '.csv';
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
