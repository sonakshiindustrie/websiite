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

function fetch_post_and_design(Database $db, string $designUuid): ?array
{
    return $db->fetchOne(
        <<<'SQL'
        SELECT
            post.uuid AS post_uuid,
            post.title AS post_title,
            post.link AS post_link,
            post.details AS post_details,
            post.created_by AS post_created_by,
            post.created_on AS post_created_on,
            post.updated_on AS post_updated_on,
            post.design_id AS post_design_id,
            post.reviewer_id AS post_reviewer_id,
            design_data.uuid AS design_uuid,
            design_data.combination_id AS design_combination_id,
            design_data.serial_no AS design_serial_no,
            design_data.revision_no AS design_revision_no,
            design_data.description AS design_description,
            design_data.status AS design_status,
            design_data.parent_id AS design_parent_id,
            u1.username AS design_user_username,
            u2.username AS post_user_username
        FROM post
        JOIN design_data ON design_data.uuid = post.design_id
        JOIN users u1 ON u1.uuid = design_data.created_by
        JOIN users u2 ON u2.uuid = post.created_by
        WHERE post.design_id = ?
        ORDER BY post.created_on DESC
        LIMIT 1
SQL,
        's',
        [$designUuid]
    );
}

function fetch_reviews_for_post(Database $db, string $postUuid): array
{
    return $db->fetchAll(
        <<<'SQL'
        SELECT
            reviews.id AS reviews_id,
            reviews.uuid AS reviews_uuid,
            reviews.description AS reviews_dec,
            reviews.link AS reviews_link,
            reviews.status AS review_status,
            reviews.created_on AS review_date,
            reviews.design_unique_id AS review_design_id,
            users.username AS users_username
        FROM reviews
        JOIN users ON reviews.created_by = users.uuid
        WHERE reviews.post_id = ?
        ORDER BY reviews.created_on DESC, reviews.id DESC
SQL,
        's',
        [$postUuid]
    );
}

$requestedDesignUuid = trim((string) ($_GET['design_id'] ?? ''));
$revisions = [];
$visited = [];

if ($requestedDesignUuid !== '') {
    $cursor = $requestedDesignUuid;
    while ($cursor !== '' && $cursor !== '0' && !isset($visited[$cursor]) && count($revisions) < 25) {
        $visited[$cursor] = true;
        $postRow = fetch_post_and_design($db, $cursor);
        if ($postRow === null) {
            break;
        }
        $postRow['reviews'] = fetch_reviews_for_post($db, (string) $postRow['post_uuid']);
        $revisions[] = $postRow;
        $cursor = (string) ($postRow['design_parent_id'] ?? '0');
    }
}
$db->close();

$current = $revisions[0] ?? null;
$historicalRevisions = array_slice($revisions, 1);
$currentDrawingNo = $current !== null ? get_unique_product_generated_id($current) : '';
$canReview = $current !== null
    && !in_array($current['design_status'], [DWG_STATUS_APPROVED, DWG_STATUS_OBSOLETE], true);
$canUploadPdf = ($session_user_role === ROLE_DESIGNER || $session_user_role === ROLE_ADMIN);

