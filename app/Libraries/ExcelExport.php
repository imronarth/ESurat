<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

final class ExcelExport
{
    public const DATE = 'dd/mm/yyyy';
    public const RUPIAH = 'Rp #,##0_-';
    public const USD = '$#,##0_-';

    // The archive filenames and worksheet titles use different division labels.
    private const BOOKS = [
        'smit' => [
            'ba' => ['Data BA Senior Manager IT.xlsx', 'Daftar Berita Acara Sr. Manager IT'],
            'nr' => ['Data NR Senior Manager IT.xlsx', 'Daftar Notulen Rapat Sr. Manager IT'],
            'sp' => ['Data SP3 Senior Manager IT.xlsx', 'Daftar SP3 Sr. Manager IT'],
            'spk' => ['Data SPK Senior Manager IT.xlsx', 'Daftar SPK Sr. Manager IT'],
            'wo' => ['Data WO Senior Manager IT.xlsx', 'Daftar Work Order Sr. Manager IT'],
            'pc' => ['Data PC Senior Manager IT.xlsx', 'Daftar Project Charter Sr. Manager IT'],
            'pks' => ['Data PKS Senior Manager IT.xlsx', 'Daftar Perjanjian Kerjasama Sr. Manager IT'],
            'fpsti' => ['Data FPSTI Senior Manager IT.xlsx', 'Daftar Permintaan Sarana TI Sr. Manager IT'],
        ],
        'itprgs' => [
            'ba' => ['Data BA Manager IT PRGS.xlsx', 'Daftar Berita Acara Manager IT Planning, Rel., Gov. & Security'],
            'nr' => ['Data NR Manager IT PRGS.xlsx', 'Daftar Notulen Rapat Manager IT Planning, Rel., Gov. & Security'],
            'sp' => ['Data SP3 Manager IT PRGS.xlsx', 'Daftar SP3 IT PRGS'],
            'spk' => ['Data SPK Manager IT PRGS.xlsx', 'Daftar SPK Manager IT PRGS'],
            'wo' => ['Data WO Manager IT PRGS.xlsx', 'Daftar Work Order Manager IT PRGS'],
            'pc' => ['Data PC Manager IT PRGS.xlsx', 'Daftar Project Charter Manager IT PRGS'],
            'pks' => ['Data PKS Manager IT PRGS.xlsx', 'Daftar Perjanjian Kerjasama Manager IT PRGS'],
            'fpsti' => ['Data FPSTI Manager IT PRGS.xlsx', 'Daftar Permintaan Sarana TI Manager IT PRGS'],
        ],
        'itbusol' => [
            'ba' => ['Data BA Manager IT Business Solutions.xlsx', 'Daftar Berita Acara Manager IT Business Solutions'],
            'nr' => ['Data NR Manager IT Business Solutions.xlsx', 'Daftar Notulen Rapat Manager IT Business Solutions'],
            'sp' => ['Data SP3 Manager IT Bussines Solution.xlsx', 'Daftar SP3 Manager Business Solutions'],
            'spk' => ['Data SPK Manager IT Bussines Solutions.xlsx', 'Daftar SPK Manager IT Bussines Solutions'],
            'wo' => ['Data WO Manager IT Busol.xlsx', 'Daftar Work Order Manager IT Busol'],
            'pc' => ['Data PC Manager IT Busol.xlsx', 'Daftar Project Charter Manager IT Busol'],
            'pks' => ['Data PKS Manager IT Busol.xlsx', 'Daftar Perjanjian Kerjasama Manager IT Busol'],
            'fpsti' => ['Data FPSTI Manager IT Busol.xlsx', 'Daftar Permintaan Sarana TI Manager IT Busol'],
        ],
    ];

