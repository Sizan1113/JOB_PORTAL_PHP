<?php
/**
 * classes/Enquiry.php
 *
 * Represents a single row of the `enquiries` table - submitted via
 * the public Contact page and worked through to completion by staff.
 */

declare(strict_types=1);

namespace JosJobs;

class Enquiry
{
    public int $id;
    public string $firstName;
    public string $surname;
    public string $email;
    public ?string $telephone;
    public string $enquiryText;
    public string $status; // 'new' | 'open' | 'completed'
    public ?int $assignedTo;
    public ?string $completedAt;
    public ?string $createdAt;

    // Populated by joins where relevant - not a real column
    public ?string $assignedStaffName = null;

    public function __construct(
        int $id,
        string $firstName,
        string $surname,
        string $email,
        ?string $telephone,
        string $enquiryText,
        string $status,
        ?int $assignedTo = null,
        ?string $completedAt = null,
        ?string $createdAt = null,
        ?string $assignedStaffName = null
    ) {
        $this->id                  = $id;
        $this->firstName            = $firstName;
        $this->surname              = $surname;
        $this->email                = $email;
        $this->telephone            = $telephone;
        $this->enquiryText          = $enquiryText;
        $this->status               = $status;
        $this->assignedTo           = $assignedTo;
        $this->completedAt          = $completedAt;
        $this->createdAt            = $createdAt;
        $this->assignedStaffName    = $assignedStaffName;
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['first_name'],
            (string) $row['surname'],
            (string) $row['email'],
            $row['telephone'] ?? null,
            (string) $row['enquiry_text'],
            (string) $row['status'],
            isset($row['assigned_to']) ? (int) $row['assigned_to'] : null,
            $row['completed_at'] ?? null,
            $row['created_at'] ?? null,
            $row['assignedStaffName'] ?? null
        );
    }

    public function fullName(): string
    {
        return trim($this->firstName . ' ' . $this->surname);
    }
}
