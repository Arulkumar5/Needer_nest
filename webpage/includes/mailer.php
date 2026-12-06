<?php
/**
 * NEEDERS NEST - Optional SMTP Email Helper (PHPMailer)
 * Never fakes email delivery: returns true only when SMTP is configured & succeeds.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

function send_notification_email(string $subject, string $bodyText): bool
{
    if (!defined('SMTP_ENABLED') || SMTP_ENABLED !== true) {
        return false;
    }
    if (SMTP_USER === '' || SMTP_PASS === '') {
        return false;
    }

    $autoload = __DIR__ . '/../vendor/autoload.php';
    if (!file_exists($autoload)) {
        return false;
    }

    require_once $autoload;
    if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
        return false;
    }

    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->Subject = $subject;
        $mail->Body    = $bodyText;

        return $mail->send();
    } catch (Throwable $e) {
        return false;
    }
}
