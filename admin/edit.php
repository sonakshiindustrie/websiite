<?php
require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/apputils.php';
require_once __DIR__ . '/../include/class.dbconnection.php';
require_once __DIR__ . '/../include/EmailSender.php';
require_once __DIR__ . '/../include/DailyLogger.php';

boot_session();
require_staff();

require_once __DIR__ . '/business.php';

$action = trim((string) ($_GET['action'] ?? ''));
$isEdit = ($action === ACTION_EDIT);
$isNew = ($action === ACTION_NEW);

$postTitle = '';
$postLink = '';
$postDetails = '';
$postReviewerId = '';
$productUuid = '';
$productUniqueId = '';
$productDescription = '';
$productStatus = DWG_STATUS_STARTED;
$postUuid = '';
$recordFound = false;

if ($isNew) {
    $designId = trim((string) ($_GET['design_id'] ?? ''));
    $product = $designId !== '' ? get_product_details($db, $designId) : null;
    if ($product !== null) {
        $recordFound = true;
        $productUuid = (string) $product['uuid'];
        $productUniqueId = get_unique_product_generated_id($product);
        $productDescription = (string) $product['description'];
        $productStatus = (string) $product['status'];
    }
} elseif ($isEdit) {
    $postUuid = trim((string) ($_GET['post_id'] ?? ''));
    $post = $postUuid !== '' ? get_post_with_design($db, $postUuid) : null;
    if ($post !== null) {
        $recordFound = true;
        $postTitle = (string) $post['post_title'];
        $postLink = (string) $post['post_link'];
        $postDetails = (string) $post['post_details'];
        $postReviewerId = (string) $post['post_reviewer_id'];
        $productUuid = (string) $post['design_uuid'];
        $productUniqueId = get_unique_product_generated_id($post);
        $productDescription = (string) $post['design_description'];
        $productStatus = (string) $post['design_status'];
    }
}

$db->close();

