<?php
/**
 * controller/categoryController.php
 *
 * Table controller for the `category` table. Every category-related
 * query in the entire application goes through this class - including
 * the navigation bar and every public listing page - which is what
 * fixes Jo's bug #3 (new categories not appearing everywhere):
 * because there is only one source of category data, anywhere that
 * needs the category list automatically sees new rows immediately.
 */

declare(strict_types=1);

namespace JosJobs;

class CategoryController extends DatabaseTable
{
    protected string $table      = 'category';
    protected string $primaryKey = 'id';

    public function find(int $id): ?Category
    {
        $row = self::fetchOneRow('SELECT * FROM category WHERE id = ?', [$id]);
        return $row ? Category::fromRow($row) : null;
    }

    /**
     * Find every category, always ordered alphabetically, with a
     * count of how many jobs use each one (used by the admin
     * delete-guard).
     *
     * @return Category[]
     */
    public function findAll(): array
    {
        $rows = self::fetchAllRows(
            'SELECT c.*, (SELECT COUNT(*) FROM job j WHERE j.categoryId = c.id) AS jobCount
             FROM category c
             ORDER BY c.name ASC'
        );

        return array_map(fn (array $row) => Category::fromRow($row), $rows);
    }

    public function findByName(string $name): ?Category
    {
        $row = self::fetchOneRow('SELECT * FROM category WHERE name = ?', [$name]);
        return $row ? Category::fromRow($row) : null;
    }

    public function create(string $name): int
    {
        return self::executeWrite('INSERT INTO category (name) VALUES (?)', [$name]);
    }

    public function update(int $id, string $name): void
    {
        self::executeWrite('UPDATE category SET name = ? WHERE id = ?', [$name, $id]);
    }

    public function nameExists(string $name, ?int $excludingId = null): bool
    {
        if ($excludingId !== null) {
            $row = self::fetchOneRow(
                'SELECT id FROM category WHERE name = ? AND id != ?',
                [$name, $excludingId]
            );
        } else {
            $row = self::fetchOneRow('SELECT id FROM category WHERE name = ?', [$name]);
        }
        return $row !== false;
    }

    public function isInUse(int $id): bool
    {
        $row = self::fetchOneRow('SELECT COUNT(*) AS total FROM job WHERE categoryId = ?', [$id]);
        return ((int) $row['total']) > 0;
    }
}
