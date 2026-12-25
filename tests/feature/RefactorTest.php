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

    public function testDashboardCounts(): void
    {
        $this->db->table('sp3')->insert(['no_sp3' => 'test', 'dari' => 2, 'dokumen' => 'test.pdf']);
        $summary = (new HomeModel())->summary();
        $this->assertSame(1, $summary['smp_itprgs']['sp']);
        $this->assertSame(1, $summary['upl_itprgs']['sp']);
        $this->assertSame(0, $summary['upl_itbusol']['sp']);
        $this->assertSame(1, $summary['tot_surat']);
        $this->withSession($this->account('user1'))->get('home')->assertStatus(200);
    }

    public function testBackdateRenumbersSuffixes(): void
    {
        // Invented, not observed. A cancelled row still owns its number.
        foreach (['001', '001A', '002'] as $i => $number) {
            $this->db->table('berita_acara')->insert([
                'id' => $i + 1, 'No_Surat' => $number . '/PHI53100/2026-S0', 'tanggal' => '2026-01-0' . (1 + $i * 2),
                'id_surat' => 1, 'id_jns_srt' => 1, 'pihakpertama' => 1,
                'keterangan' => 'Nomor Batal Digunakan', 'created_at' => '2026-01-05 10:00:0' . $i,
            ]);
        }
        $this->withSession($this->account('user1'))->post('ba_smit/savebd', [
            'tanggal' => '2026-01-02', 'pihakkedua' => 'X', 'perihal' => 'Y', 'pic' => 'Z',
        ])->assertRedirectTo(site_url('ba_smit'));
        $this->seeInDatabase('berita_acara', ['No_Surat' => '001A/PHI53100/2026-S0', 'perihal' => 'Y']);
        $this->seeInDatabase('berita_acara', ['No_Surat' => '001B/PHI53100/2026-S0', 'tanggal' => '2026-01-03']);
    }
}
