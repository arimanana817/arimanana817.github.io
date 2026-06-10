<?php

// Inclusion du fichier de configuration s'il existe
$configFile = __DIR__ . '/../../config.php';
if (file_exists($configFile)) {
    require_once $configFile;
}

$dbHost = defined('DB_HOST') ? DB_HOST : 'localhost';
$dbName = defined('DB_NAME') ? DB_NAME : 'isp_securite';
$dbUser = defined('DB_USER') ? DB_USER : 'root';
$dbPass = defined('DB_PASS') ? DB_PASS : '';
$dbCharset = defined('DB_CHARSET') ? DB_CHARSET : 'utf8';

try {
    $base = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=$dbCharset", $dbUser, $dbPass);
    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $base->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erreur DB: " . $e->getMessage());
    die("Erreur de connexion à la base de données");
}
?>
