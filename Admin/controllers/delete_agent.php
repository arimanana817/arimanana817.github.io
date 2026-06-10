<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

try {
    $agent_id = $_POST['agent_id'] ?? '';

    if (empty($agent_id)) {
        echo json_encode(['success' => false, 'message' => 'ID agent manquant']);
        exit;
    }

    // Vérifier si l'agent existe
    $stmt = $base->prepare("SELECT nom_et_prenom FROM agents WHERE id = ?");
    $stmt->execute([$agent_id]);
    $agent = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$agent) {
        echo json_encode(['success' => false, 'message' => 'Agent non trouvé']);
        exit;
    }

    // Suppression
    $stmt = $base->prepare("DELETE FROM agents WHERE id = ?");
    $stmt->execute([$agent_id]);

    // Récupérer les nouvelles statistiques
    $stats = getAgentStats($base);

    echo json_encode([
        'success' => true,
        'message' => 'Agent supprimé avec succès',
        'agent_name' => $agent['nom_et_prenom'],
        'stats' => $stats
    ]);

} catch (PDOException $e) {
    error_log("Erreur de suppression d'agent: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
    ]);
}

function getAgentStats($pdo) {
    $stats = [];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM agents");
    $stats['total_agents'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as actifs FROM agents WHERE status = 'actif'");
    $stats['agents_actifs'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['actifs'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as inactifs FROM agents WHERE status = 'inactif'");
    $stats['agents_inactifs'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['inactifs'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as divers FROM agents WHERE status IS NULL OR status NOT IN ('actif', 'inactif')");
    $stats['agents_divers'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['divers'];
    
    return $stats;
}
?>