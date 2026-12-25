<?php

use CodeIgniter\Test\CIUnitTestCase;

final class FieldHelperTest extends CIUnitTestCase
{
    public function testOldValueAndErrorAreEscaped(): void
    {
        helper(['field', 'form']);
        session()->setFlashdata('errors', ['pic' => 'Invalid <value>']);
        session()->setFlashdata('_ci_old_input', ['post' => ['pic' => 'A "B"']]);
        $html = field_text('pic', ['label' => 'PIC', 'maxlength' => 100, 'required' => true]);
        $this->assertStringContainsString('has-error', $html);
        $this->assertStringContainsString('Invalid &lt;value&gt;', $html);
        $this->assertStringContainsString('A &quot;B&quot;', $html);
        $this->assertStringContainsString('maxlength="100"', $html);
    }

    public function testTokenAndFiles(): void
    {
        helper(['field', 'form']);
        $html = field_open('ba_smit/save', ['files' => true]);
        $this->assertSame(1, substr_count($html, 'name="' . csrf_token() . '"'));
        $this->assertStringContainsString('multipart/form-data', $html);
        $this->assertStringContainsString('type="file"', field_file('dokumen'));
    }
}
