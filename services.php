<?php
require_once __DIR__ . '/common/constants.php';
require_once __DIR__ . '/include/security.php';
require_once __DIR__ . '/include/apputils.php';

boot_session();

$activeNav = 'services';
$seoPath = 'services';
$seoTitle = 'Engineering & Manufacturing Services — 2D/3D CAD, Sheet Metal, CNC & Exports | Sonakshi Industries';
$seoDescription = 'Explore Sonakshi Industries’ 6 core verticals: 2D & 3D engineering design, QTO, sheet metal & press components, CNC machining, HVAC accessories, contract manufacturing, consultancy, and industrial trading.';
$seoKeywords = '2D 3D CAD design services, quantity take-off QTO, sheet metal press components, CNC machining India, press tool development, contract manufacturing exports, manufacturing consultancy';
$seoImage = SITE_CANONICAL_ORIGIN . '/assets/images/banner-services.jpg';
$breadcrumbs = [
    ['title' => 'Home', 'path' => ''],
    ['title' => 'Services', 'path' => 'services'],
];

$faqs = [
    [
        'q' => 'What types of engineering components does Sonakshi Industries design and manufacture?',
        'a' => 'We undertake all types of 2D & 3D engineering design and manufacturing of sheet metal components, press components, CNC & conventional machined parts, perforated sheet bulk orders, and HVAC air distribution accessories.',
    ],
    [
        'q' => 'Do you support international export orders?',
        'a' => 'Yes. Approximately 90% of our total supply is exported to international markets, backed by systematic supplier evaluation, critical-stage inspection, and export-ready dispatch coordination.',
    ],
    [
        'q' => 'Can you assist before production begins with QTO and cost optimization?',
        'a' => 'Yes. Our Engineering Services vertical handles quotation preparation, Quantity Take-Off (QTO), 2D/3D CAD modeling, manufacturing feasibility reviews, and component cost optimization before tooling or bulk manufacturing begins.',
    ],
    [
        'q' => 'How does your asset-light contract manufacturing model benefit OEM buyers?',
        'a' => 'Our audited supplier network across Tamil Nadu, Mumbai, and Delhi gives customers flexible access to laser cutting, CNC/VMC machining, sheet metal forming, fabrication, and certified heat treatment under one accountable engineering partner.',
    ],
];

$faqSchema = [
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(static function (array $item): array {
        return [
            '@type'          => 'Question',
            'name'           => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $item['a'],
            ],
        ];
    }, $faqs),
];

