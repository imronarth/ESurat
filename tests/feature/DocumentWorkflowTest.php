<?php

use App\Libraries\DocumentNumber;
use App\Libraries\ExcelExport;
use App\Libraries\ExcelImport;
use App\Models\DocumentModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Documents;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\Support\ESuratTestCase;

// Invented, not observed. Check against the anonymized production snapshot when available.
final class DocumentWorkflowTest extends ESuratTestCase
{
    use FeatureTestTrait;

    private const CASES = [
        'fpsti' => ['fpsti', 'pihakpertama', 8, '', 'pihakkedua'],
        'pks' => ['pks', 'pihakpertama', 7, '', 'pihakkedua'],
        'pc' => ['project_charter', 'pihakpertama', 6, '', 'pihakkedua'],
        'wo' => ['work_order', 'pihakpertama', 5, '', 'pihakkedua'],
        'spk' => ['spk', 'id_menyetujui', 4, '', 'ditujukan'],
        'nr' => ['notulen_rapat', 'menyetujui', 2, 'NR-IT-', 'ditujukan'],
    ];

    public function prefixes(): iterable
    {
        foreach (self::CASES as $type => $case) {
            foreach (['smit' => 'PHI53100', 'itprgs' => 'PHI53110', 'itbusol' => 'PHI53120'] as $division => $code) {
                yield $type . '_' . $division => [$type, $division, $code];
            }
        }
    }

    public function types(): iterable
    {
        foreach (self::CASES as $type => $case) {
            yield $type => [$type];
        }
    }

    /** @dataProvider prefixes */
    public function testSave(string $type, string $division, string $code): void
    {
        [$table, $column, $id, $prefix, $recipient] = self::CASES[$type];
        $path = $type . '_' . $division;
        $input = ['tanggal' => '2026-03-01', 'pic' => 'Staff', $recipient => 'Partner', 'perihal' => 'Test'];
        if ($type === 'spk') {
            $input += ['jumlah' => '1.250', 'currency_jumlah' => 'USD'];
        }
        $this->withSession($this->account('user1'))->post("$path/save", $input)->assertRedirectTo(site_url($path));
        $number = $prefix . "001/$code/2026-S0";
        $this->seeInDatabase($table, [
            'No_Surat' => $number, $column => Documents::IDS[$division], 'id_surat' => $id,
            $recipient => 'Partner', 'pic' => 'Staff',
        ]);
        if ($type === 'spk') {
            $this->seeInDatabase($table, ['Nominal' => 1250, 'currency' => 'USD']);
        }
        $this->assertSame('Test', (new DocumentModel())->forType($type)->record(Documents::IDS[$division], $number)['perihal']);
    }

    /** @dataProvider types */
    public function testImportAndBackdate(string $type): void
    {
        [$table, , , $prefix, $recipient] = self::CASES[$type];
        $path = tempnam(WRITEPATH, 'test');
        $excel = new ExcelExport();
        try {
            file_put_contents($path, $excel->template('Staff', $type));
            $book = IOFactory::load($path);
            $book->getActiveSheet()->fromArray($type === 'spk' ? [
                ['01/03/2026', 'A', 'First', 'USD 125', 'Staff'],
                ['03/03/2026', 'B', 'Last', 'IDR 100', 'Staff'],
            ] : [
                ['01/03/2026', 'A', 'First', 'Staff'],
                ['03/03/2026', 'B', 'Last', 'Staff'],
            ], null, 'A2');
            (new Xlsx($book))->save($path);
            $rows = (new ExcelImport())->read(new UploadedFile($path, 'fixture.xlsx'), null, $type);
            $allocator = new DocumentNumber($this->db, 1, $type);
            $end = '/PHI53100/2026-S0';
            $this->assertSame([$prefix . '001' . $end, $prefix . '002' . $end], $allocator->store($rows));
            $rows[0]['tanggal'] = '2026-03-02';
            $this->assertSame([$prefix . '001A' . $end], $allocator->store([$rows[0]], true));
            $this->seeInDatabase($table, [$recipient => 'B', 'tanggal' => '2026-03-03']);
            $data = (new DocumentModel())->forType($type)->export(1, '2026-03-02', '2026-03-03');
            file_put_contents($path, $excel->build($data, 'smit', $type, true));
            $sheet = IOFactory::load($path)->getActiveSheet();
            $this->assertSame($prefix . '001A' . $end, $sheet->getCell('C3')->getValue());
            $this->assertSame(4, $sheet->getHighestDataRow());
        } finally {
            unlink($path);
        }
    }
}
