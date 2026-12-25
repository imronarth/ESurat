<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SuratModel;
use Hermawan\DataTables\DataTable;
use CodeIgniter\I18n\Time;

class Kodesurat extends BaseController
{
    protected $SuratModel;
    public function __construct()
    {
        $this->SuratModel = new SuratModel();
    }
    // index surat
    public function index()
    {
        $data = [
            'headtitle' => 'E-Surat',
            'title' => 'Kode Surat',
            'title_view' => 'Kode Surat',
            'isi' => 'pengaturan/v_index_kode_surat',
            'kodesurat' => $this->SuratModel->findAll(),
            'url' => "/kodesurat"
        ];
        return view('layout/v_wrapper', $data);
    }
    // view history 
    public function history()
    {
        if ($this->request->isAJAX()) {
            $data = [
                'surat' => $this->db->table("surat")->select('nama_surat')->get()->getResultArray()
            ];
            $msg = [
                'data' => view('pengaturan/modalHistorySurat', $data)
            ];
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
    public function edit()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id_surat');
            $row = $this->SuratModel->find($id);
            $data = [
                'id_surat' => $id,
                'nama_surat' => $row['nama_surat'],
                'kode_surat' => $row['kode_surat'],
            ];
            $msg = [
                'sukses' => view('pengaturan/modalEditSurat', $data),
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
                'nama_surat' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nama Surat harus diisi',
                    ]
                ],
                'kode_surat' => [
                    'rules' => 'customAlpha|permit_empty',
                    'errors' => [
                        'customAlpha' =>'Kode tidak boleh berisi angka',
                    ]
                ],
            ]);
            if (!$valid) {
                $msg = [
                    "error" => [
                        "nama_surat" => $validation->getError('nama_surat'),
                        "kode_surat" => $validation->getError('kode_surat'),
                    ]
                ];
            } else {
                $id_surat = [$this->request->getPost('id_surat')];
                $data = [
                    'nama_surat' => $this->request->getPost('nama_surat'),
                    'kode_surat' => $this->request->getPost('kode_surat'),
                ];

                $this->SuratModel->update($id_surat, $data);
                $msg = [
                    'sukses' => "Data Surat Berhasil Diubah"
                ];
            }
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }

    public function ajaxDataHistory()
    {
        $builder = $this->db->table('hst_surat')->select('id_hsurat, surat.nama_surat as nama, hst_surat.kode_surat as kode,
        start_date, end_date')
            ->join('surat', 'hst_surat.id_surat = surat.id_surat', 'left');

        // dd($builder->get()->getResultArray());

        return DataTable::of($builder)
            ->edit('start_date', function ($row) {
                $time = Time::parse($row->start_date);
                $tanggal = $time->toLocalizedString('dd MMMM yyyy');
                return $tanggal;
            })
            ->filter(function ($builder, $request) {
                if ($request->nama_surat)
                    $builder->like('nama_surat', $request->nama_surat);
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
