<?php
require_once __DIR__ . '/common/constants.php';
require_once __DIR__ . '/include/security.php';
require_once __DIR__ . '/include/apputils.php';

boot_session();

$activeNav = 'capabilities';
$seoPath = 'capabilities';
$seoTitle = 'Infrastructure, Supplier Network & Quality Commitment | Sonakshi Industries';
$seoDescription = 'Discover Sonakshi Industries’ asset-light supplier network across Tamil Nadu, Mumbai & Delhi: laser cutting, CNC machining & turning, VMC, sheet metal bending, fabrication, heat treatment, and export quality inspection.';
$seoKeywords = 'laser cutting Tamil Nadu, CNC machining turning centers, VMC machining India, sheet metal bending forming, heat treatment hardening, export quality engineering inspection';
$seoImage = SITE_CANONICAL_ORIGIN . '/assets/images/banner-capabilities.jpg';
$breadcrumbs = [
    ['title' => 'Home', 'path' => ''],
    ['title' => 'Capabilities & Quality', 'path' => 'capabilities'],
];

require __DIR__ . '/include/site_head.php';
require __DIR__ . '/include/site_header.php';
?>

<section class="page-banner page-banner--media">
  <img
    class="page-banner__bg"
    src="<?= e(ASSETS_URL) ?>images/banner-capabilities.jpg"
    alt="Fiber laser sheet metal cutting and CNC VMC machining bay in Sonakshi Industries supplier network"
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
        <li><span class="breadcrumbs__current">Capabilities &amp; Quality</span></li>
      </ol>
    </nav>
    <h1 class="page-banner__title">Infrastructure, Supplier Network &amp; Quality</h1>
    <p class="page-banner__lead">
      An asset-light manufacturing model powered by audited, state-of-the-art production partners across Tamil Nadu, Mumbai, and Delhi.
    </p>
  </div>
</section>

<!-- Supplier Machinery Capabilities -->
<section class="site-section">
  <div class="site-container">
    <div class="section-header">
      <span class="eyebrow">Supplier Capabilities</span>
      <h2 class="section-title">Modern Production Machinery Across Three Industrial Corridors</h2>
      <p class="section-lead">
        Rather than constraining customers to a single workshop’s capacity, our vetted partner network across <strong>Tamil Nadu, Mumbai, and Delhi</strong> matches every part geometry and volume to the right machine center.
      </p>
    </div>

    <div class="grid-3">
      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('cpu', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">Laser Cutting Machines</h3>
        <p class="feature-card__desc">High-accuracy CNC laser profiling for clean edge finish, complex contours, and tight-tolerance sheet metal blanks.</p>
      </article>

      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('wrench', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">CNC Machining &amp; Turning Centers</h3>
        <p class="feature-card__desc">Precision turned shafts, bushings, fittings, and machined mechanical components with repeatable batch tolerances.</p>
      </article>

      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('layers', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">VMC Machines</h3>
        <p class="feature-card__desc">Vertical Machining Centers for multi-face milling, drilling, tapping, and precision die/fixture components.</p>
      </article>

      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('factory', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">Sheet Metal Bending &amp; Forming</h3>
        <p class="feature-card__desc">CNC press brakes, power presses, and progressive tooling for brackets, enclosures, louvers, and perforated sheet production.</p>
      </article>

      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('package', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">Fabrication &amp; Assemblies</h3>
        <p class="feature-card__desc">Complete sub-assembly integration, welding, fastening, finishing, and export-ready kitting to customer drawing specs.</p>
      </article>

      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('shield', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">Heat Treatment &amp; Hardening</h3>
        <p class="feature-card__desc">All types of thermal processing, hardening, and metallurgical treatment executed through certified specialist partners.</p>
      </article>
    </div>
  </div>
</section>

<!-- Quality Commitment -->
<section class="site-section site-section--subtle">
  <div class="site-container media-split">
    <div class="media-frame">
      <img
        src="<?= e(ASSETS_URL) ?>images/quality-inspection.jpg"
        alt="Dimensional inspection of CNC machined and laser-cut engineering components on a CMM table"
        width="1080"
        height="810"
        loading="lazy"
      >
    </div>
    <div>
      <span class="eyebrow">Quality Commitment</span>
      <h2 class="section-title">Export-Quality Control at Every Critical Stage</h2>
      <p class="section-lead">
        Sonakshi Industries is committed to maintaining export-quality standards through systematic supplier evaluation, disciplined process control, and inspection at critical stages — ensuring strict adherence to customer drawings and delivery schedules.
      </p>
      <ul class="check-list mt-4">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span><strong>Drawing &amp; Revision Governance:</strong> Every component is tracked under unique standardized drawing numbers and approved revision histories.</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span><strong>Supplier Qualification:</strong> Partners are audited for machine capability, material traceability, and consistent output.</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span><strong>Critical-Stage Inspection:</strong> Dimensional verification before finishing, sub-assembly, and final export packing.</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span><strong>On-Time Global Delivery:</strong> Coordinated production schedules built to serve ~90% international customer commitments.</span></li>
      </ul>
      <div class="mt-6">
        <a href="<?= e(site_url('contact')) ?>" class="btn btn--primary">Discuss Your Quality &amp; Volume Needs</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/include/site_footer.php'; ?>
