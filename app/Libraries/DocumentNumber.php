<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;

final class DocumentNumber
{
    private $db;
    private $division;

    public function __construct(BaseConnection $db, int $division)
    {
        $this->db = $db;
        $this->division = $division;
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
        return $this->db->table('berita_acara')
            ->where(['pihakpertama' => $this->division, 'id_surat' => 1, 'id_jns_srt' => 1])
            ->where('tanggal >=', "$year-01-01")->where('tanggal <=', "$year-12-31");
    }

    private function queueGuard(): void
    {
        $count = $this->db->table('berita_acara')->where('pihakpertama', $this->division)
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
        $number = self::after($previous['No_Surat']);
        $later = $this->year($date)->where('tanggal >', $date)
            ->orderBy('tanggal ASC, created_at ASC')->get()->getResultArray();
        $updates = [];
        foreach ($later as $row) {
            if ($row['No_Surat'] !== $number) {
                continue;
            }
            $updates[$row['id']] = [
                'No_Surat' => self::after($number),
                'created_at' => $this->plusSecond($row['created_at']),
            ];
            $number = $updates[$row['id']]['No_Surat'];
        }
        foreach ($updates as $id => $update) {
            $this->replace($id, ['No_Surat' => '~TMP-' . $id]);
        }
        foreach ($updates as $id => $update) {
            $this->replace($id, $update);
        }
        return [self::after($previous['No_Surat']), $this->plusSecond($previous['created_at'])];
    }

    private function replace(int $id, array $update): void
    {
        if (!$this->db->table('berita_acara')->where('id', $id)->update($update)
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
            $code = $this->db->table('surat')->getWhere(['id_surat' => 1])->getRow()->kode_surat;
            $kind = $this->db->table('jenis_surat')->getWhere(['id_jns_srt' => 1])->getRow()->kode_jenis;
            if (!$backdate) {
                $this->queueGuard();
            }
            $numbers = [];
            $created = date('Y-m-d H:i:s');
            foreach ($rows as $row) {
                $date = $row['tanggal'];
                $last = $this->year($date)->select('No_Surat, tanggal AS tanggal')
                    ->orderBy('tanggal DESC, created_at DESC')->get()->getRowArray();
                if ($backdate) {
                    [$number, $created] = $this->backdate($date, $last ?? []);
                } else {
                    $number = self::next($last['No_Surat'] ?? null, $code, $org['kode_bagan'], substr($date, 0, 4), $kind);
                }
                if ($this->db->table('berita_acara')->where('No_Surat', $number)->countAllResults()) {
                    throw new \DomainException('Nomor Surat Terduplikasi');
                }
                $record = [
                    'No_Surat' => $number, 'id_surat' => 1, 'id_jns_srt' => 1,
                    'pihakpertama' => $this->division, 'pihak_nama' => $org['nama_bagan'],
                    'created_at' => $created,
                ] + $row;
                if (!$this->db->table('berita_acara')->insert($record)) {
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
