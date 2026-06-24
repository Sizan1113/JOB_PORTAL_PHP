<?php
/**
 * tests/enquiryControllerTest.php
 *
 * Tests EnquiryController - the new/open/completed staff workflow
 * for enquiries submitted via the public Contact page
 * (Jo's requirement #10).
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use JosJobs\EnquiryController;
use JosJobs\StaffController;
use JosJobs\DatabaseTable;

class enquiryControllerTest extends TestCase
{
    private EnquiryController $controller;
    private int $staffId;

    protected function setUp(): void
    {
        DatabaseTable::exec('DELETE FROM enquiries');
        DatabaseTable::exec('DELETE FROM staff_users');

        $this->controller = new EnquiryController();

        $this->staffId = (new StaffController())->create([
            'username' => 'handler', 'fullName' => 'Jo Smith',
            'role' => 'staff', 'password' => 'SomePass1',
        ]);
    }

    private function makeEnquiry(array $overrides = []): int
    {
        return $this->controller->create(array_merge([
            'firstName'   => 'Jane',
            'surname'     => 'Doe',
            'email'       => 'jane@example.com',
            'telephone'   => '01234 567890',
            'enquiryText' => 'I have a question.',
        ], $overrides));
    }

    public function testNewEnquiryHasStatusNew(): void
    {
        $id      = $this->makeEnquiry();
        $enquiry = $this->controller->find($id);

        $this->assertSame('new', $enquiry->status);
        $this->assertNull($enquiry->assignedTo);
    }

    public function testMarkOpenSetsStatusAndAssignsStaff(): void
    {
        $id = $this->makeEnquiry();

        $this->controller->markOpen($id, $this->staffId);

        $enquiry = $this->controller->find($id);
        $this->assertSame('open', $enquiry->status);
        $this->assertSame($this->staffId, $enquiry->assignedTo);
    }

    public function testMarkCompleteSetsStatusAndCompletedAt(): void
    {
        $id = $this->makeEnquiry();

        $this->controller->markComplete($id, $this->staffId);

        $enquiry = $this->controller->find($id);
        $this->assertSame('completed', $enquiry->status);
        $this->assertSame($this->staffId, $enquiry->assignedTo);
        $this->assertNotNull($enquiry->completedAt);
    }

    public function testFindAllFiltersByStatus(): void
    {
        $newId  = $this->makeEnquiry(['email' => 'new@example.com']);
        $doneId = $this->makeEnquiry(['email' => 'done@example.com']);
        $this->controller->markComplete($doneId, $this->staffId);

        $newOnes  = $this->controller->findAll(['status' => 'new']);
        $doneOnes = $this->controller->findAll(['status' => 'completed']);

        $this->assertCount(1, $newOnes);
        $this->assertSame('new@example.com', $newOnes[0]->email);

        $this->assertCount(1, $doneOnes);
        $this->assertSame('done@example.com', $doneOnes[0]->email);
    }

    public function testFullNameHelperConcatenatesNames(): void
    {
        $id      = $this->makeEnquiry(['firstName' => 'Alice', 'surname' => 'Smith']);
        $enquiry = $this->controller->find($id);

        $this->assertSame('Alice Smith', $enquiry->fullName());
    }

    public function testDeleteRemovesEnquiry(): void
    {
        $id = $this->makeEnquiry();

        $this->controller->delete($id);

        $this->assertNull($this->controller->find($id));
    }
}
