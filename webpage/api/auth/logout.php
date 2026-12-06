<?php
/**
 * NEEDERS NEST - Logout Endpoint
 * POST /api/auth/logout.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    require_post_with_csrf();
}

logout_user();

json_response([
    'ok'       => true,
    'message'  => 'Logged out successfully.',
    'redirect' => 'login.html',
]);
