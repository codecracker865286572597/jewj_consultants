<?php
/**
 * JEWJ Technical Consultants Limited - Database Connection
 */
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/../includes/security.php';

$isProduction = (strtolower((string) (getenv('APP_ENV') ?: '')) === 'production')
    || (getenv('RAILWAY_ENVIRONMENT') !== false && getenv('RAILWAY_ENVIRONMENT') !== '');

$dbHost = null;
$dbPort = null;
$dbName = null;
$dbUser = null;
$dbPass = null;

$mysqlUrl = getenv('MYSQL_URL') ?: getenv('DATABASE_URL') ?: '';
if ($mysqlUrl !== '') {
    $parts = parse_url($mysqlUrl);
    if (is_array($parts)) {
        $dbHost = $parts['host'] ?? null;
        $dbPort = isset($parts['port']) ? (string) $parts['port'] : null;
        $dbName = isset($parts['path']) ? ltrim($parts['path'], '/') : null;
        $dbUser = isset($parts['user']) ? rawurldecode($parts['user']) : null;
        $dbPass = isset($parts['pass']) ? rawurldecode($parts['pass']) : '';
    }
}

$dbHost = $dbHost ?: (getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: ($isProduction ? '' : 'localhost')));
$dbPort = $dbPort ?: (getenv('DB_PORT') ?: (getenv('MYSQLPORT') ?: '3306'));
$dbName = $dbName ?: (getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: ($isProduction ? '' : 'jewj_consultants')));
$dbUser = $dbUser ?: (getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: ($isProduction ? '' : 'root')));
if ($dbPass === null) {
    $envPass = getenv('DB_PASS');
    if ($envPass === false) {
        $envPass = getenv('MYSQLPASSWORD');
    }
    $dbPass = ($envPass !== false) ? $envPass : '';
}

$pdo = null;
$dbError = null;

if ($dbHost === '' || $dbName === '' || $dbUser === '') {
    $dbError = 'Database environment variables are not configured.';
    error_log('JEWJ DB Config Error: ' . $dbError);
} else {
    try {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $dbHost, (int) $dbPort, $dbName);
        $pdo = new PDO(
            $dsn,
            $dbUser,
            $dbPass,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );

        // First run: if the schema has not been imported yet, import database/schema.sql.
        if ($pdo->query("SHOW TABLES LIKE 'admins'")->fetchColumn() === false) {
            $schemaFile = __DIR__ . '/../database/schema.sql';
            $sql = is_readable($schemaFile) ? file_get_contents($schemaFile) : '';
            // The target database already exists; drop CREATE DATABASE / USE.
            $sql = preg_replace('/^CREATE DATABASE.*?;\s*/ims', '', $sql, 1);
            $sql = preg_replace('/^USE\s+`[^`]+`;\s*/im', '', $sql, 1);
            if (trim((string) $sql) !== '') {
                $importPdo = new PDO($dsn, $dbUser, $dbPass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => true,
                ]);
                $importPdo->exec($sql);
                error_log('JEWJ: imported database/schema.sql (first run).');
            }
        }
    } catch (PDOException $e) {
        $dbError = 'Database connection unavailable.';
        error_log('JEWJ DB Connection Error: ' . $e->getMessage());
    }
}
