<?php
/**
 * Shared business logic for design submission, editing, and review mutations.
 * Must only be included AFTER require_staff() has succeeded.
 */

if (!defined('APP_BOOTSTRAPPED') || !function_exists('is_logged_in') || !is_logged_in()) {
    http_response_code(403);
    exit('Forbidden');
}

$db = new Database();
$session_id = (int) $_SESSION['id'];
$session_user_uuid = (string) $_SESSION['user_uuid'];
$session_user_role = (string) $_SESSION['role'];

/** Load active reviewers (preserving existing query rule: non-DESIGNER active users) */
$allReviewersResource = $db->fetchAll(
    'SELECT id, uuid, username, email FROM users WHERE status = 1 AND delete_status = 1 AND role <> ? ORDER BY username ASC',
    's',
    [ROLE_DESIGNER]
);
$allReviewers = [];
foreach ($allReviewersResource as $rev) {
    $allReviewers[$rev['uuid']] = $rev['username'];
}

function get_product_details(Database $db, string $productUuid): ?array
{
    return $db->fetchOne('SELECT * FROM design_data WHERE uuid = ? LIMIT 1', 's', [$productUuid]);
}

function get_post_with_design(Database $db, string $postUuid): ?array
{
    $sql = <<<'SQL'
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
            users.uuid AS user_uuid,
            users.username AS user_username
        FROM post
        JOIN design_data ON design_data.uuid = post.design_id
        JOIN users ON users.uuid = design_data.created_by
        WHERE post.uuid = ?
        LIMIT 1
SQL;
    return $db->fetchOne($sql, 's', [$postUuid]);
}

/* --------------------------------------------------------------------------
 * Handle POST: Create or Edit Design Submission (from edit.php)
 * -------------------------------------------------------------------------- */
