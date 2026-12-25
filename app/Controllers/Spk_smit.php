<?php

namespace App\Controllers;

use App\Models\SpkModel;
use App\Controllers\BaseController;
use \Hermawan\DataTables\DataTable;
use CodeIgniter\I18n\Time;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Spk_smit extends BaseController
{
    protected $SpkModel;
    public function __construct()
    {
        $this->SpkModel = new SpkModel();
    }
    public function index()
    {
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Surat Perintah Kerja',
            'title_view' => 'Senior Manager IT | Surat Perintah Kerja',
            'isi' => 'spk_smit/v_index_spk_smit',
            'tahun' => $this->SpkModel->getYear('1')->getResultArray(),
            'url' => '/spk_smit',
            'min_date' => $this->SpkModel->getLastDate(1)->getRowArray(),
        ];
        return view('layout/v_wrapper', $data);
    }

    public function ajaxDataTables()
    {
        $builder = $this->db->table('spk')->select('No_Surat, Tanggal, Menyetujui, Ditujukan, Perihal, created_at, dokumen, keterangan, pic')
            ->where('id_menyetujui', '1');

        return DataTable::of($builder)
            ->add('action', function ($row) {
                $edit = '<a href="' . site_url('spk_smit/edit/') . $row->No_Surat . '" title="Edit" class="btn btn-info fa fa-edit" style="width: 38px; margin-right: 1px;"></a>';
                $del = '<a href="' . site_url('spk_smit/delete/') . $row->No_Surat . '" title="Batal Nomor" class="btn btn-danger fa fa-close" ' . 'onclick="return confirm(\'Anda Yakin Ingin Membatalkan Nomor?\')"' . ' style="width: 38px; margin-right: 1px;"></a>';
                // ceklis
                if (empty($row->dokumen)) {
                    $detail = '<a style="width: 38px;" href="' . site_url('spk_smit/' . $row->No_Surat) . '" title="File Not Upload" class="btn bg-orange fa fa-info"></a>';
                } else {
                    $detail = '<a style="width: 38px;" href="' . site_url('spk_smit/' . $row->No_Surat) . '" title="File Uploaded" class="btn btn-success fa fa-check"></a>';
                }
                // hak akses
                return '<div style="text-align: center;">' . $edit . $del . $detail . '</div>';
            })
            ->filter(function ($builder, $request) {
                if ($request->tanggal)
                    $builder->like('Tanggal', $request->tanggal);
            })
            ->edit('Perihal', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<strike>' . $row->Perihal . "</strike>";
                }
                return $row->Perihal;
            })
            ->edit('pic', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->pic . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->pic . "</h5>";
            })
            ->edit('No_Surat', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->No_Surat . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->No_Surat . "<h5>";
            })
            ->edit('Menyetujui', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->Menyetujui . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->Menyetujui . "<h5>";
            })
            ->edit('Ditujukan', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->Ditujukan . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->Ditujukan . "<h5>";
            })
            ->edit('Tanggal', function ($row) {
                $time = Time::parse($row->Tanggal);
                $tanggal = $time->toLocalizedString('dd MMMM yyyy');
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $tanggal . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $tanggal . "<h5>";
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
            'headtitle' => 'Senior Manager IT',
            'title' => 'Tambah Surat Perintah Kerja',
            'title_view' => 'Senior Manager IT | Surat Perintah Kerja',
            'isi' => 'spk_smit/v_create_spk_smit',
            'validation' => \Config\Services::validation(),
            'url' => '/spk_smit',
            'namapihak1' => $this->db->table('bagan_org')->select('nama_bagan')->where('id_bo', '1')->get()->getRowArray(),
            'ket' => $this->db->table('users')->select('nama_user')->where('deleted_at IS NULL')->orderBy('id_user')->get()->getResultArray(),
            'min_date' => $this->SpkModel->getLastDate(1)->getRowArray(),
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
            'perihal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Perihal Harus Diisi'
                ]
            ],
            'jumlah' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nominal Harus Diisi'
                ]
            ],
            'pic' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'PIC Harus Diisi'
                ]
            ],
            'ditujukan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Ditujukan Harus Diisi'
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
            return redirect()->to('/spk_smit/create')->withInput();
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
        $query = "SELECT No_Surat as kode FROM `spk` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                    id_menyetujui = {$this->db->escape($pihakpertama)}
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
        $search = $this->SpkModel->find($no_ba);
        if (!empty($search)) {
            return redirect()->to(site_url('spk_smit'))->with('error', 'Nomor Surat Terduplikasi' . "<br>" . "Lakukanlah Backup & Hapus Data!");
        }
        // error auto number
        $search = $this->SpkModel->getCreatedAtRows(1);
        if ($search == 1) {
            return redirect()->to(site_url('spk_smit'))->with('error', 'Database Mengalami Antrian' . "<br>" . "Mohon Tunggu Beberapa Menit!");
        } elseif ($search >= 2) {
            $date = date('Y-m-d H:i:s');
            return redirect()->to(site_url('spk_smit'))->with('error', 'Auto Number Bentrok' . "<br>" .
                "Mohon Hapus Data dengan" . "<br>" . "Kolom created at = " . $date);
        }
        // ambil dokumen
        $filepdf = $this->request->getFile('dokumen');
        // jika tidak terisi
        if ($filepdf->getError() == 4) {
            $this->SpkModel->insert([
                'No_Surat' => $no_ba,
                'id_surat' => $id_surat,
                'id_jns_srt' => $id_jns_surat,
                'Tanggal' => $tanggal,
                'id_menyetujui' => $pihakpertama,
                'Nominal' => str_replace('.', '', $this->request->getPost('jumlah')),
                'Menyetujui' => $this->request->getPost('menyetujui'),
                'Ditujukan' => $this->request->getVar('ditujukan'),
                'Perihal' => $this->request->getVar('perihal'),
                'Lampiran' => $this->request->getPost('lampiran'),
                'Keterangan' => $this->request->getVar('keterangan'),
                'pic' => $this->request->getPost('pic'),
                'currency' => $this->request->getPost('currency_jumlah'),
            ]);
            session()->setFlashdata('message', "SPK Berhasil Tersimpan, No Surat Anda adalah {$no_ba}");
            return redirect()->to(site_url('spk_smit'))->with('pesan', 'Data berhasil ditambahkan');
        } else {
            // ganti nama pdf
            $namapdf = $filepdf->getRandomName();
            // save ke database
            $this->SpkModel->insert([
                'No_Surat' => $no_ba,
                'id_surat' => $id_surat,
                'id_jns_srt' => $id_jns_surat,
                'Tanggal' => $tanggal,
                'id_menyetujui' => $pihakpertama,
                'Nominal' => str_replace('.', '', $this->request->getPost('jumlah')),
                'Menyetujui' => $this->request->getPost('menyetujui'),
                'Ditujukan' => $this->request->getVar('ditujukan'),
                'Perihal' => $this->request->getVar('perihal'),
                'Keterangan' => $this->request->getVar('keterangan'),
                'Lampiran' => $this->request->getPost('lampiran'),
                'dokumen' => $namapdf,
                'pic' => $this->request->getPost('pic'),
                'currency' => $this->request->getPost('currency_jumlah'),
            ]);
            // pindah & ganti nama file pdf
            $filepdf->move('doc/smit/spk', $namapdf);
            session()->setFlashdata('message', "SPK Berhasil Tersimpan, No Surat Anda adalah {$no_ba}");
            return redirect()->to(site_url('spk_smit'))->with('pesan', 'Data berhasil ditambahkan');
        }
    }
    // detail
    public function detail($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        $spk = $this->SpkModel->find($url);
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title_view' => "Senior Manager IT | Surat Perintah Kerja",
            'isi' => 'spk_smit/v_detail_spk_smit',
            'title' => "Detail {$url}",
            'spk' => $spk,
            'url' => "/spk_smit",
        ];
        if (empty($data['spk'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        return view('layout/v_wrapper', $data);
    }
    public function deldoc($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        // query ambil data 1 row
        $spk = $this->SpkModel->find($url);
        // hapus gambar
        if (empty($spk)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        if (!empty($spk['dokumen'])) {
            unlink('doc/smit/spk/' . $spk['dokumen']);
        }
        $this->SpkModel->set('dokumen', null)
            ->where('No_Surat', $url)
            ->update();

        return redirect()->to("/spk_smit/{$url}")->with('pesan', 'Lampiran berhasil dihapus');
    }
    public function delete($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        // cari data
        $spk = $this->SpkModel->find($url);
        // exception kalo ga ada data
        if (empty($spk)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        $dataUpd = [
            'Keterangan' => "Nomor Batal Digunakan",
        ];
        $this->SpkModel->where('id', $spk['id'])->set($dataUpd)->update();
        session()->setFlashdata('pesan', 'Nomor Sudah di Set Batal');
        return redirect()->to('/spk_smit');
    }
    // view edit
    public function edit($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Ubah Surat Perintah Kerja',
            'title_view' => 'Senior Manager IT | Surat Perintah Kerja',
            'isi' => 'spk_smit/v_edit_spk_smit',
            'spk' => $this->SpkModel->find($url),
            'validation' => \Config\Services::validation(),
            'url' => '/spk_smit',
            'ket' => $this->db->table('users')->select('nama_user')->where('deleted_at IS NULL')->orderBy('id_user')->get()->getResultArray(),
        ];
        if (empty($data['spk'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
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
                        'required' => 'No Surat Harus Diisi',
                    ]
                ],
                'tanggal' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Tanggal Harus Diisi'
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
                'ditujukan' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Ditujukan Harus Diisi'
                    ]
                ],
                'jumlah' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nominal Harus Diisi'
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
                return redirect()->to("/spk_smit/edit/{$url}")->withInput();
            }
        } else {
            if (!$this->validate([
                'no_surat' => [
                    'rules' => 'required|is_unique[spk.No_Surat]',
                    'errors' => [
                        'required' => 'No Surat Harus Diisi',
                        'is_unique' => 'No Surat Sudah Ada'
                    ]
                ],
                'tanggal' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Tanggal Harus Diisi'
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
                'ditujukan' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Ditujukan Harus Diisi'
                    ]
                ],
                'jumlah' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nominal Harus Diisi'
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
                return redirect()->to("/spk_smit/edit/{$url}")->withInput();
            }
        }
        $fileDok = $this->request->getFile('dokumen');
        // cek dokumen lama, jika ada
        if ($fileDok->getError() == 4) {
            $namaberita = $this->request->getPost('namalampiran');
            if (empty($namaberita)) {
                $namaberita = null;
            }
        } else {
            $namalampiranlama = $this->request->getPost('namalampiran');
            if (!empty($namalampiranlama)) {
                unlink("doc/smit/spk/{$namalampiranlama}");
            }
            $namaberita = $fileDok->getRandomName();
            $fileDok->move('doc/smit/spk', $namaberita);
        }
        $id = $this->request->getPost('id');
        $dataUpd = [
            'No_Surat' => $this->request->getPost('no_surat'),
            'Tanggal' => $this->request->getPost('tanggal'),
            'Ditujukan' => $this->request->getPost('ditujukan'),
            'Perihal' => $this->request->getPost('perihal'),
            'Nominal' => str_replace('.', '', $this->request->getPost('jumlah')),
            'Keterangan' => $this->request->getPost('keterangan'),
            'Lampiran' => $this->request->getPost('lampiran'),
            'pic' => $this->request->getPost('pic'),
            'currency' => $this->request->getPost('currency_jumlah'),
            'dokumen' => $namaberita,
        ];
        $this->SpkModel->where('id', $id)->set($dataUpd)->update();
        return redirect()->to('/spk_smit')->with('pesan', 'Data berhasil diubah');
    }
    // input multiple data
    public function multiple()
    {
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Tambah Banyak Surat Perintah Kerja',
            'title_view' => 'Senior Manager IT | Surat Perintah Kerja',
            'isi' => 'spk_smit/v_create_multiple_spk_smit',
            'validation' => \Config\Services::validation(),
            'url' => '/spk_smit',
        ];
        return view('layout/v_wrapper', $data);
    }
    public function template_excel()
    {
        $tmpwrite = tmpwrite;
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
        $sheet
            ->setCellValue('A1', 'Tanggal(dd/mm/yyyy) mandatory')
            ->setCellValue('B1', 'Ditujukan mandatory')
            ->setCellValue('C1', 'Perihal mandatory')
            ->setCellValue('D1', 'Nominal mandatory')
            ->setCellValue('E1', 'PIC mandatory')
            ->setCellValue('E2', userLogin()->nama_user)
            ->setCellValue('F1', 'Lampiran')
            ->setCellValue('G1', 'Keterangan');

        $spreadsheet->getActiveSheet()
            ->getStyle('A')
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
        $spreadsheet->getActiveSheet()
            ->getStyle('A1:G1')
            ->applyFromArray($styleJudul);
        $char = range('A', 'G');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'TemplateSPK.xlsx';
        $writer->save($tmpwrite . $fileName); //save file excel
        $file_content = file_get_contents($tmpwrite . $fileName); // Read the file's contents
        if (file_exists($tmpwrite . $fileName)) { //hapus excelnya.
            unlink($tmpwrite . $fileName);
        }
        return $this->response->download($fileName, $file_content); //taroh nama dan konten filenya download
    }
    public function save_multiple()
    {
        // function cek tanggal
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
            return redirect()->to("/spk_smit/multiple")->withInput();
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
            if ($value[4] == null) {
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
                return redirect()->to(site_url('spk_smit/multiple'))->with('error', 'Format Tanggal Salah');
            }
        }
        // cek tanggal bawah
        $min_date = $this->SpkModel->getLastDate(1)->getRowArray();
        if (!empty($min_date)) {
            foreach ($data as $x => $row) {
                $tgl = explode('/', $row[0]);
                $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
                if ($date < $min_date['Tanggal']) {
                    return redirect()->to(site_url('spk_smit/multiple'))->with('error', 'Terdapat Tanggal Yang Backdate');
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
            return redirect()->to(site_url('spk_smit/multiple'))->with('error', 'Data Excel Kosong');
        } elseif ($count == 2) {
            foreach ($data as $x => $row) {
                $tgl = explode('/', $row[0]);
                $ditujukan = $row[1];
                $perihal = $row[2];
                $number = str_replace(['+', '-'], '', filter_var($row[3], FILTER_SANITIZE_NUMBER_INT));
                $nominal = $number;
                $curr = preg_replace('/[^a-z]/i', '', $row[3]);
                if (strtolower($curr) == 'usd') {
                    $currency = 'USD';
                } else {
                    $currency = 'IDR';
                }
                $keterangan = $row[4];
                $lampiran = $row[5];
                $keterangan2 = $row[6];
                $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
                // insert data
                $tahun = substr($date, 0, 4);
                // cek kode paling atas
                $query = "SELECT No_Surat as kode FROM `spk` WHERE SUBSTRING(Tanggal,1,4) = 
                        {$this->db->escape($tahun)} AND
                        id_surat = {$this->db->escape($id_surat)} AND 
                        id_jns_srt = {$this->db->escape($id_jns_srt)} AND 
                        id_menyetujui = {$this->db->escape($pihakpertama)}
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
                $search = $this->SpkModel->find($no_ba);
                if (!empty($search)) {
                    return redirect()->to(site_url('spk_smit'))->with('error', 'Nomor Surat Terduplikasi' . "<br>" . "Lakukanlah Backup & Hapus Data!");
                }
                // error auto number
                $search = $this->SpkModel->getCreatedAtRows(1);
                if ($search == 1) {
                    return redirect()->to(site_url('spk_smit'))->with('error', 'Database Mengalami Antrian' . "<br>" . "Mohon Tunggu Beberapa Menit!");
                } elseif ($search >= 2) {
                    $date = date('Y-m-d H:i:s');
                    return redirect()->to(site_url('spk_smit'))->with('error', 'Auto Number Bentrok' . "<br>" .
                        "Mohon Hapus Data dengan" . "<br>" . "Kolom created at = " . $date);
                }
                $this->SpkModel->insert([
                    'No_Surat' => $no_ba,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_srt,
                    'Tanggal' => $date,
                    'id_menyetujui' => $pihakpertama,
                    'Menyetujui' => $no_kbo['nama_bagan'],
                    'Ditujukan' => $ditujukan,
                    'Perihal' => $perihal,
                    'Nominal' => $nominal,
                    'pic' => $keterangan,
                    'Keterangan' => $keterangan2,
                    'Lampiran' => $lampiran,
                    'currency' => $currency,
                ]);
                $succesArray[] = $no_ba;
            }
        } else {
            // insert data pertama
            $tgl = explode('/', $data[0][0]);
            $ditujukan = $data[0][1];
            $perihal = $data[0][2];
            $number = str_replace(['+', '-'], '', filter_var($data[0][3], FILTER_SANITIZE_NUMBER_INT));
            $nominal = $number;
            $curr = preg_replace('/[^a-z]/i', '', $data[0][3]);
            if (strtolower($curr) == 'usd') {
                $currency = 'USD';
            } else {
                $currency = 'IDR';
            }
            $keterangan = $data[0][4];
            $lampiran = $data[0][5];
            $keterangan2 = $data[0][6];
            $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
            // insert data
            $tahun = substr($date, 0, 4);
            // cek kode paling atas
            $query = "SELECT No_Surat as kode FROM `spk` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_srt)} AND 
                    id_menyetujui = {$this->db->escape($pihakpertama)}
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
            $search = $this->SpkModel->find($no_ba);
            if (!empty($search)) {
                return redirect()->to(site_url('spk_smit'))->with('error', 'Nomor Surat Terduplikasi' . "<br>" . "Lakukanlah Backup & Hapus Data!");
            }
            // error auto number
            $search = $this->SpkModel->getCreatedAtRows(1);
            if ($search == 1) {
                return redirect()->to(site_url('spk_smit'))->with('error', 'Database Mengalami Antrian' . "<br>" . "Mohon Tunggu Beberapa Menit!");
            } elseif ($search >= 2) {
                $date = date('Y-m-d H:i:s');
                return redirect()->to(site_url('spk_smit'))->with('error', 'Auto Number Bentrok' . "<br>" .
                    "Mohon Hapus Data dengan" . "<br>" . "Kolom created at = " . $date);
            }
            // insert data pertama
            $this->SpkModel->insert([
                'No_Surat' => $no_ba,
                'id_surat' => $id_surat,
                'id_jns_srt' => $id_jns_srt,
                'Tanggal' => $date,
                'id_menyetujui' => $pihakpertama,
                'Menyetujui' => $no_kbo['nama_bagan'],
                'Ditujukan' => $ditujukan,
                'Perihal' => $perihal,
                'Nominal' => $nominal,
                'pic' => $keterangan,
                'Keterangan' => $keterangan2,
                'Lampiran' => $lampiran,
                'currency' => $currency,
            ]);
            $succesArray[] = $no_ba;
            foreach ($data as $x => $row) {
                if ($x == 0) {
                    continue;
                }
                $tgl = explode('/', $row[0]);
                $ditujukan = $row[1];
                $perihal = $row[2];
                $number = str_replace(['+', '-'], '', filter_var($row[3], FILTER_SANITIZE_NUMBER_INT));
                $nominal = $number;
                $curr = preg_replace('/[^a-z]/i', '', $row[3]);
                if (strtolower($curr) == 'usd') {
                    $currency = 'USD';
                } else {
                    $currency = 'IDR';
                }
                $keterangan = $row[4];
                $lampiran = $row[5];
                $keterangan2 = $row[6];
                $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
                // insert data
                $tahun = substr($date, 0, 4);
                // cek kode paling atas
                $query = "SELECT No_Surat as kode, created_at FROM `spk` WHERE SUBSTRING(Tanggal,1,4) = 
                        {$this->db->escape($tahun)} AND
                        id_surat = {$this->db->escape($id_surat)} AND 
                        id_jns_srt = {$this->db->escape($id_jns_srt)} AND 
                        id_menyetujui = {$this->db->escape($pihakpertama)}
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
                $this->db->table('spk')->insert([
                    'No_Surat' => $no_ba,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_srt,
                    'Tanggal' => $date,
                    'id_menyetujui' => $pihakpertama,
                    'Menyetujui' => $no_kbo['nama_bagan'],
                    'Ditujukan' => $ditujukan,
                    'Perihal' => $perihal,
                    'Nominal' => $nominal,
                    'pic' => $keterangan,
                    'Keterangan' => $keterangan2,
                    'Lampiran' => $lampiran,
                    'created_at' => $created_at,
                    'currency' => $currency,
                ]);
                $succesArray[] = $no_ba;
            }
        }
        if (count($succesArray) == 1) {
            session()->setFlashdata('message', "SPK Berhasil Tersimpan, No Surat Anda adalah " . reset($succesArray));
        } elseif (count($succesArray) > 1) {
            session()->setFlashdata('message', "SPK Berhasil Tersimpan, No Surat Anda adalah " . reset($succesArray) . ' - ' . $succesArray[array_key_last($succesArray)]);
        }
        return redirect()->to(site_url('spk_smit'))->with('pesan', 'Data berhasil ditambahkan');
    }

    public function excel()
    {
        $tmpwrite = tmpwrite;
        $option = $this->request->getPost('OptionValue');
        if ($option == 'All') {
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
                };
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
            $fileName = 'Data All SPK Senior Manager IT.xlsx';
            $writer->save($tmpwrite . $fileName); //save file excel
            $file_content = file_get_contents($tmpwrite . $fileName); // Read the file's contents
            if (file_exists($tmpwrite . $fileName)) { //hapus excelnya.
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
                return redirect()->to("/spk_smit/viewExcel")->withInput();
            }
            $tglawal = $this->request->getPost('tanggalawal');
            $tglakhir = $this->request->getPost('tanggalakhir');
            \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
            $data = $this->SpkModel->getdataExcelTanggal('1', $tglawal, $tglakhir)->getResultArray();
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
                };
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
            $fileName = 'Data SPK Senior Manager IT.xlsx';
            $writer->save($tmpwrite . $fileName); //save file excel
            $file_content = file_get_contents($tmpwrite . $fileName); // Read the file's contents
            if (file_exists($tmpwrite . $fileName)) { //hapus excelnya.
                unlink($tmpwrite . $fileName);
            }
            return $this->response->download($fileName, $file_content);
        }
    }

    public function viewExcel()
    {
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Download Excel Surat Perintah Kerja',
            'title_view' => 'Senior Manager IT | Surat Perintah Kerja',
            'isi' => 'spk_smit/v_excel_print_spk_smit',
            'validation' => \Config\Services::validation(),
            'url' => '/spk_smit',
        ];

        return view('layout/v_wrapper', $data);
    }
    public function createbd()
    {
        $date = $this->SpkModel->getLastDate(1)->getRowArray();
        if (!empty($date)) {
            $identify_date = new Time($date['Tanggal']);
            $max_date = $identify_date->subDays(1)->toDateString();
        } else {
            $max_date = null;
        }
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Tambah Surat Perintah Kerja Back Date',
            'title_view' => 'Senior Manager IT | Surat Perintah Kerja Back Date',
            'isi' => 'spk_smit/v_create_spk_smit_back_date',
            'validation' => \Config\Services::validation(),
            'url' => '/spk_smit',
            'namapihak1' => $this->db->table('bagan_org')->select('nama_bagan')->where('id_bo', '1')->get()->getRowArray(),
            'ket' => $this->db->table('users')->select('nama_user')->where('deleted_at IS NULL')->orderBy('id_user')->get()->getResultArray(),
            'max_date' => $max_date,
            'min_date' => $this->SpkModel->getFirstDate(1)->getRowArray()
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
            'perihal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Perihal Harus Diisi'
                ]
            ],
            'jumlah' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nominal Harus Diisi'
                ]
            ],
            'pic' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'PIC Harus Diisi'
                ]
            ],
            'ditujukan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Ditujukan Harus Diisi'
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
            return redirect()->to('/spk_smit/createbd')->withInput();
        }
        // get id by hidden input
        $id_surat = $this->request->getPost('id_surat');
        $id_jns_surat = $this->request->getPost('id_jns_srt');
        $pihakpertama = $this->request->getPost('pihak1');
        // tanggal dari input date
        $tanggal = $this->request->getPost('tanggal');
        $tahun = substr($tanggal, 0, 4);
        // cek tanggal atas
        $query = "SELECT Tanggal FROM `spk` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                    id_menyetujui = {$this->db->escape($pihakpertama)} 
                    ORDER BY Tanggal DESC, created_at DESC LIMIT 1";
        $max_tanggal = $this->db->query($query)->getRowArray();
        $query = "SELECT No_Surat as kode, created_at FROM `spk` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                    id_menyetujui = {$this->db->escape($pihakpertama)} AND
                    Tanggal <= {$this->db->escape($tanggal)} ORDER BY Tanggal DESC, created_at DESC LIMIT 1";
        $max_num = $this->db->query($query)->getRowArray();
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
            $query = "SELECT No_Surat as kode, id, created_at FROM `spk` WHERE 
                SUBSTRING(Tanggal,1,4) = {$this->db->escape($tahun)} AND
                id_surat = {$this->db->escape($id_surat)} AND 
                id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                id_menyetujui = {$this->db->escape($pihakpertama)} AND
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
                    $this->db->table('spk')
                        ->where('id_surat', $id_surat)
                        ->where('id_jns_srt', $id_jns_surat)
                        ->where('id_menyetujui', $pihakpertama)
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
                        'No_Surat' => $no_ba,
                        'created_at' => $timeUpd,
                    ];
                    $this->SpkModel
                        ->where('id_surat', $id_surat)
                        ->where('id_jns_srt', $id_jns_surat)
                        ->where('id_menyetujui', $pihakpertama)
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
                $clean_num++;
                $num_kd = $clean_num;
            } else {
                $num_kd = $clean_num . 'A';
            }
            if (!empty([$max_tanggal])) {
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
            $search = $this->SpkModel->find($no_ba);
            if (!empty($search)) {
                return redirect()->to(site_url('spk_smit'))->with('error', 'Nomor Surat Terduplikasi');
            }
            // ambil dokumen
            $filepdf = $this->request->getFile('dokumen');
            // jika tidak terisi
            if ($filepdf->getError() == 4) {
                $this->db->table('spk')->insert([
                    'No_Surat' => $no_ba,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_surat,
                    'Tanggal' => $tanggal,
                    'id_menyetujui' => $pihakpertama,
                    'Nominal' => str_replace('.', '', $this->request->getPost('jumlah')),
                    'Menyetujui' => $this->request->getPost('menyetujui'),
                    'Ditujukan' => $this->request->getPost('ditujukan'),
                    'Perihal' => $this->request->getPost('perihal'),
                    'Keterangan' => $this->request->getPost('keterangan'),
                    'pic' => $this->request->getPost('pic'),
                    'Lampiran' => $this->request->getPost('lampiran'),
                    'created_at' => $created_at,
                    'currency' => $this->request->getPost('currency_jumlah'),
                ]);
                session()->setFlashdata('message', "Surat Perintah Kerja Berhasil Tersimpan, No Surat Anda adalah {$no_ba}");
                return redirect()->to(site_url('spk_smit'))->with('pesan', 'Data berhasil ditambahkan');
            } else {
                // ganti nama pdf
                $namapdf = $filepdf->getRandomName();
                // save ke database
                $this->db->table('spk')->insert([
                    'No_Surat' => $no_ba,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_surat,
                    'Tanggal' => $tanggal,
                    'id_menyetujui' => $pihakpertama,
                    'Nominal' => str_replace('.', '', $this->request->getPost('jumlah')),
                    'Menyetujui' => $this->request->getPost('menyetujui'),
                    'Ditujukan' => $this->request->getPost('ditujukan'),
                    'Perihal' => $this->request->getPost('perihal'),
                    'Keterangan' => $this->request->getPost('keterangan'),
                    'pic' => $this->request->getPost('pic'),
                    'Lampiran' => $this->request->getPost('lampiran'),
                    'dokumen' => $namapdf,
                    'created_at' => $created_at,
                    'currency' => $this->request->getPost('currency_jumlah'),
                ]);
                // pindah & ganti nama file pdf
                $filepdf->move('doc/smit/spk', $namapdf);

                session()->setFlashdata('message', "Surat Perintah Kerja Berhasil Tersimpan, No Surat Anda adalah {$no_ba}");
                return redirect()->to(site_url('spk_smit'))->with('pesan', 'Data berhasil ditambahkan');
            }
        } else {
            return redirect()->to(site_url('spk_smit'))->with('error', "Nomor Surat BackDate gagal dibuat");
        }
    }
}
