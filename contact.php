<?php
require_once __DIR__ . '/common/constants.php';
require_once __DIR__ . '/include/security.php';
require_once __DIR__ . '/include/class.dbconnection.php';
require_once __DIR__ . '/include/apputils.php';
require_once __DIR__ . '/include/DailyLogger.php';
require_once __DIR__ . '/include/EmailSender.php';

boot_session();

$serviceOptions = [
    'Engineering Services (2D/3D CAD & QTO)',
    'Sheet Metal & Press Components',
    'CNC & Conventional Machining',
    'HVAC Air Distribution Components',
    'Contract Manufacturing / Exports',
    'Manufacturing Consultancy',
    'Industrial Hardware & Trading',
    'General Enquiry',
];

$formValues = [
    'name'    => '',
    'company' => '',
    'email'   => '',
    'phone'   => '',
    'service' => isset($_GET['service']) && in_array((string) $_GET['service'], $serviceOptions, true) ? (string) $_GET['service'] : '',
    'subject' => '',
    'message' => '',
];
$formError = '';
$formSubmitted = (isset($_GET['sent']) && $_GET['sent'] === '1');

if (is_post()) {
    require_csrf(site_url('contact'));

    // Silent honeypot check against automated spam bots
    $honeypot = trim((string) ($_POST['website_url'] ?? ''));
    if ($honeypot !== '') {
        flash_set('success', 'Thank you! Your enquiry has been received.');
        redirect_to(site_url('contact') . '?sent=1');
    }

    foreach ($formValues as $key => $_) {
        $formValues[$key] = trim((string) ($_POST[$key] ?? ''));
    }

    if ($formValues['name'] === '' || mb_strlen($formValues['name']) < 2) {
        $formError = 'Please enter your full name.';
    } elseif (!filter_var($formValues['email'], FILTER_VALIDATE_EMAIL)) {
        $formError = 'Please enter a valid business or personal email address.';
    } elseif ($formValues['service'] === '' || !in_array($formValues['service'], $serviceOptions, true)) {
        $formError = 'Please select a service vertical.';
    } elseif ($formValues['subject'] === '') {
        $formError = 'Please enter a subject for your enquiry.';
    } elseif ($formValues['message'] === '' || mb_strlen($formValues['message']) < 10) {
        $formError = 'Please share brief project details or requirements (at least 10 characters).';
    } else {
        $composedMessage = "Service Vertical: {$formValues['service']}\n"
            . ($formValues['company'] !== '' ? "Company: {$formValues['company']}\n" : '')
            . ($formValues['phone'] !== '' ? "Phone: {$formValues['phone']}\n" : '')
            . "\nMessage:\n{$formValues['message']}";

        // Persist in existing MySQL `contact` table (100% schema compatible)
        try {
            $db = new Database();
            $db->execute(
                'INSERT INTO contact (name, email, subject, message) VALUES (?, ?, ?, ?)',
                'ssss',
                [$formValues['name'], $formValues['email'], $formValues['subject'], $composedMessage]
            );
            $db->close();
        } catch (Throwable $e) {
            (new DailyLogger())->error('Contact DB insert failed: ' . $e->getMessage());
        }

        // Send email strictly to info@sonakshi-industries.com with BCC to sureshforuin@gmail.com
        $safeReplyTo = trim((string) preg_replace('/[\r\n]+/', '', $formValues['email']));
        $headers = 'From: Sonakshi Industries Website <' . MAIL_FROM . ">\r\n"
            . 'Reply-To: ' . $safeReplyTo . "\r\n"
            . (MAIL_BCC !== '' ? 'Bcc: ' . MAIL_BCC . "\r\n" : '')
            . "MIME-Version: 1.0\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . 'X-Mailer: PHP/' . phpversion();

        $emailSubject = '[Website RFQ] ' . $formValues['subject'] . ' — ' . $formValues['name'];
        $emailBody = "New Website Enquiry / RFQ — Sonakshi Industries\n"
            . "=================================================\n"
            . "Name: {$formValues['name']}\n"
            . "Company: " . ($formValues['company'] !== '' ? $formValues['company'] : 'Not specified') . "\n"
            . "Email: {$formValues['email']}\n"
            . "Phone: " . ($formValues['phone'] !== '' ? $formValues['phone'] : 'Not specified') . "\n"
            . "Service Vertical: {$formValues['service']}\n"
            . "Subject: {$formValues['subject']}\n\n"
            . "Project Details:\n{$formValues['message']}\n\n"
            . "Submitted on: " . date('d M Y, h:i A') . " (Server Time)\n";

        $sender = new EmailSender(MAIL_ADMIN_TO, $emailSubject, $emailBody, $headers);
        $sender->send();
        (new DailyLogger())->info('Website RFQ submitted by ' . $formValues['name'] . ' <' . $formValues['email'] . '> [' . $formValues['service'] . ']');

        flash_set('success', 'Thank you! Your enquiry has been sent to our engineering team.');
        redirect_to(site_url('contact') . '?sent=1');
    }
}

