<?php
require_once __DIR__ . '/common/constants.php';
require_once __DIR__ . '/include/security.php';
require_once __DIR__ . '/include/apputils.php';

boot_session();

$activeNav = 'about';
$seoPath = 'about';
$seoTitle = 'About Sonakshi Industries — Leadership, Vision & Export Heritage | Coimbatore & Chennai';
$seoDescription = 'Learn about Sonakshi Industries (established 2018), led by Proprietor Mr. V. Patrasan Kumaraswamy with ~20 years of engineering, press tooling, and export manufacturing expertise across Coimbatore and Chennai.';
$seoKeywords = 'About Sonakshi Industries, V. Patrasan Kumaraswamy, engineering company Coimbatore, manufacturing services Chennai, export manufacturing partner India';
$seoImage = SITE_CANONICAL_ORIGIN . '/assets/images/banner-about.jpg';
$breadcrumbs = [
    ['title' => 'Home', 'path' => ''],
    ['title' => 'About Us', 'path' => 'about'],
];

require __DIR__ . '/include/site_head.php';
require __DIR__ . '/include/site_header.php';
?>

<section class="page-banner page-banner--media">
  <img
    class="page-banner__bg"
    src="<?= e(ASSETS_URL) ?>images/banner-about.jpg"
    alt="Sonakshi Industries precision engineering studio and manufacturing operations bay"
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
        <li><span class="breadcrumbs__current">About Us</span></li>
      </ol>
    </nav>
    <h1 class="page-banner__title">About Sonakshi Industries</h1>
    <p class="page-banner__lead">
      A professionally managed engineering and manufacturing services company established in <?= e(COMPANY_EST_YEAR) ?>, delivering ~90% of supplies to international markets with disciplined quality and on-time execution.
    </p>
  </div>
</section>

<!-- Company Overview & Leadership -->
<section class="site-section">
  <div class="site-container grid-2">
    <div>
      <span class="eyebrow">Company Overview</span>
      <h2 class="section-title">Built for Export-Grade Reliability</h2>
      <p class="section-lead">
        Sonakshi Industries is a professionally managed proprietary engineering and manufacturing services company established in <?= e(COMPANY_EST_YEAR) ?>. We provide end-to-end engineering solutions including engineering services, product development, manufacturing support, contract manufacturing, manufacturing consultancy, and exports.
      </p>
      <p class="section-lead mt-3">
        Approximately <strong>90% of our supplies</strong> are exported to international markets, demonstrating consistent compliance with global dimensional quality, material traceability, and delivery standards.
      </p>
    </div>

    <div class="card">
      <div class="card__header">
        <div>
          <span class="eyebrow" style="margin-bottom:8px;">Leadership</span>
          <h2 class="card__title"><?= e(COMPANY_PROPRIETOR) ?></h2>
          <p class="card__subtitle">Proprietor &mdash; ~20 Years of Hands-On Experience</p>
        </div>
      </div>
      <div class="card__body">
        <p class="text-secondary" style="line-height:1.7;">
          With close to two decades of hands-on industry experience across design, production, and manufacturing management, our leadership brings deep domain expertise in:
        </p>
        <ul class="check-list mt-3">
          <li><?= icon_svg('check', 'icon icon--sm') ?><span>2D &amp; 3D product design and manufacturability engineering</span></li>
          <li><?= icon_svg('check', 'icon icon--sm') ?><span>Sheet metal, press components, and press tooling coordination</span></li>
          <li><?= icon_svg('check', 'icon icon--sm') ?><span>Component cost optimization and process engineering</span></li>
          <li><?= icon_svg('check', 'icon icon--sm') ?><span>Multi-region supplier development and quality governance</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Vision & Mission -->
<section class="site-section site-section--subtle">
  <div class="site-container grid-2">
    <article class="feature-card">
      <span class="feature-card__icon"><?= icon_svg('award', 'icon icon--lg') ?></span>
      <h2 class="feature-card__title">Our Vision</h2>
      <p class="feature-card__desc" style="font-size:0.96rem;">
        To be a globally trusted engineering and manufacturing services partner delivering reliable, cost-effective, and scalable solutions.
      </p>
    </article>

    <article class="feature-card">
      <span class="feature-card__icon"><?= icon_svg('shield', 'icon icon--lg') ?></span>
      <h2 class="feature-card__title">Our Mission</h2>
      <ul class="check-list">
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Support customers across the complete product lifecycle</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Deliver export-quality components through robust supplier management</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Build long-term partnerships through technical competence and trust</span></li>
        <li><?= icon_svg('check', 'icon icon--sm') ?><span>Continuously improve processes, cost, and delivery performance</span></li>
      </ul>
    </article>
  </div>
</section>

<!-- Official Company Information Factsheet -->
<section class="site-section">
  <div class="site-container">
    <div class="section-header">
      <span class="eyebrow">Corporate Profile</span>
      <h2 class="section-title">Company Information &amp; Offices</h2>
      <p class="section-lead">Verified corporate registration details and operating locations in Tamil Nadu, India.</p>
    </div>

    <div class="table-wrap">
      <table class="spec-table">
        <tbody>
          <tr>
            <th>Company Name</th>
            <td><strong><?= e(APP_NAME) ?></strong></td>
          </tr>
          <tr>
            <th>Year of Establishment</th>
            <td class="mono-id"><?= e(COMPANY_EST_YEAR) ?></td>
          </tr>
          <tr>
            <th>Nature of Business</th>
            <td>Proprietary &mdash; Engineering Services, Contract Manufacturing &amp; Exports</td>
          </tr>
          <tr>
            <th>Proprietor</th>
            <td><?= e(COMPANY_PROPRIETOR) ?></td>
          </tr>
          <tr>
            <th>Market Focus &amp; Export Share</th>
            <td>Export &amp; Domestic (<span class="mono-id"><?= e(COMPANY_EXPORT_SHARE) ?></span> of total supply exported internationally)</td>
          </tr>
          <tr>
            <th>Team Strength</th>
            <td class="mono-id"><?= e(COMPANY_TEAM_SIZE) ?> Employees</td>
          </tr>
          <tr>
            <th><?= e(OFFICE_COIMBATORE['label']) ?></th>
            <td><?= e(OFFICE_COIMBATORE['full']) ?></td>
          </tr>
          <tr>
            <th><?= e(OFFICE_CHENNAI['label']) ?></th>
            <td><?= e(OFFICE_CHENNAI['full']) ?></td>
          </tr>
          <tr>
            <th>Contact Phone &amp; Email</th>
            <td>
              <a href="tel:<?= e(COMPANY_PHONE_TEL) ?>"><?= e(COMPANY_PHONE_DISPLAY) ?></a> &middot;
              <a href="mailto:<?= e(COMPANY_EMAIL) ?>"><?= e(COMPANY_EMAIL) ?></a>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require __DIR__ . '/include/site_footer.php'; ?>
