<?php
/**
 * JEWJ Technical Consultants Limited - Security Bootstrap & Helpers
 */
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(403);
    exit('Forbidden');
}

if (!defined('JEWJ_APP')) {
    define('JEWJ_APP', true);
}

$jewjEnv   = strtolower((string) (getenv('APP_ENV') ?: (getenv('RAILWAY_ENVIRONMENT') ? 'production' : 'local')));
$jewjDebug = filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN);

if ($jewjEnv === 'production' || !$jewjDebug) {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
}
ini_set('log_errors', '1');
error_reporting(E_ALL);

function isHttpsRequest(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
        $proto = strtolower(trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]));
        if ($proto === 'https') {
            return true;
        }
    }
    return isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443;
}

function sendSecurityHeaders(bool $isJsonApi = false): void
{
    if (headers_sent()) {
        return;
    }
    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=()');

    if (isHttpsRequest()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }

    if ($isJsonApi) {
        header("Content-Security-Policy: default-src 'none'; frame-ancestors 'none'");
    } else {
        header(
            "Content-Security-Policy: default-src 'self'; " .
            "script-src 'self'; " .
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; " .
            "font-src 'self' https://fonts.gstatic.com; " .
            "img-src 'self' data:; " .
            "connect-src 'self'; " .
            "frame-ancestors 'none'; " .
            "base-uri 'self'; " .
            "form-action 'self'"
        );
    }
}

function startSecureSession(): void
{
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');

    session_name('JEWJ_SESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function getClientIp(): string
{
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR']);
        $candidate = trim($parts[0]);
        if (filter_var($candidate, FILTER_VALIDATE_IP)) {
            return $candidate;
        }
    }
    $remote = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return filter_var($remote, FILTER_VALIDATE_IP) ? $remote : '0.0.0.0';
}

function rateLimitFile(string $bucket, string $key): string
{
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'jewj_rl_' . hash('sha256', $bucket . '|' . $key) . '.json';
}

function checkRateLimit(string $bucket, string $key, int $maxAttempts, int $windowSeconds): array
{
    $file = rateLimitFile($bucket, $key);
    $now = time();
    $fp = @fopen($file, 'c+');
    if (!$fp) {
        return ['allowed' => true, 'retry_after' => 0];
    }

    $allowed = true;
    $retryAfter = 0;

    if (flock($fp, LOCK_SH)) {
        $raw = stream_get_contents($fp);
        $timestamps = json_decode($raw ?: '[]', true);
        if (!is_array($timestamps)) {
            $timestamps = [];
        }
        $timestamps = array_values(array_filter($timestamps, static fn($ts) => is_int($ts) && ($now - $ts) < $windowSeconds));
        if (count($timestamps) >= $maxAttempts) {
            $allowed = false;
            $oldest = min($timestamps);
            $retryAfter = max(1, $windowSeconds - ($now - $oldest));
        }
        flock($fp, LOCK_UN);
    }
    fclose($fp);

    return ['allowed' => $allowed, 'retry_after' => $retryAfter];
}

function recordRateLimitHit(string $bucket, string $key, int $windowSeconds): void
{
    $file = rateLimitFile($bucket, $key);
    $now = time();
    $fp = @fopen($file, 'c+');
    if (!$fp) {
        return;
    }

    if (flock($fp, LOCK_EX)) {
        $raw = stream_get_contents($fp);
        $timestamps = json_decode($raw ?: '[]', true);
        if (!is_array($timestamps)) {
            $timestamps = [];
        }
        $timestamps = array_values(array_filter($timestamps, static fn($ts) => is_int($ts) && ($now - $ts) < $windowSeconds));
        $timestamps[] = $now;
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode($timestamps));
        fflush($fp);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
}

function clearRateLimit(string $bucket, string $key): void
{
    $file = rateLimitFile($bucket, $key);
    if (is_file($file)) {
        @unlink($file);
    }
}
