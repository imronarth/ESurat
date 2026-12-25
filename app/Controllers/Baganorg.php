<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KBOModel;
use Hermawan\DataTables\DataTable;
use CodeIgniter\I18n\Time;

class Baganorg extends BaseController
{
    protected $KBOmodel;
    public function __construct()
    {
        $this->KBOmodel = new KBOModel();
    }
    public function index()
    {
        $data = [
            'headtitle' => 'E-Surat',
            'title' => 'Kode Bagian Organisasi',
            'title_view' => 'Kode Bagan Organisasi',
            'isi' => 'pengaturan/v_index_kbo',
            'kbo' => $this->KBOmodel->findAll(),
            'url' => "/baganorg"
        ];
        return view('layout/v_wrapper', $data);
    }
    // view history
    public function history()
    {
        if ($this->request->isAJAX()) {
            $builder = $this->db->table('hst_kbo');
            $builder->select('hst_kbo.id_hkbo, hst_kbo.kode_bagan, bagan_org.nama_bagan, 
                        hst_kbo.start_date, hst_kbo.end_date')
                ->join('bagan_org', 'bagan_org.id_bo = hst_kbo.id_bo', 'left');
            $query = $builder->get()->getResultArray();
            $data = [
                'riwayat' => $query,
                'kbo' => $this->db->table("bagan_org")->select('nama_bagan')->get()->getResultArray()
            ];
            $msg = [
                'data' => view('pengaturan/modalHistoryKBO', $data)
            ];
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
    public function ajaxDataHistory()
    {
        $builder = $this->db->table('hst_kbo')->select('id_hkbo, bagan_org.nama_bagan as nama, hst_kbo.kode_bagan as kode, start_date, end_date')
            ->join('bagan_org', 'hst_kbo.id_bo = bagan_org.id_bo', 'left');

        // dd($builder->get()->getResultArray());

        return DataTable::of($builder)
            ->edit('start_date', function ($row) {
                $time = Time::parse($row->start_date);
                $tanggal = $time->toLocalizedString('dd MMMM yyyy');
                return $tanggal;
            })
            ->filter(function ($builder, $request) {
                if ($request->nama_bagan)
                    $builder->like('nama_bagan', $request->nama_bagan);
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

    public function edit()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id_bo');
            $row = $this->db->table("bagan_org")->where('id_bo', $id)->get()->getRowArray();;
            $data = [
                'id_bo' => $id,
                'nama_bagan' => $row['nama_bagan'],
                'kode_bagan' => $row['kode_bagan'],
            ];
            $msg = [
                'sukses' => view('pengaturan/modalEditKBO', $data),
            ];

            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
    // save editan
    public function save()
    {
        if ($this->request->isAJAX()) {
            $validation = \Config\Services::validation();
            $valid = $this->validate([
                'nama_bagan' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nama Bagan harus diisi',
                    ]
                ],
            ]);
            if (!$valid) {
                $msg = [
                    "error" => [
                        "nama_bagan" => $validation->getError('nama_bagan'),
                    ]
                ];
            } else {
                $id_bagan = $this->request->getPost('id_bagan');
                // array yg mau di update
                $data = [
                    'nama_bagan' => $this->request->getPost('nama_bagan'),
                    'kode_bagan' => $this->request->getPost('kode_bagan'),
                ];

                $this->KBOmodel->update($id_bagan, $data);
                $msg = [
                    'sukses' => "Data Surat Berhasil Diubah"
                ];
            }
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
    // view history 
    public function names()
    {
        if ($this->request->isAJAX()) {
            $data = [
                'surat' => $this->db->table("bagan_org")->select('nama_bagan')->get()->getResultArray()
            ];
            $msg = [
                'data' => view('pengaturan/modalNamesKBO', $data)
            ];
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
    public function ajaxDataTables()
    {
        $builder = $this->db->table('h_names_kbo')->select('id_h, bagan_org.nama_bagan as nama, h_names_kbo.nama_kbo as nama_kbo,
        start_date, end_date')
            ->join('bagan_org', 'h_names_kbo.id_bo = bagan_org.id_bo');

        // dd($builder->get()->getResultArray());

        return DataTable::of($builder)
            ->edit('start_date', function ($row) {
                $time = Time::parse($row->start_date);
                $tanggal = $time->toLocalizedString('dd MMMM yyyy');
                return $tanggal;
            })
            ->filter(function ($builder, $request) {
                if ($request->id_surat)
                    $builder->like('nama_bagan', $request->id_surat);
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
