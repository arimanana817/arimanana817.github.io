<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../controllers/database.php';

$username = $_SESSION['username'];
$fullname = $_SESSION['fullname'];
$id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

// Récupérer les notifications du jour
$today = date('Y-m-d');

// Récupérer les réservations du jour
$from = $today . ' 00:00:00';
$to = $today . ' 23:59:59';
$stmt = $pdo->prepare("
    SELECT b.*, s.title as service_title 
    FROM bookings b 
    LEFT JOIN services s ON b.service_id = s.id 
    WHERE b.created_at >= ? AND b.created_at <= ? 
    ORDER BY b.created_at DESC
");
$stmt->execute([$from, $to]);
$bookings_today = $stmt->fetchAll();

// Récupérer les feedbacks du jour
$stmt = $pdo->prepare("
    SELECT * FROM feedbacks 
    WHERE created_at >= ? AND created_at <= ? 
    ORDER BY created_at DESC
");
$stmt->execute([$from, $to]);
$feedbacks_today = $stmt->fetchAll();

// Récupérer les messages de contact du jour
$stmt = $pdo->prepare("
    SELECT * FROM contacts 
    WHERE created_at >= ? AND created_at <= ? 
    ORDER BY created_at DESC
");
$stmt->execute([$from, $to]);
$messages_today = $stmt->fetchAll();

// Compter le total des notifications
$total_notifications = count($bookings_today) + count($feedbacks_today);
$total_messages = count($messages_today);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <script>
        let notificationCheckInterval;
        
        function startNotificationChecker() {
            // Vérifier les nouvelles notifications toutes les 15 secondes
            notificationCheckInterval = setInterval(checkNewNotifications, 15000);
        }
        
        function checkNewNotifications() {
            fetch('../controllers/check_notifications.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.has_new_notifications) {
                        updateAllNotificationBadges(data);
                        showNewNotificationAlert(data);
                    }
                })
                .catch(error => console.error('Erreur:', error));
        }
        
        function updateAllNotificationBadges(data) {
            // Mettre à jour le badge principal des notifications
            const mainBadge = document.querySelector('.notification-badge');
            if (mainBadge && data.total_notifications !== undefined) {
                mainBadge.textContent = data.total_notifications;
                if (data.total_notifications > 0) {
                    mainBadge.classList.add('pulse');
                    setTimeout(() => mainBadge.classList.remove('pulse'), 2000);
                }
            }
            
            // Mettre à jour le header des notifications
            const notificationHeader = document.querySelector('.notifications .dropdown-header .badge');
            if (notificationHeader && data.total_notifications !== undefined) {
                notificationHeader.textContent = data.total_notifications;
            }
        }
        
        function showNewNotificationAlert(data) {
            if (data.new_items && (data.new_items.bookings.length > 0 || data.new_items.feedbacks.length > 0)) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                });
                
                let message = 'Nouvelles notifications:';
                if (data.new_items.bookings.length > 0) {
                    message += ` ${data.new_items.bookings.length} nouvelle(s) réservation(s)`;
                }
                if (data.new_items.feedbacks.length > 0) {
                    if (data.new_items.bookings.length > 0) message += ',';
                    message += ` ${data.new_items.feedbacks.length} nouveau(x) feedback(s)`;
                }
                
                Toast.fire({
                    icon: 'info',
                    title: message
                });
            }
        }
        
        // Fonction pour vérifier les nouveaux messages
        function checkNewMessages() {
            fetch('../controllers/check_message.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.has_new_messages) {
                        updateMessageBadge(data);
                    }
                })
                .catch(error => console.error('Erreur:', error));
        }
        
        function updateMessageBadge(data) {
            const messageBadge = document.querySelector('.message-badge');
            if (messageBadge && data.total_messages !== undefined) {
                messageBadge.textContent = data.total_messages;
                if (data.total_messages > 0) {
                    messageBadge.classList.add('pulse');
                    setTimeout(() => messageBadge.classList.remove('pulse'), 2000);
                }
            }
            
            // Mettre à jour le header des messages
            const messageHeader = document.querySelector('.messages .dropdown-header .badge');
            if (messageHeader && data.total_messages !== undefined) {
                messageHeader.textContent = data.total_messages;
            }
        }
        
        // Fonction de déconnexion sans rechargement
        function logout() {
            Swal.fire({
                title: 'Êtes-vous sûr?',
                text: "Vous serez déconnecté de votre session.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, déconnecter!',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Afficher l'indicateur de chargement
                    Swal.fire({
                        title: 'Déconnexion...',
                        text: 'Fermeture de votre session',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Effectuer la requête de déconnexion
                    fetch('../controllers/logout.php')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Déconnecté!',
                                    text: 'Vous avez été déconnecté avec succès.',
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.href = '../index.php';
                                });
                            } else {
                                Swal.fire('Erreur!', 'Erreur lors de la déconnexion.', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Erreur:', error);
                            Swal.fire('Erreur!', 'Erreur lors de la déconnexion.', 'error');
                        });
                }
            });
        }
        
        // Démarrer la vérification des notifications au chargement
        document.addEventListener('DOMContentLoaded', function() {
            startNotificationChecker();
            // Démarrer aussi la vérification des messages
            setInterval(checkNewMessages, 15000);
        });
    </script>
    <style>
        .notification-badge, .message-badge {
            transition: all 0.3s ease;
        }
        
        .pulse {
            animation: pulse 1s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .notification-item, .message-item {
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        
        .notification-booking {
            border-left-color: #4154f1;
        }
        
        .notification-feedback {
            border-left-color: #28a745;
        }
        
        .notification-message {
            border-left-color: #ffc107;
        }
        
        .notification-time {
            font-size: 0.75rem;
            color: #6c757d;
        }
        
        .notification-empty, .message-empty {
            text-align: center;
            padding: 2rem;
            color: #6c757d;
        }
        
        .notification-icon, .message-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            flex-shrink: 0;
        }
        
        .icon-booking {
            background: linear-gradient(135deg, #4154f1, #717ff5);
            color: white;
        }
        
        .icon-feedback {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }
        
        .icon-message {
            background: linear-gradient(135deg, #ffc107, #ffd54f);
            color: white;
        }
        
        .dropdown-menu {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .notification-content, .message-content {
            flex: 1;
            min-width: 0;
        }
        
        .notification-text, .message-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 250px;
        }
        
        .message-preview {
            font-size: 0.875rem;
            color: #6c757d;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 250px;
        }
    </style>
</head>
<body>
  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center">
        <img src="assets/img/logo-isp.svg" alt="I.S.P" width="28" height="28">
        <span class="d-none d-lg-block">I.S.P</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>

    <div class="search-bar">
      <h3>Bienvenue <b><?= htmlspecialchars($username) ?></b></h3>
    </div>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle" href="#">
            <i class="bi bi-search"></i>
          </a>
        </li>

        <!-- Notifications -->
        <li class="nav-item dropdown">
          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown" id="notificationDropdown">
            <i class="bi bi-bell"></i>
            <span class="badge bg-primary badge-number notification-badge"><?= $total_notifications ?></span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
            <li class="dropdown-header">
              Notifications du jour
              <span class="badge rounded-pill bg-primary p-2 ms-2"><?= $total_notifications ?></span>
            </li>
            <li><hr class="dropdown-divider"></li>

            <?php if ($total_notifications > 0): ?>
                <!-- Réservations du jour -->
                <?php foreach($bookings_today as $booking): ?>
                <li class="notification-item notification-booking">
                  <div class="d-flex align-items-start p-2">
                    <div class="notification-icon icon-booking">
                      <i class="bi bi-calendar-plus"></i>
                    </div>
                    <div class="notification-content">
                      <div class="notification-text">
                        <strong>Nouvelle réservation</strong><br>
                        <?= htmlspecialchars($booking['full_name']) ?> - <?= htmlspecialchars($booking['service_name']) ?>
                      </div>
                      <div class="notification-time">
                        <i class="bi bi-clock"></i> <?= date('H:i', strtotime($booking['created_at'])) ?>
                      </div>
                    </div>
                  </div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <?php endforeach; ?>

                <!-- Feedbacks du jour -->
                <?php foreach($feedbacks_today as $feedback): ?>
                <li class="notification-item notification-feedback">
                  <div class="d-flex align-items-start p-2">
                    <div class="notification-icon icon-feedback">
                      <i class="bi bi-chat-quote"></i>
                    </div>
                    <div class="notification-content">
                      <div class="notification-text">
                        <strong>Nouveau feedback</strong><br>
                        <?= htmlspecialchars($feedback['fullname']) ?> - Note: <?= $feedback['rating'] ?>/10
                      </div>
                      <div class="notification-time">
                        <i class="bi bi-clock"></i> <?= date('H:i', strtotime($feedback['created_at'])) ?>
                      </div>
                    </div>
                  </div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="notification-empty">
                  <i class="bi bi-bell-slash display-4 d-block mb-2"></i>
                  Aucune notification aujourd'hui
                </li>
            <?php endif; ?>

            <li class="dropdown-footer">
              <a href="#" onclick="markAllAsRead()">Marquer tout comme lu</a>
            </li>
          </ul>
        </li>

        <!-- Messages -->
        <li class="nav-item dropdown">
          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown" id="messageDropdown">
            <i class="bi bi-chat-left-text"></i>
            <span class="badge bg-success badge-number message-badge"><?= $total_messages ?></span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
            <li class="dropdown-header">
              Messages de contact
              <a href="messages.php"><span class="badge rounded-pill bg-primary p-2 ms-2"><?= $total_messages ?></span></a>
            </li>
            <li><hr class="dropdown-divider"></li>

            <?php if ($total_messages > 0): ?>
                <?php foreach($messages_today as $message): ?>
                <li class="message-item">
                  <div class="d-flex align-items-start p-2">
                    <div class="message-icon icon-message">
                      <i class="bi bi-envelope"></i>
                    </div>
                    <div class="message-content">
                      <div class="message-text">
                        <strong><?= htmlspecialchars($message['name']) ?></strong><br>
                        <small><?= htmlspecialchars($message['email']) ?></small>
                      </div>
                      <div class="message-preview">
                        <strong><?= htmlspecialchars($message['subject']) ?></strong><br>
                        <?= htmlspecialchars(substr($message['message'], 0, 50)) ?>...
                      </div>
                      <div class="notification-time">
                        <i class="bi bi-clock"></i> <?= date('H:i', strtotime($message['created_at'])) ?>
                      </div>
                    </div>
                  </div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="message-empty">
                  <i class="bi bi-chat-left display-4 d-block mb-2"></i>
                  Aucun message aujourd'hui
                </li>
            <?php endif; ?>

            <li class="dropdown-footer">
              <a href="messages">Voir tous les messages</a>
            </li>
          </ul>
        </li>

        <!-- Profile -->
        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="uploads/profiles/<?= htmlspecialchars($user['profile_picture']) ?>" alt="Profile" class="rounded-circle" onerror="this.src='assets/img/default-profile.png'">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?= htmlspecialchars($username) ?></span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?= htmlspecialchars($fullname) ?></h6>
              <span><?= htmlspecialchars($user['position']) ?></span>
            </li>
            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="profile">
                <i class="bi bi-person"></i>
                <span>Mon profil</span>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="settings">
                <i class="bi bi-gear"></i>
                <span>Paramètres</span>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                <i class="bi bi-question-circle"></i>
                <span>Aide (FAQ)</span>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="#" onclick="logout(); return false;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Déconnecter</span>
              </a>
            </li>
          </ul>
        </li>

      </ul>
    </nav>

  </header>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <script>
    function markAllAsRead() {
        // Fermer le dropdown
        const dropdown = document.querySelector('.notifications');
        const bsDropdown = bootstrap.Dropdown.getInstance(document.getElementById('notificationDropdown'));
        if (bsDropdown) {
            bsDropdown.hide();
        }
        
        // Afficher une confirmation
        Swal.fire({
            title: 'Notifications marquées comme lues',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
        
        // Réinitialiser les badges (simulation)
        document.querySelector('.notification-badge').textContent = '0';
        document.querySelector('.notifications .dropdown-header .badge').textContent = '0';
    }
  </script>
</body>
</html>