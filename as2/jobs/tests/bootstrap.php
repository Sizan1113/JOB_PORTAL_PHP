<?php
/**
 * tests/bootstrap.php
 *
 * PHPUnit bootstrap. Registers the project autoloader, starts a
 * session, and swaps the real MySQL connection for an in-memory
 * SQLite database matching the project schema so tests run fast and
 * in isolation without touching real data.
 *
 * NOW() and CURDATE() are registered as SQLite user-defined functions
 * so the production SQL strings (which target MySQL) work without any
 * modification under test.
 */

declare(strict_types=1);

ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_id('phpunit-test-session');
    session_start();
}

// Same autoloader the live application uses in bootstrap.php
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../functions.php';

use JosJobs\DatabaseTable;

// ── In-memory SQLite DB ─────────────────────────────────────────────
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// MySQL functions not built into SQLite - registered as shims so
// production SQL runs unmodified against the test DB.
$pdo->sqliteCreateFunction('NOW',    fn () => date('Y-m-d H:i:s'), 0);
$pdo->sqliteCreateFunction('CURDATE', fn () => date('Y-m-d'), 0);

$pdo->exec('
    CREATE TABLE category (
        id   INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT
    )
');

$pdo->exec('
    CREATE TABLE job (
        id          INTEGER PRIMARY KEY AUTOINCREMENT,
        title       TEXT,
        description TEXT,
        salary      TEXT,
        closingDate TEXT,
        categoryId  INTEGER,
        location    TEXT,
        isArchived  INTEGER DEFAULT 0,
        archivedAt  TEXT,
        clientId    INTEGER,
        createdAt   TEXT DEFAULT CURRENT_TIMESTAMP
    )
');

$pdo->exec('
    CREATE TABLE applicants (
        id      INTEGER PRIMARY KEY AUTOINCREMENT,
        name    TEXT,
        email   TEXT,
        details TEXT,
        jobId   INTEGER,
        cv      TEXT
    )
');

$pdo->exec('
    CREATE TABLE staff_users (
        id            INTEGER PRIMARY KEY AUTOINCREMENT,
        username      TEXT UNIQUE,
        password_hash TEXT,
        full_name     TEXT,
        role          TEXT DEFAULT "staff",
        created_at    TEXT DEFAULT CURRENT_TIMESTAMP
    )
');

$pdo->exec('
    CREATE TABLE clients (
        id            INTEGER PRIMARY KEY AUTOINCREMENT,
        company_name  TEXT,
        contact_name  TEXT,
        email         TEXT UNIQUE,
        password_hash TEXT,
        phone         TEXT,
        created_at    TEXT DEFAULT CURRENT_TIMESTAMP
    )
');

$pdo->exec('
    CREATE TABLE enquiries (
        id           INTEGER PRIMARY KEY AUTOINCREMENT,
        first_name   TEXT,
        surname      TEXT,
        email        TEXT,
        telephone    TEXT,
        enquiry_text TEXT,
        status       TEXT DEFAULT "new",
        assigned_to  INTEGER,
        completed_at TEXT,
        created_at   TEXT DEFAULT CURRENT_TIMESTAMP
    )
');

DatabaseTable::setConnection($pdo);
