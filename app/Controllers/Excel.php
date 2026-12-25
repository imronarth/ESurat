<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\I18n\Time;
use App\Models\BeritaAcaraModel;
use App\Models\FPSTIModel;
use App\Models\NotulenRapatModel;
use App\Models\PKSModel;
use App\Models\ProjectCharterModel;
use App\Models\SpkModel;
use App\Models\WorkOrderModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Excel extends BaseController
{
    protected $BeritaAcaraModel;
    protected $NotulenRapatModel;
    protected $SpkModel;
    protected $WOModel;
    protected $PCModel;
    protected $PKSModel;
    protected $FPSTIModel;
    protected $tmpwrite;
    public function __construct()
    {
        $this->BeritaAcaraModel = new BeritaAcaraModel();
        $this->NotulenRapatModel = new NotulenRapatModel();
        $this->SpkModel = new SpkModel();
        $this->WOModel = new WorkOrderModel();
        $this->PCModel = new ProjectCharterModel();
        $this->PKSModel = new PKSModel();
        $this->FPSTIModel = new FPSTIModel();
        $this->tmpwrite = tmpwrite;
    }
    public function index()
    {
        $data = [
            'headtitle' => 'E-Surat',
            'title' => 'Backup Data Surat',
            'title_view' => 'Backup Data Surat',
            'isi' => 'backup/v_index_backup_excel',
            'url' => "/excel"
        ];
        return view('layout/v_wrapper', $data);
    }
    public function smit()
    {
        // excel ba
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->BeritaAcaraModel->getDataExcel(1)->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Berita Acara Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameBA = 'Data BA Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameBA);

        // excel NR
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->NotulenRapatModel->getdataExcel(1)->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Notulen Rapat Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameNR = 'Data NR Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameNR);

        // excel SP3
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->db->table('sp3')->select('no_sp3, tanggal, gl_account, po, sa, cost_ctr, no_kontrak, 
            ditujukan_nama as ditujukan, dari_nama as dari, inf_byr, user_sp3, tot_sp3, lampiran, hc_give, 
            keterangan, dokumen, created_at, pic, currency')->where('dari', 1)->orderBy('tanggal ASC, created_at ASC')
            ->get()->getResultArray();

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
        //Set Default Teks
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Times New Roman')
            ->setSize(10);

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SP3 Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:T1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No. SP-3')
            ->setCellValue('D2', 'Jenis')
            ->setCellValue('E2', 'GL Account')
            ->setCellValue('F2', 'PO')
            ->setCellValue('G2', 'SA')
            ->setCellValue('H2', 'Cost Center')
            ->setCellValue('I2', 'No Kontrak')
            ->setCellValue('J2', 'Ditujukan')
            ->setCellValue('K2', 'Dari')
            ->setCellValue('L2', 'Untuk Pembayaran')
            ->setCellValue('M2', 'Vendor')
            ->setCellValue('N2', 'Jumlah (Rp)')
            ->setCellValue('O2', 'Lampiran')
            ->setCellValue('P2', 'Tanggal Hardcopy Diserahkan ke Finance')
            ->setCellValue('Q2', 'PIC')
            ->setCellValue('R2', 'Keterangan')
            ->setCellValue('S2', 'Dokumen')
            ->setCellValue('T2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $jenis = 'SP3';
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['no_sp3'])
                ->setCellValue('D' . $column, $jenis)
                ->setCellValue('E' . $column, $d['gl_account'])
                ->setCellValue('F' . $column, $d['po'])
                ->setCellValue('G' . $column, $d['sa'])
                ->setCellValue('H' . $column, $d['cost_ctr'])
                ->setCellValue('I' . $column, $d['no_kontrak'])
                ->setCellValue('J' . $column, $d['ditujukan'])
                ->setCellValue('K' . $column, $d['dari'])
                ->setCellValue('L' . $column, $d['inf_byr'])
                ->setCellValue('M' . $column, $d['user_sp3'])
                ->setCellValue('N' . $column, $d['tot_sp3'])
                ->setCellValue('O' . $column, $d['lampiran'])
                ->setCellValue('P' . $column, $d['hc_give'])
                ->setCellValue('Q' . $column, $d['pic'])
                ->setCellValue('R' . $column, $d['keterangan'])
                ->setCellValue('S' . $column, $d['dokumen'])
                ->setCellValue('T' . $column, $d['created_at']);
            if ($d['keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'T' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            if ($d['currency'] == 'USD') {
                // set nominal
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'T');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('P2:P' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('T2:T' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSP3 = 'Data SP3 Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameSP3);

        // excel spk smit
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->SpkModel->getdataExcel('1')->getResultArray();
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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SPK Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:L1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'Nominal')
            ->setCellValue('H2', 'PIC')
            ->setCellValue('I2', 'Lampiran')
            ->setCellValue('J2', 'Keterangan')
            ->setCellValue('K2', 'Dokumen')
            ->setCellValue('L2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['Tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['Nominal'])
                ->setCellValue('H' . $column, $d['pic'])
                ->setCellValue('I' . $column, $d['Lampiran'])
                ->setCellValue('J' . $column, $d['Keterangan'])
                ->setCellValue('K' . $column, $d['dokumen'])
                ->setCellValue('L' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'L' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            }
            if ($d['currency'] == 'USD') {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'L');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        // height judul
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        // height data
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('L2:L' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSPK = 'Data SPK Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameSPK);

        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->WOModel->getDataExcel('1')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Work Order Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameWOSMIT = 'Data WO Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameWOSMIT); //save file excel

        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PCModel->getDataExcel('1')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Project Charter Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePCSMIT = 'Data PC Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNamePCSMIT); //save file excel

        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PKSModel->getDataExcel('1')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Perjanjian Kerjasama Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePKSSMIT = 'Data PKS Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNamePKSSMIT); //save file excel

        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->FPSTIModel->getDataExcel('1')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Permintaan Sarana TI Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameFPSTISMIT = 'Data FPSTI Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameFPSTISMIT); //save file excel
        // nama zip
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        $zipname = "Excel Sr Manager IT-" . $date . "-" . $time . ".zip";
        // jalankan zip archive
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE);
        // $zip->addFile($fileNameBA, "test/" . $fileNameBA); // parameter kedua nambah direktori di zip
        $zip->addFile($this->tmpwrite . $fileNameBA);
        $zip->addFile($this->tmpwrite . $fileNameNR);
        $zip->addFile($this->tmpwrite . $fileNameSP3);
        $zip->addFile($this->tmpwrite . $fileNameSPK);
        $zip->addFile($this->tmpwrite . $fileNameWOSMIT);
        $zip->addFile($this->tmpwrite . $fileNamePCSMIT);
        $zip->addFile($this->tmpwrite . $fileNamePKSSMIT);
        $zip->addFile($this->tmpwrite . $fileNameFPSTISMIT);
        // tutup zip
        $zip->close();
        // hapus file excel
        if (file_exists($this->tmpwrite . $fileNameBA)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameBA);
        }
        if (file_exists($this->tmpwrite . $fileNameNR)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameNR);
        }
        if (file_exists($this->tmpwrite . $fileNameSP3)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSP3);
        }
        if (file_exists($this->tmpwrite . $fileNameSPK)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSPK);
        }
        if (file_exists($this->tmpwrite . $fileNameWOSMIT)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameWOSMIT);
        }
        if (file_exists($this->tmpwrite . $fileNamePCSMIT)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePCSMIT);
        }
        if (file_exists($this->tmpwrite . $fileNamePKSSMIT)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePKSSMIT);
        }
        if (file_exists($this->tmpwrite . $fileNameFPSTISMIT)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameFPSTISMIT);
        }
        // ambil data zip lalu hapus
        $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
        if (file_exists($this->tmpwrite . $zipname)) { //hapus excelnya.
            unlink($this->tmpwrite . $zipname);
        }
        return $this->response->download($zipname, $file_content);
    }
    // method it prgs
    public function itprgs()
    {
        // excel ba itprgs
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->BeritaAcaraModel->getDataExcel(2)->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Berita Acara Manager IT Planning, Rel., Gov. & Security");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameBAPrgs = 'Data BA Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameBAPrgs);

        // excel nr_itprgs
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->NotulenRapatModel->getdataExcel(2)->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Notulen Rapat Manager IT Planning, Rel., Gov. & Security");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameNRPrgs = 'Data NR Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameNRPrgs);

        // excel sp3 prgs
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->db->table('sp3')->select('no_sp3, tanggal, gl_account, po, sa, cost_ctr, no_kontrak, 
            ditujukan_nama as ditujukan, dari_nama as dari, inf_byr, user_sp3, tot_sp3, lampiran, hc_give, 
            keterangan, dokumen, created_at, pic, currency')->where('dari', 2)->orderBy('tanggal ASC, created_at ASC')
            ->get()->getResultArray();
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
        // open spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        //Set Default Teks
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Times New Roman')
            ->setSize(10);

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SP3 IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:T1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No. SP-3')
            ->setCellValue('D2', 'Jenis')
            ->setCellValue('E2', 'GL Account')
            ->setCellValue('F2', 'PO')
            ->setCellValue('G2', 'SA')
            ->setCellValue('H2', 'Cost Center')
            ->setCellValue('I2', 'No Kontrak')
            ->setCellValue('J2', 'Ditujukan')
            ->setCellValue('K2', 'Dari')
            ->setCellValue('L2', 'Untuk Pembayaran')
            ->setCellValue('M2', 'USER')
            ->setCellValue('N2', 'Jumlah (Rp)')
            ->setCellValue('O2', 'Lampiran')
            ->setCellValue('P2', 'Tanggal Hardcopy Diserahkan ke Finance')
            ->setCellValue('Q2', 'PIC')
            ->setCellValue('R2', 'Keterangan')
            ->setCellValue('S2', 'Dokumen')
            ->setCellValue('T2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $jenis = 'SP3';
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['no_sp3'])
                ->setCellValue('D' . $column, $jenis)
                ->setCellValue('E' . $column, $d['gl_account'])
                ->setCellValue('F' . $column, $d['po'])
                ->setCellValue('G' . $column, $d['sa'])
                ->setCellValue('H' . $column, $d['cost_ctr'])
                ->setCellValue('I' . $column, $d['no_kontrak'])
                ->setCellValue('J' . $column, $d['ditujukan'])
                ->setCellValue('K' . $column, $d['dari'])
                ->setCellValue('L' . $column, $d['inf_byr'])
                ->setCellValue('M' . $column, $d['user_sp3'])
                ->setCellValue('N' . $column, $d['tot_sp3'])
                ->setCellValue('O' . $column, $d['lampiran'])
                ->setCellValue('P' . $column, $d['hc_give'])
                ->setCellValue('Q' . $column, $d['pic'])
                ->setCellValue('R' . $column, $d['keterangan'])
                ->setCellValue('S' . $column, $d['dokumen'])
                ->setCellValue('T' . $column, $d['created_at']);
            if ($d['keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'T' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            if ($d['currency'] == 'USD') {
                // set nominal
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'T');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('P2:P' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('T2:T' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSP3Prgs = 'Data SP3 Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameSP3Prgs);

        // excel SPK
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->SpkModel->getdataExcel('2')->getResultArray();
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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SPK Manager IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:L1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'Nominal')
            ->setCellValue('H2', 'PIC')
            ->setCellValue('I2', 'Lampiran')
            ->setCellValue('J2', 'Keterangan')
            ->setCellValue('K2', 'Dokumen')
            ->setCellValue('L2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['Tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['Nominal'])
                ->setCellValue('H' . $column, $d['pic'])
                ->setCellValue('I' . $column, $d['Lampiran'])
                ->setCellValue('J' . $column, $d['Keterangan'])
                ->setCellValue('K' . $column, $d['dokumen'])
                ->setCellValue('L' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'L' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            }
            if ($d['currency'] == 'USD') {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'L');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        // height judul
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        // height data
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('L2:L' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSPKPrgs = 'Data SPK Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameSPKPrgs);
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->WOModel->getDataExcel('2')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Work Order Manager IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameWOITPRGS = 'Data WO Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameWOITPRGS); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PCModel->getDataExcel('2')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Project Charter Manager IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePCITPRGS = 'Data PC Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNamePCITPRGS); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PKSModel->getDataExcel('2')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Perjanjian Kerjasama Manager IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePKSITPRGS = 'Data PKS Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNamePKSITPRGS); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->FPSTIModel->getDataExcel('2')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Permintaan Sarana TI Manager IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameFPSTIITPRGS = 'Data FPSTI Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameFPSTIITPRGS); //save file excel
        // nama zip
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        $zipname = "Excel Manager IT PRGS-" . $date . "-" . $time . ".zip";
        // jalankan zip archive
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE);
        $zip->addFile($this->tmpwrite . $fileNameBAPrgs);
        $zip->addFile($this->tmpwrite . $fileNameNRPrgs);
        $zip->addFile($this->tmpwrite . $fileNameSP3Prgs);
        $zip->addFile($this->tmpwrite . $fileNameSPKPrgs);
        $zip->addFile($this->tmpwrite . $fileNameWOITPRGS);
        $zip->addFile($this->tmpwrite . $fileNamePCITPRGS);
        $zip->addFile($this->tmpwrite . $fileNamePKSITPRGS);
        $zip->addFile($this->tmpwrite . $fileNameFPSTIITPRGS);
        // tutup zip
        $zip->close();
        // hapus file excel
        if (file_exists($this->tmpwrite . $fileNameBAPrgs)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameBAPrgs);
        }
        if (file_exists($this->tmpwrite . $fileNameNRPrgs)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameNRPrgs);
        }
        if (file_exists($this->tmpwrite . $fileNameSP3Prgs)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSP3Prgs);
        }
        if (file_exists($this->tmpwrite . $fileNameSPKPrgs)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSPKPrgs);
        }
        if (file_exists($this->tmpwrite . $fileNameWOITPRGS)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameWOITPRGS);
        }
        if (file_exists($this->tmpwrite . $fileNamePCITPRGS)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePCITPRGS);
        }
        if (file_exists($this->tmpwrite . $fileNamePKSITPRGS)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePKSITPRGS);
        }
        if (file_exists($this->tmpwrite . $fileNameFPSTIITPRGS)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameFPSTIITPRGS);
        }
        // ambil data zip lalu hapus
        $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
        if (file_exists($this->tmpwrite . $zipname)) { //hapus excelnya.
            unlink($this->tmpwrite . $zipname);
        }
        return $this->response->download($zipname, $file_content);
    }
    public function itbusol()
    {
        // excel ba
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->BeritaAcaraModel->getDataExcel(3)->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Berita Acara Manager IT Business Solutions");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameBABusol = 'Data BA Manager IT Business Solutions.xlsx';
        $writer->save($this->tmpwrite . $fileNameBABusol);

        // excel nr_busol
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->NotulenRapatModel->getdataExcel('3')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Notulen Rapat Manager IT Business Solutions");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:J1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'Keterangan')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Dokumen')
            ->setCellValue('J2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:J2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['Keterangan'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['dokumen'])
                ->setCellValue('J' . $column, $d['created_at']);
            $column++;
            $no_urut++;
        }
        $char = range('A', 'J');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('J2:J' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:J' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameNRBusol = 'Data NR Manager IT Business Solutions.xlsx';
        $writer->save($this->tmpwrite . $fileNameNRBusol);

        // save excel sp3 busol
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->db->table('sp3')->select('no_sp3, tanggal, gl_account, po, sa, cost_ctr, no_kontrak, 
            ditujukan_nama as ditujukan, dari_nama as dari, inf_byr,user_sp3, tot_sp3, lampiran, hc_give, 
            keterangan, dokumen, created_at, pic, currency')->where('dari', 3)->orderBy('tanggal ASC, created_at ASC')
            ->get()->getResultArray();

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
        //Set Default Teks
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Times New Roman')
            ->setSize(10);

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SP3 Manager Business Solutions");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:T1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No. SP-3')
            ->setCellValue('D2', 'Jenis')
            ->setCellValue('E2', 'GL Account')
            ->setCellValue('F2', 'PO')
            ->setCellValue('G2', 'SA')
            ->setCellValue('H2', 'Cost Center')
            ->setCellValue('I2', 'No Kontrak')
            ->setCellValue('J2', 'Ditujukan')
            ->setCellValue('K2', 'Dari')
            ->setCellValue('L2', 'Untuk Pembayaran')
            ->setCellValue('M2', 'Vendor')
            ->setCellValue('N2', 'Jumlah (Rp)')
            ->setCellValue('O2', 'Lampiran')
            ->setCellValue('P2', 'Tanggal Hardcopy Diserahkan ke Finance')
            ->setCellValue('Q2', 'PIC')
            ->setCellValue('R2', 'Keterangan')
            ->setCellValue('S2', 'Dokumen')
            ->setCellValue('T2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $jenis = 'SP3';
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['no_sp3'])
                ->setCellValue('D' . $column, $jenis)
                ->setCellValue('E' . $column, $d['gl_account'])
                ->setCellValue('F' . $column, $d['po'])
                ->setCellValue('G' . $column, $d['sa'])
                ->setCellValue('H' . $column, $d['cost_ctr'])
                ->setCellValue('I' . $column, $d['no_kontrak'])
                ->setCellValue('J' . $column, $d['ditujukan'])
                ->setCellValue('K' . $column, $d['dari'])
                ->setCellValue('L' . $column, $d['inf_byr'])
                ->setCellValue('M' . $column, $d['user_sp3'])
                ->setCellValue('N' . $column, $d['tot_sp3'])
                ->setCellValue('O' . $column, $d['lampiran'])
                ->setCellValue('P' . $column, $d['hc_give'])
                ->setCellValue('Q' . $column, $d['pic'])
                ->setCellValue('R' . $column, $d['keterangan'])
                ->setCellValue('S' . $column, $d['dokumen'])
                ->setCellValue('T' . $column, $d['created_at']);
            if ($d['keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'T' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            if ($d['currency'] == 'USD') {
                // set nominal
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'T');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('P2:P' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('T2:T' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSP3Busol = 'Data SP3 Manager IT Bussines Solution.xlsx';
        $writer->save($this->tmpwrite . $fileNameSP3Busol);

        // excel spk busol
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->SpkModel->getdataExcel('3')->getResultArray();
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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SPK Manager IT Bussines Solutions");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:L1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'Nominal')
            ->setCellValue('H2', 'PIC')
            ->setCellValue('I2', 'Lampiran')
            ->setCellValue('J2', 'Keterangan')
            ->setCellValue('K2', 'Dokumen')
            ->setCellValue('L2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['Tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['Nominal'])
                ->setCellValue('H' . $column, $d['pic'])
                ->setCellValue('I' . $column, $d['Lampiran'])
                ->setCellValue('J' . $column, $d['Keterangan'])
                ->setCellValue('K' . $column, $d['dokumen'])
                ->setCellValue('L' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'L' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            }
            if ($d['currency'] == 'USD') {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'L');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        // height judul
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        // height data
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('L2:L' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSpkBusol = 'Data SPK Manager IT Bussines Solutions.xlsx';
        $writer->save($this->tmpwrite . $fileNameSpkBusol);
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->FPSTIModel->getDataExcel('3')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Permintaan Sarana TI Manager IT Busol");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamefpstibusol = 'Data FPSTI Manager IT Busol.xlsx';
        $writer->save($this->tmpwrite . $fileNamefpstibusol); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->WOModel->getDataExcel('3')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Work Order Manager IT Busol");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameWOBusol = 'Data WO Manager IT Busol.xlsx';
        $writer->save($this->tmpwrite . $fileNameWOBusol); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PCModel->getDataExcel('3')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Project Charter Manager IT Busol");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePCBusol = 'Data PC Manager IT Busol.xlsx';
        $writer->save($this->tmpwrite . $fileNamePCBusol); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PKSModel->getDataExcel('3')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Perjanjian Kerjasama Manager IT Busol");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePKSBusol = 'Data PKS Manager IT Busol.xlsx';
        $writer->save($this->tmpwrite . $fileNamePKSBusol); //save file excel
        // nama zip
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        $zipname = "Excel Manager IT Bussines Solution-" . $date . "-" . $time . ".zip";
        // jalankan zip archive
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE);
        $zip->addFile($this->tmpwrite . $fileNameBABusol);
        $zip->addFile($this->tmpwrite . $fileNameNRBusol);
        $zip->addFile($this->tmpwrite . $fileNameSP3Busol);
        $zip->addFile($this->tmpwrite . $fileNameSpkBusol);
        $zip->addFile($this->tmpwrite . $fileNameWOBusol);
        $zip->addFile($this->tmpwrite . $fileNamePCBusol);
        $zip->addFile($this->tmpwrite . $fileNamePKSBusol);
        $zip->addFile($this->tmpwrite . $fileNamefpstibusol);
        // tutup zip
        $zip->close();
        // hapus file excel
        if (file_exists($this->tmpwrite . $fileNameBABusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameBABusol);
        }
        if (file_exists($this->tmpwrite . $fileNameNRBusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameNRBusol);
        }
        if (file_exists($this->tmpwrite . $fileNameSP3Busol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSP3Busol);
        }
        if (file_exists($this->tmpwrite . $fileNameSpkBusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSpkBusol);
        }
        if (file_exists($this->tmpwrite . $fileNameWOBusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameWOBusol);
        }
        if (file_exists($this->tmpwrite . $fileNamePCBusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePCBusol);
        }
        if (file_exists($this->tmpwrite . $fileNamePKSBusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePKSBusol);
        }
        if (file_exists($this->tmpwrite . $fileNamefpstibusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamefpstibusol);
        }
        // ambil data zip lalu hapus
        $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
        if (file_exists($this->tmpwrite . $zipname)) { //hapus excelnya.
            unlink($this->tmpwrite . $zipname);
        }
        return $this->response->download($zipname, $file_content);
    }
    // all excel in zip
    public function all()
    {
        // smit
        // excel ba
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->BeritaAcaraModel->getDataExcel(1)->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Berita Acara Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameBA = 'Data BA Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameBA);

        // excel NR
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->NotulenRapatModel->getdataExcel(1)->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Notulen Rapat Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameNR = 'Data NR Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameNR);

        // excel SP3
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->db->table('sp3')->select('no_sp3, tanggal, gl_account, po, sa, cost_ctr, no_kontrak, 
            ditujukan_nama as ditujukan, dari_nama as dari, inf_byr, user_sp3, tot_sp3, lampiran, hc_give, 
            keterangan, dokumen, created_at, pic, currency')->where('dari', 1)->orderBy('tanggal ASC, created_at ASC')
            ->get()->getResultArray();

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
        //Set Default Teks
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Times New Roman')
            ->setSize(10);

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SP3 Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:T1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No. SP-3')
            ->setCellValue('D2', 'Jenis')
            ->setCellValue('E2', 'GL Account')
            ->setCellValue('F2', 'PO')
            ->setCellValue('G2', 'SA')
            ->setCellValue('H2', 'Cost Center')
            ->setCellValue('I2', 'No Kontrak')
            ->setCellValue('J2', 'Ditujukan')
            ->setCellValue('K2', 'Dari')
            ->setCellValue('L2', 'Untuk Pembayaran')
            ->setCellValue('M2', 'Vendor')
            ->setCellValue('N2', 'Jumlah (Rp)')
            ->setCellValue('O2', 'Lampiran')
            ->setCellValue('P2', 'Tanggal Hardcopy Diserahkan ke Finance')
            ->setCellValue('Q2', 'PIC')
            ->setCellValue('R2', 'Keterangan')
            ->setCellValue('S2', 'Dokumen')
            ->setCellValue('T2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $jenis = 'SP3';
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['no_sp3'])
                ->setCellValue('D' . $column, $jenis)
                ->setCellValue('E' . $column, $d['gl_account'])
                ->setCellValue('F' . $column, $d['po'])
                ->setCellValue('G' . $column, $d['sa'])
                ->setCellValue('H' . $column, $d['cost_ctr'])
                ->setCellValue('I' . $column, $d['no_kontrak'])
                ->setCellValue('J' . $column, $d['ditujukan'])
                ->setCellValue('K' . $column, $d['dari'])
                ->setCellValue('L' . $column, $d['inf_byr'])
                ->setCellValue('M' . $column, $d['user_sp3'])
                ->setCellValue('N' . $column, $d['tot_sp3'])
                ->setCellValue('O' . $column, $d['lampiran'])
                ->setCellValue('P' . $column, $d['hc_give'])
                ->setCellValue('Q' . $column, $d['pic'])
                ->setCellValue('R' . $column, $d['keterangan'])
                ->setCellValue('S' . $column, $d['dokumen'])
                ->setCellValue('T' . $column, $d['created_at']);
            if ($d['keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'T' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            if ($d['currency'] == 'USD') {
                // set nominal
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'T');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('P2:P' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('T2:T' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSP3 = 'Data SP3 Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameSP3);

        // excell spk smit
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->SpkModel->getdataExcel('1')->getResultArray();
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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SPK Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:L1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'Nominal')
            ->setCellValue('H2', 'PIC')
            ->setCellValue('I2', 'Lampiran')
            ->setCellValue('J2', 'Keterangan')
            ->setCellValue('K2', 'Dokumen')
            ->setCellValue('L2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['Tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['Nominal'])
                ->setCellValue('H' . $column, $d['pic'])
                ->setCellValue('I' . $column, $d['Lampiran'])
                ->setCellValue('J' . $column, $d['Keterangan'])
                ->setCellValue('K' . $column, $d['dokumen'])
                ->setCellValue('L' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'L' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            }
            if ($d['currency'] == 'USD') {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'L');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        // height judul
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        // height data
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('L2:L' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSPK = 'Data SPK Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameSPK);

        // it prgs
        // excel ba itprgs
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->BeritaAcaraModel->getDataExcel(2)->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Berita Acara Manager IT Planning, Rel., Gov. & Security");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameBAPrgs = 'Data BA Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameBAPrgs);

        // excel nr_itprgs
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->NotulenRapatModel->getdataExcel(2)->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Notulen Rapat Manager IT Planning, Rel., Gov. & Security");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameNRPrgs = 'Data NR Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameNRPrgs);

        // excel sp3 prgs
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->db->table('sp3')->select('no_sp3, tanggal, gl_account, po, sa, cost_ctr, no_kontrak, 
            ditujukan_nama as ditujukan, dari_nama as dari, inf_byr, user_sp3, tot_sp3, lampiran, hc_give, 
            keterangan, dokumen, created_at, pic, currency')->where('dari', 2)->orderBy('tanggal ASC, created_at ASC')
            ->get()->getResultArray();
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
        // open spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        //Set Default Teks
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Times New Roman')
            ->setSize(10);

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SP3 IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:T1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No. SP-3')
            ->setCellValue('D2', 'Jenis')
            ->setCellValue('E2', 'GL Account')
            ->setCellValue('F2', 'PO')
            ->setCellValue('G2', 'SA')
            ->setCellValue('H2', 'Cost Center')
            ->setCellValue('I2', 'No Kontrak')
            ->setCellValue('J2', 'Ditujukan')
            ->setCellValue('K2', 'Dari')
            ->setCellValue('L2', 'Untuk Pembayaran')
            ->setCellValue('M2', 'USER')
            ->setCellValue('N2', 'Jumlah (Rp)')
            ->setCellValue('O2', 'Lampiran')
            ->setCellValue('P2', 'Tanggal Hardcopy Diserahkan ke Finance')
            ->setCellValue('Q2', 'PIC')
            ->setCellValue('R2', 'Keterangan')
            ->setCellValue('S2', 'Dokumen')
            ->setCellValue('T2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $jenis = 'SP3';
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['no_sp3'])
                ->setCellValue('D' . $column, $jenis)
                ->setCellValue('E' . $column, $d['gl_account'])
                ->setCellValue('F' . $column, $d['po'])
                ->setCellValue('G' . $column, $d['sa'])
                ->setCellValue('H' . $column, $d['cost_ctr'])
                ->setCellValue('I' . $column, $d['no_kontrak'])
                ->setCellValue('J' . $column, $d['ditujukan'])
                ->setCellValue('K' . $column, $d['dari'])
                ->setCellValue('L' . $column, $d['inf_byr'])
                ->setCellValue('M' . $column, $d['user_sp3'])
                ->setCellValue('N' . $column, $d['tot_sp3'])
                ->setCellValue('O' . $column, $d['lampiran'])
                ->setCellValue('P' . $column, $d['hc_give'])
                ->setCellValue('Q' . $column, $d['pic'])
                ->setCellValue('R' . $column, $d['keterangan'])
                ->setCellValue('S' . $column, $d['dokumen'])
                ->setCellValue('T' . $column, $d['created_at']);
            if ($d['keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'T' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            if ($d['currency'] == 'USD') {
                // set nominal
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'T');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('P2:P' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('T2:T' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSP3Prgs = 'Data SP3 Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameSP3Prgs);

        // excel SPK
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->SpkModel->getdataExcel('2')->getResultArray();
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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SPK Manager IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:L1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'Nominal')
            ->setCellValue('H2', 'PIC')
            ->setCellValue('I2', 'Lampiran')
            ->setCellValue('J2', 'Keterangan')
            ->setCellValue('K2', 'Dokumen')
            ->setCellValue('L2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['Tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['Nominal'])
                ->setCellValue('H' . $column, $d['pic'])
                ->setCellValue('I' . $column, $d['Lampiran'])
                ->setCellValue('J' . $column, $d['Keterangan'])
                ->setCellValue('K' . $column, $d['dokumen'])
                ->setCellValue('L' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'L' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            }
            if ($d['currency'] == 'USD') {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'L');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        // height judul
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        // height data
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('L2:L' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSPKPrgs = 'Data SPK Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameSPKPrgs);

        // itbusol
        // excel ba
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->BeritaAcaraModel->getDataExcel(3)->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Berita Acara Manager IT Business Solutions");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameBABusol = 'Data BA Manager IT Business Solutions.xlsx';
        $writer->save($this->tmpwrite . $fileNameBABusol);

        // excel nr_busol
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->NotulenRapatModel->getdataExcel('3')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Notulen Rapat Manager IT Business Solutions");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:J1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'Keterangan')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Dokumen')
            ->setCellValue('J2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:J2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['Keterangan'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['dokumen'])
                ->setCellValue('J' . $column, $d['created_at']);
            $column++;
            $no_urut++;
        }
        $char = range('A', 'J');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('J2:J' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:J' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameNRBusol = 'Data NR Manager IT Business Solutions.xlsx';
        $writer->save($this->tmpwrite . $fileNameNRBusol);

        // save excel sp3 busol
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->db->table('sp3')->select('no_sp3, tanggal, gl_account, po, sa, cost_ctr, no_kontrak, 
            ditujukan_nama as ditujukan, dari_nama as dari, inf_byr,user_sp3, tot_sp3, lampiran, hc_give, 
            keterangan, dokumen, created_at, pic, currency')->where('dari', 3)->orderBy('tanggal ASC, created_at ASC')
            ->get()->getResultArray();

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
        //Set Default Teks
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Times New Roman')
            ->setSize(10);

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SP3 Manager Business Solutions");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:T1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No. SP-3')
            ->setCellValue('D2', 'Jenis')
            ->setCellValue('E2', 'GL Account')
            ->setCellValue('F2', 'PO')
            ->setCellValue('G2', 'SA')
            ->setCellValue('H2', 'Cost Center')
            ->setCellValue('I2', 'No Kontrak')
            ->setCellValue('J2', 'Ditujukan')
            ->setCellValue('K2', 'Dari')
            ->setCellValue('L2', 'Untuk Pembayaran')
            ->setCellValue('M2', 'Vendor')
            ->setCellValue('N2', 'Jumlah (Rp)')
            ->setCellValue('O2', 'Lampiran')
            ->setCellValue('P2', 'Tanggal Hardcopy Diserahkan ke Finance')
            ->setCellValue('Q2', 'PIC')
            ->setCellValue('R2', 'Keterangan')
            ->setCellValue('S2', 'Dokumen')
            ->setCellValue('T2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $jenis = 'SP3';
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['no_sp3'])
                ->setCellValue('D' . $column, $jenis)
                ->setCellValue('E' . $column, $d['gl_account'])
                ->setCellValue('F' . $column, $d['po'])
                ->setCellValue('G' . $column, $d['sa'])
                ->setCellValue('H' . $column, $d['cost_ctr'])
                ->setCellValue('I' . $column, $d['no_kontrak'])
                ->setCellValue('J' . $column, $d['ditujukan'])
                ->setCellValue('K' . $column, $d['dari'])
                ->setCellValue('L' . $column, $d['inf_byr'])
                ->setCellValue('M' . $column, $d['user_sp3'])
                ->setCellValue('N' . $column, $d['tot_sp3'])
                ->setCellValue('O' . $column, $d['lampiran'])
                ->setCellValue('P' . $column, $d['hc_give'])
                ->setCellValue('Q' . $column, $d['pic'])
                ->setCellValue('R' . $column, $d['keterangan'])
                ->setCellValue('S' . $column, $d['dokumen'])
                ->setCellValue('T' . $column, $d['created_at']);
            if ($d['keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'T' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            if ($d['currency'] == 'USD') {
                // set nominal
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'T');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('P2:P' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('T2:T' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:T' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSP3Busol = 'Data SP3 Manager IT Bussines Solution.xlsx';
        $writer->save($this->tmpwrite . $fileNameSP3Busol);

        // excel spk busol
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->SpkModel->getdataExcel('3')->getResultArray();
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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar SPK Manager IT Bussines Solutions");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:L1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Menyetujui')
            ->setCellValue('E2', 'Ditujukan')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'Nominal')
            ->setCellValue('H2', 'PIC')
            ->setCellValue('I2', 'Lampiran')
            ->setCellValue('J2', 'Keterangan')
            ->setCellValue('K2', 'Dokumen')
            ->setCellValue('L2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['Tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['Menyetujui'])
                ->setCellValue('E' . $column, $d['Ditujukan'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['Nominal'])
                ->setCellValue('H' . $column, $d['pic'])
                ->setCellValue('I' . $column, $d['Lampiran'])
                ->setCellValue('J' . $column, $d['Keterangan'])
                ->setCellValue('K' . $column, $d['dokumen'])
                ->setCellValue('L' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'L' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            }
            if ($d['currency'] == 'USD') {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
            } else {
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $column)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
            }
            $column++;
            $no_urut++;
        }
        $char = range('A', 'L');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        // height judul
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        // height data
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('L2:L' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:L' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameSpkBusol = 'Data SPK Manager IT Bussines Solutions.xlsx';
        $writer->save($this->tmpwrite . $fileNameSpkBusol);
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->WOModel->getDataExcel('3')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Work Order Manager IT Busol");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameWOBusol = 'Data WO Manager IT Busol.xlsx';
        $writer->save($this->tmpwrite . $fileNameWOBusol); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PCModel->getDataExcel('3')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Project Charter Manager IT Busol");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePCBusol = 'Data PC Manager IT Busol.xlsx';
        $writer->save($this->tmpwrite . $fileNamePCBusol); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PKSModel->getDataExcel('3')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Perjanjian Kerjasama Manager IT Busol");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePKSBusol = 'Data PKS Manager IT Busol.xlsx';
        $writer->save($this->tmpwrite . $fileNamePKSBusol); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->FPSTIModel->getDataExcel('3')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Permintaan Sarana TI Manager IT Busol");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamefpstibusol = 'Data FPSTI Manager IT Busol.xlsx';
        $writer->save($this->tmpwrite . $fileNamefpstibusol); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->WOModel->getDataExcel('1')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Work Order Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameWOSMIT = 'Data WO Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameWOSMIT); //save file excel

        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PCModel->getDataExcel('1')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Project Charter Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePCSMIT = 'Data PC Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNamePCSMIT); //save file excel

        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PKSModel->getDataExcel('1')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Perjanjian Kerjasama Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePKSSMIT = 'Data PKS Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNamePKSSMIT); //save file excel

        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->FPSTIModel->getDataExcel('1')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Permintaan Sarana TI Sr. Manager IT");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameFPSTISMIT = 'Data FPSTI Senior Manager IT.xlsx';
        $writer->save($this->tmpwrite . $fileNameFPSTISMIT);
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->WOModel->getDataExcel('2')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Work Order Manager IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameWOITPRGS = 'Data WO Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameWOITPRGS); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PCModel->getDataExcel('2')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Project Charter Manager IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePCITPRGS = 'Data PC Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNamePCITPRGS); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->PKSModel->getDataExcel('2')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Perjanjian Kerjasama Manager IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNamePKSITPRGS = 'Data PKS Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNamePKSITPRGS); //save file excel
        \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
        $data = $this->FPSTIModel->getDataExcel('2')->getResultArray();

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

        //Style Judul table
        $spreadsheet->getActiveSheet()
            ->setCellValue('A1', "Daftar Permintaan Sarana TI Manager IT PRGS");

        $spreadsheet->getActiveSheet()
            ->mergeCells("A1:K1");

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getFont()
            ->setSize(20);

        $spreadsheet->getActiveSheet()
            ->getStyle('A1')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet
            ->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Tanggal')
            ->setCellValue('C2', 'No Surat')
            ->setCellValue('D2', 'Pihak Pertama')
            ->setCellValue('E2', 'Pihak Kedua')
            ->setCellValue('F2', 'Perihal')
            ->setCellValue('G2', 'PIC')
            ->setCellValue('H2', 'Lampiran')
            ->setCellValue('I2', 'Keterangan')
            ->setCellValue('J2', 'Dokumen')
            ->setCellValue('K2', 'Created At');
        // STYLE judul table
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K2')
            ->applyFromArray($styleJudul);
        // data cell
        $column = 3;
        $no_urut = 1;
        $style = [
            'font' => [
                'color' => [
                    'rgb' => 'FF0000'
                ],
            ],
        ];
        // tulis data ke cell
        foreach ($data as $d) {
            $sheet
                ->setCellValue('A' . $column, $no_urut)
                ->setCellValue('B' . $column, $d['tanggal'])
                ->setCellValue('C' . $column, $d['No_Surat'])
                ->setCellValue('D' . $column, $d['PihakPertama'])
                ->setCellValue('E' . $column, $d['PihakKedua'])
                ->setCellValue('F' . $column, $d['Perihal'])
                ->setCellValue('G' . $column, $d['pic'])
                ->setCellValue('H' . $column, $d['Lampiran'])
                ->setCellValue('I' . $column, $d['Keterangan'])
                ->setCellValue('J' . $column, $d['dokumen'])
                ->setCellValue('K' . $column, $d['created_at']);
            if ($d['Keterangan'] == "Nomor Batal Digunakan") {
                $kolom = 'A' . $column . ':' . 'K' . $column;
                $spreadsheet->getActiveSheet()
                    ->getStyle($kolom)
                    ->applyFromArray($style);
            };
            $column++;
            $no_urut++;
        }
        $char = range('A', 'K');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->getRowDimension(1)->setRowHeight(70, "px");
        $a = 2;
        while ($a <= ($column - 1)) {
            $spreadsheet->getActiveSheet()->getRowDimension($a)->setRowHeight(60, "px");
            $a++;
        }
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('B2:B' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX15);
        // set tanggal
        $spreadsheet->getActiveSheet()
            ->getStyle('K2:K' . ($column - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DATETIME);
        // border
        $spreadsheet->getActiveSheet()
            ->getStyle('A2:K' . ($column - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        // tulis dalam format .xlsx
        $writer = new Xlsx($spreadsheet);
        $fileNameFPSTIITPRGS = 'Data FPSTI Manager IT PRGS.xlsx';
        $writer->save($this->tmpwrite . $fileNameFPSTIITPRGS);
        // nama zip
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        $zipname = "Excel All Manager-" . $date . "-" . $time . ".zip";
        // jalankan zip archive
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE);
        $zip->addFile($this->tmpwrite . $fileNameSP3, 'Sr Manager IT/' . $fileNameSP3);
        $zip->addFile($this->tmpwrite . $fileNameBA, 'Sr Manager IT/' . $fileNameBA);
        $zip->addFile($this->tmpwrite . $fileNameNR, 'Sr Manager IT/' . $fileNameNR);
        $zip->addFile($this->tmpwrite . $fileNameSPK, 'Sr Manager IT/' . $fileNameSPK);

        $zip->addFile($this->tmpwrite . $fileNameWOSMIT, 'Sr Manager IT/' . $fileNameWOSMIT);
        $zip->addFile($this->tmpwrite . $fileNamePCSMIT, 'Sr Manager IT/' . $fileNamePCSMIT);
        $zip->addFile($this->tmpwrite . $fileNamePKSSMIT, 'Sr Manager IT/' . $fileNamePKSSMIT);
        $zip->addFile($this->tmpwrite . $fileNameFPSTISMIT, 'Sr Manager IT/' . $fileNameFPSTISMIT);

        $zip->addFile($this->tmpwrite . $fileNameSP3Prgs, 'IT PRGS/' . $fileNameSP3Prgs);
        $zip->addFile($this->tmpwrite . $fileNameNRPrgs, 'IT PRGS/' . $fileNameNRPrgs);
        $zip->addFile($this->tmpwrite . $fileNameBAPrgs, 'IT PRGS/' . $fileNameBAPrgs);
        $zip->addFile($this->tmpwrite . $fileNameSPKPrgs, 'IT PRGS/' . $fileNameSPKPrgs);

        $zip->addFile($this->tmpwrite . $fileNameWOITPRGS, 'IT PRGS/' . $fileNameWOITPRGS);
        $zip->addFile($this->tmpwrite . $fileNamePCITPRGS, 'IT PRGS/' . $fileNamePCITPRGS);
        $zip->addFile($this->tmpwrite . $fileNamePKSITPRGS, 'IT PRGS/' . $fileNamePKSITPRGS);
        $zip->addFile($this->tmpwrite . $fileNameFPSTIITPRGS, 'IT PRGS/' . $fileNameFPSTIITPRGS);

        $zip->addFile($this->tmpwrite . $fileNameSP3Busol, 'IT Bussines Solution/' . $fileNameSP3Busol);
        $zip->addFile($this->tmpwrite . $fileNameBABusol, 'IT Bussines Solution/' . $fileNameBABusol);
        $zip->addFile($this->tmpwrite . $fileNameNRBusol, 'IT Bussines Solution/' . $fileNameNRBusol);
        $zip->addFile($this->tmpwrite . $fileNameSpkBusol, 'IT Bussines Solution/' . $fileNameSpkBusol);

        $zip->addFile($this->tmpwrite . $fileNameWOBusol, 'IT Bussines Solution/' . $fileNameWOBusol);
        $zip->addFile($this->tmpwrite . $fileNamePCBusol, 'IT Bussines Solution/' . $fileNamePCBusol);
        $zip->addFile($this->tmpwrite . $fileNamePKSBusol, 'IT Bussines Solution/' . $fileNamePKSBusol);
        $zip->addFile($this->tmpwrite . $fileNamefpstibusol, 'IT Bussines Solution/' . $fileNamefpstibusol);
        // tutup zip
        $zip->close();
        // hapus file excel
        if (file_exists($this->tmpwrite . $fileNameWOITPRGS)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameWOITPRGS);
        }
        if (file_exists($this->tmpwrite . $fileNamePCITPRGS)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePCITPRGS);
        }
        if (file_exists($this->tmpwrite . $fileNamePKSITPRGS)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePKSITPRGS);
        }
        if (file_exists($this->tmpwrite . $fileNameFPSTIITPRGS)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameFPSTIITPRGS);
        }
        if (file_exists($this->tmpwrite . $fileNameSP3)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSP3);
        }
        if (file_exists($this->tmpwrite . $fileNameBA)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameBA);
        }
        if (file_exists($this->tmpwrite . $fileNameNR)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameNR);
        }
        if (file_exists($this->tmpwrite . $fileNameSPK)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSPK);
        }
        if (file_exists($this->tmpwrite . $fileNameWOSMIT)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameWOSMIT);
        }
        if (file_exists($this->tmpwrite . $fileNamePCSMIT)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePCSMIT);
        }
        if (file_exists($this->tmpwrite . $fileNamePKSSMIT)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePKSSMIT);
        }
        if (file_exists($this->tmpwrite . $fileNameFPSTISMIT)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameFPSTISMIT);
        }
        if (file_exists($this->tmpwrite . $fileNameSP3Prgs)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSP3Prgs);
        }
        if (file_exists($this->tmpwrite . $fileNameBAPrgs)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameBAPrgs);
        }
        if (file_exists($this->tmpwrite . $fileNameNRPrgs)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameNRPrgs);
        }
        if (file_exists($this->tmpwrite . $fileNameSPKPrgs)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSPKPrgs);
        }
        if (file_exists($this->tmpwrite . $fileNameNRBusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameNRBusol);
        }
        if (file_exists($this->tmpwrite . $fileNameBABusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameBABusol);
        }
        if (file_exists($this->tmpwrite . $fileNameSP3Busol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSP3Busol);
        }
        if (file_exists($this->tmpwrite . $fileNameSpkBusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameSpkBusol);
        }
        if (file_exists($this->tmpwrite . $fileNameWOBusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNameWOBusol);
        }
        if (file_exists($this->tmpwrite . $fileNamePCBusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePCBusol);
        }
        if (file_exists($this->tmpwrite . $fileNamePKSBusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamePKSBusol);
        }
        if (file_exists($this->tmpwrite . $fileNamefpstibusol)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
            unlink($this->tmpwrite . $fileNamefpstibusol);
        }
        // ambil data zip lalu hapus
        $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
        if (file_exists($this->tmpwrite . $zipname)) { //hapus excelnya.
            unlink($this->tmpwrite . $zipname);
        }
        return $this->response->download($zipname, $file_content);
    }
}
