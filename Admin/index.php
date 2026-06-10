<?php 
  session_start();
  if(!isset($_SESSION['user_id'])){
    header("location:login");
  }
  
  require_once 'controllers/db.php';
  
  // Récupérer les statistiques depuis la base de données
  try {
    // Nombre d'agents
    $stmt = $base->query("SELECT COUNT(*) as total_agents FROM agents");
    $total_agents = $stmt->fetch(PDO::FETCH_ASSOC)['total_agents'];
    
    // Nombre de références
    $stmt = $base->query("SELECT COUNT(*) as total_references FROM reference");
    $total_references = $stmt->fetch(PDO::FETCH_ASSOC)['total_references'];
    
    // Nombre d'utilisateurs
    $stmt = $base->query("SELECT COUNT(*) as total_users FROM users");
    $total_users = $stmt->fetch(PDO::FETCH_ASSOC)['total_users'];
    
    // Nombre de services
    $stmt = $base->query("SELECT COUNT(*) as total_services FROM services");
    $total_services = $stmt->fetch(PDO::FETCH_ASSOC)['total_services'];
    
    // Nombre de réservations en attente
    $stmt = $base->query("SELECT COUNT(*) as pending_bookings FROM bookings WHERE status = 'pending'");
    $pending_bookings = $stmt->fetch(PDO::FETCH_ASSOC)['pending_bookings'];
    
    // Récupérer la liste des services
    $stmt = $base->query("SELECT * FROM services ORDER BY created_at DESC LIMIT 10");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer les réservations récentes
    $stmt = $base->query("SELECT b.*, s.title as service_title 
                         FROM bookings b 
                         LEFT JOIN services s ON b.service_id = s.id 
                         ORDER BY b.created_at DESC 
                         LIMIT 5");
    $recent_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
  } catch (PDOException $e) {
    $error = "Erreur de chargement des données: " . $e->getMessage();
  }
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Tableau de bord - I.S.P - Sécurité Professionnelle</title>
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

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

    <!-- SweetAlert2 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>

  <?php include_once 'Partials/navbar.php' ?>
  <?php include_once 'Partials/sidebar.php' ?>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Tableau de bord</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
          <li class="breadcrumb-item active">Tableau de bord</li>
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

    <section class="section dashboard">
      <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-12">
          <div class="row">

            <!-- Agents Card -->
            <div class="col-xxl-3 col-md-6">
              <div class="card info-card sales-card">
                <div class="card-body">
                  <h5 class="card-title">Agents <span>| Total</span></h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary">
                      <i class="bi bi-people"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($total_agents, 0, ',', ' '); ?></h6>
                      <span class="text-success small pt-1 fw-bold">Actifs</span> <span class="text-muted small pt-2 ps-1">agents</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Références Card -->
            <div class="col-xxl-3 col-md-6">
              <div class="card info-card revenue-card">
                <div class="card-body">
                  <h5 class="card-title">Références <span>| Clients</span></h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success">
                      <i class="bi bi-building"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($total_references, 0, ',', ' '); ?></h6>
                      <span class="text-success small pt-1 fw-bold">Partenaires</span> <span class="text-muted small pt-2 ps-1">références</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Utilisateurs Card -->
            <div class="col-xxl-3 col-md-6">
              <div class="card info-card customers-card">
                <div class="card-body">
                  <h5 class="card-title">Utilisateurs <span>| Système</span></h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning">
                      <i class="bi bi-person-gear"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($total_users, 0, ',', ' '); ?></h6>
                      <span class="text-success small pt-1 fw-bold">Administrateurs</span> <span class="text-muted small pt-2 ps-1">utilisateurs</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Services Card -->
            <div class="col-xxl-3 col-md-6">
              <div class="card info-card">
                <div class="card-body">
                  <h5 class="card-title">Services <span>| Offres</span></h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-info">
                      <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($total_services, 0, ',', ' '); ?></h6>
                      <span class="text-success small pt-1 fw-bold">Disponibles</span> <span class="text-muted small pt-2 ps-1">services</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Réservations en attente -->
            <div class="col-xxl-3 col-md-6">
              <div class="card info-card">
                <div class="card-body">
                  <h5 class="card-title">Réservations <span>| En attente</span></h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-danger">
                      <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo number_format($pending_bookings, 0, ',', ' '); ?></h6>
                      <span class="text-warning small pt-1 fw-bold">À traiter</span> <span class="text-muted small pt-2 ps-1">demandes</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Services Récentes -->
            <div class="col-12">
              <div class="card recent-sales overflow-auto">
                <div class="card-body">
                  <h5 class="card-title">Liste des Services <span>| Tous les services</span></h5>

                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">Image</th>
                        <th scope="col">Service</th>
                        <th scope="col">Catégorie</th>
                        <th scope="col">Prix</th>
                        <th scope="col">Statut</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach($services as $service): ?>
                      <tr>
                        <td scope="row">
                          <img src="../<?php echo htmlspecialchars($service['image_url']); ?>" 
                               alt="<?php echo htmlspecialchars($service['title']); ?>" 
                               style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                        </td>
                        <td>
                          <a href="#" class="text-primary fw-bold"><?php echo htmlspecialchars($service['title']); ?></a>
                          <br>
                          <small class="text-muted"><?php echo htmlspecialchars($service['subtitle']); ?></small>
                        </td>
                        <td>
                          <?php 
                          $category_labels = [
                            'human' => 'Sécurité Humaine',
                            'electronic' => 'Sécurité Électronique', 
                            'logistics' => 'Services Logistiques',
                            'domestic' => 'Services Domestiques'
                          ];
                          echo $category_labels[$service['category']] ?? $service['category'];
                          ?>
                        </td>
                        <td>
                          <strong><?php echo htmlspecialchars($service['price']); ?></strong>
                          <small class="text-muted">/<?php echo htmlspecialchars($service['price_unit']); ?></small>
                        </td>
                        <td>
                          <?php if($service['is_popular']): ?>
                            <span class="badge bg-success">Populaire</span>
                          <?php elseif($service['is_new']): ?>
                            <span class="badge bg-info">Nouveau</span>
                          <?php else: ?>
                            <span class="badge bg-secondary">Standard</span>
                          <?php endif; ?>
                        </td>
                      </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>

                </div>
              </div>
            </div>

            <!-- Réservations Récentes -->
            <div class="col-12">
              <div class="card top-selling overflow-auto">
                <div class="card-body pb-0">
                  <h5 class="card-title">Réservations Récentes <span>| Dernières demandes</span></h5>

                  <table class="table table-borderless">
                    <thead>
                      <tr>
                        <th scope="col">Client</th>
                        <th scope="col">Service</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Date souhaitée</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Date demande</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach($recent_bookings as $booking): ?>
                      <tr>
                        <td scope="row">
                          <strong><?php echo htmlspecialchars($booking['full_name']); ?></strong>
                          <?php if(!empty($booking['address'])): ?>
                            <br><small class="text-muted"><?php echo htmlspecialchars($booking['address']); ?></small>
                          <?php endif; ?>
                        </td>
                        <td>
                          <a href="#" class="text-primary fw-bold">
                            <?php echo htmlspecialchars($booking['service_name']); ?>
                          </a>
                          <?php if(!empty($booking['duration'])): ?>
                            <br><small class="text-muted">Durée: <?php echo htmlspecialchars($booking['duration']); ?></small>
                          <?php endif; ?>
                        </td>
                        <td>
                          <div><?php echo htmlspecialchars($booking['email']); ?></div>
                          <div><?php echo htmlspecialchars($booking['phone']); ?></div>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($booking['preferred_date'])); ?></td>
                        <td>
                          <?php 
                          $status_labels = [
                            'pending' => ['bg-warning', 'En attente'],
                            'confirmed' => ['bg-success', 'Confirmé'],
                            'cancelled' => ['bg-danger', 'Annulé']
                          ];
                          $status = $status_labels[$booking['status']] ?? ['bg-secondary', 'Inconnu'];
                          ?>
                          <span class="badge <?php echo $status[0]; ?>"><?php echo $status[1]; ?></span>
                        </td>
                        <td>
                          <small><?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></small>
                        </td>
                      </tr>
                      <?php endforeach; ?>
                      
                      <?php if(empty($recent_bookings)): ?>
                      <tr>
                        <td colspan="6" class="text-center text-muted">
                          <i class="bi bi-inbox"></i> Aucune réservation récente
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

      </div>
    </section>

  </main>


  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>I.S.P Sécurité Professionnelle</span></strong>. Tous droits réservés
    </div>
    <div class="credits">
      <!-- Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> -->
    </div>
  </footer>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

                          <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

  <!-- Script pour les actions AJAX -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Gestion des boutons d'actions pour les services
      const serviceActionButtons = document.querySelectorAll('.service-action-btn');
      
      serviceActionButtons.forEach(button => {
        button.addEventListener('click', function() {
          const action = this.getAttribute('data-action');
          const serviceId = this.getAttribute('data-id');
          const serviceTitle = this.getAttribute('data-title');
          
          handleServiceAction(action, serviceId, serviceTitle);
        });
      });

      // Gestion des boutons d'actions pour les réservations
      const bookingActionButtons = document.querySelectorAll('.booking-action-btn');
      
      bookingActionButtons.forEach(button => {
        button.addEventListener('click', function() {
          const action = this.getAttribute('data-action');
          const bookingId = this.getAttribute('data-id');
          const clientName = this.getAttribute('data-client');
          
          handleBookingAction(action, bookingId, clientName);
        });
      });
    });

    function handleServiceAction(action, serviceId, serviceTitle) {
      switch(action) {
        case 'view':
          viewService(serviceId);
          break;
        case 'edit':
          editService(serviceId);
          break;
        case 'delete':
          deleteService(serviceId, serviceTitle);
          break;
      }
    }

    function handleBookingAction(action, bookingId, clientName) {
      switch(action) {
        case 'view':
          viewBooking(bookingId);
          break;
        case 'edit':
          editBooking(bookingId);
          break;
        case 'confirm':
          confirmBooking(bookingId, clientName);
          break;
        case 'cancel':
          cancelBooking(bookingId, clientName);
          break;
        case 'delete':
          deleteBooking(bookingId, clientName);
          break;
      }
    }

    function viewService(serviceId) {
      Swal.fire({
        title: 'Chargement...',
        text: 'Récupération des informations du service',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });

      // Simulation d'une requête AJAX
      setTimeout(() => {
        Swal.fire({
          title: 'Détails du Service',
          html: `
            <div class="text-start">
              <p><strong>ID:</strong> ${serviceId}</p>
              <p><strong>Nom:</strong> Service Sécurité ${serviceId}</p>
              <p><strong>Catégorie:</strong> Sécurité Humaine</p>
              <p><strong>Prix:</strong> 150€/jour</p>
              <p><strong>Statut:</strong> Actif</p>
              <p><strong>Description:</strong> Service de sécurité professionnelle avec agents qualifiés.</p>
            </div>
          `,
          icon: 'info',
          confirmButtonText: 'Fermer',
          confirmButtonColor: '#4154f1'
        });
      }, 1000);
    }

    function editService(serviceId) {
      Swal.fire({
        title: 'Modification du Service',
        html: `
          <form id="editServiceForm">
            <div class="mb-3">
              <label for="serviceName" class="form-label">Nom du service</label>
              <input type="text" class="form-control" id="serviceName" value="Service Sécurité ${serviceId}">
            </div>
            <div class="mb-3">
              <label for="servicePrice" class="form-label">Prix</label>
              <input type="text" class="form-control" id="servicePrice" value="150">
            </div>
            <div class="mb-3">
              <label for="serviceCategory" class="form-label">Catégorie</label>
              <select class="form-control" id="serviceCategory">
                <option value="human">Sécurité Humaine</option>
                <option value="electronic">Sécurité Électronique</option>
                <option value="logistics">Services Logistiques</option>
              </select>
            </div>
          </form>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Enregistrer',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#4154f1',
        preConfirm: () => {
          const name = document.getElementById('serviceName').value;
          const price = document.getElementById('servicePrice').value;
          
          if (!name || !price) {
            Swal.showValidationMessage('Veuillez remplir tous les champs');
            return false;
          }
          
          return { name, price };
        }
      }).then((result) => {
        if (result.isConfirmed) {
          // Simulation d'enregistrement
          Swal.fire({
            title: 'Succès!',
            text: 'Le service a été modifié avec succès',
            icon: 'success',
            confirmButtonColor: '#4154f1'
          });
        }
      });
    }

    function deleteService(serviceId, serviceTitle) {
      Swal.fire({
        title: 'Êtes-vous sûr?',
        html: `Vous êtes sur le point de supprimer le service: <strong>"${serviceTitle}"</strong>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, supprimer!',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6'
      }).then((result) => {
        if (result.isConfirmed) {
          // Simulation de suppression
          Swal.fire({
            title: 'Suppression...',
            text: 'Suppression du service en cours',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });

          setTimeout(() => {
            Swal.fire({
              title: 'Supprimé!',
              text: 'Le service a été supprimé avec succès',
              icon: 'success',
              confirmButtonColor: '#4154f1'
            }).then(() => {
              // Recharger la ligne ou actualiser les données
              location.reload();
            });
          }, 1500);
        }
      });
    }

    function viewBooking(bookingId) {
      Swal.fire({
        title: 'Détails de la Réservation',
        html: `
          <div class="text-start">
            <p><strong>Réservation ID:</strong> #${bookingId}</p>
            <p><strong>Client:</strong> Jean Dupont</p>
            <p><strong>Service:</strong> Gardiennage</p>
            <p><strong>Date souhaitée:</strong> 15/12/2024</p>
            <p><strong>Contact:</strong> jean.dupont@email.com | 01 23 45 67 89</p>
            <p><strong>Statut:</strong> En attente</p>
            <p><strong>Message:</strong> Besoin de service pour événement corporate.</p>
          </div>
        `,
        icon: 'info',
        confirmButtonText: 'Fermer',
        confirmButtonColor: '#4154f1',
        width: 600
      });
    }

    function editBooking(bookingId) {
      Swal.fire({
        title: 'Modifier la Réservation',
        html: `
          <form id="editBookingForm">
            <div class="mb-3">
              <label for="bookingDate" class="form-label">Date souhaitée</label>
              <input type="date" class="form-control" id="bookingDate" value="2024-12-15">
            </div>
            <div class="mb-3">
              <label for="bookingStatus" class="form-label">Statut</label>
              <select class="form-control" id="bookingStatus">
                <option value="pending">En attente</option>
                <option value="confirmed">Confirmé</option>
                <option value="cancelled">Annulé</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="bookingNotes" class="form-label">Notes</label>
              <textarea class="form-control" id="bookingNotes" rows="3">Notes supplémentaires...</textarea>
            </div>
          </form>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Enregistrer',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#4154f1',
        preConfirm: () => {
          const date = document.getElementById('bookingDate').value;
          const status = document.getElementById('bookingStatus').value;
          
          if (!date) {
            Swal.showValidationMessage('Veuillez sélectionner une date');
            return false;
          }
          
          return { date, status };
        }
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: 'Succès!',
            text: 'La réservation a été modifiée avec succès',
            icon: 'success',
            confirmButtonColor: '#4154f1'
          }).then(() => {
            location.reload();
          });
        }
      });
    }

    function confirmBooking(bookingId, clientName) {
      Swal.fire({
        title: 'Confirmer la Réservation',
        html: `Confirmer la réservation de <strong>${clientName}</strong> ?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Oui, confirmer!',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d'
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: 'Confirmation...',
            text: 'Traitement en cours',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });

          setTimeout(() => {
            Swal.fire({
              title: 'Confirmé!',
              text: 'La réservation a été confirmée avec succès',
              icon: 'success',
              confirmButtonColor: '#28a745'
            }).then(() => {
              location.reload();
            });
          }, 1500);
        }
      });
    }

    function cancelBooking(bookingId, clientName) {
      Swal.fire({
        title: 'Annuler la Réservation',
        html: `Annuler la réservation de <strong>${clientName}</strong> ?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, annuler!',
        cancelButtonText: 'Conserver',
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#6c757d',
        input: 'textarea',
        inputLabel: 'Raison de l\'annulation (optionnel)',
        inputPlaceholder: 'Entrez la raison de l\'annulation...'
      }).then((result) => {
        if (result.isConfirmed) {
          const reason = result.value;
          
          Swal.fire({
            title: 'Annulation...',
            text: 'Traitement en cours',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });

          setTimeout(() => {
            Swal.fire({
              title: 'Annulé!',
              text: 'La réservation a été annulée',
              icon: 'info',
              confirmButtonColor: '#ffc107'
            }).then(() => {
              location.reload();
            });
          }, 1500);
        }
      });
    }

    function deleteBooking(bookingId, clientName) {
      Swal.fire({
        title: 'Supprimer la Réservation',
        html: `Êtes-vous sûr de vouloir supprimer définitivement la réservation de <strong>${clientName}</strong> ?<br><small class="text-danger">Cette action est irréversible!</small>`,
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'Oui, supprimer!',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d'
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: 'Suppression...',
            text: 'Suppression en cours',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });

          setTimeout(() => {
            Swal.fire({
              title: 'Supprimé!',
              text: 'La réservation a été supprimée définitivement',
              icon: 'success',
              confirmButtonColor: '#dc3545'
            }).then(() => {
              location.reload();
            });
          }, 1500);
        }
      });
    }
  </script>
</body>
</html>
