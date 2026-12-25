<?php

use App\Libraries\ExcelExport;
use App\Libraries\ExcelImport;
use App\Models\DocumentModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\Support\ESuratTestCase;

final class ExportTest extends ESuratTestCase
{
    public function testAllDivisions(): void
    {
        // Invented, not observed. Exercise each table using the reconstructed schema.
        foreach (\Config\Documents::TYPES as $type => [, $table, $field]) {
            $key = $type === 'sp' ? 'no_sp3' : 'No_Surat';
            $this->db->table($table)->insert([$field => 1, $key => '001/PHI53100/2026-S0', 'tanggal' => '2026-01-01']);
        }
        $export = new ExcelExport();
        $archive = $export->archive('all', [new DocumentModel(), 'backupRows']);
        $path = tempnam(WRITEPATH, 'books');
        $book = tempnam(WRITEPATH, 'book');
        try {
            file_put_contents($path, $archive);
            $zip = new ZipArchive();
            $this->assertTrue($zip->open($path));
            $this->assertSame(24, $zip->numFiles);
            file_put_contents($book, $zip->getFromName('Sr Manager IT/Data BA Senior Manager IT.xlsx'));
            $sheet = IOFactory::load($book)->getActiveSheet();
            $this->assertSame('001/PHI53100/2026-S0', $sheet->getCell('C3')->getValue());
            $this->assertSame('Created At', $sheet->getCell('K2')->getValue());
            file_put_contents($book, $zip->getFromName('IT PRGS/Data SP3 Manager IT PRGS.xlsx'));
            $this->assertSame('USER', IOFactory::load($book)->getActiveSheet()->getCell('M2')->getValue());
            file_put_contents($book, $zip->getFromName('IT Bussines Solution/Data NR Manager IT Business Solutions.xlsx'));
            $this->assertSame('Created At', IOFactory::load($book)->getActiveSheet()->getCell('J2')->getValue());
            $zip->close();
        } finally {
            unlink($path);
            unlink($book);
        }
    }

    public function testImportTemplate(): void
    {
        $path = tempnam(WRITEPATH, 'template');
        try {
            file_put_contents($path, (new ExcelExport())->template('Staff'));
            $book = IOFactory::load($path);
            $book->getActiveSheet()->fromArray([
                ['01/02/2026', 'B', 'Second', 'Person'],
                ['31/01/2026', 'A', 'First', 'Person'],
            ], null, 'A2');
            (new Xlsx($book))->save($path);
            $file = new UploadedFile($path, 'test.xlsx');
            $rows = (new ExcelImport())->read($file, null);
            $this->assertSame(['2026-01-31', '2026-02-01'], array_column($rows, 'tanggal'));
        } finally {
            unlink($path);
        }
    }
}
