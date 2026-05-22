<?php
// Mostrar todos los errores para depuración
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Incluir PHPMailer
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';
require 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Siempre devolver JSON
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    // Recibir datos del formulario
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        throw new Exception('Por favor completa todos los campos.');
    }

    $mail = new PHPMailer(true);

    // Configuración SMTP
    $mail->isSMTP();
    $mail->Host = MAIL_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = MAIL_USERNAME;
    $mail->Password = MAIL_PASSWORD;
    $mail->SMTPSecure = 'tls';
    $mail->Port = MAIL_PORT;

    // Remitente y destinatario
    $mail->setFrom(MAIL_FROM, $name);
    $mail->addAddress(MAIL_TO);

    // Contenido del correo
    $mail->Subject = MAIL_SUBJECT;
    $mail->Body = "Nombre: $name\nEmail: $email\nMensaje: $message";

    // Enviar correo
    $mail->send();

    $response['success'] = true;
    $response['message'] = '¡Mensaje enviado correctamente!';
} catch (Exception $e) {
    $response['message'] = "Error al enviar el mensaje: " . $e->getMessage();
}

// Devolver JSON siempre
echo json_encode($response);
