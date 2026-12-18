<?php
require_once __DIR__ . '/common/constants.php';
require_once __DIR__ . '/include/security.php';
require_once __DIR__ . '/include/apputils.php';

boot_session();

$activeNav = 'home';
$seoPath = '';
$seoTitle = 'Sonakshi Industries — Engineering, Manufacturing Services & Exports | India';
$seoDescription = 'Established in 2018, Sonakshi Industries delivers end-to-end 2D & 3D engineering design, sheet metal & press components, CNC machining, HVAC air distribution parts, and export-focused contract manufacturing (~90% global supply).';
$seoKeywords = 'Sonakshi Industries, engineering services India, contract manufacturing Coimbatore, sheet metal press components, CNC machining India, HVAC air distribution components, 2D 3D CAD design, export manufacturing partner';
$breadcrumbs = [
    ['title' => 'Home', 'path' => ''],
];

require __DIR__ . '/include/site_head.php';
require __DIR__ . '/include/site_header.php';
?>

<!-- Hero Section -->
<section class="hero">
  <div class="site-container hero__grid">
    <div>
      <span class="eyebrow">
        <?= icon_svg('compass', 'icon icon--sm') ?>
        <span><?= e(COMPANY_TAGLINE) ?></span>
      </span>
      <h1 class="hero__title">
        End-to-End <span class="hero__title-accent">Engineering Solutions</span> with Global Manufacturing Support
      </h1>
      <p class="hero__lead">
        Sonakshi Industries combines 2D &amp; 3D engineering design, sheet metal &amp; press tooling, CNC machining, and an asset-light supplier network across India to deliver export-quality components for HVAC and industrial OEMs worldwide.
      </p>
      <div class="hero__actions">
        <a href="<?= e(site_url('contact')) ?>" class="btn btn--primary btn--lg">
          <?= icon_svg('send', 'icon icon--sm') ?>
          <span>Request a Quote (RFQ)</span>
        </a>
        <a href="<?= e(site_url('services')) ?>" class="btn btn--secondary btn--lg">
          <span>Explore Our Services</span>
          <?= icon_svg('arrow-right', 'icon icon--sm') ?>
        </a>
      </div>
    </div>

    <div class="hero__media">
      <img
        src="<?= e(ASSETS_URL) ?>images/hero-manufacturing.jpg"
        alt="Precision CNC machined stainless steel, aluminum, and sheet metal engineering components manufactured by Sonakshi Industries"
        width="1440"
        height="810"
        fetchpriority="high"
      >
      <div class="hero__media-caption">
        <span>Export-Focused &middot; Contract Manufacturing &middot; HVAC Specialization</span>
        <span class="mono-id text-xs">EST. <?= e(COMPANY_EST_YEAR) ?></span>
      </div>
    </div>
  </div>
</section>

<!-- Proof Metrics Strip -->
<section class="metrics-strip" aria-label="Company highlights">
  <div class="site-container metrics-strip__grid">
    <div class="metric-item">
      <span class="metric-item__value"><?= e(COMPANY_EST_YEAR) ?></span>
      <span class="metric-item__label">Year Established</span>
    </div>
    <div class="metric-item">
      <span class="metric-item__value"><?= e(COMPANY_EXPORT_SHARE) ?></span>
      <span class="metric-item__label">International Export Share</span>
    </div>
    <div class="metric-item">
      <span class="metric-item__value">20+ Yrs</span>
      <span class="metric-item__label">Leadership Industry Experience</span>
    </div>
    <div class="metric-item">
      <span class="metric-item__value">3 Hubs</span>
      <span class="metric-item__label">Tamil Nadu, Mumbai &amp; Delhi Network</span>
    </div>
  </div>
</section>

