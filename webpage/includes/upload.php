<?php
/**
 * NEEDERS NEST - Secure File Upload Validation Helper
 * Validates MIME type via finfo, extension allowlist, size limit, and randomizes filename.
 */
declare(strict_types=1);

function validate_and_save_upload(array $file, string $subDir = 'misc', int $maxBytes = 2097152): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File upload failed or no file provided.'];
    }

    if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
        return ['ok' => false, 'error' => 'File size must be under 2 MB.'];
    }

    $tmpPath = $file['tmp_name'] ?? '';
    if (!is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'error' => 'Invalid upload source.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpPath);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, and WEBP images are allowed.'];
    }

    $safeDir = preg_replace('/[^a-zA-Z0-9_-]/', '', $subDir) ?: 'misc';
    $targetDir = __DIR__ . '/../uploads/' . $safeDir;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        return ['ok' => false, 'error' => 'Could not create upload directory.'];
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
    $destPath = $targetDir . '/' . $filename;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        return ['ok' => false, 'error' => 'Failed to store uploaded file.'];
    }

    return [
        'ok'   => true,
        'path' => 'uploads/' . $safeDir . '/' . $filename,
    ];
}
