<?php
/**
 * tests/staffControllerTest.php
 *
 * Tests StaffController - CRUD for the staff_users table, plus
 * SECURITY TESTS proving passwords are stored as bcrypt hashes and
 * never as plain text (Jo's requirement #7).
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use JosJobs\StaffController;
use JosJobs\DatabaseTable;

class staffControllerTest extends TestCase
{
    private StaffController $controller;

    protected function setUp(): void
    {
        DatabaseTable::exec('DELETE FROM staff_users');
        $this->controller = new StaffController();
    }

    public function testCreateAndFind(): void
    {
        $id = $this->controller->create([
            'username' => 'jsmith', 'fullName' => 'Jo Smith',
            'role' => 'staff', 'password' => 'Letmein123',
        ]);

        $user = $this->controller->find($id);

        $this->assertNotNull($user);
        $this->assertSame('jsmith', $user->username);
        $this->assertSame('staff', $user->role);
    }

    /**
     * SECURITY TEST: the raw password must never appear in the
     * stored row - only a bcrypt hash should be persisted.
     */
    public function testPasswordIsStoredAsHashNotPlaintext(): void
    {
        $id  = $this->controller->create([
            'username' => 'jsmith', 'fullName' => 'Jo Smith',
            'role' => 'staff', 'password' => 'Letmein123',
        ]);

        $row = DatabaseTable::fetchRow('SELECT password_hash FROM staff_users WHERE id = ?', [$id]);

        $this->assertNotSame('Letmein123', $row['password_hash']);
        $this->assertStringStartsWith('$2y$', $row['password_hash']);
    }

    public function testCorrectPasswordVerifiesAgainstHash(): void
    {
        $id  = $this->controller->create([
            'username' => 'jsmith', 'fullName' => 'Jo Smith',
            'role' => 'staff', 'password' => 'CorrectHorse1',
        ]);

        $row = DatabaseTable::fetchRow('SELECT password_hash FROM staff_users WHERE id = ?', [$id]);

        $this->assertTrue(password_verify('CorrectHorse1', $row['password_hash']));
    }

    public function testWrongPasswordDoesNotVerify(): void
    {
        // SECURITY TEST: authentication must reject wrong passwords.
        $id  = $this->controller->create([
            'username' => 'jsmith', 'fullName' => 'Jo Smith',
            'role' => 'staff', 'password' => 'CorrectHorse1',
        ]);

        $row = DatabaseTable::fetchRow('SELECT password_hash FROM staff_users WHERE id = ?', [$id]);

        $this->assertFalse(password_verify('WrongPassword', $row['password_hash']));
    }

    public function testUsernameExistsDetectsDuplicate(): void
    {
        $this->controller->create([
            'username' => 'jsmith', 'fullName' => 'Jo Smith',
            'role' => 'staff', 'password' => 'SomePass1',
        ]);

        $this->assertTrue($this->controller->usernameExists('jsmith'));
        $this->assertFalse($this->controller->usernameExists('does_not_exist'));
    }

    public function testUpdateWithBlankPasswordKeepsExistingHash(): void
    {
        $id = $this->controller->create([
            'username' => 'jsmith', 'fullName' => 'Jo Smith',
            'role' => 'staff', 'password' => 'Original1',
        ]);

        $before = DatabaseTable::fetchRow('SELECT password_hash FROM staff_users WHERE id = ?', [$id]);

        $this->controller->update($id, [
            'fullName' => 'Jo A. Smith',
            'role'     => 'staff',
            'password' => '',           // blank = keep existing
        ]);

        $after = DatabaseTable::fetchRow('SELECT password_hash FROM staff_users WHERE id = ?', [$id]);

        $this->assertSame($before['password_hash'], $after['password_hash']);
    }

    public function testUpdateWithNewPasswordChangesHash(): void
    {
        $id = $this->controller->create([
            'username' => 'jsmith', 'fullName' => 'Jo Smith',
            'role' => 'staff', 'password' => 'Original1',
        ]);

        $before = DatabaseTable::fetchRow('SELECT password_hash FROM staff_users WHERE id = ?', [$id]);

        $this->controller->update($id, [
            'fullName' => 'Jo Smith',
            'role'     => 'staff',
            'password' => 'NewPassword2',
        ]);

        $after = DatabaseTable::fetchRow('SELECT password_hash FROM staff_users WHERE id = ?', [$id]);

        $this->assertNotSame($before['password_hash'], $after['password_hash']);
        $this->assertTrue(password_verify('NewPassword2', $after['password_hash']));
    }

    /**
     * Jo's requirement #7: "remove their access when they leave the
     * company" - covers the delete path.
     */
    public function testDeleteRemovesStaffAccount(): void
    {
        $id = $this->controller->create([
            'username' => 'leaver', 'fullName' => 'Leaving Person',
            'role' => 'staff', 'password' => 'SomePass1',
        ]);

        $this->controller->delete($id);

        $this->assertNull($this->controller->find($id));
    }
}
