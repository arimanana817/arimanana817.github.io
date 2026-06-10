<?php
session_start();
require_once 'controllers/db.php';
require_once 'controllers/get_info.php';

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

// Récupérer les informations de l'entreprise
$company_info = null;
try {
    $query = "SELECT * FROM info WHERE id = 1";
    $stmt = $base->prepare($query);
    $stmt->execute();
    $company_info = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - I.S.P Sécurité</title>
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

        .settings-header {
            padding: 2rem 0;
            margin-bottom: 2rem;
        }

        .settings-card {
            border: none;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .settings-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .settings-sidebar {
            background: var(--light-bg);
            border-radius: 10px;
            padding: 1.5rem;
            height: fit-content;
            position: sticky;
            top: 2rem;
        }

        .settings-nav .nav-link {
            color: #6c757d;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: var(--transition);
            border: none;
            text-align: left;
            width: 100%;
        }

        .settings-nav .nav-link.active {
            color: var(--secondary-color);
            background: rgba(52, 152, 219, 0.1);
            font-weight: 600;
        }

        .settings-nav .nav-link:hover {
            color: var(--secondary-color);
            background: rgba(52, 152, 219, 0.05);
        }

        .settings-nav .nav-link i {
            width: 20px;
            margin-right: 0.5rem;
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
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            color: white;
            transition: var(--transition);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
            color: white;
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, var(--danger-color), #c0392b);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            color: white;
            transition: var(--transition);
        }

        .btn-danger-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
            color: white;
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

        .settings-section {
            display: none;
        }

        .settings-section.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .danger-zone {
            border: 2px solid var(--danger-color);
            border-radius: 10px;
            padding: 2rem;
            background: rgba(231, 76, 60, 0.05);
        }

        .logo-preview {
            width: 150px;
            height: 150px;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 1rem;
            background: #f8f9fa;
        }

        .logo-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .upload-area {
            border: 2px dashed #3498db;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            background: rgba(52, 152, 219, 0.05);
        }

        .upload-area:hover {
            background: rgba(52, 152, 219, 0.1);
            border-color: #2980b9;
        }

        .upload-area.dragover {
            background: rgba(52, 152, 219, 0.2);
            border-color: var(--secondary-color);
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

        .system-status {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* Dark mode support */
        [data-bs-theme="dark"] .settings-card {
            background: #2d3748;
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .form-control-custom {
            background: #4a5568;
            border-color: #4a5568;
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .settings-sidebar {
            background: #2d3748;
        }

        [data-bs-theme="dark"] .stat-card {
            background: #2d3748;
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .stat-number {
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .logo-preview {
            background: #4a5568;
            border-color: #6c757d;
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
        <!-- Settings Header -->
        <div class="settings-header">
            <div class="container">
                <div class="pagetitle">
                    <h1>Paramètres du Système</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index">Accueil</a></li>
                            <li class="breadcrumb-item active">Paramètres</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <!-- Sidebar Navigation -->
                <div class="col-lg-3 mb-4">
                    <div class="settings-card">
                        <div class="card-body p-0">
                            <div class="settings-sidebar">
                                <h5 class="fw-bold mb-3">
                                    <i class="bi bi-sliders"></i> Configuration
                                </h5>
                                <nav class="settings-nav">
                                    <button class="nav-link active" data-section="company-settings">
                                        <i class="bi bi-building"></i> Entreprise
                                    </button>
                                    <button class="nav-link" data-section="logo-settings">
                                        <i class="bi bi-image"></i> Logo & Branding
                                    </button>
                                    <button class="nav-link" data-section="profile-settings">
                                        <i class="bi bi-person"></i> Profil Utilisateur
                                    </button>
                                    <button class="nav-link" data-section="security-settings">
                                        <i class="bi bi-shield-lock"></i> Sécurité
                                    </button>
                                    <!-- <button class="nav-link" data-section="system-settings">
                                        <i class="bi bi-gear"></i> Système
                                    </button>
                                    <button class="nav-link" data-section="backup-settings">
                                        <i class="bi bi-cloud-arrow-down"></i> Sauvegarde
                                    </button> -->
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9">
                    <!-- Company Settings -->
                    <div class="settings-section active" id="company-settings">
                        <div class="settings-card">
                            <div class="card-body p-4">
                                <h4 class="mb-4">
                                    <i class="bi bi-building me-2"></i>Informations de l'Entreprise
                                </h4>
                                
                                <form id="companyForm">
                                    <input type="hidden" name="action" value="update_company">
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating-custom">
                                                <input type="text" 
                                                       class="form-control form-control-custom" 
                                                       id="companyName" 
                                                       name="nom" 
                                                       value="<?php echo htmlspecialchars($company_info['nom'] ?? 'I.S.P Sécurité'); ?>" 
                                                       required>
                                                <label for="companyName">Nom de l'entreprise *</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating-custom">
                                                <input type="email" 
                                                       class="form-control form-control-custom" 
                                                       id="companyEmail" 
                                                       name="email" 
                                                       value="<?php echo htmlspecialchars($company_info['email'] ?? 'isp.randria@gmail.com'); ?>" 
                                                       required>
                                                <label for="companyEmail">Email *</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating-custom">
                                                <input type="tel" 
                                                       class="form-control form-control-custom" 
                                                       id="companyPhone" 
                                                       name="contact" 
                                                       value="<?php echo htmlspecialchars($company_info['contact'] ?? '0341170118'); ?>" 
                                                       required>
                                                <label for="companyPhone">Téléphone *</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating-custom">
                                                <input type="text" 
                                                       class="form-control form-control-custom" 
                                                       id="companyWebsite" 
                                                       name="website" 
                                                       value="<?php echo htmlspecialchars($company_info['website'] ?? ''); ?>"
                                                       placeholder="https://example.com">
                                                <label for="companyWebsite">Site Web</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-floating-custom">
                                                <textarea class="form-control form-control-custom" 
                                                          id="companyAddress" 
                                                          name="adresse" 
                                                          rows="3" 
                                                          style="height: 100px;"
                                                          required><?php echo htmlspecialchars($company_info['adresse'] ?? 'Villa Kintana Terrain Barcelone Anosiala Ambonhidratrimo 105'); ?></textarea>
                                                <label for="companyAddress">Adresse *</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-floating-custom">
                                                <textarea class="form-control form-control-custom" 
                                                          id="companyDescription" 
                                                          name="description" 
                                                          rows="3" 
                                                          style="height: 100px;"
                                                          placeholder="Brève description de l'entreprise"><?php echo htmlspecialchars($company_info['description'] ?? ''); ?></textarea>
                                                <label for="companyDescription">Description de l'entreprise</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-end mt-4">
                                        <button type="submit" class="btn btn-primary-custom" id="updateCompanyBtn">
                                            <i class="bi bi-check-circle me-2"></i>
                                            <span class="btn-text">Mettre à jour les informations</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Logo Settings -->
                    <div class="settings-section" id="logo-settings">
                        <div class="settings-card">
                            <div class="card-body p-4">
                                <h4 class="mb-4">
                                    <i class="bi bi-image me-2"></i>Logo & Branding
                                </h4>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="logo-preview-container text-center">
                                            <h6 class="mb-3">Logo actuel</h6>
                                            <div class="logo-preview mx-auto">
                                                <img src="<?php echo htmlspecialchars($company_info['logo'] ? 'uploads/logo/' . $company_info['logo'] : 'assets/img/logo isp.png'); ?>" 
                                                     alt="Logo de l'entreprise" 
                                                     id="currentLogo"
                                                     onerror="this.src='assets/img/logo isp.png'">
                                            </div>
                                            <small class="text-muted">Format recommandé: PNG transparent 300x300px</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <form id="logoForm" enctype="multipart/form-data">
                                            <input type="hidden" name="action" value="update_logo">
                                            
                                            <div class="upload-area" id="logoUploadArea">
                                                <i class="bi bi-cloud-arrow-up display-4 text-primary mb-3"></i>
                                                <h5>Glissez-déposez votre logo</h5>
                                                <p class="text-muted">ou cliquez pour parcourir</p>
                                                <input type="file" 
                                                       class="form-control visually-hidden" 
                                                       id="logoInput" 
                                                       name="logo" 
                                                       accept="image/*">
                                                <button type="button" class="btn btn-primary-custom mt-2" onclick="document.getElementById('logoInput').click()">
                                                    <i class="bi bi-folder2-open me-2"></i>Choisir un fichier
                                                </button>
                                            </div>
                                            
                                            <div class="mt-3">
                                                <small class="text-muted">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    Formats supportés: JPG, PNG, SVG, WEBP (Max 5MB)
                                                </small>
                                            </div>

                                            <div class="text-end mt-4">
                                                <button type="submit" class="btn btn-primary-custom" id="updateLogoBtn">
                                                    <i class="bi bi-upload me-2"></i>
                                                    <span class="btn-text">Mettre à jour le logo</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Settings -->
                    <div class="settings-section" id="profile-settings">
                        <div class="settings-card">
                            <div class="card-body p-4">
                                <h4 class="mb-4">
                                    <i class="bi bi-person me-2"></i>Profil Utilisateur
                                </h4>
                                
                                <form id="profileForm" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="update_profile">
                                    
                                    <div class="row mb-4">
                                        <div class="col-md-3">
                                            <label class="form-label fw-semibold">Photo de profil</label>
                                            <div class="profile-image-upload position-relative text-center">
                                                <img src="uploads/profiles/<?php echo htmlspecialchars($user['profile_picture'] ?: 'default-avatar.jpg'); ?>" 
                                                     alt="Photo de profil" 
                                                     class="rounded-circle mb-3"
                                                     style="width: 120px; height: 120px; object-fit: cover;"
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
                                                <div class="col-md-6">
                                                    <div class="form-floating-custom">
                                                        <input type="date" 
                                                               class="form-control form-control-custom" 
                                                               id="birthdate" 
                                                               name="birthdate" 
                                                               value="<?php echo htmlspecialchars($user['birthdate']); ?>">
                                                        <label for="birthdate">Date de naissance</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary-custom" id="updateProfileBtn">
                                            <i class="bi bi-check-circle me-2"></i>
                                            <span class="btn-text">Mettre à jour le profil</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Security Settings -->
                    <div class="settings-section" id="security-settings">
                        <div class="settings-card">
                            <div class="card-body p-4">
                                <h4 class="mb-4">
                                    <i class="bi bi-shield-lock me-2"></i>Sécurité
                                </h4>
                                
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
                                                <button type="submit" class="btn btn-primary-custom" id="changePasswordBtn">
                                                    <i class="bi bi-key me-2"></i>
                                                    <span class="btn-text">Changer le mot de passe</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="alert alert-info">
                                                <h6><i class="bi bi-lightbulb me-2"></i>Conseils de sécurité</h6>
                                                <ul class="small mb-0 ps-3">
                                                    <li>Utilisez au moins 8 caractères</li>
                                                    <li>Mélangez lettres et chiffres</li>
                                                    <li>Ajoutez des caractères spéciaux</li>
                                                    <li>Évitez les mots courants</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- System Settings -->
                    <div class="settings-section" id="system-settings">
                        <!-- System Status -->
                        <div class="system-status">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <div class="stat-card">
                                        <div class="stat-number" id="userCount"><?= $NbrUsers ?></div>
                                        <div class="stat-label">Utilisateurs</div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="stat-card">
                                        <div class="stat-number" id="serviceCount"><?= $NbrServices ?></div>
                                        <div class="stat-label">Services</div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="stat-card">
                                        <div class="stat-number" id="agentCount"><?= $NbrAgents ?></div>
                                        <div class="stat-label">Agents</div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="stat-card">
                                        <div class="stat-number" id="bookingCount"><?= $NbrReservation ?></div>
                                        <div class="stat-label">Réservations</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="settings-card">
                            <div class="card-body p-4">
                                <h4 class="mb-4">
                                    <i class="bi bi-gear me-2"></i>Paramètres Système
                                </h4>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <h6 class="fw-semibold mb-3">Apparence</h6>
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="darkModeSwitch">
                                                <label class="form-check-label" for="darkModeSwitch">Mode sombre</label>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Thème de couleur</label>
                                                <select class="form-select form-control-custom" id="themeSelect">
                                                    <option value="blue" selected>Bleu</option>
                                                    <option value="green">Vert</option>
                                                    <option value="purple">Violet</option>
                                                    <option value="orange">Orange</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-4">
                                            <h6 class="fw-semibold mb-3">Notifications</h6>
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="emailNotificationsSwitch" checked>
                                                <label class="form-check-label" for="emailNotificationsSwitch">Notifications par email</label>
                                            </div>
                                            
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="browserNotificationsSwitch">
                                                <label class="form-check-label" for="browserNotificationsSwitch">Notifications navigateur</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <h6 class="fw-semibold mb-3">Préférences</h6>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Langue</label>
                                                <select class="form-select form-control-custom" id="languageSelect">
                                                    <option value="fr" selected>Français</option>
                                                    <option value="mg">Malagasy</option>
                                                    <option value="en">English</option>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Fuseau horaire</label>
                                                <select class="form-select form-control-custom" id="timezoneSelect">
                                                    <option value="EAT" selected>Afrique de l'Est (UTC+3)</option>
                                                    <option value="UTC">UTC</option>
                                                </select>
                                            </div>
                                            
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="autoBackupSwitch" checked>
                                                <label class="form-check-label" for="autoBackupSwitch">Sauvegarde automatique</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end mt-4">
                                    <button type="button" class="btn btn-primary-custom" id="saveSystemSettings">
                                        <i class="bi bi-save me-2"></i>
                                        Enregistrer les paramètres
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Danger Zone -->
                        <div class="settings-card">
                            <div class="card-body p-4">
                                <div class="danger-zone">
                                    <h5 class="text-danger mb-3">
                                        <i class="bi bi-exclamation-triangle me-2"></i>Zone de danger
                                    </h5>
                                    
                                    <p class="text-muted mb-4">
                                        Ces actions sont irréversibles. Veuillez être certain de vos choix.
                                    </p>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <button type="button" class="btn btn-danger-custom w-100" id="clearCacheBtn">
                                                <i class="bi bi-trash me-2"></i>Vider le cache
                                            </button>
                                            <small class="text-muted d-block mt-1">Supprime tous les fichiers temporaires</small>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="button" class="btn btn-danger-custom w-100" id="exportDataBtn">
                                                <i class="bi bi-download me-2"></i>Exporter les données
                                            </button>
                                            <small class="text-muted d-block mt-1">Télécharge une copie de toutes vos données</small>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="button" class="btn btn-danger-custom w-100" id="resetSettingsBtn">
                                                <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                                            </button>
                                            <small class="text-muted d-block mt-1">Remet tous les paramètres par défaut</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Backup Settings -->
                    <div class="settings-section" id="backup-settings">
                        <div class="settings-card">
                            <div class="card-body p-4">
                                <h4 class="mb-4">
                                    <i class="bi bi-cloud-arrow-down me-2"></i>Sauvegarde & Restauration
                                </h4>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="alert alert-warning">
                                            <h6><i class="bi bi-exclamation-triangle me-2"></i>Important</h6>
                                            <p class="mb-0">Effectuez des sauvegardes régulières pour protéger vos données.</p>
                                        </div>
                                        
                                        <div class="d-grid gap-2">
                                            <button type="button" class="btn btn-primary-custom" id="createBackupBtn">
                                                <i class="bi bi-cloud-arrow-up me-2"></i>
                                                Créer une sauvegarde
                                            </button>
                                            <button type="button" class="btn btn-outline-primary" id="scheduleBackupBtn">
                                                <i class="bi bi-clock me-2"></i>
                                                Planifier une sauvegarde
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Dernières sauvegardes</h6>
                                        <div class="list-group" id="backupList">
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <i class="bi bi-file-earmark-zip text-primary me-2"></i>
                                                        <span>backup_2024_01_15.zip</span>
                                                    </div>
                                                    <small class="text-muted">15 Jan 2024</small>
                                                </div>
                                            </div>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <i class="bi bi-file-earmark-zip text-primary me-2"></i>
                                                        <span>backup_2024_01_08.zip</span>
                                                    </div>
                                                    <small class="text-muted">08 Jan 2024</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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

    <!-- Bootstrap & jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Settings JavaScript -->
    <script>
        $(document).ready(function() {
            // Navigation entre les sections
            $('.settings-nav .nav-link').on('click', function() {
                $('.settings-nav .nav-link').removeClass('active');
                $(this).addClass('active');
                
                const sectionId = $(this).data('section');
                $('.settings-section').removeClass('active');
                $('#' + sectionId).addClass('active');
            });

            // Gestion de l'image de profil
            $('#profileImageInput').on('change', function(e) {
                handleImageUpload(e, '#editProfileImage', 2);
            });

            // Gestion du logo
            $('#logoInput').on('change', function(e) {
                handleImageUpload(e, '#currentLogo', 5);
            });

            // Drag and drop pour le logo
            $('#logoUploadArea').on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('dragover');
            });

            $('#logoUploadArea').on('dragleave', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
            });

            $('#logoUploadArea').on('drop', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
                const files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    $('#logoInput')[0].files = files;
                    handleImageUpload(e, '#currentLogo', 5);
                }
            });

            function handleImageUpload(e, previewSelector, maxSizeMB) {
                const file = e.target.files[0];
                if (file) {
                    if (file.size > maxSizeMB * 1024 * 1024) {
                        showToast(`Le fichier est trop volumineux (max ${maxSizeMB}MB)`, 'error');
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $(previewSelector).attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            }

            // Mise à jour des informations de l'entreprise
$('#companyForm').on('submit', function(e) {
    e.preventDefault();
    const formData = $(this).serialize();
    const button = $('#updateCompanyBtn');
    
    button.addClass('btn-loading');
    
    $.ajax({
        url: 'controllers/settings_handler.php',
        type: 'POST',
        data: formData,
        dataType: 'json', // Forcer le traitement en JSON
        success: function(response) {
            console.log('Réponse company:', response);
            if (response.success) {
                showToast(response.message, 'success');
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur AJAX:', status, error);
            showToast('Erreur de connexion: ' + error, 'error');
        },
        complete: function() {
            button.removeClass('btn-loading');
        }
    });
});

// Mise à jour du logo
$('#logoForm').on('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const button = $('#updateLogoBtn');
    
    button.addClass('btn-loading');
    
    $.ajax({
        url: 'controllers/settings_handler.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            console.log('Réponse logo:', response);
            if (response.success) {
                showToast(response.message, 'success');
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur AJAX:', status, error);
            showToast('Erreur de connexion: ' + error, 'error');
        },
        complete: function() {
            button.removeClass('btn-loading');
        }
    });
});

// Mise à jour du profil utilisateur
$('#profileForm').on('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const button = $('#updateProfileBtn');
    
    button.addClass('btn-loading');
    
    $.ajax({
        url: 'controllers/settings_handler.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            console.log('Réponse profile:', response);
            if (response.success) {
                showToast(response.message, 'success');
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur AJAX:', status, error);
            showToast('Erreur de connexion: ' + error, 'error');
        },
        complete: function() {
            button.removeClass('btn-loading');
        }
    });
});

// Changement de mot de passe
$('#passwordForm').on('submit', function(e) {
    e.preventDefault();
    
    const newPassword = $('#newPassword').val();
    const confirmPassword = $('#confirmPassword').val();
    
    if (newPassword !== confirmPassword) {
        $('#passwordMatchError').show();
        return;
    }
    
    $('#passwordMatchError').hide();
    
    const formData = $(this).serialize();
    const button = $('#changePasswordBtn');
    
    button.addClass('btn-loading');
    
    $.ajax({
        url: 'controllers/settings_handler.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            console.log('Réponse password:', response);
            if (response.success) {
                showToast(response.message, 'success');
                $('#passwordForm')[0].reset();
                $('#passwordStrength').removeClass('weak medium strong').css('width', '0%');
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur AJAX:', status, error);
            showToast('Erreur de connexion: ' + error, 'error');
        },
        complete: function() {
            button.removeClass('btn-loading');
        }
    });
});

            // Force du mot de passe
            $('#newPassword').on('input', function() {
                const password = $(this).val();
                const strengthBar = $('#passwordStrength');
                
                if (password.length === 0) {
                    strengthBar.removeClass('weak medium strong').css('width', '0%');
                    return;
                }
                
                let strength = 0;
                if (password.length >= 6) strength++;
                if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                if (password.match(/\d/)) strength++;
                if (password.match(/[^a-zA-Z\d]/)) strength++;
                
                strengthBar.removeClass('weak medium strong');
                
                if (strength <= 1) {
                    strengthBar.addClass('weak');
                } else if (strength <= 3) {
                    strengthBar.addClass('medium');
                } else {
                    strengthBar.addClass('strong');
                }
            });

            // Paramètres système
            $('#saveSystemSettings').on('click', function() {
                const settings = {
                    darkMode: $('#darkModeSwitch').is(':checked'),
                    theme: $('#themeSelect').val(),
                    emailNotifications: $('#emailNotificationsSwitch').is(':checked'),
                    browserNotifications: $('#browserNotificationsSwitch').is(':checked'),
                    language: $('#languageSelect').val(),
                    timezone: $('#timezoneSelect').val(),
                    autoBackup: $('#autoBackupSwitch').is(':checked')
                };
                
                localStorage.setItem('systemSettings', JSON.stringify(settings));
                showToast('Paramètres système enregistrés', 'success');
            });

            // Charger les paramètres système
            const savedSettings = localStorage.getItem('systemSettings');
            if (savedSettings) {
                const settings = JSON.parse(savedSettings);
                $('#darkModeSwitch').prop('checked', settings.darkMode);
                $('#themeSelect').val(settings.theme);
                $('#emailNotificationsSwitch').prop('checked', settings.emailNotifications);
                $('#browserNotificationsSwitch').prop('checked', settings.browserNotifications);
                $('#languageSelect').val(settings.language);
                $('#timezoneSelect').val(settings.timezone);
                $('#autoBackupSwitch').prop('checked', settings.autoBackup);
                
                // Appliquer le mode sombre
                if (settings.darkMode) {
                    $('html').attr('data-bs-theme', 'dark');
                }
            }

            // Mode sombre
            $('#darkModeSwitch').on('change', function() {
                if ($(this).is(':checked')) {
                    $('html').attr('data-bs-theme', 'dark');
                } else {
                    $('html').attr('data-bs-theme', 'light');
                }
            });

            // Actions de la zone de danger
            $('#clearCacheBtn').on('click', function() {
                if (confirm('Êtes-vous sûr de vouloir vider le cache ? Cette action est irréversible.')) {
                    showToast('Cache vidé avec succès', 'success');
                }
            });

            $('#exportDataBtn').on('click', function() {
                showToast('Export des données en cours...', 'warning');
                setTimeout(() => {
                    showToast('Données exportées avec succès', 'success');
                }, 2000);
            });

            $('#resetSettingsBtn').on('click', function() {
                if (confirm('Êtes-vous sûr de vouloir réinitialiser tous les paramètres ? Cette action est irréversible.')) {
                    localStorage.removeItem('systemSettings');
                    location.reload();
                }
            });

            // Sauvegarde
            $('#createBackupBtn').on('click', function() {
                showToast('Création de la sauvegarde en cours...', 'warning');
                setTimeout(() => {
                    showToast('Sauvegarde créée avec succès', 'success');
                }, 3000);
            });


function handleAjaxResponse(response, successMessage) {
    console.log("Réponse brute:", response); // Debug
    try {
        // Nettoyer la réponse au cas où il y aurait des caractères supplémentaires
        const cleanResponse = response.trim();
        const result = JSON.parse(cleanResponse);
        
        if (result.success) {
            showToast(successMessage, 'success');
        } else {
            showToast(result.message, 'error');
        }
    } catch (e) {
        console.error("Erreur parsing JSON:", e);
        console.error("Réponse reçue:", response);
        showToast(response, 'error');
    }
}

// Et modifier les appels AJAX pour ajouter le debug :
$.post('controllers/settings_handler.php', formData)
    .done(function(response) {
        console.log("Réponse company:", response); // Debug
        handleAjaxResponse(response, 'Informations de l\'entreprise mises à jour avec succès');
    })
    .fail(function(xhr, status, error) {
        console.error("Erreur AJAX:", status, error);
        showToast('Erreur de connexion: ' + error, 'error');
    })
    .always(function() {
        button.removeClass('btn-loading');
    });

            // Fonction pour afficher les toasts
            function showToast(message, type = 'info') {
                const toast = $(`
                    <div class="toast toast-custom toast-${type}" role="alert">
                        <div class="toast-body d-flex align-items-center">
                            <i class="bi ${getToastIcon(type)} me-2"></i>
                            <span>${message}</span>
                            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                `);
                
                $('#toastContainer').append(toast);
                const bsToast = new bootstrap.Toast(toast[0]);
                bsToast.show();
                
                toast.on('hidden.bs.toast', function() {
                    $(this).remove();
                });
            }

            function getToastIcon(type) {
                switch(type) {
                    case 'success': return 'bi-check-circle-fill';
                    case 'error': return 'bi-exclamation-circle-fill';
                    case 'warning': return 'bi-exclamation-triangle-fill';
                    default: return 'bi-info-circle-fill';
                }
            }
        });
    </script>
</body>
</html>
