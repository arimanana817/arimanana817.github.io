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
    $nom_et_prenom = trim($_POST['nom_et_prenom'] ?? '');
    $mle = trim($_POST['mle'] ?? '');
    $fonction = trim($_POST['fonction'] ?? '');
    $poste = trim($_POST['poste'] ?? '');
    $lieu_activite = trim($_POST['lieu_activite'] ?? '');
    $date_service = $_POST['date_service'] ?? '';
    $status = $_POST['status'] ?? 'actif';

    // Validation
    if (empty($agent_id) || empty($nom_et_prenom) || empty($mle)) {
        echo json_encode(['success' => false, 'message' => 'Données manquantes']);
        exit;
    }

    // Vérifier si l'agent existe
    $stmt = $base->prepare("SELECT id FROM agents WHERE id = ?");
    $stmt->execute([$agent_id]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Agent non trouvé']);
        exit;
    }

    // Vérifier si le matricule existe déjà pour un autre agent
    $stmt = $base->prepare("SELECT id FROM agents WHERE mle = ? AND id != ?");
    $stmt->execute([$mle, $agent_id]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Ce matricule est déjà utilisé par un autre agent']);
        exit;
    }

    // Mise à jour
    $stmt = $base->prepare("
        UPDATE agents SET 
        nom_et_prenom = ?, 
        mle = ?, 
        fonction = ?, 
        poste = ?, 
        lieu_activite = ?, 
        date_service = ?, 
        status = ?, 
        updated_at = NOW()
        WHERE id = ?
    ");

    $stmt->execute([
        $nom_et_prenom,
        $mle,
        $fonction,
        $poste,
        $lieu_activite,
        $date_service,
        $status,
        $agent_id
    ]);

    // Récupérer les nouvelles statistiques
    $stats = getAgentStats($base);

    echo json_encode([
        'success' => true,
        'message' => 'Agent modifié avec succès',
        'stats' => $stats
    ]);

} catch (PDOException $e) {
    error_log("Erreur de modification d'agent: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Erreur lors de la modification: ' . $e->getMessage()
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