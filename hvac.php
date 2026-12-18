<?php
require_once __DIR__ . '/common/constants.php';
require_once __DIR__ . '/include/security.php';
require_once __DIR__ . '/include/apputils.php';

boot_session();

$activeNav = 'hvac';
$seoPath = 'hvac';
$seoTitle = 'HVAC Air Distribution Components & Accessories Manufacturer | Sonakshi Industries';
$seoDescription = 'Export-focused manufacturing of HVAC air distribution components and accessories: Square & Linear Diffusers, Jet & Spot Diffusers, OBD, VCD, VAV, FAL/FAI, Acoustic Louvers, and Perforated Sheet Metal.';
$seoKeywords = 'HVAC components manufacturer India, air distribution accessories, square diffuser components, linear diffuser manufacturer, OBD damper, VCD volume control damper, acoustic louver sheet metal, perforated sheet HVAC';
$seoImage = SITE_CANONICAL_ORIGIN . '/assets/images/banner-hvac.jpg';
$breadcrumbs = [
    ['title' => 'Home', 'path' => ''],
    ['title' => 'HVAC Components', 'path' => 'hvac'],
];

$hvacGroups = [
    ['code' => '01', 'name' => 'Square Diffuser Components', 'desc' => 'Precision stamped and formed ceiling square diffuser cores, frames, and mounting accessories in aluminium and sheet metal.'],
    ['code' => '06', 'name' => 'Linear Diffuser Profiles & Parts', 'desc' => 'Slot and linear bar diffuser components engineered for architectural airflow consistency and clean finish.'],
    ['code' => '07 / 10', 'name' => 'Spot & Jet Diffuser Assemblies', 'desc' => 'High-throw directional jet and spot diffuser sub-assemblies machined and formed to exact aerodynamic tolerances.'],
    ['code' => '02', 'name' => 'Opposed Blade Dampers (OBD)', 'desc' => 'Precision-punched damper blades, linkages, and frames for smooth air-volume balancing behind grilles and diffusers.'],
    ['code' => '09 / 08', 'name' => 'VCD & VAV Components', 'desc' => 'Volume Control Damper (VCD) and Variable Air Volume (VAV) sheet metal housings, blades, shafts, and linkage hardware.'],
    ['code' => '03 / 04', 'name' => 'FAL & FAI Louver Components', 'desc' => 'Fresh Air Louver (FAL) and Fresh Air Intake (FAI) structural blades, bird-screen frames, and weatherproof profiles.'],
    ['code' => '14', 'name' => 'Acoustic Louver Assemblies', 'desc' => 'Precision-perforated and formed acoustic louver blades designed for noise attenuation in commercial HVAC plants.'],
    ['code' => '05 / 11', 'name' => 'Airline, GTD & Perforated Sheets', 'desc' => 'Bulk perforated sheet metal production, grille transfer assemblies, and custom press components for air distribution OEMs.'],
];

$extraSchemas = [[
    '@type'           => 'ItemList',
    'name'            => 'HVAC Air Distribution Components & Accessories',
    'itemListElement' => array_map(static function (array $item, int $idx): array {
        return [
            '@type'    => 'ListItem',
            'position' => $idx + 1,
            'name'     => $item['name'],
        ];
    }, $hvacGroups, array_keys($hvacGroups)),
]];

require __DIR__ . '/include/site_head.php';
require __DIR__ . '/include/site_header.php';
?>

<section class="page-banner page-banner--media">
  <img
    class="page-banner__bg"
    src="<?= e(ASSETS_URL) ?>images/banner-hvac.jpg"
    alt="Brushed aluminum linear slot diffusers, galvanized damper louvers, and perforated sheet metal HVAC panels"
    width="1600"
    height="900"
    fetchpriority="high"
  >
  <div class="page-banner__scrim" aria-hidden="true"></div>
  <div class="site-container page-banner__content">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumbs">
        <li><a href="<?= e(site_url('')) ?>">Home</a></li>
        <li aria-hidden="true"><?= icon_svg('chevron-right', 'icon icon--sm') ?></li>
        <li><span class="breadcrumbs__current">HVAC Components</span></li>
      </ol>
    </nav>
    <h1 class="page-banner__title">HVAC Air Distribution Components &amp; Accessories</h1>
    <p class="page-banner__lead">
      Dedicated design, press-tooling, and export-scale manufacturing of sheet metal, aluminium, and machined accessories for global HVAC air distribution OEMs.
    </p>
  </div>
</section>

<!-- HVAC Hero Split -->
<section class="site-section">
  <div class="site-container media-split">
    <div>
      <span class="eyebrow">HVAC Specialization</span>
      <h2 class="section-title">Precision Parts Built for Air Distribution Systems</h2>
      <p class="section-lead">
        Sonakshi Industries partners with international HVAC brands to engineer and supply repeatable, export-ready air distribution parts — from individual press-formed blades and perforated faces to complete sub-assemblies.
      </p>
      <ul class="check-list mt-4">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span><strong>Materials:</strong> Sheet Metal (GI / CRCA / SS), Aluminium, and bought-out linkage hardware</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span><strong>Delivery Forms:</strong> Complete Assemblies, Sub-Assemblies, and Individual Components</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span><strong>Engineering Support:</strong> 2D/3D CAD detailing, Quantity Take-Off (QTO), and press tool coordination</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span><strong>High-Volume Ready:</strong> Dedicated perforated sheet bulk production &amp; progressive press capacity</span></li>
      </ul>
      <div class="mt-6">
        <a href="<?= e(site_url('contact')) ?>?service=HVAC+Air+Distribution+Components" class="btn btn--primary">Request HVAC Component Quote</a>
      </div>
    </div>
    <div class="media-frame">
      <img
        src="<?= e(ASSETS_URL) ?>images/hvac-components.jpg"
        alt="Precision-fabricated aluminum and galvanized steel HVAC square diffuser, linear slot blades, volume control damper louvers, and perforated sheet panel"
        width="1080"
        height="810"
      >
    </div>
  </div>
</section>

<!-- HVAC Component Portfolio -->
<section class="site-section site-section--subtle">
  <div class="site-container">
    <div class="section-header">
      <span class="eyebrow">Product Groups</span>
      <h2 class="section-title">Air Distribution Component Range</h2>
      <p class="section-lead">Manufactured strictly to customer drawings and international export specifications.</p>
    </div>

    <div class="grid-2">
      <?php foreach ($hvacGroups as $item): ?>
        <article class="feature-card">
          <div class="flex items-center justify-between gap-2">
            <h3 class="feature-card__title"><?= e($item['name']) ?></h3>
            <span class="badge badge--started">GRP <?= e($item['code']) ?></span>
          </div>
          <p class="feature-card__desc"><?= e($item['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/include/site_footer.php'; ?>
