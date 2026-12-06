<?php
/**
 * NEEDERS NEST - Student Dashboard Data API (User-Scoped)
 * GET /api/student/dashboard.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';

$sessionUser = require_auth();
$userId = (int) $sessionUser['id'];

try {
    $pdo = get_db();

    // 1. Own Profile
    $pStmt = $pdo->prepare(
        'SELECT id, first_name, last_name, email, mobile, user_category, role, created_at
         FROM users WHERE id = ? LIMIT 1'
    );
    $pStmt->execute([$userId]);
    $profile = $pStmt->fetch();
    if (!$profile) {
        json_response(['ok' => false, 'error' => 'Account not found.'], 404);
    }

    // 2. Own Enrollments & Course Progress
    $eStmt = $pdo->prepare(
        'SELECT
            e.id AS enrollment_id,
            e.course_id,
            e.selected_category,
            e.progress_percent,
            e.status,
            e.certificate_code,
            e.enrolled_at,
            e.completed_at,
            c.title,
            c.topic,
            c.level,
            c.duration,
            c.course_type
         FROM enrollments e
         INNER JOIN courses c ON c.id = e.course_id
         WHERE e.user_id = ?
         ORDER BY e.enrolled_at DESC'
    );
    $eStmt->execute([$userId]);
    $enrollments = $eStmt->fetchAll();

    // 3. Upcoming Classes & Learning Materials for Student's Enrolled Courses
    $clStmt = $pdo->prepare(
        'SELECT
            cl.id,
            cl.title AS class_title,
            cl.class_date,
            cl.start_time,
            cl.duration_minutes,
            cl.meeting_link,
            cl.material_url,
            b.batch_name,
            c.title AS course_title,
            t.full_name AS trainer_name
         FROM classes cl
         INNER JOIN batches b ON b.id = cl.batch_id
         INNER JOIN courses c ON c.id = b.course_id
         INNER JOIN enrollments e ON e.course_id = c.id AND e.user_id = ?
         LEFT JOIN trainers t ON t.id = b.trainer_id
         WHERE cl.class_date >= CURDATE()
         ORDER BY cl.class_date ASC, cl.start_time ASC
         LIMIT 10'
    );
    $clStmt->execute([$userId]);
    $upcomingClasses = $clStmt->fetchAll();

    // 4. Published Announcements
    $aStmt = $pdo->query(
        'SELECT id, title, content, audience, created_at
         FROM announcements
         WHERE is_published = 1
         ORDER BY created_at DESC
         LIMIT 5'
    );
    $announcements = $aStmt->fetchAll();

    $completedCount = 0;
    $certificates = [];
    foreach ($enrollments as $en) {
        if ($en['status'] === 'completed' || (int) $en['progress_percent'] === 100) {
            $completedCount++;
        }
        if (!empty($en['certificate_code']) || $en['status'] === 'completed') {
            $certificates[] = [
                'course_title'     => $en['title'],
                'certificate_code' => $en['certificate_code'] ?: ('NN-' . $userId . '-' . $en['course_id']),
                'completed_at'     => $en['completed_at'] ?: $en['enrolled_at'],
            ];
        }
    }

    json_response([
        'ok'      => true,
        'profile' => $profile,
        'stats'   => [
            'enrolled_count'    => count($enrollments),
            'completed_count'   => $completedCount,
            'certificate_count' => count($certificates),
            'upcoming_count'    => count($upcomingClasses),
        ],
        'enrollments'      => $enrollments,
        'upcoming_classes' => $upcomingClasses,
        'certificates'     => $certificates,
        'announcements'    => $announcements,
    ]);
} catch (Throwable $e) {
    $msg = APP_ENV === 'local' ? $e->getMessage() : 'Failed to load dashboard.';
    json_response(['ok' => false, 'error' => $msg], 500);
}
