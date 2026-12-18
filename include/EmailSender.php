<?php
/**
 * Hardened mail sender wrapper with CR/LF header-injection protection
 * and MAIL_ENABLED toggle for local development environments.
 */

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

class EmailSender
{
    private string $to;
    private string $subject;
    private string $message;
    private string $headers;

    public function __construct(string $to, string $subject, string $message, string $headers = '')
    {
        $this->to = $this->sanitizeSingleLine($to);
        $this->subject = $this->sanitizeSingleLine($subject);
        $this->message = $message;
        $this->headers = $headers !== '' ? $headers : (defined('_EMAIL_HEADER') ? _EMAIL_HEADER : '');
    }

    private function sanitizeSingleLine(string $value): string
    {
        return trim((string) preg_replace('/[\r\n]+/', ' ', $value));
    }

    public function send(): bool
    {
        if (!filter_var($this->to, FILTER_VALIDATE_EMAIL)) {
            if (class_exists('DailyLogger')) {
                (new DailyLogger())->error('Skipped mail to invalid recipient address.');
            }
            return false;
        }

        if (defined('MAIL_ENABLED') && !MAIL_ENABLED) {
            if (class_exists('DailyLogger')) {
                (new DailyLogger())->info('[MAIL_DISABLED] To: ' . $this->to . ' | Subject: ' . $this->subject);
            }
            return true;
        }

        $sent = @mail($this->to, $this->subject, $this->message, $this->headers);
        if (!$sent && class_exists('DailyLogger')) {
            (new DailyLogger())->error('mail() failed for recipient ' . $this->to . ' | Subject: ' . $this->subject);
        }
        return $sent;
    }
}
