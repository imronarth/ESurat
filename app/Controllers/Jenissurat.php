<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JenisModel;
use Hermawan\DataTables\DataTable;
use CodeIgniter\I18n\Time;

class Jenissurat extends BaseController
{
    protected $JenisModel;
    public function __construct()
    {
        $this->JenisModel = new JenisModel();
    }
    // view tabel
    public function index()
    {
        $data = [
            'headtitle' => 'E-Surat',
            'title' => 'Jenis Surat',
            'title_view' => 'Jenis Surat',
            'isi' => 'pengaturan/v_index_kode_jenis_surat',
            'jenis' => $this->JenisModel->findAll(),
            'url' => "/jenissurat"
        ];
        return view('layout/v_wrapper', $data);
    }
    // view history 
    public function history()
    {
        if ($this->request->isAJAX()) {
            $builder = $this->db->table('hst_jenis');
            $builder->select('hst_jenis.id_hjenis, hst_jenis.kode_jenis, jenis_surat.nama_jenis, hst_jenis.start_date, hst_jenis.end_date')
                ->join('jenis_surat', 'jenis_surat.id_jns_srt = hst_jenis.id_jns_srt', 'left');
            $query = $builder->get()->getResultArray();
            $data = [
                'riwayat' => $query,
                'jenis' => $this->db->table("jenis_surat")->select('nama_jenis')->get()->getResultArray()
            ];
            $msg = [
                'data' => view('pengaturan/modalHistoryJenis', $data)
            ];
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
    public function edit()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id_jenis');
            $row = $this->JenisModel->find($id);
            $data = [
                'id_jenis' => $id,
                'nama_jenis' => $row['nama_jenis'],
                'kode_jenis' => $row['kode_jenis'],
            ];
            $msg = [
                'sukses' => view('pengaturan/modalEditJenis', $data),
            ];

            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }

    public function save()
    {
        if ($this->request->isAJAX()) {
            $validation = \Config\Services::validation();
            $valid = $this->validate([
                'nama_jenis' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nama Surat harus diisi',
                    ]
                ],
                'kode_jenis' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Kode Jenis harus diisi',
                    ]
                ],
            ]);
            if (!$valid) {
                $msg = [
                    "error" => [
                        "nama_jenis" => $validation->getError('nama_jenis'),
                        "kode_jenis" => $validation->getError('kode_jenis'),
                    ]
                ];
            } else {
                $id_jns_srt = [$this->request->getPost('id_jns_srt')];
                $data = [
                    'nama_jenis' => $this->request->getPost('nama_jenis'),
                    'kode_jenis' => $this->request->getPost('kode_jenis'),
                ];

                $this->JenisModel->update($id_jns_srt, $data);
                $msg = [
                    'sukses' => "Data Jenis Surat Berhasil Diubah"
                ];
            }
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }

    public function ajaxDataHistory()
    {
        $builder = $this->db->table('hst_jenis')->select('id_hjenis, jenis_surat.nama_jenis as nama, hst_jenis.kode_jenis as kode,
        start_date, end_date')
            ->join('jenis_surat', 'hst_jenis.id_jns_srt = jenis_surat.id_jns_srt', 'left');

        // dd($builder->get()->getResultArray());

        return DataTable::of($builder)
            ->edit('start_date', function ($row) {
                $time = Time::parse($row->start_date);
                $tanggal = $time->toLocalizedString('dd MMMM yyyy');
                return $tanggal;
            })
            ->filter(function ($builder, $request) {
                if ($request->nama_jenis)
                    $builder->like('nama_jenis', $request->nama_jenis);
            })
            ->edit('end_date', function ($row) {
                if (!empty($row->end_date)) {
                    $time = Time::parse($row->end_date);
                    $tanggal = $time->toLocalizedString('dd MMMM yyyy');
                    return $tanggal;
                }
            })
            ->toJson(true);
    }
}
