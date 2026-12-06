<?php
/**
 * NEEDERS NEST - Admin Dashboard Overview API (Admin Role Required)
 * GET /api/admin/overview.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';

$admin = require_role('admin');

try {
    $pdo = get_db();

    $studentsCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
    $coursesCount  = (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
    $enrollCount   = (int) $pdo->query('SELECT COUNT(*) FROM enrollments')->fetchColumn();
    $revenue       = (float) $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payment_status = 'paid'")->fetchColumn();

    $students = $pdo->query(
        "SELECT id, first_name, last_name, email, mobile, user_category, status, created_at,
                (SELECT COUNT(*) FROM enrollments e WHERE e.user_id = users.id) AS course_count
         FROM users
         WHERE role = 'student'
         ORDER BY created_at DESC
         LIMIT 50"
    )->fetchAll();

    $courses = $pdo->query(
        "SELECT c.*, GROUP_CONCAT(cc.category_slug ORDER BY FIELD(cc.category_slug,'school','college','adults')) AS categories_csv
         FROM courses c
         LEFT JOIN course_categories cc ON cc.course_id = c.id
         GROUP BY c.id
         ORDER BY c.id DESC"
    )->fetchAll();

    $enrollments = $pdo->query(
        "SELECT e.id, e.selected_category, e.progress_percent, e.status, e.enrolled_at,
                CONCAT(u.first_name, ' ', u.last_name) AS student_name, u.email,
                c.title AS course_title
         FROM enrollments e
         INNER JOIN users u ON u.id = e.user_id
         INNER JOIN courses c ON c.id = e.course_id
         ORDER BY e.enrolled_at DESC
         LIMIT 50"
    )->fetchAll();

    $payments = $pdo->query(
        "SELECT p.id, p.transaction_ref, p.amount, p.payment_status, p.created_at,
                CONCAT(u.first_name, ' ', u.last_name) AS student_name,
                c.title AS course_title
         FROM payments p
         INNER JOIN users u ON u.id = p.user_id
         INNER JOIN courses c ON c.id = p.course_id
         ORDER BY p.created_at DESC
         LIMIT 50"
    )->fetchAll();

    $messages = $pdo->query(
        'SELECT id, name, email, mobile, subject, message, status, created_at
         FROM contact_messages
         ORDER BY created_at DESC
         LIMIT 50'
    )->fetchAll();

    $feedback = $pdo->query(
        'SELECT id, student_name, course_name, rating, message, email_sent, status, created_at
         FROM feedback
         ORDER BY created_at DESC
         LIMIT 50'
    )->fetchAll();

    $announcements = $pdo->query(
        'SELECT id, title, content, audience, is_published, created_at
         FROM announcements
         ORDER BY created_at DESC
         LIMIT 30'
    )->fetchAll();

    $trainers = $pdo->query(
        'SELECT id, full_name, designation, qualification, experience, specialization, is_active
         FROM trainers
         ORDER BY display_order ASC, id ASC'
    )->fetchAll();

    $batches = $pdo->query(
        "SELECT b.*, c.title AS course_title, t.full_name AS trainer_name
         FROM batches b
         INNER JOIN courses c ON c.id = b.course_id
         LEFT JOIN trainers t ON t.id = b.trainer_id
         ORDER BY b.id DESC
         LIMIT 30"
    )->fetchAll();

    json_response([
        'ok'    => true,
        'admin' => $admin,
        'stats' => [
            'students'    => $studentsCount,
            'courses'     => $coursesCount,
            'enrollments' => $enrollCount,
            'revenue'     => $revenue,
        ],
        'students'      => $students,
        'courses'       => $courses,
        'enrollments'   => $enrollments,
        'payments'      => $payments,
        'messages'      => $messages,
        'feedback'      => $feedback,
        'announcements' => $announcements,
        'trainers'      => $trainers,
        'batches'       => $batches,
    ]);
} catch (Throwable $e) {
    $msg = APP_ENV === 'local' ? $e->getMessage() : 'Failed to load admin overview.';
    json_response(['ok' => false, 'error' => $msg], 500);
}
