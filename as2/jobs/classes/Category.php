<?php
/**
 * classes/Category.php
 *
 * Represents a single row of the `category` table. Carries both the
 * data shape (id, name, jobCount) AND is constructed directly from a
 * database row by CategoryController - keeping this project's classes
 * one-file-per-concept rather than splitting entity/controller across
 * two separate files.
 */

declare(strict_types=1);

namespace JosJobs;

class Category
{
    public int $id;
    public string $name;
    public int $jobCount;

    public function __construct(int $id, string $name, int $jobCount = 0)
    {
        $this->id       = $id;
        $this->name     = $name;
        $this->jobCount = $jobCount;
    }

    /**
     * Build a Category from a raw associative database row.
     *
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['name'],
            (int) ($row['jobCount'] ?? 0)
        );
    }
}
