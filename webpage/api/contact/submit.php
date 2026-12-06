<?php
/**
 * NEEDERS NEST - Contact Form Submission API
 * POST /api/contact/submit.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/mailer.php';

$data = require_post_with_csrf();

$errors = validate_required($data, [
    'name'    => 'Your Name',
    'email'   => 'Email',
    'subject' => 'Subject',
    'message' => 'Your Message',
]);

$name    = clean_str($data['name'] ?? '', 120);
$email   = strtolower(clean_str($data['email'] ?? '', 191));
$mobile  = clean_str($data['mobile'] ?? '', 25);
$subject = clean_str($data['subject'] ?? '', 160);
$message = clean_str($data['message'] ?? '', 3000);

if ($email && !validate_email($email)) {
    $errors['email'] = 'Enter a valid email address.';
}

if (!empty($errors)) {
    json_response(['ok' => false, 'error' => 'Please complete all required fields.', 'errors' => $errors], 422);
}

try {
    $pdo = get_db();
    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, mobile, subject, message, status)
         VALUES (?, ?, ?, ?, ?, "new")'
    );
    $stmt->execute([$name, $email, $mobile !== '' ? $mobile : null, $subject, $message]);

    send_notification_email(
        "New Contact Message: {$subject}",
        "From: {$name} ({$email})\nMobile: {$mobile}\n\n{$message}"
    );

    json_response([
        'ok'      => true,
        'message' => 'Message received! We will get back to you within 24 hours.',
    ], 201);
} catch (Throwable $e) {
    $msg = APP_ENV === 'local' ? $e->getMessage() : 'Could not send message. Please try again.';
    json_response(['ok' => false, 'error' => $msg], 500);
}
