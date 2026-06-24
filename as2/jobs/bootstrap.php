<?php
/**
 * bootstrap.php
 *
 * The one piece of "setup" code shared by every entry-point file
 * (public/index.php, public/it.php, public/admin/index.php, etc).
 * Starts the session, registers the autoloader, and loads the global
 * helper functions and loadTemplate() helper. Every entry file's very
 * first line is `require_once __DIR__ . '/../bootstrap.php';` (or
 * '/../../bootstrap.php' from one level deeper) - nothing else in the
 * project repeats this setup code.
 */

declare(strict_types=1);

if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    session_start();
}

// if (session_status() === PHP_SESSION_NONE) {
//     ini_set('session.cookie_httponly', '1');
//     ini_set('session.use_strict_mode', '1');
//     session_start();
// }

require_once __DIR__ . '/autoload.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/loadTemplate.php';