if (is_post() && isset($_POST['submit-post'])) {
    require_csrf(BASE_URL . 'admin/file.php');

    $title = trim((string) ($_POST['title'] ?? ''));
    $details = trim((string) ($_POST['details'] ?? ''));
    $reviewerId = trim((string) ($_POST['reviewer'] ?? ''));
    $productUuid = trim((string) ($_POST['product_uuid'] ?? ''));
    $formType = trim((string) ($_POST['form_type'] ?? ''));
    $createdBy = $session_user_uuid;
    $nowUtc = gmdate('Y-m-d H:i:s');

    if ($title === '' || $reviewerId === '' || !isset($allReviewers[$reviewerId])) {
        flash_set('error', 'Please enter a drawing title and select a valid reviewer.');
        redirect_to(BASE_URL . 'admin/file.php');
    }

    if ($formType === ACTION_NEW) {
        $design = get_product_details($db, $productUuid);
        if ($design === null) {
            flash_set('error', 'Drawing record not found.');
            redirect_to(BASE_URL . 'admin/drawing-number.php');
        }

        $postUuid = generateUuidBasedOnTimestamp();
        $upload = uploadPdfFile($_FILES, $postUuid, true);
        if (!$upload['ok']) {
            flash_set('error', (string) $upload['error']);
            redirect_to(BASE_URL . 'admin/edit.php?action=' . ACTION_NEW . '&design_id=' . rawurlencode($productUuid));
        }
        $newFileName = (string) $upload['filename'];

        $db->beginTransaction();
        try {
            $db->execute(
                'INSERT INTO post (uuid, title, link, details, created_by, created_on, updated_on, delete_status, design_id, reviewer_id) VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?)',
                'sssssssss',
                [$postUuid, $title, $newFileName, $details, $createdBy, $nowUtc, $nowUtc, $productUuid, $reviewerId]
            );
            $db->execute(
                'UPDATE design_data SET status = ? WHERE uuid = ?',
                'ss',
                [DWG_STATUS_SUBMITTED, $productUuid]
            );
            $db->commit();
        } catch (Throwable $e) {
            $db->rollback();
            (new DailyLogger())->error('Failed creating design post: ' . $e->getMessage());
            flash_set('error', 'Unable to submit the design. Please try again.');
            redirect_to(BASE_URL . 'admin/edit.php?action=' . ACTION_NEW . '&design_id=' . rawurlencode($productUuid));
        }

        $mailRow = $db->fetchOne(
            <<<'SQL'
            SELECT
                u1.email AS designer_email,
                u1.username AS designer_username,
                u2.email AS reviewer_email,
                u2.username AS review_username,
                design_data.combination_id AS design_combination_id,
                design_data.serial_no AS design_serial_no,
                design_data.revision_no AS design_revision_no
            FROM post
            JOIN design_data ON design_data.uuid = post.design_id
            JOIN users u1 ON u1.uuid = post.created_by
            JOIN users u2 ON u2.uuid = post.reviewer_id
            WHERE post.uuid = ?
            LIMIT 1
SQL,
            's',
            [$postUuid]
        );

        if ($mailRow !== null) {
            $drawingNo = get_unique_product_generated_id($mailRow);
            $reviewUrl = BASE_URL . 'admin/review.php?action=' . ACTION_REVIEW . '&design_id=' . rawurlencode($productUuid);
            $subject = 'New design uploaded — Drawing No: ' . $drawingNo;
            $body = "Hi {$mailRow['review_username']},\n\n"
                . "A new design has been uploaded by {$mailRow['designer_username']} and is waiting for your review.\n\n"
                . "Drawing No: {$drawingNo}\n"
                . "Title: {$title}\n"
                . "Details: {$details}\n\n"
                . "Sign in to review and download the PDF:\n{$reviewUrl}\n\n"
                . "Thanks,\nSonakshi Industries";

            (new DailyLogger())->info($subject . ' [' . $postUuid . ']');
            (new EmailSender((string) $mailRow['reviewer_email'], $subject, $body, _EMAIL_HEADER))->send();
        }

        flash_set('success', 'Design uploaded and submitted for review.');
        redirect_to(BASE_URL . 'admin/file.php');
    }

    if ($formType === ACTION_EDIT) {
        $postUuid = trim((string) ($_POST['post_id'] ?? ''));
        $existingPost = get_post_with_design($db, $postUuid);
        if ($existingPost === null) {
            flash_set('error', 'Design submission not found.');
            redirect_to(BASE_URL . 'admin/file.php');
        }

        $fileToStore = (string) $existingPost['post_link'];
        $upload = uploadPdfFile($_FILES, generateUuidBasedOnTimestamp(), false);
        if (!$upload['ok']) {
            flash_set('error', (string) $upload['error']);
            redirect_to(BASE_URL . 'admin/edit.php?action=' . ACTION_EDIT . '&post_id=' . rawurlencode($postUuid));
        }
        if ($upload['filename'] !== null) {
            $fileToStore = $upload['filename'];
        }

        $db->execute(
            'UPDATE post SET title = ?, link = ?, details = ?, reviewer_id = ?, updated_on = ? WHERE uuid = ?',
            'ssssss',
            [$title, $fileToStore, $details, $reviewerId, $nowUtc, $postUuid]
        );

        (new DailyLogger())->info('Design post updated by ' . ($_SESSION['username'] ?? 'user') . ' [' . $postUuid . ']');
        flash_set('success', 'Design details updated.');
        redirect_to(BASE_URL . 'admin/file.php');
    }

    flash_set('error', 'Unsupported form action.');
    redirect_to(BASE_URL . 'admin/file.php');
}

/* --------------------------------------------------------------------------
 * Handle POST: Submit Review Comment & Status Transition (from review.php)
 * -------------------------------------------------------------------------- */
