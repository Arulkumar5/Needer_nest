<?php
/**
 * NEEDERS NEST - Course Enrollment API
 * POST /api/courses/enroll.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';

$data = require_post_with_csrf();
$user = require_auth();

$courseId = (int) ($data['course_id'] ?? 0);
$selectedCategory = clean_str($data['category'] ?? ($user['user_category'] ?? 'school'), 32);

if ($courseId <= 0) {
    json_response(['ok' => false, 'error' => 'Valid course_id is required.'], 422);
}

try {
    $pdo = get_db();

    $cStmt = $pdo->prepare('SELECT id, title, course_type, price, is_available FROM courses WHERE id = ? LIMIT 1');
    $cStmt->execute([$courseId]);
    $course = $cStmt->fetch();

    if (!$course || !(int) $course['is_available']) {
        json_response(['ok' => false, 'error' => 'Course is not available for enrollment.'], 404);
    }

    // Prevent duplicate enrollment
    $dup = $pdo->prepare('SELECT id FROM enrollments WHERE user_id = ? AND course_id = ? LIMIT 1');
    $dup->execute([(int) $user['id'], $courseId]);
    if ($dup->fetch()) {
        json_response(['ok' => true, 'already_enrolled' => true, 'message' => 'You are already enrolled in this course.']);
    }

    $pdo->beginTransaction();

    $ins = $pdo->prepare(
        'INSERT INTO enrollments (user_id, course_id, selected_category, progress_percent, status)
         VALUES (?, ?, ?, 0, "active")'
    );
    $ins->execute([(int) $user['id'], $courseId, $selectedCategory]);
    $enrollmentId = (int) $pdo->lastInsertId();

    if ($course['course_type'] === 'paid' && (float) $course['price'] > 0) {
        $txnRef = 'TXN' . strtoupper(bin2hex(random_bytes(5)));
        $pay = $pdo->prepare(
            'INSERT INTO payments (user_id, course_id, enrollment_id, transaction_ref, amount, payment_status)
             VALUES (?, ?, ?, ?, ?, "pending")'
        );
        $pay->execute([(int) $user['id'], $courseId, $enrollmentId, $txnRef, (float) $course['price']]);
    }

    $pdo->commit();

    json_response([
        'ok'            => true,
        'enrollment_id' => $enrollmentId,
        'course_title'  => $course['title'],
        'message'       => 'Successfully enrolled in ' . $course['title'] . '!',
    ], 201);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['ok' => false, 'error' => 'Enrollment failed. Please try again.'], 500);
}
