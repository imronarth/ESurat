<?php

use Tests\Support\ESuratTestCase;

final class UserLoginTest extends ESuratTestCase
{
    public function testLooksUpCurrentSessionUser(): void
    {
        helper('custom');
        session()->set($this->account('user1'));
        $this->assertSame('user1', userLogin()->username);
        session()->remove('id_user');
        $this->assertNull(userLogin());
    }
}
