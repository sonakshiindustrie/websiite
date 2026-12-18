<?php
/**
 * Application constants, company metadata, domain lookups, and environment config loader.
 */

if (!defined('APP_BOOTSTRAPPED')) {
    define('APP_BOOTSTRAPPED', true);
}

$__localConfigPath = __DIR__ . '/config.local.php';
$__localConfig = is_file($__localConfigPath) ? (array) require $__localConfigPath : [];

$__cfg = static function (string $key, $default = '') use ($__localConfig) {
    if (array_key_exists($key, $__localConfig) && $__localConfig[$key] !== null) {
        return $__localConfig[$key];
    }
    $envVal = getenv($key);
    return ($envVal !== false && $envVal !== '') ? $envVal : $default;
};

if (!function_exists('sonakshi_detect_base_url')) {
    function sonakshi_detect_base_url(): string
    {
        if (PHP_SAPI === 'cli') {
            return 'http://localhost/sonakshi-website/';
        }
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');

        $scheme = $isHttps ? 'https' : 'http';
        $rawHost = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $host = preg_replace('/[^a-zA-Z0-9.\-:\[\]]/', '', $rawHost) ?: 'localhost';

        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
        $appRoot = realpath(__DIR__ . '/..');
        $path = '/';
        if ($docRoot !== false && $appRoot !== false) {
            $normDoc = rtrim(str_replace('\\', '/', $docRoot), '/');
            $normApp = rtrim(str_replace('\\', '/', $appRoot), '/');
            if (strpos($normApp, $normDoc) === 0) {
                $rel = trim(substr($normApp, strlen($normDoc)), '/');
                $path = $rel === '' ? '/' : '/' . $rel . '/';
            }
        }
        return $scheme . '://' . $host . $path;
    }
}

// Environment & error visibility
define('APP_ENV', (string) $__cfg('APP_ENV', 'production'));
define('APP_DEBUG', (bool) $__cfg('APP_DEBUG', false));

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

// Database connection constants
define('DB_HOST', (string) $__cfg('DB_HOST', 'localhost'));
define('DB_USER', (string) $__cfg('DB_USER', 'root'));
define('DB_PASS', (string) $__cfg('DB_PASS', ''));
define('DB_NAME', (string) $__cfg('DB_NAME', 'u974865674_sonakshi_db'));

// URLs & Canonical SEO Origin
$__configuredBaseUrl = trim((string) $__cfg('BASE_URL', ''));
define('BASE_URL', $__configuredBaseUrl !== '' ? rtrim($__configuredBaseUrl, '/') . '/' : sonakshi_detect_base_url());
define('ADMIN_URL', BASE_URL . 'admin/');
define('ASSETS_URL', BASE_URL . 'assets/');
define('SITE_CANONICAL_ORIGIN', rtrim((string) $__cfg('SITE_CANONICAL_ORIGIN', 'https://sonakshi-industries.com'), '/'));

// Company Identity & Contact Metadata (Single Source of Truth for Website + JSON-LD)
define('APP_NAME', 'Sonakshi Industries');
define('APP_PORTAL_NAME', 'Engineering Drawing Portal');
define('APP_VERSION', '2.1.0');
define('COMPANY_TAGLINE', 'Engineering • Manufacturing Services • Exports');
define('COMPANY_SUBTAG', 'End-to-End Engineering Solutions with Global Manufacturing Support');
define('COMPANY_EST_YEAR', '2018');
define('COMPANY_PROPRIETOR', 'Mr. V. Patrasan Kumaraswamy');
define('COMPANY_PHONE_DISPLAY', '+91 80722 49650');
define('COMPANY_PHONE_TEL', '+918072249650');
define('COMPANY_WHATSAPP_NUM', '918072249650');
define('COMPANY_EMAIL', 'info@sonakshi-industries.com');
define('COMPANY_EXPORT_SHARE', '~90%');
define('COMPANY_TEAM_SIZE', '14');

define('OFFICE_COIMBATORE', [
    'label'      => 'Registered Office (Coimbatore)',
    'street'     => '2/465, PCN Complex, Malumichampatti',
    'city'       => 'Coimbatore',
    'region'     => 'Tamil Nadu',
    'postalCode' => '641050',
    'country'    => 'IN',
    'full'       => '2/465, PCN Complex, Malumichampatti, Coimbatore – 641050, Tamil Nadu, India',
]);

define('OFFICE_CHENNAI', [
    'label'      => 'Branch Office (Chennai)',
    'street'     => 'No 86A, 9th Cross Street, Kamaraj Nagar, Korattur',
    'city'       => 'Chennai',
    'region'     => 'Tamil Nadu',
    'postalCode' => '600099',
    'country'    => 'IN',
    'full'       => 'No 86A, 9th Cross Street, Kamaraj Nagar, Korattur, Chennai – 600099, Tamil Nadu, India',
]);

// Filesystem paths (portable across XAMPP and Hostinger)
define('_APP_ROOT', realpath(__DIR__ . '/..') ?: (__DIR__ . '/..'));
define('_UPLOAD_DIR', _APP_ROOT . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR);
define('_LOG_DIR', _APP_ROOT . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'logs');

