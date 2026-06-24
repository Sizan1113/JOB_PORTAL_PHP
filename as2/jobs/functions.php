<?php
/**
 * functions.php
 *
 * Small, project-wide helper functions used directly inside templates.
 * Kept deliberately tiny - anything more substantial belongs in a
 * class instead. Loaded once by index.php (autoloaded classes don't
 * cover plain functions, so this file is require'd explicitly).
 */

declare(strict_types=1);

/**
 * Escape a value for safe HTML output. Short name (e()) because it is
 * used constantly inside every template.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Re-populate a form field from a previous failed submission, falling
 * back to an existing value (e.g. when editing a record) and finally
 * to an empty string. Keeps templates free of repeated
 * `$_POST['x'] ?? $entity->x ?? ''` chains.
 */
function old(string $field, mixed $fallback = ''): string
{
    if (isset($_POST[$field]) && is_string($_POST[$field])) {
        return $_POST[$field];
    }
    return (string) $fallback;
}

/**
 * Format a date string (or null) for display, with a sensible
 * fallback when no date is available.
 */
function formatDate(?string $date, string $format = 'd/m/Y'): string
{
    if (!$date) {
        return '—';
    }
    $timestamp = strtotime($date);
    return $timestamp ? date($format, $timestamp) : '—';
}

/**
 * Build a query string from the current $_GET array, overriding or
 * adding the given keys. Used by pagination links so filters survive
 * page changes without each template re-implementing this.
 *
 * @param array<string, mixed> $overrides
 */
function buildQueryString(array $overrides = []): string
{
    $params = array_merge($_GET, $overrides);
    $params = array_filter($params, static fn ($v) => $v !== null && $v !== '');
    return http_build_query($params);
}
