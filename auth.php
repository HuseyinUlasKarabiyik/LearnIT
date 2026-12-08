<?php
declare(strict_types=1);

/**
 * Güvenli çerez ayarlarıyla PHP oturumunu başlatır.
 */
function startAppSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role'])
        && is_int($_SESSION['user_id'])
        && $_SESSION['username'] !== '';
}

/**
 * @return array{id: int, username: string, role: string}|null
 */
function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['user_id'],
        'username' => (string) $_SESSION['username'],
        'role' => (string) $_SESSION['role'],
    ];
}

function isInstructor(): bool
{
    $user = currentUser();
    return $user !== null && $user['role'] === 'instructor';
}

function roleLabel(string $role): string
{
    return $role === 'instructor' ? 'Öğretmen' : 'Öğrenci';
}

/**
 * Formlar için CSRF token üretir veya mevcut olanı döndürür.
 */
function getCsrfToken(): string
{
    startAppSession();
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    startAppSession();
    if (!is_string($token) || $token === '' || empty($_SESSION['csrf_token'])) {
        return false;
    }

    return hash_equals((string) $_SESSION['csrf_token'], $token);
}

/**
 * Yönlendirme sonrası tek seferlik bildirim (flash) mesajı kaydeder.
 */
function setFlash(string $type, string $message): void
{
    startAppSession();
    $_SESSION['flash'] = [
        'type' => $type === 'success' ? 'success' : 'error',
        'message' => $message,
    ];
}

/**
 * @return array{type: string, message: string}|null
 */
function getFlash(): ?array
{
    startAppSession();
    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return [
        'type' => ($flash['type'] ?? 'error') === 'success' ? 'success' : 'error',
        'message' => (string) ($flash['message'] ?? ''),
    ];
}

/**
 * Kullanıcıyı oturuma alır ve session fixation'a karşı oturum kimliğini yeniler.
 */
function loginUser(int $id, string $username, string $role): void
{
    startAppSession();
    session_regenerate_id(true);
    $_SESSION['user_id'] = $id;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $role;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Aktif oturumu ve oturum çerezini güvenli şekilde sonlandırır.
 */
function logoutUser(): void
{
    startAppSession();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            (bool) $params['secure'],
            (bool) $params['httponly']
        );
    }

    session_destroy();
}