    private function columns(string $type, string $division, bool $individual): array
    {
        switch ($type) {
            case 'sp':
                return [
                    'No' => '#',
                    'Tanggal' => 'tanggal',
                    'No. SP-3' => 'no_sp3',
                    'Jenis' => 'SP3',
                    'GL Account' => 'gl_account',
                    'PO' => 'po',
                    'SA' => 'sa',
                    'Cost Center' => 'cost_ctr',
                    'No Kontrak' => 'no_kontrak',
                    'Ditujukan' => 'ditujukan',
                    'Dari' => 'dari',
                    'Untuk Pembayaran' => 'inf_byr',
                    ($division === 'itprgs' ? 'USER' : 'Vendor') => 'user_sp3',
                    'Jumlah (Rp)' => 'tot_sp3',
                    'Lampiran' => 'lampiran',
                    'Tanggal Hardcopy Diserahkan ke Finance' => 'hc_give',
                    'PIC' => 'pic',
                    'Keterangan' => 'keterangan',
                    'Dokumen' => 'dokumen',
                    'Created At' => 'created_at',
                ];
            case 'spk':
                return [
                    'No' => '#',
                    'Tanggal' => 'Tanggal',
                    'No Surat' => 'No_Surat',
                    'Menyetujui' => 'Menyetujui',
                    'Ditujukan' => 'Ditujukan',
                    'Perihal' => 'Perihal',
                    'Nominal' => 'Nominal',
                    'PIC' => 'pic',
                    'Lampiran' => 'Lampiran',
                    'Keterangan' => 'Keterangan',
                    'Dokumen' => 'dokumen',
                    'Created At' => 'created_at',
                ];
            case 'nr':
                if (!$individual && $division === 'itbusol') {
                    return [
                        'No' => '#',
                        'Tanggal' => 'tanggal',
                        'No Surat' => 'No_Surat',
                        'Menyetujui' => 'Menyetujui',
                        'Ditujukan' => 'Ditujukan',
                        'Perihal' => 'Perihal',
                        'Keterangan' => 'Keterangan',
                        'Lampiran' => 'Lampiran',
                        'Dokumen' => 'dokumen',
                        'Created At' => 'created_at',
                    ];
                }
                return [
                    'No' => '#',
                    'Tanggal' => 'tanggal',
                    'No Surat' => 'No_Surat',
                    'Menyetujui' => 'Menyetujui',
                    'Ditujukan' => 'Ditujukan',
                    'Perihal' => 'Perihal',
                    'PIC' => 'pic',
                    'Lampiran' => 'Lampiran',
                    'Keterangan' => 'Keterangan',
                    'Dokumen' => 'dokumen',
                    'Created At' => 'created_at',
                ];
            default:
                return [
                    'No' => '#',
                    'Tanggal' => 'tanggal',
                    'No Surat' => 'No_Surat',
                    'Pihak Pertama' => 'PihakPertama',
                    'Pihak Kedua' => 'PihakKedua',
                    'Perihal' => 'Perihal',
                    'PIC' => 'pic',
                    'Lampiran' => 'Lampiran',
                    'Keterangan' => 'Keterangan',
                    'Dokumen' => 'dokumen',
                    'Created At' => 'created_at',
                ];
        }
    }

