<?php
/**
 * classes/Applicant.php
 *
 * Represents a single row of the `applicants` table - a person who
 * has applied for a job via the public "Apply" form.
 */

declare(strict_types=1);

namespace JosJobs;

class Applicant
{
    public int $id;
    public ?string $name;
    public ?string $email;
    public ?string $details;
    public ?int $jobId;
    public ?string $cv;

    // Populated by joins where relevant - not a real column
    public ?string $jobTitle = null;

    public function __construct(
        int $id,
        ?string $name,
        ?string $email,
        ?string $details,
        ?int $jobId,
        ?string $cv,
        ?string $jobTitle = null
    ) {
        $this->id       = $id;
        $this->name      = $name;
        $this->email      = $email;
        $this->details    = $details;
        $this->jobId      = $jobId;
        $this->cv         = $cv;
        $this->jobTitle   = $jobTitle;
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            $row['name'] ?? null,
            $row['email'] ?? null,
            $row['details'] ?? null,
            isset($row['jobId']) ? (int) $row['jobId'] : null,
            $row['cv'] ?? null,
            $row['jobTitle'] ?? null
        );
    }
}