<!-- Core Business Verticals -->
<section class="site-section">
  <div class="site-container">
    <div class="section-header section-header--split">
      <div>
        <span class="eyebrow">Core Business Verticals</span>
        <h2 class="section-title">Six Specialized Engineering &amp; Supply Pillars</h2>
        <p class="section-lead">From early-stage quotation and 2D/3D CAD design through tooling coordination, bulk production, and international delivery.</p>
      </div>
      <a href="<?= e(site_url('services')) ?>" class="btn btn--secondary">
        <span>View All Services</span>
        <?= icon_svg('arrow-right', 'icon icon--sm') ?>
      </a>
    </div>

    <div class="grid-3">
      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('compass', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">Engineering Services</h3>
        <p class="feature-card__desc">Quotation preparation, accurate Quantity Take-Off (QTO), 2D &amp; 3D CAD design services, and manufacturing feasibility &amp; cost optimization.</p>
        <a href="<?= e(site_url('services')) ?>#engineering-services" class="text-sm" style="margin-top:auto;font-weight:600;">Learn more &rarr;</a>
      </article>

      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('layers', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">Product Development &amp; Manufacturing</h3>
        <p class="feature-card__desc">Sheet metal &amp; press components, CNC &amp; conventional machined parts, perforated sheet bulk production, and press tool coordination.</p>
        <a href="<?= e(site_url('services')) ?>#product-development" class="text-sm" style="margin-top:auto;font-weight:600;">Learn more &rarr;</a>
      </article>

      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('wind', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">HVAC Industry Focus</h3>
        <p class="feature-card__desc">Specialized accessories and precision components for air distribution systems — diffusers, dampers, louvers, and sheet metal assemblies.</p>
        <a href="<?= e(site_url('hvac')) ?>" class="text-sm" style="margin-top:auto;font-weight:600;">Explore HVAC catalog &rarr;</a>
      </article>

      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('factory', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">Contract Manufacturing</h3>
        <p class="feature-card__desc">Export-oriented, scalable production executed through our audited multi-region supplier ecosystem with strict schedule adherence.</p>
        <a href="<?= e(site_url('services')) ?>#contract-manufacturing" class="text-sm" style="margin-top:auto;font-weight:600;">Learn more &rarr;</a>
      </article>

      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('trending-up', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">Manufacturing Consultancy</h3>
        <p class="feature-card__desc">Process optimization, component cost reduction, manufacturing setup advisory, and reliable vendor development across India.</p>
        <a href="<?= e(site_url('services')) ?>#manufacturing-consultancy" class="text-sm" style="margin-top:auto;font-weight:600;">Learn more &rarr;</a>
      </article>

      <article class="feature-card">
        <span class="feature-card__icon"><?= icon_svg('package', 'icon icon--lg') ?></span>
        <h3 class="feature-card__title">Industrial Trading</h3>
        <p class="feature-card__desc">Dependable sourcing and supply of industrial hardware and manufacturing consumables consolidated with your component shipments.</p>
        <a href="<?= e(site_url('services')) ?>#trading" class="text-sm" style="margin-top:auto;font-weight:600;">Learn more &rarr;</a>
      </article>
    </div>
  </div>
</section>

<!-- Engineering Design & Press Tooling Spotlight -->
<section class="site-section site-section--subtle">
  <div class="site-container media-split">
    <div class="media-frame">
      <img
        src="<?= e(ASSETS_URL) ?>images/cad-tooling.jpg"
        alt="2D and 3D engineering CAD blueprints alongside precision press-tool dies and digital vernier calipers"
        width="1080"
        height="810"
        loading="lazy"
      >
    </div>
    <div>
      <span class="eyebrow">Design-to-Manufacture</span>
      <h2 class="section-title">Precision Engineering from Blueprint to Bulk Dispatch</h2>
      <p class="section-lead">
        Led by Proprietor <strong><?= e(COMPANY_PROPRIETOR) ?></strong> with nearly two decades of hands-on experience in product design, press tooling, and production management, we bridge engineering intent with real-world shop-floor manufacturability.
      </p>
      <div class="precision-quote mt-4">
        We undertake all types of Design (2D &amp; 3D) and Manufacturing of Engineering Components including Machining and Press Components.
      </div>
      <ul class="check-list mt-4">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Complete product lifecycle support from QTO &amp; feasibility to export packaging</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>~90% international market compliance with global quality &amp; delivery standards</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Structured drawing revision control and documented quality inspection</span></li>
      </ul>
      <div class="mt-6">
        <a href="<?= e(site_url('about')) ?>" class="btn btn--primary">About Sonakshi Industries</a>
      </div>
    </div>
  </div>
</section>

<!-- Asset-Light Network & Quality Commitment -->
<section class="site-section">
  <div class="site-container media-split">
    <div>
      <span class="eyebrow">Infrastructure &amp; Quality</span>
      <h2 class="section-title">Asset-Light Scalability Backed by Modern Machinery</h2>
      <p class="section-lead">
        Our approved supplier base across <strong>Tamil Nadu, Mumbai, and Delhi</strong> gives international and domestic customers direct access to state-of-the-art capacity without capital bottlenecks.
      </p>
      <ul class="check-list mt-4">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Laser cutting machines &amp; high-volume sheet metal bending and forming</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>CNC machining, CNC turning centers, and VMC precision milling</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Fabrication, sub-assemblies, and certified heat treatment &amp; hardening</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Systematic supplier evaluation, process control, and critical-stage inspection</span></li>
      </ul>
      <div class="mt-6 flex gap-3" style="flex-wrap:wrap;">
        <a href="<?= e(site_url('capabilities')) ?>" class="btn btn--secondary">Explore Capabilities &amp; Quality</a>
        <a href="<?= e(site_url('hvac')) ?>" class="btn btn--ghost">View HVAC Components &rarr;</a>
      </div>
    </div>
    <div class="media-frame">
      <img
        src="<?= e(ASSETS_URL) ?>images/quality-inspection.jpg"
        alt="Quality control inspection of CNC machined stainless steel shafts and sheet metal assemblies with digital micrometer"
        width="1080"
        height="810"
        loading="lazy"
      >
    </div>
  </div>
</section>

<!-- CTA Band -->
<section class="site-section" style="padding-top:12px;">
  <div class="site-container">
    <div class="cta-band">
      <div>
        <h2 class="cta-band__title">Have Drawings or a Manufacturing Requirement?</h2>
        <p class="cta-band__lead">Share your 2D/3D drawings, BOQ, or component specifications for a fast quotation, manufacturability review, and export delivery timeline.</p>
      </div>
      <div class="cta-band__actions">
        <a href="<?= e(site_url('contact')) ?>" class="btn btn--white btn--lg">
          <?= icon_svg('send', 'icon icon--sm') ?>
          <span>Request a Quote</span>
        </a>
        <a href="tel:<?= e(COMPANY_PHONE_TEL) ?>" class="btn btn--outline-white btn--lg">
          <?= icon_svg('phone', 'icon icon--sm') ?>
          <span><?= e(COMPANY_PHONE_DISPLAY) ?></span>
        </a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/include/site_footer.php'; ?>
