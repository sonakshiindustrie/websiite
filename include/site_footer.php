<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}
$__flashes = flash_pull();
?>
</main>

<footer class="site-footer">
  <div class="site-container">
    <div class="site-footer__grid">
      <div>
        <a class="site-brand" href="<?= e(site_url('')) ?>">
          <img class="site-brand__logo" src="<?= e(asset_url('images/logo.jpg')) ?>" alt="<?= e(APP_NAME) ?>" width="133" height="54">
        </a>
        <p class="text-sm text-secondary mt-3" style="line-height:1.65;">
          We undertake all types of Design (2D &amp; 3D) and Manufacturing of Engineering Components including Machining and Press Components.
        </p>
        <div class="flex gap-2 mt-4" style="flex-wrap:wrap;">
          <a href="tel:<?= e(COMPANY_PHONE_TEL) ?>" class="btn btn--secondary btn--sm">
            <?= icon_svg('phone', 'icon icon--sm') ?>
            <span><?= e(COMPANY_PHONE_DISPLAY) ?></span>
          </a>
          <a href="https://wa.me/<?= e(COMPANY_WHATSAPP_NUM) ?>?text=Hello%20Sonakshi%20Industries%2C%20I%20would%20like%20to%20discuss%20an%20engineering%20or%20manufacturing%20requirement." target="_blank" rel="noopener noreferrer" class="btn btn--secondary btn--sm">
            <?= icon_svg('message-circle', 'icon icon--sm') ?>
            <span>WhatsApp</span>
          </a>
        </div>
      </div>

      <div>
        <h2 class="site-footer__heading">Company</h2>
        <ul class="site-footer__links">
          <li><a href="<?= e(site_url('')) ?>">Home</a></li>
          <li><a href="<?= e(site_url('about')) ?>">About &amp; Leadership</a></li>
          <li><a href="<?= e(site_url('services')) ?>">Engineering Services</a></li>
          <li><a href="<?= e(site_url('capabilities')) ?>">Infrastructure &amp; Quality</a></li>
          <li><a href="<?= e(site_url('hvac')) ?>">HVAC Components</a></li>
          <li><a href="<?= e(site_url('contact')) ?>">Contact &amp; RFQ</a></li>
          <li><a href="<?= e(ADMIN_URL) ?>login.php">Staff Drawing Portal</a></li>
        </ul>
      </div>

      <div>
        <h2 class="site-footer__heading"><?= e(OFFICE_COIMBATORE['label']) ?></h2>
        <p class="text-sm text-secondary" style="line-height:1.65;">
          <?= e(OFFICE_COIMBATORE['street']) ?>,<br>
          <?= e(OFFICE_COIMBATORE['city']) ?> &ndash; <?= e(OFFICE_COIMBATORE['postalCode']) ?>,<br>
          <?= e(OFFICE_COIMBATORE['region']) ?>, India
        </p>
        <p class="text-sm mt-3">
          <a href="mailto:<?= e(COMPANY_EMAIL) ?>"><?= e(COMPANY_EMAIL) ?></a>
        </p>
      </div>

      <div>
        <h2 class="site-footer__heading"><?= e(OFFICE_CHENNAI['label']) ?></h2>
        <p class="text-sm text-secondary" style="line-height:1.65;">
          <?= e(OFFICE_CHENNAI['street']) ?>,<br>
          <?= e(OFFICE_CHENNAI['city']) ?> &ndash; <?= e(OFFICE_CHENNAI['postalCode']) ?>,<br>
          <?= e(OFFICE_CHENNAI['region']) ?>, India
        </p>
        <p class="text-xs text-muted mt-3">
          Est. <?= e(COMPANY_EST_YEAR) ?> &middot; Export Share <?= e(COMPANY_EXPORT_SHARE) ?>
        </p>
      </div>
    </div>

    <div class="site-footer__bottom">
      <span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.</span>
      <span><?= e(COMPANY_TAGLINE) ?></span>
    </div>
  </div>
</footer>

<script id="flashMessagesData" type="application/json"><?= json_encode($__flashes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="<?= e(asset_url('js/ui.js')) ?>"></script>
</body>
</html>
