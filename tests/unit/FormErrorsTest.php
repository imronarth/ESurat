<?php

use App\Libraries\FormErrors;
use CodeIgniter\Test\CIUnitTestCase;

final class FormErrorsTest extends CIUnitTestCase
{
    public function testNoErrors(): void
    {
        session()->remove('errors');
        $errors = new FormErrors();
        $this->assertSame([], $errors->getErrors());
        $this->assertFalse($errors->hasError('username'));
        $this->assertSame('', $errors->getError('username'));
    }

    public function testReadsValidationFlashData(): void
    {
        $messages = ['username' => 'Username Kosong'];
        session()->setFlashdata('errors', $messages);
        $errors = new FormErrors();
        $this->assertSame($messages, $errors->getErrors());
        $this->assertTrue($errors->hasError('username'));
        $this->assertSame('Username Kosong', $errors->getError('username'));
        $this->assertSame('', $errors->getError('password'));
    }
}
