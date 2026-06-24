<?php
/**
 * DatabaseTable.php
 *
 * Abstract base class for every table controller in the project
 * (JobController, CategoryController, ApplicantController, etc).
 * It owns the shared PDO connection and the generic find()/findAll()/
 * create()/update()/delete() machinery so that every concrete table
 * controller only has to declare its table name, primary key, and any
 * table-specific query logic it needs on top.
 *
 * This is the single place a database connection is opened anywhere
 * in the project - no other file is permitted to talk to PDO directly.
 */

declare(strict_types=1);

namespace JosJobs;

use PDO;
use PDOStatement;

abstract class DatabaseTable
{
    /** @var string Name of the table this controller manages */
    protected string $table;

    /** @var string Name of the table's primary key column */
    protected string $primaryKey = 'id';

    private static ?PDO $connection = null;

    /**
     * Lazily create (once) and return the shared PDO connection.
     */
    protected static function connection(): PDO
    {
        if (self::$connection === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                Config::DB_HOST,
                Config::DB_NAME,
                Config::DB_CHARSET
            );

            self::$connection = new PDO(
                $dsn,
                Config::DB_USER,
                Config::DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }

        return self::$connection;
    }

    /**
     * Allow tests (or alternate environments) to inject a pre-built
     * PDO instance instead of connecting to the configured database.
     */
    public static function setConnection(PDO $pdo): void
    {
        self::$connection = $pdo;
    }

    /**
     * Run a prepared statement and return it.
     *
     * @param array<int|string, mixed> $params
     */
    protected static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Public alias for query() - used in test setUp() methods to
     * truncate tables between test runs without going through a
     * controller. Not intended for production code.
     *
     * @param array<int|string, mixed> $params
     */
    public static function exec(string $sql, array $params = []): PDOStatement
    {
        return self::query($sql, $params);
    }

    /**
     * @param array<int|string, mixed> $params
     * @return array<int, array<string, mixed>>
     */
    protected static function fetchAllRows(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    /**
     * @param array<int|string, mixed> $params
     * @return array<string, mixed>|false
     */
    protected static function fetchOneRow(string $sql, array $params = []): array|false
    {
        return self::query($sql, $params)->fetch();
    }

    /**
     * Public convenience alias for fetchOneRow(), used in tests to
     * inspect raw database rows (e.g. to verify password hashing)
     * without going through a controller's typed entity layer.
     *
     * @param array<int|string, mixed> $params
     * @return array<string, mixed>|false
     */
    public static function fetchRow(string $sql, array $params = []): array|false
    {
        return self::fetchOneRow($sql, $params);
    }

    /**
     * @param array<int|string, mixed> $params
     */
    protected static function executeWrite(string $sql, array $params = []): int
    {
        $stmt   = self::query($sql, $params);
        $lastId = self::connection()->lastInsertId();
        return $lastId ? (int) $lastId : $stmt->rowCount();
    }

    // ============================================================
    // GENERIC CRUD — find / findAll / delete
    //
    // Concrete table controllers can use these directly, or override
    // them when they need joins/extra columns (e.g. JobController
    // joins category for the category name).
    // ============================================================

    /**
     * Find a single row by primary key. Returns the raw row array, or
     * null if not found. Concrete controllers typically wrap this in
     * their own find() that maps the array onto a typed object.
     *
     * @return array<string, mixed>|null
     */
    public function findRow(int $id): ?array
    {
        $row = self::fetchOneRow(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?",
            [$id]
        );
        return $row ?: null;
    }

    /**
     * Find every row in the table, optionally ordered.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAllRows(string $orderBy = ''): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($orderBy !== '') {
            $sql .= ' ORDER BY ' . $orderBy;
        }
        return self::fetchAllRows($sql);
    }

    /**
     * Delete a row by primary key.
     */
    public function delete(int $id): void
    {
        self::executeWrite(
            "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?",
            [$id]
        );
    }
}
