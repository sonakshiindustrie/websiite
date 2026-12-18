<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
  <link rel="icon" href="<?= e(BASE_URL) ?>favicon.ico" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset_url('images/favicon-32x32.png')) ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset_url('images/apple-touch-icon.png')) ?>">
  <script>
    (function(){try{var t=localStorage.getItem('sonakshi-theme');if(t==='dark'||(!t&&window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Fira+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('css/tokens.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('css/base.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('css/layout.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('css/components.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('css/motion.css')) ?>">
</head>
<body>
  <div class="auth-shell">
    <div class="auth-topbar">
      <a class="btn btn--ghost btn--sm" href="<?= e(BASE_URL) ?>">
        <?= icon_svg('arrow-left', 'icon icon--sm') ?>
        <span>Website</span>
      </a>
      <button type="button" class="btn btn--secondary btn--icon btn--sm" data-theme-toggle aria-label="Toggle dark mode" aria-pressed="false">
        <span class="t-icon-swap" data-state="a">
          <span data-icon="a"><?= icon_svg('moon', 'icon icon--sm') ?></span>
          <span data-icon="b"><?= icon_svg('sun', 'icon icon--sm') ?></span>
        </span>
      </button>
    </div>
