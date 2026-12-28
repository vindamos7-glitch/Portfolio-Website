<?php
use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

header('Content-Type: application/json');

function reply($code, $success, $message) {
    http_response_code($code);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(405, false, 'Method not allowed');
}

// Hidden spam trap: real visitors leave it empty
if (!empty($_POST['website'])) {
    reply(200, true, 'Sent');
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    reply(422, false, 'Please fill in all fields correctly');
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'vindamos7@gmail.com';
    $mail->Password   = 'odlnaezibxsipjyy'; // Google App Password, not your normal password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->Timeout    = 10;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom('vindamos7@gmail.com', 'Portfolio Website');
    $mail->addAddress('vindamos7@gmail.com');
    $mail->addReplyTo($email, $name);

    $mail->Subject = "Portfolio contact from $name";
    $mail->Body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";

    $mail->send();
    reply(200, true, 'Sent');
} catch (Throwable $e) {
    error_log('Contact form: ' . $mail->ErrorInfo);
    reply(500, false, 'Message could not be sent');
}
