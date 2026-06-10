<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("location:login");
}

require_once 'controllers/db.php';

// Récupérer la liste des agents depuis la base de données
try {
    $stmt = $base->query("SELECT * FROM agents ORDER BY created_at DESC");
    $agents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Statistiques basées sur les données réelles
    $stmt = $base->query("SELECT COUNT(*) as total FROM agents");
    $total_agents = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $base->query("SELECT COUNT(*) as actifs FROM agents WHERE status = 'actif'");
    $agents_actifs = $stmt->fetch(PDO::FETCH_ASSOC)['actifs'];
    
    $stmt = $base->query("SELECT COUNT(*) as inactifs FROM agents WHERE status = 'inactif'");
    $agents_inactifs = $stmt->fetch(PDO::FETCH_ASSOC)['inactifs'];
    
    // Compter les agents par lieu d'activité
    $stmt = $base->query("SELECT COUNT(*) as divers FROM agents WHERE status IS NULL OR status NOT IN ('actif', 'inactif')");
    $agents_divers = $stmt->fetch(PDO::FETCH_ASSOC)['divers'];
    
} catch (PDOException $e) {
    $error = "Erreur de chargement des données: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Liste des Agents - I.S.P - Sécurité Professionnelle</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/logo-isp.svg" rel="icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- SweetAlert2 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <style>
    .agent-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .agent-avatar:hover {
        border-color: #4154f1;
        transform: scale(1.05);
    }
    
    .status-badge {
        font-size: 0.75em;
        padding: 0.4em 0.8em;
        border-radius: 20px;
    }
    
    .action-buttons .btn {
        padding: 0.3rem 0.6rem;
        margin: 0 2px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    
    .action-buttons .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .stats-card {
        padding-top: 15px;
        border-left: 4px solid #4154f1;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    .export-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        border-radius: 8px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .export-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
    }
    
    .add-agent-btn {
        background: linear-gradient(135deg, #4154f1 0%, #717ff5 100%);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .add-agent-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(65, 84, 241, 0.3);
    }

    /* Styles pour DataTables */
    .dataTables_wrapper .dataTables_filter input {
        border: 2px solid #e9ecef;
        border-radius: 25px;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }
    
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #4154f1;
        box-shadow: 0 0 0 0.2rem rgba(65, 84, 241, 0.25);
        outline: none;
    }
    
    .dataTables_wrapper .dataTables_length select {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 0.3rem;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        margin: 0 2px;
        transition: all 0.3s ease;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #4154f1 !important;
        color: white !important;
        transform: translateY(-2px);
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #4154f1 0%, #717ff5 100%) !important;
        border-color: #4154f1 !important;
        color: white !important;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .action-buttons .btn {
            margin: 2px 0;
            display: block;
            width: 100%;
        }
        
        .agent-avatar {
            width: 40px;
            height: 40px;
        }
    }


    /* Animation de succès */
.success-animation {
    margin: 0 auto;
}

.checkmark {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: block;
    stroke-width: 2;
    stroke: #4bb71b;
    stroke-miterlimit: 10;
    box-shadow: inset 0px 0px 0px #4bb71b;
    animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
}

.checkmark__circle {
    stroke-dasharray: 166;
    stroke-dashoffset: 166;
    stroke-width: 2;
    stroke-miterlimit: 10;
    stroke: #4bb71b;
    fill: none;
    animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
}

.checkmark__check {
    transform-origin: 50% 50%;
    stroke-dasharray: 48;
    stroke-dashoffset: 48;
    animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
}

.checkmark__animate .checkmark__circle {
    animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
}

.checkmark__animate .checkmark__check {
    animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
}

@keyframes stroke {
    100% {
        stroke-dashoffset: 0;
    }
}

@keyframes scale {
    0%, 100% {
        transform: none;
    }
    50% {
        transform: scale3d(1.1, 1.1, 1);
    }
}

@keyframes fill {
    100% {
        box-shadow: inset 0px 0px 0px 30px #4bb71b;
    }
}

/* Animation des cartes de statistiques */
.stats-card {
    transition: all 0.3s ease;
}

/* Style pour la validation Bootstrap */
.was-validated .form-control:invalid {
    border-color: #dc3545;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 3.6.4.4.4-.4'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

.was-validated .form-control:valid {
    border-color: #198754;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

/* Animation de succès */
.success-animation {
    margin: 0 auto;
}

.checkmark {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: block;
    stroke-width: 2;
    stroke: #4bb71b;
    stroke-miterlimit: 10;
    box-shadow: inset 0px 0px 0px #4bb71b;
    animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
}

.checkmark__circle {
    stroke-dasharray: 166;
    stroke-dashoffset: 166;
    stroke-width: 2;
    stroke-miterlimit: 10;
    stroke: #4bb71b;
    fill: none;
    animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
}

.checkmark__check {
    transform-origin: 50% 50%;
    stroke-dasharray: 48;
    stroke-dashoffset: 48;
    animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
}

.checkmark__animate .checkmark__circle {
    animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
}

.checkmark__animate .checkmark__check {
    animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
}

@keyframes stroke {
    100% {
        stroke-dashoffset: 0;
    }
}

@keyframes scale {
    0%, 100% {
        transform: none;
    }
    50% {
        transform: scale3d(1.1, 1.1, 1);
    }
}

@keyframes fill {
    100% {
        box-shadow: inset 0px 0px 0px 30px #4bb71b;
    }
}

/* Animation des cartes de statistiques */
.stats-card {
    transition: all 0.3s ease;
}

/* Style pour la validation Bootstrap */
.was-validated .form-control:invalid {
    border-color: #dc3545;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 3.6.4.4.4-.4'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

.was-validated .form-control:valid {
    border-color: #198754;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

.was-validated .form-select:invalid {
    border-color: #dc3545;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 3.6.4.4.4-.4'/%3e%3c/svg%3e"), url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
    background-position: right calc(0.375em + 0.1875rem) center, right 0.75rem center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem), 16px 12px;
}

.was-validated .form-select:valid {
    border-color: #198754;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e"), url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
    background-position: right calc(0.375em + 0.1875rem) center, right 0.75rem center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem), 16px 12px;
}

/* Amélioration des spinners */
.spinner-border {
    animation-duration: 0.75s;
}

/* Styles pour les modales SweetAlert2 améliorées */
.swal2-popup {
    border-radius: 15px !important;
}

.swal2-title {
    font-size: 1.5rem !important;
    font-weight: 600 !important;
}

.swal2-html-container {
    font-size: 1rem !important;
}

/* Animation pour les boutons d'action */
.action-buttons .btn {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.action-buttons .btn:hover {
    transform: translateY(-2px) scale(1.05) !important;
    box-shadow: 0 6px 12px rgba(0,0,0,0.15) !important;
}
  </style>
</head>

<body>

  <?php include_once 'Partials/navbar.php' ?>
  <?php include_once 'Partials/sidebar.php' ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Gestion des Agents</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
          <li class="breadcrumb-item active">Liste des Agents</li>
        </ol>
      </nav>
    </div>

    <?php if(isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-octagon me-1"></i>
      <?php echo $error; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          
          <!-- Cartes de statistiques -->
          <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
              <div class="card stats-card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary">
                      <i class="bi bi-people"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($total_agents, 0, ',', ' '); ?></h6>
                      <span class="text-muted small">Agents Totaux</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <div class="card stats-card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success p-2">
                      <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($agents_actifs, 0, ',', ' '); ?></h6>
                      <span class="text-muted small">Agents Actifs</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <div class="card stats-card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning">
                      <i class="bi bi-pause-circle"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($agents_inactifs, 0, ',', ' '); ?></h6>
                      <span class="text-muted small">Agents Inactifs</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <div class="card stats-card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-info">
                      <i class="bi bi-three-dots"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($agents_divers, 0, ',', ' '); ?></h6>
                      <span class="text-muted small">Autres Statuts</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Section Actions -->
          <div class="row mb-4">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Liste des Agents</h5>
                <div>
                  <button class="btn add-agent-btn me-2" onclick="addNewAgent()">
                    <i class="bi bi-plus-circle me-1"></i>Nouvel Agent
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Tableau des Agents avec DataTables -->
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-borderless datatable">
                  <thead>
                    <tr>
                      <th>Photo</th>
                      <th>Nom & Prénom</th>
                      <th>Matricule</th>
                      <th>Fonction</th>
                      <th>Poste</th>
                      <th>Lieu d'activité</th>
                      <th>Date de service</th>
                      <th>Statut</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($agents as $agent): ?>
                    <tr>
                      <td>
                        <img src="<?php echo !empty($agent['photo']) ? htmlspecialchars($agent['photo']) : '../assets/img/about.png'; ?>" 
                             alt="<?php echo htmlspecialchars($agent['nom_et_prenom']); ?>" 
                             class="agent-avatar"
                             onerror="this.src='assets/img/default-avatar.jpg'">
                      </td>
                      <td>
                        <strong><?php echo htmlspecialchars($agent['nom_et_prenom']); ?></strong>
                      </td>
                      <td>
                        <span class="badge bg-secondary"><?php echo htmlspecialchars($agent['mle']); ?></span>
                      </td>
                      <td>
                        <?php echo htmlspecialchars($agent['fonction']); ?>
                      </td>
                      <td>
                        <?php echo htmlspecialchars($agent['poste']); ?>
                      </td>
                      <td>
                        <?php echo htmlspecialchars($agent['lieu_activite']); ?>
                      </td>
                      <td>
                        <small><?php echo date('d/m/Y', strtotime($agent['date_service'])); ?></small>
                      </td>
                      <td>
                        <?php 
                        $status_config = [
                          'actif' => ['success', 'Actif'],
                          'inactif' => ['secondary', 'Inactif'],
                          'conge' => ['warning', 'Congé'],
                          'mission' => ['info', 'En mission']
                        ];
                        $status = $agent['status'] ? ($status_config[$agent['status']] ?? ['secondary', 'Inconnu']) : ['light', 'Non défini'];
                        ?>
                        <span class="badge bg-<?php echo $status[0]; ?> status-badge"><?php echo $status[1]; ?></span>
                      </td>
                      <td>
                        <div class="action-buttons">
                          <button type="button" class="btn btn-outline-primary btn-sm" 
                                  onclick="viewAgent(<?php echo $agent['id']; ?>, '<?php echo htmlspecialchars($agent['nom_et_prenom']); ?>')"
                                  title="Voir détails">
                            <i class="bi bi-eye"></i>
                          </button>
                          <button type="button" class="btn btn-outline-warning btn-sm" 
                                  onclick="editAgent(<?php echo $agent['id']; ?>, '<?php echo htmlspecialchars($agent['nom_et_prenom']); ?>')"
                                  title="Modifier">
                            <i class="bi bi-pencil"></i>
                          </button>
                          <button type="button" class="btn btn-outline-danger btn-sm" 
                                  onclick="deleteAgent(<?php echo $agent['id']; ?>, '<?php echo htmlspecialchars($agent['nom_et_prenom']); ?>')"
                                  title="Supprimer">
                            <i class="bi bi-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($agents)): ?>
                    <tr>
                      <td colspan="9" class="text-center text-muted py-4">
                        <i class="bi bi-people display-4 d-block mb-2"></i>
                        Aucun agent trouvé
                      </td>
                    </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

  </main>

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>I.S.P Sécurité Professionnelle</span></strong>. Tous droits réservés
    </div>
  </footer>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>
  
  <script>
    // Initialisation de DataTables
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser DataTables avec les options de personnalisation
        new simpleDatatables.DataTable('.datatable', {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            perPageSelect: [5, 10, 15, 20, 25],
            labels: {
                placeholder: "Rechercher...",
                perPage: "{select} entrées par page",
                noRows: "Aucune donnée trouvée",
                info: "Affichage de {start} à {end} sur {rows} entrées",
                noResults: "Aucun résultat correspondant trouvé"
            }
        });
    });

    // Fonction pour afficher les détails d'un agent
    function viewAgent(agentId, agentName) {
        fetch(`controllers/get_agent.php?agent_id=${agentId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const agent = data.agent;
                    const status_config = {
                        'actif': ['success', 'Actif'],
                        'inactif': ['secondary', 'Inactif'],
                        'conge': ['warning', 'Congé'],
                        'mission': ['info', 'En mission']
                    };
                    const status = agent.status ? (status_config[agent.status] || ['secondary', 'Inconnu']) : ['light', 'Non défini'];
                    
                    Swal.fire({
                        title: 'Détails de l\'Agent',
                        html: `
                            <div class="text-start">
                                <div class="text-center mb-3">
                                    <img src="${agent.photo || 'assets/img/default-avatar.jpg'}" alt="${agent.nom_et_prenom}" 
                                         class="agent-avatar" style="width: 80px; height: 80px;"
                                         onerror="this.src='assets/img/default-avatar.jpg'">
                                    <h5 class="mt-2">${agent.nom_et_prenom}</h5>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <p><strong>ID:</strong> ${agent.id}</p>
                                        <p><strong>Matricule:</strong> ${agent.mle}</p>
                                        <p><strong>Fonction:</strong> ${agent.fonction || 'Non spécifié'}</p>
                                        <p><strong>Poste:</strong> ${agent.poste || 'Non spécifié'}</p>
                                    </div>
                                    <div class="col-6">
                                        <p><strong>Lieu:</strong> ${agent.lieu_activite || 'Non spécifié'}</p>
                                        <p><strong>Statut:</strong> <span class="badge bg-${status[0]}">${status[1]}</span></p>
                                        <p><strong>Date service:</strong> ${agent.date_service ? new Date(agent.date_service).toLocaleDateString('fr-FR') : 'Non spécifié'}</p>
                                        <p><strong>Créé le:</strong> ${new Date(agent.created_at).toLocaleDateString('fr-FR')}</p>
                                    </div>
                                </div>
                            </div>
                        `,
                        icon: 'info',
                        confirmButtonText: 'Fermer',
                        confirmButtonColor: '#4154f1',
                        width: 600
                    });
                } else {
                    Swal.fire('Erreur', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                Swal.fire('Erreur', 'Une erreur est survenue lors du chargement des données', 'error');
            });
    }

    // Fonction pour modifier un agent
    function editAgent(agentId, agentName) {
        fetch(`controllers/get_agent.php?agent_id=${agentId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const agent = data.agent;
                    
                    Swal.fire({
                        title: 'Modifier l\'Agent',
                        html: `
                            <form id="editAgentForm">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="editNomPrenom" class="form-label">Nom & Prénom *</label>
                                        <input type="text" class="form-control" id="editNomPrenom" value="${agent.nom_et_prenom}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editMatricule" class="form-label">Matricule *</label>
                                        <input type="text" class="form-control" id="editMatricule" value="${agent.mle}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editFonction" class="form-label">Fonction</label>
                                        <select class="form-control" id="editFonction">
                                            <option value="">Sélectionnez une fonction</option>
                                            <option value="Agent de sécurité" ${agent.fonction === 'Agent de sécurité' ? 'selected' : ''}>Agent de sécurité</option>
                                            <option value="SUPERVISEUR" ${agent.fonction === 'SUPERVISEUR' ? 'selected' : ''}>SUPERVISEUR</option>
                                            <option value="CONTROLEUR/SUPERVISEUR" ${agent.fonction === 'CONTROLEUR/SUPERVISEUR' ? 'selected' : ''}>CONTROLEUR/SUPERVISEUR</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editPoste" class="form-label">Poste</label>
                                        <select class="form-control" id="editPoste">
                                            <option value="">Sélectionnez un poste</option>
                                            <option value="COTE PISTE" ${agent.poste === 'COTE PISTE' ? 'selected' : ''}>Côte Piste</option>
                                            <option value="ANNEXE" ${agent.poste === 'ANNEXE' ? 'selected' : ''}>Annexe</option>
                                            <option value="COTE VILLE" ${agent.poste === 'COTE VILLE' ? 'selected' : ''}>Côte Ville</option>
                                            <option value="TOUTE POSTE" ${agent.poste === 'TOUTE POSTE' ? 'selected' : ''}>Toute Poste</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editLieu" class="form-label">Lieu d'activité</label>
                                        <select class="form-control" id="editLieu">
                                            <option value="">Sélectionnez un lieu</option>
                                            <option value="Ivato" ${agent.lieu_activite === 'Ivato' ? 'selected' : ''}>Ivato</option>
                                            <option value="Mato" ${agent.lieu_activite === 'Mato' ? 'selected' : ''}>Mato</option>
                                            <option value="Nato" ${agent.lieu_activite === 'Nato' ? 'selected' : ''}>Nato</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editDateService" class="form-label">Date de service</label>
                                        <input type="date" class="form-control" id="editDateService" value="${agent.date_service || ''}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editStatus" class="form-label">Statut</label>
                                        <select class="form-control" id="editStatus">
                                            <option value="actif" ${agent.status === 'actif' ? 'selected' : ''}>Actif</option>
                                            <option value="inactif" ${agent.status === 'inactif' ? 'selected' : ''}>Inactif</option>
                                            <option value="conge" ${agent.status === 'conge' ? 'selected' : ''}>Congé</option>
                                            <option value="mission" ${agent.status === 'mission' ? 'selected' : ''}>En mission</option>
                                        </select>
                                    </div>
                                </div>
                            </form>
                        `,
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonText: 'Enregistrer',
                        cancelButtonText: 'Annuler',
                        confirmButtonColor: '#4154f1',
                        preConfirm: () => {
                            const nomPrenom = document.getElementById('editNomPrenom').value;
                            const matricule = document.getElementById('editMatricule').value;
                            
                            if (!nomPrenom || !matricule) {
                                Swal.showValidationMessage('Veuillez remplir tous les champs obligatoires');
                                return false;
                            }
                            
                            return { 
                                agent_id: agentId,
                                nomPrenom, 
                                matricule,
                                fonction: document.getElementById('editFonction').value,
                                poste: document.getElementById('editPoste').value,
                                lieu: document.getElementById('editLieu').value,
                                dateService: document.getElementById('editDateService').value,
                                status: document.getElementById('editStatus').value
                            };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            updateAgent(result.value);
                        }
                    });
                } else {
                    Swal.fire('Erreur', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                Swal.fire('Erreur', 'Une erreur est survenue lors du chargement des données', 'error');
            });
    }

    // Fonction pour mettre à jour un agent via AJAX
    function updateAgent(formData) {
        const data = new FormData();
        data.append('agent_id', formData.agent_id);
        data.append('nom_et_prenom', formData.nomPrenom);
        data.append('mle', formData.matricule);
        data.append('fonction', formData.fonction);
        data.append('poste', formData.poste);
        data.append('lieu_activite', formData.lieu);
        data.append('date_service', formData.dateService);
        data.append('status', formData.status);

        Swal.fire({
            title: 'Modification en cours...',
            html: `
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p>Mise à jour de l'agent en cours</p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('controllers/update_agent.php', {
            method: 'POST',
            body: data
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    title: 'Succès!',
                    html: `
                        <div class="text-center">
                            <div class="success-animation mb-3">
                                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52" width="52" height="52">
                                    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                                    <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                                </svg>
                            </div>
                            <h5 class="text-success">Agent modifié avec succès!</h5>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'Fermer',
                    confirmButtonColor: '#28a745',
                    didOpen: () => {
                        const checkmark = document.querySelector('.checkmark');
                        if (checkmark) {
                            checkmark.classList.add('checkmark__animate');
                        }
                    }
                }).then(() => {
                    // Mettre à jour les statistiques
                    if (data.stats) {
                        updateStats(data.stats);
                    }
                    // Recharger le tableau
                    reloadDataTable();
                });
            } else {
                Swal.fire('Erreur', data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            Swal.fire('Erreur', 'Une erreur réseau est survenue', 'error');
        });
    }

    // Fonction pour supprimer un agent
    function deleteAgent(agentId, agentName) {
        Swal.fire({
            title: 'Confirmer la suppression',
            html: `Êtes-vous sûr de vouloir supprimer l'agent <strong>"${agentName}"</strong> ?<br><small class="text-danger">Cette action est irréversible!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, supprimer!',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                const data = new FormData();
                data.append('agent_id', agentId);

                Swal.fire({
                    title: 'Suppression...',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-danger mb-3" role="status">
                                <span class="visually-hidden">Suppression...</span>
                            </div>
                            <p>Suppression de l'agent en cours</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });

                fetch('controllers/delete_agent.php', {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Supprimé!',
                            html: `L'agent <strong>"${data.agent_name}"</strong> a été supprimé avec succès`,
                            icon: 'success',
                            confirmButtonColor: '#dc3545'
                        }).then(() => {
                            // Mettre à jour les statistiques
                            if (data.stats) {
                                updateStats(data.stats);
                            }
                            // Recharger le tableau
                            reloadDataTable();
                        });
                    } else {
                        Swal.fire('Erreur', data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    Swal.fire('Erreur', 'Une erreur réseau est survenue', 'error');
                });
            }
        });
    }

    // Fonction pour ajouter un nouvel agent
    function addNewAgent() {
        Swal.fire({
            title: 'Ajouter un Nouvel Agent',
            html: `
                <form id="addAgentForm" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="newNomPrenom" class="form-label">Nom & Prénom *</label>
                            <input type="text" class="form-control" id="newNomPrenom" required>
                            <div class="invalid-feedback">Veuillez saisir le nom et prénom.</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="newMatricule" class="form-label">Matricule *</label>
                            <input type="text" class="form-control" id="newMatricule" required>
                            <div class="invalid-feedback">Veuillez saisir le matricule.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="newFonction" class="form-label">Fonction *</label>
                            <select class="form-control" id="newFonction" required>
                                <option value="">Sélectionnez une fonction</option>
                                <option value="Agent de sécurité">Agent de sécurité</option>
                                <option value="SUPERVISEUR">SUPERVISEUR</option>
                                <option value="CONTROLEUR/SUPERVISEUR">CONTROLEUR/SUPERVISEUR</option>
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner une fonction.</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="newPoste" class="form-label">Poste *</label>
                            <select class="form-control" id="newPoste" required>
                                <option value="">Sélectionnez un poste</option>
                                <option value="COTE PISTE">Côte Piste</option>
                                <option value="ANNEXE">Annexe</option>
                                <option value="COTE VILLE">Côte Ville</option>
                                <option value="TOUTE POSTE">Toute Poste</option>
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner un poste.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="newLieu" class="form-label">Lieu d'activité *</label>
                            <select class="form-control" id="newLieu" required>
                                <option value="">Sélectionnez un lieu</option>
                                <option value="Ivato">Ivato</option>
                                <option value="Mato">Mato</option>
                                <option value="Nato">Nato</option>
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner un lieu.</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="newDateService" class="form-label">Date de service *</label>
                            <input type="date" class="form-control" id="newDateService" required>
                            <div class="invalid-feedback">Veuillez sélectionner une date.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="newStatus" class="form-label">Statut *</label>
                            <select class="form-control" id="newStatus" required>
                                <option value="actif">Actif</option>
                                <option value="inactif">Inactif</option>
                                <option value="conge">Congé</option>
                                <option value="mission">En mission</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-text">Les champs marqués d'un * sont obligatoires.</div>
                        </div>
                    </div>
                </form>
            `,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Ajouter l\'agent',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#4154f1',
            cancelButtonColor: '#6c757d',
            width: '600px',
            backdrop: true,
            didOpen: () => {
                // Focus sur le premier champ
                document.getElementById('newNomPrenom').focus();
                
                // Validation Bootstrap
                const form = document.getElementById('addAgentForm');
                form.addEventListener('submit', (e) => e.preventDefault());
            },
            preConfirm: () => {
                const form = document.getElementById('addAgentForm');
                
                // Validation manuelle
                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    Swal.showValidationMessage('Veuillez remplir tous les champs obligatoires correctement.');
                    return false;
                }

                const nomPrenom = document.getElementById('newNomPrenom').value;
                const matricule = document.getElementById('newMatricule').value;
                const fonction = document.getElementById('newFonction').value;
                const poste = document.getElementById('newPoste').value;
                const lieu = document.getElementById('newLieu').value;
                const dateService = document.getElementById('newDateService').value;
                const status = document.getElementById('newStatus').value;

                return { 
                    nomPrenom, 
                    matricule, 
                    fonction, 
                    poste, 
                    lieu, 
                    dateService, 
                    status 
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = result.value;
                
                // Afficher l'animation de chargement
                Swal.fire({
                    title: 'Ajout en cours...',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                            <p>Création de l'agent en cours</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        // Envoyer la requête AJAX
                        addAgentAjax(formData);
                    }
                });
            }
        });
    }

    // Fonction pour ajouter un agent via AJAX
    function addAgentAjax(formData) {
        // Créer FormData pour l'envoi
        const data = new FormData();
        data.append('nom_et_prenom', formData.nomPrenom);
        data.append('mle', formData.matricule);
        data.append('fonction', formData.fonction);
        data.append('poste', formData.poste);
        data.append('lieu_activite', formData.lieu);
        data.append('date_service', formData.dateService);
        data.append('status', formData.status);

        fetch('controllers/add_agent.php', {
            method: 'POST',
            body: data
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Succès - Afficher une notification attractive
                Swal.fire({
                    title: 'Succès!',
                    html: `
                        <div class="text-center">
                            <div class="success-animation mb-3">
                                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52" width="52" height="52">
                                    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                                    <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                                </svg>
                            </div>
                            <h5 class="text-success">Agent créé avec succès!</h5>
                            <p class="text-muted">Matricule: <strong>${formData.matricule}</strong></p>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'Fermer',
                    confirmButtonColor: '#28a745',
                    showCancelButton: true,
                    cancelButtonText: 'Voir la liste',
                    didOpen: () => {
                        // Animation du checkmark
                        const checkmark = document.querySelector('.checkmark');
                        if (checkmark) {
                            checkmark.classList.add('checkmark__animate');
                        }
                    }
                }).then((result) => {
                    if (result.dismiss === Swal.DismissReason.cancel) {
                        // Rediriger vers la liste
                        window.location.href = 'liste_agents';
                    } else {
                        // Mettre à jour les statistiques
                        if (data.stats) {
                            updateStats(data.stats);
                        }
                        // Recharger DataTables
                        reloadDataTable();
                        // Réinitialiser le formulaire pour un nouvel ajout
                        setTimeout(() => {
                            addNewAgent();
                        }, 1000);
                    }
                });
            } else {
                // Erreur
                Swal.fire({
                    title: 'Erreur!',
                    text: data.message,
                    icon: 'error',
                    confirmButtonText: 'Modifier',
                    confirmButtonColor: '#dc3545',
                    showCancelButton: true,
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Réouvrir le formulaire avec les données précédentes
                        addNewAgent();
                    }
                });
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            Swal.fire({
                title: 'Erreur réseau!',
                text: 'Une erreur est survenue lors de l\'ajout de l\'agent.',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc3545'
            });
        });
    }

    // Fonction pour mettre à jour les statistiques
    function updateStats(stats) {
        const statCards = document.querySelectorAll('.stats-card h6');
        if (statCards.length >= 4) {
            statCards[0].textContent = stats.total_agents.toLocaleString();
            statCards[1].textContent = stats.agents_actifs.toLocaleString();
            statCards[2].textContent = stats.agents_inactifs.toLocaleString();
            statCards[3].textContent = stats.agents_divers.toLocaleString();
        }
        
        // Animation des cartes
        const cards = document.querySelectorAll('.stats-card');
        cards.forEach(card => {
            card.style.transform = 'scale(1.05)';
            setTimeout(() => {
                card.style.transform = 'scale(1)';
            }, 300);
        });
    }

    // Fonction pour recharger DataTables
    function reloadDataTable() {
        // Pour recharger les données, on peut simplement recharger la page
        // ou faire une requête AJAX pour mettre à jour le tableau
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }

    function exportAgents() {
        Swal.fire({
            title: 'Exporter les données',
            text: 'Choisissez le format d\'exportation',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Excel',
            cancelButtonText: 'PDF',
            showDenyButton: true,
            denyButtonText: 'CSV'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Export Excel',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-success mb-3" role="status">
                                <span class="visually-hidden">Génération...</span>
                            </div>
                            <p>Génération du fichier Excel en cours...</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        // Simulation de génération
                        setTimeout(() => {
                            Swal.fire({
                                title: 'Export réussi!',
                                text: 'Le fichier Excel a été généré avec succès.',
                                icon: 'success',
                                confirmButtonText: 'Télécharger',
                                confirmButtonColor: '#28a745'
                            });
                        }, 2000);
                    }
                });
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire({
                    title: 'Export PDF',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-danger mb-3" role="status">
                                <span class="visually-hidden">Génération...</span>
                            </div>
                            <p>Génération du fichier PDF en cours...</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        // Simulation de génération
                        setTimeout(() => {
                            Swal.fire({
                                title: 'Export réussi!',
                                text: 'Le fichier PDF a été généré avec succès.',
                                icon: 'success',
                                confirmButtonText: 'Télécharger',
                                confirmButtonColor: '#28a745'
                            });
                        }, 2000);
                    }
                });
            } else if (result.isDenied) {
                Swal.fire({
                    title: 'Export CSV',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-info mb-3" role="status">
                                <span class="visually-hidden">Génération...</span>
                            </div>
                            <p>Génération du fichier CSV en cours...</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        // Simulation de génération
                        setTimeout(() => {
                            Swal.fire({
                                title: 'Export réussi!',
                                text: 'Le fichier CSV a été généré avec succès.',
                                icon: 'success',
                                confirmButtonText: 'Télécharger',
                                confirmButtonColor: '#28a745'
                            });
                        }, 2000);
                    }
                });
            }
        });
    }

    // Gestion des erreurs globales
    window.addEventListener('error', function(e) {
        console.error('Erreur JavaScript:', e.error);
    });

    // Amélioration de l'UX pour les formulaires
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-focus sur les champs de recherche
        const searchInput = document.querySelector('.dataTables_filter input');
        if (searchInput) {
            searchInput.setAttribute('placeholder', 'Rechercher un agent...');
        }

        // Amélioration des tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

</body>
</html>
