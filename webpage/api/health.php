<?php
/**
 * NEEDERS NEST - Backend Health & CSRF Token Endpoint
 * GET /api/health.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';

try {
    $pdo = get_db();
    $stmt = $pdo->query('SELECT COUNT(*) AS course_count FROM courses');
    $row = $stmt->fetch();

    json_response([
        'ok'           => true,
        'app'          => APP_NAME,
        'database'     => DB_NAME,
        'course_count' => (int) ($row['course_count'] ?? 0),
        'csrf_token'   => csrf_token(),
        'user'         => current_user(),
    ]);
} catch (Throwable $e) {
    $msg = APP_ENV === 'local' ? $e->getMessage() : 'Database connection error.';
    json_response([
        'ok'    => false,
        'error' => $msg,
    ], 500);
}
