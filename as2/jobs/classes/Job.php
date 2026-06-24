<?php
/**
 * classes/Job.php
 *
 * Represents a single row of the `job` table.
 */

declare(strict_types=1);

namespace JosJobs;

class Job
{
    public int $id;
    public string $title;
    public string $description;
    public string $salary;
    public ?string $closingDate;
    public int $categoryId;
    public string $location;
    public int $isArchived;
    public ?string $archivedAt;
    public ?int $clientId;
    public ?string $createdAt;

    // Populated by joins where relevant - not a real column
    public ?string $categoryName = null;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $salary,
        ?string $closingDate,
        int $categoryId,
        string $location,
        int $isArchived = 0,
        ?string $archivedAt = null,
        ?int $clientId = null,
        ?string $createdAt = null,
        ?string $categoryName = null
    ) {
        $this->id           = $id;
        $this->title         = $title;
        $this->description   = $description;
        $this->salary        = $salary;
        $this->closingDate   = $closingDate;
        $this->categoryId    = $categoryId;
        $this->location       = $location;
        $this->isArchived     = $isArchived;
        $this->archivedAt     = $archivedAt;
        $this->clientId       = $clientId;
        $this->createdAt      = $createdAt;
        $this->categoryName   = $categoryName;
    }

    /**
     * Build a Job from a raw associative database row.
     *
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['title'],
            (string) $row['description'],
            (string) ($row['salary'] ?? ''),
            $row['closingDate'] ?? null,
            (int) $row['categoryId'],
            (string) ($row['location'] ?? ''),
            (int) ($row['isArchived'] ?? 0),
            $row['archivedAt'] ?? null,
            isset($row['clientId']) ? (int) $row['clientId'] : null,
            $row['createdAt'] ?? null,
            $row['categoryName'] ?? null
        );
    }

    public function isOwnedBy(int $clientId): bool
    {
        return $this->clientId === $clientId;
    }

    public function isOpen(): bool
    {
        if ($this->isArchived) {
            return false;
        }
        if (!$this->closingDate) {
            return true;
        }
        return strtotime($this->closingDate) >= strtotime('today');
    }
}
