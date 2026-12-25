<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class DocumentLoginTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        $this->resetServices();
        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->app = null;
    }

    public function protectedPages(): iterable
    {
        foreach (['ba', 'nr', 'sp', 'spk', 'wo', 'pc', 'pks', 'fpsti'] as $type) {
            foreach (['smit', 'itprgs', 'itbusol'] as $division) {
                $prefix = $type . '_' . $division;
                yield $prefix => [$prefix];
                yield $prefix . '/create' => [$prefix . '/create'];
            }
        }
    }

    /** @dataProvider protectedPages */
    public function testGuestIsRedirectedToLogin(string $path): void
    {
        $this->withSession([])->get($path)->assertRedirectTo(site_url('login'));
    }
}
