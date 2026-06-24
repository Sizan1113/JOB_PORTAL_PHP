<?php
/**
 * classes/Csrf.php
 *
 * Cross-Site Request Forgery protection. One token is stored per
 * session and reused for every form; templates call Csrf::field() to
 * print the hidden input, controllers call Csrf::verify() before
 * processing any POST request.
 */

declare(strict_types=1);

namespace JosJobs;

class Csrf
{
    private const SESSION_KEY = 'csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Render a hidden <input> ready to drop inside any <form>.
     */
    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(self::token()) . '">';
    }

    /**
     * Verify the token submitted with $_POST matches the session
     * token. Halts execution with a 403 response if it does not.
     */
    public static function verify(): void
    {
        $submitted = $_POST['csrf_token'] ?? '';
        if (!is_string($submitted) || !hash_equals(self::token(), $submitted)) {
            http_response_code(403);
            die('Security check failed (invalid CSRF token). Please go back and try again.');
        }
    }
}
