<?php
/**
 * Local environment configuration template.
 * Copy to `common/config.local.php` and fill in your environment settings.
 * Never commit `common/config.local.php` to version control.
 */

return [
    'APP_ENV'               => 'production',
    'APP_DEBUG'             => false,

    // Database connection (MySQL / MariaDB)
    'DB_HOST'               => 'localhost',
    'DB_USER'               => 'your_db_user',
    'DB_PASS'               => 'your_db_password',
    'DB_NAME'               => 'u974865674_sonakshi_db',

    // Explicit site root URL in production (e.g. 'https://sonakshi-industries.com/')
    // Leave empty ('') to auto-detect on local XAMPP.
    'BASE_URL'              => '',

    // Canonical public origin used in SEO canonical tags, Open Graph, and JSON-LD
    'SITE_CANONICAL_ORIGIN' => 'https://sonakshi-industries.com',

    // Mail settings (set MAIL_ENABLED => false on local XAMPP without sendmail)
    'MAIL_ENABLED'          => true,
    'MAIL_FROM'             => 'info@sonakshi-industries.com',
    'MAIL_ADMIN_TO'         => 'info@sonakshi-industries.com',
    'MAIL_BCC'              => 'sureshforuin@gmail.com',
];
