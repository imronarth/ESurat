<?php

namespace App\Models;

use CodeIgniter\Model;

class NotulenRapatModel extends Model
{
    // tabel info
    protected $table      = 'notulen_rapat';
    protected $primaryKey = 'No_Surat';
    protected $allowedFields = ['No_surat', 'setuju_nama', 'id_surat', 'id_jns_srt', 'tanggal', 'menyetujui', 'ditujukan', 'perihal', 'keterangan', 'lampiran', 'dokumen', 'id', 'created_at', 'pic'];
    // timestamp
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $deletedField  = '';

    // year untuk index view(dataTables)
    public function getYear($kode)
    {
        return $this->db->table($this->table)->select('Year(Tanggal) as year')->like($this->primaryKey, $kode)->groupBy('YEAR(Tanggal)')->orderBy('YEAR(Tanggal)', 'desc')->get();
    }
    // untuk Auto Number
    public function getAutoNum($tahun, $kode)
    {
        // query cari nilai max
        $query = "SELECT MAX(SUBSTRING({$this->primaryKey},7,3)) as kd_num 
                    FROM {$this->table} WHERE SUBSTRING(Tanggal,1,4) = '{$tahun}' 
                    AND SUBSTRING({$this->primaryKey},11,8) = '{$kode}' LIMIT 1";
        return $this->db->query($query);
    }
    // untuk detail
    public function getData($url)
    {
        return $this->db->table($this->table)->select('*')->where($this->primaryKey, $url)->get();
    }
    public function getJoin($kbo)
    {
        return $this->db->table('notulen_rapat')->select('Tanggal, No_Surat, a.nama_bagan as Menyetujui, Ditujukan, Perihal, Lampiran, Keterangan')
            ->join('bagan_org a', 'Menyetujui = a.id_bo', 'left')
            ->where('Menyetujui', $kbo)->orderBy("created_at", "desc")->get();
    }
    public function getLastDate($kbo)
    {
        return $this->db->table($this->table)->select('Tanggal')->where('Menyetujui', $kbo)->orderBy('Tanggal', 'desc')->limit(1)->get();
    }
    public function getFirstDate($kbo)
    {
        return $this->db->table($this->table)->select('Tanggal')->where('Menyetujui', $kbo)->orderBy('Tanggal', 'asc')->limit(1)->get();
    }
    // get excel data
    public function getdataExcel($kbo)
    {
        return $this->db->table('notulen_rapat')->select('No_Surat, tanggal, setuju_nama as Menyetujui, Ditujukan, Perihal, Keterangan, Lampiran, created_at, dokumen, pic')
            ->where('Menyetujui', $kbo)->orderBy('tanggal ASC, created_at ASC')->get();
    }
    public function getdataExcelTanggal($kbo, $tgl1, $tgl2)
    {
        return $this->db->table('notulen_rapat')->select('No_Surat, tanggal, setuju_nama as Menyetujui, Ditujukan, Perihal, Keterangan, Lampiran, created_at, dokumen, pic')
            ->where('Menyetujui', $kbo)->where('tanggal >=', $tgl1)->where('tanggal <=', $tgl2)->orderBy('tanggal ASC, created_at ASC')->get();
    }
    public function getCreatedAt($kbo)
    {
        return $this->db->table('notulen_rapat')->where('created_at', date('Y-m-d H:i:s'))->where('Menyetujui', $kbo)->get();
    }
    public function getCreatedAtRows($kbo)
    {
        return $this->db->table('notulen_rapat')->where('created_at', date('Y-m-d H:i:s'))->where('Menyetujui', $kbo)->countAllResults();
    }
}
