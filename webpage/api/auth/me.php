<?php
/**
 * NEEDERS NEST - Current Authenticated User Profile
 * GET /api/auth/me.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';

$sessionUser = current_user();
if (!$sessionUser) {
    json_response([
        'ok'         => false,
        'user'       => null,
        'csrf_token' => csrf_token(),
    ], 401);
}

try {
    $pdo = get_db();
    $stmt = $pdo->prepare(
        'SELECT id, first_name, last_name, email, mobile, user_category, role, status, created_at
         FROM users WHERE id = ? LIMIT 1'
    );
    $stmt->execute([(int) $sessionUser['id']]);
    $profile = $stmt->fetch();

    json_response([
        'ok'         => true,
        'user'       => $profile ?: $sessionUser,
        'csrf_token' => csrf_token(),
    ]);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => 'Failed to load profile.'], 500);
}
