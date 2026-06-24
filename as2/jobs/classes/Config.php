<?php
/**
 * classes/Config.php
 *
 * Single source of truth for site-wide configuration. Every class and
 * template that needs the database credentials, site name, or any
 * other project-wide constant reads it from here - nothing is
 * hardcoded anywhere else, so the whole site can be repointed at a
 * different database/host by editing this one file.
 */

declare(strict_types=1);

namespace JosJobs;

class Config
{
    // ── Database ──────────────────────────────────────────
    public const DB_HOST    = 'mysql';
    public const DB_NAME    = 'job';
    public const DB_USER    = 'student';
    public const DB_PASS    = 'student';
    public const DB_CHARSET = 'utf8mb4';

    // ── Site ──────────────────────────────────────────────
    public const SITE_NAME  = "Jo's Jobs";
    public const SITE_EMAIL = 'info@josjobs.co.uk';
    public const SITE_PHONE = '01604 000 000';

    // ── Behaviour ─────────────────────────────────────────
    public const JOBS_PER_PAGE      = 10;
    public const CLOSING_SOON_COUNT = 5;
    public const CV_UPLOAD_DIR      = __DIR__ . '/../public/cvs/';
    public const CV_MAX_BYTES       = 5 * 1024 * 1024; // 5MB
    public const CV_ALLOWED_EXT     = ['pdf', 'doc', 'docx'];
}
