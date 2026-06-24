<?php
/**
 * controller/jobController.php
 *
 * Table controller for the `job` table. Every query touching this
 * table lives here - find(), findAll(), create(), update(), archive(),
 * restore(), delete(), and the search/filter logic used by both the
 * public category pages (it.php/hr.php/sales.php/category.php) and
 * the admin job list.
 */

declare(strict_types=1);

namespace JosJobs;

class JobController extends DatabaseTable
{
    protected string $table      = 'job';
    protected string $primaryKey = 'id';

    /**
     * Find a single job by id, joined with its category name.
     */
    public function find(int $id): ?Job
    {
        $row = self::fetchOneRow(
            'SELECT j.*, c.name AS categoryName
             FROM job j
             LEFT JOIN category c ON j.categoryId = c.id
             WHERE j.id = ?',
            [$id]
        );

        return $row ? Job::fromRow($row) : null;
    }

    /**
     * Find every job matching the given filters.
     *
     * @param array{categoryId?:int, categoryName?:string, archived?:bool,
     *              activeOnly?:bool, titleSearch?:string,
     *              locationSearch?:string, clientId?:int,
     *              excludeCategoryNames?:string[], orderBy?:string,
     *              limit?:int, offset?:int} $filters
     * @return Job[]
     */
    public function findAll(array $filters = []): array
    {
        [$where, $params] = $this->buildWhere($filters);

        $sql = 'SELECT j.*, c.name AS categoryName
                FROM job j
                LEFT JOIN category c ON j.categoryId = c.id';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY ' . ($filters['orderBy'] ?? 'j.createdAt DESC');

        if (!empty($filters['limit'])) {
            $sql .= ' LIMIT ' . (int) $filters['limit'];
            if (!empty($filters['offset'])) {
                $sql .= ' OFFSET ' . (int) $filters['offset'];
            }
        }

        $rows = self::fetchAllRows($sql, $params);

        return array_map(fn (array $row) => Job::fromRow($row), $rows);
    }

    /**
     * Count jobs matching the same filter set as findAll() (used for
     * pagination).
     *
     * @param array{categoryId?:int, categoryName?:string, activeOnly?:bool,
     *              titleSearch?:string, locationSearch?:string,
     *              excludeCategoryNames?:string[]} $filters
     */
    public function count(array $filters = []): int
    {
        [$where, $params] = $this->buildWhere($filters);

        $sql = 'SELECT COUNT(*) AS total FROM job j LEFT JOIN category c ON j.categoryId = c.id';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        return (int) self::fetchOneRow($sql, $params)['total'];
    }

    /**
     * Shared WHERE-clause builder used by both findAll() and count()
     * so the two never drift out of sync with each other.
     *
     * @param array<string, mixed> $filters
     * @return array{0: string[], 1: array<int, mixed>}
     */
    private function buildWhere(array $filters): array
    {
        $where  = [];
        $params = [];

        if (array_key_exists('archived', $filters)) {
            $where[]  = 'j.isArchived = ?';
            $params[] = $filters['archived'] ? 1 : 0;
        }

        if (!empty($filters['activeOnly'])) {
            $where[] = 'j.isArchived = 0';
            $where[] = 'j.closingDate >= CURDATE()';
        }

        if (!empty($filters['categoryId'])) {
            $where[]  = 'j.categoryId = ?';
            $params[] = (int) $filters['categoryId'];
        }

        if (!empty($filters['categoryName'])) {
            $where[]  = 'c.name = ?';
            $params[] = $filters['categoryName'];
        }

        // Used by the generic category.php page: any job whose
        // category name is NOT one of the fixed pages (IT/HR/Sales),
        // so every category is reachable without hardcoding new ones.
        if (!empty($filters['excludeCategoryNames'])) {
            $placeholders = implode(',', array_fill(0, count($filters['excludeCategoryNames']), '?'));
            $where[]       = "c.name NOT IN ($placeholders)";
            foreach ($filters['excludeCategoryNames'] as $name) {
                $params[] = $name;
            }
        }

        if (!empty($filters['clientId'])) {
            $where[]  = 'j.clientId = ?';
            $params[] = (int) $filters['clientId'];
        }

        if (!empty($filters['titleSearch'])) {
            $where[]  = 'j.title LIKE ?';
            $params[] = '%' . $filters['titleSearch'] . '%';
        }

        if (!empty($filters['locationSearch'])) {
            $where[]  = 'j.location LIKE ?';
            $params[] = '%' . $filters['locationSearch'] . '%';
        }

        return [$where, $params];
    }

    /**
     * Insert a new job row. Returns the new job id.
     *
     * @param array{title:string, description:string, salary:string,
     *              closingDate:string, categoryId:int, location:string,
     *              clientId?:int|null} $data
     */
    public function create(array $data): int
    {
        return self::executeWrite(
            'INSERT INTO job (title, description, salary, closingDate, categoryId, location, isArchived, clientId, createdAt)
             VALUES (?, ?, ?, ?, ?, ?, 0, ?, NOW())',
            [
                $data['title'],
                $data['description'],
                $data['salary'],
                $data['closingDate'],
                $data['categoryId'],
                $data['location'],
                $data['clientId'] ?? null,
            ]
        );
    }

    /**
     * Update an existing job row.
     *
     * @param array{title:string, description:string, salary:string,
     *              closingDate:string, categoryId:int, location:string} $data
     */
    public function update(int $id, array $data): void
    {
        self::executeWrite(
            'UPDATE job
             SET title = ?, description = ?, salary = ?, closingDate = ?, categoryId = ?, location = ?
             WHERE id = ?',
            [
                $data['title'],
                $data['description'],
                $data['salary'],
                $data['closingDate'],
                $data['categoryId'],
                $data['location'],
                $id,
            ]
        );
    }

    public function archive(int $id): void
    {
        self::executeWrite('UPDATE job SET isArchived = 1, archivedAt = NOW() WHERE id = ?', [$id]);
    }

    public function restore(int $id): void
    {
        self::executeWrite('UPDATE job SET isArchived = 0, archivedAt = NULL WHERE id = ?', [$id]);
    }

    /**
     * Jobs whose closing date is soonest (and still in the future),
     * excluding archived jobs. Used on the homepage.
     *
     * @return Job[]
     */
    public function findClosingSoon(int $limit): array
    {
        $rows = self::fetchAllRows(
            'SELECT j.*, c.name AS categoryName
             FROM job j
             LEFT JOIN category c ON j.categoryId = c.id
             WHERE j.isArchived = 0 AND j.closingDate >= CURDATE()
             ORDER BY j.closingDate ASC
             LIMIT ' . (int) $limit
        );

        return array_map(fn (array $row) => Job::fromRow($row), $rows);
    }
}
