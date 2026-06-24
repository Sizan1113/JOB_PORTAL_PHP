<?php
/**
 * tests/categoryControllerTest.php
 *
 * Tests CategoryController - the table controller that fixes Jo's bug
 * #3 (new categories not appearing on the nav bar or Jobs pages). The
 * core regression test is testNewCategoryAppearsImmediatelyInFindAll().
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use JosJobs\CategoryController;
use JosJobs\DatabaseTable;

class categoryControllerTest extends TestCase
{
    private CategoryController $controller;

    protected function setUp(): void
    {
        DatabaseTable::exec('DELETE FROM job');
        DatabaseTable::exec('DELETE FROM category');
        $this->controller = new CategoryController();
    }

    public function testCreateAndFind(): void
    {
        $id = $this->controller->create('Engineering');

        $category = $this->controller->find($id);

        $this->assertNotNull($category);
        $this->assertSame('Engineering', $category->name);
    }

    public function testFindReturnsNullForUnknownId(): void
    {
        $this->assertNull($this->controller->find(99999));
    }

    public function testFindAllOrdersAlphabetically(): void
    {
        $this->controller->create('Zoology');
        $this->controller->create('Accounting');

        $all = $this->controller->findAll();

        $this->assertCount(2, $all);
        $this->assertSame('Accounting', $all[0]->name);
        $this->assertSame('Zoology',    $all[1]->name);
    }

    /**
     * Regression test for Jo's bug report #3: newly created categories
     * must appear everywhere (nav bar, Jobs filter, admin list)
     * immediately, because every page reads from CategoryController::
     * findAll() - the same single source of truth.
     */
    public function testNewCategoryAppearsImmediatelyInFindAll(): void
    {
        $before = $this->controller->findAll();
        $this->assertCount(0, $before);

        $this->controller->create('Legal');

        $after = $this->controller->findAll();
        $this->assertCount(1, $after);
        $this->assertSame('Legal', $after[0]->name);
    }

    public function testUpdateRenamesCategory(): void
    {
        $id = $this->controller->create('Old Name');

        $this->controller->update($id, 'New Name');

        $this->assertSame('New Name', $this->controller->find($id)->name);
    }

    public function testNameExistsDetectsDuplicate(): void
    {
        $this->controller->create('Finance');

        $this->assertTrue($this->controller->nameExists('Finance'));
        $this->assertFalse($this->controller->nameExists('Marketing'));
    }

    public function testNameExistsExcludesCurrentIdForRenameCheck(): void
    {
        $id = $this->controller->create('Finance');

        // Renaming a category to its own existing name should NOT
        // be reported as a duplicate of itself.
        $this->assertFalse($this->controller->nameExists('Finance', $id));
    }

    public function testIsInUseFalseWhenNoJobsUseCategory(): void
    {
        $id = $this->controller->create('Unused');
        $this->assertFalse($this->controller->isInUse($id));
    }

    public function testIsInUseTrueWhenJobUsesCategory(): void
    {
        $id = $this->controller->create('Used');

        DatabaseTable::exec(
            'INSERT INTO job (title, description, salary, closingDate, categoryId, location, isArchived)
             VALUES (?, ?, ?, ?, ?, ?, 0)',
            ['Test Job', 'Desc', '£20k', '2030-01-01', $id, 'Remote']
        );

        $this->assertTrue($this->controller->isInUse($id));
    }

    public function testDeleteRemovesCategory(): void
    {
        $id = $this->controller->create('Temporary');

        $this->controller->delete($id);

        $this->assertNull($this->controller->find($id));
    }
}
