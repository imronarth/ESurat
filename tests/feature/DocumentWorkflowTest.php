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
        'sp' => ['sp3', 'dari', 3, '', 'user'],
        'fpsti' => ['fpsti', 'pihakpertama', 8, '', 'pihakkedua'],
        'pks' => ['pks', 'pihakpertama', 7, '', 'pihakkedua'],
        'pc' => ['project_charter', 'pihakpertama', 6, '', 'pihakkedua'],
        'wo' => ['work_order', 'pihakpertama', 5, '', 'pihakkedua'],
        'spk' => ['spk', 'id_menyetujui', 4, '', 'ditujukan'],
        'nr' => ['notulen_rapat', 'menyetujui', 2, 'NR-IT-', 'ditujukan'],
    ];

    private function paymentRecipient(): void
    {
        $this->db->table('bagan_org')->insert([
            'id_bo' => 4, 'nama_bagan' => 'Test recipient', 'kode_bagan' => 'TEST',
        ]);
    }

    public function testPaymentImport(): void
    {
        $this->paymentRecipient();
        $path = tempnam(WRITEPATH, 'test');
        $excel = new ExcelExport();
        try {
            file_put_contents($path, $excel->template('Staff', 'sp'));
            $book = IOFactory::load($path);
            $sheet = $book->getActiveSheet();
            $this->assertSame('Staff', $sheet->getCell('L2')->getValue());
            $sheet->fromArray([
                ['01/03/2026', 'GL', null, 'SA', 'CC', null, 'Test', 'Vendor', 'USD 100', null, '02/03/2026', 'Staff'],
                ['03/03/2026', 'GL', null, 'SA', 'CC', null, 'Test', 'Vendor', 'IDR 200', null, null, 'Staff'],
            ], null, 'A2');
            (new Xlsx($book))->save($path);
            $rows = (new ExcelImport())->read(new UploadedFile($path, 'fixture.xlsx'), null, 'sp');
            $allocator = new DocumentNumber($this->db, 1, 'sp');
            $end = '/PHI53100/2026-S4';
            $this->assertSame(['001' . $end, '002' . $end], $allocator->store($rows));
            $rows[0]['tanggal'] = '2026-03-02';
            $this->assertSame(['001A' . $end], $allocator->store([$rows[0]], true));
            $data = (new DocumentModel())->forType('sp')->export(1, null, null);
            $this->assertSame('2026-03-02', substr($data[0]['hc_give'], 0, 10));
            file_put_contents($path, $excel->build($data, 'smit', 'sp', true));
            $sheet = IOFactory::load($path)->getActiveSheet();
            $this->assertSame('001A' . $end, $sheet->getCell('C4')->getValue());
            $this->assertEquals(100, $sheet->getCell('N3')->getValue());
        } finally {
            unlink($path);
        }
    }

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
            if ($type !== 'sp') {
                yield $type => [$type];
            }
        }
    }

    /** @dataProvider prefixes */
    public function testSave(string $type, string $division, string $code): void
    {
        [$table, $column, $id, $prefix, $recipient] = self::CASES[$type];
        $path = $type . '_' . $division;
        $input = ['tanggal' => '2026-03-01', 'pic' => 'Staff', $recipient => 'Partner', 'perihal' => 'Test'];
        if ($type === 'sp') {
            $this->paymentRecipient();
            $input += ['gl_account' => 'GL', 'sa' => 'SA', 'cost_ctr' => 'CC', 'inf_byr' => 'Test',
                'jumlah' => '1.250', 'currency_jumlah' => '2'];
        }
        if ($type === 'spk') {
            $input += ['jumlah' => '1.250', 'currency_jumlah' => 'USD'];
        }
        $this->withSession($this->account('user1'))->post("$path/save", $input)->assertRedirectTo(site_url($path));
        if ($type === 'sp') {
            $this->seeInDatabase('sp3', [
                'no_sp3' => "001/$code/2026-S4", 'dari' => Documents::IDS[$division], 'id_surat' => 3,
                'ditujukan' => 4, 'ditujukan_nama' => 'Test recipient', 'user_sp3' => 'Partner',
                'tot_sp3' => 1250, 'currency' => 'USD',
            ]);
            return;
        }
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

    public function documentTypes(): iterable
    {
        foreach (Documents::TYPES as $type => $definition) {
            yield $type => [$type];
        }
    }

    /** @dataProvider documentTypes */
    public function testSharedPagesAndUpdate(string $type): void
    {
        $path = $type . '_smit';
        $key = $type === 'sp' ? 'no_sp3' : 'no_surat';
        $data = ['tanggal' => '2026-04-04', 'pic' => 'Sample staff'];
        if ($type === 'sp') {
            $this->paymentRecipient();
            $data += ['gl_account' => 'GL', 'sa' => 'SA', 'cost_ctr' => 'CC', 'inf_byr' => 'Test',
                'user_sp3' => 'Vendor', 'tot_sp3' => 350, 'currency' => 'USD'];
        } else {
            $data += [in_array($type, ['spk', 'nr'], true) ? 'ditujukan' : 'pihakkedua' => 'Partner', 'perihal' => 'Test'];
            if ($type === 'spk') {
                $data += ['nominal' => 350, 'currency' => 'USD'];
            }
        }
        [$number] = (new DocumentNumber($this->db, 1, $type))->store([$data]);
        $session = $this->account('admin1');
        $this->withSession($session)->get("$path/$number")->assertSee('Sample staff');
        $edit = $this->withSession($session)->get("$path/edit/$number");
        $edit->assertSee('Sample staff');
        $this->assertStringContainsString('name="' . $key . '"', $edit->getBody());
        if (isset($data['currency'])) {
            $edit->assertSee('350');
            $data += ['jumlah' => '400', 'currency_jumlah' => 'IDR'];
        }
        if ($type === 'sp') {
            $data['user'] = 'Vendor';
        }
        $data[$key] = $number;
        $data['pic'] = 'Updated';
        $this->withSession($session)->post("$path/update/$number", $data)->assertRedirectTo(site_url($path));
        $this->assertSame('Updated', (new DocumentModel())->forType($type)->record(1, $number)['pic']);
        $this->withSession($session)->post("$path/save", [])->assertRedirectTo(site_url("$path/create"));
    }

    public function testBusolMeetingReportLayouts(): void
    {
        $excel = new ExcelExport();
        $path = tempnam(WRITEPATH, 'test');
        try {
            foreach ([true => 'PIC', false => 'Keterangan'] as $individual => $caption) {
                file_put_contents($path, $excel->build([], 'itbusol', 'nr', (bool) $individual));
                $sheet = IOFactory::load($path)->getActiveSheet();
                $this->assertSame($caption, $sheet->getCell('G2')->getValue());
            }
        } finally {
            unlink($path);
        }
    }
}
