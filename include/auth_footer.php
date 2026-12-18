<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}
$__flashes = flash_pull();
?>
  </div>
  <script id="flashMessagesData" type="application/json"><?= json_encode($__flashes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
  <script src="<?= e(asset_url('js/ui.js')) ?>"></script>
</body>
</html>
