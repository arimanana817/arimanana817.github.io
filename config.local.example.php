<?php
/**
 * Configuration locale - Copiez ce fichier en config.local.php
 * et modifiez les valeurs pour votre environnement
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'isp_securite');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8');

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'votre.email@gmail.com');
define('SMTP_PASS', 'votre-mot-de-passe-app');
define('SMTP_ENCRYPTION', 'tls');
define('MAIL_FROM', 'votre.email@gmail.com');
define('MAIL_FROM_NAME', 'I.S.P - Sécurité Professionnelle');

define('APP_DEBUG', true);
define('SITE_URL', 'http://localhost/I.S.P');
