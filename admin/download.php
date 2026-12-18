<?php
/**
 * Authenticated, path-traversal-safe PDF streaming endpoint.
 * Replaces direct HTTP access to beta/admin/uploads/*.pdf.
 */

require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/DailyLogger.php';

boot_session();
require_staff();

$requestedFile = (string) ($_GET['file'] ?? '');
$mode = (string) ($_GET['mode'] ?? 'inline');

if (!is_valid_pdf_filename($requestedFile)) {
    http_response_code(400);
    exit('Invalid file identifier.');
}

$uploadsRoot = realpath(_UPLOAD_DIR);
if ($uploadsRoot === false) {
    http_response_code(404);
    exit('Uploads directory not found.');
}

$targetPath = realpath($uploadsRoot . DIRECTORY_SEPARATOR . $requestedFile);
if ($targetPath === false || strpos($targetPath, $uploadsRoot . DIRECTORY_SEPARATOR) !== 0 || !is_file($targetPath)) {
    http_response_code(404);
    exit('Drawing file not found.');
}

$disposition = $mode === 'download' ? 'attachment' : 'inline';
$fileSize = filesize($targetPath);

header('Content-Type: application/pdf');
header('Content-Disposition: ' . $disposition . '; filename="' . basename($targetPath) . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=3600');
if ($fileSize !== false) {
    header('Content-Length: ' . $fileSize);
}

readfile($targetPath);
exit;
