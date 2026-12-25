<?php

use App\Libraries\DocumentFiles;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Services;
use Tests\Support\ESuratTestCase;

final class ClearTest extends ESuratTestCase
{
    use FeatureTestTrait;

    public function testOnlySelectedTypeAndDivisionAreRemoved(): void
    {
        $root = sys_get_temp_dir() . '/esurat-' . bin2hex(random_bytes(8));
        $files = new DocumentFiles($root);
        Services::injectMock('documentFiles', $files);
        $this->assertSame($files, Services::documentFiles());
        $this->db->table('spk')->insert(['No_Surat' => 'selected', 'id_menyetujui' => 3]);
        $this->db->table('spk')->insert(['No_Surat' => 'keep', 'id_menyetujui' => 1]);
        $this->db->table('sp3')->insert(['no_sp3' => 'keep', 'dari' => 3]);
        foreach (['sp3', 'spk'] as $folder) {
            mkdir("$root/itbusol/$folder", 0700, true);
            file_put_contents("$root/itbusol/$folder/test.pdf", 'test');
        }
        try {
            $this->withSession($this->account('admin1'))->post('clear/delete', [
                'division' => 'itbusol', 'type' => 'spk',
            ])->assertRedirectTo(site_url('clear'));
            $this->dontSeeInDatabase('spk', ['No_Surat' => 'selected']);
            $this->seeInDatabase('spk', ['No_Surat' => 'keep']);
            $this->seeInDatabase('sp3', ['no_sp3' => 'keep']);
            $this->assertFileDoesNotExist("$root/itbusol/spk/test.pdf");
            $this->assertFileExists("$root/itbusol/sp3/test.pdf");
        } finally {
            foreach (['sp3', 'spk'] as $folder) {
                if (file_exists("$root/itbusol/$folder/test.pdf")) {
                    unlink("$root/itbusol/$folder/test.pdf");
                }
                rmdir("$root/itbusol/$folder");
            }
            rmdir("$root/itbusol");
            rmdir($root);
        }
    }
}
