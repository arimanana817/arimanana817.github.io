<?php
// controllers/add_agent.php
session_start();
if(!isset($_SESSION['user_id'])){
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

require_once 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

try {
    // Validation des données
    $required_fields = ['nom_et_prenom', 'mle', 'fonction', 'poste', 'lieu_activite', 'date_service'];
    
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['success' => false, 'message' => "Le champ $field est obligatoire"]);
            exit;
        }
    }

    // Nettoyage des données
    $nom_et_prenom = trim($_POST['nom_et_prenom']);
    $mle = trim($_POST['mle']);
    $fonction = trim($_POST['fonction']);
    $poste = trim($_POST['poste']);
    $lieu_activite = trim($_POST['lieu_activite']);
    $date_service = $_POST['date_service'];
    $status = $_POST['status'] ?? 'actif';
    $photo = $_POST['photo'] ?? null;

    // Vérifier si le matricule existe déjà
    $stmt = $base->prepare("SELECT id FROM agents WHERE mle = ?");
    $stmt->execute([$mle]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Ce matricule existe déjà']);
        exit;
    }

    // Insertion dans la base de données
    $stmt = $base->prepare("
        INSERT INTO agents (mle, nom_et_prenom, fonction, poste, lieu_activite, date_service, status, photo, created_at, updated_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");

    $success = $stmt->execute([
        $mle,
        $nom_et_prenom,
        $fonction,
        $poste,
        $lieu_activite,
        $date_service,
        $status,
        $photo
    ]);

    if ($success) {
        $agent_id = $base->lastInsertId();
        
        // Récupérer les nouvelles statistiques
        $stats = getUpdatedStats($base);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Agent ajouté avec succès!',
            'agent_id' => $agent_id,
            'stats' => $stats
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout de l\'agent']);
    }

} catch (PDOException $e) {
    error_log("Erreur add_agent: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout de l\'agent']);
}

function getUpdatedStats($base) {
    $stats = [];
    
    $stmt = $base->query("SELECT COUNT(*) as total FROM agents");
    $stats['total_agents'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $base->query("SELECT COUNT(*) as actifs FROM agents WHERE status = 'actif'");
    $stats['agents_actifs'] = $stmt->fetch(PDO::FETCH_ASSOC)['actifs'];
    
    $stmt = $base->query("SELECT COUNT(*) as inactifs FROM agents WHERE status = 'inactif'");
    $stats['agents_inactifs'] = $stmt->fetch(PDO::FETCH_ASSOC)['inactifs'];
    
    $stmt = $base->query("SELECT COUNT(*) as divers FROM agents WHERE status IS NULL OR status NOT IN ('actif', 'inactif')");
    $stats['agents_divers'] = $stmt->fetch(PDO::FETCH_ASSOC)['divers'];
    
    return $stats;
}
?>