<?php
/**
 * tests/applicantControllerTest.php
 *
 * Tests ApplicantController - find/findAll/delete plus the validation
 * rules enforced by submitApplication() on the public Apply form.
 * The "empty form" edge case is explicitly required by the brief.
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use JosJobs\ApplicantController;
use JosJobs\JobController;
use JosJobs\CategoryController;
use JosJobs\DatabaseTable;

class applicantControllerTest extends TestCase
{
    private ApplicantController $applicants;
    private int $jobId;

    protected function setUp(): void
    {
        DatabaseTable::exec('DELETE FROM applicants');
        DatabaseTable::exec('DELETE FROM job');
        DatabaseTable::exec('DELETE FROM category');

        $this->applicants = new ApplicantController();

        $catId = (new CategoryController())->create('IT');
        $this->jobId = (new JobController())->create([
            'title' => 'PHP Developer', 'description' => 'Build things.',
            'salary' => '£35k', 'closingDate' => '2030-01-01',
            'categoryId' => $catId, 'location' => 'London',
        ]);
    }

    public function testValidApplicationSucceeds(): void
    {
        [$ok, $errors] = $this->applicants->submitApplication(
            $this->jobId,
            ['name' => 'Jane Doe', 'email' => 'jane@example.com', 'details' => 'I am a great fit.'],
            []
        );

        $this->assertTrue($ok);
        $this->assertEmpty($errors);
    }

    public function testMissingNameIsRejected(): void
    {
        [$ok, $errors] = $this->applicants->submitApplication(
            $this->jobId,
            ['name' => '', 'email' => 'jane@example.com', 'details' => 'Some details.'],
            []
        );

        $this->assertFalse($ok);
        $this->assertContains('Your name is required.', $errors);
    }

    public function testInvalidEmailIsRejected(): void
    {
        [$ok, $errors] = $this->applicants->submitApplication(
            $this->jobId,
            ['name' => 'Jane Doe', 'email' => 'not-an-email', 'details' => 'Some details.'],
            []
        );

        $this->assertFalse($ok);
        $this->assertContains('A valid email address is required.', $errors);
    }

    public function testEmptyDetailsIsRejected(): void
    {
        [$ok, $errors] = $this->applicants->submitApplication(
            $this->jobId,
            ['name' => 'Jane Doe', 'email' => 'jane@example.com', 'details' => ''],
            []
        );

        $this->assertFalse($ok);
        $this->assertContains('Please tell us a little about why you are applying.', $errors);
    }

    /**
     * Edge case explicitly required by the assignment brief:
     * submitting a completely empty form must return all three errors.
     */
    public function testCompletelyEmptyFormReturnsAllErrors(): void
    {
        [$ok, $errors] = $this->applicants->submitApplication(
            $this->jobId,
            ['name' => '', 'email' => '', 'details' => ''],
            []
        );

        $this->assertFalse($ok);
        $this->assertCount(3, $errors);
    }

    public function testFindAllFiltersByJobId(): void
    {
        $this->applicants->submitApplication(
            $this->jobId,
            ['name' => 'Applicant One', 'email' => 'one@example.com', 'details' => 'Good fit.'],
            []
        );

        $results = $this->applicants->findAll(['jobId' => $this->jobId]);

        $this->assertCount(1, $results);
        $this->assertSame('Applicant One', $results[0]->name);
    }

    public function testFindReturnsApplicantWithJobTitle(): void
    {
        $this->applicants->submitApplication(
            $this->jobId,
            ['name' => 'Test Person', 'email' => 'test@example.com', 'details' => 'Details.'],
            []
        );

        $all = $this->applicants->findAll(['jobId' => $this->jobId]);
        $found = $this->applicants->find($all[0]->id);

        $this->assertNotNull($found);
        $this->assertSame('PHP Developer', $found->jobTitle);
    }

    public function testDeleteRemovesApplicant(): void
    {
        $this->applicants->submitApplication(
            $this->jobId,
            ['name' => 'To Delete', 'email' => 'del@example.com', 'details' => 'Details.'],
            []
        );

        $all = $this->applicants->findAll(['jobId' => $this->jobId]);
        $this->assertCount(1, $all);

        $this->applicants->delete($all[0]->id);

        $this->assertEmpty($this->applicants->findAll(['jobId' => $this->jobId]));
    }
}
