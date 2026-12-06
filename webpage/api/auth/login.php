<?php
/**
 * NEEDERS NEST - Login Endpoint with Rate Limiting
 * POST /api/auth/login.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';

$data = require_post_with_csrf();

$errors = validate_required($data, [
    'email'    => 'Email Address',
    'password' => 'Password',
]);

$email    = strtolower(clean_str($data['email'] ?? '', 191));
$password = (string) ($data['password'] ?? '');
$ip       = clean_str($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 45);

if ($email && !validate_email($email)) {
    $errors['email'] = 'Enter a valid email address.';
}

if (!empty($errors)) {
    json_response(['ok' => false, 'error' => 'Please enter a valid email and password.', 'errors' => $errors], 422);
}

try {
    $pdo = get_db();

    // Rate limit: max 5 failed attempts in 15 minutes
    $rateStmt = $pdo->prepare(
        'SELECT COUNT(*) AS cnt FROM login_attempts
         WHERE (email = ? OR ip_address = ?)
           AND attempted_at >= (NOW() - INTERVAL 15 MINUTE)'
    );
    $rateStmt->execute([$email, $ip]);
    $attempts = (int) ($rateStmt->fetch()['cnt'] ?? 0);
    if ($attempts >= 5) {
        json_response([
            'ok'    => false,
            'error' => 'Too many failed login attempts. Please try again in 15 minutes.',
        ], 429);
    }

    $userStmt = $pdo->prepare(
        'SELECT id, first_name, last_name, email, user_category, password_hash, role, status
         FROM users WHERE email = ? LIMIT 1'
    );
    $userStmt->execute([$email]);
    $user = $userStmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $logAttempt = $pdo->prepare('INSERT INTO login_attempts (email, ip_address) VALUES (?, ?)');
        $logAttempt->execute([$email, $ip]);
        json_response(['ok' => false, 'error' => 'Invalid email or password.'], 401);
    }

    if ($user['status'] !== 'active') {
        json_response(['ok' => false, 'error' => 'Your account is currently inactive. Contact support.'], 403);
    }

    // Clear recent attempts on successful login
    $clearStmt = $pdo->prepare('DELETE FROM login_attempts WHERE email = ?');
    $clearStmt->execute([$email]);

    set_authenticated_user($user);

    $redirect = $user['role'] === 'admin' ? 'admin-dashboard.html' : 'student-dashboard.html';
    json_response([
        'ok'       => true,
        'message'  => 'Signed in successfully!',
        'redirect' => $redirect,
        'user'     => current_user(),
    ]);
} catch (Throwable $e) {
    $msg = APP_ENV === 'local' ? $e->getMessage() : 'Login error. Please try again.';
    json_response(['ok' => false, 'error' => $msg], 500);
}
