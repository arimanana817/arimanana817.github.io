<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("location:login");
}

require_once 'controllers/db.php';

// Récupérer la liste des réservations depuis la base de données
try {
    $stmt = $base->query("
        SELECT b.*, s.title as service_title 
        FROM bookings b 
        LEFT JOIN services s ON b.service_id = s.id 
        ORDER BY b.created_at DESC
    ");
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Statistiques basées sur les données réelles
    $stmt = $base->query("SELECT COUNT(*) as total FROM bookings");
    $total_bookings = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $base->query("SELECT COUNT(*) as pending FROM bookings WHERE status = 'pending'");
    $bookings_pending = $stmt->fetch(PDO::FETCH_ASSOC)['pending'];
    
    $stmt = $base->query("SELECT COUNT(*) as confirmed FROM bookings WHERE status = 'confirmed'");
    $bookings_confirmed = $stmt->fetch(PDO::FETCH_ASSOC)['confirmed'];
    
    $stmt = $base->query("SELECT COUNT(*) as cancelled FROM bookings WHERE status = 'cancelled'");
    $bookings_cancelled = $stmt->fetch(PDO::FETCH_ASSOC)['cancelled'];
    
} catch (PDOException $e) {
    $error = "Erreur de chargement des données: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Gestion des Réservations - I.S.P - Sécurité Professionnelle</title>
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
    /* Design unique et moderne */
    .booking-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 15px;
        color: white;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        height: 80px;
        padding-top: 10px;
    }

    .booking-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        transform: rotate(30deg);
    }

    .booking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    .stats-icon {
        font-size: 2.5rem;
        opacity: 0.8;
        margin-bottom: 10px;
    }

    .timeline-container {
        position: relative;
        padding-left: 30px;
    }

    .timeline-container::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #667eea, #764ba2);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
        padding: 15px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        border-left: 4px solid #667eea;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -27px;
        top: 20px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #667eea;
        border: 3px solid white;
        box-shadow: 0 0 0 3px #667eea;
    }

    .status-badge {
        font-size: 0.75em;
        padding: 0.5em 1em;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-pending { background: linear-gradient(135deg, #ffd700, #ffed4e); color: #000; }
    .status-confirmed { background: linear-gradient(135deg, #28a745, #20c997); color: white; }
    .status-cancelled { background: linear-gradient(135deg, #dc3545, #e83e8c); color: white; }

    .action-btn {
        border: none;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
        margin: 2px;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .btn-confirm { 
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
    }

    .btn-cancel { 
        background: linear-gradient(135deg, #dc3545, #e83e8c);
        color: white;
    }

    .btn-delete { 
        background: linear-gradient(135deg, #6c757d, #495057);
        color: white;
    }

    .booking-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin: 15px 0;
    }

    .detail-item {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 8px;
        border-left: 4px solid #667eea;
    }

    .detail-label {
        font-weight: 600;
        color: #495057;
        font-size: 0.85em;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        color: #212529;
        font-weight: 500;
    }

    .calendar-icon {
        background: linear-gradient(135deg, #667eea, #764ba2);
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .pulse {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    /* Responsive design amélioré */
    @media (max-width: 768px) {
        .booking-details-grid {
            grid-template-columns: 1fr;
        }
        
        .action-btn {
            display: block;
            width: 100%;
            margin: 5px 0;
        }
    }
  </style>
</head>

<body>

  <?php include_once 'Partials/navbar.php' ?>
  <?php include_once 'Partials/sidebar.php' ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Gestion des Réservations de Services</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
          <li class="breadcrumb-item active">Réservations</li>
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
          
          <!-- Cartes de statistiques avec design unique -->
          <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
              <div class="card booking-card">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                      <i class="bi bi-calendar-check stats-icon"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                      <h4 class="mb-0"><?php echo number_format($total_bookings, 0, ',', ' '); ?></h4>
                      <span class="text-white-50">Réservations</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <div class="card booking-card" style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: #000;">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                      <i class="bi bi-clock-history stats-icon"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                      <h4 class="mb-0"><?php echo number_format($bookings_pending, 0, ',', ' '); ?></h4>
                      <span class="text-dark-50">En Attente</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <div class="card booking-card" style="background: linear-gradient(135deg, #28a745, #20c997);">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                      <i class="bi bi-check-circle stats-icon"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                      <h4 class="mb-0"><?php echo number_format($bookings_confirmed, 0, ',', ' '); ?></h4>
                      <span class="text-white-50">Confirmées</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <div class="card booking-card" style="background: linear-gradient(135deg, #dc3545, #e83e8c);">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                      <i class="bi bi-x-circle stats-icon"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                      <h4 class="mb-0"><?php echo number_format($bookings_cancelled, 0, ',', ' '); ?></h4>
                      <span class="text-white-50">Annulées</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Tableau des Réservations -->
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Liste des Réservations</h5>
              
              <div class="table-responsive">
                <table class="table table-hover datatable">
                  <thead>
                    <tr>
                      <th>Client</th>
                      <th>Service</th>
                      <th>Contact</th>
                      <th>Date souhaitée</th>
                      <th>Durée</th>
                      <th>Statut</th>
                      <th>Date de création</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($bookings as $booking): ?>
                    <tr class="fade-in">
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="calendar-icon me-3">
                            <?php echo strtoupper(substr($booking['full_name'], 0, 1)); ?>
                          </div>
                          <div>
                            <strong><?php echo htmlspecialchars($booking['full_name']); ?></strong>
                            <?php if(!empty($booking['address'])): ?>
                              <br><small class="text-muted"><?php echo htmlspecialchars($booking['address']); ?></small>
                            <?php endif; ?>
                          </div>
                        </div>
                      </td>
                      <td>
                        <strong><?php echo htmlspecialchars($booking['service_name']); ?></strong>
                        <?php if(!empty($booking['service_title'])): ?>
                          <br><small class="text-muted"><?php echo htmlspecialchars($booking['service_title']); ?></small>
                        <?php endif; ?>
                      </td>
                      <td>
                        <div>
                          <small><i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($booking['email']); ?></small>
                          <br>
                          <small><i class="bi bi-phone me-1"></i><?php echo htmlspecialchars($booking['phone']); ?></small>
                        </div>
                      </td>
                      <td>
                        <div class="text-center">
                          <strong><?php echo date('d/m/Y', strtotime($booking['preferred_date'])); ?></strong>
                        </div>
                      </td>
                      <td>
                        <span class="badge bg-light text-dark"><?php echo htmlspecialchars($booking['duration'] ?: 'Non spécifiée'); ?></span>
                      </td>
                      <td>
                        <?php 
                        $status_class = [
                            'pending' => 'status-pending',
                            'confirmed' => 'status-confirmed',
                            'cancelled' => 'status-cancelled'
                        ];
                        $status_text = [
                            'pending' => 'En Attente',
                            'confirmed' => 'Confirmée',
                            'cancelled' => 'Annulée'
                        ];
                        ?>
                        <span class="status-badge <?php echo $status_class[$booking['status']]; ?>">
                            <?php echo $status_text[$booking['status']]; ?>
                        </span>
                      </td>
                      <td>
                        <small><?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></small>
                      </td>
                      <td>
                        <div class="btn-group-vertical btn-group-sm">
                          <button type="button" class="btn btn-outline-primary action-btn" 
                                  onclick="viewBooking(<?php echo $booking['id']; ?>)"
                                  title="Voir détails">
                            <i class="bi bi-eye"></i> Détails
                          </button>
                          
                          <?php if($booking['status'] == 'pending'): ?>
                          <button type="button" class="btn action-btn btn-confirm" 
                                  onclick="updateBookingStatus(<?php echo $booking['id']; ?>, 'confirmed')"
                                  title="Confirmer">
                            <i class="bi bi-check-lg"></i> Confirmer
                          </button>
                          <?php endif; ?>
                          
                          <?php if($booking['status'] == 'pending' || $booking['status'] == 'confirmed'): ?>
                          <button type="button" class="btn action-btn btn-cancel" 
                                  onclick="updateBookingStatus(<?php echo $booking['id']; ?>, 'cancelled')"
                                  title="Annuler">
                            <i class="bi bi-x-lg"></i> Annuler
                          </button>
                          <?php endif; ?>
                          
                          <button type="button" class="btn action-btn btn-delete" 
                                  onclick="deleteBooking(<?php echo $booking['id']; ?>, '<?php echo htmlspecialchars($booking['full_name']); ?>')"
                                  title="Supprimer">
                            <i class="bi bi-trash"></i> Supprimer
                          </button>
                        </div>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($bookings)): ?>
                    <tr>
                      <td colspan="8" class="text-center text-muted py-4">
                        <i class="bi bi-calendar-x display-4 d-block mb-2"></i>
                        Aucune réservation trouvée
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

    // Fonction pour afficher les détails d'une réservation
    function viewBooking(bookingId) {
        fetch(`controllers/get_booking.php?booking_id=${bookingId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const booking = data.booking;
                    
                    const status_class = {
                        'pending': 'status-pending',
                        'confirmed': 'status-confirmed', 
                        'cancelled': 'status-cancelled'
                    };
                    
                    const status_text = {
                        'pending': 'En Attente',
                        'confirmed': 'Confirmée',
                        'cancelled': 'Annulée'
                    };

                    Swal.fire({
                        title: 'Détails de la Réservation',
                        html: `
                            <div class="text-start">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="calendar-icon me-3">
                                        ${booking.full_name.charAt(0).toUpperCase()}
                                    </div>
                                    <div>
                                        <h5 class="mb-1">${booking.full_name}</h5>
                                        <span class="status-badge ${status_class[booking.status]}">
                                            ${status_text[booking.status]}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="booking-details-grid">
                                    <div class="detail-item">
                                        <div class="detail-label">Service</div>
                                        <div class="detail-value">${booking.service_name}</div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label">Email</div>
                                        <div class="detail-value">${booking.email}</div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label">Téléphone</div>
                                        <div class="detail-value">${booking.phone}</div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label">Date souhaitée</div>
                                        <div class="detail-value">${new Date(booking.preferred_date).toLocaleDateString('fr-FR')}</div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label">Durée</div>
                                        <div class="detail-value">${booking.duration || 'Non spécifiée'}</div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label">Adresse</div>
                                        <div class="detail-value">${booking.address || 'Non spécifiée'}</div>
                                    </div>
                                </div>
                                
                                ${booking.message ? `
                                <div class="mb-3">
                                    <div class="detail-label">Message</div>
                                    <div class="border p-3 rounded bg-light">
                                        ${booking.message}
                                    </div>
                                </div>
                                ` : ''}
                                
                                <div class="timeline-container mt-4">
                                    <div class="timeline-item">
                                        <strong>Création</strong><br>
                                        <small class="text-muted">${new Date(booking.created_at).toLocaleString('fr-FR')}</small>
                                    </div>
                                    ${booking.updated_at !== booking.created_at ? `
                                    <div class="timeline-item">
                                        <strong>Dernière modification</strong><br>
                                        <small class="text-muted">${new Date(booking.updated_at).toLocaleString('fr-FR')}</small>
                                    </div>
                                    ` : ''}
                                </div>
                            </div>
                        `,
                        icon: 'info',
                        confirmButtonText: 'Fermer',
                        confirmButtonColor: '#667eea',
                        width: 700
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

    // Fonction pour mettre à jour le statut d'une réservation
    function updateBookingStatus(bookingId, newStatus) {
        const statusText = {
            'confirmed': 'confirmer',
            'cancelled': 'annuler'
        };
        
        const statusColor = {
            'confirmed': '#28a745',
            'cancelled': '#dc3545'
        };

        Swal.fire({
            title: `Confirmer l'action`,
            html: `Êtes-vous sûr de vouloir <strong>${statusText[newStatus]}</strong> cette réservation ?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: `Oui, ${statusText[newStatus]}`,
            cancelButtonText: 'Annuler',
            confirmButtonColor: statusColor[newStatus],
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                const data = new FormData();
                data.append('booking_id', bookingId);
                data.append('status', newStatus);

                Swal.fire({
                    title: 'Mise à jour...',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">Mise à jour...</span>
                            </div>
                            <p>Mise à jour du statut en cours</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });

                fetch('controllers/update_booking_status.php', {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Succès!',
                            text: `Réservation ${statusText[newStatus]}ée avec succès`,
                            icon: 'success',
                            confirmButtonText: 'Fermer',
                            confirmButtonColor: statusColor[newStatus]
                        }).then(() => {
                            // Mettre à jour l'interface sans recharger
                            updateBookingRow(bookingId, newStatus);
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

    // Fonction pour supprimer une réservation
    function deleteBooking(bookingId, clientName) {
        Swal.fire({
            title: 'Confirmer la suppression',
            html: `Êtes-vous sûr de vouloir supprimer la réservation de <strong>"${clientName}"</strong> ?<br><small class="text-danger">Cette action est irréversible!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, supprimer!',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                const data = new FormData();
                data.append('booking_id', bookingId);

                Swal.fire({
                    title: 'Suppression...',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-danger mb-3" role="status">
                                <span class="visually-hidden">Suppression...</span>
                            </div>
                            <p>Suppression de la réservation en cours</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });

                fetch('controllers/delete_booking.php', {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Supprimé!',
                            html: `La réservation de <strong>"${data.client_name}"</strong> a été supprimée avec succès`,
                            icon: 'success',
                            confirmButtonColor: '#dc3545'
                        }).then(() => {
                            // Supprimer la ligne du tableau sans recharger
                            removeBookingRow(bookingId);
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

    // Fonction pour mettre à jour une ligne du tableau après modification
    function updateBookingRow(bookingId, newStatus) {
        const row = document.querySelector(`tr[data-booking-id="${bookingId}"]`) || 
                   Array.from(document.querySelectorAll('tbody tr')).find(tr => 
                       tr.querySelector('button[onclick*="' + bookingId + '"]'));
        
        if (row) {
            const statusBadge = row.querySelector('.status-badge');
            const statusText = {
                'pending': ['status-pending', 'En Attente'],
                'confirmed': ['status-confirmed', 'Confirmée'],
                'cancelled': ['status-cancelled', 'Annulée']
            };
            
            // Mettre à jour le badge de statut
            statusBadge.className = `status-badge ${statusText[newStatus][0]}`;
            statusBadge.textContent = statusText[newStatus][1];
            
            // Mettre à jour les boutons d'action
            const actionCell = row.querySelector('td:last-child');
            actionCell.innerHTML = generateActionButtons(bookingId, newStatus, row.querySelector('.calendar-icon').textContent.trim());
            
            // Ajouter une animation de mise à jour
            row.classList.add('fade-in');
            setTimeout(() => row.classList.remove('fade-in'), 500);
        }
    }

    // Fonction pour supprimer une ligne du tableau
    function removeBookingRow(bookingId) {
        const row = document.querySelector(`tr[data-booking-id="${bookingId}"]`) || 
                   Array.from(document.querySelectorAll('tbody tr')).find(tr => 
                       tr.querySelector('button[onclick*="' + bookingId + '"]'));
        
        if (row) {
            row.style.opacity = '0';
            row.style.transform = 'translateX(-100px)';
            setTimeout(() => {
                row.remove();
                // Mettre à jour les statistiques
                updateStats();
            }, 300);
        }
    }

    // Fonction pour générer les boutons d'action
    function generateActionButtons(bookingId, status, clientInitial) {
        let buttons = `
            <button type="button" class="btn btn-outline-primary action-btn" 
                    onclick="viewBooking(${bookingId})"
                    title="Voir détails">
                <i class="bi bi-eye"></i> Détails
            </button>
        `;
        
        if(status === 'pending') {
            buttons += `
                <button type="button" class="btn action-btn btn-confirm" 
                        onclick="updateBookingStatus(${bookingId}, 'confirmed')"
                        title="Confirmer">
                    <i class="bi bi-check-lg"></i> Confirmer
                </button>
            `;
        }
        
        if(status === 'pending' || status === 'confirmed') {
            buttons += `
                <button type="button" class="btn action-btn btn-cancel" 
                        onclick="updateBookingStatus(${bookingId}, 'cancelled')"
                        title="Annuler">
                    <i class="bi bi-x-lg"></i> Annuler
                </button>
            `;
        }
        
        buttons += `
            <button type="button" class="btn action-btn btn-delete" 
                    onclick="deleteBooking(${bookingId}, '${clientInitial}')"
                    title="Supprimer">
                <i class="bi bi-trash"></i> Supprimer
            </button>
        `;
        
        return `<div class="btn-group-vertical btn-group-sm">${buttons}</div>`;
    }

    // Fonction pour mettre à jour les statistiques (optionnel)
    function updateStats() {
        // Cette fonction pourrait faire un appel AJAX pour mettre à jour les stats
        // Pour l'instant, on se contente de recharger la page pour la simplicité
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }

    // Ajouter des data-attributes aux lignes pour faciliter la sélection
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach((row, index) => {
            const buttons = row.querySelectorAll('button');
            const bookingIdMatch = buttons[0].getAttribute('onclick').match(/\d+/);
            if (bookingIdMatch) {
                row.setAttribute('data-booking-id', bookingIdMatch[0]);
            }
        });
    });
  </script>

</body>

</html>
