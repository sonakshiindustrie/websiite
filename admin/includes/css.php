<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}
$loadDataTables = !empty($loadDataTables);
$loadCharts = !empty($loadCharts);
?>
<meta name="robots" content="noindex, nofollow">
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
<?php if ($loadDataTables): ?>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="<?= e(asset_url('css/datatables-theme.css')) ?>">
<?php endif; ?>
<?php if ($loadCharts): ?>
<script src="https://cdn.jsdelivr.net/npm/echarts@5.4.3/dist/echarts.min.js"></script>
<?php endif; ?>
