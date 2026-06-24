<?php
/**
 * classes/Client.php
 *
 * Represents a single row of the `clients` table - a company that can
 * log into a restricted portal to post jobs and view applicants for
 * those jobs only.
 */

declare(strict_types=1);

namespace JosJobs;

class Client
{
    public int $id;
    public string $companyName;
    public string $contactName;
    public string $email;
    public ?string $phone;
    public ?string $createdAt;
    public int $jobCount;

    public function __construct(
        int $id,
        string $companyName,
        string $contactName,
        string $email,
        ?string $phone = null,
        ?string $createdAt = null,
        int $jobCount = 0
    ) {
        $this->id            = $id;
        $this->companyName    = $companyName;
        $this->contactName     = $contactName;
        $this->email            = $email;
        $this->phone            = $phone;
        $this->createdAt        = $createdAt;
        $this->jobCount         = $jobCount;
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['company_name'],
            (string) $row['contact_name'],
            (string) $row['email'],
            $row['phone'] ?? null,
            $row['created_at'] ?? null,
            (int) ($row['jobCount'] ?? 0)
        );
    }
}
