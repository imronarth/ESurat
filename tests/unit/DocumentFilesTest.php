<?php

use App\Libraries\ArchiveBackup;
use App\Libraries\DocumentFiles;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Documents;

final class DocumentFilesTest extends CIUnitTestCase
{
    public function testScope(): void
    {
        $this->assertTrue(Documents::validScope('all', 'all'));
        $this->assertFalse(Documents::validScope('all', 'ba'));
        $this->assertFalse(Documents::validScope('smit', '../'));
        $this->assertSame('itbusol/sp3', Documents::folder('itbusol', 'sp'));
        $this->assertSame('itbusol/spk', Documents::folder('itbusol', 'spk'));
    }

    public function testArchivePaths(): void
    {
        $root = sys_get_temp_dir() . '/esurat-' . bin2hex(random_bytes(8));
        mkdir($root . '/smit/ba', 0700, true);
        $file = $root . '/smit/ba/test.pdf';
        file_put_contents($file, 'fixture');
        $files = new DocumentFiles($root);
        $archive = new ArchiveBackup();
        try {
            $this->assertNull($archive->build($files->files('smit', 'nr')));
            $bytes = $archive->build($files->files('smit', 'all'));
            file_put_contents($root . '/test.zip', $bytes);
            $zip = new ZipArchive();
            $this->assertTrue($zip->open($root . '/test.zip'));
            $this->assertSame('fixture', $zip->getFromName('ba/test.pdf'));
            $zip->close();
            $this->assertSame(1, $files->deleteFolder([$file]));
        } finally {
            foreach (glob($root . '/smit/ba/*') as $remaining) {
                unlink($remaining);
            }
            if (is_file($root . '/test.zip')) {
                unlink($root . '/test.zip');
            }
            rmdir($root . '/smit/ba');
            rmdir($root . '/smit');
            rmdir($root);
        }
    }
}
