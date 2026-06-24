<?php
/**
 * controller/staffController.php
 *
 * Table controller for the `staff_users` table - replaces the legacy
 * single shared "letmein" admin password with individually managed
 * accounts, each with their own bcrypt-hashed password.
 */

declare(strict_types=1);

namespace JosJobs;

class StaffController extends DatabaseTable
{
    protected string $table      = 'staff_users';
    protected string $primaryKey = 'id';

    public function find(int $id): ?StaffUser
    {
        $row = self::fetchOneRow('SELECT * FROM staff_users WHERE id = ?', [$id]);
        return $row ? StaffUser::fromRow($row) : null;
    }

    public function findByUsername(string $username): ?StaffUser
    {
        $row = $this->findRowByUsername($username);
        return $row ? StaffUser::fromRow($row) : null;
    }

    /**
     * Raw-row lookup by username - used by Auth so it can read
     * password_hash directly without exposing it on the StaffUser
     * entity itself.
     *
     * @return array<string, mixed>|null
     */
    public function findRowByUsername(string $username): ?array
    {
        $row = self::fetchOneRow('SELECT * FROM staff_users WHERE username = ?', [$username]);
        return $row ?: null;
    }

    /**
     * @return StaffUser[]
     */
    public function findAll(): array
    {
        $rows = self::fetchAllRows('SELECT * FROM staff_users ORDER BY full_name ASC');
        return array_map(fn (array $row) => StaffUser::fromRow($row), $rows);
    }

    public function usernameExists(string $username, ?int $excludingId = null): bool
    {
        if ($excludingId !== null) {
            $row = self::fetchOneRow(
                'SELECT id FROM staff_users WHERE username = ? AND id != ?',
                [$username, $excludingId]
            );
        } else {
            $row = self::fetchOneRow('SELECT id FROM staff_users WHERE username = ?', [$username]);
        }
        return $row !== false;
    }

    /**
     * @param array{username:string, fullName:string, role:string, password:string} $data
     */
    public function create(array $data): int
    {
        return self::executeWrite(
            'INSERT INTO staff_users (username, password_hash, full_name, role, created_at)
             VALUES (?, ?, ?, ?, NOW())',
            [
                $data['username'],
                password_hash($data['password'], PASSWORD_BCRYPT),
                $data['fullName'],
                $data['role'],
            ]
        );
    }

    /**
     * Update a staff user. If 'password' is empty, the existing
     * password hash is left untouched.
     *
     * @param array{fullName:string, role:string, password?:string} $data
     */
    public function update(int $id, array $data): void
    {
        if (!empty($data['password'])) {
            self::executeWrite(
                'UPDATE staff_users SET full_name = ?, role = ?, password_hash = ? WHERE id = ?',
                [$data['fullName'], $data['role'], password_hash($data['password'], PASSWORD_BCRYPT), $id]
            );
        } else {
            self::executeWrite(
                'UPDATE staff_users SET full_name = ?, role = ? WHERE id = ?',
                [$data['fullName'], $data['role'], $id]
            );
        }
    }
}
