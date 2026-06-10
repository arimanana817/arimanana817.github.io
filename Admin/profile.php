<?php
session_start();
require_once 'controllers/db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login');
    exit();
}

// Récupérer les informations de l'utilisateur
$user = null;
try {
    $user_id = $_SESSION['user_id'];
    $query = "SELECT id, username, fullname, email, phone, position, profile_picture, birthdate, created_at FROM users WHERE id = :id";
    $stmt = $base->prepare($query);
    $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy();
        header('Location: login');
        exit();
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - I.S.P Sécurité</title>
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

    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-bg: #f8f9fa;
            --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        .profile-header {
            /* background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white; */
            padding: 3rem 0;
            margin-bottom: 2rem;
        }

        .profile-card {
            border: none;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            overflow: hidden;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .profile-image-container {
            position: relative;
            display: inline-block;
            border-radius: 50%;
            padding: 5px;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
        }

        .profile-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
        }

        .profile-stats {
            background: var(--light-bg);
            border-radius: 10px;
            padding: 1.5rem;
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .stat-item:last-child {
            border-bottom: none;
        }

        .nav-tabs-custom {
            border-bottom: 2px solid #e9ecef;
        }

        .nav-tabs-custom .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 1rem 1.5rem;
            transition: var(--transition);
        }

        .nav-tabs-custom .nav-link.active {
            color: var(--secondary-color);
            background: none;
            border-bottom: 3px solid var(--secondary-color);
        }

        .nav-tabs-custom .nav-link:hover {
            color: var(--secondary-color);
            background: rgba(52, 152, 219, 0.1);
        }

        .form-floating-custom {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control-custom {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 1rem;
            transition: var(--transition);
            background: #fff;
        }

        .form-control-custom:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn-primary-custom {
            background: rgba(39, 162, 244, 1);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .password-strength {
            height: 6px;
            border-radius: 3px;
            margin-top: 0.5rem;
            transition: var(--transition);
            background: #e9ecef;
        }

        .password-strength.weak {
            background: linear-gradient(90deg, var(--danger-color), #e74c3c);
            width: 33%;
        }

        .password-strength.medium {
            background: linear-gradient(90deg, var(--warning-color), #f39c12);
            width: 66%;
        }

        .password-strength.strong {
            background: linear-gradient(90deg, var(--success-color), #27ae60);
            width: 100%;
        }

        /* Toast Notifications */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        .toast-custom {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .toast-success {
            background: linear-gradient(135deg, var(--success-color), #2ecc71);
            color: white;
        }

        .toast-error {
            background: linear-gradient(135deg, var(--danger-color), #c0392b);
            color: white;
        }

        .toast-warning {
            background: linear-gradient(135deg, var(--warning-color), #e67e22);
            color: white;
        }

        /* Loading States */
        .btn-loading {
            position: relative;
            color: transparent !important;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid transparent;
            border-radius: 50%;
            border-top-color: currentColor;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Progress Bar */
        .upload-progress {
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .upload-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--secondary-color), var(--success-color));
            transition: width 0.3s ease;
            width: 0%;
        }

        /* Animation for profile update */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .profile-updated {
            animation: pulse 0.6s ease;
        }

        /* Dark mode support */
        [data-bs-theme="dark"] .profile-card {
            background: #2d3748;
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .form-control-custom {
            background: #4a5568;
            border-color: #4a5568;
            color: #e2e8f0;
        }
    </style>
</head>
<body>
    <!-- Include Navbar -->
    <?php include_once 'Partials/navbar.php'; ?>

    <!-- Include Sidebar -->
    <?php include_once 'Partials/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-content" style="margin-left: 280px; padding: 2rem; min-height: 100vh; background: var(--light-bg);">
        <!-- Profile Header -->
        <div class="profile-header rounded-3">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                    <div class="pagetitle">
                          <h1>Mon profil</h1>
                          <nav>
                            <ol class="breadcrumb">
                              <li class="breadcrumb-item"><a href="index">Accueil</a></li>
                              <li class="breadcrumb-item active">Profile</li>
                            </ol>
                          </nav>
                        </div>                    
                    </div>
                    <!-- <div class="col-md-4 text-end">
                        <div class="profile-image-container">
                            <img src="<?php echo htmlspecialchars($user['profile_picture'] ?: 'assets/img/default-avatar.jpg'); ?>" 
                                 alt="Photo de profil" 
                                 class="profile-image"
                                 id="mainProfileImage"
                                 onerror="this.src='assets/img/default-avatar.jpg'">
                        </div>
                    </div> -->
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <!-- Sidebar Stats -->
                <div class="col-lg-4 mb-4">
                    <div class="profile-card">
                        <div class="card-body text-center p-4">
                            <div class="profile-image-container mb-3">
                                <img src="uploads/profiles/<?php echo htmlspecialchars($user['profile_picture'] ?: 'assets/img/default-avatar.jpg'); ?>" 
                                     alt="Photo de profil" 
                                     class="profile-image"
                                     id="sidebarProfileImage"
                                     onerror="this.src='assets/img/default-avatar.jpg'">
                            </div>
                            <h3 class="h4 fw-bold mb-2" id="sidebarProfileName"><?php echo htmlspecialchars($user['fullname']); ?></h3>
                            <p class="text-muted mb-3" id="sidebarProfilePosition"><?php echo htmlspecialchars($user['position']); ?></p>
                            <p class="text-muted mb-3">
                                <i class="bi bi-envelope me-2"></i>
                                <span id="sidebarProfileEmail"><?php echo htmlspecialchars($user['email']); ?></span>
                            </p>
                            
                            <div class="profile-stats mt-4">
                                <div class="stat-item">
                                    <span class="text-muted">Membre depuis</span>
                                    <strong class="text-primary"><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></strong>
                                </div>
                                <div class="stat-item">
                                    <span class="text-muted">Dernière activité</span>
                                    <span class="text-muted">Aujourd'hui</span>
                                </div>
                                <div class="stat-item">
                                    <span class="text-muted">Statut</span>
                                    <span class="badge bg-success">Actif</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-8">
                    <div class="profile-card">
                        <div class="card-body p-4">
                            <!-- Navigation Tabs -->
                            <ul class="nav nav-tabs-custom mb-4" id="profileTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
                                        <i class="bi bi-person-circle me-2"></i>Aperçu
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="edit-tab" data-bs-toggle="tab" data-bs-target="#edit" type="button" role="tab">
                                        <i class="bi bi-pencil-square me-2"></i>Modifier le profil
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab">
                                        <i class="bi bi-shield-lock me-2"></i>Changer le mot de passe
                                    </button>
                                </li>
                            </ul>

                            <!-- Tab Content -->
                            <div class="tab-content" id="profileTabContent">
                                <!-- Overview Tab -->
                                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                                    <h4 class="mb-4">Informations du profil</h4>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Nom complet</label>
                                            <p class="fw-semibold" id="overviewFullname"><?php echo htmlspecialchars($user['fullname']); ?></p>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Nom d'utilisateur</label>
                                            <p class="fw-semibold"><?php echo htmlspecialchars($user['username']); ?></p>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Poste</label>
                                            <p class="fw-semibold"><?php echo htmlspecialchars($user['position']); ?></p>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Email</label>
                                            <p class="fw-semibold" id="overviewEmail"><?php echo htmlspecialchars($user['email']); ?></p>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Téléphone</label>
                                            <p class="fw-semibold" id="overviewPhone"><?php echo htmlspecialchars($user['phone'] ?: 'Non renseigné'); ?></p>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Date de naissance</label>
                                            <p class="fw-semibold"><?php echo date('d/m/Y', strtotime($user['birthdate'])); ?></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Edit Profile Tab -->
                                <div class="tab-pane fade" id="edit" role="tabpanel">
                                    <h4 class="mb-4">Modifier le profil</h4>
                                    <!-- Remplacez la section du formulaire de profil par ceci : -->
<form id="profileForm" enctype="multipart/form-data">
    <input type="hidden" name="action" value="update_profile">
    
    <div class="row mb-4">
        <div class="col-md-3">
            <label class="form-label fw-semibold">Photo de profil</label>
            <div class="profile-image-upload position-relative">
                <img src="uploads/profiles/<?php echo htmlspecialchars($user['profile_picture'] ?: 'default-avatar.jpg'); ?>" 
                     alt="Photo de profil" 
                     class="profile-image mb-3"
                     id="editProfileImage"
                     onerror="this.src='assets/img/default-avatar.jpg'">
                <input type="file" 
                       class="form-control visually-hidden" 
                       id="profileImageInput" 
                       name="profile_image" 
                       accept="image/*">
                <button type="button" class="btn btn-sm btn-primary-custom w-100" onclick="document.getElementById('profileImageInput').click()">
                    <i class="bi bi-camera me-2"></i>Changer
                </button>
            </div>
            <div class="upload-progress mt-2" id="uploadProgress" style="display: none;">
                <div class="upload-progress-bar" id="uploadProgressBar"></div>
            </div>
            <small class="text-muted">Formats: JPG, PNG, GIF (max 2MB)</small>
        </div>
        <div class="col-md-9">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <input type="text" 
                               class="form-control form-control-custom" 
                               id="fullname" 
                               name="fullname" 
                               value="<?php echo htmlspecialchars($user['fullname']); ?>" 
                               required>
                        <label for="fullname">Nom complet *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <input type="text" 
                               class="form-control form-control-custom" 
                               id="username" 
                               name="username" 
                               value="<?php echo htmlspecialchars($user['username']); ?>" 
                               required>
                        <label for="username">Nom d'utilisateur *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <input type="email" 
                               class="form-control form-control-custom" 
                               id="email" 
                               name="email" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" 
                               required>
                        <label for="email">Email *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <input type="tel" 
                               class="form-control form-control-custom" 
                               id="phone" 
                               name="phone" 
                               value="<?php echo htmlspecialchars($user['phone']); ?>">
                        <label for="phone">Téléphone</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <input type="text" 
                               class="form-control form-control-custom" 
                               id="position" 
                               name="position" 
                               value="<?php echo htmlspecialchars($user['position']); ?>" 
                               readonly>
                        <label for="position">Poste</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end">
        <button type="submit" class="btn btn-primary-custom btn-lg" id="updateProfileBtn">
            <i class="bi bi-check-circle me-2"></i>
            <span class="btn-text">Mettre à jour le profil</span>
        </button>
    </div>
</form>
                                </div>

                                <!-- Change Password Tab -->
                                <div class="tab-pane fade" id="password" role="tabpanel">
                                    <h4 class="mb-4">Changer le mot de passe</h4>
                                    <form id="passwordForm">
                                        <input type="hidden" name="action" value="change_password">
                                        
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="form-floating-custom mb-3">
                                                    <input type="password" 
                                                           class="form-control form-control-custom" 
                                                           id="currentPassword" 
                                                           name="current_password" 
                                                           required>
                                                    <label for="currentPassword">Mot de passe actuel *</label>
                                                </div>

                                                <div class="form-floating-custom mb-3">
                                                    <input type="password" 
                                                           class="form-control form-control-custom" 
                                                           id="newPassword" 
                                                           name="new_password" 
                                                           required 
                                                           minlength="6">
                                                    <label for="newPassword">Nouveau mot de passe *</label>
                                                    <div class="password-strength" id="passwordStrength"></div>
                                                    <small class="text-muted">Le mot de passe doit contenir au moins 6 caractères</small>
                                                </div>

                                                <div class="form-floating-custom mb-4">
                                                    <input type="password" 
                                                           class="form-control form-control-custom" 
                                                           id="confirmPassword" 
                                                           name="confirm_password" 
                                                           required>
                                                    <label for="confirmPassword">Confirmer le mot de passe *</label>
                                                    <div class="invalid-feedback" id="passwordMatchError" style="display: none;">
                                                        Les mots de passe ne correspondent pas
                                                    </div>
                                                </div>

                                                <div class="text-end">
                                                    <button type="submit" class="btn btn-primary-custom btn-lg" id="changePasswordBtn">
                                                        <i class="bi bi-key me-2"></i>
                                                        <span class="btn-text">Changer le mot de passe</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>
    
    <!-- Profile JavaScript -->
    <script src="assets/js/profile.js"></script>
</body>
</html>


























