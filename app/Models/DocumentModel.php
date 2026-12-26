<?php

namespace App\Models;

use Config\Documents;
use CodeIgniter\Model;

final class DocumentModel extends Model
{
    private const STANDARD_FIELDS = 'No_Surat, tanggal AS tanggal, pihak_nama AS PihakPertama,
            pihakkedua AS PihakKedua, perihal AS Perihal, lampiran AS Lampiran, keterangan AS Keterangan,
            created_at, dokumen, pic';

    protected $table = 'berita_acara';
    protected $primaryKey = 'No_Surat';

    private $column;
    private $type;

    public function forType(string $type): self
    {
        $this->type = $type;
        $this->primaryKey = $type === 'sp' ? 'no_sp3' : 'No_Surat';
        [, $this->table, $this->column] = Documents::TYPES[$type];
        return $this;
    }

    public function division(int $id)
    {
        return $this->db->table($this->table)->where($this->column, $id);
    }

    public function listing(int $id)
    {
        if ($this->type === 'sp') {
            return $this->division($id)->select('no_sp3, tanggal, inf_byr, user_sp3, tot_sp3, sa,
                dari_nama AS dari, ditujukan_nama AS ditujukan, lampiran, hc_give, keterangan, pic, currency, dokumen, created_at');
        }
        $parties = [
            'nr' => 'setuju_nama, ditujukan AS Ditujukan',
            'spk' => 'Menyetujui, Ditujukan',
        ][$this->type] ?? 'pihak_nama, pihakkedua AS PihakKedua';
        return $this->division($id)->select('No_Surat, tanggal AS Tanggal, ' . $parties .
            ', perihal AS Perihal, pic, dokumen, created_at, keterangan AS keterangan');
    }

    public function record(int $id, string $number): array
    {
        $row = $this->division($id)->where($this->primaryKey, $number)->get()->getRowArray();
        if (!$row) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Surat tidak ditemukan.');
        }
        return array_change_key_case($row, CASE_LOWER);
    }

    public function limitDate(int $id, string $order): ?array
    {
        return $this->division($id)->select('tanggal AS Tanggal')->orderBy('tanggal', $order)
            ->get(1)->getRowArray();
    }

    public function export(int $id, ?string $from, ?string $to): array
    {
        $query = $this->division($id)->select($this->exportFields($this->type));
        if ($from !== null) {
            $query->where('tanggal >=', $from)->where('tanggal <=', $to);
        }
        return $query->orderBy('tanggal ASC, created_at ASC')->get()->getResultArray();
    }

    public function backupRows(string $type, string $division): array
    {
        [, $table, $column] = \Config\Documents::TYPES[$type];
        return $this->db->table($table)->select($this->exportFields($type))->where($column, Documents::IDS[$division])
            ->orderBy('tanggal ASC, created_at ASC')->get()->getResultArray();
    }

    private function exportFields(string $type): string
    {
        switch ($type) {
            case 'nr':
                $fields = 'No_Surat, tanggal AS tanggal, setuju_nama AS Menyetujui, ditujukan AS Ditujukan,
                    perihal AS Perihal, keterangan AS Keterangan, lampiran AS Lampiran, created_at, dokumen, pic';
                break;
            case 'sp':
                $fields = 'no_sp3, tanggal, gl_account, po, sa, cost_ctr, no_kontrak, ditujukan_nama AS ditujukan,
                    dari_nama AS dari, inf_byr, user_sp3, tot_sp3, lampiran, hc_give, keterangan, dokumen, created_at, pic, currency';
                break;
            case 'spk':
                $fields = 'No_Surat, Tanggal, Menyetujui, Ditujukan, Perihal, Nominal, Keterangan,
                    Lampiran, created_at, dokumen, pic, currency';
                break;
            default:
                $fields = self::STANDARD_FIELDS;
        }
        return $fields;
    }
}
