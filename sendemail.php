<?php
/**
 * Legacy JSON mail endpoint (hardened) — retained for backwards compatibility.
 * New contact enquiries use /contact (contact.php).
 */

require_once __DIR__ . '/common/constants.php';

session_cache_limiter('nocache');
header('Expires: ' . gmdate('r', 0));
header('Content-Type: application/json; charset=UTF-8');

if (strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')) !== 'POST') {
    http_response_code(405);
    echo json_encode(['response' => 'error', 'message' => 'Method not allowed.']);
    exit;
}

$cleanSingleLine = static function ($val): string {
    return trim((string) preg_replace('/[\r\n]+/', ' ', strip_tags((string) $val)));
};

$to      = MAIL_ADMIN_TO;
$bcc     = MAIL_BCC;
$subject = $cleanSingleLine($_POST['subject'] ?? 'Website Enquiry');
$email   = $cleanSingleLine($_POST['email'] ?? '');
$phone   = $cleanSingleLine($_POST['phone'] ?? '');
$name    = $cleanSingleLine($_POST['name'] ?? '');
$rawMsg  = trim((string) ($_POST['message'] ?? ''));

if ($name === '') {
    echo json_encode(['response' => 'error', 'empty' => 'name', 'message' => '<strong>Error!</strong>&nbsp; Name is required.']);
    exit;
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['response' => 'error', 'empty' => 'email', 'message' => '<strong>Error!</strong>&nbsp; Please provide a valid email address.']);
    exit;
}

if ($rawMsg === '') {
    echo json_encode(['response' => 'error', 'empty' => 'message', 'message' => '<strong>Error!</strong>&nbsp; Message body is required.']);
    exit;
}

if ($subject === '') {
    $subject = 'Website Contact Enquiry';
}

$headers  = 'From: Sonakshi Industries <' . MAIL_FROM . ">\r\n";
$headers .= 'Reply-To: ' . $email . "\r\n";
if ($bcc !== '') {
    $headers .= 'Bcc: ' . $bcc . "\r\n";
}
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$body = "New Contact Enquiry — Sonakshi Industries\n"
    . "-----------------------------------------\n"
    . "Name: {$name}\n"
    . "Email: {$email}\n"
    . "Phone: {$phone}\n"
    . "Subject: {$subject}\n\n"
    . "Message:\n{$rawMsg}\n";

$sent = MAIL_ENABLED ? @mail($to, $subject, $body, $headers) : true;
if ($sent) {
    $result = ['response' => 'success', 'message' => '<strong>Thank You!</strong>&nbsp; Your message has been delivered.'];
} else {
    $result = ['response' => 'error', 'message' => '<strong>Error!</strong>&nbsp; Unable to send email right now.'];
}

echo json_encode($result);
exit;
