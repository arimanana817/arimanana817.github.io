<?php
session_start();
require_once 'db.php';

// Inclure PHPMailer
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

// Vérifier que la requête est de type POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupérer et valider les données
$contact_id = isset($_POST['contact_id']) ? intval($_POST['contact_id']) : 0;
$reply_message = isset($_POST['reply_message']) ? trim($_POST['reply_message']) : '';

if ($contact_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID de contact invalide']);
    exit;
}

if (empty($reply_message)) {
    echo json_encode(['success' => false, 'message' => 'Le message de réponse ne peut pas être vide']);
    exit;
}

try {
    // Récupérer les informations du contact
    $stmt = $base->prepare("SELECT name, email, subject, message FROM contacts WHERE id = ?");
    $stmt->execute([$contact_id]);
    $contact = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$contact) {
        echo json_encode(['success' => false, 'message' => 'Contact non trouvé']);
        exit;
    }

    // Configuration PHPMailer
    $mail = new PHPMailer(true);

    // Paramètres de débogage (à désactiver en production)
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->SMTPDebug = 0; // Désactiver le débogage en production
    $mail->Debugoutput = 'error_log';

    $mail->isSMTP();
    $mail->Host = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = defined('SMTP_USER') ? SMTP_USER : 'atifrakotonirainy52@gmail.com';
    $mail->Password = defined('SMTP_PASS') ? SMTP_PASS : 'ytri kjdb duxe peid';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = defined('SMTP_PORT') ? SMTP_PORT : 587;

    // Encodage
    $mail->CharSet = 'UTF-8';

    // Expéditeur et destinataire
    $fromName = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'I.S.P - Sécurité Professionnelle';
    $mail->setFrom(defined('MAIL_FROM') ? MAIL_FROM : 'isp.randria@gmail.com', $fromName);
    $mail->addAddress($contact['email'], $contact['name']);
    $mail->addReplyTo(defined('MAIL_FROM') ? MAIL_FROM : 'isp.randria@gmail.com', $fromName);

    // Contenu de l'email
    $mail->isHTML(true);
    $mail->Subject = "RE: " . $contact['subject'];
    
    $email_content = "
    <!DOCTYPE html>
    <html lang='fr'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Réponse à votre message</title>
        <style>
            body { 
                font-family: 'Arial', sans-serif; 
                line-height: 1.6; 
                color: #333; 
                margin: 0; 
                padding: 0; 
                background-color: #f4f4f4;
            }
            .container { 
                max-width: 600px; 
                margin: 0 auto; 
                background: white; 
                border-radius: 10px; 
                overflow: hidden;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            }
            .header { 
                background: linear-gradient(135deg, #4154f1 0%, #717ff5 100%); 
                color: white; 
                padding: 30px 20px; 
                text-align: center; 
            }
            .header h1 { 
                margin: 0; 
                font-size: 24px; 
                font-weight: 600;
            }
            .header p { 
                margin: 10px 0 0 0; 
                opacity: 0.9;
            }
            .content { 
                padding: 30px; 
            }
            .greeting { 
                font-size: 16px; 
                margin-bottom: 20px;
            }
            .message-section { 
                margin: 25px 0; 
            }
            .message-label { 
                font-weight: 600; 
                color: #4154f1; 
                margin-bottom: 8px;
                font-size: 14px;
            }
            .message-box { 
                background: #f8f9fa; 
                padding: 15px; 
                border-radius: 8px; 
                border-left: 4px solid #4154f1;
                margin: 10px 0;
            }
            .original-message { 
                background: #e9ecef; 
                border-left-color: #6c757d;
            }
            .reply-message { 
                background: #d4edda; 
                border-left-color: #28a745;
            }
            .footer { 
                background: #343a40; 
                color: white; 
                padding: 20px; 
                text-align: center; 
                font-size: 12px;
            }
            .contact-info { 
                margin-top: 10px; 
                line-height: 1.4;
            }
            .logo { 
                font-size: 20px; 
                font-weight: bold; 
                margin-bottom: 10px;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <div class='logo'>I.S.P</div>
                <h1>Sécurité Professionnelle</h1>
                <p>Réponse à votre demande de contact</p>
            </div>
            
            <div class='content'>
                <div class='greeting'>
                    Bonjour <strong>" . htmlspecialchars($contact['name']) . "</strong>,
                </div>
                
                <p>Nous vous remercions d'avoir contacté <strong>I.S.P - Sécurité Professionnelle</strong>.</p>
                
                <div class='message-section'>
                    <div class='message-label'>VOTRE MESSAGE ORIGINAL :</div>
                    <div class='message-box original-message'>
                        <strong>Sujet :</strong> " . htmlspecialchars($contact['subject']) . "<br><br>
                        <strong>Message :</strong><br>
                        " . nl2br(htmlspecialchars($contact['message'])) . "
                    </div>
                </div>
                
                <div class='message-section'>
                    <div class='message-label'>NOTRE RÉPONSE :</div>
                    <div class='message-box reply-message'>
                        " . nl2br(htmlspecialchars($reply_message)) . "
                    </div>
                </div>
                
                <p>Nous restons à votre disposition pour toute information complémentaire.</p>
                
                <p>Cordialement,<br>
                <strong>L'équipe I.S.P - Sécurité Professionnelle</strong></p>
            </div>
            
            <div class='footer'>
                <div class='contact-info'>
                    <strong>I.S.P - Sécurité Professionnelle</strong><br>
                    Villa Kintana Terrain Barcelone Anosiala Ambonhidratrimo 105<br>
                    📞 0341170118 | ✉️ isp.randria@gmail.com
                </div>
                <div style='margin-top: 15px; opacity: 0.7;'>
                    &copy; " . date('Y') . " I.S.P - Sécurité Professionnelle. Tous droits réservés.
                </div>
            </div>
        </div>
    </body>
    </html>
    ";

    $mail->Body = $email_content;

    // Version texte simple
    $mail->AltBody = "Bonjour " . $contact['name'] . ",\n\n" .
                     "Nous vous remercions d'avoir contacté I.S.P - Sécurité Professionnelle.\n\n" .
                     "Votre message original :\n" .
                     "Sujet : " . $contact['subject'] . "\n" .
                     "Message : " . $contact['message'] . "\n\n" .
                     "Notre réponse :\n" .
                     $reply_message . "\n\n" .
                     "Cordialement,\n" .
                     "L'équipe I.S.P - Sécurité Professionnelle\n" .
                     "Tél: 0341170118 | Email: isp.randria@gmail.com";

    // Envoyer l'email
    if ($mail->send()) {
        // Marquer le contact comme répondu dans la base de données
        $update_stmt = $base->prepare("UPDATE contacts SET status = 'replied', updated_at = NOW() WHERE id = ?");
        $update_stmt->execute([$contact_id]);

        echo json_encode([
            'success' => true, 
            'message' => 'Réponse envoyée avec succès à ' . htmlspecialchars($contact['email'])
        ]);
    } else {
        throw new Exception('L\'email n\'a pas pu être envoyé');
    }

} catch (Exception $e) {
    error_log("Erreur send_reply: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Erreur lors de l\'envoi de l\'email: ' . $e->getMessage()
    ]);
}
?>