// Upload & locale limits
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2 MB
define('DEFAULT_LANGUAGE', 'en');

// Roles
define('ROLE_ADMIN', 'ADMIN');
define('ROLE_MODERATOR', 'MODERATOR');
define('ROLE_FILE_MANAGER', 'FILE_MANAGER');
define('ROLE_USER', 'USER');
define('ROLE_DESIGNER', 'DESIGNER');
define('ROLE_REVIEWER', 'REVIEWER');

define('ASSIGNABLE_ROLES', [
    ROLE_USER,
    ROLE_DESIGNER,
    ROLE_REVIEWER,
    ROLE_ADMIN,
]);

// Actions
define('ACTION_NEW', 'NEW');
define('ACTION_ADD', 'ADD');
define('ACTION_EDIT', 'EDIT');
define('ACTION_REVIEW', 'REVIEW');
define('ACTION_REOPEN', 'REOPEN');
define('ACTION_DEL', 'DELETE');
define('ACTION_CONFIRM_DEL', 'CONFIRM_DELETE');

// Engineering Drawing Classification Lookups
define('COMPANY_NAMES', [
    'Q' => 'Qad Net',
]);

define('DWG_SHEET_SIZE', [
    'A' => 'A1',
    'B' => 'A2',
    'C' => 'A3',
    'D' => 'A4',
]);

define('PRODUCT_SOURCE', [
    'M' => 'Manufactured',
    'B' => 'Bought Out',
]);

define('PRODUCT_CATEGORY', [
    '1' => 'Sheet Metal',
    '2' => 'Aluminium',
    '3' => 'Misc',
]);

define('PRODUCT_GROUP', [
    '01' => 'Square Diffuser',
    '02' => 'OBD',
    '03' => 'FAL',
    '04' => 'FAI',
    '05' => 'Airline',
    '06' => 'Linear Diffusers',
    '07' => 'Spot Diffuser',
    '08' => 'VAV',
    '09' => 'VCD',
    '10' => 'Jet Diffuser',
    '11' => 'GTD',
    '12' => 'OTHERS',
    '13' => 'GENERAL',
    '14' => 'Acoustic Louver',
]);

define('DWG_TYPE', [
    '1' => 'Assly',
    '2' => 'Sub Assly',
    '3' => 'Component',
]);

// Drawing workflow statuses
define('DWG_STATUS_STARTED', 'STARTED');
define('DWG_STATUS_SUBMITTED', 'SUBMITTED');
define('DWG_STATUS_PENDING', 'PENDING APPROVAL');
define('DWG_STATUS_CHANGE_REQUESTED', 'CHANGE REQUESTED');
define('DWG_STATUS_APPROVED', 'APPROVED');
define('DWG_STATUS_OBSOLETE', 'OBSOLETE');

define('_ALL_STATUS', [
    1 => DWG_STATUS_STARTED,
    2 => DWG_STATUS_SUBMITTED,
    3 => DWG_STATUS_PENDING,
    4 => DWG_STATUS_CHANGE_REQUESTED,
    5 => DWG_STATUS_APPROVED,
    6 => DWG_STATUS_OBSOLETE,
]);

define('_SUBMIT_FOR_REVIEW', 'Submit for review');

define('_REVIEWER_STATUS', [
    0 => DWG_STATUS_SUBMITTED,
    1 => DWG_STATUS_CHANGE_REQUESTED,
    2 => DWG_STATUS_APPROVED,
]);

// Semantic badge classes matching tokens.css / components.css
$status_class = [
    DWG_STATUS_STARTED          => 'badge--started',
    DWG_STATUS_SUBMITTED        => 'badge--submitted',
    DWG_STATUS_PENDING          => 'badge--submitted',
    DWG_STATUS_CHANGE_REQUESTED => 'badge--change',
    DWG_STATUS_APPROVED         => 'badge--approved',
    DWG_STATUS_OBSOLETE         => 'badge--obsolete',
];

// Mail settings (all contact enquiries reach info@sonakshi-industries.com with BCC to sureshforuin@gmail.com)
define('MAIL_ENABLED', (bool) $__cfg('MAIL_ENABLED', true));
define('MAIL_FROM', (string) $__cfg('MAIL_FROM', 'info@sonakshi-industries.com'));
define('MAIL_ADMIN_TO', (string) $__cfg('MAIL_ADMIN_TO', 'info@sonakshi-industries.com'));
define('MAIL_BCC', (string) $__cfg('MAIL_BCC', 'sureshforuin@gmail.com'));

$email_header = 'From: Sonakshi Industries <' . MAIL_FROM . ">\r\n" .
    'Reply-To: ' . MAIL_FROM . "\r\n" .
    (MAIL_BCC !== '' ? 'Bcc: ' . MAIL_BCC . "\r\n" : '') .
    'MIME-Version: 1.0' . "\r\n" .
    'Content-Type: text/plain; charset=UTF-8' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();

define('_EMAIL_HEADER', $email_header);
