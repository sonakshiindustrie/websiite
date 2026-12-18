<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

$currentPage = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$navUsername = (string) ($_SESSION['username'] ?? 'User');
$navRole = (string) ($_SESSION['role'] ?? ROLE_USER);
$isAdmin = ($navRole === ROLE_ADMIN);

$nameParts = preg_split('/\s+/', trim($navUsername));
$initials = '';
if (is_array($nameParts)) {
    foreach (array_slice($nameParts, 0, 2) as $part) {
        if ($part !== '') {
            $initials .= strtoupper(mb_substr($part, 0, 1));
        }
    }
}
if ($initials === '') {
    $initials = 'U';
}

$breadcrumbs = $breadcrumbs ?? [
    ['title' => 'Portal', 'url' => $isAdmin ? BASE_URL . 'admin/index.php' : BASE_URL . 'admin/drawing-number.php'],
    ['title' => $pageTitle ?? 'Workspace', 'url' => '#'],
];
?>
<a href="#mainContent" class="skip-link">Skip to main content</a>
<div class="app-shell">
  <div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div>

  <aside id="appSidebar" class="sidebar" aria-label="Primary navigation">
    <a class="sidebar__brand" href="<?= e($isAdmin ? BASE_URL . 'admin/index.php' : BASE_URL . 'admin/drawing-number.php') ?>">
      <img class="sidebar__logo" src="<?= e(asset_url('images/logo.jpg')) ?>" alt="Sonakshi Industries">
      <div class="sidebar__brand-meta">
        <span class="sidebar__brand-title">Sonakshi</span>
        <span class="sidebar__brand-sub">Drawing Portal</span>
      </div>
    </a>

    <div class="sidebar__section-label">Workspace</div>
    <ul class="sidebar__nav">
      <?php if ($isAdmin): ?>
      <li>
        <a href="<?= e(BASE_URL) ?>admin/index.php" class="sidebar__link <?= $currentPage === 'index.php' ? 'is-active' : '' ?>" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>
          <?= icon_svg('layout-dashboard') ?>
          <span>Dashboard</span>
        </a>
      </li>
      <?php endif; ?>

      <li>
        <a href="<?= e(BASE_URL) ?>admin/drawing-number.php" class="sidebar__link <?= $currentPage === 'drawing-number.php' ? 'is-active' : '' ?>" <?= $currentPage === 'drawing-number.php' ? 'aria-current="page"' : '' ?>>
          <?= icon_svg('file-spreadsheet') ?>
          <span>Drawing Numbers</span>
        </a>
      </li>

      <li>
        <a href="<?= e(BASE_URL) ?>admin/file.php" class="sidebar__link <?= in_array($currentPage, ['file.php', 'edit.php', 'review.php'], true) ? 'is-active' : '' ?>" <?= $currentPage === 'file.php' ? 'aria-current="page"' : '' ?>>
          <?= icon_svg('clock') ?>
          <span>Pending Drawings</span>
        </a>
      </li>
    </ul>

    <?php if ($isAdmin): ?>
    <div class="sidebar__section-label">Administration</div>
    <ul class="sidebar__nav">
      <li>
        <a href="<?= e(BASE_URL) ?>admin/users.php" class="sidebar__link <?= $currentPage === 'users.php' ? 'is-active' : '' ?>" <?= $currentPage === 'users.php' ? 'aria-current="page"' : '' ?>>
          <?= icon_svg('users') ?>
          <span>User Management</span>
        </a>
      </li>
    </ul>
    <?php endif; ?>

    <div class="sidebar__footer">
      <div class="sidebar__user-card">
        <span class="sidebar__avatar" aria-hidden="true"><?= e($initials) ?></span>
        <div class="sidebar__user-info">
          <div class="sidebar__user-name"><?= e($navUsername) ?></div>
          <div class="sidebar__user-role"><?= e($navRole) ?></div>
        </div>
      </div>
      <div class="flex gap-2">
        <a href="<?= e(ADMIN_URL) ?>profile.php" class="btn btn--secondary btn--sm" style="flex:1;">
          <?= icon_svg('user', 'icon icon--sm') ?>
          <span>Profile</span>
        </a>
        <a href="<?= e(ADMIN_URL) ?>logout.php" class="btn btn--ghost btn--sm" aria-label="Sign out">
          <?= icon_svg('log-out', 'icon icon--sm') ?>
          <span>Logout</span>
        </a>
      </div>
    </div>
  </aside>

  <div class="app-main">
    <header class="topbar">
      <div class="topbar__left">
        <button type="button" class="btn btn--secondary btn--icon btn--sm topbar__menu-btn" data-sidebar-open aria-controls="appSidebar" aria-expanded="false" aria-label="Open navigation menu">
          <?= icon_svg('menu', 'icon') ?>
        </button>

        <nav aria-label="Breadcrumb">
          <ol class="breadcrumbs">
            <?php foreach ($breadcrumbs as $idx => $crumb): ?>
              <?php if ($idx > 0): ?>
                <li aria-hidden="true"><?= icon_svg('chevron-right', 'icon icon--sm') ?></li>
              <?php endif; ?>
              <li>
                <?php if (($crumb['url'] ?? '#') === '#'): ?>
                  <span class="breadcrumbs__current"><?= e($crumb['title']) ?></span>
                <?php else: ?>
                  <a href="<?= e($crumb['url']) ?>"><?= e($crumb['title']) ?></a>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ol>
        </nav>
      </div>

      <div class="topbar__actions">
        <a href="<?= e(BASE_URL) ?>" class="btn btn--ghost btn--sm">
          <?= icon_svg('globe', 'icon icon--sm') ?>
          <span>Website</span>
        </a>
        <button type="button" class="btn btn--secondary btn--icon btn--sm" data-theme-toggle aria-label="Toggle dark mode" aria-pressed="false">
          <span class="t-icon-swap" data-state="a">
            <span data-icon="a"><?= icon_svg('moon', 'icon icon--sm') ?></span>
            <span data-icon="b"><?= icon_svg('sun', 'icon icon--sm') ?></span>
          </span>
        </button>
      </div>
    </header>

    <main id="mainContent" class="app-content">
