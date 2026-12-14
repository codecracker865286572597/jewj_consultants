<?php
/**
 * Shared Helper Functions for JEWJ Technical Consultants Website
 */
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(403);
    exit('Forbidden');
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatDate(?string $dateStr, string $format = 'M j, Y'): string
{
    if (!$dateStr) {
        return '';
    }
    $ts = strtotime($dateStr);
    return $ts ? date($format, $ts) : e($dateStr);
}

function formatDateRange(?string $start, ?string $end): string
{
    if (!$start) {
        return 'TBA';
    }
    if (!$end || $start === $end) {
        return formatDate($start);
    }
    $sTs = strtotime($start);
    $eTs = strtotime($end);
    if (!$sTs || !$eTs) {
        return e($start) . ' - ' . e($end);
    }
    if (date('Y-m', $sTs) === date('Y-m', $eTs)) {
        return date('M j', $sTs) . ' – ' . date('j, Y', $eTs);
    }
    return date('M j, Y', $sTs) . ' – ' . date('M j, Y', $eTs);
}

function handleImageUpload(array $file, string $subDir, string $basePath): array
{
    $allowedSubDirs = ['updates', 'photos', 'events'];
    if (!in_array($subDir, $allowedSubDirs, true)) {
        return ['ok' => false, 'error' => 'Invalid upload destination.'];
    }
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File upload failed with error code ' . (int) $file['error']];
    }
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'error' => 'Invalid upload source.'];
    }
    if (($file['size'] ?? 0) <= 0 || $file['size'] > 5 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image size must be between 1 byte and 5MB.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => ['ext' => 'jpg', 'type' => IMAGETYPE_JPEG],
        'image/png'  => ['ext' => 'png', 'type' => IMAGETYPE_PNG],
        'image/webp' => ['ext' => 'webp', 'type' => IMAGETYPE_WEBP],
        'image/gif'  => ['ext' => 'gif', 'type' => IMAGETYPE_GIF],
    ];

    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, WebP, and GIF images are allowed.'];
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false || $imageInfo[2] !== $allowed[$mime]['type']) {
        return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
    }

    $targetDir = rtrim($basePath, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $subDir;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        return ['ok' => false, 'error' => 'Unable to create upload directory.'];
    }

    $filename = bin2hex(random_bytes(8)) . '_' . time() . '.' . $allowed[$mime]['ext'];
    $destPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['ok' => false, 'error' => 'Failed to save uploaded image.'];
    }
    @chmod($destPath, 0644);

    return ['ok' => true, 'path' => 'uploads/' . $subDir . '/' . $filename];
}

function deleteUploadedFile(?string $relativePath, string $basePath): void
{
    if (!$relativePath) {
        return;
    }
    $clean = ltrim(str_replace(['..', '\\'], ['', '/'], $relativePath), '/');
    if (strpos($clean, 'uploads/') !== 0) {
        return;
    }
    $full = rtrim($basePath, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
    if (is_file($full)) {
        @unlink($full);
    }
}