$activeNav = 'contact';
$seoPath = 'contact';
$seoTitle = 'Contact Sonakshi Industries — Request a Quote (RFQ) | Coimbatore & Chennai';
$seoDescription = 'Contact Sonakshi Industries for 2D/3D CAD design, sheet metal & press components, CNC machining, HVAC components, or export contract manufacturing quotes. Offices in Coimbatore & Chennai. Call +91 80722 49650.';
$seoKeywords = 'Contact Sonakshi Industries, request engineering quote India, Coimbatore manufacturing enquiry, Korattur Chennai engineering office, info@sonakshi-industries.com';
$seoImage = SITE_CANONICAL_ORIGIN . '/assets/images/banner-contact.jpg';
$breadcrumbs = [
    ['title' => 'Home', 'path' => ''],
    ['title' => 'Contact & RFQ', 'path' => 'contact'],
];
$extraSchemas = [[
    '@type' => 'ContactPage',
    'name'  => 'Contact Sonakshi Industries',
    'url'   => canonical_url('contact'),
]];

require __DIR__ . '/include/site_head.php';
require __DIR__ . '/include/site_header.php';
?>

<section class="page-banner page-banner--media">
  <img
    class="page-banner__bg"
    src="<?= e(ASSETS_URL) ?>images/banner-contact.jpg"
    alt="Sonakshi Industries engineering consultation desk with precision metal sample components and technical blueprints"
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
        <li><span class="breadcrumbs__current">Contact &amp; RFQ</span></li>
      </ol>
    </nav>
    <h1 class="page-banner__title">Contact Us &amp; Request a Quote</h1>
    <p class="page-banner__lead">
      Share your engineering requirements, component specifications, or export supply enquiry. All enquiries are delivered directly to our engineering desk at <strong><?= e(COMPANY_EMAIL) ?></strong>.
    </p>
  </div>
</section>

