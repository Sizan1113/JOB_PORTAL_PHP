<?php
/**
 * tests/clientControllerTest.php
 *
 * Tests ClientController - CRUD for the clients table, plus a
 * dedicated SQL injection security test proving all queries use
 * PDO prepared statements (required by the assignment brief).
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use JosJobs\ClientController;
use JosJobs\DatabaseTable;

class clientControllerTest extends TestCase
{
    private ClientController $controller;

    protected function setUp(): void
    {
        DatabaseTable::exec('DELETE FROM clients');
        $this->controller = new ClientController();
    }

    private function makeClient(array $overrides = []): int
    {
        return $this->controller->create(array_merge([
            'companyName' => 'Acme Ltd',
            'contactName' => 'Alice Acme',
            'email'       => 'alice@acme.test',
            'phone'       => '01234 567890',
            'password'    => 'SecurePass1',
        ], $overrides));
    }

    public function testCreateAndFind(): void
    {
        $id     = $this->makeClient();
        $client = $this->controller->find($id);

        $this->assertNotNull($client);
        $this->assertSame('Acme Ltd', $client->companyName);
    }

    public function testPasswordIsStoredAsHashNotPlaintext(): void
    {
        $id  = $this->makeClient();
        $row = DatabaseTable::fetchRow('SELECT password_hash FROM clients WHERE id = ?', [$id]);

        $this->assertNotSame('SecurePass1', $row['password_hash']);
        $this->assertStringStartsWith('$2y$', $row['password_hash']);
    }

    public function testEmailExistsDetectsDuplicate(): void
    {
        $this->makeClient(['email' => 'alice@acme.test']);

        $this->assertTrue($this->controller->emailExists('alice@acme.test'));
        $this->assertFalse($this->controller->emailExists('nobody@nowhere.test'));
    }

    public function testFindByEmailReturnsCorrectClient(): void
    {
        $this->makeClient(['email' => 'alice@acme.test']);

        $client = $this->controller->findByEmail('alice@acme.test');

        $this->assertNotNull($client);
        $this->assertSame('Alice Acme', $client->contactName);
    }

    public function testFindByEmailReturnsNullForUnknownEmail(): void
    {
        $this->assertNull($this->controller->findByEmail('nobody@nowhere.test'));
    }

    /**
     * SECURITY TEST: SQL injection.
     *
     * Passing a classic SQL injection payload as the email lookup
     * value must not bypass authentication or return rows, because
     * DatabaseTable::exec() always uses PDO parameterised prepared
     * statements - the payload is treated as a literal string, never
     * as SQL.
     */
    public function testFindByEmailIsNotVulnerableToSqlInjection(): void
    {
        $this->makeClient(['email' => 'alice@acme.test']);

        $injectionPayload = "' OR '1'='1";
        $result           = $this->controller->findByEmail($injectionPayload);

        // The injection payload must match NO rows, and must not cause
        // all rows to be returned (which would indicate it succeeded).
        $this->assertNull($result);
    }

    public function testDeleteRemovesClient(): void
    {
        $id = $this->makeClient();

        $this->controller->delete($id);

        $this->assertNull($this->controller->find($id));
    }
}
