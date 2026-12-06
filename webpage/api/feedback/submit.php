<?php
/**
 * NEEDERS NEST - Student Feedback Submission API
 * POST /api/feedback/submit.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/mailer.php';

$data = require_post_with_csrf();

$errors = validate_required($data, [
    'name'    => 'Your Name',
    'rating'  => 'Rating',
    'message' => 'Your Feedback',
]);

$name    = clean_str($data['name'] ?? '', 120);
$course  = clean_str($data['course'] ?? '', 160);
$rating  = (int) ($data['rating'] ?? 0);
$message = clean_str($data['message'] ?? '', 2000);

if ($rating < 1 || $rating > 5) {
    $errors['rating'] = 'Please select a valid rating between 1 and 5.';
}

if (!empty($errors)) {
    json_response(['ok' => false, 'error' => 'Please complete all required fields.', 'errors' => $errors], 422);
}

try {
    $pdo = get_db();
    $user = current_user();
    $userId = $user ? (int) $user['id'] : null;

    $stmt = $pdo->prepare(
        'INSERT INTO feedback (user_id, student_name, course_name, rating, message, email_sent, status)
         VALUES (?, ?, ?, ?, ?, 0, "pending")'
    );
    $stmt->execute([$userId, $name, $course !== '' ? $course : null, $rating, $message]);
    $feedbackId = (int) $pdo->lastInsertId();

    $emailBody = "New Student Feedback (#{$feedbackId})\n"
        . "Name: {$name}\n"
        . "Course: " . ($course !== '' ? $course : 'N/A') . "\n"
        . "Rating: {$rating}/5\n\n"
        . "Message:\n{$message}\n";

    $emailSent = send_notification_email('New Student Feedback - NEEDERS NEST', $emailBody);
    if ($emailSent) {
        $upd = $pdo->prepare('UPDATE feedback SET email_sent = 1 WHERE id = ?');
        $upd->execute([$feedbackId]);
    }

    json_response([
        'ok'          => true,
        'feedback_id' => $feedbackId,
        'emailSent'   => $emailSent,
        'message'     => $emailSent
            ? 'Feedback submitted and email notification sent.'
            : 'Feedback Submitted Successfully.',
    ], 201);
} catch (Throwable $e) {
    $msg = APP_ENV === 'local' ? $e->getMessage() : 'Could not save feedback. Please try again.';
    json_response(['ok' => false, 'error' => $msg], 500);
}
