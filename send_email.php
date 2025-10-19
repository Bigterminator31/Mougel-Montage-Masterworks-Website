<?php
require_once __DIR__ . '/logger.php';
header('Content-Type: application/json');

// Activer le rapport d'erreurs pour debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Inclure PHPMailer
require 'includes/PHPMailer-PHPMailer-1a06bd3/src/PHPMailer.php';
require 'includes/PHPMailer-PHPMailer-1a06bd3/src/SMTP.php';
require 'includes/PHPMailer-PHPMailer-1a06bd3/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    if (!$name || !$email || !$message) {
        echo json_encode(["success" => false, "message" => "Tous les champs sont requis."]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Adresse e-mail invalide."]);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'mougellucas01@gmail.com';
        $mail->Password = 'zkoe gckq khti wnif'; // Mot de passe d'application Gmail
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('mougellucas01@gmail.com', 'Contact');
        $mail->addAddress('mougellucas01@gmail.com', 'Admin');

        $mail->Subject = 'Nouveau message de contact';
        $mail->Body    = "Nom: $name\nEmail: $email\nMessage:\n$message";

        $mail->send();
        $response = ["success" => true, "message" => "Message envoyé avec succès !"];
        // après $mail->send() == true
	log_event('/send_email.php', 'send_email', ['name' => $name, 'email' => $email]);

    } catch (Exception $e) {
    log_event('send_email.php','error', ['message'=>$e->getMessage()]); 
        $response = ["success" => false, "message" => "Erreur PHPMailer: {$mail->ErrorInfo}"];
    }

} else {
    $response = ["success" => false, "message" => "Méthode non autorisée."];
}

echo json_encode($response);

