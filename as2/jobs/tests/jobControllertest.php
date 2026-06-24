<?php
/**
 * tests/jobControllerTest.php
 *
 * Tests JobController - find/findAll/create/update/archive/restore/
 * delete, plus the search and filter logic used by public category
 * pages (#6) and the admin job list (#5).
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use JosJobs\JobController;
use JosJobs\CategoryController;
use JosJobs\DatabaseTable;

class jobControllerTest extends TestCase
{
    private JobController $jobs;
    private int $categoryId;

    protected function setUp(): void
    {
        DatabaseTable::exec('DELETE FROM applicants');
        DatabaseTable::exec('DELETE FROM job');
        DatabaseTable::exec('DELETE FROM category');

        $this->jobs       = new JobController();
        $this->categoryId = (new CategoryController())->create('IT');
    }

    // Helper - creates a job with sensible defaults, returns its id.
    private function makeJob(array $overrides = []): int
    {
        return $this->jobs->create(array_merge([
            'title'       => 'PHP Developer',
            'description' => 'Build web applications.',
            'salary'      => '£35,000',
            'closingDate' => '2030-01-01',
            'categoryId'  => $this->categoryId,
            'location'    => 'London',
        ], $overrides));
    }

    public function testCreateAndFind(): void
    {
        $id  = $this->makeJob(['title' => 'Backend Engineer']);
        $job = $this->jobs->find($id);

        $this->assertNotNull($job);
        $this->assertSame('Backend Engineer', $job->title);
        $this->assertSame(0, $job->isArchived);
    }

    public function testFindJoinsCategoryName(): void
    {
        $id  = $this->makeJob();
        $job = $this->jobs->find($id);

        $this->assertSame('IT', $job->categoryName);
    }

    public function testFindReturnsNullForUnknownId(): void
    {
        $this->assertNull($this->jobs->find(99999));
    }

    public function testIsOpenTrueForFutureClosingDate(): void
    {
        $id  = $this->makeJob(['closingDate' => '2030-01-01']);
        $job = $this->jobs->find($id);

        $this->assertTrue($job->isOpen());
    }

    public function testIsOpenFalseWhenArchived(): void
    {
        $id = $this->makeJob();
        $this->jobs->archive($id);
        $job = $this->jobs->find($id);

        $this->assertFalse($job->isOpen());
    }

    public function testArchiveSetsIsArchivedAndTimestamp(): void
    {
        $id = $this->makeJob();

        $this->jobs->archive($id);
        $job = $this->jobs->find($id);

        $this->assertSame(1, $job->isArchived);
        $this->assertNotNull($job->archivedAt);
    }

    public function testRestoreClearsArchivedFlag(): void
    {
        $id = $this->makeJob();
        $this->jobs->archive($id);

        $this->jobs->restore($id);
        $job = $this->jobs->find($id);

        $this->assertSame(0, $job->isArchived);
        $this->assertNull($job->archivedAt);
    }

    public function testUpdateChangesFields(): void
    {
        $id = $this->makeJob(['title' => 'Old Title']);

        $this->jobs->update($id, [
            'title'       => 'New Title',
            'description' => 'Updated.',
            'salary'      => '£40,000',
            'closingDate' => '2030-06-01',
            'categoryId'  => $this->categoryId,
            'location'    => 'Manchester',
        ]);

        $job = $this->jobs->find($id);
        $this->assertSame('New Title', $job->title);
        $this->assertSame('Manchester', $job->location);
    }

    public function testDeletePermanentlyRemovesJob(): void
    {
        $id = $this->makeJob();

        $this->jobs->delete($id);

        $this->assertNull($this->jobs->find($id));
    }

    public function testFindAllReturnsOnlyActiveJobsWhenRequested(): void
    {
        $activeId   = $this->makeJob(['title' => 'Active']);
        $archivedId = $this->makeJob(['title' => 'Archived']);
        $this->jobs->archive($archivedId);

        $results = $this->jobs->findAll(['archived' => false]);

        $this->assertCount(1, $results);
        $this->assertSame('Active', $results[0]->title);
    }

    public function testFindAllFiltersByCategoryId(): void
    {
        $otherId = (new CategoryController())->create('Sales');

        $this->makeJob(['title' => 'IT Job',    'categoryId' => $this->categoryId]);
        $this->makeJob(['title' => 'Sales Job', 'categoryId' => $otherId]);

        $results = $this->jobs->findAll(['categoryId' => $this->categoryId]);

        $this->assertCount(1, $results);
        $this->assertSame('IT Job', $results[0]->title);
    }

    public function testFindAllSearchesByTitlePartialMatch(): void
    {
        $this->makeJob(['title' => 'Senior PHP Developer']);
        $this->makeJob(['title' => 'Junior Designer']);

        $results = $this->jobs->findAll(['titleSearch' => 'php']);

        $this->assertCount(1, $results);
        $this->assertSame('Senior PHP Developer', $results[0]->title);
    }

    public function testFindAllSearchesByLocationPartialMatch(): void
    {
        $this->makeJob(['title' => 'Job A', 'location' => 'Northampton']);
        $this->makeJob(['title' => 'Job B', 'location' => 'Leeds']);

        $results = $this->jobs->findAll(['locationSearch' => 'north']);

        $this->assertCount(1, $results);
        $this->assertSame('Job A', $results[0]->title);
    }

    public function testCountMatchesFindAllResultCount(): void
    {
        $this->makeJob(['title' => 'Job One']);
        $this->makeJob(['title' => 'Job Two']);

        $this->assertSame(2, $this->jobs->count([]));
    }

    public function testJobOwnedByClientId(): void
    {
        $id = $this->jobs->create([
            'title' => 'Client Job', 'description' => 'D', 'salary' => '£1',
            'closingDate' => '2030-01-01', 'categoryId' => $this->categoryId,
            'location' => 'X', 'clientId' => 42,
        ]);

        $job = $this->jobs->find($id);

        $this->assertTrue($job->isOwnedBy(42));
        $this->assertFalse($job->isOwnedBy(99));
    }
}
