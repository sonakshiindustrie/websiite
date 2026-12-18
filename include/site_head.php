<?php
/**
 * Shared SEO-optimized <head> partial for all public Sonakshi Industries pages.
 * Renders canonical URL, Open Graph, Twitter Cards, and JSON-LD structured data.
 */

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

$seoTitle       = $seoTitle ?? (APP_NAME . ' — ' . COMPANY_TAGLINE);
$seoDescription = $seoDescription ?? 'Sonakshi Industries provides end-to-end 2D & 3D engineering design, sheet metal & press components, CNC machining, HVAC air distribution parts, and export-focused contract manufacturing from Coimbatore & Chennai, India.';
$seoKeywords    = $seoKeywords ?? 'Sonakshi Industries, engineering services India, 2D 3D CAD design, sheet metal press components, CNC machining Coimbatore, HVAC air distribution components, contract manufacturing export India';
$seoPath        = $seoPath ?? '';
$seoImage       = $seoImage ?? (SITE_CANONICAL_ORIGIN . '/assets/images/hero-manufacturing.jpg');
$seoCanonical   = canonical_url($seoPath);
$breadcrumbs    = $breadcrumbs ?? [];
$extraSchemas   = $extraSchemas ?? [];

$orgSchema = [
    '@type'        => 'Organization',
    '@id'          => SITE_CANONICAL_ORIGIN . '/#organization',
    'name'         => APP_NAME,
    'url'          => SITE_CANONICAL_ORIGIN . '/',
    'logo'         => SITE_CANONICAL_ORIGIN . '/assets/images/logo.png',
    'image'        => SITE_CANONICAL_ORIGIN . '/assets/images/hero-manufacturing.jpg',
    'foundingDate' => COMPANY_EST_YEAR,
    'founder'      => [
        '@type' => 'Person',
        'name'  => COMPANY_PROPRIETOR,
    ],
    'email'        => COMPANY_EMAIL,
    'telephone'    => COMPANY_PHONE_TEL,
    'description'  => 'End-to-end engineering design (2D & 3D), sheet metal & press components, CNC machining, HVAC air distribution accessories, and export-focused contract manufacturing.',
    'areaServed'   => 'Worldwide',
];

$coimbatoreOfficeSchema = [
    '@type'      => 'LocalBusiness',
    '@id'        => SITE_CANONICAL_ORIGIN . '/#coimbatore-office',
    'name'       => APP_NAME . ' — Registered Office (Coimbatore)',
    'parentOrganization' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization'],
    'url'        => SITE_CANONICAL_ORIGIN . '/',
    'image'      => SITE_CANONICAL_ORIGIN . '/assets/images/hero-manufacturing.jpg',
    'telephone'  => COMPANY_PHONE_TEL,
    'email'      => COMPANY_EMAIL,
    'address'    => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => OFFICE_COIMBATORE['street'],
        'addressLocality' => OFFICE_COIMBATORE['city'],
        'addressRegion'   => OFFICE_COIMBATORE['region'],
        'postalCode'      => OFFICE_COIMBATORE['postalCode'],
        'addressCountry'  => OFFICE_COIMBATORE['country'],
    ],
];

$chennaiOfficeSchema = [
    '@type'      => 'LocalBusiness',
    '@id'        => SITE_CANONICAL_ORIGIN . '/#chennai-branch',
    'name'       => APP_NAME . ' — Branch Office (Chennai)',
    'parentOrganization' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization'],
    'url'        => SITE_CANONICAL_ORIGIN . '/',
    'image'      => SITE_CANONICAL_ORIGIN . '/assets/images/hero-manufacturing.jpg',
    'telephone'  => COMPANY_PHONE_TEL,
    'email'      => COMPANY_EMAIL,
    'address'    => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => OFFICE_CHENNAI['street'],
        'addressLocality' => OFFICE_CHENNAI['city'],
        'addressRegion'   => OFFICE_CHENNAI['region'],
        'postalCode'      => OFFICE_CHENNAI['postalCode'],
        'addressCountry'  => OFFICE_CHENNAI['country'],
    ],
];

$websiteSchema = [
    '@type'     => 'WebSite',
    '@id'       => SITE_CANONICAL_ORIGIN . '/#website',
    'url'       => SITE_CANONICAL_ORIGIN . '/',
    'name'      => APP_NAME,
    'publisher' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization'],
];

$graph = [$orgSchema, $coimbatoreOfficeSchema, $chennaiOfficeSchema, $websiteSchema];

if (!empty($breadcrumbs)) {
    $crumbItems = [];
    foreach ($breadcrumbs as $pos => $crumb) {
        $crumbItems[] = [
            '@type'    => 'ListItem',
            'position' => $pos + 1,
            'name'     => $crumb['title'],
            'item'     => $crumb['canonical'] ?? canonical_url($crumb['path'] ?? ''),
        ];
    }
    $graph[] = [
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $crumbItems,
    ];
}

foreach ($extraSchemas as $schemaNode) {
    $graph[] = $schemaNode;
}

$jsonLd = json_encode(
    ['@context' => 'https://schema.org', '@graph' => $graph],
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($seoTitle) ?></title>
  <meta name="description" content="<?= e($seoDescription) ?>">
  <meta name="keywords" content="<?= e($seoKeywords) ?>">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
  <meta name="author" content="<?= e(APP_NAME) ?>">
  <meta name="theme-color" content="#0052CC">
  <link rel="canonical" href="<?= e($seoCanonical) ?>">

  <!-- Favicon Suite (Sonakshi S Emblem) -->
  <link rel="icon" href="<?= e(BASE_URL) ?>favicon.ico" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset_url('images/favicon-32x32.png')) ?>">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= e(asset_url('images/favicon-192x192.png')) ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset_url('images/apple-touch-icon.png')) ?>">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_IN">
  <meta property="og:site_name" content="<?= e(APP_NAME) ?>">
  <meta property="og:title" content="<?= e($seoTitle) ?>">
  <meta property="og:description" content="<?= e($seoDescription) ?>">
  <meta property="og:url" content="<?= e($seoCanonical) ?>">
  <meta property="og:image" content="<?= e($seoImage) ?>">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($seoTitle) ?>">
  <meta name="twitter:description" content="<?= e($seoDescription) ?>">
  <meta name="twitter:image" content="<?= e($seoImage) ?>">

  <!-- No-flash Light/Dark Theme Init -->
  <script>
    (function(){try{var t=localStorage.getItem('sonakshi-theme');if(t==='dark'||(!t&&window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();
  </script>

  <!-- Fonts & Modular Design System -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Fira+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('css/tokens.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('css/base.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('css/components.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('css/motion.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('css/site.css')) ?>">

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json"><?= $jsonLd ?></script>
</head>
<body>
  <a href="#mainContent" class="skip-link">Skip to main content</a>
