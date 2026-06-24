<?php
/**
 * classes/Auth.php
 *
 * Session-based authentication/authorisation helper. Handles both
 * staff (admin area) and client (client portal) logins. Passwords are
 * never stored or compared in plain text - password_hash()/
 * password_verify() are used throughout.
 */

declare(strict_types=1);

namespace JosJobs;

class Auth
{
    // ── STAFF ─────────────────────────────────────────────

    public static function attemptStaffLogin(string $username, string $password): bool
    {
        $staff = new StaffController();
        $row   = $staff->findRowByUsername($username);

        if ($row && password_verify($password, $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['staff_id']       = (int) $row['id'];
            $_SESSION['staff_username'] = $row['username'];
            $_SESSION['staff_name']     = $row['full_name'];
            $_SESSION['staff_role']     = $row['role'];
            return true;
        }

        return false;
    }

    public static function staffLogout(): void
    {
        unset($_SESSION['staff_id'], $_SESSION['staff_username'], $_SESSION['staff_name'], $_SESSION['staff_role']);
        session_regenerate_id(true);
    }

    public static function isStaffLoggedIn(): bool
    {
        return !empty($_SESSION['staff_id']);
    }

    public static function isAdmin(): bool
    {
        return self::isStaffLoggedIn() && ($_SESSION['staff_role'] ?? '') === 'admin';
    }

    public static function currentStaffId(): ?int
    {
        return self::isStaffLoggedIn() ? (int) $_SESSION['staff_id'] : null;
    }

    public static function currentStaffName(): ?string
    {
        return $_SESSION['staff_name'] ?? null;
    }

    /**
     * Redirect to the staff login page unless already authenticated.
     */
    public static function requireStaff(): void
    {
        if (!self::isStaffLoggedIn()) {
            header('Location: /public/admin/index.php?page=login');
            exit;
        }
    }

    /**
     * Redirect/deny unless the current staff member is an admin.
     */
    public static function requireAdmin(): void
    {
        self::requireStaff();
        if (!self::isAdmin()) {
            http_response_code(403);
            die('Access denied: administrator privileges are required for this page.');
        }
    }

    // ── CLIENTS ───────────────────────────────────────────

    public static function attemptClientLogin(string $email, string $password): bool
    {
        $clients = new ClientController();
        $row     = $clients->findRowByEmail($email);

        if ($row && password_verify($password, $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['client_id']      = (int) $row['id'];
            $_SESSION['client_company'] = $row['company_name'];
            $_SESSION['client_contact'] = $row['contact_name'];
            return true;
        }

        return false;
    }

    public static function clientLogout(): void
    {
        unset($_SESSION['client_id'], $_SESSION['client_company'], $_SESSION['client_contact']);
        session_regenerate_id(true);
    }

    public static function isClientLoggedIn(): bool
    {
        return !empty($_SESSION['client_id']);
    }

    public static function currentClientId(): ?int
    {
        return self::isClientLoggedIn() ? (int) $_SESSION['client_id'] : null;
    }

    public static function requireClient(): void
    {
        if (!self::isClientLoggedIn()) {
            header('Location: /public/client/index.php?page=login');
            exit;
        }
    }
}
