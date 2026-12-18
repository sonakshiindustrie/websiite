<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}
?>
    </main>

    <footer class="app-footer">
      <span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?> &mdash; <?= e(APP_PORTAL_NAME) ?></span>
      <span class="mono-id text-xs text-muted">v<?= e(APP_VERSION) ?></span>
    </footer>
  </div>
</div>

<!-- Shared Authenticated PDF Preview Drawer -->
<dialog id="pdfPreviewDrawer" class="pdf-drawer" aria-labelledby="pdfDrawerHeading">
  <div class="pdf-drawer__header">
    <div class="flex items-center gap-2" style="min-width:0;">
      <?= icon_svg('file-text', 'icon') ?>
      <h2 id="pdfDrawerHeading" class="card__title" data-pdf-drawer-title style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Drawing PDF Preview</h2>
    </div>
    <div class="flex items-center gap-2">
      <a href="#" target="_blank" rel="noopener" class="btn btn--secondary btn--sm" data-pdf-drawer-open>
        <?= icon_svg('external-link', 'icon icon--sm') ?>
        <span>New Tab</span>
      </a>
      <a href="#" class="btn btn--primary btn--sm" data-pdf-drawer-download>
        <?= icon_svg('download', 'icon icon--sm') ?>
        <span>Download</span>
      </a>
      <button type="button" class="btn btn--ghost btn--icon btn--sm" data-dialog-close aria-label="Close PDF preview">
        <?= icon_svg('x', 'icon') ?>
      </button>
    </div>
  </div>
  <div class="pdf-drawer__body">
    <iframe class="pdf-drawer__frame" title="PDF drawing preview" data-pdf-drawer-frame src="about:blank"></iframe>
  </div>
</dialog>
