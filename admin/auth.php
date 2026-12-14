<?php
/**
 * Admin Authentication, Session Security & CSRF Helpers
 */
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/../includes/security.php';
startSecureSession();
sendSecurityHeaders(false);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';

const ADMIN_IDLE_TIMEOUT_SECONDS = 1800; // 30 minutes
const ADMIN_REGEN_INTERVAL_SECONDS = 300; // 5 minutes

function ensureDefaultAdmin(?PDO $pdo): bool
{
    if (!$pdo) {
        return false;
    }
    try {
        $count = (int) $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
        if ($count > 0) {
            return true;
        }

        $seedPass = getenv('ADMIN_SEED_PASSWORD');
        if ($seedPass === false || strlen($seedPass) < 12) {
            error_log('JEWJ Security Notice: No admin accounts exist and ADMIN_SEED_PASSWORD (>=12 chars) is not set.');
            return false;
        }

        $seedUser = trim((string) (getenv('ADMIN_SEED_USER') ?: 'admin'));
        $seedName = trim((string) (getenv('ADMIN_SEED_NAME') ?: 'Mr. Joash Kiyoya'));
        $hash = password_hash($seedPass, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO admins (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$seedUser, $hash, $seedName, 'Director & Super Admin']);
        return true;
    } catch (PDOException $e) {
        error_log('Admin seed error: ' . $e->getMessage());
        return false;
    }
}

function destroyAdminSession(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            [
                'expires'  => time() - 42000,
                'path'     => $params['path'] ?? '/',
                'domain'   => $params['domain'] ?? '',
                'secure'   => (bool) ($params['secure'] ?? false),
                'httponly' => (bool) ($params['httponly'] ?? true),
                'samesite' => $params['samesite'] ?? 'Lax',
            ]
        );
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function requireAdminLogin(): void
{
    if (empty($_SESSION['jewj_admin_id'])) {
        header('Location: login.php');
        exit;
    }

    $now = time();
    $lastActivity = (int) ($_SESSION['jewj_last_activity'] ?? 0);
    if ($lastActivity > 0 && ($now - $lastActivity) > ADMIN_IDLE_TIMEOUT_SECONDS) {
        destroyAdminSession();
        header('Location: login.php?timeout=1');
        exit;
    }
    $_SESSION['jewj_last_activity'] = $now;

    $lastRegen = (int) ($_SESSION['jewj_last_regen'] ?? 0);
    if ($lastRegen === 0 || ($now - $lastRegen) > ADMIN_REGEN_INTERVAL_SECONDS) {
        session_regenerate_id(true);
        $_SESSION['jewj_last_regen'] = $now;
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['jewj_csrf'])) {
        $_SESSION['jewj_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['jewj_csrf'];
}

function verifyCsrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token)
        && $token !== ''
        && !empty($_SESSION['jewj_csrf'])
        && hash_equals($_SESSION['jewj_csrf'], $token);
}
