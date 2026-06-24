<?php
/**
 * controller/clientController.php
 *
 * Table controller for the `clients` table - companies who can log in
 * to a restricted client portal to post jobs and view applicants for
 * those jobs only.
 */

declare(strict_types=1);

namespace JosJobs;

class ClientController extends DatabaseTable
{
    protected string $table      = 'clients';
    protected string $primaryKey = 'id';

    public function find(int $id): ?Client
    {
        $row = self::fetchOneRow('SELECT * FROM clients WHERE id = ?', [$id]);
        return $row ? Client::fromRow($row) : null;
    }

    public function findByEmail(string $email): ?Client
    {
        $row = $this->findRowByEmail($email);
        return $row ? Client::fromRow($row) : null;
    }

    /**
     * Raw-row lookup by email - used by Auth so it can read
     * password_hash directly without exposing it on the Client entity.
     *
     * @return array<string, mixed>|null
     */
    public function findRowByEmail(string $email): ?array
    {
        $row = self::fetchOneRow('SELECT * FROM clients WHERE email = ?', [$email]);
        return $row ?: null;
    }

    /**
     * @return Client[]
     */
    public function findAll(): array
    {
        $rows = self::fetchAllRows(
            'SELECT c.*, (SELECT COUNT(*) FROM job j WHERE j.clientId = c.id) AS jobCount
             FROM clients c
             ORDER BY c.created_at DESC'
        );
        return array_map(fn (array $row) => Client::fromRow($row), $rows);
    }

    public function emailExists(string $email): bool
    {
        return self::fetchOneRow('SELECT id FROM clients WHERE email = ?', [$email]) !== false;
    }

    /**
     * @param array{companyName:string, contactName:string, email:string, phone:string, password:string} $data
     */
    public function create(array $data): int
    {
        return self::executeWrite(
            'INSERT INTO clients (company_name, contact_name, email, phone, password_hash, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())',
            [
                $data['companyName'],
                $data['contactName'],
                $data['email'],
                $data['phone'],
                password_hash($data['password'], PASSWORD_BCRYPT),
            ]
        );
    }
}
