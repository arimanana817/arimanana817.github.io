<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("location:login");
}

require_once 'controllers/db.php';

// Récupérer la liste des feedbacks depuis la base de données
try {
    $stmt = $base->query("SELECT * FROM feedbacks ORDER BY created_at DESC");
    $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Statistiques basées sur les données réelles
    $stmt = $base->query("SELECT COUNT(*) as total FROM feedbacks");
    $total_feedbacks = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $base->query("SELECT COUNT(*) as particuliers FROM feedbacks WHERE user_type = 'particulier'");
    $feedbacks_particuliers = $stmt->fetch(PDO::FETCH_ASSOC)['particuliers'];
    
    $stmt = $base->query("SELECT COUNT(*) as entreprises FROM feedbacks WHERE user_type = 'entreprise'");
    $feedbacks_entreprises = $stmt->fetch(PDO::FETCH_ASSOC)['entreprises'];
    
    $stmt = $base->query("SELECT COUNT(*) as autres FROM feedbacks WHERE user_type = 'autre'");
    $feedbacks_autres = $stmt->fetch(PDO::FETCH_ASSOC)['autres'];
    
    // Note moyenne
    $stmt = $base->query("SELECT AVG(rating) as moyenne FROM feedbacks");
    $note_moyenne = $stmt->fetch(PDO::FETCH_ASSOC)['moyenne'];
    
} catch (PDOException $e) {
    $error = "Erreur de chargement des données: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Gestion des Avis - I.S.P - Sécurité Professionnelle</title>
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
    .user-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e9ecef;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 18px;
    }
    
    .rating-stars {
        color: #ffc107;
        font-size: 16px;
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
    
    .add-feedback-btn {
        background: linear-gradient(135deg, #4154f1 0%, #717ff5 100%);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .add-feedback-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(65, 84, 241, 0.3);
    }

    .feedback-text {
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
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

    /* Responsive design */
    @media (max-width: 768px) {
        .action-buttons .btn {
            margin: 2px 0;
            display: block;
            width: 100%;
        }
        
        .feedback-text {
            max-width: 150px;
        }
    }
  </style>
</head>

<body>

  <?php include_once 'Partials/navbar.php' ?>
  <?php include_once 'Partials/sidebar.php' ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Gestion des Avis Clients</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
          <li class="breadcrumb-item active">Avis Clients</li>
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
                      <i class="bi bi-chat-quote"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($total_feedbacks, 0, ',', ' '); ?></h6>
                      <span class="text-muted small">Avis Totaux</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <div class="card stats-card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success">
                      <i class="bi bi-person"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($feedbacks_particuliers, 0, ',', ' '); ?></h6>
                      <span class="text-muted small">Particuliers</span>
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
                      <i class="bi bi-building"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($feedbacks_entreprises, 0, ',', ' '); ?></h6>
                      <span class="text-muted small">Entreprises</span>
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
                      <i class="bi bi-star"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($note_moyenne, 1, ',', ' '); ?>/10</h6>
                      <span class="text-muted small">Note Moyenne</span>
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
                <h5 class="card-title mb-0">Liste des Avis Clients</h5>
                <div>
                  <button class="btn add-feedback-btn me-2" onclick="addNewFeedback()">
                    <i class="bi bi-plus-circle me-1"></i>Nouvel Avis
                  </button>
                  <button class="btn export-btn" onclick="exportFeedbacks()">
                    <i class="bi bi-download me-1"></i>Exporter
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Tableau des Feedbacks avec DataTables -->
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-borderless datatable">
                  <thead>
                    <tr>
                      <th>Utilisateur</th>
                      <th>Type</th>
                      <th>Email/Entreprise</th>
                      <th>Domaine</th>
                      <th>Avis</th>
                      <th>Note</th>
                      <th>Date</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($feedbacks as $feedback): ?>
                    <tr>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="user-avatar me-3">
                            <?php echo strtoupper(substr($feedback['fullname'], 0, 1)); ?>
                          </div>
                          <div>
                            <strong><?php echo htmlspecialchars($feedback['fullname']); ?></strong>
                            <?php if(!empty($feedback['position'])): ?>
                              <br><small class="text-muted"><?php echo htmlspecialchars($feedback['position']); ?></small>
                            <?php endif; ?>
                          </div>
                        </div>
                      </td>
                      <td>
                        <?php 
                        $types = [
                          'particulier' => ['primary', 'Particulier'],
                          'entreprise' => ['success', 'Entreprise'],
                          'autre' => ['warning', 'Autre']
                        ];
                        $type = $types[$feedback['user_type']] ?? ['secondary', 'Inconnu'];
                        ?>
                        <span class="badge bg-<?php echo $type[0]; ?>"><?php echo $type[1]; ?></span>
                      </td>
                      <td>
                        <?php if(!empty($feedback['email'])): ?>
                          <small><?php echo htmlspecialchars($feedback['email']); ?></small>
                        <?php elseif(!empty($feedback['company'])): ?>
                          <small><?php echo htmlspecialchars($feedback['company']); ?></small>
                        <?php else: ?>
                          <small class="text-muted">Non spécifié</small>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if(!empty($feedback['domain'])): ?>
                          <span class="badge bg-info"><?php echo htmlspecialchars($feedback['domain']); ?></span>
                        <?php else: ?>
                          <small class="text-muted">-</small>
                        <?php endif; ?>
                      </td>
                      <td>
                        <div class="feedback-text" title="<?php echo htmlspecialchars($feedback['feedback']); ?>">
                          <?php echo htmlspecialchars($feedback['feedback']); ?>
                        </div>
                      </td>
                      <td>
                        <div class="d-flex align-items-center">
                          <span class="rating-stars me-2">
                            <?php 
                            $rating = $feedback['rating'];
                            ?>
                          </span>
                          <strong class="text-warning"><?php echo $rating; ?>/10</strong>
                        </div>
                      </td>
                      <td>
                        <small><?php echo date('d/m/Y H:i', strtotime($feedback['created_at'])); ?></small>
                      </td>
                      <td>
                        <div class="action-buttons">
                          <button type="button" class="btn btn-outline-primary btn-sm" 
                                  onclick="viewFeedback(<?php echo $feedback['id']; ?>, '<?php echo htmlspecialchars($feedback['fullname']); ?>')"
                                  title="Voir détails">
                            <i class="bi bi-eye"></i>
                          </button>
                          <button type="button" class="btn btn-outline-warning btn-sm" 
                                  onclick="editFeedback(<?php echo $feedback['id']; ?>, '<?php echo htmlspecialchars($feedback['fullname']); ?>')"
                                  title="Modifier">
                            <i class="bi bi-pencil"></i>
                          </button>
                          <button type="button" class="btn btn-outline-danger btn-sm" 
                                  onclick="deleteFeedback(<?php echo $feedback['id']; ?>, '<?php echo htmlspecialchars($feedback['fullname']); ?>')"
                                  title="Supprimer">
                            <i class="bi bi-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($feedbacks)): ?>
                    <tr>
                      <td colspan="8" class="text-center text-muted py-4">
                        <i class="bi bi-chat-quote display-4 d-block mb-2"></i>
                        Aucun avis trouvé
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

    // Fonction pour afficher les détails d'un feedback
    function viewFeedback(feedbackId, userName) {
        fetch(`controllers/get_feedback.php?feedback_id=${feedbackId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const feedback = data.feedback;
                    const types = {
                        'particulier': ['primary', 'Particulier'],
                        'entreprise': ['success', 'Entreprise'],
                        'autre': ['warning', 'Autre']
                    };
                    const type = types[feedback.user_type] || ['secondary', 'Inconnu'];
                    
                    // Générer les étoiles
                    let stars = '';
                    for(let i = 1; i <= 10; i++) {
                        if(i <= feedback.rating) {
                            stars += '<i class="bi bi-star-fill text-warning"></i>';
                        } else {
                            stars += '<i class="bi bi-star text-muted"></i>';
                        }
                    }
                    
                    Swal.fire({
                        title: 'Détails de l\'Avis',
                        html: `
                            <div class="text-start">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="user-avatar me-3">
                                        ${feedback.fullname.charAt(0).toUpperCase()}
                                    </div>
                                    <div>
                                        <h5 class="mb-1">${feedback.fullname}</h5>
                                        <span class="badge bg-${type[0]}">${type[1]}</span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <strong>Email:</strong><br>
                                        <span class="text-muted">${feedback.email || 'Non spécifié'}</span>
                                    </div>
                                    <div class="col-6">
                                        <strong>Entreprise:</strong><br>
                                        <span class="text-muted">${feedback.company || 'Non spécifié'}</span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <strong>Poste:</strong><br>
                                        <span class="text-muted">${feedback.position || 'Non spécifié'}</span>
                                    </div>
                                    <div class="col-6">
                                        <strong>Domaine:</strong><br>
                                        <span class="text-muted">${feedback.domain || 'Non spécifié'}</span>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Note:</strong><br>
                                    <div class="rating-stars">
                                        ${stars}
                                    </div>
                                    <strong class="text-warning">${feedback.rating}/10</strong>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Avis:</strong>
                                    <div class="border p-3 rounded bg-light">
                                        ${feedback.feedback}
                                    </div>
                                </div>
                                
                                <div class="text-muted small">
                                    <i class="bi bi-clock me-1"></i>
                                    Créé le ${new Date(feedback.created_at).toLocaleDateString('fr-FR')} à ${new Date(feedback.created_at).toLocaleTimeString('fr-FR')}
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

    // Fonction pour modifier un feedback
    function editFeedback(feedbackId, userName) {
        fetch(`controllers/get_feedback.php?feedback_id=${feedbackId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const feedback = data.feedback;
                    
                    Swal.fire({
                        title: 'Modifier l\'Avis',
                        html: `
                            <form id="editFeedbackForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editFullname" class="form-label">Nom complet *</label>
                                        <input type="text" class="form-control" id="editFullname" value="${feedback.fullname}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editUserType" class="form-label">Type d'utilisateur *</label>
                                        <select class="form-control" id="editUserType" required>
                                            <option value="particulier" ${feedback.user_type === 'particulier' ? 'selected' : ''}>Particulier</option>
                                            <option value="entreprise" ${feedback.user_type === 'entreprise' ? 'selected' : ''}>Entreprise</option>
                                            <option value="autre" ${feedback.user_type === 'autre' ? 'selected' : ''}>Autre</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="editEmail" value="${feedback.email || ''}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editCompany" class="form-label">Entreprise</label>
                                        <input type="text" class="form-control" id="editCompany" value="${feedback.company || ''}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editPosition" class="form-label">Poste</label>
                                        <input type="text" class="form-control" id="editPosition" value="${feedback.position || ''}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editDomain" class="form-label">Domaine</label>
                                        <input type="text" class="form-control" id="editDomain" value="${feedback.domain || ''}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="editRating" class="form-label">Note *</label>
                                        <div class="d-flex align-items-center">
                                            <input type="range" class="form-range me-3" id="editRating" min="1" max="10" value="${feedback.rating}" style="flex: 1;">
                                            <span class="badge bg-warning" id="ratingValue">${feedback.rating}/10</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="editFeedback" class="form-label">Avis *</label>
                                        <textarea class="form-control" id="editFeedback" rows="4" required>${feedback.feedback}</textarea>
                                    </div>
                                </div>
                            </form>
                        `,
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonText: 'Enregistrer',
                        cancelButtonText: 'Annuler',
                        confirmButtonColor: '#4154f1',
                        didOpen: () => {
                            // Mettre à jour la valeur affichée du rating
                            const ratingSlider = document.getElementById('editRating');
                            const ratingValue = document.getElementById('ratingValue');
                            ratingSlider.addEventListener('input', function() {
                                ratingValue.textContent = this.value + '/10';
                            });
                        },
                        preConfirm: () => {
                            const fullname = document.getElementById('editFullname').value;
                            const userType = document.getElementById('editUserType').value;
                            const rating = document.getElementById('editRating').value;
                            const feedbackText = document.getElementById('editFeedback').value;
                            
                            if (!fullname || !userType || !rating || !feedbackText) {
                                Swal.showValidationMessage('Veuillez remplir tous les champs obligatoires');
                                return false;
                            }
                            
                            return { 
                                feedback_id: feedbackId,
                                fullname, 
                                userType,
                                email: document.getElementById('editEmail').value,
                                company: document.getElementById('editCompany').value,
                                position: document.getElementById('editPosition').value,
                                domain: document.getElementById('editDomain').value,
                                rating,
                                feedback: feedbackText
                            };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            updateFeedback(result.value);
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

    // Fonction pour mettre à jour un feedback via AJAX
    function updateFeedback(formData) {
        const data = new FormData();
        data.append('feedback_id', formData.feedback_id);
        data.append('fullname', formData.fullname);
        data.append('user_type', formData.userType);
        data.append('email', formData.email);
        data.append('company', formData.company);
        data.append('position', formData.position);
        data.append('domain', formData.domain);
        data.append('rating', formData.rating);
        data.append('feedback', formData.feedback);

        Swal.fire({
            title: 'Modification en cours...',
            html: `
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p>Mise à jour de l'avis en cours</p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('controllers/update_feedback.php', {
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
                            <h5 class="text-success">Avis modifié avec succès!</h5>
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

    // Fonction pour supprimer un feedback
    function deleteFeedback(feedbackId, userName) {
        Swal.fire({
            title: 'Confirmer la suppression',
            html: `Êtes-vous sûr de vouloir supprimer l'avis de <strong>"${userName}"</strong> ?<br><small class="text-danger">Cette action est irréversible!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, supprimer!',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                const data = new FormData();
                data.append('feedback_id', feedbackId);

                Swal.fire({
                    title: 'Suppression...',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-danger mb-3" role="status">
                                <span class="visually-hidden">Suppression...</span>
                            </div>
                            <p>Suppression de l'avis en cours</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });

                fetch('controllers/delete_feedback.php', {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Supprimé!',
                            html: `L'avis de <strong>"${data.feedback_name}"</strong> a été supprimé avec succès`,
                            icon: 'success',
                            confirmButtonColor: '#dc3545'
                        }).then(() => {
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

    // Fonction pour ajouter un nouveau feedback
    function addNewFeedback() {
        Swal.fire({
            title: 'Ajouter un Nouvel Avis',
            html: `
                <form id="addFeedbackForm" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="newFullname" class="form-label">Nom complet *</label>
                            <input type="text" class="form-control" id="newFullname" required>
                            <div class="invalid-feedback">Veuillez saisir le nom complet.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="newUserType" class="form-label">Type d'utilisateur *</label>
                            <select class="form-control" id="newUserType" required>
                                <option value="">Sélectionnez un type</option>
                                <option value="particulier">Particulier</option>
                                <option value="entreprise">Entreprise</option>
                                <option value="autre">Autre</option>
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner un type.</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="newEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="newEmail">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="newCompany" class="form-label">Entreprise</label>
                            <input type="text" class="form-control" id="newCompany">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="newPosition" class="form-label">Poste</label>
                            <input type="text" class="form-control" id="newPosition">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="newDomain" class="form-label">Domaine</label>
                            <input type="text" class="form-control" id="newDomain">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="newRating" class="form-label">Note *</label>
                            <div class="d-flex align-items-center">
                                <input type="range" class="form-range me-3" id="newRating" min="1" max="10" value="8" style="flex: 1;">
                                <span class="badge bg-warning" id="newRatingValue">8/10</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="newFeedback" class="form-label">Avis *</label>
                            <textarea class="form-control" id="newFeedback" rows="4" required placeholder="Saisissez l'avis du client..."></textarea>
                            <div class="invalid-feedback">Veuillez saisir l'avis.</div>
                        </div>
                    </div>
                </form>
            `,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Ajouter',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#4154f1',
            didOpen: () => {
                // Mettre à jour la valeur affichée du rating
                const ratingSlider = document.getElementById('newRating');
                const ratingValue = document.getElementById('newRatingValue');
                ratingSlider.addEventListener('input', function() {
                    ratingValue.textContent = this.value + '/10';
                });
            },
            preConfirm: () => {
                const fullname = document.getElementById('newFullname').value;
                const userType = document.getElementById('newUserType').value;
                const rating = document.getElementById('newRating').value;
                const feedbackText = document.getElementById('newFeedback').value;
                
                if (!fullname || !userType || !rating || !feedbackText) {
                    Swal.showValidationMessage('Veuillez remplir tous les champs obligatoires');
                    return false;
                }
                
                return { 
                    fullname, 
                    userType,
                    email: document.getElementById('newEmail').value,
                    company: document.getElementById('newCompany').value,
                    position: document.getElementById('newPosition').value,
                    domain: document.getElementById('newDomain').value,
                    rating,
                    feedback: feedbackText
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                createFeedback(result.value);
            }
        });
    }

    // Fonction pour créer un nouveau feedback via AJAX
    function createFeedback(formData) {
        const data = new FormData();
        data.append('fullname', formData.fullname);
        data.append('user_type', formData.userType);
        data.append('email', formData.email);
        data.append('company', formData.company);
        data.append('position', formData.position);
        data.append('domain', formData.domain);
        data.append('rating', formData.rating);
        data.append('feedback', formData.feedback);

        Swal.fire({
            title: 'Création en cours...',
            html: `
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p>Création du nouvel avis en cours</p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('controllers/create_feedback.php', {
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
                            <h5 class="text-success">Avis créé avec succès!</h5>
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

    // Fonction pour exporter les feedbacks
    function exportFeedbacks() {
        Swal.fire({
            title: 'Export en cours...',
            html: `
                <div class="text-center">
                    <div class="spinner-border text-success mb-3" role="status">
                        <span class="visually-hidden">Export...</span>
                    </div>
                    <p>Préparation du fichier d'export</p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('controllers/export_feedbacks.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Créer un lien de téléchargement
                    const link = document.createElement('a');
                    link.href = data.file_url;
                    link.download = data.file_name;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    Swal.fire({
                        title: 'Export Réussi!',
                        text: 'Le fichier a été généré avec succès',
                        icon: 'success',
                        confirmButtonColor: '#28a745'
                    });
                } else {
                    Swal.fire('Erreur', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                Swal.fire('Erreur', 'Une erreur est survenue lors de l\'export', 'error');
            });
    }

    // Fonction pour recharger le tableau DataTable
    function reloadDataTable() {
        // Recharger la page pour voir les modifications
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }
  </script>

</body>

</html>
