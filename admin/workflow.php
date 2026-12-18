<?php
/**
 * Handles revision reopen workflow (APPROVED -> OBSOLETE + new R+1 as STARTED).
 * Strictly POST + authenticated staff + CSRF protected + transactional.
 */

require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/class.dbconnection.php';
require_once __DIR__ . '/../include/apputils.php';
require_once __DIR__ . '/../include/EmailSender.php';
require_once __DIR__ . '/../include/DailyLogger.php';

boot_session();
require_staff();

$redirectUrl = BASE_URL . 'admin/drawing-number.php';

if (!is_post()) {
    redirect_to($redirectUrl);
}

require_csrf($redirectUrl);

$action = trim((string) ($_POST['action'] ?? ''));
if ($action !== ACTION_REOPEN) {
    flash_set('error', 'Invalid workflow action.');
    redirect_to($redirectUrl);
}

$designUuid = trim((string) ($_POST['design_id'] ?? ''));
$reason = trim((string) ($_POST['description'] ?? ''));

if ($designUuid === '' || $reason === '') {
    flash_set('error', 'Please provide a reason for reopening this drawing.');
    redirect_to($redirectUrl);
}

$db = new Database();

try {
    $db->beginTransaction();

    $existingChild = $db->fetchOne(
        'SELECT uuid FROM design_data WHERE parent_id = ? LIMIT 1',
        's',
        [$designUuid]
    );
    if ($existingChild !== null) {
        $db->rollback();
        $db->close();
        flash_set('warning', 'This drawing revision has already been reopened.');
        redirect_to($redirectUrl);
    }

    $design = $db->fetchOne(
        'SELECT * FROM design_data WHERE uuid = ? LIMIT 1 FOR UPDATE',
        's',
        [$designUuid]
    );

    if ($design === null) {
        $db->rollback();
        $db->close();
        flash_set('error', 'Drawing record not found.');
        redirect_to($redirectUrl);
    }

    if ($design['status'] !== DWG_STATUS_APPROVED) {
        $db->rollback();
        $db->close();
        flash_set('warning', 'Only approved drawings can be reopened for a new revision.');
        redirect_to($redirectUrl);
    }

    $newRevisionNo = (int) $design['revision_no'] + 1;
    $newUuid = generateUuidBasedOnTimestamp();

    $db->execute(
        'UPDATE design_data SET status = ? WHERE uuid = ?',
        'ss',
        [DWG_STATUS_OBSOLETE, $design['uuid']]
    );

    $db->execute(
        'INSERT INTO design_data (uuid, combination_id, serial_no, revision_no, description, dwg_type, product_group, product_category, product_source, dwg_sheet_size, company_name, created_by, created_on, status, parent_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP(), ?, ?)',
        'sssissssssssss',
        [
            $newUuid,
            (string) $design['combination_id'],
            (string) $design['serial_no'],
            $newRevisionNo,
            $reason,
            (string) $design['dwg_type'],
            (string) $design['product_group'],
            (string) $design['product_category'],
            (string) $design['product_source'],
            (string) $design['dwg_sheet_size'],
            (string) $design['company_name'],
            (string) $design['created_by'],
            DWG_STATUS_STARTED,
            (string) $design['uuid'],
        ]
    );

    $db->commit();
} catch (Throwable $e) {
    $db->rollback();
    $db->close();
    (new DailyLogger())->error('Failed reopening drawing [' . $designUuid . ']: ' . $e->getMessage());
    flash_set('error', 'Unable to reopen drawing. Please try again.');
    redirect_to($redirectUrl);
}

$db->close();

$newDrawingNo = $design['combination_id'] . $design['serial_no'] . '-R' . $newRevisionNo;
$logMessage = 'New revision request ' . $newDrawingNo . ' by ' . ($_SESSION['username'] ?? 'user') . ' [' . $newUuid . ']';
(new DailyLogger())->info($logMessage);

$emailBody = "New Revision Request: {$newDrawingNo}\n"
    . "Requested by: " . ($_SESSION['username'] ?? 'Staff') . "\n\n"
    . "Reason:\n{$reason}\n\n"
    . "Sign in to view details:\n" . BASE_URL . "admin/drawing-number.php\n\n"
    . "Thanks,\nSonakshi Industries";

(new EmailSender(MAIL_ADMIN_TO, 'New Revision Request: ' . $newDrawingNo, $emailBody, _EMAIL_HEADER))->send();

flash_set('success', 'Drawing reopened as ' . $newDrawingNo . '. Previous revision marked OBSOLETE.');
redirect_to($redirectUrl);
