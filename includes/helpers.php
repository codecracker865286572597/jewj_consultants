<?php
/**
 * Shared Helper Functions for JEWJ Technical Consultants Website
 */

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
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File upload failed with error code ' . $file['error']];
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image size must be 5MB or less.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, WebP, and GIF images are allowed.'];
    }

    $targetDir = rtrim($basePath, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $subDir;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        return ['ok' => false, 'error' => 'Unable to create upload directory.'];
    }

    $filename = bin2hex(random_bytes(8)) . '_' . time() . '.' . $allowed[$mime];
    $destPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['ok' => false, 'error' => 'Failed to save uploaded image.'];
    }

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
