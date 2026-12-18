<?php
require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/apputils.php';
require_once __DIR__ . '/../include/class.dbconnection.php';
require_once __DIR__ . '/../include/DailyLogger.php';
require_once __DIR__ . '/../include/EmailSender.php';

boot_session();
require_staff();

require_once __DIR__ . '/business.php';

$isUserAdmin = ($session_user_role === ROLE_ADMIN);

$pendingRows = $db->fetchAll(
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
        design_data.status AS design_status,
        design_data.combination_id AS design_combination_id,
        design_data.serial_no AS design_serial_no,
        design_data.revision_no AS design_revision_no,
        design_data.description AS design_description,
        u1.username AS design_user_username,
        u2.username AS post_user_username
    FROM design_data
    INNER JOIN post ON design_data.uuid = post.design_id
    INNER JOIN users u1 ON u1.uuid = design_data.created_by
    INNER JOIN users u2 ON u2.uuid = post.created_by
    WHERE design_data.status NOT IN (?, ?)
    ORDER BY post.updated_on DESC
SQL,
    'ss',
    [DWG_STATUS_OBSOLETE, DWG_STATUS_APPROVED]
);
$db->close();

$exportTimestamp = time();
$pageTitle = 'Pending Drawings';
$loadDataTables = true;
$breadcrumbs = [
    ['title' => 'Portal', 'url' => $isUserAdmin ? BASE_URL . 'admin/index.php' : BASE_URL . 'admin/drawing-number.php'],
    ['title' => 'Pending Drawings', 'url' => '#'],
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
      <h1 class="page-header__title">Pending Drawings</h1>
      <p class="page-header__subtitle">Active submissions awaiting engineering review or designer updates.</p>
    </div>
    <a href="<?= e(BASE_URL) ?>admin/drawing-number.php" class="btn btn--primary">
      <?= icon_svg('plus', 'icon icon--sm') ?>
      <span>New Drawing No.</span>
    </a>
  </div>

  <section class="card">
    <div class="card__header">
      <div>
        <h2 class="card__title">Active Queue</h2>
        <p class="card__subtitle"><?= e((string) count($pendingRows)) ?> drawings in review</p>
      </div>
    </div>

    <div class="card__body card__body--compact">
      <div class="table-wrap">
        <table id="postTable" class="data-table">
          <thead>
            <tr>
              <th>Drawing No.</th>
              <th>Title</th>
              <th>PDF</th>
              <th>Details</th>
              <th>Created / Uploaded By</th>
              <th>Reviewer</th>
              <th>Status</th>
              <th>Updated (IST)</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($pendingRows as $row): ?>
              <?php
              $drawingNo = get_unique_product_generated_id($row);
              $reviewerName = $allReviewers[$row['post_reviewer_id']] ?? '—';
              $status = (string) $row['design_status'];
              $badgeClass = $status_class[$status] ?? 'badge--neutral';
              $pdfFile = (string) $row['post_link'];
              $hasPdf = is_valid_pdf_filename($pdfFile);
              $reviewHref = BASE_URL . 'admin/review.php?action=' . ACTION_REVIEW . '&design_id=' . rawurlencode((string) $row['design_uuid']) . '&post_id=' . rawurlencode((string) $row['post_uuid']);
              ?>
              <tr>
                <td data-search="<?= e($drawingNo) ?>">
                  <span class="dwg-chip">
                    <span class="mono-id"><?= e($drawingNo) ?></span>
                    <button type="button" class="copy-btn" data-copy-text="<?= e($drawingNo) ?>" aria-label="Copy <?= e($drawingNo) ?>">
                      <span class="t-icon-swap" data-state="a">
                        <span data-icon="a"><?= icon_svg('copy', 'icon icon--sm') ?></span>
                        <span data-icon="b"><?= icon_svg('check', 'icon icon--sm') ?></span>
                      </span>
                      <span data-copy-label>Copy</span>
                    </button>
                  </span>
                </td>
                <td><strong><?= e($row['post_title']) ?></strong></td>
                <td>
                  <?php if ($hasPdf): ?>
                    <div class="row-actions">
                      <button
                        type="button"
                        class="btn btn--secondary btn--sm"
                        data-pdf-preview="<?= e(pdf_preview_url($pdfFile)) ?>"
                        data-pdf-download="<?= e(pdf_download_url($pdfFile)) ?>"
                        data-pdf-title="<?= e($drawingNo . ' — ' . $row['post_title']) ?>"
                      >
                        <?= icon_svg('eye', 'icon icon--sm') ?>
                        <span>Preview</span>
                      </button>
                      <a href="<?= e(pdf_download_url($pdfFile)) ?>" class="btn btn--ghost btn--icon btn--sm" aria-label="Download PDF for <?= e($drawingNo) ?>" title="Download PDF">
                        <?= icon_svg('download', 'icon icon--sm') ?>
                      </a>
                    </div>
                  <?php else: ?>
                    <span class="text-muted text-xs">No file</span>
                  <?php endif; ?>
                </td>
                <td class="text-secondary" style="max-width:260px;"><?= e($row['post_details']) ?></td>
                <td class="text-sm">
                  <div><?= e($row['design_user_username']) ?></div>
                  <?php if ($row['post_user_username'] !== $row['design_user_username']): ?>
                    <div class="text-xs text-muted">Uploaded by <?= e($row['post_user_username']) ?></div>
                  <?php endif; ?>
                </td>
                <td><?= e($reviewerName) ?></td>
                <td><span class="badge <?= e($badgeClass) ?>"><?= e($status) ?></span></td>
                <td class="tabular-num text-muted text-sm" data-order="<?= e($row['post_updated_on']) ?>">
                  <?= e(convertGmtTolocaltime($row['post_updated_on'])) ?>
                </td>
                <td>
                  <div class="row-actions">
                    <?php if ($session_user_role === ROLE_DESIGNER || $isUserAdmin): ?>
                      <a class="btn btn--primary btn--sm" href="<?= e($reviewHref) ?>">
                        <span>Open</span>
                      </a>
                      <?php if ($status === DWG_STATUS_STARTED): ?>
                        <a class="btn btn--secondary btn--sm" href="<?= e(BASE_URL . 'admin/edit.php?action=' . ACTION_EDIT . '&post_id=' . rawurlencode((string) $row['post_uuid'])) ?>">
                          <?= icon_svg('pencil', 'icon icon--sm') ?>
                          <span>Edit</span>
                        </a>
                      <?php endif; ?>
                    <?php elseif ($session_user_role === ROLE_REVIEWER): ?>
                      <a class="btn btn--primary btn--sm" href="<?= e($reviewHref) ?>">
                        <span>Review</span>
                      </a>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <?php require __DIR__ . '/includes/footer.php'; ?>
  <?php require __DIR__ . '/includes/js.php'; ?>

  <script>
    $(function () {
      $('#postTable').DataTable({
        pageLength: 25,
        order: [[7, 'desc']],
        columnDefs: [{ orderable: false, targets: [2, 8] }],
        layout: {
          topStart: {
            buttons: [
              'copy',
              {
                extend: 'excel',
                title: 'sonakshi-industries-pending-drawings-<?= $exportTimestamp ?>',
                messageTop: 'Sonakshi Industries — Pending Drawings',
                exportOptions: { columns: [0, 1, 3, 4, 5, 6, 7] }
              },
              {
                extend: 'pdf',
                title: 'sonakshi-industries-pending-drawings-<?= $exportTimestamp ?>',
                messageBottom: 'Sonakshi Industries — Pending Drawings',
                exportOptions: { columns: [0, 1, 3, 4, 5, 6, 7] }
              }
            ]
          }
        }
      });
    });
  </script>
</body>
</html>
