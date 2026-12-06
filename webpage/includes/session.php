<?php
/**
 * NEEDERS NEST - Secure Session, CSRF & Role-Based Access Control
 */
declare(strict_types=1);

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    ini_set('session.use_strict_mode', '1');
    session_start();
}

function csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    start_secure_session();
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if (!$token || !$sessionToken) {
        return false;
    }
    return hash_equals($sessionToken, $token);
}

function current_user(): ?array
{
    start_secure_session();
    return $_SESSION['user'] ?? null;
}

function set_authenticated_user(array $userRow): void
{
    start_secure_session();
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'            => (int) $userRow['id'],
        'first_name'    => $userRow['first_name'],
        'last_name'     => $userRow['last_name'],
        'email'         => $userRow['email'],
        'user_category' => $userRow['user_category'],
        'role'          => $userRow['role'],
    ];
}

function logout_user(): void
{
    start_secure_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}

function require_auth(): array
{
    $user = current_user();
    if (!$user) {
        json_response(['ok' => false, 'error' => 'Authentication required.'], 401);
    }
    return $user;
}

function require_role(string $role): array
{
    $user = require_auth();
    if (($user['role'] ?? '') !== $role) {
        json_response(['ok' => false, 'error' => 'Forbidden: insufficient permissions.'], 403);
    }
    return $user;
}