$pageTitle = $isEdit ? 'Edit Design Submission' : 'Upload Design Drawing';
$breadcrumbs = [
    ['title' => 'Portal', 'url' => BASE_URL . 'admin/drawing-number.php'],
    ['title' => 'Pending Drawings', 'url' => BASE_URL . 'admin/file.php'],
    ['title' => $pageTitle, 'url' => '#'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
  <?php require __DIR__ . '/includes/css.php'; ?>
</head>
<body>
  <?php require __DIR__ . '/includes/navbar.php'; ?>

  <div class="page-header">
    <div>
      <h1 class="page-header__title"><?= e($pageTitle) ?></h1>
      <p class="page-header__subtitle">Attach the engineering PDF drawing and assign a reviewer.</p>
    </div>
    <a href="<?= e(BASE_URL) ?>admin/drawing-number.php" class="btn btn--secondary">
      <?= icon_svg('arrow-left', 'icon icon--sm') ?>
      <span>Back to Drawing Numbers</span>
    </a>
  </div>

  <?php if (!$recordFound): ?>
    <div class="card">
      <div class="empty-state">
        <?= icon_svg('alert-circle', 'icon icon--lg') ?>
        <div class="empty-state__title">Drawing record not found</div>
        <p class="text-sm mt-2">Select a drawing from the directory to upload or edit its design files.</p>
        <a href="<?= e(BASE_URL) ?>admin/drawing-number.php" class="btn btn--primary mt-4">Go to Drawing Numbers</a>
      </div>
    </div>
  <?php else: ?>
    <div style="max-width:720px;">
      <!-- Drawing Context Header -->
      <div class="card mb-4">
        <div class="card__body card__body--compact flex items-center justify-between gap-3" style="flex-wrap:wrap;">
          <div>
            <div class="text-xs text-muted" style="text-transform:uppercase;letter-spacing:0.06em;font-weight:700;">Drawing Number</div>
            <div class="mt-2 flex items-center gap-2">
              <span class="dwg-chip">
                <span class="mono-id"><?= e($productUniqueId) ?></span>
                <button type="button" class="copy-btn" data-copy-text="<?= e($productUniqueId) ?>" aria-label="Copy <?= e($productUniqueId) ?>">
                  <span class="t-icon-swap" data-state="a">
                    <span data-icon="a"><?= icon_svg('copy', 'icon icon--sm') ?></span>
                    <span data-icon="b"><?= icon_svg('check', 'icon icon--sm') ?></span>
                  </span>
                  <span data-copy-label>Copy</span>
                </button>
              </span>
              <span class="badge <?= e($status_class[$productStatus] ?? 'badge--neutral') ?>"><?= e($productStatus) ?></span>
            </div>
            <?php if ($productDescription !== ''): ?>
              <p class="text-sm text-secondary mt-2"><?= e($productDescription) ?></p>
            <?php endif; ?>
          </div>
          <?php if ($isEdit && is_valid_pdf_filename($postLink)): ?>
            <button
              type="button"
              class="btn btn--secondary btn--sm"
              data-pdf-preview="<?= e(pdf_preview_url($postLink)) ?>"
              data-pdf-download="<?= e(pdf_download_url($postLink)) ?>"
              data-pdf-title="<?= e($productUniqueId . ' — Current PDF') ?>"
            >
              <?= icon_svg('eye', 'icon icon--sm') ?>
              <span>Preview Current PDF</span>
            </button>
          <?php endif; ?>
        </div>
      </div>

      <!-- Submission Form -->
      <div class="card">
        <div class="card__header">
          <h2 class="card__title">Design Details &amp; PDF Attachment</h2>
        </div>
        <div class="card__body">
          <form action="<?= e(BASE_URL) ?>admin/edit.php" method="POST" id="EditDesignForm" enctype="multipart/form-data" class="form-stack" data-validate>
            <?= csrf_field() ?>
            <input type="hidden" name="form_type" value="<?= e($action) ?>">
            <input type="hidden" name="product_uuid" value="<?= e($productUuid) ?>">
            <?php if ($isEdit): ?>
              <input type="hidden" name="post_id" value="<?= e($postUuid) ?>">
            <?php endif; ?>

            <div class="form-group">
              <label class="form-label" for="title">Drawing Title <span class="form-label__req">*</span></label>
              <input class="form-input" type="text" id="title" name="title" value="<?= e($postTitle) ?>" placeholder="Enter a clear title for reviewers" required data-error-msg="Please enter a drawing title.">
            </div>

            <div class="form-group">
              <label class="form-label" for="pdf_file">
                Upload PDF Drawing <?php if ($isNew): ?><span class="form-label__req">*</span><?php endif; ?>
              </label>
              <div class="dropzone" data-dropzone>
                <input class="dropzone__input" type="file" id="pdf_file" name="pdf_file" accept="application/pdf,.pdf" <?= $isNew ? 'required' : '' ?> data-error-msg="Please upload a valid PDF file (max 2 MB).">
                <div class="dropzone__icon"><?= icon_svg('upload', 'icon icon--lg') ?></div>
                <div class="dropzone__title">Drop PDF drawing here, or click to browse</div>
                <div class="dropzone__meta">
                  PDF only &middot; Max 2 MB<?= $isEdit ? ' &middot; Leave empty to keep existing file' : '' ?>
                </div>
                <div class="dropzone__selected" data-dropzone-selected hidden></div>
              </div>
              <span class="field-error" data-dropzone-error aria-live="polite"></span>
            </div>

            <div class="form-group">
              <label class="form-label" for="details">Engineering Notes &amp; Details</label>
              <textarea class="form-textarea" id="details" name="details" rows="4" placeholder="Add revision notes, tolerances, or special instructions for the reviewer..."><?= e($postDetails) ?></textarea>
            </div>

            <div class="form-group">
              <label class="form-label" for="reviewer">Assign Reviewer <span class="form-label__req">*</span></label>
              <select class="form-select" id="reviewer" name="reviewer" required data-error-msg="Please select a reviewer.">
                <option value="">Select reviewer</option>
                <?php foreach ($allReviewersResource as $rev): ?>
                  <option value="<?= e($rev['uuid']) ?>" <?= $postReviewerId === $rev['uuid'] ? 'selected' : '' ?>>
                    <?= e($rev['username']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="flex justify-between gap-2 mt-2">
              <a href="<?= e(BASE_URL) ?>admin/file.php" class="btn btn--secondary">Cancel</a>
              <button type="submit" name="submit-post" value="1" class="btn btn--primary">
                <?= icon_svg('send', 'icon icon--sm') ?>
                <span><?= $isEdit ? 'Save Changes' : 'Submit for Review' ?></span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <?php require __DIR__ . '/includes/footer.php'; ?>
  <?php require __DIR__ . '/includes/js.php'; ?>
</body>
</html>