$pageTitle = $currentDrawingNo !== '' ? 'Review ' . $currentDrawingNo : 'Drawing Review';
$breadcrumbs = [
    ['title' => 'Portal', 'url' => BASE_URL . 'admin/drawing-number.php'],
    ['title' => 'Pending Drawings', 'url' => BASE_URL . 'admin/file.php'],
    ['title' => $currentDrawingNo !== '' ? $currentDrawingNo : 'Review', 'url' => '#'],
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
      <h1 class="page-header__title">
        <?= $currentDrawingNo !== '' ? 'Review — ' . e($currentDrawingNo) : 'Drawing Review' ?>
      </h1>
      <p class="page-header__subtitle">Inspect drawing attachments, post review decisions, and view full revision history.</p>
    </div>
    <div class="flex gap-2">
      <a href="<?= e(BASE_URL) ?>admin/file.php" class="btn btn--secondary">
        <?= icon_svg('arrow-left', 'icon icon--sm') ?>
        <span>Pending Queue</span>
      </a>
      <a href="<?= e(BASE_URL) ?>admin/drawing-number.php" class="btn btn--ghost">
        <span>All Drawings</span>
      </a>
    </div>
  </div>

  <?php if ($current === null): ?>
    <div class="card">
      <div class="empty-state">
        <?= icon_svg('file-text', 'icon icon--lg') ?>
        <div class="empty-state__title">No design submission found for this drawing</div>
        <p class="text-sm mt-2">Upload a PDF design first before starting a review thread.</p>
        <a href="<?= e(BASE_URL) ?>admin/drawing-number.php" class="btn btn--primary mt-4">Back to Drawing Numbers</a>
      </div>
    </div>
  <?php else: ?>
    <?php
    $curStatus = (string) $current['design_status'];
    $curBadge = $status_class[$curStatus] ?? 'badge--neutral';
    $curPdf = (string) $current['post_link'];
    $curReviewer = $allReviewers[$current['post_reviewer_id']] ?? '—';
    ?>
    <div class="review-workspace">
      <!-- Left Column: Current Revision Summary & Action Form -->
      <div class="form-stack">
        <section class="card" aria-labelledby="currentDesignHeading">
          <div class="card__header">
            <div style="min-width:0;">
              <h2 class="card__title" id="currentDesignHeading"><?= e($current['post_title']) ?></h2>
              <div class="mt-2 flex items-center gap-2" style="flex-wrap:wrap;">
                <span class="dwg-chip">
                  <span class="mono-id"><?= e($currentDrawingNo) ?></span>
                  <button type="button" class="copy-btn" data-copy-text="<?= e($currentDrawingNo) ?>" aria-label="Copy <?= e($currentDrawingNo) ?>">
                    <span class="t-icon-swap" data-state="a">
                      <span data-icon="a"><?= icon_svg('copy', 'icon icon--sm') ?></span>
                      <span data-icon="b"><?= icon_svg('check', 'icon icon--sm') ?></span>
                    </span>
                    <span data-copy-label>Copy</span>
                  </button>
                </span>
                <span class="badge <?= e($curBadge) ?>"><?= e($curStatus) ?></span>
              </div>
            </div>
          </div>

          <div class="card__body card__body--compact">
            <?php if (trim((string) $current['post_details']) !== ''): ?>
              <p class="text-secondary" style="white-space:pre-wrap;"><?= e($current['post_details']) ?></p>
            <?php else: ?>
              <p class="text-muted text-sm">No engineering notes provided.</p>
            <?php endif; ?>

            <?php if (is_valid_pdf_filename($curPdf)): ?>
              <div class="flex gap-2 mt-4" style="flex-wrap:wrap;">
                <button
                  type="button"
                  class="btn btn--primary"
                  data-pdf-preview="<?= e(pdf_preview_url($curPdf)) ?>"
                  data-pdf-download="<?= e(pdf_download_url($curPdf)) ?>"
                  data-pdf-title="<?= e($currentDrawingNo . ' — ' . $current['post_title']) ?>"
                >
                  <?= icon_svg('eye', 'icon icon--sm') ?>
                  <span>Preview Drawing PDF</span>
                </button>
                <a href="<?= e(pdf_download_url($curPdf)) ?>" class="btn btn--secondary">
                  <?= icon_svg('download', 'icon icon--sm') ?>
                  <span>Download PDF</span>
                </a>
              </div>
            <?php endif; ?>

            <dl class="meta-list">
              <div class="meta-list__item">
                <dt>Drawing No. By</dt>
                <dd><?= e($current['design_user_username']) ?></dd>
              </div>
              <div class="meta-list__item">
                <dt>Submitted By</dt>
                <dd><?= e($current['post_user_username']) ?></dd>
              </div>
              <div class="meta-list__item">
                <dt>Assigned Reviewer</dt>
                <dd><?= e($curReviewer) ?></dd>
              </div>
              <div class="meta-list__item">
                <dt>Submitted (IST)</dt>
                <dd class="tabular-num"><?= e(convertGmtTolocaltime($current['post_created_on'])) ?></dd>
              </div>
            </dl>
          </div>
        </section>

        <?php if ($canReview): ?>
          <section class="card" aria-labelledby="submitReviewHeading">
            <div class="card__header">
              <div>
                <h2 class="card__title" id="submitReviewHeading">Post Review Update</h2>
                <p class="card__subtitle">Record feedback and update drawing status</p>
              </div>
            </div>
            <div class="card__body card__body--compact">
              <form action="<?= e(BASE_URL . 'admin/review.php?action=' . ACTION_REVIEW . '&design_id=' . rawurlencode((string) $current['design_uuid'])) ?>" id="ReviewForm" method="POST" enctype="multipart/form-data" class="form-stack" data-validate>
                <?= csrf_field() ?>
                <input type="hidden" name="post_id" value="<?= e($current['post_uuid']) ?>">
                <input type="hidden" name="design_unique_id" value="<?= e($currentDrawingNo) ?>">
                <input type="hidden" name="design_uuid" value="<?= e($current['design_uuid']) ?>">

                <div class="form-group">
                  <label class="form-label" for="review_comment">Review Comment <span class="form-label__req">*</span></label>
                  <textarea class="form-textarea" id="review_comment" name="review_comment" rows="3" placeholder="Enter your review notes or revision changes..." required data-error-msg="Please enter a review comment."></textarea>
                </div>

                <?php if ($canUploadPdf): ?>
                  <div class="form-group">
                    <label class="form-label" for="review_pdf_file">Attach Revised PDF (optional)</label>
                    <div class="dropzone" data-dropzone>
                      <input class="dropzone__input" type="file" id="review_pdf_file" name="pdf_file" accept="application/pdf,.pdf">
                      <div class="dropzone__icon"><?= icon_svg('upload', 'icon') ?></div>
                      <div class="dropzone__title">Drop revised PDF or click to attach</div>
                      <div class="dropzone__meta">PDF only &middot; Max 2 MB</div>
                      <div class="dropzone__selected" data-dropzone-selected hidden></div>
                    </div>
                    <span class="field-error" data-dropzone-error aria-live="polite"></span>
                  </div>
                <?php endif; ?>

                <div class="form-group">
                  <label class="form-label" for="reviewer_status">New Status <span class="form-label__req">*</span></label>
                  <select class="form-select" id="reviewer_status" name="reviewer_status" required data-error-msg="Please select a status.">
                    <?php if ($session_user_role === ROLE_DESIGNER): ?>
                      <option value="0" selected><?= e(_REVIEWER_STATUS[0]) ?></option>
                    <?php else: ?>
                      <option value="">Select decision</option>
                      <?php foreach (_REVIEWER_STATUS as $key => $label): ?>
                        <option value="<?= e((string) $key) ?>"><?= e($label) ?></option>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                </div>

                <div class="flex items-center justify-between gap-2" style="flex-wrap:wrap;">
                  <label class="switch-label" for="send_email">
                    <input class="switch-input" type="checkbox" role="switch" id="send_email" name="send_email" value="1" checked>
                    <span>Send email notification</span>
                  </label>

                  <button type="submit" name="submit_review" value="1" class="btn btn--primary">
                    <?= icon_svg('send', 'icon icon--sm') ?>
                    <span>Submit Review</span>
                  </button>
                </div>
              </form>
            </div>
          </section>
        <?php else: ?>
          <div class="alert alert--info">
            <?= icon_svg('info', 'icon') ?>
            <span>This revision is <strong><?= e($curStatus) ?></strong> and locked for further comments.</span>
          </div>
        <?php endif; ?>
      </div>

      <!-- Right Column: Review Timeline & Historical Revisions -->
      <div>
        <section class="card" aria-labelledby="timelineHeading">
          <div class="card__header">
            <div>
              <h2 class="card__title" id="timelineHeading">Review Timeline (<?= e($currentDrawingNo) ?>)</h2>
              <p class="card__subtitle"><?= e((string) count($current['reviews'])) ?> comment(s) on this revision</p>
            </div>
          </div>
          <div class="card__body card__body--compact">
            <?php if (empty($current['reviews'])): ?>
              <div class="empty-state">
                <?= icon_svg('clock', 'icon icon--lg') ?>
                <div class="empty-state__title">No review comments yet</div>
                <p class="text-sm mt-2">Submitted reviews and revised PDF uploads will appear here chronologically.</p>
              </div>
            <?php else: ?>
              <div class="timeline">
                <?php foreach ($current['reviews'] as $rev): ?>
                  <?php
                  $revStatusIdx = (int) $rev['review_status'];
                  $revStatusName = _REVIEWER_STATUS[$revStatusIdx] ?? 'UPDATED';
                  $revBadgeClass = $status_class[$revStatusName] ?? 'badge--neutral';
                  $revPdf = (string) ($rev['reviews_link'] ?? '');
                  ?>
                  <article class="timeline-item">
                    <div class="timeline-item__header">
                      <div class="flex items-center gap-2" style="flex-wrap:wrap;">
                        <span class="timeline-item__author"><?= e($rev['users_username']) ?></span>
                        <span class="text-xs text-muted">set status to</span>
                        <span class="badge <?= e($revBadgeClass) ?>"><?= e($revStatusName) ?></span>
                      </div>
                      <time class="text-xs text-muted tabular-num"><?= e(convertGmtTolocaltime($rev['review_date'])) ?></time>
                    </div>
                    <div class="timeline-item__body"><?= e($rev['reviews_dec']) ?></div>
                    <?php if (is_valid_pdf_filename($revPdf)): ?>
                      <div class="timeline-item__footer">
                        <button
                          type="button"
                          class="btn btn--secondary btn--sm"
                          data-pdf-preview="<?= e(pdf_preview_url($revPdf)) ?>"
                          data-pdf-download="<?= e(pdf_download_url($revPdf)) ?>"
                          data-pdf-title="<?= e($currentDrawingNo . ' — Revised Attachment') ?>"
                        >
                          <?= icon_svg('eye', 'icon icon--sm') ?>
                          <span>Preview Attachment</span>
                        </button>
                        <a href="<?= e(pdf_download_url($revPdf)) ?>" class="btn btn--ghost btn--sm">
                          <?= icon_svg('download', 'icon icon--sm') ?>
                          <span>Download</span>
                        </a>
                      </div>
                    <?php endif; ?>
                  </article>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </section>

        <?php if (!empty($historicalRevisions)): ?>
          <div class="mt-4">
            <h2 class="card__title mb-3 flex items-center gap-2">
              <?= icon_svg('history', 'icon') ?>
              <span>Previous Revisions (<?= e((string) count($historicalRevisions)) ?>)</span>
            </h2>
            <?php foreach ($historicalRevisions as $oldRev): ?>
              <?php
              $oldDrawingNo = get_unique_product_generated_id($oldRev);
              $oldStatus = (string) $oldRev['design_status'];
              $oldBadge = $status_class[$oldStatus] ?? 'badge--neutral';
              $oldPdf = (string) $oldRev['post_link'];
              ?>
              <details class="revision-history">
                <summary class="revision-history__summary">
                  <span class="flex items-center gap-2" style="flex-wrap:wrap;">
                    <span class="mono-id"><?= e($oldDrawingNo) ?></span>
                    <span class="badge <?= e($oldBadge) ?>"><?= e($oldStatus) ?></span>
                    <span class="text-sm text-muted"><?= e($oldRev['post_title']) ?></span>
                  </span>
                  <span class="text-xs text-muted"><?= e((string) count($oldRev['reviews'])) ?> review(s)</span>
                </summary>
                <div class="revision-history__content">
                  <p class="text-sm text-secondary"><?= e($oldRev['post_details']) ?></p>
                  <?php if (is_valid_pdf_filename($oldPdf)): ?>
                    <div class="flex gap-2 mt-3">
                      <button
                        type="button"
                        class="btn btn--secondary btn--sm"
                        data-pdf-preview="<?= e(pdf_preview_url($oldPdf)) ?>"
                        data-pdf-download="<?= e(pdf_download_url($oldPdf)) ?>"
                        data-pdf-title="<?= e($oldDrawingNo . ' — Historical PDF') ?>"
                      >
                        <?= icon_svg('eye', 'icon icon--sm') ?>
                        <span>Preview PDF</span>
                      </button>
                      <a href="<?= e(pdf_download_url($oldPdf)) ?>" class="btn btn--ghost btn--sm">
                        <?= icon_svg('download', 'icon icon--sm') ?>
                        <span>Download</span>
                      </a>
                    </div>
                  <?php endif; ?>

                  <?php if (!empty($oldRev['reviews'])): ?>
                    <div class="timeline mt-4">
                      <?php foreach ($oldRev['reviews'] as $rev): ?>
                        <?php
                        $rIdx = (int) $rev['review_status'];
                        $rName = _REVIEWER_STATUS[$rIdx] ?? 'UPDATED';
                        $rBadge = $status_class[$rName] ?? 'badge--neutral';
                        $rPdf = (string) ($rev['reviews_link'] ?? '');
                        ?>
                        <article class="timeline-item">
                          <div class="timeline-item__header">
                            <div class="flex items-center gap-2">
                              <span class="timeline-item__author"><?= e($rev['users_username']) ?></span>
                              <span class="badge <?= e($rBadge) ?>"><?= e($rName) ?></span>
                            </div>
                            <time class="text-xs text-muted tabular-num"><?= e(convertGmtTolocaltime($rev['review_date'])) ?></time>
                          </div>
                          <div class="timeline-item__body"><?= e($rev['reviews_dec']) ?></div>
                          <?php if (is_valid_pdf_filename($rPdf)): ?>
                            <div class="timeline-item__footer">
                              <button
                                type="button"
                                class="btn btn--secondary btn--sm"
                                data-pdf-preview="<?= e(pdf_preview_url($rPdf)) ?>"
                                data-pdf-download="<?= e(pdf_download_url($rPdf)) ?>"
                                data-pdf-title="<?= e($oldDrawingNo . ' — Review Attachment') ?>"
                              >
                                <?= icon_svg('eye', 'icon icon--sm') ?>
                                <span>Preview Attachment</span>
                              </button>
                            </div>
                          <?php endif; ?>
                        </article>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>
              </details>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <?php require __DIR__ . '/includes/footer.php'; ?>
  <?php require __DIR__ . '/includes/js.php'; ?>
</body>
</html>
