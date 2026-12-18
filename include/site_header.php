<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

$activeNav = $activeNav ?? 'home';
$portalHref = is_logged_in() && (($_SESSION['role'] ?? ROLE_USER) !== ROLE_USER)
    ? ADMIN_URL
    : ADMIN_URL . 'login.php';
$portalLabel = is_logged_in() && (($_SESSION['role'] ?? ROLE_USER) !== ROLE_USER)
    ? 'Drawing Portal'
    : 'Staff Portal';

$navLinks = [
    ['id' => 'home',         'label' => 'Home',         'url' => site_url('')],
    ['id' => 'about',        'label' => 'About',        'url' => site_url('about')],
    ['id' => 'services',     'label' => 'Services',     'url' => site_url('services')],
    ['id' => 'capabilities', 'label' => 'Capabilities', 'url' => site_url('capabilities')],
    ['id' => 'hvac',         'label' => 'HVAC',         'url' => site_url('hvac')],
    ['id' => 'contact',      'label' => 'Contact',      'url' => site_url('contact')],
];
?>
<header class="site-header">
  <div class="site-container site-header__inner">
    <a class="site-brand" href="<?= e(site_url('')) ?>" aria-label="<?= e(APP_NAME) ?> — Home">
      <img class="site-brand__logo" src="<?= e(asset_url('images/logo.jpg')) ?>" alt="<?= e(APP_NAME) ?>" width="133" height="54">
    </a>

    <nav aria-label="Main navigation">
      <ul class="site-nav">
        <?php foreach ($navLinks as $item): ?>
          <li>
            <a
              href="<?= e($item['url']) ?>"
              class="site-nav__link <?= $activeNav === $item['id'] ? 'is-active' : '' ?>"
              <?= $activeNav === $item['id'] ? 'aria-current="page"' : '' ?>
            ><?= e($item['label']) ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="site-header__actions">
      <button type="button" class="btn btn--secondary btn--icon btn--sm" data-theme-toggle aria-label="Toggle dark mode" aria-pressed="false">
        <span class="t-icon-swap" data-state="a">
          <span data-icon="a"><?= icon_svg('moon', 'icon icon--sm') ?></span>
          <span data-icon="b"><?= icon_svg('sun', 'icon icon--sm') ?></span>
        </span>
      </button>

      <a href="<?= e($portalHref) ?>" class="btn btn--secondary btn--sm site-header__desktop-cta">
        <?= icon_svg('shield', 'icon icon--sm') ?>
        <span><?= e($portalLabel) ?></span>
      </a>

      <a href="<?= e(site_url('contact')) ?>" class="btn btn--primary btn--sm site-header__desktop-cta">
        <span>Request Quote</span>
      </a>

      <button
        type="button"
        class="btn btn--secondary btn--icon btn--sm site-menu-toggle"
        data-site-menu-toggle
        aria-controls="siteMobileNav"
        aria-expanded="false"
        aria-label="Toggle navigation menu"
      >
        <?= icon_svg('menu', 'icon') ?>
      </button>
    </div>
  </div>

  <div id="siteMobileNav" class="site-mobile-nav" aria-label="Mobile navigation">
    <ul class="site-mobile-nav__list">
      <?php foreach ($navLinks as $item): ?>
        <li>
          <a
            href="<?= e($item['url']) ?>"
            class="site-nav__link <?= $activeNav === $item['id'] ? 'is-active' : '' ?>"
            style="width:100%;"
            <?= $activeNav === $item['id'] ? 'aria-current="page"' : '' ?>
          ><?= e($item['label']) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="site-mobile-nav__actions">
      <a href="<?= e(site_url('contact')) ?>" class="btn btn--primary" style="flex:1;">Request Quote</a>
      <a href="<?= e($portalHref) ?>" class="btn btn--secondary" style="flex:1;"><?= e($portalLabel) ?></a>
    </div>
  </div>
</header>

<main id="mainContent">