if (is_post() && isset($_POST['submit_review'])) {
    $designUuid = trim((string) ($_POST['design_uuid'] ?? ''));
    $postId = trim((string) ($_POST['post_id'] ?? ''));
    $returnUrl = BASE_URL . 'admin/review.php?action=' . ACTION_REVIEW . '&design_id=' . rawurlencode($designUuid);

    require_csrf($returnUrl);

    $reviewComment = trim((string) ($_POST['review_comment'] ?? ''));
    $designUniqueId = trim((string) ($_POST['design_unique_id'] ?? ''));
    $sendEmail = isset($_POST['send_email']);

    $statusKey = ($session_user_role === ROLE_DESIGNER)
        ? 0
        : (isset($_POST['reviewer_status']) && $_POST['reviewer_status'] !== '' ? (int) $_POST['reviewer_status'] : -1);

    if ($reviewComment === '') {
        flash_set('error', 'Please enter a review comment.');
        redirect_to($returnUrl);
    }

    if (!array_key_exists($statusKey, _REVIEWER_STATUS)) {
        flash_set('error', 'Please select a valid review status.');
        redirect_to($returnUrl);
    }

    $designRecord = get_product_details($db, $designUuid);
    if ($designRecord === null) {
        flash_set('error', 'Drawing record not found.');
        redirect_to(BASE_URL . 'admin/file.php');
    }

    if (in_array($designRecord['status'], [DWG_STATUS_APPROVED, DWG_STATUS_OBSOLETE], true)) {
        flash_set('warning', 'This drawing revision is already finalized and cannot be reviewed.');
        redirect_to($returnUrl);
    }

    $reviewUuid = generateUuidBasedOnTimestamp();
    $uploadedFile = '';

    if ($session_user_role === ROLE_DESIGNER || $session_user_role === ROLE_ADMIN) {
        $upload = uploadPdfFile($_FILES, $reviewUuid, false);
        if (!$upload['ok']) {
            flash_set('error', (string) $upload['error']);
            redirect_to($returnUrl);
        }
        $uploadedFile = (string) ($upload['filename'] ?? '');
    }

    $activeStatus = _REVIEWER_STATUS[$statusKey];

    $db->beginTransaction();
    try {
        $db->execute(
            'INSERT INTO reviews (uuid, description, link, status, created_by, created_on, design_unique_id, post_id) VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP(), ?, ?)',
            'sssssss',
            [$reviewUuid, $reviewComment, $uploadedFile, (string) $statusKey, $session_user_uuid, $designUniqueId, $postId]
        );
        $db->execute(
            'UPDATE design_data SET status = ? WHERE uuid = ?',
            'ss',
            [$activeStatus, $designUuid]
        );
        $db->execute(
            'UPDATE post SET updated_on = ? WHERE uuid = ?',
            'ss',
            [gmdate('Y-m-d H:i:s'), $postId]
        );
        $db->commit();
    } catch (Throwable $e) {
        $db->rollback();
        (new DailyLogger())->error('Failed saving review: ' . $e->getMessage());
        flash_set('error', 'Unable to save review. Please try again.');
        redirect_to($returnUrl);
    }

    $subject = 'Review comment received on Drawing No: ' . $designUniqueId;
    (new DailyLogger())->info($subject . ' -> ' . $activeStatus . ' [' . $reviewUuid . ']');

    if ($sendEmail) {
        $mailRow = $db->fetchOne(
            <<<'SQL'
            SELECT
                u1.email AS designer_email,
                u1.username AS designer_username,
                u2.email AS reviewer_email,
                u2.username AS review_username
            FROM reviews
            JOIN post ON post.uuid = reviews.post_id
            JOIN users u1 ON u1.uuid = post.created_by
            JOIN users u2 ON u2.uuid = ?
            WHERE reviews.uuid = ?
            LIMIT 1
SQL,
            'ss',
            [$session_user_uuid, $reviewUuid]
        );

        if ($mailRow !== null) {
            $body = "Hi {$mailRow['designer_username']},\n\n"
                . "A review update was posted on Drawing No: {$designUniqueId} by {$mailRow['review_username']}.\n\n"
                . "New Status: {$activeStatus}\n"
                . "Comment:\n{$reviewComment}\n\n"
                . "View full timeline & drawing in the portal:\n{$returnUrl}\n\n"
                . "Thanks,\nSonakshi Industries";

            (new EmailSender((string) $mailRow['designer_email'], $subject, $body, _EMAIL_HEADER))->send();
        }
    }

    flash_set('success', 'Review submitted — status updated to ' . $activeStatus . '.');
    redirect_to($returnUrl);
}
