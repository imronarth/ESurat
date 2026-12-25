<?php

namespace App\Models;

use CodeIgniter\Model;

final class DocumentModel extends Model
{
    private const STANDARD_FIELDS = 'No_Surat, tanggal AS tanggal, pihak_nama AS PihakPertama,
            pihakkedua AS PihakKedua, perihal AS Perihal, lampiran AS Lampiran, keterangan AS Keterangan,
            created_at, dokumen, pic';

    protected $table = 'berita_acara';
    protected $primaryKey = 'No_Surat';

    public function division(int $id)
    {
        return $this->db->table($this->table)->where('pihakpertama', $id);
    }

    public function record(int $id, string $number): array
    {
        // Explicit aliases keep the original view keys on reconstructed schemas.
        $row = $this->division($id)->where('No_Surat', $number)
            ->select('id, No_Surat, tanggal AS Tanggal, pihak_nama, pihakkedua AS PihakKedua,
                perihal AS Perihal, pic, lampiran AS Lampiran, keterangan AS Keterangan, dokumen, created_at')
            ->get()->getRowArray();
        if (!$row) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Berita acara tidak ditemukan.');
        }
        return $row;
    }

    public function limitDate(int $id, string $order): ?array
    {
        return $this->division($id)->select('tanggal AS Tanggal')->orderBy('tanggal', $order)
            ->get(1)->getRowArray();
    }

    public function export(int $id, ?string $from, ?string $to): array
    {
        $query = $this->division($id)->select(self::STANDARD_FIELDS);
        if ($from !== null) {
            $query->where('tanggal >=', $from)->where('tanggal <=', $to);
        }
        return $query->orderBy('tanggal ASC, created_at ASC')->get()->getResultArray();
    }

    public function backupRows(string $type, string $division): array
    {
        [, $table, $column] = \Config\Documents::TYPES[$type];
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
        return $this->db->table($table)->select($fields)->where($column, \Config\Documents::IDS[$division])
            ->orderBy('tanggal ASC, created_at ASC')->get()->getResultArray();
    }
}