<section class="site-section">
  <div class="site-container contact-grid">
    <!-- Left Column: RFQ Form -->
    <div class="card">
      <div class="card__header">
        <div>
          <h2 class="card__title">Send an Engineering Enquiry / RFQ</h2>
          <p class="card__subtitle">We typically respond within one business day.</p>
        </div>
      </div>

      <div class="card__body">
        <?php if ($formSubmitted): ?>
          <div class="alert alert--success" role="status">
            <?= icon_svg('check-circle', 'icon') ?>
            <div>
              <strong>Thank you for reaching out!</strong> Your enquiry has been delivered to our team at <?= e(COMPANY_EMAIL) ?>. We will respond shortly.
            </div>
          </div>
        <?php endif; ?>

        <?php if ($formError !== ''): ?>
          <div class="alert alert--error" role="alert">
            <?= icon_svg('alert-circle', 'icon') ?>
            <span><?= e($formError) ?></span>
          </div>
        <?php endif; ?>

        <form action="<?= e(site_url('contact')) ?>" method="POST" class="form-stack" data-validate>
          <?= csrf_field() ?>
          <!-- Spam Honeypot (hidden from human users) -->
          <div class="sr-only" aria-hidden="true">
            <label for="website_url">Website</label>
            <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label" for="name">Full Name <span class="form-label__req">*</span></label>
              <input class="form-input" type="text" id="name" name="name" value="<?= e($formValues['name']) ?>" placeholder="Your name" autocomplete="name" required data-error-msg="Please enter your full name.">
            </div>

            <div class="form-group">
              <label class="form-label" for="company">Company / Organization</label>
              <input class="form-input" type="text" id="company" name="company" value="<?= e($formValues['company']) ?>" placeholder="Company name" autocomplete="organization">
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label" for="email">Email Address <span class="form-label__req">*</span></label>
              <input class="form-input" type="email" id="email" name="email" value="<?= e($formValues['email']) ?>" placeholder="you@company.com" autocomplete="email" required data-error-msg="Please enter a valid email address.">
            </div>

            <div class="form-group">
              <label class="form-label" for="phone">Phone / WhatsApp</label>
              <input class="form-input" type="tel" id="phone" name="phone" value="<?= e($formValues['phone']) ?>" placeholder="+91 ..." autocomplete="tel">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="service">Service Vertical <span class="form-label__req">*</span></label>
            <select class="form-select" id="service" name="service" required data-error-msg="Please select a service vertical.">
              <option value="">Select a service</option>
              <?php foreach ($serviceOptions as $opt): ?>
                <option value="<?= e($opt) ?>" <?= $formValues['service'] === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="subject">Subject <span class="form-label__req">*</span></label>
            <input class="form-input" type="text" id="subject" name="subject" value="<?= e($formValues['subject']) ?>" placeholder="e.g. RFQ for HVAC Square Diffuser Components / CNC Batch" required data-error-msg="Please enter a subject.">
          </div>

          <div class="form-group">
            <label class="form-label" for="message">Project Details &amp; Specifications <span class="form-label__req">*</span></label>
            <textarea class="form-textarea" id="message" name="message" rows="5" placeholder="Describe material, estimated volume, target delivery timeline, or CAD requirements..." minlength="10" required data-error-msg="Please provide brief project details (at least 10 characters)."><?= e($formValues['message']) ?></textarea>
          </div>

          <button type="submit" name="submit_contact" value="1" class="btn btn--primary btn--lg btn--full">
            <?= icon_svg('send', 'icon icon--sm') ?>
            <span>Submit Enquiry</span>
          </button>
        </form>
      </div>
    </div>

    <!-- Right Column: Offices & Direct Channels -->
    <div class="form-stack">
      <article class="office-card">
        <h2 class="card__title">Direct Contact</h2>
        <div class="office-card__row">
          <?= icon_svg('phone', 'icon') ?>
          <div>
            <div class="text-xs text-muted">Phone &amp; WhatsApp</div>
            <a href="tel:<?= e(COMPANY_PHONE_TEL) ?>" style="font-weight:600;"><?= e(COMPANY_PHONE_DISPLAY) ?></a>
          </div>
        </div>
        <div class="office-card__row">
          <?= icon_svg('mail', 'icon') ?>
          <div>
            <div class="text-xs text-muted">Email</div>
            <a href="mailto:<?= e(COMPANY_EMAIL) ?>" style="font-weight:600;"><?= e(COMPANY_EMAIL) ?></a>
          </div>
        </div>
        <div class="flex gap-2 mt-2" style="flex-wrap:wrap;">
          <a href="tel:<?= e(COMPANY_PHONE_TEL) ?>" class="btn btn--secondary btn--sm" style="flex:1;">
            <?= icon_svg('phone', 'icon icon--sm') ?>
            <span>Call Now</span>
          </a>
          <a href="https://wa.me/<?= e(COMPANY_WHATSAPP_NUM) ?>?text=Hello%20Sonakshi%20Industries%2C%20I%20would%20like%20to%20request%20a%20quote." target="_blank" rel="noopener noreferrer" class="btn btn--primary btn--sm" style="flex:1;">
            <?= icon_svg('message-circle', 'icon icon--sm') ?>
            <span>WhatsApp</span>
          </a>
        </div>
      </article>

      <article class="office-card">
        <h2 class="card__title"><?= e(OFFICE_COIMBATORE['label']) ?></h2>
        <div class="office-card__row">
          <?= icon_svg('map-pin', 'icon') ?>
          <span><?= e(OFFICE_COIMBATORE['full']) ?></span>
        </div>
      </article>

      <article class="office-card">
        <h2 class="card__title"><?= e(OFFICE_CHENNAI['label']) ?></h2>
        <div class="office-card__row">
          <?= icon_svg('building', 'icon') ?>
          <span><?= e(OFFICE_CHENNAI['full']) ?></span>
        </div>
      </article>

      <article class="office-card" style="background:var(--color-surface-subtle);">
        <h2 class="card__title">Internal Engineering Team?</h2>
        <p class="text-sm text-secondary">Access drawing number generation, PDF uploads, and approval workflows in the Staff Portal.</p>
        <div>
          <a href="<?= e(ADMIN_URL) ?>login.php" class="btn btn--secondary btn--sm">
            <?= icon_svg('shield', 'icon icon--sm') ?>
            <span>Open Staff Drawing Portal</span>
          </a>
        </div>
      </article>
    </div>
  </div>
</section>

<?php require __DIR__ . '/include/site_footer.php'; ?>
