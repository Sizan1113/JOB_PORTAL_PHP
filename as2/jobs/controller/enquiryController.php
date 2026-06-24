<?php
/**
 * controller/enquiryController.php
 *
 * Table controller for the `enquiries` table - submitted via the
 * public Contact page and worked through to completion by staff
 * (Jo's requirement #10).
 */

declare(strict_types=1);

namespace JosJobs;

class EnquiryController extends DatabaseTable
{
    protected string $table      = 'enquiries';
    protected string $primaryKey = 'id';

    public function find(int $id): ?Enquiry
    {
        $row = self::fetchOneRow(
            'SELECT e.*, s.full_name AS assignedStaffName
             FROM enquiries e
             LEFT JOIN staff_users s ON e.assigned_to = s.id
             WHERE e.id = ?',
            [$id]
        );
        return $row ? Enquiry::fromRow($row) : null;
    }

    /**
     * @param array{status?:string} $filters
     * @return Enquiry[]
     */
    public function findAll(array $filters = []): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['status'])) {
            $where[]  = 'e.status = ?';
            $params[] = $filters['status'];
        }

        $sql = 'SELECT e.*, s.full_name AS assignedStaffName
                FROM enquiries e
                LEFT JOIN staff_users s ON e.assigned_to = s.id';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY e.created_at DESC';

        $rows = self::fetchAllRows($sql, $params);

        return array_map(fn (array $row) => Enquiry::fromRow($row), $rows);
    }

    /**
     * @param array{firstName:string, surname:string, email:string, telephone:string, enquiryText:string} $data
     */
    public function create(array $data): int
    {
        return self::executeWrite(
            "INSERT INTO enquiries (first_name, surname, email, telephone, enquiry_text, status, created_at)
             VALUES (?, ?, ?, ?, ?, 'new', NOW())",
            [
                $data['firstName'],
                $data['surname'],
                $data['email'],
                $data['telephone'],
                $data['enquiryText'],
            ]
        );
    }

    public function markOpen(int $id, int $staffId): void
    {
        self::executeWrite(
            "UPDATE enquiries SET status = 'open', assigned_to = ? WHERE id = ?",
            [$staffId, $id]
        );
    }

    public function markComplete(int $id, int $staffId): void
    {
        self::executeWrite(
            "UPDATE enquiries SET status = 'completed', assigned_to = ?, completed_at = NOW() WHERE id = ?",
            [$staffId, $id]
        );
    }
}
