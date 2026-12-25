<?php

use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\ESuratTestCase;

final class ESuratPagesTest extends ESuratTestCase
{
    use FeatureTestTrait;

    public function documentLists(): iterable
    {
        $titles = [
            'ba' => 'Berita Acara',
            'nr' => 'Notulen Rapat',
            'sp' => 'Surat Proses Permintaan Pembayaran',
            'spk' => 'Surat Perintah Kerja',
            'wo' => 'Work Order',
            'pc' => 'Project Charter',
            'pks' => 'Perjanjian Kerjasama',
            'fpsti' => 'Permintaan Sarana TI',
        ];
        foreach ($titles as $type => $title) {
            // Preserve both spellings currently rendered by IT Busol pages.
            $busol = in_array($type, ['ba', 'nr', 'sp', 'spk'], true)
                ? 'Manager IT Bussines Solution' : 'Manager IT Busol';
            yield $type . '_smit' => [$type . '_smit', 'Senior Manager IT | ' . $title];
            yield $type . '_itprgs' => [$type . '_itprgs', 'Manager IT PRGS | ' . $title];
            yield $type . '_itbusol' => [$type . '_itbusol', $busol . ' | ' . $title];
        }
    }

    /** @dataProvider documentLists */
    public function testDocumentList(string $path, string $title): void
    {
        $this->checkPage('user1', $path, $title);
    }

    public function adminPages(): array
    {
        return [
            ['dokumen', 'E-Surat | Backup Data Dokumen'],
            ['excel', 'E-Surat | Backup Data Surat'],
            ['clear', 'E-Surat | Hapus Data'],
            ['ba_smit/viewExcel', 'Senior Manager IT | Download Excel Berita Acara Senior Manager IT'],
        ];
    }

    /** @dataProvider adminPages */
    public function testAdminPage(string $path, string $title): void
    {
        $this->checkPage('admin1', $path, $title);
    }

    /** @dataProvider adminPages */
    public function testUserCannotAccessAdminPage(string $path, string $title): void
    {
        $this->withSession($this->account('user1'))->get($path)->assertRedirectTo(site_url('home'));
    }

    /** @dataProvider adminPages */
    public function testGuestCannotAccessAdminPage(string $path, string $title): void
    {
        $this->withSession([])->get($path)->assertRedirectTo(site_url('login'));
    }

    public function testCreateForm(): void
    {
        $this->checkPage('user1', 'ba_smit/create', 'Senior Manager IT | Tambah Berita Acara')
            ->assertSeeElement('form');
    }

    public function testDetail(): void
    {
        // Invented, not observed. Replace when the production baseline is available.
        $number = '001/PHI53100/2026';
        $this->db->table('spk')->insert([
            'No_Surat' => $number, 'Tanggal' => '2026-01-01',
            'Perihal' => 'Pemeriksaan jaringan', 'id_menyetujui' => 1,
            'Nominal' => 1000, 'currency' => 'IDR',
        ]);
        $this->checkPage('user1', 'spk_smit/' . $number, 'Senior Manager IT | Detail ' . $number)
            ->assertSee('Pemeriksaan jaringan');
    }

    private function checkPage(string $username, string $path, string $title)
    {
        $result = $this->withSession($this->account($username))->get($path);
        $result->assertStatus(200);
        $result->assertSee($title, 'title');
        return $result;
    }
}
