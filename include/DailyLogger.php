<?php
/**
 * Daily rotating file logger using portable relative directory resolution.
 */

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

class DailyLogger
{
    private string $logDirectory;

    public function __construct(?string $logDirectory = null)
    {
        $defaultDir = defined('_LOG_DIR')
            ? _LOG_DIR
            : (realpath(__DIR__ . '/../admin') ?: (__DIR__ . '/../admin')) . DIRECTORY_SEPARATOR . 'logs';
        $this->logDirectory = rtrim($logDirectory ?: $defaultDir, '/\\');

        if (!is_dir($this->logDirectory)) {
            @mkdir($this->logDirectory, 0755, true);
        }
    }

    private function getLogFilePath(): string
    {
        return $this->logDirectory . DIRECTORY_SEPARATOR . 'log_' . date('Y-m-d') . '.log';
    }

    private function writeLog(string $level, string $message): void
    {
        $cleanMessage = trim(preg_replace('/[\r\n]+/', ' ', $message));
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] [$level] $cleanMessage" . PHP_EOL;
        @file_put_contents($this->getLogFilePath(), $logEntry, FILE_APPEND | LOCK_EX);
    }

    public function info(string $message): void
    {
        $this->writeLog('INFO', $message);
    }

    public function error(string $message): void
    {
        $this->writeLog('ERROR', $message);
    }

    public function debug(string $message): void
    {
        $this->writeLog('DEBUG', $message);
    }
}
