<?php

use App\Libraries\ExcelImport;
use CodeIgniter\HTTP\Files\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\TestCase;

final class ExcelImportTest extends TestCase
{
    private $path;

    protected function setUp(): void
    {
        $this->path = tempnam(WRITEPATH, 'import');
    }

    protected function tearDown(): void
    {
        unlink($this->path);
    }

    private function read(): array
    {
        return (new ExcelImport())->read(new UploadedFile($this->path, 'fixture.xlsx'), null, 'spk');
    }

    public function testUnreadableWorkbook(): void
    {
        file_put_contents($this->path, 'invalid workbook');
        $this->expectException(DomainException::class);
        $this->read();
    }

    private function write(string $amount): void
    {
        $book = new Spreadsheet();
        $sheet = $book->getActiveSheet();
        $sheet->fromArray([
            ['Tanggal', 'Ditujukan', 'Perihal', 'Nominal', 'PIC'],
            ['01/03/2026', 'Partner', 'Test', $amount, 'Staff'],
        ]);
        $sheet->getStyle('A1:A2')->getNumberFormat()->setFormatCode('dd/mm/yyyy');
        (new Xlsx($book))->save($this->path);
        $book->disconnectWorksheets();
    }

    public function testTextDateInFormattedCell(): void
    {
        $this->write('USD 100');
        $this->assertSame('2026-03-01', $this->read()[0]['tanggal']);
    }

    public function testMissingAmountDigits(): void
    {
        $this->write('USD');
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Nominal');
        $this->read();
    }
}
