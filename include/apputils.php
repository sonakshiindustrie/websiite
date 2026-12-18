<?php
/**
 * Shared application utilities: drawing ID formatting, UUID v4 generation,
 * IST timezone conversion, hardened PDF upload handling, and crisp inline Lucide SVG icons.
 */

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

function get_unique_product_generated_id(array $product): string
{
    $comb = $product['design_combination_id'] ?? $product['combination_id'] ?? '';
    $serial = $product['design_serial_no'] ?? $product['serial_no'] ?? '';
    $rev = $product['design_revision_no'] ?? $product['revision_no'] ?? '0';
    return $comb . $serial . '-R' . $rev;
}

function generateUuidBasedOnTimestamp(): string
{
    return generateUuid();
}

function generateUuid(): string
{
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

function convertGmtTolocaltime(?string $inputDate): string
{
    if ($inputDate === null || trim($inputDate) === '') {
        return '—';
    }
    try {
        $utcTime = new DateTime($inputDate, new DateTimeZone('UTC'));
        $istTime = $utcTime->setTimezone(new DateTimeZone('Asia/Kolkata'));
        return $istTime->format('d M Y, h:i A');
    } catch (Exception $e) {
        return $inputDate;
    }
}

/**
 * Validate and store an uploaded PDF file safely.
 *
 * @return array{ok: bool, filename: ?string, error: ?string}
 */
function uploadPdfFile(array $files, string $uuid, bool $required = false): array
{
    if (!isset($files['pdf_file']) || !is_array($files['pdf_file'])) {
        return [
            'ok'       => !$required,
            'filename' => null,
            'error'    => $required ? 'Please upload a PDF drawing file.' : null,
        ];
    }

    $upload = $files['pdf_file'];
    $errorCode = (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE);

    if ($errorCode === UPLOAD_ERR_NO_FILE) {
        return [
            'ok'       => !$required,
            'filename' => null,
            'error'    => $required ? 'Please select a PDF drawing file to upload.' : null,
        ];
    }

    if ($errorCode !== UPLOAD_ERR_OK) {
        $message = ($errorCode === UPLOAD_ERR_INI_SIZE || $errorCode === UPLOAD_ERR_FORM_SIZE)
            ? 'Uploaded PDF exceeds the maximum allowed file size (2 MB).'
            : 'File upload failed (error code ' . $errorCode . ').';
        return ['ok' => false, 'filename' => null, 'error' => $message];
    }

    $tmpPath = (string) ($upload['tmp_name'] ?? '');
    $origName = (string) ($upload['name'] ?? '');
    $fileSize = (int) ($upload['size'] ?? 0);

    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'filename' => null, 'error' => 'Invalid file upload request.'];
    }

    $extension = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if ($extension !== 'pdf') {
        return ['ok' => false, 'filename' => null, 'error' => 'Only PDF files (.pdf) are allowed.'];
    }

    if ($fileSize <= 0 || $fileSize > MAX_UPLOAD_SIZE) {
        return ['ok' => false, 'filename' => null, 'error' => 'PDF must be smaller than 2 MB.'];
    }

    // Verify MIME type via finfo when available
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo !== false) {
            $mime = (string) finfo_file($finfo, $tmpPath);
            finfo_close($finfo);
            $allowedMimes = ['application/pdf', 'application/x-pdf', 'application/octet-stream'];
            if (!in_array($mime, $allowedMimes, true)) {
                return ['ok' => false, 'filename' => null, 'error' => 'File content is not a valid PDF document.'];
            }
        }
    }

    // Verify PDF magic bytes (%PDF-)
    $handle = @fopen($tmpPath, 'rb');
    $header = $handle ? fread($handle, 5) : '';
    if ($handle) {
        fclose($handle);
    }
    if ($header !== '%PDF-') {
        return ['ok' => false, 'filename' => null, 'error' => 'File signature does not match a valid PDF document.'];
    }

    $safeUuid = preg_replace('/[^a-f0-9-]/i', '', $uuid);
    if ($safeUuid === '') {
        $safeUuid = generateUuid();
    }

    $uploadDir = rtrim(_UPLOAD_DIR, '/\\') . DIRECTORY_SEPARATOR;
    if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true)) {
        error_log('Upload failed: unable to create directory ' . $uploadDir);
        return ['ok' => false, 'filename' => null, 'error' => 'Upload directory is not available.'];
    }

    if (!is_writable($uploadDir)) {
        $msg = 'Upload directory is not writable by the web server: ' . $uploadDir;
        error_log($msg);
        if (class_exists('DailyLogger')) {
            (new DailyLogger())->error($msg);
        }
        return [
            'ok'       => false,
            'filename' => null,
            'error'    => (defined('APP_DEBUG') && APP_DEBUG)
                ? $msg
                : 'Upload directory is not writable. Please contact the administrator.',
        ];
    }

    $newFileName = 'pdf_' . $safeUuid . '.pdf';
    $destPath = $uploadDir . $newFileName;

    if (!@move_uploaded_file($tmpPath, $destPath)) {
        $lastErr = error_get_last();
        $detail = 'move_uploaded_file failed for ' . $destPath . ($lastErr ? ' (' . $lastErr['message'] . ')' : '');
        error_log($detail);
        if (class_exists('DailyLogger')) {
            (new DailyLogger())->error($detail);
        }
        return [
            'ok'       => false,
            'filename' => null,
            'error'    => (defined('APP_DEBUG') && APP_DEBUG)
                ? 'Unable to save the uploaded PDF file: ' . ($lastErr['message'] ?? 'unknown error')
                : 'Unable to save the uploaded PDF file.',
        ];
    }

    return ['ok' => true, 'filename' => $newFileName, 'error' => null];
}

