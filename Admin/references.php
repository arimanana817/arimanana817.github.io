<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("location:login");
}

require_once 'controllers/db.php';

// Récupérer la liste des références depuis la base de données
try {
    $stmt = $base->query("SELECT * FROM reference ORDER BY name ASC");
    $references = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Statistiques basées sur les données réelles
    $stmt = $base->query("SELECT COUNT(*) as total FROM reference");
    $total_references = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $base->query("SELECT COUNT(*) as entreprises FROM reference WHERE category = 'entreprise'");
    $references_entreprises = $stmt->fetch(PDO::FETCH_ASSOC)['entreprises'];
    
    $stmt = $base->query("SELECT COUNT(*) as institutions FROM reference WHERE category = 'institution'");
    $references_institutions = $stmt->fetch(PDO::FETCH_ASSOC)['institutions'];
    
    $stmt = $base->query("SELECT COUNT(*) as particuliers FROM reference WHERE category = 'particulier'");
    $references_particuliers = $stmt->fetch(PDO::FETCH_ASSOC)['particuliers'];
    
} catch (PDOException $e) {
    $error = "Erreur de chargement des données: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Gestion des Références - I.S.P - Sécurité Professionnelle</title>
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
    .reference-logo {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #e9ecef;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 24px;
    }
    
    .reference-logo img {
        max-width: 100%;
        max-height: 100%;
        border-radius: 6px;
    }
    
    .category-badge {
        font-size: 0.75em;
        padding: 0.4em 0.8em;
        border-radius: 20px;
    }
    
    .services-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        margin-top: 8px;
    }
    
    .service-badge {
        font-size: 0.7em;
        padding: 0.3em 0.6em;
        border-radius: 12px;
        background-color: #e9ecef;
        color: #495057;
        border: 1px solid #dee2e6;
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
    
    .add-reference-btn {
        background: linear-gradient(135deg, #4154f1 0%, #717ff5 100%);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .add-reference-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(65, 84, 241, 0.3);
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

    .description-text {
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
        
        .description-text {
            max-width: 150px;
        }
        
        .services-badges {
            justify-content: center;
        }
    }
  </style>
</head>

<body>

  <?php include_once 'Partials/navbar.php' ?>
  <?php include_once 'Partials/sidebar.php' ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Gestion des Références Clients</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
          <li class="breadcrumb-item active">Références Clients</li>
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
                      <i class="bi bi-building"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($total_references, 0, ',', ' '); ?></h6>
                      <span class="text-muted small">Références Totales</span>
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
                      <i class="bi bi-briefcase"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($references_entreprises, 0, ',', ' '); ?></h6>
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
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning">
                      <i class="bi bi-bank"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($references_institutions, 0, ',', ' '); ?></h6>
                      <span class="text-muted small">Institutions</span>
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
                      <i class="bi bi-house"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($references_particuliers, 0, ',', ' '); ?></h6>
                      <span class="text-muted small">Particuliers</span>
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
                <h5 class="card-title mb-0">Liste des Références Clients</h5>
                <div>
                  <button class="btn add-reference-btn me-2" onclick="addNewReference()">
                    <i class="bi bi-plus-circle me-1"></i>Nouvelle Référence
                  </button>
                  <button class="btn export-btn" onclick="exportReferences()">
                    <i class="bi bi-download me-1"></i>Exporter
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Tableau des Références avec DataTables -->
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-borderless datatable">
                  <thead>
                    <tr>
                      <th>Logo</th>
                      <th>Nom</th>
                      <th>Catégorie</th>
                      <th>Services</th>
                      <th>Description</th>
                      <th>Durée</th>
                      <th>Site Web</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($references as $reference): ?>
                    <tr>
                      <td>
                        <div class="reference-logo">
                          <?php if(!empty($reference['logo'])): ?>
                            <img src="<?php echo htmlspecialchars($reference['logo']); ?>" alt="<?php echo htmlspecialchars($reference['name']); ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'bi bi-building\'></i>';">
                          <?php else: ?>
                            <i class="bi bi-building"></i>
                          <?php endif; ?>
                        </div>
                      </td>
                      <td>
                        <strong><?php echo htmlspecialchars($reference['name']); ?></strong>
                      </td>
                      <td>
                        <?php 
                        $categories = [
                          'entreprise' => ['success', 'Entreprise'],
                          'institution' => ['warning', 'Institution'],
                          'particulier' => ['info', 'Particulier']
                        ];
                        $category = $categories[$reference['category']] ?? ['secondary', 'Inconnu'];
                        ?>
                        <span class="badge bg-<?php echo $category[0]; ?> category-badge"><?php echo $category[1]; ?></span>
                      </td>
                      <td>
                        <div class="services-badges">
                          <?php 
                          $services = json_decode($reference['services'], true);
                          if(is_array($services) && !empty($services)):
                            foreach($services as $service):
                              $serviceLabels = [
                                'securite-humaine' => ['primary', 'Sécurité Humaine'],
                                'securite-electronique' => ['warning', 'Sécurité Électronique'],
                                'escorte' => ['info', 'Escorte']
                              ];
                              $serviceInfo = $serviceLabels[$service] ?? ['secondary', $service];
                          ?>
                            <span class="badge bg-<?php echo $serviceInfo[0]; ?> service-badge"><?php echo $serviceInfo[1]; ?></span>
                          <?php endforeach; ?>
                          <?php else: ?>
                            <small class="text-muted">Aucun service</small>
                          <?php endif; ?>
                        </div>
                      </td>
                      <td>
                        <div class="description-text" title="<?php echo htmlspecialchars($reference['description']); ?>">
                          <?php echo htmlspecialchars($reference['description']); ?>
                        </div>
                      </td>
                      <td>
                        <small><?php echo htmlspecialchars($reference['duration']); ?></small>
                      </td>
                      <td>
                        <?php if(!empty($reference['website']) && $reference['website'] != '#'): ?>
                          <a href="<?php echo htmlspecialchars($reference['website']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-link-45deg"></i>
                          </a>
                        <?php else: ?>
                          <span class="text-muted">-</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <div class="action-buttons">
                          <button type="button" class="btn btn-outline-primary btn-sm" 
                                  onclick="viewReference(<?php echo $reference['id']; ?>, '<?php echo htmlspecialchars($reference['name']); ?>')"
                                  title="Voir détails">
                            <i class="bi bi-eye"></i>
                          </button>
                          <button type="button" class="btn btn-outline-warning btn-sm" 
                                  onclick="editReference(<?php echo $reference['id']; ?>, '<?php echo htmlspecialchars($reference['name']); ?>')"
                                  title="Modifier">
                            <i class="bi bi-pencil"></i>
                          </button>
                          <button type="button" class="btn btn-outline-danger btn-sm" 
                                  onclick="deleteReference(<?php echo $reference['id']; ?>, '<?php echo htmlspecialchars($reference['name']); ?>')"
                                  title="Supprimer">
                            <i class="bi bi-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($references)): ?>
                    <tr>
                      <td colspan="8" class="text-center text-muted py-4">
                        <i class="bi bi-building display-4 d-block mb-2"></i>
                        Aucune référence trouvée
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

    // Fonction pour afficher les détails d'une référence
    function viewReference(referenceId, referenceName) {
        fetch(`controllers/get_reference.php?reference_id=${referenceId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const reference = data.reference;
                    const categories = {
                        'entreprise': ['success', 'Entreprise'],
                        'institution': ['warning', 'Institution'],
                        'particulier': ['info', 'Particulier']
                    };
                    const category = categories[reference.category] || ['secondary', 'Inconnu'];
                    
                    // Services
                    let servicesHtml = '';
                    const services = JSON.parse(reference.services);
                    if (services && services.length > 0) {
                        const serviceLabels = {
                            'securite-humaine': ['primary', 'Sécurité Humaine'],
                            'securite-electronique': ['warning', 'Sécurité Électronique'],
                            'escorte': ['info', 'Escorte']
                        };
                        
                        services.forEach(service => {
                            const serviceInfo = serviceLabels[service] || ['secondary', service];
                            servicesHtml += `<span class="badge bg-${serviceInfo[0]} me-1 mb-1">${serviceInfo[1]}</span>`;
                        });
                    } else {
                        servicesHtml = '<span class="text-muted">Aucun service</span>';
                    }
                    
                    Swal.fire({
                        title: 'Détails de la Référence',
                        html: `
                            <div class="text-start">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="reference-logo me-3">
                                        ${reference.logo ? `<img src="${reference.logo}" alt="${reference.name}" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\\'bi bi-building\\'></i>';" style="max-width: 80px; max-height: 80px;">` : '<i class="bi bi-building" style="font-size: 2rem;"></i>'}
                                    </div>
                                    <div>
                                        <h5 class="mb-1">${reference.name}</h5>
                                        <span class="badge bg-${category[0]}">${category[1]}</span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <strong>Description:</strong>
                                        <div class="border p-3 rounded bg-light mt-1">
                                            ${reference.description}
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <strong>Services:</strong><br>
                                        <div class="mt-1">
                                            ${servicesHtml}
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <strong>Durée:</strong><br>
                                        <span class="text-muted">${reference.duration}</span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <strong>Site Web:</strong><br>
                                        ${reference.website && reference.website !== '#' ? 
                                            `<a href="${reference.website}" target="_blank" class="text-primary">${reference.website}</a>` : 
                                            '<span class="text-muted">Non spécifié</span>'}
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

    // Fonction pour modifier une référence
    function editReference(referenceId, referenceName) {
        fetch(`controllers/get_reference.php?reference_id=${referenceId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const reference = data.reference;
                    const services = JSON.parse(reference.services);
                    
                    Swal.fire({
                        title: 'Modifier la Référence',
                        html: `
                            <form id="editReferenceForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editName" class="form-label">Nom *</label>
                                        <input type="text" class="form-control" id="editName" value="${reference.name}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editCategory" class="form-label">Catégorie *</label>
                                        <select class="form-control" id="editCategory" required>
                                            <option value="entreprise" ${reference.category === 'entreprise' ? 'selected' : ''}>Entreprise</option>
                                            <option value="institution" ${reference.category === 'institution' ? 'selected' : ''}>Institution</option>
                                            <option value="particulier" ${reference.category === 'particulier' ? 'selected' : ''}>Particulier</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editLogo" class="form-label">Logo URL</label>
                                        <input type="text" class="form-control" id="editLogo" value="${reference.logo || ''}" placeholder="https://example.com/logo.png">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editWebsite" class="form-label">Site Web</label>
                                        <input type="url" class="form-control" id="editWebsite" value="${reference.website || ''}" placeholder="https://example.com">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="editDescription" class="form-label">Description *</label>
                                        <textarea class="form-control" id="editDescription" rows="3" required>${reference.description}</textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editDuration" class="form-label">Durée *</label>
                                        <input type="text" class="form-control" id="editDuration" value="${reference.duration}" required placeholder="Depuis 2020">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Services *</label>
                                        <div class="border p-3 rounded">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="editServiceHumaine" ${services.includes('securite-humaine') ? 'checked' : ''}>
                                                <label class="form-check-label" for="editServiceHumaine">Sécurité Humaine</label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="editServiceElectronique" ${services.includes('securite-electronique') ? 'checked' : ''}>
                                                <label class="form-check-label" for="editServiceElectronique">Sécurité Électronique</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="editServiceEscorte" ${services.includes('escorte') ? 'checked' : ''}>
                                                <label class="form-check-label" for="editServiceEscorte">Escorte</label>
                                            </div>
                                        </div>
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
                            const name = document.getElementById('editName').value;
                            const category = document.getElementById('editCategory').value;
                            const description = document.getElementById('editDescription').value;
                            const duration = document.getElementById('editDuration').value;
                            
                            if (!name || !category || !description || !duration) {
                                Swal.showValidationMessage('Veuillez remplir tous les champs obligatoires');
                                return false;
                            }
                            
                            // Récupérer les services sélectionnés
                            const services = [];
                            if (document.getElementById('editServiceHumaine').checked) services.push('securite-humaine');
                            if (document.getElementById('editServiceElectronique').checked) services.push('securite-electronique');
                            if (document.getElementById('editServiceEscorte').checked) services.push('escorte');
                            
                            if (services.length === 0) {
                                Swal.showValidationMessage('Veuillez sélectionner au moins un service');
                                return false;
                            }
                            
                            return { 
                                reference_id: referenceId,
                                name, 
                                category,
                                logo: document.getElementById('editLogo').value,
                                website: document.getElementById('editWebsite').value,
                                description,
                                duration,
                                services: services
                            };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            updateReference(result.value);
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

    // Fonction pour mettre à jour une référence via AJAX
    function updateReference(formData) {
        const data = new FormData();
        data.append('reference_id', formData.reference_id);
        data.append('name', formData.name);
        data.append('category', formData.category);
        data.append('logo', formData.logo);
        data.append('website', formData.website);
        data.append('description', formData.description);
        data.append('duration', formData.duration);
        data.append('services', JSON.stringify(formData.services));

        Swal.fire({
            title: 'Modification en cours...',
            html: `
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p>Mise à jour de la référence en cours</p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('controllers/update_reference.php', {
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
                            <h5 class="text-success">Référence modifiée avec succès!</h5>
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

    // Fonction pour supprimer une référence
    function deleteReference(referenceId, referenceName) {
        Swal.fire({
            title: 'Confirmer la suppression',
            html: `Êtes-vous sûr de vouloir supprimer la référence <strong>"${referenceName}"</strong> ?<br><small class="text-danger">Cette action est irréversible!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, supprimer!',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                const data = new FormData();
                data.append('reference_id', referenceId);

                Swal.fire({
                    title: 'Suppression...',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-danger mb-3" role="status">
                                <span class="visually-hidden">Suppression...</span>
                            </div>
                            <p>Suppression de la référence en cours</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });

                fetch('controllers/delete_reference.php', {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Supprimé!',
                            html: `La référence <strong>"${data.reference_name}"</strong> a été supprimée avec succès`,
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

    // Fonction pour ajouter une nouvelle référence
    function addNewReference() {
        Swal.fire({
            title: 'Nouvelle Référence',
            html: `
                <form id="addReferenceForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="addName" class="form-label">Nom *</label>
                            <input type="text" class="form-control" id="addName" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="addCategory" class="form-label">Catégorie *</label>
                            <select class="form-control" id="addCategory" required>
                                <option value="">Sélectionner...</option>
                                <option value="entreprise">Entreprise</option>
                                <option value="institution">Institution</option>
                                <option value="particulier">Particulier</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="addLogo" class="form-label">Logo URL</label>
                            <input type="text" class="form-control" id="addLogo" placeholder="https://example.com/logo.png">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="addWebsite" class="form-label">Site Web</label>
                            <input type="url" class="form-control" id="addWebsite" placeholder="https://example.com">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="addDescription" class="form-label">Description *</label>
                            <textarea class="form-control" id="addDescription" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="addDuration" class="form-label">Durée *</label>
                            <input type="text" class="form-control" id="addDuration" required placeholder="Depuis 2020">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Services *</label>
                            <div class="border p-3 rounded">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="addServiceHumaine">
                                    <label class="form-check-label" for="addServiceHumaine">Sécurité Humaine</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="addServiceElectronique">
                                    <label class="form-check-label" for="addServiceElectronique">Sécurité Électronique</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="addServiceEscorte">
                                    <label class="form-check-label" for="addServiceEscorte">Escorte</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            `,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Ajouter',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#4154f1',
            preConfirm: () => {
                const name = document.getElementById('addName').value;
                const category = document.getElementById('addCategory').value;
                const description = document.getElementById('addDescription').value;
                const duration = document.getElementById('addDuration').value;
                
                if (!name || !category || !description || !duration) {
                    Swal.showValidationMessage('Veuillez remplir tous les champs obligatoires');
                    return false;
                }
                
                // Récupérer les services sélectionnés
                const services = [];
                if (document.getElementById('addServiceHumaine').checked) services.push('securite-humaine');
                if (document.getElementById('addServiceElectronique').checked) services.push('securite-electronique');
                if (document.getElementById('addServiceEscorte').checked) services.push('escorte');
                
                if (services.length === 0) {
                    Swal.showValidationMessage('Veuillez sélectionner au moins un service');
                    return false;
                }
                
                return { 
                    name, 
                    category,
                    logo: document.getElementById('addLogo').value,
                    website: document.getElementById('addWebsite').value,
                    description,
                    duration,
                    services: services
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                createNewReference(result.value);
            }
        });
    }

    // Fonction pour créer une nouvelle référence via AJAX
    function createNewReference(formData) {
        const data = new FormData();
        data.append('name', formData.name);
        data.append('category', formData.category);
        data.append('logo', formData.logo);
        data.append('website', formData.website);
        data.append('description', formData.description);
        data.append('duration', formData.duration);
        data.append('services', JSON.stringify(formData.services));

        Swal.fire({
            title: 'Création en cours...',
            html: `
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p>Création de la nouvelle référence en cours</p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('controllers/update_reference.php', {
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
                            <h5 class="text-success">Référence créée avec succès!</h5>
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

    // Fonction pour exporter les références
    function exportReferences() {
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

        fetch('controllers/export_references.php')
            .then(response => response.blob())
            .then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = url;
                a.download = 'references_clients_' + new Date().toISOString().split('T')[0] + '.xlsx';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                
                Swal.fire({
                    title: 'Export Réussi!',
                    text: 'Le fichier a été téléchargé avec succès',
                    icon: 'success',
                    confirmButtonColor: '#28a745'
                });
            })
            .catch(error => {
                console.error('Erreur:', error);
                Swal.fire('Erreur', 'Une erreur est survenue lors de l\'export', 'error');
            });
    }

    // Fonction pour recharger le tableau DataTables
    function reloadDataTable() {
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }
  </script>
</body>
</html>
