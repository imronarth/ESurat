<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SpModel;
use Hermawan\DataTables\DataTable;
use CodeIgniter\I18n\Time;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Sp_smit extends BaseController
{
    protected $SpModel;
    public function __construct()
    {
        $this->SpModel = new SpModel();
    }
    // SP View Tabel
    public function index()
    {
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Surat Proses Permintaan Pembayaran',
            'title_view' => 'Senior Manager IT | SP3',
            'isi' => 'sp_smit/v_index_sp_smit',
            'tahun' => $this->SpModel->getYear('1')->getResultArray(),
            'url' => '/sp_smit',
            'min_date' => $this->SpModel->getLastDate(1)->getRowArray(),
        ];
        return view('layout/v_wrapper', $data);
    }
    // server side table index
    public function ajaxDatatables()
    {
        $builder = $this->db->table('sp3')->select('no_sp3, tanggal, sa, ditujukan_nama as ditujukan, dari_nama as dari, inf_byr, 
        user_sp3, tot_sp3, lampiran, hc_give, dokumen, created_at, keterangan, pic, currency')
            ->where('dari', '1');

        return DataTable::of($builder)
            ->add('action', function ($row) {
                $edit = '<a href="' . site_url('sp_smit/edit/') . $row->no_sp3 . '" title="Edit" class="btn btn-info fa fa-edit" style="width: 38px; margin-right: 1px;"></a>';
                $del = '<a href="' . site_url('sp_smit/delete/') . $row->no_sp3 . '" title="Batal Nomor" class="btn btn-danger fa fa-close" ' . 'onclick="return confirm(\'Anda Yakin Ingin Membatalkan Nomor?\')"' . ' style="width: 38px; margin-right: 1px;"></a>';
                if (empty($row->dokumen)) {
                    $detail = '<a style="width: 38px;" href="' . site_url('sp_smit/' . $row->no_sp3) . '" title="File Not Upload" class="btn bg-orange fa fa-info"></a>';
                } else {
                    $detail = '<a style="width: 38px;" href="' . site_url('sp_smit/' . $row->no_sp3) . ' "title="File Uploaded" class="btn btn-success fa fa-check"></a>';
                }
                return '<div style="text-align: center;">' . $edit . $del . $detail . '</div>';
            })
            ->filter(function ($builder, $request) {
                if ($request->tanggal)
                    $builder->like('tanggal', $request->tanggal);
            })
            ->edit('no_sp3', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->no_sp3 . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->no_sp3 . "<h5>";
            })
            ->edit('ditujukan', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->ditujukan . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->ditujukan . "<h5>";
            })
            ->edit('dari', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->dari . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->dari . "<h5>";
            })
            ->edit('pic', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $row->pic . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $row->pic . "<h5>";
            })
            ->edit('sa', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<strike>' . $row->sa . "</strike>";
                }
                return $row->sa;
            })
            ->edit('tanggal', function ($row) {
                $time = Time::parse($row->tanggal);
                $tanggal = $time->toLocalizedString('dd MMMM yyyy');
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $tanggal . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $tanggal . '<h5>';
            })
            ->edit('created_at', function ($row) {
                $time = Time::parse($row->created_at);
                $tanggal = $time->toLocalizedString('dd MMM yyyy');
                $waktu = $time->toTimeString();
                return $tanggal . ' ' . $waktu;
            })
            ->edit('hc_give', function ($row) {
                if (!empty($row->hc_give)) {
                    $time = Time::parse($row->hc_give);
                    $tanggal = $time->toLocalizedString('dd MMMM yyyy');
                    if ($row->keterangan == "Nomor Batal Digunakan") {
                        return '<h5 style="text-align: center;"><strike>' . $tanggal . "</strike></h5>";
                    }
                    return $tanggal;
                }
            })
            ->edit('tot_sp3', function ($value) {
                if ($value->keterangan == "Nomor Batal Digunakan") {
                    if ($value->currency == 'USD') {
                        return '<strike>' . '$ ' . number_format($value->tot_sp3, 0, '.', ',') . "</strike>";
                    } else {
                        return '<strike>' . 'Rp. ' . number_format($value->tot_sp3, 0, ',', '.') . "</strike>";
                    }
                }
                if ($value->currency == 'USD') {
                    return '$ ' . number_format($value->tot_sp3, 0, '.', ',');
                } else {
                    return 'Rp. ' . number_format($value->tot_sp3, 0, ',', '.');
                }
            })
            ->edit('user_sp3', function ($value) {
                if ($value->keterangan == "Nomor Batal Digunakan") {
                    return '<strike>' . $value->user_sp3 . "</strike>";
                }
                return $value->user_sp3;
            })
            ->edit('inf_byr', function ($value) {
                if ($value->keterangan == "Nomor Batal Digunakan") {
                    return '<strike>' . $value->inf_byr . "</strike>";
                }
                return $value->inf_byr;
            })
            ->edit('lampiran', function ($value) {
                if ($value->keterangan == "Nomor Batal Digunakan") {
                    return '<strike>' . $value->lampiran . "</strike>";
                }
                return $value->lampiran;
            })
            ->edit('keterangan', function ($value) {
                if ($value->keterangan == "Nomor Batal Digunakan") {
                    return '<strike>' . $value->keterangan . "</strike>";
                }
                return $value->keterangan;
            })
            ->postQuery(function ($builder) {
                $builder->orderBy('tanggal DESC, created_at DESC');
            })
            ->toJson(true);
    }
    public function create()
    {
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Surat Proses Permintaan Pembayaran',
            'title_view' => 'Senior Manager IT | SP3',
            'isi' => 'sp_smit/v_create_sp_smit',
            'validation' => \Config\Services::validation(),
            'url' => '/sp_smit',
            'bag_org' => $this->db->table('bagan_org')->select('nama_bagan')->where('id_bo', '1')
                ->orWhere('id_bo', '4')->orderBy('id_bo')->get()->getResultArray(),
            'ket' => $this->db->table('users')->select('nama_user')->where('deleted_at IS NULL')->orderBy('id_user')->get()->getResultArray(),
            'min_date' => $this->SpModel->getLastDate(1)->getRowArray(),
        ];
        return view('layout/v_wrapper', $data);
    }
    // save
    public function save()
    {
        if (!$this->validate([
            'tanggal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal Harus Diisi'
                ]
            ],
            'inf_byr' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Info Pembayaran Harus Diisi'
                ]
            ],
            'user' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Vendor Harus Diisi'
                ]
            ],
            'gl_account' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'GL Account Harus Diisi'
                ]
            ],
            'sa' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'SA Harus Diisi'
                ]
            ],
            'cost_ctr' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Cost Center Harus Diisi'
                ]
            ],
            'pic' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'PIC Harus Diisi'
                ]
            ],
            'jumlah' => [
                'rules' => 'required|alpha_numeric_punct',
                'errors' => [
                    'required' => 'Jumlah Harus Diisi',
                    'alpha_numeric_punct' => 'Jumlah Hanya Berisi Angka'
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
            return redirect()->to('/sp_smit/create')->withInput();
        }
        // get id by hidden input
        $id_surat = $this->request->getPost('id_surat');
        $id_jns_surat = $this->request->getPost('id_jns_srt');
        $dari = $this->request->getPost('dari');
        // search kode surat by id
        $no_surat = $this->db->table('surat')->select('kode_surat')->where('id_surat', $id_surat)->get()->getRowArray();
        $no_jenis = $this->db->table('jenis_surat')->select('kode_jenis')->where('id_jns_srt', $id_jns_surat)->get()->getRowArray();
        $no_kbo = $this->db->table('bagan_org')->select('kode_bagan')->where('id_bo', $dari)->get()->getRowArray();
        // ambil tanggal
        $tanggal = $this->request->getPost('tanggal');
        $tahun = substr($tanggal, 0, 4);
        // generate kode sp3
        $query = "SELECT no_sp3 as kode FROM `sp3` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                    dari = {$this->db->escape($dari)}
                    ORDER BY Tanggal DESC, created_at DESC LIMIT 1";
        $max_num = $this->db->query($query)->getRowArray();
        //data ditemukan
        if (!empty($max_num['kode'])) {
            $arr_exp = explode('/', $max_num['kode']);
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
            $no_sp3 = $no_surat['kode_surat'] . '-' . $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
        } else {
            $no_sp3 = $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
        }
        // error redudansi
        $search = $this->SpModel->find($no_sp3);
        if (!empty($search)) {
            return redirect()->to(site_url('sp_smit'))->with('error', 'Nomor Surat Terduplikasi' . "<br>" . "Lakukanlah Backup & Hapus Data!");
        }
        // error auto number
        $search = $this->SpModel->getCreatedAtRows(1);
        if ($search == 1) {
            return redirect()->to(site_url('sp_smit'))->with('error', 'Database Mengalami Antrian' . "<br>" . "Mohon Tunggu Beberapa Menit!");
        } elseif ($search >= 2) {
            $date = date('Y-m-d H:i:s');
            return redirect()->to(site_url('sp_smit'))->with('error', 'Auto Number Bentrok' . "<br>" .
                "Mohon Hapus Data dengan" . "<br>" . "Kolom created at = " . $date);
        }
        // kondisi tanggal diberikan hardcopy
        if (empty($this->request->getPost('hc_give'))) {
            $hc_give = null;
        } else {
            $hc_give = $this->request->getPost('hc_give');
        }
        // mengambil currency
        if ($this->request->getPost('currency_jumlah') == 1) {
            $currency = 'IDR';
        } elseif ($this->request->getPost('currency_jumlah') == 2) {
            $currency = 'USD';
        }
        // ambil dokumen
        $filepdf = $this->request->getFile('dokumen');
        // jika tidak terisi
        if ($filepdf->getError() == 4) {
            $this->SpModel->insert([
                'no_sp3' => $no_sp3,
                'id_surat' => $id_surat,
                'id_jns_srt' => $id_jns_surat,
                'dari' => $dari,
                'ditujukan' => $this->request->getPost('ditujukan'),
                'dari_nama' => $this->request->getPost('daritext'),
                'ditujukan_nama' => $this->request->getPost('ditujukantext'),
                'tanggal' => $tanggal,
                'gl_account' => $this->request->getPost('gl_account'),
                'po' => $this->request->getPost('po'),
                'sa' => $this->request->getPost('sa'),
                'cost_ctr' => $this->request->getPost('cost_ctr'),
                'no_kontrak' => $this->request->getPost('no_kontrak'),
                'inf_byr' => $this->request->getPost('inf_byr'),
                'user_sp3' => $this->request->getPost('user'),
                'tot_sp3' => str_replace('.', '', $this->request->getPost('jumlah')),
                'lampiran' => $this->request->getPost('lampiran'),
                'hc_give' => $hc_give,
                'pic' => $this->request->getPost('pic'),
                'keterangan' => $this->request->getPost('keterangan'),
                'currency' => $currency,
            ]);
            session()->setFlashdata('message', "Surat Proses Permintaan Pembayaran Berhasil Tersimpan, No SP3 Anda adalah {$no_sp3}");
            return redirect()->to(site_url('sp_smit'))->with('pesan', 'Data berhasil ditambahkan');
        } else {
            // jika terisi
            // ganti nama pdf
            $namapdf = $filepdf->getRandomName();
            // save ke database
            $this->SpModel->insert([
                'no_sp3' => $no_sp3,
                'id_surat' => $id_surat,
                'id_jns_srt' => $id_jns_surat,
                'dari' => $dari,
                'ditujukan' => $this->request->getPost('ditujukan'),
                'dari_nama' => $this->request->getPost('daritext'),
                'ditujukan_nama' => $this->request->getPost('ditujukantext'),
                'tanggal' => $tanggal,
                'gl_account' => $this->request->getPost('gl_account'),
                'po' => $this->request->getPost('po'),
                'sa' => $this->request->getPost('sa'),
                'cost_ctr' => $this->request->getPost('cost_ctr'),
                'no_kontrak' => $this->request->getPost('no_kontrak'),
                'inf_byr' => $this->request->getPost('inf_byr'),
                'user_sp3' => $this->request->getPost('user'),
                'tot_sp3' => str_replace('.', '', $this->request->getPost('jumlah')),
                'lampiran' => $this->request->getPost('lampiran'),
                'hc_give' => $hc_give,
                'pic' => $this->request->getPost('pic'),
                'keterangan' => $this->request->getPost('keterangan'),
                'currency' => $currency,
                'dokumen' => $namapdf,
            ]);
            // pindah & ganti nama file pdf
            $filepdf->move('doc/smit/sp3', $namapdf);

            session()->setFlashdata('message', "Surat Proses Permintaan Pembayaran Berhasil Tersimpan, No SP3 Anda adalah {$no_sp3}");
            return redirect()->to(site_url('sp_smit'))->with('pesan', 'Data berhasil ditambahkan');
        }
    }
    // delete data button
    public function delete($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        // cari data
        $sp3 = $this->SpModel->find($url);
        // hapus gambar
        if (empty($sp3)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        $dataUpd = [
            'keterangan' => "Nomor Batal Digunakan",
        ];
        $this->SpModel->where('id', $sp3['id'])->set($dataUpd)->update();
        return redirect()->to('/sp_smit')->with('pesan', 'Nomor Sudah di Set Batal');
    }
    // detail
    public function detail($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        $sp3 = $this->SpModel->find($url);
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title_view' => "Senior Manager IT | SP3",
            'isi' => 'sp_smit/v_detail_sp_smit',
            'title' => "Detail SP3 {$url}",
            'sp3' => $sp3,
            'url' => "/sp_smit",
        ];
        // mencari id yang tidak ditemukan
        if (empty($data['sp3'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        return view('layout/v_wrapper', $data);
    }
    // document delete
    public function deldoc($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        // query ambil data 1 row
        $sp3 = $this->SpModel->find($url);
        if (empty($sp3)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        // hapus gambar
        if (!empty($sp3['dokumen'])) {
            unlink('doc/smit/sp3/' . $sp3['dokumen']);
        }
        $this->SpModel->set('dokumen', null)
            ->where('no_sp3', $url)
            ->update();

        return redirect()->to("/sp_smit/{$url}")->with('pesan', 'Lampiran berhasil dihapus');
    }
    public function edit($id = 0, $id2 = 0, $id3 = 0)
    {
        $url = $id . '/' . $id2 . '/' . $id3;
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Ubah Surat Proses Permintaan Pembayaran',
            'title_view' => 'Senior Manager IT | SP3',
            'isi' => 'sp_smit/v_edit_sp_smit',
            'sp3' => $this->SpModel->find($url),
            'validation' => \Config\Services::validation(),
            'url' => '/sp_smit',
            'ket' => $this->db->table('users')->select('nama_user')->where('deleted_at IS NULL')->orderBy('id_user')->get()->getResultArray(),
        ];
        if (empty($data['sp3'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Surat Proses Permintaan Pembayaran dengan ' . $url . ' tidak ditemukan.');
        }
        return view('layout/v_wrapper', $data);
    }
    // update data
    public function update($id1, $id2, $id3)
    {
        $no_sp3 = $id1 . '/' . $id2 . '/' . $id3;
        if ($no_sp3 == $this->request->getPost('no_sp3')) {
            if (!$this->validate([
                'no_sp3' => [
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
                ], 'gl_account' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'GL Account Harus Diisi'
                    ]
                ],
                'sa' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'SA Harus Diisi'
                    ]
                ],
                'cost_ctr' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Cost Center Harus Diisi'
                    ]
                ],
                'pic' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'PIC Harus Diisi'
                    ]
                ],
                'inf_byr' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Info Pembayaran Harus Diisi'
                    ]
                ],
                'user' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Vendor Harus Diisi'
                    ]
                ],
                'jumlah' => [
                    'rules' => 'required|alpha_numeric_punct',
                    'errors' => [
                        'required' => 'Jumlah Harus Diisi',
                        'alpha_numeric_punct' => 'Jumlah Hanya Berisi Angka'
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
                return redirect()->to('/sp_smit/edit/' . $no_sp3)->withInput();
            }
        } else {
            if (!$this->validate([
                'no_sp3' => [
                    'rules' => 'required|is_unique[sp3.no_sp3]',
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
                ], 'gl_account' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'GL Account Harus Diisi'
                    ]
                ],
                'sa' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'SA Harus Diisi'
                    ]
                ],
                'cost_ctr' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Cost Center Harus Diisi'
                    ]
                ],
                'pic' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'PIC Harus Diisi'
                    ]
                ],
                'inf_byr' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Info Pembayaran Harus Diisi'
                    ]
                ],
                'user' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Vendor Harus Diisi'
                    ]
                ],
                'jumlah' => [
                    'rules' => 'required|alpha_numeric_punct',
                    'errors' => [
                        'required' => 'Jumlah Harus Diisi',
                        'alpha_numeric_punct' => 'Jumlah Hanya Berisi Angka'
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
                return redirect()->to('/sp_smit/edit/' . $no_sp3)->withInput();
            }
        }
        // cek file
        $fileDok = $this->request->getFile('dokumen');
        if ($fileDok->getError() == 4) {
            $namaFile = $this->request->getPost('namadokumen');
            if (empty($namaFile)) {
                $namaFile = null;
            }
        } else {
            $namaFileLama = $this->request->getPost('namadokumen');
            if ($namaFileLama != null) {
                unlink("doc/smit/sp3/{$namaFileLama}");
            }
            $namaFile = $fileDok->getRandomName();
            $fileDok->move('doc/smit/sp3', $namaFile);
        }
        $hc_give = $this->request->getPost('hc_give');
        if (empty($hc_give)) {
            $hc_give = null;
        }
        $id = $this->request->getPost('id');
        $dataUpd = [
            'no_sp3' => $this->request->getPost('no_sp3'),
            'tanggal' => $this->request->getPost('tanggal'),
            'gl_account' => $this->request->getPost('gl_account'),
            'po' => $this->request->getPost('po'),
            'sa' => $this->request->getPost('sa'),
            'cost_ctr' => $this->request->getPost('cost_ctr'),
            'inf_byr' => $this->request->getPost('inf_byr'),
            'user_sp3' => $this->request->getPost('user'),
            'no_kontrak' => $this->request->getPost('no_kontrak'),
            'tot_sp3' => str_replace('.', '', $this->request->getPost('jumlah')),
            'lampiran' => $this->request->getPost('lampiran'),
            'hc_give' => $hc_give,
            'keterangan' => $this->request->getPost('keterangan'),
            'pic' => $this->request->getPost('pic'),
            'dokumen' => $namaFile,
            'currency' => $this->request->getPost('currency_jumlah'),
        ];
        $this->SpModel->where('id', $id)->set($dataUpd)->update();
        return redirect()->to('/sp_smit')->with('pesan', 'Data berhasil diubah');
    }
    public function excel()
    {
        $tmpwrite = tmpwrite;
        $kbo = 1;
        $option = $this->request->getPost('OptionValue');
        if ($option == 'All') {
            \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
            $data = $this->db->table('sp3')->select('no_sp3, tanggal, gl_account, po, sa, cost_ctr, no_kontrak, 
            ditujukan_nama as ditujukan, dari_nama as dari, inf_byr, user_sp3, tot_sp3, lampiran, hc_give, 
            keterangan, dokumen, created_at, pic, currency')->where('dari', $kbo)->orderBy('tanggal ASC, created_at ASC')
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
            $fileName = 'Data SP3 Senior Manager IT.xlsx';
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
                return redirect()->to("/sp_smit/viewExcel")->withInput();
            }
            $tgl1 = $this->request->getPost('tanggalawal');
            $tgl2 = $this->request->getPost('tanggalakhir');
            \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder());
            $data = $this->SpModel->getdataExcelTanggal($kbo, $tgl1, $tgl2)->getResultArray();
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
            // set nominal
            $spreadsheet->getActiveSheet()
                ->getStyle('N2:N' . ($column - 1))
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_RP);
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
            $fileName = 'Data SP3 Senior Manager IT.xlsx';
            $writer->save($tmpwrite . $fileName); //save file excel
            $file_content = file_get_contents($tmpwrite . $fileName); // Read the file's contents
            if (file_exists($tmpwrite . $fileName)) { //hapus excelnya.
                unlink($tmpwrite . $fileName);
            }
            return $this->response->download($fileName, $file_content);
        }
    }
    public function multiple()
    {
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Tambah Banyak Surat Proses Permintaan Pembayaran',
            'title_view' => 'Senior Manager IT | SP3',
            'isi' => 'sp_smit/v_create_multiple_sp_smit',
            'validation' => \Config\Services::validation(),
            'url' => '/sp_smit',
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
            return redirect()->to("/sp_smit/multiple")->withInput();
        }
        $file = $this->request->getFile('lampiran');
        $ext = $file->getClientExtension();
        if ($ext == 'xls') {
            $render = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            $render = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }
        // get id by hidden input
        $id_surat = $this->request->getPost('id_surat');
        $id_jns_srt = $this->request->getPost('id_jns_srt');
        $dari = $this->request->getPost('dari');
        $ditujukan = $this->request->getPost('ditujukan');
        $ditujukan_nama = $this->db->table('bagan_org')->select('nama_bagan')->where('id_bo', $ditujukan)->get()->getRowArray();
        // search kode surat by id
        $no_surat = $this->db->table('surat')->select('kode_surat')->where('id_surat', $id_surat)->get()->getRowArray();
        $no_jenis = $this->db->table('jenis_surat')->select('kode_jenis')->where('id_jns_srt', $id_jns_srt)->get()->getRowArray();
        $no_kbo = $this->db->table('bagan_org')->select('kode_bagan, nama_bagan')->where('id_bo', $dari)->get()->getRowArray();
        // render excels
        $spreadsheet = $render->load($file);
        // ambil spreadshet data dari active cell
        $data = $spreadsheet->getActiveSheet()->toArray();
        // clean data excel unset apabila tak ada tanggal
        foreach ($data as $key => $value) {
            if ($value[0] == null) {
                unset($data[$key]);
            }
            if ($value[1] == null) {
                unset($data[$key]);
            }
            if ($value[3] == null) {
                unset($data[$key]);
            }
            if ($value[4] == null) {
                unset($data[$key]);
            }
            if ($value[6] == null) {
                unset($data[$key]);
            }
            if ($value[7] == null) {
                unset($data[$key]);
            }
            if ($value[8] == null) {
                unset($data[$key]);
            }
            if ($value[11] == null) {
                unset($data[$key]);
            }
        }
        // back to number first
        $data = array_values($data);
        // hitung data
        $count = count($data);
        unset($data[0]);
        // cek format tanggal
        foreach ($data as $key => $value) {
            // cek tanggal
            if (!validateDate($value[0])) {
                return redirect()->to(site_url('sp_smit/multiple'))->with('error', 'Format Tanggal Salah');
            }
            // cek tanggal diserahkan
            if (!empty($value[10])) {
                if (!validateDate($value[10])) {
                    return redirect()->to(site_url('sp_smit/multiple'))->with('error', 'Format Tanggal Salah');
                }
            }
        }
        // cek tanggal backdate
        $min_date = $this->SpModel->getLastDate(1)->getRowArray();
        if (!empty($min_date)) {
            foreach ($data as $x => $row) {
                $tgl = explode('/', $row[0]);
                $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
                if ($date < $min_date['Tanggal']) {
                    return redirect()->to(site_url('sp_smit/multiple'))->with('error', 'Terdapat Tanggal Yang Backdate');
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
            return redirect()->to(site_url('sp_smit/multiple'))->with('error', 'Data Excel Kosong');
        } elseif ($count == 2) {
            foreach ($data as $x => $row) {
                $tgl = explode('/', $row[0]);
                $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
                $gl = $row[1];
                $po = $row[2];
                $sa = $row[3];
                $cost_ctr = $row[4];
                $no_kontrak = $row[5];
                $info_byr = $row[6];
                $user = $row[7];
                $number = str_replace(['+', '-'], '', filter_var($row[8], FILTER_SANITIZE_NUMBER_INT));
                $jumlah = $number;
                $curr = preg_replace('/[^a-z]/i', '', $row[8]);
                if (strtolower($curr) == 'usd') {
                    $currency = 'USD';
                } else {
                    $currency = 'IDR';
                }
                $lampiran = $row[9];
                $hc_give = $row[10];
                if ($hc_give != null) {
                    $date_give = explode('/', $row[10]);
                    $hc_give = date('Y-m-d', strtotime($date_give[2] . '-' . $date_give[1] . '-' . $date_give[0]));
                }
                $keterangan = $row[11];
                $keterangan2 = $row[12];
                // cek tahun
                $tahun = substr($date, 0, 4);
                // generate kode sp3
                $query = "SELECT no_sp3 as kode FROM `sp3` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_srt)} AND 
                    dari = {$this->db->escape($dari)}
                    ORDER BY Tanggal DESC, created_at DESC LIMIT 1";
                $max_num = $this->db->query($query)->getRowArray();
                //data ditemukan
                if (!empty($max_num['kode'])) {
                    $arr_exp = explode('/', $max_num['kode']);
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
                    $no_sp3 = $no_surat['kode_surat'] . '-' . $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
                } else {
                    $no_sp3 = $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
                }
                // error redudansi
                $search = $this->SpModel->find($no_sp3);
                if (!empty($search)) {
                    return redirect()->to(site_url('sp_smit'))->with('error', 'Nomor Surat Terduplikasi' . "<br>" . "Lakukanlah Backup & Hapus Data!");
                }
                // error auto number
                $search = $this->SpModel->getCreatedAtRows(1);
                if ($search == 1) {
                    return redirect()->to(site_url('sp_smit'))->with('error', 'Database Mengalami Antrian' . "<br>" . "Mohon Tunggu Beberapa Menit!");
                } elseif ($search >= 2) {
                    $date = date('Y-m-d H:i:s');
                    return redirect()->to(site_url('sp_smit'))->with('error', 'Auto Number Bentrok' . "<br>" .
                        "Mohon Hapus Data dengan" . "<br>" . "Kolom created at = " . $date);
                }
                $this->SpModel->insert([
                    'no_sp3' => $no_sp3,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_srt,
                    'dari' => $dari,
                    'dari_nama' => $no_kbo['nama_bagan'],
                    'ditujukan' => $ditujukan,
                    'ditujukan_nama' => $ditujukan_nama['nama_bagan'],
                    'tanggal' => $date,
                    'gl_account' => $gl,
                    'po' => $po,
                    'sa' => $sa,
                    'cost_ctr' => $cost_ctr,
                    'no_kontrak' => $no_kontrak,
                    'inf_byr' => $info_byr,
                    'user_sp3' => $user,
                    'tot_sp3' => $jumlah,
                    'currency' => $currency,
                    'lampiran' => $lampiran,
                    'hc_give' => $hc_give,
                    'pic' => $keterangan,
                    'keterangan' => $keterangan2,
                ]);
                $succesArray[] = $no_sp3;
            }
        } else {
            $tgl = explode('/', $data[0][0]);
            $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
            $gl = $data[0][1];
            $po = $data[0][2];
            $sa = $data[0][3];
            $cost_ctr = $data[0][4];
            $no_kontrak = $data[0][5];
            $info_byr = $data[0][6];
            $user = $data[0][7];
            $number = str_replace(['+', '-'], '', filter_var($data[0][8], FILTER_SANITIZE_NUMBER_INT));
            $jumlah = $number;
            $curr = preg_replace('/[^a-z]/i', '', $data[0][8]);
            if (strtolower($curr) == 'usd') {
                $currency = 'USD';
            } else {
                $currency = 'IDR';
            }
            $lampiran = $data[0][9];
            $hc_give = $data[0][10];
            if ($hc_give != null) {
                $date_give = explode('/', $data[1][10]);
                $hc_give = date('Y-m-d', strtotime($date_give[2] . '-' . $date_give[1] . '-' . $date_give[0]));
            }
            $keterangan = $data[0][11];
            $keterangan2 = $data[0][12];
            // cek tahun
            $tahun = substr($date, 0, 4);
            // generate kode sp3
            $query = "SELECT no_sp3 as kode FROM `sp3` WHERE SUBSTRING(Tanggal,1,4) = 
                {$this->db->escape($tahun)} AND
                id_surat = {$this->db->escape($id_surat)} AND 
                id_jns_srt = {$this->db->escape($id_jns_srt)} AND 
                dari = {$this->db->escape($dari)}
                ORDER BY Tanggal DESC, created_at DESC LIMIT 1";
            $max_num = $this->db->query($query)->getRowArray();
            //data ditemukan
            if (!empty($max_num['kode'])) {
                $arr_exp = explode('/', $max_num['kode']);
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
                $no_sp3 = $no_surat['kode_surat'] . '-' . $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
            } else {
                $no_sp3 = $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
            }
            // error redudansi
            $search = $this->SpModel->find($no_sp3);
            if (!empty($search)) {
                return redirect()->to(site_url('sp_smit'))->with('error', 'Nomor Surat Terduplikasi' . "<br>" . "Lakukanlah Backup & Hapus Data!");
            }
            // error auto number
            $search = $this->SpModel->getCreatedAtRows(1);
            if ($search == 1) {
                return redirect()->to(site_url('sp_smit'))->with('error', 'Database Mengalami Antrian' . "<br>" . "Mohon Tunggu Beberapa Menit!");
            } elseif ($search >= 2) {
                $date = date('Y-m-d H:i:s');
                return redirect()->to(site_url('sp_smit'))->with('error', 'Auto Number Bentrok' . "<br>" .
                    "Mohon Hapus Data dengan" . "<br>" . "Kolom created at = " . $date);
            }
            // insert data pertama
            $this->SpModel->insert([
                'no_sp3' => $no_sp3,
                'id_surat' => $id_surat,
                'id_jns_srt' => $id_jns_srt,
                'dari' => $dari,
                'dari_nama' => $no_kbo['nama_bagan'],
                'ditujukan' => $ditujukan,
                'ditujukan_nama' => $ditujukan_nama['nama_bagan'],
                'tanggal' => $date,
                'gl_account' => $gl,
                'po' => $po,
                'sa' => $sa,
                'cost_ctr' => $cost_ctr,
                'no_kontrak' => $no_kontrak,
                'inf_byr' => $info_byr,
                'user_sp3' => $user,
                'tot_sp3' => $jumlah,
                'currency' => $currency,
                'lampiran' => $lampiran,
                'hc_give' => $hc_give,
                'pic' => $keterangan,
                'keterangan' => $keterangan2,
            ]);
            $succesArray[] = $no_sp3;
            foreach ($data as $x => $row) {
                if ($x == 0) {
                    continue;
                }
                $tgl = explode('/', $row[0]);
                $date = date('Y-m-d', strtotime($tgl[2] . '-' . $tgl[1] . '-' . $tgl[0]));
                $gl = $row[1];
                $po = $row[2];
                $sa = $row[3];
                $cost_ctr = $row[4];
                $no_kontrak = $row[5];
                $info_byr = $row[6];
                $user = $row[7];
                $number = str_replace(['+', '-'], '', filter_var($row[8], FILTER_SANITIZE_NUMBER_INT));
                $jumlah = $number;
                $curr = preg_replace('/[^a-z]/i', '', $row[8]);
                if (strtolower($curr) == 'usd') {
                    $currency = 'USD';
                } else {
                    $currency = 'IDR';
                }
                $lampiran = $row[9];
                $hc_give = $row[10];
                if ($hc_give != null) {
                    $date_give = explode('/', $row[10]);
                    $hc_give = date('Y-m-d', strtotime($date_give[2] . '-' . $date_give[1] . '-' . $date_give[0]));
                }
                $keterangan = $row[11];
                $keterangan2 = $row[12];
                $query = "SELECT no_sp3 as kode, created_at FROM `sp3` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_srt)} AND 
                    dari = {$this->db->escape($dari)}
                    ORDER BY Tanggal DESC, created_at DESC LIMIT 1";
                $max_num = $this->db->query($query)->getRowArray();
                //data ditemukan
                if (!empty($max_num['kode'])) {
                    $arr_exp = explode('/', $max_num['kode']);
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
                    $no_sp3 = $no_surat['kode_surat'] . '-' . $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
                } else {
                    $no_sp3 = $num_kd . '/' . $no_kbo['kode_bagan'] . '/' . $tahun . '-' . $no_jenis['kode_jenis'];
                }
                $myTime = new Time($max_num['created_at']);
                $created_at = $myTime->addSeconds(1)->toDateTimeString();
                $this->db->table('sp3')->insert([
                    'no_sp3' => $no_sp3,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_srt,
                    'dari' => $dari,
                    'dari_nama' => $no_kbo['nama_bagan'],
                    'ditujukan' => $ditujukan,
                    'ditujukan_nama' => $ditujukan_nama['nama_bagan'],
                    'tanggal' => $date,
                    'gl_account' => $gl,
                    'po' => $po,
                    'sa' => $sa,
                    'cost_ctr' => $cost_ctr,
                    'no_kontrak' => $no_kontrak,
                    'inf_byr' => $info_byr,
                    'user_sp3' => $user,
                    'tot_sp3' => $jumlah,
                    'currency' => $currency,
                    'lampiran' => $lampiran,
                    'hc_give' => $hc_give,
                    'pic' => $keterangan,
                    'keterangan' => $keterangan2,
                    'created_at' => $created_at,
                ]);
                $succesArray[] = $no_sp3;
            }
        }
        if (count($succesArray) == 1) {
            session()->setFlashdata('message', "SP3 Berhasil Tersimpan, No Surat Anda adalah " . reset($succesArray));
        } elseif (count($succesArray) > 1) {
            session()->setFlashdata('message', "SP3 Berhasil Tersimpan, No Surat Anda adalah " . reset($succesArray) . ' - ' . $succesArray[array_key_last($succesArray)]);
        }
        return redirect()->to(site_url('sp_smit'))->with('pesan', 'Data berhasil ditambahkan');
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
            ->setCellValue('B1', 'GL Account mandatory')
            ->setCellValue('C1', 'PO')
            ->setCellValue('D1', 'SA mandatory')
            ->setCellValue('E1', 'Cost Center mandatory')
            ->setCellValue('F1', 'No Kontrak')
            ->setCellValue('G1', 'Untuk Pembayaran mandatory')
            ->setCellValue('H1', 'Vendor mandatory')
            ->setCellValue('I1', 'Jumlah Pembayaran(Angka) mandatory')
            ->setCellValue('J1', 'Lampiran')
            ->setCellValue('K1', 'Hardcopy Diserahkan')
            ->setCellValue('L1', 'PIC mandatory')
            ->setCellValue('L2', userLogin()->nama_user)
            ->setCellValue('M1', 'Keterangan');

        $spreadsheet->getActiveSheet()
            ->getStyle('A')
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
        $spreadsheet->getActiveSheet()
            ->getStyle('K')
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
        $spreadsheet->getActiveSheet()
            ->getStyle('I')
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('A1:M1')
            ->applyFromArray($styleJudul);
        $char = range('A', 'M');
        foreach ($char as $abjad) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'TemplateSP3.xlsx';
        $writer->save($tmpwrite . $fileName); //save file excel
        $file_content = file_get_contents($tmpwrite . $fileName); // Read the file's contents
        if (file_exists($tmpwrite . $fileName)) { //hapus excelnya.
            unlink($tmpwrite . $fileName);
        }
        return $this->response->download($fileName, $file_content); //taroh nama dan konten filenya download
    }
    public function viewExcel()
    {
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Download Excel Surat Proses Permintaan Pembayaran',
            'title_view' => 'Senior Manager IT | SP3',
            'isi' => 'sp_smit/v_excel_print_sp_smit',
            'validation' => \Config\Services::validation(),
            'url' => '/sp_smit',
        ];
        return view('layout/v_wrapper', $data);
    }
    public function createbd()
    {
        $date = $this->SpModel->getLastDate(1)->getRowArray();
        if (!empty($date)) {
            $identify_date = new Time($date['Tanggal']);
            $max_date = $identify_date->subDays(1)->toDateString();
        } else {
            $max_date = null;
        }
        $data = [
            'headtitle' => 'Senior Manager IT',
            'title' => 'Surat Proses Permintaan Pembayaran Back Date',
            'title_view' => 'Senior Manager IT | SP3 Back Date',
            'isi' => 'sp_smit/v_create_sp_smit_back_date',
            'validation' => \Config\Services::validation(),
            'url' => '/sp_smit',
            'bag_org' => $this->db->table('bagan_org')->select('nama_bagan')->where('id_bo', '1')
                ->orWhere('id_bo', '4')->orderBy('id_bo')->get()->getResultArray(),
            'ket' => $this->db->table('users')->select('nama_user')->where('deleted_at IS NULL')->orderBy('id_user')->get()->getResultArray(),
            'max_date' => $max_date,
            'min_date' => $this->SpModel->getFirstDate(1)->getRowArray()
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
            'inf_byr' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Info Pembayaran Harus Diisi'
                ]
            ],
            'user' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Vendor Harus Diisi'
                ]
            ],
            'gl_account' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'GL Account Harus Diisi'
                ]
            ],
            'sa' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'SA Harus Diisi'
                ]
            ],
            'cost_ctr' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Cost Center Harus Diisi'
                ]
            ],
            'pic' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'PIC Harus Diisi'
                ]
            ],
            'jumlah' => [
                'rules' => 'required|alpha_numeric_punct',
                'errors' => [
                    'required' => 'Jumlah Harus Diisi',
                    'alpha_numeric_punct' => 'Jumlah Hanya Berisi Angka'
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
            return redirect()->to('/sp_smit/createbd')->withInput();
        }
        // get id by hidden input
        $id_surat = $this->request->getPost('id_surat');
        $id_jns_surat = $this->request->getPost('id_jns_srt');
        $dari = $this->request->getPost('dari');
        // ambil tanggal
        $tanggal = $this->request->getPost('tanggal');
        $tahun = substr($tanggal, 0, 4);
        // cari tanggal atas
        $query = "SELECT Tanggal FROM `sp3` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                    dari = {$this->db->escape($dari)} 
                    ORDER BY Tanggal DESC, created_at DESC LIMIT 1";
        $max_tanggal = $this->db->query($query)->getRowArray();
        // generate kode sp3
        $query = "SELECT no_sp3 as kode,created_at FROM `sp3` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                    dari = {$this->db->escape($dari)} AND
                    Tanggal <= {$this->db->escape($tanggal)}
                    ORDER BY Tanggal DESC, created_at DESC LIMIT 1";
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
            $query = "SELECT no_sp3 as kode,created_at,id FROM `sp3` WHERE SUBSTRING(Tanggal,1,4) = 
                    {$this->db->escape($tahun)} AND
                    id_surat = {$this->db->escape($id_surat)} AND 
                    id_jns_srt = {$this->db->escape($id_jns_surat)} AND 
                    dari = {$this->db->escape($dari)} AND
                    Tanggal > {$this->db->escape($tanggal)} AND
                    SUBSTRING_INDEX(no_sp3,'/', 1) LIKE '%" . $this->db->escapeLikeString($kode) . "%' ESCAPE '!'" .
                "ORDER BY Tanggal ASC,created_at ASC";
            $data_atas = $this->db->query($query)->getResultArray();
            $data_up = $data_atas;
            if (!empty($data_atas)) {
                foreach ($data_atas as $key => $data_upd) {
                    $random_pk = str_shuffle($data_upd['kode']);
                    $dataUpd = [
                        'no_sp3' => $random_pk,
                    ];
                    $this->db->table('sp3')
                        ->where('id_surat', $id_surat)
                        ->where('id_jns_srt', $id_jns_surat)
                        ->where('dari', $dari)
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
                        'no_sp3' => $no_ba,
                        'created_at' => $timeUpd,
                    ];
                    $this->SpModel
                        ->where('id_surat', $id_surat)
                        ->where('id_jns_srt', $id_jns_surat)
                        ->where('dari', $dari)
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
            $search = $this->SpModel->find($no_ba);
            if (!empty($search)) {
                return redirect()->to(site_url('sp_smit'))->with('error', 'Nomor Surat Terduplikasi');
            }
            if ($this->request->getPost('currency_jumlah') == 1) {
                $currency = 'IDR';
            } elseif ($this->request->getPost('currency_jumlah') == 2) {
                $currency = 'USD';
            }
            // ambil dokumen
            $filepdf = $this->request->getFile('dokumen');
            // kondisi tanggal diberikan hardcopy
            if (empty($this->request->getPost('hc_give'))) {
                $hc_give = null;
            } else {
                $hc_give = $this->request->getPost('hc_give');
            }
            // jika tidak terisi
            if ($filepdf->getError() == 4) {
                $this->db->table('sp3')->insert([
                    'no_sp3' => $no_ba,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_surat,
                    'dari' => $dari,
                    'ditujukan' => $this->request->getPost('ditujukan'),
                    'dari_nama' => $this->request->getPost('daritext'),
                    'ditujukan_nama' => $this->request->getPost('ditujukantext'),
                    'tanggal' => $tanggal,
                    'gl_account' => $this->request->getPost('gl_account'),
                    'po' => $this->request->getPost('po'),
                    'sa' => $this->request->getPost('sa'),
                    'cost_ctr' => $this->request->getPost('cost_ctr'),
                    'no_kontrak' => $this->request->getPost('no_kontrak'),
                    'inf_byr' => $this->request->getPost('inf_byr'),
                    'user_sp3' => $this->request->getPost('user'),
                    'tot_sp3' => str_replace('.', '', $this->request->getPost('jumlah')),
                    'lampiran' => $this->request->getPost('lampiran'),
                    'hc_give' => $hc_give,
                    'keterangan' => $this->request->getPost('keterangan'),
                    'pic' => $this->request->getPost('pic'),
                    'created_at' => $created_at,
                    'currency' => $currency,
                ]);
                session()->setFlashdata('message', "Surat Perintah Kerja Berhasil Tersimpan, No Surat Anda adalah {$no_ba}");
                return redirect()->to(site_url('sp_smit'))->with('pesan', 'Data berhasil ditambahkan');
            } else {
                // ganti nama pdf
                $namapdf = $filepdf->getRandomName();
                // save ke database
                $this->db->table('sp3')->insert([
                    'no_sp3' => $no_ba,
                    'id_surat' => $id_surat,
                    'id_jns_srt' => $id_jns_surat,
                    'dari' => $dari,
                    'ditujukan' => $this->request->getPost('ditujukan'),
                    'dari_nama' => $this->request->getPost('daritext'),
                    'ditujukan_nama' => $this->request->getPost('ditujukantext'),
                    'tanggal' => $tanggal,
                    'gl_account' => $this->request->getPost('gl_account'),
                    'po' => $this->request->getPost('po'),
                    'sa' => $this->request->getPost('sa'),
                    'cost_ctr' => $this->request->getPost('cost_ctr'),
                    'no_kontrak' => $this->request->getPost('no_kontrak'),
                    'inf_byr' => $this->request->getPost('inf_byr'),
                    'user_sp3' => $this->request->getPost('user'),
                    'tot_sp3' => str_replace('.', '', $this->request->getPost('jumlah')),
                    'lampiran' => $this->request->getPost('lampiran'),
                    'hc_give' => $hc_give,
                    'keterangan' => $this->request->getPost('keterangan'),
                    'pic' => $this->request->getPost('pic'),
                    'dokumen' => $namapdf,
                    'created_at' => $created_at,
                    'currency' => $currency,
                ]);
                // pindah & ganti nama file pdf
                $filepdf->move('doc/smit/sp3', $namapdf);

                session()->setFlashdata('message', "Surat Perintah Kerja Berhasil Tersimpan, No Surat Anda adalah {$no_ba}");
                return redirect()->to(site_url('sp_smit'))->with('pesan', 'Data berhasil ditambahkan');
            }
        } else {
            return redirect()->to(site_url('sp_smit'))->with('error', "Nomor Surat BackDate gagal dibuat");
        }
    }
}