/**
 * Render crisp inline Lucide-style SVG icons (1.75px stroke, zero font-load flicker).
 */
function icon_svg(string $name, string $class = 'icon'): string
{
    static $paths = [
        'layout-dashboard' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
        'users'            => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'file-spreadsheet' => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/>',
        'clock'            => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'file-text'        => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>',
        'upload'           => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>',
        'download'         => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>',
        'eye'              => '<path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/>',
        'eye-off'          => '<path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/>',
        'copy'             => '<rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>',
        'check'            => '<path d="M20 6 9 17l-5-5"/>',
        'sun'              => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>',
        'moon'             => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
        'log-out'          => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>',
        'user'             => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'mail'             => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'lock'             => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'shield'           => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>',
        'plus'             => '<path d="M5 12h14"/><path d="M12 5v14"/>',
        'pencil'           => '<path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/><path d="m15 5 4 4"/>',
        'trash'            => '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>',
        'rotate-ccw'       => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>',
        'x'                => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'menu'             => '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>',
        'chevron-right'    => '<path d="m9 18 6-6-6-6"/>',
        'chevron-down'     => '<path d="m6 9 6 6 6-6"/>',
        'alert-circle'     => '<circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>',
        'check-circle'     => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
        'info'             => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
        'arrow-left'       => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
        'external-link'    => '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
        'send'             => '<path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/><path d="m21.854 2.147-10.94 10.939"/>',
        'history'          => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>',
        'globe'            => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
        'phone'            => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'map-pin'          => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'building'         => '<rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>',
        'factory'          => '<path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/>',
        'wrench'           => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        'layers'           => '<path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>',
        'award'            => '<path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/>',
        'package'          => '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
        'wind'             => '<path d="M12.8 19.6A2 2 0 1 0 14 16H2"/><path d="M17.5 8a2.5 2.5 0 1 1 2 4H2"/><path d="M9.8 4.4A2 2 0 1 1 11 8H2"/>',
        'compass'          => '<path d="m16.24 7.76-1.804 5.411a2 2 0 0 1-1.265 1.265L7.76 16.24l1.804-5.411a2 2 0 0 1 1.265-1.265z"/><circle cx="12" cy="12" r="10"/>',
        'message-circle'   => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        'trending-up'      => '<polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>',
        'arrow-right'      => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'cpu'              => '<rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/>',
    ];

    $inner = $paths[$name] ?? $paths['info'];
    $safeClass = htmlspecialchars($class, ENT_QUOTES, 'UTF-8');
    return '<svg class="' . $safeClass . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}