    public function archive(string $scope, callable $load): string
    {
        $folders = ['smit' => 'Sr Manager IT', 'itprgs' => 'IT PRGS', 'itbusol' => 'IT Bussines Solution'];
        $path = tempnam(WRITEPATH, 'backup');
        $zip = new \ZipArchive();
        try {
            if ($zip->open($path, \ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Gagal membuat ZIP');
            }
            foreach (self::BOOKS as $division => $books) {
                if ($scope !== 'all' && $division !== $scope) {
                    continue;
                }
                $prefix = $scope === 'all' ? $folders[$division] . '/' : '';
                foreach ($books as $type => [$filename]) {
                    $bytes = $this->build($load($type, $division), $division, $type);
                    if (!$zip->addFromString($prefix . $filename, $bytes)) {
                        throw new \RuntimeException('Gagal menambahkan Excel');
                    }
                }
            }
            if (!$zip->close()) {
                throw new \RuntimeException('Gagal menyimpan ZIP');
            }
            return file_get_contents($path);
        } finally {
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    public static function filename(string $type, string $division, bool $all): string
    {
        $name = self::BOOKS[$division][$type][0];
        if ($type === 'spk' && $division === 'itbusol') {
            $name = 'Data SPK Manager IT Busol.xlsx';
        }
        if ($type === 'sp' && $division === 'smit') {
            return $name;
        }
        return $all ? 'Data All ' . substr($name, 5) : $name;
    }

    public function build(array $data, string $division, string $type = 'ba', bool $individual = false): string
    {
        $columns = $this->columns($type, $division, $individual);
        $end = chr(64 + count($columns));
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        // judul header
        $styleJudul = [
            'font' => [
                'color' => [
                    'rgb' => '000000'
                ],
                'bold' => true,
                'size' => 12
            ],
            'fill' => [
                'fillType' =>  fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'FFFF00'
                ]
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]

        ];
        // buka spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // font default
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Times New Roman')
            ->setSize(10);

        $sheet->setCellValue('A1', self::BOOKS[$division][$type][1]);
        $sheet->mergeCells("A1:{$end}1");
        $sheet->getStyle('A1')->getFont()->setSize(20);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->fromArray(array_keys($columns), null, 'A2');
        $sheet->getStyle("A2:{$end}2")->applyFromArray($styleJudul);
        $line = 2;
        foreach ($data as $row) {
            $line++;
            $letter = 'A';
            foreach ($columns as $field) {
                $value = $field === '#' ? $line - 2 : ($field === 'SP3' ? 'SP3' : $row[$field]);
                $sheet->setCellValue($letter . $line, $value);
                $letter++;
            }
            $cancelled = ($row['Keterangan'] ?? $row['keterangan'] ?? '') === 'Nomor Batal Digunakan';
            if ($cancelled && !(!$individual && $type === 'nr' && $division === 'itbusol')) {
                $sheet->getStyle("A{$line}:{$end}{$line}")->applyFromArray(['font' => ['color' => ['rgb' => 'FF0000']]]);
            }
            if ($type === 'sp' || $type === 'spk') {
                $amount = $type === 'sp' ? 'N' : 'G';
                $sheet->getStyle($amount . $line)->getNumberFormat()
                    ->setFormatCode($row['currency'] === 'USD' ? self::USD : self::RUPIAH);
            }
        }
        foreach (range('A', $end) as $letter) {
            $sheet->getColumnDimension($letter)->setAutoSize(true);
        }
        $sheet->getRowDimension(1)->setRowHeight(70, 'px');
        for ($i = 2; $i <= $line; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(60, 'px');
        }
        $sheet->getStyle("B2:B$line")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        if ($type === 'sp') {
            $sheet->getStyle("P2:P$line")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        }
        $sheet->getStyle("{$end}2:{$end}{$line}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        $sheet->getStyle("A2:{$end}{$line}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        return $this->write($spreadsheet);
    }

    public function template(string $person, string $type = 'ba'): string
    {
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $styleJudul = [
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]

        ];
        // buka spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // font default
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Times New Roman')
            ->setSize(10);
        $headers = ['Tanggal(dd/mm/yyyy) mandatory',
            in_array($type, ['nr', 'spk'], true) ? 'Ditujukan mandatory' : 'Pihak Kedua mandatory',
            'Perihal mandatory'];
        if ($type === 'spk') {
            $headers[] = 'Nominal mandatory';
        }
        $headers = array_merge($headers, ['PIC mandatory', 'Lampiran', 'Keterangan']);
        if ($type === 'sp') {
            $headers = ['Tanggal(dd/mm/yyyy) mandatory', 'GL Account mandatory', 'PO', 'SA mandatory',
                'Cost Center mandatory', 'No Kontrak', 'Untuk Pembayaran mandatory', 'Vendor mandatory',
                'Jumlah Pembayaran(Angka) mandatory', 'Lampiran', 'Hardcopy Diserahkan', 'PIC mandatory', 'Keterangan'];
            $sheet->getStyle('K')->getNumberFormat()->setFormatCode(self::DATE);
        }
        $end = chr(64 + count($headers));
        $sheet->fromArray($headers, null, 'A1');
        $sheet->setCellValue(chr(65 + array_search('PIC mandatory', $headers, true)) . '2', $person);
        $spreadsheet->getActiveSheet()
            ->getStyle('A')
            ->getNumberFormat()
            ->setFormatCode(self::DATE);
        $spreadsheet->getActiveSheet()
            ->getStyle("A1:{$end}1")
            ->applyFromArray($styleJudul);
        $char = range('A', $end);
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        return $this->write($spreadsheet);
    }

    private function write(Spreadsheet $spreadsheet): string
    {
        $path = tempnam(WRITEPATH, 'xlsx');
        try {
            (new Xlsx($spreadsheet))->save($path);
            return file_get_contents($path);
        } finally {
            $spreadsheet->disconnectWorksheets();
            unlink($path);
        }
    }
}
