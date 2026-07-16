<?php
// send_email.php
header('Content-Type: application/json; charset=utf-8');

// 1) Validación básica
$fromName  = trim($_POST['fromName']  ?? '');
$fromEmail = trim($_POST['fromEmail'] ?? '');
$toEmail   = trim($_POST['toEmail']   ?? '');
$subject   = trim($_POST['subject']   ?? '');
$message   = trim($_POST['message']   ?? '');
$ccEmail   = trim($_POST['ccEmail']   ?? '');
$bccEmail  = trim($_POST['bccEmail']  ?? '');

if ($fromName === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL) ||
    !filter_var($toEmail, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
  http_response_code(422);
  echo json_encode(['success'=>false, 'message'=>'Campos inválidos u obligatorios faltantes.']);
  exit;
}

// 2) Cargar PHPMailer (instala con Composer: composer require phpmailer/phpmailer)
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
  // 3) SMTP: configura según tu proveedor
  $mail->isSMTP();
  $mail->Host       = 'SMTP_HOST';      // ej. smtp.gmail.com o mail.tudominio.com
  $mail->SMTPAuth   = true;
  $mail->Username   = 'SMTP_USER';      // ej. tu correo completo
  $mail->Password   = 'SMTP_PASS';      // tu password o app password
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // o PHPMailer::ENCRYPTION_SMTPS
  $mail->Port       = 587;              // 587 (STARTTLS) o 465 (SMTPS)

  // 4) Remitente / destinatarios
  $mail->setFrom($fromEmail, $fromName);
  $mail->addAddress($toEmail);
  if ($ccEmail && filter_var($ccEmail, FILTER_VALIDATE_EMAIL))  { $mail->addCC($ccEmail); }
  if ($bccEmail && filter_var($bccEmail, FILTER_VALIDATE_EMAIL)) { $mail->addBCC($bccEmail); }

  // 5) Adjuntos (opcional)
  if (!empty($_FILES['attachment']['name']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['attachment']['tmp_name'];
    $name = basename($_FILES['attachment']['name']);
    $mail->addAttachment($tmp, $name);
  }

  // 6) Contenido
  $mail->isHTML(true);
  $mail->Subject = $subject;

  // Saneamos un poco el body (muy básico)
  $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
  $mail->Body = "
    <div style=\"font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial,sans-serif; line-height:1.55; color:#111827;\">
      <p>$safeMessage</p>
      <hr style=\"border:none;border-top:1px solid #e5e7eb;margin:16px 0\">
      <p style=\"color:#6b7280;font-size:13px;\">Enviado desde el Portal Académico</p>
    </div>
  ";
  $mail->AltBody = $message;

  // 7) Enviar
  $mail->send();
  echo json_encode(['success'=>true]);

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success'=>false, 'message'=>'Mailer error: '.$mail->ErrorInfo]);
}
