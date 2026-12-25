<?php

namespace App\Models;

use CodeIgniter\Model;

class SpkModel extends Model
{
    // tabel info
    protected $table      = 'spk';
    protected $primaryKey = 'No_Surat';
    protected $allowedFields = [
        'No_Surat', 'id_jns_srt', 'id_surat', 'Tanggal', 'id_menyetujui', 'Menyetujui', 'pic',
        'Ditujukan', 'Perihal', 'Nominal', 'Lampiran', "Keterangan", 'dokumen', 'id', 'created_at',
        'currency'
    ];
    // timestamp
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $deletedField  = '';

    public function getYear($kode)
    {
        return $this->db->table($this->table)->select('Year(Tanggal) as year')->where('id_menyetujui', $kode)->groupBy('YEAR(Tanggal)')->orderBy('YEAR(Tanggal)', 'desc')->get();
    }
    public function getdataExcel($kbo)
    {
        return $this->db->table($this->table)->select('No_Surat, Tanggal, Menyetujui, Ditujukan, Perihal, Nominal, Keterangan, Lampiran, created_at, dokumen, pic, currency')
            ->where('id_menyetujui', $kbo)->orderBy('tanggal ASC, created_at ASC')->get();
    }
    public function getdataExcelTanggal($kbo, $tgl1, $tgl2)
    {
        return $this->db->table($this->table)->select('No_Surat, Tanggal, Menyetujui, Ditujukan, Perihal, Nominal, Keterangan, Lampiran, created_at, dokumen, pic, currency')
            ->where('id_menyetujui', $kbo)->where('Tanggal >=', $tgl1)->where('Tanggal <=', $tgl2)->orderBy('tanggal ASC, created_at ASC')->get();
    }
    public function getLastDate($kbo)
    {
        return $this->db->table($this->table)->select('Tanggal')->where('id_menyetujui', $kbo)->orderBy('Tanggal', 'desc')->limit(1)->get();
    }
    public function getFirstDate($kbo)
    {
        return $this->db->table($this->table)->select('Tanggal')->where('id_menyetujui', $kbo)->orderBy('Tanggal', 'asc')->limit(1)->get();
    }
    public function getCreatedAt($kbo)
    {
        return $this->db->table($this->table)->where('created_at', date('Y-m-d H:i:s'))->where('id_menyetujui', $kbo)->get();
    }
    public function getCreatedAtRows($kbo)
    {
        return $this->db->table($this->table)->where('created_at', date('Y-m-d H:i:s'))->where('id_menyetujui', $kbo)->countAllResults();
    }
}
