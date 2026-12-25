<?php

namespace App\Models;

use CodeIgniter\Model;

class BeritaAcaraModel extends Model
{
    // tabel info
    protected $table      = 'berita_acara';
    protected $primaryKey = 'No_Surat';
    protected $allowedFields = [
        'No_surat', 'pihak_nama', 'tanggal', 'pihakpertama', 'pihakkedua', 'perihal', 'keterangan',
        'lampiran', "id_surat", 'id_jns_srt', 'dokumen', 'created_at', 'id', 'pic'
    ];
    // timestamp
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $deletedField  = '';

    // year untuk index view(dataTables)
    public function getYear($kode)
    {
        return $this->db->table($this->table)->select('Year(Tanggal) as year')->where('pihakpertama', $kode)->groupBy('YEAR(Tanggal)')->orderBy('YEAR(Tanggal)', 'desc')->get();
    }
    // untuk Auto Number
    public function getAutoNum($tahun, $kode)
    {
        // query cari nilai max
        $query = "SELECT MAX(LEFT({$this->primaryKey},3)) as kd_num 
                    FROM {$this->table} WHERE SUBSTRING(Tanggal,1,4) = '{$tahun}' 
                    AND SUBSTRING({$this->primaryKey},5,8) = '{$kode}' LIMIT 1";
        return $this->db->query($query);
    }
    // untuk detail
    public function getData($url)
    {
        return $this->db->table($this->table)->select('*')->where($this->primaryKey, $url)->get();
    }
    // get excel data
    public function getDataExcel($kbo)
    {
        return $this->db->table($this->table)->select('No_Surat, tanggal, pihak_nama as PihakPertama, PihakKedua, Perihal, Lampiran, Keterangan, created_at, dokumen, pic')
            ->where('pihakpertama', $kbo)->orderBy('Tanggal ASC, created_at ASC')->get();
    }
    public function getDataExcelTanggal($kbo, $tgl1, $tgl2)
    {
        return $this->db->table($this->table)->select('No_Surat, tanggal, pihak_nama as PihakPertama, PihakKedua, Perihal, Lampiran, Keterangan, created_at, dokumen, pic')
            ->where('pihakpertama', $kbo)->where('Tanggal >=', $tgl1)->where('Tanggal <=', $tgl2)->orderBy('Tanggal ASC, created_at ASC')->get();
    }
    public function getLastDate($kbo)
    {
        return $this->db->table($this->table)->select('Tanggal')->where('pihakpertama', $kbo)->orderBy('Tanggal', 'desc')->limit(1)->get();
    }
    public function getFirstDate($kbo)
    {
        return $this->db->table($this->table)->select('Tanggal')->where('pihakpertama', $kbo)->orderBy('Tanggal', 'asc')->limit(1)->get();
    }
    public function getCreatedAt($kbo)
    {
        return $this->db->table($this->table)->where('created_at', date('Y-m-d H:i:s'))->where('pihakpertama', $kbo)->get();
    }
    public function getCreatedAtRows($kbo)
    {
        return $this->db->table($this->table)->where('created_at', date('Y-m-d H:i:s'))->where('pihakpertama', $kbo)->countAllResults();
    }
}
