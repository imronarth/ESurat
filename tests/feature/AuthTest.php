<?php

use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\ESuratTestCase;

final class AuthTest extends ESuratTestCase
{
    use FeatureTestTrait;

    public function testLoginPage(): void
    {
        $result = $this->withSession([])->get('login');
        $result->assertStatus(200);
        $result->assertSee('R3-Number | Log in', 'title');
    }

    public function testLogin(): void
    {
        $result = $this->withSession([])->post('auth/loginProcess', [
            'username' => 'admin1', 'password' => 'admin1',
        ]);
        $result->assertRedirectTo(site_url('home'));
        $result->assertSessionHas('id_user', $this->account('admin1')['id_user']);
        $result->assertSessionHas('hak_akses', 'Admin');
    }

    public function testWrongPassword(): void
    {
        $result = $this->withSession([])->post('auth/loginProcess', [
            'username' => 'admin1', 'password' => 'incorrect',
        ]);
        $result->assertRedirectTo(site_url('login'));
        $result->assertSessionMissing('id_user');
    }

    public function testLogout(): void
    {
        $result = $this->withSession($this->account('user1'))->get('auth/logout');
        $result->assertRedirectTo(site_url('login'));
        $result->assertSessionMissing('id_user');
        $result->assertSessionMissing('hak_akses');
    }
}
