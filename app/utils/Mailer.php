<?php

// app/utils/Mailer.php
namespace App\Utils;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    public static function send(string $toEmail, string $toName, string $subject, string $html, string $alt = ''): array
    {
        $host = trim((string) getenv('SMTP_HOST'));
        $username = trim((string) getenv('SMTP_USERNAME'));
        $password = (string) getenv('SMTP_PASSWORD');
        $fromEmail = trim((string) (getenv('SMTP_FROM_EMAIL') ?: $username));
        $fromName = trim((string) (getenv('SMTP_FROM_NAME') ?: 'SISVENTAS'));
        $port = filter_var(getenv('SMTP_PORT') ?: '587', FILTER_VALIDATE_INT);
        $encryption = strtolower(trim((string) (getenv('SMTP_ENCRYPTION') ?: 'tls')));

        if ($host === '' || $username === '' || $password === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => 'Falta configurar el servidor SMTP o el correo remitente.'];
        }

        if ($port === false || $port < 1 || $port > 65535 || !\in_array($encryption, ['tls', 'ssl'], true)) {
            return ['ok' => false, 'error' => 'La configuración SMTP no es válida.'];
        }

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $host;
            $mail->SMTPAuth   = true;
            $mail->Username = $username;
            $mail->Password = $password;
            $mail->Port = $port;
            $mail->SMTPSecure = $encryption === 'tls'
                ? PHPMailer::ENCRYPTION_STARTTLS
                : PHPMailer::ENCRYPTION_SMTPS;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom($fromEmail, $fromName);
            $mail->Sender = $fromEmail;
            $mail->addAddress($toEmail, $toName);
            $mail->Subject = $subject;
            $mail->isHTML(true);
            $mail->Body    = $html;
            $mail->AltBody = $alt ?: strip_tags($html);

            $ok = $mail->send();
            $mid = $mail->getLastMessageID(); // puede ser null si falla antes
            return ['ok' => $ok, 'error' => $ok ? null : $mail->ErrorInfo, 'mid' => $mid];
        } catch (Exception $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
