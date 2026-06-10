<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php#contact');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    header('Location: ../index.php?contact=error#contact');
    exit;
}

// Connexion DB si disponible
$configFile = __DIR__ . '/../config.php';
if (file_exists($configFile)) {
    require_once $configFile;
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $subject, $message]);
    } catch (PDOException $e) {
        error_log("Contact error: " . $e->getMessage());
    }
}

// Email notification
$to = defined('ADMIN_EMAIL') ? ADMIN_EMAIL : 'isp.randria@gmail.com';
$headers = "From: $email\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$body = "Nouveau message de contact:\n\nNom: $name\nEmail: $email\nSujet: $subject\nMessage:\n$message";
@mail($to, "Contact I.S.P: $subject", $body, $headers);

header('Location: ../index.php?contact=success#contact');
exit;