$serviceListSchema = [
    '@type'           => 'ItemList',
    'name'            => 'Sonakshi Industries Core Business Verticals',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'item' => ['@type' => 'Service', 'name' => 'Engineering Services (2D/3D CAD, QTO & Quotation)', 'provider' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization']]],
        ['@type' => 'ListItem', 'position' => 2, 'item' => ['@type' => 'Service', 'name' => 'Product Development & Manufacturing Support (Sheet Metal, Press & CNC)', 'provider' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization']]],
        ['@type' => 'ListItem', 'position' => 3, 'item' => ['@type' => 'Service', 'name' => 'HVAC Air Distribution Components & Accessories', 'provider' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization']]],
        ['@type' => 'ListItem', 'position' => 4, 'item' => ['@type' => 'Service', 'name' => 'Export-Oriented Contract Manufacturing', 'provider' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization']]],
        ['@type' => 'ListItem', 'position' => 5, 'item' => ['@type' => 'Service', 'name' => 'Manufacturing Consultancy & Vendor Development', 'provider' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization']]],
        ['@type' => 'ListItem', 'position' => 6, 'item' => ['@type' => 'Service', 'name' => 'Industrial Hardware & Consumables Trading', 'provider' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization']]],
    ],
];

$extraSchemas = [$serviceListSchema, $faqSchema];

require __DIR__ . '/include/site_head.php';
require __DIR__ . '/include/site_header.php';
?>

<section class="page-banner page-banner--media">
  <img
    class="page-banner__bg"
    src="<?= e(ASSETS_URL) ?>images/banner-services.jpg"
    alt="Precision press-tool dies, CNC machined stainless steel parts, and CAD engineering drawings"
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
        <li><span class="breadcrumbs__current">Services</span></li>
      </ol>
    </nav>
    <h1 class="page-banner__title">Engineering &amp; Manufacturing Services</h1>
    <p class="page-banner__lead">
      End-to-end engineering, tooling, machining, sheet metal fabrication, and global contract manufacturing structured around six dedicated verticals.
    </p>
  </div>
</section>

<section class="site-section">
  <div class="site-container grid-2">
    <article class="feature-card" id="engineering-services">
      <span class="feature-card__icon"><?= icon_svg('compass', 'icon icon--lg') ?></span>
      <h2 class="feature-card__title">1. Engineering Services</h2>
      <p class="feature-card__desc">Technical pre-production engineering designed to accelerate quoting accuracy and lower unit manufacturing cost.</p>
      <ul class="check-list">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Quotation preparation &amp; BOM cost estimation</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Quantity Take-Off (QTO) for projects and assemblies</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>2D &amp; 3D CAD design, drafting, and revision control</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Manufacturing feasibility (DFM) and cost optimization</span></li>
      </ul>
    </article>

    <article class="feature-card" id="product-development">
      <span class="feature-card__icon"><?= icon_svg('layers', 'icon icon--lg') ?></span>
      <h2 class="feature-card__title">2. Product Development &amp; Manufacturing Support</h2>
      <p class="feature-card__desc">Precision mechanical parts produced across sheet metal, press tooling, and multi-axis machining processes.</p>
      <ul class="check-list">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Sheet metal &amp; precision press components</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>CNC &amp; conventional machined components</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Perforated sheet bulk production</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Press tool development &amp; tooling coordination</span></li>
      </ul>
    </article>

    <article class="feature-card" id="hvac-focus">
      <span class="feature-card__icon"><?= icon_svg('wind', 'icon icon--lg') ?></span>
      <h2 class="feature-card__title">3. HVAC Industry Focus</h2>
      <p class="feature-card__desc">Specialized supply partner for international and domestic HVAC air-distribution manufacturers.</p>
      <ul class="check-list">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Accessories and components for air distribution systems</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Diffusers, dampers, louvers, and perforated sheet assemblies</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Sheet metal and extruded aluminium component support</span></li>
      </ul>
      <div class="mt-3">
        <a href="<?= e(site_url('hvac')) ?>" class="btn btn--secondary btn--sm">View HVAC Components &rarr;</a>
      </div>
    </article>

    <article class="feature-card" id="contract-manufacturing">
      <span class="feature-card__icon"><?= icon_svg('factory', 'icon icon--lg') ?></span>
      <h2 class="feature-card__title">4. Contract Manufacturing</h2>
      <p class="feature-card__desc">Export-oriented, scalable production managed end-to-end through our vetted multi-region supplier network.</p>
      <ul class="check-list">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>~90% export-focused delivery track record</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Flexible batch scaling across Tamil Nadu, Mumbai &amp; Delhi</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Single-point vendor management, QA &amp; export coordination</span></li>
      </ul>
    </article>

    <article class="feature-card" id="manufacturing-consultancy">
      <span class="feature-card__icon"><?= icon_svg('trending-up', 'icon icon--lg') ?></span>
      <h2 class="feature-card__title">5. Manufacturing Consultancy</h2>
      <p class="feature-card__desc">Practical shop-floor advisory grounded in nearly two decades of production leadership.</p>
      <ul class="check-list">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Process optimization &amp; unit cost reduction</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Manufacturing setup planning &amp; tooling strategy</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Supplier identification, auditing, and vendor development</span></li>
      </ul>
    </article>

    <article class="feature-card" id="trading">
      <span class="feature-card__icon"><?= icon_svg('package', 'icon icon--lg') ?></span>
      <h2 class="feature-card__title">6. Industrial Trading</h2>
      <p class="feature-card__desc">Reliable sourcing of bought-out industrial items to simplify OEM procurement.</p>
      <ul class="check-list">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Industrial hardware &amp; fasteners</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Manufacturing consumables &amp; bought-out accessories</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Consolidated dispatch alongside custom-manufactured parts</span></li>
      </ul>
    </article>
  </div>
</section>

<!-- FAQ Section (paired with FAQPage JSON-LD) -->
<section class="site-section site-section--subtle">
  <div class="site-container" style="max-width:860px;">
    <div class="section-header">
      <span class="eyebrow">Frequently Asked Questions</span>
      <h2 class="section-title">Working with Sonakshi Industries</h2>
    </div>

    <div class="faq-list">
      <?php foreach ($faqs as $idx => $faq): ?>
        <details class="faq-item" <?= $idx === 0 ? 'open' : '' ?>>
          <summary>
            <span><?= e($faq['q']) ?></span>
            <?= icon_svg('chevron-down', 'icon icon--sm') ?>
          </summary>
          <div class="faq-item__body"><?= e($faq['a']) ?></div>
        </details>
      <?php endforeach; ?>
    </div>

    <div class="mt-6 flex gap-3" style="flex-wrap:wrap;">
      <a href="<?= e(site_url('contact')) ?>" class="btn btn--primary btn--lg">Send an RFQ / Enquiry</a>
      <a href="<?= e(site_url('capabilities')) ?>" class="btn btn--secondary btn--lg">Inspect Machinery &amp; Quality</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/include/site_footer.php'; ?>
