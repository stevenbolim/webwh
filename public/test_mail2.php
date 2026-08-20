<?php
// Read .env file directly
$envFile = __DIR__ . '/../.env';
$password = '';
if (file_exists($envFile)) {
    foreach (file($envFile) as $line) {
        $line = trim($line);
        if (str_starts_with($line, 'MAIL_APP_PASSWORD')) {
            $parts = explode('=', $line, 2);
            $password = trim($parts[1] ?? '');
            break;
        }
    }
}

echo "Password from .env: " . ($password ? str_repeat('*', strlen($password) - 4) . substr($password, -4) : 'NOT FOUND') . "\n";

if (!$password) {
    die("ERROR: MAIL_APP_PASSWORD not found in .env\n");
}

require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'webvistatelkomrc@gmail.com';
    $mail->Password   = $password;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->Timeout    = 15;

    $mail->setFrom('webvistatelkomrc@gmail.com', 'VISTA – Telkom Akses');
    $mail->addAddress('webvistatelkomrc@gmail.com');

    $mail->isHTML(false);
    $mail->Subject = 'TEST OTP dari .env - ' . date('H:i:s');
    $mail->Body    = "Kode OTP: 847291\nTest berhasil membaca dari .env";

    $mail->send();
    echo "SUCCESS: Email terkirim dari .env!\n";
} catch (MailException $e) {
    echo "FAILED: " . $mail->ErrorInfo . "\n";
}
