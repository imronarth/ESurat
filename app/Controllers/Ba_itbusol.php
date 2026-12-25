<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BeritaAcaraModel;
use \Hermawan\DataTables\DataTable;
use CodeIgniter\I18n\Time;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Ba_itbusol extends BaseController
{
    protected $BeritaAcaraModel;
    public function __construct()
    {
        $this->BeritaAcaraModel = new BeritaAcaraModel();
    }
    // view index
    public function index()
    {
        $data = [
            'headtitle' => 'Manager IT Bussines Solution',
            'title' => 'Berita Acara',
            'title_view' => 'Manager IT Busol | Berita Acara',
            'isi' => 'ba_itbusol/v_index_ba_itbusol',
            'tahun' => $this->BeritaAcaraModel->getYear('3')->getResultArray(),
            'url' => '/ba_itbusol',
            'min_date' => $this->BeritaAcaraModel->getLastDate(3)->getRowArray(),
        ];
        return view('layout/v_wrapper', $data);
    }
    public function ajaxDataTables()
    {
        $builder = $this->db->table('berita_acara')->select('No_Surat, Tanggal, pihak_nama, PihakKedua, Perihal, created_at, dokumen, keterangan, pic')
            ->where('PihakPertama', '3');

        return DataTable::of($builder)
            ->add('action', function ($row) {
                $edit = '<a href="' . site_url('ba_itbusol/edit/') . $row->No_Surat . '" title="Edit" class="btn btn-info fa fa-edit" style="width: 38px; margin-right: 1px;"></a>';
                $del = '<a href="' . site_url('ba_itbusol/delete/') . $row->No_Surat . '" title="Batal Nomor" class="btn btn-danger fa fa-close" ' . 'onclick="return confirm(\'Anda Yakin Ingin Membatalkan Nomor?\')"' . ' style="width: 38px; margin-right: 1px;"></a>';
                // ceklis
                if (empty($row->dokumen)) {
                    $detail = '<a style="width: 38px;" href="' . site_url('ba_itbusol/' . $row->No_Surat) . '" title="File Not Upload" class="btn bg-orange fa fa-info"></a>';
                } else {
                    $detail = '<a style="width: 38px;" href="' . site_url('ba_itbusol/' . $row->No_Surat) . '" title="File Uploaded" class="btn btn-success fa fa-check"></a>';
                }
                // hak akses
                return '<div style="text-align: center;">' . $edit . $del . $detail . '</div>';
            })
            ->filter(function ($builder, $request) {
                if ($request->tanggal)
                    $builder->like('tanggal', $request->tanggal);
            })
            ->edit('No_Surat', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->No_Surat . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->No_Surat . "</h5>";
            })
            ->edit('Perihal', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<strike>' . $row->Perihal . "</strike>";
                }
                return $row->Perihal;
            })
            ->edit('pihak_nama', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->pihak_nama . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->pihak_nama . "</h5>";
            })
            ->edit('PihakKedua', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->PihakKedua . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->PihakKedua . "</h5>";
            })
            ->edit('pic', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->pic . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->pic . "</h5>";
            })
            ->edit('Tanggal', function ($row) {
                $time = Time::parse($row->Tanggal);
                $tanggal = $time->toLocalizedString('dd MMMM yyyy');
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $tanggal . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $tanggal . "</h5>";
            })
            ->edit('created_at', function ($row) {
                $time = Time::parse($row->created_at);
                $tanggal = $time->toLocalizedString('dd-MM-yyyy');
                $waktu = $time->format('H:i');
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $tanggal . ' | ' . $waktu . "</strike></h5>";
                }
                return '<div style="text-align: center;">' . $tanggal . ' | ' . $waktu . '</div>';
            })
            ->postQuery(function ($builder) {
                $builder->orderBy('tanggal DESC, created_at DESC');
            })
            ->toJson(true);
    }
    // view create
    public function create()
    {
        $data = [
            'headtitle' => 'Manager IT Bussines Solution',
            'title' => 'Tambah Berita Acara',
            'title_view' => 'Manager IT Busol | Berita Acara',
            'isi' => 'ba_itbusol/v_create_ba_itbusol',
            'validation' => \Config\Services::validation(),
            'url' => '/ba_itbusol',
            'namapihak1' => $this->db->table('bagan_org')->select('nama_bagan')->where('id_bo', '3')->get()->getRowArray(),
            'ket' => $this->db->table('users')->select('nama_user')->where('deleted_at IS NULL')->orderBy('id_user')->get()->getResultArray(),
            'min_date' => $this->BeritaAcaraModel->getLastDate(3)->getRowArray()
        ];
        return view('layout/v_wrapper', $data);
    }
    // save data untuk form
    public function save()
    {
        if (!$this->validate([
            'tanggal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal Harus Diisi'
                ]
            ],
            'pihakkedua' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Pihak Kedua Harus Diisi'
                ]
            ],
            'perihal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Perihal Harus Diisi'
                ]
            ],
            'pic' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'PIC Harus Diisi'
                ]
            ],
            'dokumen' => [
                'rules' => 'ext_in[dokumen,pdf]|max_size[dokumen,6144]|mime_in[dokumen,application/pdf]',
                'errors' => [
                    'ext_in' => 'Format file harus .pdf',
                    'mime_in' => 'Format file harus .pdf',
                    'max_size' => 'File tidak boleh diatas 6MB'
                ]
            ]
        ])) {
            return redirect()->to('/ba_itbusol/create')->withInput();
        }
        // get id by hidden input
        $id_surat = $this->request->getPost('id_surat');
        $id_jns_surat = $this->request->getPost('id_jns_srt');
        $pihakpertama = $this->request->getPost('pihak1');
        // search kode surat by id
        $no_surat = $this->db->table('surat')->select('kode_surat')->where('id_surat', $id_surat)->get()->getRowArray();
        $no_jenis = $this->db->table('jenis_surat')->select('kode_jenis')->where('id_jns_srt', $id_jns_surat)->get()->getRowArray();
        $no_kbo = $this->db->table('bagan_org')->select('kode_bagan')->where('id_bo', $pihakpertama)->get()->getRowArray();
        // tanggal dari input date
        $tanggal = $this->request->getPost('tanggal');
        $tahun = substr($tanggal, 0, 4);
        // cek kode paling atas
        $query = "SELECT No_Surat as kode FROM `berita_acara` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                    PihakPertama = {$this->db->escape($pihakpertama)}
                    ORDER BY tanggal DESC, created_at DESC LIMIT 1";
        $max_num = $this->db->query($query)->getRowArray();
        //data ditemukan
        if (!empty($max_num['kode'])) {
            // pecah no surat
            $arr_exp = explode('/', $max_num['kode']);
            // filter and get number only
            $clean_num = str_replace('-', '', filter_var($arr_exp[0], FILTER_SANITIZE_NUMBER_INT));
            // max nilai tambah 1
            $tmp = ((int)$clean_num) + 1;
            // buat hingga ratusan
            $num_kd = sprintf("%03s", $tmp);
            // cek kode berubah
            if (
                (str_replace('-', '', preg_replace('/[0-9]+/', '', $arr_exp[0])) != str_replace('-', '', $no_surat['kode_surat'])) or
                ($arr_exp[1] != $no_kbo['kode_bagan']) or (substr($arr_exp[2], 5) != $no_jenis['kode_jenis'])
            ) {
                $num_kd = "001";
            }
        } else {
            //data baru
            $num_kd = "001";
        }
        // no kode surat didepan
        if (!empty($no_surat['kode_surat'])) {
            $no_ba = $no_surat['kode_surat'] . '-' . $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
        } else {
            $no_ba = $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
        }
        // error redudansi
        $search = $this->BeritaAcaraModel->find($no_ba);
        if (!empty($search)) {
            return redirect()->to(site_url('ba_itbusol'))->with('error', 'Nomor Surat Terduplikasi' . "<br>" . "Lakukanlah Backup & Hapus Data!");
        }
        // error auto number
        $search = $this->BeritaAcaraModel->getCreatedAtRows(3);
        if ($search == 1) {
            return redirect()->to(site_url('ba_itbusol'))->with('error', 'Database Mengalami Antrian' . "<br>" . "Mohon Tunggu Beberapa Menit!");
        } elseif ($search >= 2) {
            $date = date('Y-m-d H:i:s');
            return redirect()->to(site_url('ba_itbusol'))->with('error', 'Auto Number Bentrok' . "<br>" .
                "Mohon Hapus Data dengan" . "<br>" . "Kolom created at = " . $date);
        }
        // ambil dokumen
        $filepdf = $this->request->getFile('dokumen');
        // jika tidak terisi
        if ($filepdf->getError() == 4) {
            $this->BeritaAcaraModel->insert([
                'No_surat' => $no_ba,
                'id_surat' => $id_surat,
                'id_jns_srt' => $id_jns_surat,
                'tanggal' => $tanggal,
                'pihakpertama' => $pihakpertama,
                'pihak_nama' => $this->request->getPost('pihakpertama'),
                'pihakkedua' => $this->request->getVar('pihakkedua'),
                'perihal' => $this->request->getVar('perihal'),
                'keterangan' => $this->request->getVar('keterangan'),
                'pic' => $this->request->getVar('pic'),
                'lampiran' => $this->request->getVar('lampiran'),
            ]);
            session()->setFlashdata('message', "Berita Acara Berhasil Tersimpan, No Surat Anda adalah {$no_ba}");
            return redirect()->to(site_url('ba_itbusol'))->with('pesan', 'Data berhasil ditambahkan');
        } else {
            // ganti nama pdf
            $namapdf = $filepdf->getRandomName();
            // save ke database
            $this->BeritaAcaraModel->insert([
                'No_surat' => $no_ba,
                'id_surat' => $id_surat,
                'id_jns_srt' => $id_jns_surat,
                'tanggal' => $tanggal,
                'pihakpertama' => $pihakpertama,
                'pihak_nama' => $this->request->getPost('pihakpertama'),
                'pihakkedua' => $this->request->getVar('pihakkedua'),
                'perihal' => $this->request->getVar('perihal'),
                'keterangan' => $this->request->getVar('keterangan'),
                'pic' => $this->request->getVar('pic'),
                'lampiran' => $this->request->getVar('lampiran'),
                'dokumen' => $namapdf
            ]);
            // pindah & ganti nama file pdf
            $filepdf->move('doc/itbusol/ba', $namapdf);

            session()->setFlashdata('message', "Berita Acara Berhasil Tersimpan, No Surat Anda adalah {$no_ba}");
            return redirect()->to(site_url('ba_itbusol'))->with('pesan', 'Data berhasil ditambahkan');
        }
    }
    // delete data button
    public function delete($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        // cari data
        $berita = $this->BeritaAcaraModel->find($url);
        if (empty($berita)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        $dataUpd = [
            'keterangan' => "Nomor Batal Digunakan",
        ];
        $this->BeritaAcaraModel->where('id', $berita['id'])->set($dataUpd)->update();
        session()->setFlashdata('pesan', 'Nomor Sudah di Set Batal');
        return redirect()->to('/ba_itbusol');
    }
    // detail data
    public function detail($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        $berita = $this->BeritaAcaraModel->getData($url)->getResultArray();
        $data = [
            'headtitle' => 'Manager IT Bussines Solution',
            'title_view' => "Manager IT Busol | Berita Acara",
            'isi' => 'ba_itbusol/v_detail_ba_itbusol',
            'title' => "Detail Berita Acara {$url}",
            'berita' => $berita,
            'url' => "/ba_itbusol",
        ];
        // mencari id yang tidak ditemukan
        if (empty($data['berita'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Berita acara dengan ' . $url . ' tidak ditemukan.');
        }
        return view('layout/v_wrapper', $data);
    }
    // delete berkas
    public function deldoc($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        // query ambil data 1 row
        $berita = $this->BeritaAcaraModel->find($url);
        if (empty($berita)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        // hapus gambar
        if (!empty($berita['dokumen'])) {
            unlink('doc/itbusol/ba/' . $berita['dokumen']);
        }
        $this->BeritaAcaraModel->set('dokumen', null);
        $this->BeritaAcaraModel->where('No_Surat', $url);
        $this->BeritaAcaraModel->update();

        session()->setFlashdata('pesan', 'Dokumen berhasil dihapus');
        return redirect()->to("/ba_itbusol/{$url}");
    }
    // generate excel
    public function excel()
    {
        $tmpwrite = tmpwrite;
        $kbo = 3;
        $option = $this->request->getPost('OptionValue');
        if ($option == 'All') {
            \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
            $data = $this->BeritaAcaraModel->getDataExcel($kbo)->getResultArray();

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
            $fileName = 'Data All BA Manager IT Business Solutions.xlsx';
            $writer->save($tmpwrite . $fileName); //save file excel
            $file_content = file_get_contents($tmpwrite . $fileName); // Read the file's contents
            if (file_exists($tmpwrite . $fileName)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
                unlink($tmpwrite . $fileName);
            }
            return $this->response->download($fileName, $file_content);
        } elseif ($option == 'Tanggal') {
            if (!$this->validate([
                'tanggalawal' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Tanggal Awal Harus Diisi'
                    ]
                ],
                'tanggalakhir' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Tanggal Akhir Harus Diisi'
                    ]
                ],
            ])) {
                return redirect()->to("/ba_itbusol/viewExcel")->withInput();
            }
            $tgl1 = $this->request->getPost('tanggalawal');
            $tgl2 = $this->request->getPost('tanggalakhir');
            \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
            $data = $this->BeritaAcaraModel->getDataExcelTanggal($kbo, $tgl1, $tgl2)->getResultArray();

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
            $fileName = 'Data BA Manager IT Business Solutions.xlsx';
            $writer->save($tmpwrite . $fileName); //save file excel
            $file_content = file_get_contents($tmpwrite . $fileName); // Read the file's contents
            if (file_exists($tmpwrite . $fileName)) { //hapus excelnya. Filename karena di publik tidak pakai path jika di folder pakai
                unlink($tmpwrite . $fileName);
            }
            return $this->response->download($fileName, $file_content);
        }
    }
    // view edit
    public function edit($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        $data = [
            'headtitle' => 'Manager IT Bussines Solution',
            'title' => 'Ubah Berita Acara',
            'title_view' => 'Manager IT Busol | Berita Acara',
            'isi' => 'ba_itbusol/v_edit_ba_itbusol',
            'berita' => $this->BeritaAcaraModel->where(['No_Surat' => $url])->first(),
            'validation' => \Config\Services::validation(),
            'url' => '/ba_itbusol',
            'ket' => $this->db->table('users')->select('nama_user')->where('deleted_at IS NULL')->orderBy('id_user')->get()->getResultArray(),
        ];
        if (empty($data['berita'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Berita acara dengan ' . $url . ' tidak ditemukan.');
        }
        return view('layout/v_wrapper', $data);
    }
    // post update
    public function update($id1, $id2, $id3)
    {
        $url = $id1 . '/' . $id2 . '/' . $id3;
        if ($url == $this->request->getPost('no_surat')) {
            if (!$this->validate([
                'no_surat' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'No Surat Harus Diisi'
                    ]
                ],
                'tanggal' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Tanggal Harus Diisi'
                    ]
                ],
                'pic' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'PIC Harus Diisi'
                    ]
                ],
                'pihakkedua' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Pihak Kedua Harus Diisi'
                    ]
                ],
                'perihal' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Perihal Harus Diisi'
                    ]
                ],
                'dokumen' => [
                    'rules' => 'ext_in[dokumen,pdf]|max_size[dokumen,6144]|mime_in[dokumen,application/pdf]',
                    'errors' => [
                        'ext_in' => 'Format file harus .pdf',
                        'mime_in' => 'Format file harus .pdf',
                        'max_size' => 'File tidak boleh diatas 6MB'
                    ]
                ]
            ])) {
                return redirect()->to("/ba_itbusol/edit/{$url}")->withInput();
            }
        } else {
            if (!$this->validate([
                'no_surat' => [
                    'rules' => 'required|is_unique[berita_acara.No_Surat]',
                    'errors' => [
                        'required' => 'No Surat Harus Diisi',
                        'is_unique' => 'No Surat Sudah Ada'
                    ]
                ],
                'tanggal' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Tanggal Harus Diisi',
                    ]
                ],
                'pihakkedua' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Pihak Kedua Harus Diisi'
                    ]
                ],
                'pic' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'PIC Harus Diisi'
                    ]
                ],
                'perihal' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Perihal Harus Diisi'
                    ]
                ],
                'dokumen' => [
                    'rules' => 'ext_in[dokumen,pdf]|max_size[dokumen,6144]|mime_in[dokumen,application/pdf]',
                    'errors' => [
                        'ext_in' => 'Format file harus .pdf',
                        'mime_in' => 'Format file harus .pdf',
                        'max_size' => 'File tidak boleh diatas 6MB'
                    ]
                ]
            ])) {
                return redirect()->to("/ba_itbusol/edit/{$url}")->withInput();
            }
        }

        $fileDok = $this->request->getFile('dokumen');
        // cek dokumen lama, jika ada
        if ($fileDok->getError() == 4) {
            $namaberita = $this->request->getPost('namalampiran');
            if (empty($namaberita)) {
                $namaberita = null;
            }
        } else { //jika gak ada
            $namalampiranlama = $this->request->getVar('namalampiran');
            if ($namalampiranlama != null) {
                unlink("doc/itbusol/ba/{$namalampiranlama}");
            }
            $namaberita = $fileDok->getRandomName();
            $fileDok->move('doc/itbusol/ba', $namaberita);
        }
        $id = $this->request->getPost('id');
        $dataUpd = [
            'No_surat' => $this->request->getPost('no_surat'),
            'tanggal' => $this->request->getPost('tanggal'),
            'pihakkedua' => $this->request->getPost('pihakkedua'),
            'perihal' => $this->request->getPost('perihal'),
            'keterangan' => $this->request->getPost('keterangan'),
            'pic' => $this->request->getPost('pic'),
            'lampiran' => $this->request->getPost('lampiran'),
            'dokumen' => $namaberita
        ];
        $this->BeritaAcaraModel->where('id', $id)->set($dataUpd)->update();
        return redirect()->to('/ba_itbusol')->with('pesan', 'Data berhasil diubah');
    }
    // save multiple
    public function multiple()
    {
        $data = [
            'headtitle' => 'Manager IT Bussines Solution',
            'title' => 'Tambah Banyak Berita Acara',
            'title_view' => 'Manager IT Busol | Berita Acara',
            'isi' => 'ba_itbusol/v_create_multiple_ba_itbusol',
            'validation' => \Config\Services::validation(),
            'url' => '/ba_itbusol',
        ];

        return view('layout/v_wrapper', $data);
    }
    public function save_multiple()
    {
        function validateDate($date, $format = 'd/m/Y')
        {
            $d = \DateTime::createFromFormat($format, $date);
            return $d && $d->format($format) === $date;
        }
        if (!$this->validate([
            'lampiran' => [
                'rules' => 'uploaded[lampiran]|ext_in[lampiran,xls,xlsx]',
                'errors' => [
                    'uploaded' => 'Excel harus diupload terlebih dahulu',
                    'ext_in' => 'Format file harus .xls atau xlsx',
                ]
            ]
        ])) {
            return redirect()->to("/ba_itbusol/multiple")->withInput();
        }
        $file = $this->request->getFile('lampiran');
        $ext = $file->getClientExtension();
        if ($ext == 'xls') {
            $render = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            $render = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }
        // get data fk
        $id_surat = $this->request->getPost('id_surat');
        $id_jns_srt = $this->request->getPost('id_jns_srt');
        $pihakpertama = $this->request->getPost('pihak1');
        // search kode surat by id
        $no_surat = $this->db->table('surat')->select('kode_surat')->where('id_surat', $id_surat)->get()->getRowArray();
        $no_jenis = $this->db->table('jenis_surat')->select('kode_jenis')->where('id_jns_srt', $id_jns_srt)->get()->getRowArray();
        $no_kbo = $this->db->table('bagan_org')->select('kode_bagan, nama_bagan')->where('id_bo', $pihakpertama)->get()->getRowArray();
        // render excel
        $spreadsheet = $render->load($file);
        // ambil spreadshet data
        $data = $spreadsheet->getActiveSheet()->toArray();
        // clean data excel
        foreach ($data as $key => $value) {
            if ($value[0] == null) {
                unset($data[$key]);
            }
            if ($value[1] == null) {
                unset($data[$key]);
            }
            if ($value[2] == null) {
                unset($data[$key]);
            }
            if ($value[3] == null) {
                unset($data[$key]);
            }
        }
        // back to number first
        $data = array_values($data);
        // hitung data
        $count = count($data);
        unset($data[0]);
        // cek tanggal
        foreach ($data as $key => $value) {
            if (!validateDate($value[0])) {
                return redirect()->to(site_url('ba_itbusol/multiple'))->with('error', 'Format Tanggal Salah');
            }
        }
        // cek tanggal bawah
        $min_date = $this->BeritaAcaraModel->getLastDate(3)->getRowArray();
        if (!empty($min_date)) {
            foreach ($data as $x => $row) {
                $tgl = explode('/', $row[0]);
                $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
                if ($date < $min_date['Tanggal']) {
                    return redirect()->to(site_url('ba_itbusol/multiple'))->with('error', 'Terdapat Tanggal Yang Backdate');
                }
            }
        }
        // sort data per tanggal
        $column = 0;
        usort($data, function ($a, $b) use ($column) {
            return $a[$column] <=> $b[$column];
        });
        $succesArray = [];
        if ($count <= 1) {
            return redirect()->to(site_url('ba_itbusol/multiple'))->with('error', 'Data Excel Kosong');
        } elseif ($count == 2) {
            foreach ($data as $x => $row) {
                $tgl = explode('/', $row[0]);
                $pihakkedua = $row[1];
                $perihal = $row[2];
                $keterangan = $row[3];
                $lampiran = $row[4];
                $keterangan2 = $row[5];
                $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
                // insert data
                $tahun = substr($date, 0, 4);
                // cek kode paling atas
                $query = "SELECT No_Surat as kode FROM `berita_acara` WHERE SUBSTRING(Tanggal,1,4) = 
                        {$this->db->escape($tahun)} AND
                        id_surat = {$this->db->escape($id_surat)} AND 
                        id_jns_srt = {$this->db->escape($id_jns_srt)} AND 
                        PihakPertama = {$this->db->escape($pihakpertama)}
                        ORDER BY tanggal DESC, created_at DESC LIMIT 1";
                $max_num = $this->db->query($query)->getRowArray();
                //data ditemukan
                if (!empty($max_num['kode'])) {
                    // pecah no surat
                    $arr_exp = explode('/', $max_num['kode']);
                    // filter and get number only
                    $clean_num = str_replace('-', '', filter_var($arr_exp[0], FILTER_SANITIZE_NUMBER_INT));
                    // max nilai tambah 1
                    $tmp = ((int)$clean_num) + 1;
                    // buat hingga ratusan
                    $num_kd = sprintf("%03s", $tmp);
                    // cek kode berubah
                    if (
                        (str_replace('-', '', preg_replace('/[0-9]+/', '', $arr_exp[0])) != str_replace('-', '', $no_surat['kode_surat'])) or
                        ($arr_exp[1] != $no_kbo['kode_bagan']) or (substr($arr_exp[2], 5) != $no_jenis['kode_jenis'])
                    ) {
                        $num_kd = "001";
                    }
                } else {
                    //data baru
                    $num_kd = "001";
                }

                // no kode surat didepan
                if (!empty($no_surat['kode_surat'])) {
                    $no_ba = $no_surat['kode_surat'] . '-' . $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
                } else {
                    $no_ba = $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
                }
                // error redudansi
                $search = $this->BeritaAcaraModel->find($no_ba);
                if (!empty($search)) {
                    return redirect()->to(site_url('ba_itbusol'))->with('error', 'Nomor Surat Terduplikasi' . "<br>" . "Lakukanlah Backup & Hapus Data!");
                }
                // error auto number
                $search = $this->BeritaAcaraModel->getCreatedAtRows(3);
                if ($search == 1) {
                    return redirect()->to(site_url('ba_itbusol'))->with('error', 'Database Mengalami Antrian' . "<br>" . "Mohon Tunggu Beberapa Menit!");
                } elseif ($search >= 2) {
                    $date = date('Y-m-d H:i:s');
                    return redirect()->to(site_url('ba_itbusol'))->with('error', 'Auto Number Bentrok' . "<br>" .
                        "Mohon Hapus Data dengan" . "<br>" . "Kolom created at = " . $date);
                }
                $this->BeritaAcaraModel->insert([
                    'No_surat' => $no_ba,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_srt,
                    'tanggal' => $date,
                    'pihakpertama' => $pihakpertama,
                    'pihak_nama' => $no_kbo['nama_bagan'],
                    'pihakkedua' => $pihakkedua,
                    'perihal' => $perihal,
                    'keterangan' => $keterangan2,
                    'pic' => $keterangan,
                    'lampiran' => $lampiran,
                ]);
                $succesArray[] = $no_ba;
            }
        } else {
            // insert data pertama
            $tgl = explode('/', $data[0][0]);
            $pihakkedua = $data[0][1];
            $perihal = $data[0][2];
            $keterangan = $data[0][3];
            $lampiran = $data[0][4];
            $keterangan2 = $data[0][5];
            $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
            // insert data
            $tahun = substr($date, 0, 4);
            // kode otomatis
            // cek kode paling atas
            $query = "SELECT No_Surat as kode FROM `berita_acara` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_srt)} AND 
                    PihakPertama = {$this->db->escape($pihakpertama)}
                    ORDER BY tanggal DESC, created_at DESC LIMIT 1";
            $max_num = $this->db->query($query)->getRowArray();
            //data ditemukan
            if (!empty($max_num['kode'])) {
                // pecah no surat
                $arr_exp = explode('/', $max_num['kode']);
                // filter and get number only
                $clean_num = str_replace('-', '', filter_var($arr_exp[0], FILTER_SANITIZE_NUMBER_INT));
                // max nilai tambah 1
                $tmp = ((int)$clean_num) + 1;
                // buat hingga ratusan
                $num_kd = sprintf("%03s", $tmp);
                // cek kode berubah
                if (
                    (str_replace('-', '', preg_replace('/[0-9]+/', '', $arr_exp[0])) != str_replace('-', '', $no_surat['kode_surat'])) or
                    ($arr_exp[1] != $no_kbo['kode_bagan']) or (substr($arr_exp[2], 5) != $no_jenis['kode_jenis'])
                ) {
                    $num_kd = "001";
                }
            } else {
                //data baru
                $num_kd = "001";
            }
            // no kode surat didepan
            if (!empty($no_surat['kode_surat'])) {
                $no_ba = $no_surat['kode_surat'] . '-' . $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
            } else {
                $no_ba = $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
            }
            // error redudansi
            $search = $this->BeritaAcaraModel->find($no_ba);
            if (!empty($search)) {
                return redirect()->to(site_url('ba_itbusol'))->with('error', 'Nomor Surat Terduplikasi' . "<br>" . "Lakukanlah Backup & Hapus Data!");
            }
            // error auto number
            $search = $this->BeritaAcaraModel->getCreatedAtRows(3);
            if ($search == 1) {
                return redirect()->to(site_url('ba_itbusol'))->with('error', 'Database Mengalami Antrian' . "<br>" . "Mohon Tunggu Beberapa Menit!");
            } elseif ($search >= 2) {
                $date = date('Y-m-d H:i:s');
                return redirect()->to(site_url('ba_itbusol'))->with('error', 'Auto Number Bentrok' . "<br>" .
                    "Mohon Hapus Data dengan" . "<br>" . "Kolom created at = " . $date);
            }
            // insert data pertama
            $this->BeritaAcaraModel->insert([
                'No_surat' => $no_ba,
                'id_surat' => $id_surat,
                'id_jns_srt' => $id_jns_srt,
                'tanggal' => $date,
                'pihakpertama' => $pihakpertama,
                'pihak_nama' => $no_kbo['nama_bagan'],
                'pihakkedua' => $pihakkedua,
                'perihal' => $perihal,
                'pic' => $keterangan,
                'keterangan' => $keterangan2,
                'lampiran' => $lampiran,
            ]);
            $succesArray[] = $no_ba;
            foreach ($data as $x => $row) {
                if ($x == 0) {
                    continue;
                }
                $tgl = explode('/', $row[0]);
                $pihakkedua = $row[1];
                $perihal = $row[2];
                $keterangan = $row[3];
                $lampiran = $row[4];
                $keterangan2 = $row[5];
                $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
                // insert data
                $tahun = substr($date, 0, 4);
                // cek kode paling atas
                $query = "SELECT No_Surat as kode, created_at FROM `berita_acara` WHERE SUBSTRING(Tanggal,1,4) = 
                        {$this->db->escape($tahun)} AND
                        id_surat = {$this->db->escape($id_surat)} AND 
                        id_jns_srt = {$this->db->escape($id_jns_srt)} AND 
                        PihakPertama = {$this->db->escape($pihakpertama)}
                        ORDER BY tanggal DESC, created_at DESC LIMIT 1";
                $max_num = $this->db->query($query)->getRowArray();
                //data ditemukan
                if (!empty($max_num['kode'])) {
                    // pecah no surat
                    $arr_exp = explode('/', $max_num['kode']);
                    // filter and get number only
                    $clean_num = str_replace('-', '', filter_var($arr_exp[0], FILTER_SANITIZE_NUMBER_INT));
                    // max nilai tambah 1
                    $tmp = ((int)$clean_num) + 1;
                    // buat hingga ratusan
                    $num_kd = sprintf("%03s", $tmp);
                    // cek kode berubah
                    if (
                        (str_replace('-', '', preg_replace('/[0-9]+/', '', $arr_exp[0])) != str_replace('-', '', $no_surat['kode_surat'])) or
                        ($arr_exp[1] != $no_kbo['kode_bagan']) or (substr($arr_exp[2], 5) != $no_jenis['kode_jenis'])
                    ) {
                        $num_kd = "001";
                    }
                } else {
                    //data baru
                    $num_kd = "001";
                }
                // no kode surat didepan
                if (!empty($no_surat['kode_surat'])) {
                    $no_ba = $no_surat['kode_surat'] . '-' . $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
                } else {
                    $no_ba = $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
                }
                $myTime = new Time($max_num['created_at']);
                $created_at = $myTime->addSeconds(1)->toDateTimeString();
                $this->db->table('berita_acara')->insert([
                    'No_surat' => $no_ba,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_srt,
                    'tanggal' => $date,
                    'pihakpertama' => $pihakpertama,
                    'pihak_nama' => $no_kbo['nama_bagan'],
                    'pihakkedua' => $pihakkedua,
                    'perihal' => $perihal,
                    'pic' => $keterangan,
                    'keterangan' => $keterangan2,
                    'lampiran' => $lampiran,
                    'created_at' => $created_at,
                ]);
                $succesArray[] = $no_ba;
            }
        }
        if (count($succesArray) == 1) {
            session()->setFlashdata('message', "Berita Acara Berhasil Tersimpan, No Surat Anda adalah " . reset($succesArray));
        } elseif (count($succesArray) > 1) {
            session()->setFlashdata('message', "Berita Acara Berhasil Tersimpan, No Surat Anda adalah " . reset($succesArray) . ' - ' . $succesArray[array_key_last($succesArray)]);
        }
        return redirect()->to(site_url('ba_itbusol'))->with('pesan', 'Data berhasil ditambahkan');
    }
    public function viewExcel()
    {
        $data = [
            'headtitle' => 'Manager IT Bussines Solution',
            'title' => 'Download Excel Berita Acara',
            'title_view' => 'Manager IT Busol | Berita Acara',
            'isi' => 'ba_itbusol/v_excel_print_ba_itbusol',
            'validation' => \Config\Services::validation(),
            'url' => '/ba_itbusol',
        ];
        return view('layout/v_wrapper', $data);
    }
    public function createbd()
    {
        $date = $this->BeritaAcaraModel->getLastDate(3)->getRowArray();
        if (!empty($date)) {
            $identify_date = new Time($date['Tanggal']);
            $max_date = $identify_date->subDays(1)->toDateString();
        } else {
            $max_date = null;
        }
        $data = [
            'headtitle' => 'Manager IT Bussines Solutions',
            'title' => 'Tambah Berita Acara Back Date',
            'title_view' => 'Manager IT Busol | Berita Acara Back Date',
            'isi' => 'ba_itbusol/v_create_ba_itbusol_back_date',
            'validation' => \Config\Services::validation(),
            'url' => '/ba_itbusol',
            'namapihak1' => $this->db->table('bagan_org')->select('nama_bagan')->where('id_bo', '3')->get()->getRowArray(),
            'ket' => $this->db->table('users')->select('nama_user')->where('deleted_at IS NULL')->orderBy('id_user')->get()->getResultArray(),
            'max_date' => $max_date,
            'min_date' => $this->BeritaAcaraModel->getFirstDate(3)->getRowArray()
        ];
        return view('layout/v_wrapper', $data);
    }
    public function savebd()
    {
        if (!$this->validate([
            'tanggal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal Harus Diisi'
                ]
            ],
            'pihakkedua' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Pihak Kedua Harus Diisi'
                ]
            ],
            'perihal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Perihal Harus Diisi'
                ]
            ],
            'pic' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'PIC Harus Diisi'
                ]
            ],
            'dokumen' => [
                'rules' => 'ext_in[dokumen,pdf]|max_size[dokumen,6144]|mime_in[dokumen,application/pdf]',
                'errors' => [
                    'ext_in' => 'Format file harus .pdf',
                    'mime_in' => 'Format file harus .pdf',
                    'max_size' => 'File tidak boleh diatas 6MB'
                ]
            ]
        ])) {
            return redirect()->to('/ba_itbusol/createbd')->withInput();
        }
        // get id by hidden input
        $id_surat = $this->request->getPost('id_surat');
        $id_jns_surat = $this->request->getPost('id_jns_srt');
        $pihakpertama = $this->request->getPost('pihak1');
        // tanggal dari input date
        $tanggal = $this->request->getPost('tanggal');
        $tahun = substr($tanggal, 0, 4);
        //cek tanggal atas
        $query = "SELECT Tanggal FROM `berita_acara` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                    PihakPertama = {$this->db->escape($pihakpertama)} 
                    ORDER BY Tanggal DESC,created_at DESC LIMIT 1";
        $max_tanggal = $this->db->query($query)->getRowArray();
        // cek kode paling atas
        $query = "SELECT No_Surat as kode, created_at FROM `berita_acara` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                    PihakPertama = {$this->db->escape($pihakpertama)} AND
                    Tanggal <= {$this->db->escape($tanggal)}
                    ORDER BY Tanggal DESC,created_at DESC LIMIT 1";
        $max_num = $this->db->query($query)->getRowArray();
        //data ditemukan
        if (!empty($max_num)) {
            // search kode surat by id
            $query = "SELECT kode_surat FROM hst_surat t WHERE t.id_surat = {$this->db->escape($id_surat)} AND 
                        t.start_date <= {$this->db->escape($max_num['created_at'])} AND 
                        (t.end_date >= {$this->db->escape($max_num['created_at'])} 
                        OR t.end_date IS NULL)";
            $no_surat = $this->db->query($query)->getRowArray();
            // pecah no surat
            $arr_exp = explode('/', $max_num['kode']);
            // filter and get number only
            $kode = str_replace('-', '', filter_var($arr_exp[0], FILTER_SANITIZE_NUMBER_INT));
            // get data A B C D
            $query = "SELECT No_Surat as kode, id, created_at FROM `berita_acara` WHERE SUBSTRING(Tanggal,1,4) = 
                {$this->db->escape($tahun)} AND
                id_surat = {$this->db->escape($id_surat)} AND 
                id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                PihakPertama = {$this->db->escape($pihakpertama)} AND
                Tanggal > {$this->db->escape($tanggal)} AND
                SUBSTRING_INDEX(No_Surat,'/', 1) LIKE '%" . $this->db->escapeLikeString($kode) . "%' ESCAPE '!'" .
                "ORDER BY Tanggal ASC,created_at ASC";
            $data_atas = $this->db->query($query)->getResultArray();
            $data_up = $data_atas;
            if (!empty($data_atas)) {
                foreach ($data_atas as $key => $data_upd) {
                    $random_pk = str_shuffle($data_upd['kode']);
                    $dataUpd = [
                        'No_surat' => $random_pk,
                    ];
                    $this->db->table('berita_acara')
                        ->where('id_surat', $id_surat)
                        ->where('id_jns_srt', $id_jns_surat)
                        ->where('pihakpertama', $pihakpertama)
                        ->where('id', $data_upd['id'])
                        ->update($dataUpd);
                }
                foreach ($data_up as $key => $data_upd2) {
                    // edit created_at
                    $time = new time($data_upd2['created_at']);
                    $timeUpd = $time->addSeconds(1)->toDateTimeString();
                    // explode hasil
                    $url_exp = explode('/', $data_upd2['kode']);
                    // filter and get number only
                    $clean_num = str_replace($no_surat['kode_surat'], '', $url_exp[0]);
                    $clean_num = str_replace('-', '', $clean_num);
                    // nilai tambah 1
                    $clean_num++;
                    $num_kd = $clean_num;
                    // no kode surat didepan
                    if (!empty($no_surat['kode_surat'])) {
                        $no_ba = $no_surat['kode_surat'] . '-' . $num_kd . '/' . $url_exp[1] . '/' . $url_exp[2];
                    } else {
                        $no_ba = $num_kd . '/' . $url_exp[1] . '/' . $url_exp[2];
                    }
                    $dataUpd = [
                        'No_surat' => $no_ba,
                        'created_at' => $timeUpd,
                    ];
                    $this->BeritaAcaraModel
                        ->where('id_surat', $id_surat)
                        ->where('id_jns_srt', $id_jns_surat)
                        ->where('pihakpertama', $pihakpertama)
                        ->where('id', $data_upd2['id'])
                        ->set($dataUpd)
                        ->update();
                }
            }
            // ambil time dari created_at
            $time = new time($max_num['created_at']);
            $created_at = $time->addSeconds(1)->toDateTimeString();
            // filter and get number only
            $clean_num = str_replace($no_surat['kode_surat'], '', $arr_exp[0]);
            $clean_num = str_replace('-', '', $clean_num);
            // nilai tambah 1
            if (preg_match("/[a-z]/i", $clean_num)) {
                $kode_clean = filter_var($clean_num, FILTER_SANITIZE_NUMBER_INT);
                if ($clean_num == $kode_clean . 'Z') {
                    $num_kd = $kode_clean . "AA";
                } else {
                    $clean_num++;
                    $num_kd = $clean_num;
                }
            } else {
                $num_kd = $clean_num . 'A';
            }
            if (!empty($max_tanggal)) {
                if ($max_tanggal['Tanggal'] <= $tanggal) {
                    $num = intval($kode) + 1;
                    $num_kd = sprintf("%03s", $num);
                }
            }
            // no kode surat didepan
            if (!empty($no_surat['kode_surat'])) {
                $no_ba = $no_surat['kode_surat'] . '-' . $num_kd . '/' . $arr_exp[1] . '/' . $arr_exp[2];
            } else {
                $no_ba = $num_kd . '/' . $arr_exp[1] . '/' . $arr_exp[2];
            }
            // error redudansi
            $search = $this->BeritaAcaraModel->find($no_ba);
            if (!empty($search)) {
                return redirect()->to(site_url('ba_itbusol'))->with('error', 'Nomor Surat Terduplikasi');
            }
            // ambil dokumen
            $filepdf = $this->request->getFile('dokumen');
            // jika tidak terisi
            if ($filepdf->getError() == 4) {
                $this->db->table('berita_acara')->insert([
                    'No_surat' => $no_ba,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_surat,
                    'tanggal' => $tanggal,
                    'pihakpertama' => $pihakpertama,
                    'pihak_nama' => $this->request->getPost('pihakpertama'),
                    'pihakkedua' => $this->request->getPost('pihakkedua'),
                    'perihal' => $this->request->getPost('perihal'),
                    'keterangan' => $this->request->getPost('keterangan'),
                    'pic' => $this->request->getPost('pic'),
                    'lampiran' => $this->request->getPost('lampiran'),
                    'created_at' => $created_at
                ]);
                session()->setFlashdata('message', "Berita Acara Berhasil Tersimpan, No Surat Anda adalah {$no_ba}");
                return redirect()->to(site_url('ba_itbusol'))->with('pesan', 'Data berhasil ditambahkan');
            } else {
                // ganti nama pdf
                $namapdf = $filepdf->getRandomName();
                // save ke database
                $this->db->table('berita_acara')->insert([
                    'No_surat' => $no_ba,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_surat,
                    'tanggal' => $tanggal,
                    'pihakpertama' => $pihakpertama,
                    'pihak_nama' => $this->request->getPost('pihakpertama'),
                    'pihakkedua' => $this->request->getPost('pihakkedua'),
                    'perihal' => $this->request->getPost('perihal'),
                    'keterangan' => $this->request->getPost('keterangan'),
                    'pic' => $this->request->getPost('pic'),
                    'lampiran' => $this->request->getPost('lampiran'),
                    'dokumen' => $namapdf,
                    'created_at' => $created_at
                ]);
                // pindah & ganti nama file pdf
                $filepdf->move('doc/itbusol/ba', $namapdf);

                session()->setFlashdata('message', "Berita Acara Berhasil Tersimpan, No Surat Anda adalah {$no_ba}");
                return redirect()->to(site_url('ba_itbusol'))->with('pesan', 'Data berhasil ditambahkan');
            }
        } else {
            return redirect()->to(site_url('ba_itbusol'))->with('error', "Nomor Surat BackDate gagal dibuat");
        }
    }
}
