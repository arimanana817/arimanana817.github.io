<?php
/**
 * Configuration centralisée de l'application
 * 
 * Copiez ce fichier en config.local.php et modifiez les valeurs
 */

// Mode développement (true) / production (false)
define('APP_DEBUG', true);

// Base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'isp_securite');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8');

// Email SMTP (Gmail)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'atifrakotonirainy52@gmail.com');
define('SMTP_PASS', 'ytri kjdb duxe peid');
define('SMTP_ENCRYPTION', 'tls');
define('MAIL_FROM', 'isp.randria@gmail.com');
define('MAIL_FROM_NAME', 'I.S.P - Sécurité Professionnelle');

// Site
define('SITE_NAME', 'I.S.P - Sécurité Professionnelle');
define('SITE_URL', 'http://localhost/I.S.P');
define('ADMIN_EMAIL', 'isp.randria@gmail.com');
define('ADMIN_PHONE', '0341170118');
define('ADMIN_ADDRESS', 'Villa Kintana Terrain Barcelone Anosiala Ambonhidratrimo 105');

// Session
define('SESSION_LIFETIME', 3600); // 1 heure
