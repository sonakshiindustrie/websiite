<?php
/**
 * Hardened mysqli database wrapper using prepared statements exclusively.
 */

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

class Database
{
    private mysqli $connection;

    public function __construct()
    {
        $this->connect();
    }

    private function connect(): void
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $this->connection->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            if (class_exists('DailyLogger')) {
                (new DailyLogger())->error('Database connection failed: ' . $e->getMessage());
            }
            http_response_code(500);
            if (defined('APP_DEBUG') && APP_DEBUG) {
                exit('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
            }
            exit('Unable to connect to the database. Please contact the administrator.');
        }
    }

    /**
     * Execute a prepared SELECT query and return all rows as associative arrays.
     */
    public function fetchAll(string $sql, string $types = '', array $params = []): array
    {
        $stmt = $this->prepareAndExecute($sql, $types, $params);
        $result = $stmt->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $rows;
    }

    /**
     * Execute a prepared SELECT query and return the first row or null.
     */
    public function fetchOne(string $sql, string $types = '', array $params = []): ?array
    {
        $rows = $this->fetchAll($sql, $types, $params);
        return $rows[0] ?? null;
    }

    /**
     * Execute a prepared INSERT/UPDATE/DELETE query and return affected rows.
     */
    public function execute(string $sql, string $types = '', array $params = []): int
    {
        $stmt = $this->prepareAndExecute($sql, $types, $params);
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    private function prepareAndExecute(string $sql, string $types = '', array $params = []): mysqli_stmt
    {
        $stmt = $this->connection->prepare($sql);
        if ($types !== '' && !empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    public function beginTransaction(): void
    {
        $this->connection->begin_transaction();
    }

    public function commit(): void
    {
        $this->connection->commit();
    }

    public function rollback(): void
    {
        $this->connection->rollback();
    }

    public function getLastInsertId(): int
    {
        return (int) $this->connection->insert_id;
    }

    public function close(): void
    {
        if (isset($this->connection)) {
            $this->connection->close();
        }
    }
}
