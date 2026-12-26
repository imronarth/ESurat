<?php

use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\ESuratTestCase;

// Invented, not observed. This exercises the reconstructed test schema.
final class BeritaAcaraTest extends ESuratTestCase
{
    use FeatureTestTrait;

    public function divisions(): array
    {
        return [['smit', 1, 'PHI53100'], ['itprgs', 2, 'PHI53110'], ['itbusol', 3, 'PHI53120']];
    }

    /** @dataProvider divisions */
    public function testCreate(string $division, int $id, string $code): void
    {
        $this->withSession($this->account('user1'))->post("ba_$division/save", [
            'tanggal' => '2026-01-01', 'pihakkedua' => 'PT A', 'perihal' => 'Kontrak',
            'pic' => 'Staff', 'pihak1' => 99,
        ])->assertRedirectTo(site_url("ba_$division"));
        $this->seeInDatabase('berita_acara', ['No_Surat' => "001/$code/2026-S0", 'pihakpertama' => $id]);
    }

    public function pages(): iterable
    {
        foreach ($this->divisions() as [$division, $id, $code]) {
            foreach (['create', 'createbd', 'multiple', 'viewExcel', 'edit/', ''] as $action) {
                $number = "001/$code/2026-S0";
                $path = "ba_$division/" . $action . (in_array($action, ['', 'edit/'], true) ? $number : '');
                yield $path => [$path, $id, $number];
            }
        }
    }

    /** @dataProvider pages */
    public function testPage(string $path, int $id, string $number): void
    {
        $this->db->table('berita_acara')->insert([
            'No_Surat' => $number, 'tanggal' => '2026-01-05', 'pihakpertama' => $id,
            'perihal' => 'BA Test', 'pihakkedua' => 'Partner', 'pic' => 'Staff',
            'created_at' => '2026-01-05 11:00:00',
        ]);
        $result = $this->withSession($this->account('admin1'))->get($path);
        $result->assertStatus(200);
        $result->assertSee('Berita Acara');
    }

    public function testCancelLeavesTheNumber(): void
    {
        $this->db->table('berita_acara')->insert(['No_Surat' => '001/X/2026-S0', 'pihakpertama' => 1]);
        $this->withSession($this->account('user1'))->post('ba_smit/delete/001/X/2026-S0')
            ->assertRedirectTo(site_url('ba_smit'));
        $this->seeInDatabase('berita_acara', [
            'No_Surat' => '001/X/2026-S0', 'keterangan' => 'Nomor Batal Digunakan',
        ]);
    }

    public function testListDataUsesRouteDivision(): void
    {
        $this->db->table('berita_acara')->insert([
            'No_Surat' => '001/X/2026-S0', 'tanggal' => '2026-01-05', 'pihakpertama' => 2,
            'perihal' => 'Kontrak', 'pihakkedua' => 'Klien', 'pic' => 'Staff',
            'created_at' => '2026-01-05 11:00:00',
        ]);
        $result = $this->withSession($this->account('user1'))->get('ba_itprgs/ajaxDataTables', [
            'draw' => '1', 'columns' => [], 'start' => '0', 'length' => '10', 'tanggal' => '2026',
            'search' => ['value' => 'Kontrak'],
        ]);
        $result->assertStatus(200);
        $json = json_decode($result->getJSON(), true);
        $this->assertSame('Kontrak', $json['data'][0]['Perihal']);
        $this->assertStringContainsString('ba_itprgs/edit/001/X/2026-S0', $json['data'][0]['action']);
    }

    public function testUpdateUsesUrlAndKeepsAttachment(): void
    {
        $this->db->table('berita_acara')->insert([
            'No_Surat' => '001/X/2026-S0', 'pihakpertama' => 3, 'dokumen' => 'keep.pdf',
        ]);
        $this->withSession($this->account('user1'))->post('ba_itbusol/update/001/X/2026-S0', [
            'no_surat' => '001/X/2026-S0', 'id' => 99, 'namalampiran' => 'wrong.pdf',
            'tanggal' => '2026-01-05', 'pic' => 'Staff', 'pihakkedua' => 'Klien', 'perihal' => 'Updated',
        ])->assertRedirectTo(site_url('ba_itbusol'));
        $this->seeInDatabase('berita_acara', ['perihal' => 'Updated', 'dokumen' => 'keep.pdf']);
    }

    public function testRegularSaveRejectsEarlierDate(): void
    {
        $this->db->table('berita_acara')->insert([
            'No_Surat' => '001/PHI53100/2026-S0', 'pihakpertama' => 1,
            'id_surat' => 1, 'id_jns_srt' => 1, 'tanggal' => '2026-01-03',
        ]);
        $this->withSession($this->account('user1'))->post('ba_smit/save', [
            'tanggal' => '2026-01-02', 'pihakkedua' => 'X', 'perihal' => 'Y', 'pic' => 'Z',
        ])->assertSessionHas('error', 'Terdapat Tanggal Yang Backdate');
        $this->assertSame(1, $this->db->table('berita_acara')->countAllResults());
    }

    public function testDuplicateGuard(): void
    {
        $this->db->table('berita_acara')->insert([
            'No_Surat' => '001/PHI53100/2026-S0', 'pihakpertama' => 1,
        ]);
        $this->withSession($this->account('user1'))->post('ba_smit/save', [
            'tanggal' => '2026-01-01', 'pihakkedua' => 'X', 'perihal' => 'Y', 'pic' => 'Z',
        ])->assertSessionHas('error', 'Nomor Surat Terduplikasi');
        $this->assertSame(1, $this->db->table('berita_acara')->countAllResults());
    }
}
