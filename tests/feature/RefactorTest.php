<?php

use App\Models\HomeModel;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\ESuratTestCase;

final class RefactorTest extends ESuratTestCase
{
    use FeatureTestTrait;

    public function testValidation(): void
    {
        // CI 4.1 mock POST sets the request only. withInput reads the PHP global.
        $_POST['pic'] = 'Staff';
        $response = $this->withSession($this->account('user1'))->post('ba_smit/save', ['pic' => 'Staff']);
        $response->assertRedirectTo(site_url('ba_smit/create'));
        $this->assertSame('Perihal Harus Diisi', session('errors')['perihal']);
        $this->assertSame('Staff', old('pic'));
        unset($_POST['pic']);
    }

    public function testConfirmationOnly(): void
    {
        $this->withSession($this->account('user1'))->get('ba_smit/delete/001/PHI53100/2026-S0')
            ->assertSee('Batalkan nomor surat');
    }

    public function testRejectsAmbiguousDelete(): void
    {
        $this->withSession($this->account('admin1'))->post('clear/delete', ['division' => 'all', 'type' => 'ba'])
            ->assertStatus(400);
    }
}
