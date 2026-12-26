<?php

namespace App\Libraries;

use Config\Documents;
use CodeIgniter\Database\BaseConnection;

final class DocumentNumber
{
    private $db;
    private $division;
    private $table;
    private $column;
    private $name;
    private $documentId;
    private $kindId = 1;
    private $key = 'No_Surat';

    public function __construct(BaseConnection $db, int $division, string $type = 'ba')
    {
        $this->db = $db;
        $this->division = $division;
        [, $this->table, $this->column] = Documents::TYPES[$type];
        $this->documentId = Documents::WORKFLOWS[$type][0];
        if ($type === 'sp') {
            $this->key = 'no_sp3';
            $this->kindId = 2;
            $this->name = 'dari_nama';
            return;
        }
        $this->name = ['nr' => 'setuju_nama', 'spk' => 'Menyetujui'][$type] ?? 'pihak_nama';
    }

    public static function next(?string $last, string $code, string $division, string $year, string $kind): string
    {
        $prefix = $code === '' ? '' : $code . '-';
        $end = "/$division/$year-$kind";
        $pattern = '~^' . preg_quote($prefix, '~') . '(\d+)[A-Z]*' . preg_quote($end, '~') . '$~';
        $number = preg_match($pattern, $last ?? '', $parts) ? (int) $parts[1] + 1 : 1;
        return $prefix . sprintf('%03d', $number) . $end;
    }

    public static function after(string $number): string
    {
        if (!preg_match('~^((?:[^/]+-)?\d+)([A-Z]*)(/[^/]+/[^/]+)$~', $number, $parts)) {
            throw new \DomainException('Format nomor surat tidak valid');
        }
        $suffix = $parts[2];
        $suffix = $suffix === '' ? 'A' : ++$suffix;
        return $parts[1] . $suffix . $parts[3];
    }

    private function year(string $date)
    {
        $year = substr($date, 0, 4);
        return $this->db->table($this->table)
            ->where([$this->column => $this->division, 'id_surat' => $this->documentId, 'id_jns_srt' => $this->kindId])
            ->where('tanggal >=', "$year-01-01")->where('tanggal <=', "$year-12-31");
    }

    private function queueGuard(): void
    {
        $count = $this->db->table($this->table)->where($this->column, $this->division)
            ->where('created_at', date('Y-m-d H:i:s'))->countAllResults();
        if ($count > 0) {
            throw new \DomainException($count === 1 ? 'Database Mengalami Antrian. Mohon Tunggu Beberapa Menit!'
                : 'Auto Number Bentrok. Mohon periksa kolom created at.');
        }
    }

    private function backdate(string $date, array $last): array
    {
        $previous = $this->year($date)->where('tanggal <=', $date)
            ->orderBy('tanggal DESC, created_at DESC')->get()->getRowArray();
        if (!$previous || $date >= $last['tanggal']) {
            throw new \DomainException('Nomor Surat BackDate gagal dibuat');
        }
        $number = self::after($previous[$this->key]);
        $later = $this->year($date)->where('tanggal >', $date)
            ->orderBy('tanggal ASC, created_at ASC')->get()->getResultArray();
        $updates = [];
        foreach ($later as $row) {
            if ($row[$this->key] !== $number) {
                continue;
            }
            $updates[$row['id']] = [
                $this->key => self::after($number),
                'created_at' => $this->plusSecond($row['created_at']),
            ];
            $number = $updates[$row['id']][$this->key];
        }
        foreach ($updates as $id => $update) {
            $this->replace($id, [$this->key => '~TMP-' . $id]);
        }
        foreach ($updates as $id => $update) {
            $this->replace($id, $update);
        }
        return [self::after($previous[$this->key]), $this->plusSecond($previous['created_at'])];
    }

    private function replace(int $id, array $update): void
    {
        if (!$this->db->table($this->table)->where('id', $id)->update($update)
            || $this->db->affectedRows() !== 1) {
            throw new \RuntimeException('Penomoran ulang gagal');
        }
    }

    private function plusSecond(string $time): string
    {
        return (new \DateTimeImmutable($time))->modify('+1 second')->format('Y-m-d H:i:s');
    }

    public function store(array $rows, bool $backdate = false): array
    {
        if (!$this->db->transBegin()) {
            throw new \RuntimeException('Transaksi gagal');
        }
        try {
            // Serialise allocation for this division until the insert commits.
            $lock = $this->db->DBDriver === 'MySQLi' ? ' FOR UPDATE' : '';
            $org = $this->db->query('SELECT * FROM bagan_org WHERE id_bo = ?' . $lock, [$this->division])->getRowArray();
            $parties = [];
            if ($this->key === 'no_sp3') {
                $recipient = $this->db->table('bagan_org')->getWhere(['id_bo' => 4])->getRowArray();
                if (!$org || !$recipient) {
                    throw new \DomainException('Bagan organisasi pengirim atau penerima SP3 belum tersedia');
                }
                $parties = ['ditujukan' => 4, 'ditujukan_nama' => $recipient['nama_bagan']];
            }
            $code = $this->db->table('surat')->getWhere(['id_surat' => $this->documentId])->getRow()->kode_surat;
            $kind = $this->db->table('jenis_surat')->getWhere(['id_jns_srt' => $this->kindId])->getRow()->kode_jenis;
            if (!$backdate) {
                $this->queueGuard();
                // Recheck the form and import minimum after acquiring the division lock.
                $minimum = $this->db->table($this->table)->where($this->column, $this->division)
                    ->selectMax('tanggal', 'latest')->get()->getRow()->latest;
            }
            $numbers = [];
            $created = date('Y-m-d H:i:s');
            foreach ($rows as $row) {
                $date = $row['tanggal'];
                $last = $this->year($date)->select($this->key . ', tanggal AS tanggal')
                    ->orderBy('tanggal DESC, created_at DESC')->get()->getRowArray();
                if ($backdate) {
                    [$number, $created] = $this->backdate($date, $last ?? []);
                } else {
                    if ($minimum && $date < $minimum) {
                        throw new \DomainException('Terdapat Tanggal Yang Backdate');
                    }
                    $minimum = $date;
                    $number = self::next($last[$this->key] ?? null, $code, $org['kode_bagan'], substr($date, 0, 4), $kind);
                }
                if ($this->db->table($this->table)->where($this->key, $number)->countAllResults()) {
                    throw new \DomainException('Nomor Surat Terduplikasi');
                }
                $record = [
                    $this->key => $number, 'id_surat' => $this->documentId, 'id_jns_srt' => $this->kindId,
                    $this->column => $this->division, $this->name => $org['nama_bagan'],
                    'created_at' => $created,
                ] + $parties + $row;
                if (!$this->db->table($this->table)->insert($record)) {
                    throw new \RuntimeException('Penyimpanan gagal');
                }
                $numbers[] = $number;
                $created = $this->plusSecond($created);
            }
            if (!$this->db->transStatus() || !$this->db->transCommit()) {
                throw new \RuntimeException('Transaksi gagal');
            }
            return $numbers;
        } catch (\Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }
}
