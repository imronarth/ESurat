<?php

namespace Tests\Support;

use App\Database\Seeds\UsersSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

abstract class ESuratTestCase extends CIUnitTestCase
{
    use DatabaseTestTrait;

    // Docker initializes the schema. Roll back fixtures after each test.
    protected $migrate = false;
    protected $refresh = true;

    protected function setUp(): void
    {
        // CI 4.1 shares the previous request's router between feature tests.
        $this->resetServices();
        parent::setUp();
        $this->assertSame('newsurat_test', $this->db->getDatabase());
        $this->db->transBegin();
        $this->seed(UsersSeeder::class);
    }

    protected function tearDown(): void
    {
        $this->db->transRollback();
        parent::tearDown();
        $this->app = null;
    }

    protected function account(string $username): array
    {
        return $this->db->table('users')->select('id_user, hak_akses')
            ->getWhere(['username' => $username])->getRowArray();
    }
}
