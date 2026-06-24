<?php
/**
 * classes/StaffUser.php
 *
 * Represents a single row of the `staff_users` table. Replaces the
 * legacy single shared admin password with individual accounts.
 */

declare(strict_types=1);

namespace JosJobs;

class StaffUser
{
    public int $id;
    public string $username;
    public string $fullName;
    public string $role; // 'admin' | 'staff'
    public ?string $createdAt;

    public function __construct(
        int $id,
        string $username,
        string $fullName,
        string $role,
        ?string $createdAt = null
    ) {
        $this->id         = $id;
        $this->username    = $username;
        $this->fullName     = $fullName;
        $this->role         = $role;
        $this->createdAt    = $createdAt;
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['username'],
            (string) $row['full_name'],
            (string) $row['role'],
            $row['created_at'] ?? null
        );
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
