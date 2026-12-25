<?php

namespace App\Models;

use CodeIgniter\Model;

class SpModel extends Model
{
    protected $table                = 'sp3';
    protected $primaryKey           = 'no_sp3';
    protected $allowedFields        = [
        'no_sp3', 'ditujukan_nama', 'dari_nama', 'id_surat', 'dari',
        'id_jns_srt', 'tanggal', 'gl_account', 'po', 'sa', 'cost_ctr',
        'ditujukan', 'inf_byr', 'user_sp3', 'tot_sp3', 'lampiran', 'hc_give',
        'keterangan', 'dokumen', 'no_kontrak', 'created_at', 'id', 'pic', 'currency'
    ];
    // Dates
    protected $useTimestamps        = true;
    protected $updatedField  = '';
    protected $deletedField  = '';


    public function getYear($sp3)
    {
        return $this->db->table($this->table)->select('Year(Tanggal) as year')->where('dari', $sp3)->groupBy('YEAR(Tanggal)')->orderBy('YEAR(Tanggal)', 'desc')->get();
    }
    public function getdataExcelTanggal($kbo, $tgl1, $tgl2)
    {
        return $this->db->table($this->table)->select('no_sp3, tanggal, gl_account, po, sa, cost_ctr, no_kontrak, 
        ditujukan_nama as ditujukan, dari_nama as dari, inf_byr, user_sp3, tot_sp3, lampiran, hc_give, keterangan, 
        dokumen, created_at, pic, currency')
            ->where('dari', $kbo)->where('tanggal >=', $tgl1)->where('tanggal <=', $tgl2)->orderBy('tanggal ASC, created_at ASC')->get();
    }
    public function getLastDate($kbo)
    {
        return $this->db->table($this->table)->select('Tanggal')->where('dari', $kbo)->orderBy('Tanggal', 'desc')->limit(1)->get();
    }
    public function getFirstDate($kbo)
    {
        return $this->db->table($this->table)->select('Tanggal')->where('dari', $kbo)->orderBy('Tanggal', 'asc')->limit(1)->get();
    }
    public function getCreatedAt($kbo)
    {
        return $this->db->table($this->table)->where('created_at', date('Y-m-d H:i:s'))->where('dari', $kbo)->get();
    }
    public function getCreatedAtRows($kbo)
    {
        return $this->db->table($this->table)->where('created_at', date('Y-m-d H:i:s'))->where('dari', $kbo)->countAllResults();
    }
}
