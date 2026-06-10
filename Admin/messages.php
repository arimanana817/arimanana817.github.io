<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("location:login");
}

require_once 'controllers/db.php';

// Récupérer la liste des contacts depuis la base de données
try {
    $stmt = $base->query("SELECT * FROM contacts ORDER BY created_at DESC");
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Statistiques basées sur les données réelles
    $stmt = $base->query("SELECT COUNT(*) as total FROM contacts");
    $total_contacts = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $base->query("SELECT COUNT(*) as today FROM contacts WHERE created_at >= CURDATE() AND created_at < CURDATE() + INTERVAL 1 DAY");
    $contacts_today = $stmt->fetch(PDO::FETCH_ASSOC)['today'];
    
    $stmt = $base->query("SELECT COUNT(*) as week FROM contacts WHERE created_at >= CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY AND created_at < CURDATE() + INTERVAL 1 DAY");
    $contacts_week = $stmt->fetch(PDO::FETCH_ASSOC)['week'];
    
    $stmt = $base->query("SELECT COUNT(*) as month FROM contacts WHERE created_at >= CURDATE() - INTERVAL (DAY(CURDATE())-1) DAY AND created_at < CURDATE() + INTERVAL 1 DAY");
    $contacts_month = $stmt->fetch(PDO::FETCH_ASSOC)['month'];
    
} catch (PDOException $e) {
    $error = "Erreur de chargement des données: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Gestion des Contacts - I.S.P - Sécurité Professionnelle</title>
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
    :root {
      --primary-color: #4154f1;
      --secondary-color: #717ff5;
      --success-color: #28a745;
      --warning-color: #ffc107;
      --danger-color: #dc3545;
      --light-color: #f8f9fa;
      --dark-color: #212529;
      --gray-color: #6c757d;
      --light-gray: #e9ecef;
    }
    
    .contact-card {
      border-radius: 12px;
      border: none;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      margin-bottom: 20px;
      overflow: hidden;
      position: relative;
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    }
    
    .contact-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .contact-card.new {
      border-left: 4px solid var(--primary-color);
    }
    
    .contact-card.important {
      border-left: 4px solid var(--warning-color);
    }
    
    .contact-card.replied {
      border-left: 4px solid var(--success-color);
    }
    
    .contact-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      padding: 20px;
      border-bottom: 1px solid var(--light-gray);
      background-color: rgba(248, 249, 250, 0.5);
    }
    
    .contact-sender {
      display: flex;
      align-items: center;
    }
    
    .sender-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 18px;
      margin-right: 15px;
      box-shadow: 0 4px 8px rgba(65, 84, 241, 0.2);
    }
    
    .sender-info h5 {
      margin: 0;
      font-weight: 600;
      color: var(--dark-color);
    }
    
    .sender-info p {
      margin: 0;
      font-size: 14px;
      color: var(--gray-color);
    }
    
    .contact-meta {
      text-align: right;
    }
    
    .contact-date {
      font-size: 14px;
      color: var(--gray-color);
      margin-bottom: 5px;
    }
    
    .contact-tags {
      display: flex;
      gap: 5px;
      justify-content: flex-end;
    }
    
    .contact-tag {
      font-size: 12px;
      padding: 3px 8px;
      border-radius: 20px;
    }
    
    .contact-body {
      padding: 20px;
    }
    
    .contact-subject {
      font-weight: 600;
      color: var(--dark-color);
      margin-bottom: 10px;
      font-size: 16px;
    }
    
    .contact-preview {
      color: var(--gray-color);
      line-height: 1.6;
      margin-bottom: 15px;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    
    .contact-actions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    
    .btn-action {
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 14px;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 5px;
      border: none;
      font-weight: 500;
    }
    
    .btn-action:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .stats-card {
      border-radius: 12px;
      border: none;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    }
    
    .stats-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .stats-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
    }
    
    .stats-card.total::before {
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    }
    
    .stats-card.today::before {
      background: linear-gradient(135deg, var(--success-color) 0%, #4cd964 100%);
    }
    
    .stats-card.week::before {
      background: linear-gradient(135deg, var(--warning-color) 0%, #ffd54f 100%);
    }
    
    .stats-card.month::before {
      background: linear-gradient(135deg, #6f42c1 0%, #a370f7 100%);
    }
    
    .stats-icon {
      width: 60px;
      height: 60px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: white;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .stats-icon.total {
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    }
    
    .stats-icon.today {
      background: linear-gradient(135deg, var(--success-color) 0%, #4cd964 100%);
    }
    
    .stats-icon.week {
      background: linear-gradient(135deg, var(--warning-color) 0%, #ffd54f 100%);
    }
    
    .stats-icon.month {
      background: linear-gradient(135deg, #6f42c1 0%, #a370f7 100%);
    }
    
    .filter-section {
      background-color: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      margin-bottom: 25px;
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    }
    
    .filter-tabs {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    
    .filter-tab {
      padding: 8px 16px;
      border-radius: 20px;
      background-color: var(--light-color);
      color: var(--gray-color);
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
      border: 1px solid transparent;
      font-weight: 500;
    }
    
    .filter-tab.active {
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
      color: white;
      box-shadow: 0 4px 8px rgba(65, 84, 241, 0.2);
    }
    
    .filter-tab:hover:not(.active) {
      border-color: var(--primary-color);
      color: var(--primary-color);
      transform: translateY(-2px);
    }
    
    .search-box {
      position: relative;
    }
    
    .search-box input {
      padding-left: 40px;
      border-radius: 20px;
      border: 1px solid var(--light-gray);
      transition: all 0.3s ease;
    }
    
    .search-box input:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(65, 84, 241, 0.25);
    }
    
    .search-box i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-color);
    }
    
    .empty-state {
      text-align: center;
      padding: 60px 20px;
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .empty-state i {
      font-size: 80px;
      color: var(--light-gray);
      margin-bottom: 20px;
      opacity: 0.5;
    }
    
    .empty-state h4 {
      color: var(--gray-color);
      margin-bottom: 10px;
      font-weight: 600;
    }
    
    .empty-state p {
      color: var(--gray-color);
      max-width: 400px;
      margin: 0 auto 20px;
      line-height: 1.6;
    }
    
    .contact-detail-modal .modal-content {
      border-radius: 12px;
      border: none;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    }
    
    .contact-detail-modal .modal-header {
      border-bottom: 1px solid var(--light-gray);
      padding: 20px 25px;
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    }
    
    .contact-detail-modal .modal-body {
      padding: 25px;
    }
    
    .contact-content {
      background-color: white;
      border-radius: 8px;
      padding: 20px;
      margin-top: 20px;
      border: 1px solid var(--light-gray);
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .reply-section {
      margin-top: 30px;
      padding-top: 20px;
      border-top: 1px solid var(--light-gray);
    }
    
    .reply-form textarea {
      border-radius: 8px;
      resize: vertical;
      min-height: 120px;
      border: 1px solid var(--light-gray);
      transition: all 0.3s ease;
    }
    
    .reply-form textarea:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(65, 84, 241, 0.25);
    }
    
    .export-btn {
      background: linear-gradient(135deg, var(--success-color) 0%, #4cd964 100%);
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      font-weight: 600;
      transition: all 0.3s ease;
      color: white;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .export-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
      color: white;
    }
    
    @media (max-width: 768px) {
      .contact-header {
        flex-direction: column;
        align-items: flex-start;
      }
      
      .contact-meta {
        margin-top: 10px;
        text-align: left;
        width: 100%;
      }
      
      .contact-tags {
        justify-content: flex-start;
      }
      
      .contact-actions {
        flex-wrap: wrap;
      }
      
      .btn-action {
        flex: 1;
        min-width: 120px;
        justify-content: center;
      }
    }
    
    /* Animation de chargement */
    .loading-spinner {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 3px solid rgba(255,255,255,.3);
      border-radius: 50%;
      border-top-color: #fff;
      animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    
    /* Badge pour nouveaux contacts */
    .new-badge {
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
      color: white;
      padding: 2px 8px;
      border-radius: 10px;
      font-size: 10px;
      font-weight: 600;
      margin-left: 8px;
    }
  </style>
</head>

<body>

  <?php include_once 'Partials/navbar.php' ?>
  <?php include_once 'Partials/sidebar.php' ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Gestion des Contacts</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
          <li class="breadcrumb-item active">Contacts</li>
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
        <!-- Cartes de statistiques -->
        <div class="col-xl-3 col-md-6 mb-4">
          <div class="card stats-card total">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="stats-icon total me-3">
                  <i class="bi bi-envelope"></i>
                </div>
                <div>
                  <h4 class="mb-0"><?php echo number_format($total_contacts, 0, ',', ' '); ?></h4>
                  <span class="text-muted">Contacts Totaux</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
          <div class="card stats-card today">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="stats-icon today me-3">
                  <i class="bi bi-calendar-day"></i>
                </div>
                <div>
                  <h4 class="mb-0"><?php echo number_format($contacts_today, 0, ',', ' '); ?></h4>
                  <span class="text-muted">Aujourd'hui</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
          <div class="card stats-card week">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="stats-icon week me-3">
                  <i class="bi bi-calendar-week"></i>
                </div>
                <div>
                  <h4 class="mb-0"><?php echo number_format($contacts_week, 0, ',', ' '); ?></h4>
                  <span class="text-muted">Cette semaine</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
          <div class="card stats-card month">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="stats-icon month me-3">
                  <i class="bi bi-calendar-month"></i>
                </div>
                <div>
                  <h4 class="mb-0"><?php echo number_format($contacts_month, 0, ',', ' '); ?></h4>
                  <span class="text-muted">Ce mois</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Section Filtres et Recherche -->
      <div class="filter-section">
        <div class="row align-items-center">
          <div class="col-md-6">
            <div class="filter-tabs">
              <div class="filter-tab active" data-filter="all">Tous les contacts</div>
              <div class="filter-tab" data-filter="today">Aujourd'hui</div>
              <div class="filter-tab" data-filter="week">Cette semaine</div>
              <div class="filter-tab" data-filter="month">Ce mois</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex gap-2 justify-content-end">
              <div class="search-box flex-grow-1">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control" id="searchInput" placeholder="Rechercher un contact...">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Liste des Contacts -->
      <div class="row">
        <div class="col-12">
          <?php if(empty($contacts)): ?>
            <div class="empty-state">
              <i class="bi bi-envelope-open"></i>
              <h4>Aucun contact trouvé</h4>
              <p>Vous n'avez reçu aucun message de contact pour le moment. Les demandes de vos clients apparaîtront ici.</p>
              <button class="btn btn-primary" onclick="window.location.reload()">
                <i class="bi bi-arrow-clockwise"></i> Actualiser
              </button>
            </div>
          <?php else: ?>
            <?php 
            foreach($contacts as $contact): 
              // Déterminer si le contact est récent (moins de 24h)
              $isNew = (time() - strtotime($contact['created_at'])) < (24 * 60 * 60);
              $avatarText = strtoupper(substr($contact['name'], 0, 1));
            ?>
              <div class="contact-card <?php echo $isNew ? 'new' : ''; ?>" 
                   data-date="<?php echo $contact['created_at']; ?>"
                   data-name="<?php echo htmlspecialchars($contact['name']); ?>"
                   data-email="<?php echo htmlspecialchars($contact['email']); ?>"
                   data-subject="<?php echo htmlspecialchars($contact['subject']); ?>">
                <div class="contact-header">
                  <div class="contact-sender">
                    <div class="sender-avatar">
                      <?php echo $avatarText; ?>
                    </div>
                    <div class="sender-info">
                      <h5>
                        <?php echo htmlspecialchars($contact['name']); ?>
                        <?php if($isNew): ?>
                          <span class="new-badge">NOUVEAU</span>
                        <?php endif; ?>
                      </h5>
                      <p><?php echo htmlspecialchars($contact['email']); ?></p>
                      <?php if(!empty($contact['phone'])): ?>
                        <p class="mb-0"><small><?php echo htmlspecialchars($contact['phone']); ?></small></p>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="contact-meta">
                    <div class="contact-date">
                      <?php echo date('d/m/Y à H:i', strtotime($contact['created_at'])); ?>
                    </div>
                    <div class="contact-tags">
                      <?php if($isNew): ?>
                        <span class="contact-tag bg-primary text-white">Nouveau</span>
                      <?php endif; ?>
                      <span class="contact-tag bg-secondary text-white"><?php echo htmlspecialchars($contact['subject']); ?></span>
                    </div>
                  </div>
                </div>
                <div class="contact-body">
                  <div class="contact-subject">
                    <?php echo htmlspecialchars($contact['subject']); ?>
                  </div>
                  <div class="contact-preview">
                    <?php echo htmlspecialchars($contact['message']); ?>
                  </div>
                  <div class="contact-actions">
                    <button class="btn btn-primary btn-action" onclick="viewContact(<?php echo $contact['id']; ?>)">
                      <i class="bi bi-eye"></i> Voir
                    </button>
                    <button class="btn btn-success btn-action" onclick="replyContact(<?php echo $contact['id']; ?>)">
                      <i class="bi bi-reply"></i> Répondre
                    </button>
                    <button class="btn btn-danger btn-action" onclick="deleteContact(<?php echo $contact['id']; ?>, '<?php echo htmlspecialchars($contact['name']); ?>')">
                      <i class="bi bi-trash"></i> Supprimer
                    </button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

  </main>

  <!-- Modal pour afficher les détails d'un contact -->
  <div class="modal fade contact-detail-modal" id="contactDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Détails du contact</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="contactDetailContent">
          <!-- Le contenu sera chargé dynamiquement -->
        </div>
      </div>
    </div>
  </div>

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
    // Filtrage des contacts
    document.addEventListener('DOMContentLoaded', function() {
      const filterTabs = document.querySelectorAll('.filter-tab');
      const contactCards = document.querySelectorAll('.contact-card');
      const searchInput = document.getElementById('searchInput');
      
      // Filtrage par onglet
      filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
          const filter = this.getAttribute('data-filter');
          
          // Mettre à jour l'onglet actif
          filterTabs.forEach(t => t.classList.remove('active'));
          this.classList.add('active');
          
          // Filtrer les contacts
          contactCards.forEach(card => {
            const contactDate = new Date(card.getAttribute('data-date'));
            const today = new Date();
            const thisWeek = new Date(today.getFullYear(), today.getMonth(), today.getDate() - today.getDay());
            const thisMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            
            let show = false;
            
            switch(filter) {
              case 'all':
                show = true;
                break;
              case 'today':
                show = contactDate.toDateString() === today.toDateString();
                break;
              case 'week':
                show = contactDate >= thisWeek;
                break;
              case 'month':
                show = contactDate >= thisMonth;
                break;
            }
            
            card.style.display = show ? 'block' : 'none';
          });
        });
      });
      
      // Recherche de contacts
      searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        contactCards.forEach(card => {
          const name = card.getAttribute('data-name').toLowerCase();
          const email = card.getAttribute('data-email').toLowerCase();
          const subject = card.getAttribute('data-subject').toLowerCase();
          const cardText = card.textContent.toLowerCase();
          
          const matches = name.includes(searchTerm) || 
                         email.includes(searchTerm) || 
                         subject.includes(searchTerm) ||
                         cardText.includes(searchTerm);
          
          card.style.display = matches ? 'block' : 'none';
        });
      });
    });
    
    // Fonction pour afficher les détails d'un contact
    function viewContact(contactId) {
      fetch(`controllers/get_contact.php?contact_id=${contactId}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const contact = data.contact;
            const modalContent = document.getElementById('contactDetailContent');
            
            // Générer l'avatar basé sur le nom
            const avatarText = contact.name.charAt(0).toUpperCase();
            
            modalContent.innerHTML = `
              <div class="contact-detail">
                <div class="d-flex align-items-center mb-4">
                  <div class="sender-avatar me-3">
                    ${avatarText}
                  </div>
                  <div>
                    <h5 class="mb-1">${contact.name}</h5>
                    <p class="mb-0 text-muted">${contact.email}</p>
                    ${contact.phone ? `<p class="mb-0"><small>Téléphone: ${contact.phone}</small></p>` : ''}
                  </div>
                </div>
                
                <div class="mb-3">
                  <h6>Sujet:</h6>
                  <p class="mb-0 fw-semibold">${contact.subject}</p>
                </div>
                
                <div class="mb-3">
                  <h6>Date d'envoi:</h6>
                  <p class="mb-0">${new Date(contact.created_at).toLocaleDateString('fr-FR')} à ${new Date(contact.created_at).toLocaleTimeString('fr-FR')}</p>
                </div>
                
                <div class="contact-content">
                  <h6>Message:</h6>
                  <p class="mb-0" style="white-space: pre-wrap;">${contact.message}</p>
                </div>
                
                <div class="reply-section">
                  <h6>Répondre:</h6>
                  <form id="replyForm">
                    <div class="mb-3">
                      <textarea class="form-control" id="replyMessage" placeholder="Tapez votre réponse ici..." required></textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                      <button type="button" class="btn btn-primary" onclick="sendReply(${contact.id})">
                        <i class="bi bi-send me-1"></i> Envoyer la réponse
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            `;
            
            // Afficher le modal
            const modal = new bootstrap.Modal(document.getElementById('contactDetailModal'));
            modal.show();
          } else {
            Swal.fire('Erreur', data.message, 'error');
          }
        })
        .catch(error => {
          console.error('Erreur:', error);
          Swal.fire('Erreur', 'Une erreur est survenue lors du chargement du contact', 'error');
        });
    }
    
    // Fonction pour envoyer une réponse
    function sendReply(contactId) {
      const replyMessage = document.getElementById('replyMessage').value;
      
      if (!replyMessage.trim()) {
        Swal.fire('Erreur', 'Veuillez saisir un message de réponse', 'error');
        return;
      }
      
      const data = new FormData();
      data.append('contact_id', contactId);
      data.append('reply_message', replyMessage);
      
      Swal.fire({
        title: 'Envoi en cours...',
        html: `
          <div class="text-center">
            <div class="spinner-border text-primary mb-3" role="status">
              <span class="visually-hidden">Envoi...</span>
            </div>
            <p>Envoi de votre réponse</p>
          </div>
        `,
        showConfirmButton: false,
        allowOutsideClick: false
      });
      
      fetch('controllers/send_reply.php', {
        method: 'POST',
        body: data
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          Swal.fire({
            title: 'Succès!',
            text: 'Votre réponse a été envoyée avec succès',
            icon: 'success',
            confirmButtonText: 'Fermer',
            confirmButtonColor: '#28a745'
          }).then(() => {
            // Fermer le modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('contactDetailModal'));
            modal.hide();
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
    
    // Fonction pour répondre à un contact (version rapide)
    function replyContact(contactId) {
      fetch(`controllers/get_contact.php?contact_id=${contactId}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const contact = data.contact;
            
            Swal.fire({
              title: 'Répondre à ' + contact.name,
              input: 'textarea',
              inputLabel: 'Votre réponse',
              inputPlaceholder: 'Tapez votre réponse ici...',
              inputAttributes: {
                'aria-label': 'Tapez votre réponse ici'
              },
              showCancelButton: true,
              confirmButtonText: 'Envoyer',
              cancelButtonText: 'Annuler',
              confirmButtonColor: '#4154f1',
              preConfirm: (reply) => {
                if (!reply) {
                  Swal.showValidationMessage('Veuillez saisir un message de réponse');
                }
                return reply;
              }
            }).then((result) => {
              if (result.isConfirmed) {
                const data = new FormData();
                data.append('contact_id', contactId);
                data.append('reply_message', result.value);
                
                Swal.fire({
                  title: 'Envoi en cours...',
                  html: `
                    <div class="text-center">
                      <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Envoi...</span>
                      </div>
                      <p>Envoi de votre réponse</p>
                    </div>
                  `,
                  showConfirmButton: false,
                  allowOutsideClick: false
                });
                
                fetch('controllers/send_reply.php', {
                  method: 'POST',
                  body: data
                })
                .then(response => response.json())
                .then(data => {
                  if (data.success) {
                    Swal.fire({
                      title: 'Succès!',
                      text: 'Votre réponse a été envoyée avec succès',
                      icon: 'success',
                      confirmButtonText: 'Fermer',
                      confirmButtonColor: '#28a745'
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
          } else {
            Swal.fire('Erreur', data.message, 'error');
          }
        })
        .catch(error => {
          console.error('Erreur:', error);
          Swal.fire('Erreur', 'Une erreur est survenue lors du chargement du contact', 'error');
        });
    }
    
    // Fonction pour supprimer un contact
    function deleteContact(contactId, contactName) {
      Swal.fire({
        title: 'Confirmer la suppression',
        html: `Êtes-vous sûr de vouloir supprimer le contact de <strong>"${contactName}"</strong> ?<br><small class="text-danger">Cette action est irréversible!</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, supprimer!',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d'
      }).then((result) => {
        if (result.isConfirmed) {
          const data = new FormData();
          data.append('contact_id', contactId);
          
          Swal.fire({
            title: 'Suppression...',
            html: `
              <div class="text-center">
                <div class="spinner-border text-danger mb-3" role="status">
                  <span class="visually-hidden">Suppression...</span>
                </div>
                <p>Suppression du contact en cours</p>
              </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
          });
          
          fetch('controllers/delete_contact.php', {
            method: 'POST',
            body: data
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              Swal.fire({
                title: 'Supprimé!',
                html: `Le contact de <strong>"${data.contact_name}"</strong> a été supprimé avec succès`,
                icon: 'success',
                confirmButtonColor: '#dc3545'
              }).then(() => {
                // Recharger la page pour mettre à jour l'interface
                window.location.reload();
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
    
    // Fonction pour exporter les contacts
    function exportContacts() {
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
      
      fetch('controllers/export_contacts.php')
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
  </script>

</body>

</html>
