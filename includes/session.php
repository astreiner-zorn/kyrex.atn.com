<?php

/**
 * @var PDO $connection
 * @noinspection SqlDialectInspection
 */


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($connection)) {
    require_once($_SERVER['DOCUMENT_ROOT'] . "/includes/database-connect.php");
}

if (!defined('AUTH_REMEMBER_COOKIE')) {
    define('AUTH_REMEMBER_COOKIE', 'kyrex_remember');
}

if (!defined('AUTH_REMEMBER_LIFETIME')) {
    define('AUTH_REMEMBER_LIFETIME', 60 * 60 * 24 * 30);
}

function auth_users_has_role_column(): bool
{
    static $hasRoleColumn = null;
    global $connection;

    if ($hasRoleColumn !== null) {
        return $hasRoleColumn;
    }

    try {
        $query = $connection->query("SHOW COLUMNS FROM users LIKE 'role'");
        $hasRoleColumn = (bool)$query->fetch(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $hasRoleColumn = false;
    }

    return $hasRoleColumn;
}

function auth_set_remember_cookie(string $token, int $expiresAt): void
{
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    setcookie(AUTH_REMEMBER_COOKIE, $token, [
        'expires' => $expiresAt,
        'path' => '/',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function auth_clear_remember_cookie(): void
{
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    setcookie(AUTH_REMEMBER_COOKIE, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function auth_user(): ?array
{
    return $_SESSION['auth_user'] ?? null;
}

function auth_role(): string
{
    if (!auth_is_logged_in()) {
        return 'guest';
    }

    return (($_SESSION['auth_user']['role'] ?? 'user') === 'admin') ? 'admin' : 'user';
}

function auth_is_logged_in(): bool
{
    return !empty($_SESSION['auth_user']);
}

function auth_is_admin(): bool
{
    return auth_role() === 'admin';
}

function auth_is_user(): bool
{
    return auth_role() === 'user';
}

function auth_is_guest(): bool
{
    return auth_role() === 'guest';
}

function is_admin(): bool
{
    return auth_is_admin();
}

function is_user(): bool
{
    return auth_is_user();
}

function is_guest(): bool
{
    return auth_is_guest();
}

function auth_login(array $user, bool $rememberMe = false): void
{
    global $connection;

    session_regenerate_id(true);

    $_SESSION['auth_user'] = [
        'id' => (int)$user['id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'role' => (($user['role'] ?? 'user') === 'admin') ? 'admin' : 'user',
    ];

    if ($rememberMe) {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiresAt = time() + AUTH_REMEMBER_LIFETIME;

        $statement = $connection->prepare(
            "UPDATE users
			 SET remember_token_hash = :token_hash,
				 remember_token_expires_at = FROM_UNIXTIME(:expires_at)
			 WHERE id = :id"
        );
        $statement->execute([
            ':token_hash' => $tokenHash,
            ':expires_at' => $expiresAt,
            ':id' => (int)$user['id'],
        ]);

        auth_set_remember_cookie($token, $expiresAt);
    } else {
        $statement = $connection->prepare(
            "UPDATE users
			 SET remember_token_hash = NULL,
				 remember_token_expires_at = NULL
			 WHERE id = :id"
        );
        $statement->execute([':id' => (int)$user['id']]);

        auth_clear_remember_cookie();
    }
}

function auth_logout(): void
{
    global $connection;

    if (!empty($_SESSION['auth_user']['id'])) {
        $statement = $connection->prepare(
            "UPDATE users
			 SET remember_token_hash = NULL,
				 remember_token_expires_at = NULL
			 WHERE id = :id"
        );
        $statement->execute([':id' => (int)$_SESSION['auth_user']['id']]);
    }

    unset($_SESSION['auth_user']);
    session_regenerate_id(true);
    auth_clear_remember_cookie();
}

function auth_try_login_from_cookie(): void
{
    global $connection;

    if (auth_is_logged_in()) {
        return;
    }

    $token = $_COOKIE[AUTH_REMEMBER_COOKIE] ?? '';
    if ($token === '' || !preg_match('/^[a-f0-9]{64}$/', $token)) {
        return;
    }

    $tokenHash = hash('sha256', $token);
    if (auth_users_has_role_column()) {
        $statement = $connection->prepare(
            "SELECT id, username, email, role
             FROM users
             WHERE remember_token_hash = :token_hash
               AND remember_token_expires_at IS NOT NULL
               AND remember_token_expires_at > NOW()
             LIMIT 1"
        );
    } else {
        $statement = $connection->prepare(
            "SELECT id, username, email
             FROM users
             WHERE remember_token_hash = :token_hash
               AND remember_token_expires_at IS NOT NULL
               AND remember_token_expires_at > NOW()
             LIMIT 1"
        );
    }
    $statement->execute([':token_hash' => $tokenHash]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        auth_clear_remember_cookie();
        return;
    }

    $_SESSION['auth_user'] = [
        'id' => (int)$user['id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'role' => (($user['role'] ?? 'user') === 'admin') ? 'admin' : 'user',
    ];
}

function auth_require_user(string $redirectTo = '/index.php'): void
{
    if (!auth_is_logged_in()) {
        header('Location: ' . $redirectTo);
        exit;
    }
}

function auth_require_admin(string $redirectTo = '/index.php'): void
{
    if (!auth_is_admin()) {
        header('Location: ' . $redirectTo);
        exit;
    }
}

auth_try_login_from_cookie();