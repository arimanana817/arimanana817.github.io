<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("location:login");
}

require_once 'controllers/db.php';

// Récupérer la liste des services depuis la base de données
try {
    $stmt = $base->query("SELECT * FROM services ORDER BY created_at DESC");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Statistiques basées sur les données réelles
    $stmt = $base->query("SELECT COUNT(*) as total FROM services");
    $total_services = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $base->query("SELECT COUNT(*) as populaires FROM services WHERE is_popular = 1");
    $services_populaires = $stmt->fetch(PDO::FETCH_ASSOC)['populaires'];
    
    $stmt = $base->query("SELECT COUNT(*) as nouveaux FROM services WHERE is_new = 1");
    $services_nouveaux = $stmt->fetch(PDO::FETCH_ASSOC)['nouveaux'];
    
    // Compter les services par catégorie
    $stmt = $base->query("SELECT COUNT(*) as humains FROM services WHERE category = 'human'");
    $services_humains = $stmt->fetch(PDO::FETCH_ASSOC)['humains'];
    
} catch (PDOException $e) {
    $error = "Erreur de chargement des données: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Liste des Services - I.S.P - Sécurité Professionnelle</title>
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
    .service-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .service-image:hover {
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
    
    .add-service-btn {
        background: linear-gradient(135deg, #4154f1 0%, #717ff5 100%);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .add-service-btn:hover {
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
        
        .service-image {
            width: 50px;
            height: 50px;
        }
    }
  </style>
</head>

<body>

  <?php include_once 'Partials/navbar.php' ?>
  <?php include_once 'Partials/sidebar.php' ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Gestion des Services</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
          <li class="breadcrumb-item active">Liste des Services</li>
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
          
          <!-- Section Actions -->
          <div class="row mb-4">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Liste des Services</h5>
                <div>
                  <button class="btn add-service-btn me-2" onclick="addNewService()">
                    <i class="bi bi-plus-circle me-1"></i>Nouveau Service
                  </button>
                  <button class="btn export-btn" onclick="exportServices()">
                    <i class="bi bi-download me-1"></i>Exporter
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Tableau des Services avec DataTables -->
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-borderless datatable">
                  <thead>
                    <tr>
                      <th>Image</th>
                      <th>Titre</th>
                      <th>Catégorie</th>
                      <th>Prix</th>
                      <th>Statut</th>
                      <th>Populaire</th>
                      <th>Nouveau</th>
                      <th>Créé le</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($services as $service): ?>
                    <tr>
                      <td>
                        <img src="../<?php echo !empty($service['image_url']) ? htmlspecialchars($service['image_url']) : 'assets/img/default-service.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($service['title']); ?>" 
                             class="service-image"
                             onerror="this.src='assets/img/default-service.jpg'">
                      </td>
                      <td>
                        <strong><?php echo htmlspecialchars($service['title']); ?></strong>
                        <br><small class="text-muted"><?php echo htmlspecialchars($service['subtitle']); ?></small>
                      </td>
                      <td>
                        <?php 
                        $categories = [
                          'human' => ['primary', 'Sécurité Humaine'],
                          'electronic' => ['info', 'Électronique'],
                          'logistics' => ['warning', 'Logistique'],
                          'domestic' => ['success', 'Domestique']
                        ];
                        $cat = $categories[$service['category']] ?? ['secondary', 'Autre'];
                        ?>
                        <span class="badge bg-<?php echo $cat[0]; ?>"><?php echo $cat[1]; ?></span>
                      </td>
                      <td>
                        <strong><?php echo htmlspecialchars($service['price']); ?></strong>
                        <small class="text-muted"><?php echo htmlspecialchars($service['price_unit']); ?></small>
                      </td>
                      <td>
                        <span class="badge bg-success status-badge">Actif</span>
                      </td>
                      <td>
                        <?php if($service['is_popular']): ?>
                          <i class="bi bi-star-fill text-warning"></i>
                        <?php else: ?>
                          <i class="bi bi-star text-muted"></i>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if($service['is_new']): ?>
                          <span class="badge bg-danger">Nouveau</span>
                        <?php else: ?>
                          <span class="badge bg-secondary">Standard</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <small><?php echo date('d/m/Y', strtotime($service['created_at'])); ?></small>
                      </td>
                      <td>
                        <div class="action-buttons">
                          <button type="button" class="btn btn-outline-primary btn-sm" 
                                  onclick="viewService(<?php echo $service['id']; ?>, '<?php echo htmlspecialchars($service['title']); ?>')"
                                  title="Voir détails">
                            <i class="bi bi-eye"></i>
                          </button>
                          <button type="button" class="btn btn-outline-warning btn-sm" 
                                  onclick="editService(<?php echo $service['id']; ?>, '<?php echo htmlspecialchars($service['title']); ?>')"
                                  title="Modifier">
                            <i class="bi bi-pencil"></i>
                          </button>
                          <button type="button" class="btn btn-outline-danger btn-sm" 
                                  onclick="deleteService(<?php echo $service['id']; ?>, '<?php echo htmlspecialchars($service['title']); ?>')"
                                  title="Supprimer">
                            <i class="bi bi-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($services)): ?>
                    <tr>
                      <td colspan="9" class="text-center text-muted py-4">
                        <i class="bi bi-grid display-4 d-block mb-2"></i>
                        Aucun service trouvé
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

    // Fonction pour afficher les détails d'un service
    function viewService(serviceId, serviceName) {
        fetch(`controllers/get_services.php?service_id=${serviceId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const service = data.service;
                    const categories = {
                        'human': ['primary', 'Sécurité Humaine'],
                        'electronic': ['info', 'Électronique'],
                        'logistics': ['warning', 'Logistique'],
                        'domestic': ['success', 'Domestique']
                    };
                    const cat = categories[service.category] || ['secondary', 'Autre'];
                    
                    Swal.fire({
                        title: 'Détails du Service',
                        html: `
                            <div class="text-start">
                                <div class="text-center mb-3">
                                    <img src="../${service.image_url || 'assets/img/default-service.jpg'}" alt="${service.title}" 
                                         class="service-image" style="width: 100px; height: 100px;"
                                         onerror="this.src='assets/img/default-service.jpg'">
                                    <h5 class="mt-2">${service.title}</h5>
                                    <p class="text-muted">${service.subtitle}</p>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <p><strong>ID:</strong> ${service.id}</p>
                                        <p><strong>Catégorie:</strong> <span class="badge bg-${cat[0]}">${cat[1]}</span></p>
                                        <p><strong>Prix:</strong> ${service.price} ${service.price_unit}</p>
                                        <p><strong>Populaire:</strong> ${service.is_popular ? 'Oui' : 'Non'}</p>
                                    </div>
                                    <div class="col-6">
                                        <p><strong>Nouveau:</strong> ${service.is_new ? 'Oui' : 'Non'}</p>
                                        <p><strong>Créé le:</strong> ${new Date(service.created_at).toLocaleDateString('fr-FR')}</p>
                                        <p><strong>Modifié le:</strong> ${new Date(service.updated_at).toLocaleDateString('fr-FR')}</p>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <strong>Description:</strong>
                                    <p class="text-muted">${service.description}</p>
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

    // Fonction pour modifier un service
    function editService(serviceId, serviceName) {
        fetch(`controllers/get_services.php?service_id=${serviceId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const service = data.service;
                    
                    Swal.fire({
                        title: 'Modifier le Service',
                        html: `
                            <form id="editServiceForm">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="editTitle" class="form-label">Titre *</label>
                                        <input type="text" class="form-control" id="editTitle" value="${service.title}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="editSubtitle" class="form-label">Sous-titre</label>
                                        <input type="text" class="form-control" id="editSubtitle" value="${service.subtitle}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editCategory" class="form-label">Catégorie *</label>
                                        <select class="form-control" id="editCategory" required>
                                            <option value="human" ${service.category === 'human' ? 'selected' : ''}>Sécurité Humaine</option>
                                            <option value="electronic" ${service.category === 'electronic' ? 'selected' : ''}>Électronique</option>
                                            <option value="logistics" ${service.category === 'logistics' ? 'selected' : ''}>Logistique</option>
                                            <option value="domestic" ${service.category === 'domestic' ? 'selected' : ''}>Domestique</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editPrice" class="form-label">Prix *</label>
                                        <input type="text" class="form-control" id="editPrice" value="${service.price}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editPriceUnit" class="form-label">Unité de prix *</label>
                                        <input type="text" class="form-control" id="editPriceUnit" value="${service.price_unit}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editImageUrl" class="form-label">URL de l'image</label>
                                        <input type="text" class="form-control" id="editImageUrl" value="${service.image_url}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="editDescription" class="form-label">Description</label>
                                        <textarea class="form-control" id="editDescription" rows="3">${service.description}</textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="editIsPopular" ${service.is_popular ? 'checked' : ''}>
                                            <label class="form-check-label" for="editIsPopular">
                                                Service populaire
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="editIsNew" ${service.is_new ? 'checked' : ''}>
                                            <label class="form-check-label" for="editIsNew">
                                                Nouveau service
                                            </label>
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
                            const title = document.getElementById('editTitle').value;
                            const category = document.getElementById('editCategory').value;
                            const price = document.getElementById('editPrice').value;
                            const priceUnit = document.getElementById('editPriceUnit').value;
                            
                            if (!title || !category || !price || !priceUnit) {
                                Swal.showValidationMessage('Veuillez remplir tous les champs obligatoires');
                                return false;
                            }
                            
                            return { 
                                service_id: serviceId,
                                title, 
                                subtitle: document.getElementById('editSubtitle').value,
                                category,
                                price,
                                priceUnit,
                                imageUrl: document.getElementById('editImageUrl').value,
                                description: document.getElementById('editDescription').value,
                                isPopular: document.getElementById('editIsPopular').checked,
                                isNew: document.getElementById('editIsNew').checked
                            };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            updateService(result.value);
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

    // Fonction pour mettre à jour un service via AJAX
    function updateService(formData) {
        const data = new FormData();
        data.append('service_id', formData.service_id);
        data.append('title', formData.title);
        data.append('subtitle', formData.subtitle);
        data.append('category', formData.category);
        data.append('price', formData.price);
        data.append('price_unit', formData.priceUnit);
        data.append('image_url', formData.imageUrl);
        data.append('description', formData.description);
        data.append('is_popular', formData.isPopular ? 1 : 0);
        data.append('is_new', formData.isNew ? 1 : 0);

        Swal.fire({
            title: 'Modification en cours...',
            html: `
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p>Mise à jour du service en cours</p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('controllers/update_service.php', {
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
                            <h5 class="text-success">Service modifié avec succès!</h5>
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

    // Fonction pour supprimer un service
    function deleteService(serviceId, serviceName) {
        Swal.fire({
            title: 'Confirmer la suppression',
            html: `Êtes-vous sûr de vouloir supprimer le service <strong>"${serviceName}"</strong> ?<br><small class="text-danger">Cette action est irréversible!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, supprimer!',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                const data = new FormData();
                data.append('service_id', serviceId);

                Swal.fire({
                    title: 'Suppression...',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-danger mb-3" role="status">
                                <span class="visually-hidden">Suppression...</span>
                            </div>
                            <p>Suppression du service en cours</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });

                fetch('controllers/delete_service.php', {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Supprimé!',
                            html: `Le service <strong>"${data.service_name}"</strong> a été supprimé avec succès`,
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

    // Fonction pour ajouter un nouveau service
    function addNewService() {
        Swal.fire({
            title: 'Ajouter un Nouveau Service',
            html: `
                <form id="addServiceForm" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="newTitle" class="form-label">Titre *</label>
                            <input type="text" class="form-control" id="newTitle" required>
                            <div class="invalid-feedback">Veuillez saisir le titre.</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="newSubtitle" class="form-label">Sous-titre</label>
                            <input type="text" class="form-control" id="newSubtitle">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="newCategory" class="form-label">Catégorie *</label>
                            <select class="form-control" id="newCategory" required>
                                <option value="">Sélectionnez une catégorie</option>
                                <option value="human">Sécurité Humaine</option>
                                <option value="electronic">Électronique</option>
                                <option value="logistics">Logistique</option>
                                <option value="domestic">Domestique</option>
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner une catégorie.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="newPrice" class="form-label">Prix *</label>
                            <input type="text" class="form-control" id="newPrice" required>
                            <div class="invalid-feedback">Veuillez saisir le prix.</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="newPriceUnit" class="form-label">Unité de prix *</label>
                            <input type="text" class="form-control" id="newPriceUnit" required>
                            <div class="invalid-feedback">Veuillez saisir l'unité de prix.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="newImageUrl" class="form-label">URL de l'image</label>
                            <input type="text" class="form-control" id="newImageUrl" value="assets/img/">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="newDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="newDescription" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="newIsPopular">
                                <label class="form-check-label" for="newIsPopular">
                                    Service populaire
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="newIsNew">
                                <label class="form-check-label" for="newIsNew">
                                    Nouveau service
                                </label>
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
                const title = document.getElementById('newTitle').value;
                const category = document.getElementById('newCategory').value;
                const price = document.getElementById('newPrice').value;
                const priceUnit = document.getElementById('newPriceUnit').value;
                
                if (!title || !category || !price || !priceUnit) {
                    Swal.showValidationMessage('Veuillez remplir tous les champs obligatoires');
                    return false;
                }
                
                return { 
                    title, 
                    subtitle: document.getElementById('newSubtitle').value,
                    category,
                    price,
                    priceUnit,
                    imageUrl: document.getElementById('newImageUrl').value,
                    description: document.getElementById('newDescription').value,
                    isPopular: document.getElementById('newIsPopular').checked,
                    isNew: document.getElementById('newIsNew').checked
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                createService(result.value);
            }
        });
    }

    // Fonction pour créer un nouveau service via AJAX
    function createService(formData) {
        const data = new FormData();
        data.append('title', formData.title);
        data.append('subtitle', formData.subtitle);
        data.append('category', formData.category);
        data.append('price', formData.price);
        data.append('price_unit', formData.priceUnit);
        data.append('image_url', formData.imageUrl);
        data.append('description', formData.description);
        data.append('is_popular', formData.isPopular ? 1 : 0);
        data.append('is_new', formData.isNew ? 1 : 0);

        Swal.fire({
            title: 'Création en cours...',
            html: `
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p>Création du nouveau service en cours</p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('controllers/create_services.php', {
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
                            <h5 class="text-success">Service créé avec succès!</h5>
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

    // Fonction pour exporter les services
    function exportServices() {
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

        fetch('controllers/export_services.php')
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
