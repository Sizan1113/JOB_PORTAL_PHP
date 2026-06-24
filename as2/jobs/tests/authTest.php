<?php
/**
 * tests/authTest.php
 *
 * Tests the Auth class - staff login/logout, client login/logout,
 * and the isAdmin() role gate. These are the AUTHENTICATION and
 * AUTHORISATION tests required by the assignment brief.
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use JosJobs\Auth;
use JosJobs\StaffController;
use JosJobs\ClientController;
use JosJobs\DatabaseTable;

class authTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        DatabaseTable::exec('DELETE FROM staff_users');
        DatabaseTable::exec('DELETE FROM clients');
    }

    private function createStaff(string $role = 'admin'): void
    {
        (new StaffController())->create([
            'username' => 'testuser',
            'fullName' => 'Test User',
            'role'     => $role,
            'password' => 'Admin@1234',
        ]);
    }

    // ── Staff authentication ───────────────────────────────

    public function testStaffLoginSucceedsWithCorrectCredentials(): void
    {
        $this->createStaff();

        $result = Auth::attemptStaffLogin('testuser', 'Admin@1234');

        $this->assertTrue($result);
        $this->assertTrue(Auth::isStaffLoggedIn());
    }

    public function testStaffLoginFailsWithWrongPassword(): void
    {
        // AUTHENTICATION TEST: wrong password must be rejected.
        $this->createStaff();

        $result = Auth::attemptStaffLogin('testuser', 'WrongPassword');

        $this->assertFalse($result);
        $this->assertFalse(Auth::isStaffLoggedIn());
    }

    public function testStaffLoginFailsForUnknownUsername(): void
    {
        // EDGE CASE: username that does not exist in the database.
        $result = Auth::attemptStaffLogin('ghost', 'AnyPassword1');

        $this->assertFalse($result);
    }

    public function testStaffLogoutClearsSession(): void
    {
        $this->createStaff();
        Auth::attemptStaffLogin('testuser', 'Admin@1234');

        Auth::staffLogout();

        $this->assertFalse(Auth::isStaffLoggedIn());
    }

    // ── Authorisation: admin role gate ────────────────────

    public function testIsAdminTrueForAdminRole(): void
    {
        // AUTHORISATION TEST: only 'admin' role should pass isAdmin().
        $this->createStaff('admin');
        Auth::attemptStaffLogin('testuser', 'Admin@1234');

        $this->assertTrue(Auth::isAdmin());
    }

    public function testIsAdminFalseForStaffRole(): void
    {
        // AUTHORISATION TEST: a regular staff member must NOT be
        // treated as an admin (guards the Staff Accounts page).
        $this->createStaff('staff');
        Auth::attemptStaffLogin('testuser', 'Admin@1234');

        $this->assertTrue(Auth::isStaffLoggedIn());
        $this->assertFalse(Auth::isAdmin());
    }

    // ── Client authentication ──────────────────────────────

    public function testClientLoginSucceedsWithCorrectCredentials(): void
    {
        (new ClientController())->create([
            'companyName' => 'Acme Ltd', 'contactName' => 'Alice',
            'email' => 'alice@acme.test', 'phone' => '',
            'password' => 'ClientPass1',
        ]);

        $result = Auth::attemptClientLogin('alice@acme.test', 'ClientPass1');

        $this->assertTrue($result);
        $this->assertTrue(Auth::isClientLoggedIn());
    }

    public function testClientLoginFailsWithWrongPassword(): void
    {
        (new ClientController())->create([
            'companyName' => 'Acme Ltd', 'contactName' => 'Alice',
            'email' => 'alice@acme.test', 'phone' => '',
            'password' => 'ClientPass1',
        ]);

        $result = Auth::attemptClientLogin('alice@acme.test', 'WrongPass');

        $this->assertFalse($result);
        $this->assertFalse(Auth::isClientLoggedIn());
    }

    public function testClientLogoutClearsSession(): void
    {
        (new ClientController())->create([
            'companyName' => 'Acme Ltd', 'contactName' => 'Alice',
            'email' => 'alice@acme.test', 'phone' => '',
            'password' => 'ClientPass1',
        ]);
        Auth::attemptClientLogin('alice@acme.test', 'ClientPass1');

        Auth::clientLogout();

        $this->assertFalse(Auth::isClientLoggedIn());
    }

    public function testStaffAndClientSessionsAreIndependent(): void
    {
        // A staff login must not also count as a client login, and
        // vice versa - the two session types must stay separate.
        $this->createStaff();
        Auth::attemptStaffLogin('testuser', 'Admin@1234');

        $this->assertTrue(Auth::isStaffLoggedIn());
        $this->assertFalse(Auth::isClientLoggedIn());
    }
}
