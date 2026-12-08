<?php
/**
 * Admin Authentication & CSRF Helpers
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';

function ensureDefaultAdmin(?PDO $pdo): void
{
    if (!$pdo) {
        return;
    }
    try {
        $count = (int) $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
        if ($count === 0) {
            $hash = password_hash('JewjAdmin@2026', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                "INSERT INTO admins (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute(['admin', $hash, 'Mr. Joash Kiyoya', 'Director & Super Admin']);
        }
    } catch (PDOException $e) {
        error_log('Admin seed error: ' . $e->getMessage());
    }
}

function requireAdminLogin(): void
{
    if (empty($_SESSION['jewj_admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['jewj_csrf'])) {
        $_SESSION['jewj_csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['jewj_csrf'];
}

function verifyCsrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return $token !== '' && !empty($_SESSION['jewj_csrf']) && hash_equals($_SESSION['jewj_csrf'], $token);
}
