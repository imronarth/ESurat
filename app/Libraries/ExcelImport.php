<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Exception as SpreadsheetException;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

final class ExcelImport
{
    public function read(\CodeIgniter\HTTP\Files\UploadedFile $file, ?string $minimum, string $type = 'ba'): array
    {
        $reader = strtolower($file->getClientExtension()) === 'xls' ? new Xls() : new Xlsx();
        try {
            $book = $reader->load($file->getTempName());
            $sheet = $book->getActiveSheet();
            $data = $sheet->toArray();
            $dates = $type === 'sp' ? [0 => 'A', 10 => 'K'] : [0 => 'A'];
            foreach ($data as $index => $values) {
                if ($index === 0) {
                    continue;
                }
                foreach ($dates as $column => $letter) {
                    $cell = $sheet->getCell($letter . ($index + 1));
                    if (Date::isDateTime($cell) && is_numeric($cell->getCalculatedValue())) {
                        $data[$index][$column] = Date::excelToDateTimeObject($cell->getCalculatedValue())->format('d/m/Y');
                    }
                }
            }
        } catch (SpreadsheetException $error) {
            throw new \DomainException('File Excel tidak dapat dibaca', 0, $error);
        } finally {
            if (isset($book)) {
                $book->disconnectWorksheets();
            }
        }
        array_shift($data);
        $required = $type === 'spk' ? 5 : 4;
        $mandatory = $type === 'sp' ? [0, 1, 3, 4, 6, 7, 8, 11] : range(0, $required - 1);
        $rows = [];
        foreach ($data as $cells) {
            if (array_diff($mandatory, array_keys(array_filter($cells, static fn ($value) => $value !== null && $value !== '')))) {
                continue;
            }
            $date = \DateTimeImmutable::createFromFormat('!d/m/Y', (string) $cells[0]);
            if (!$date || $date->format('d/m/Y') !== $cells[0]) {
                throw new \DomainException('Format Tanggal Salah');
            }
            $day = $date->format('Y-m-d');
            if ($minimum && $day < $minimum) {
                throw new \DomainException('Terdapat Tanggal Yang Backdate');
            }
            if ($type === 'sp') {
                $given = empty($cells[10]) ? null : \DateTimeImmutable::createFromFormat('!d/m/Y', $cells[10]);
                if ($given === false || ($given && $given->format('d/m/Y') !== $cells[10])) {
                    throw new \DomainException('Format Tanggal Salah');
                }
                $rows[] = [
                    'tanggal' => $day, 'gl_account' => $cells[1], 'po' => $cells[2], 'sa' => $cells[3],
                    'cost_ctr' => $cells[4], 'no_kontrak' => $cells[5], 'inf_byr' => $cells[6], 'user_sp3' => $cells[7],
                    'tot_sp3' => $this->amount($cells[8]),
                    'currency' => stripos($cells[8], 'USD') !== false ? 'USD' : 'IDR',
                    'lampiran' => $cells[9], 'hc_give' => $given ? $given->format('Y-m-d') : null,
                    'pic' => $cells[11], 'keterangan' => $cells[12] ?? null,
                ];
                continue;
            }
            if ($type === 'spk') {
                $rows[] = [
                    'tanggal' => $day, 'ditujukan' => $cells[1], 'perihal' => $cells[2],
                    'nominal' => $this->amount($cells[3]),
                    'currency' => stripos($cells[3], 'USD') !== false ? 'USD' : 'IDR',
                    'pic' => $cells[4], 'lampiran' => $cells[5] ?? null, 'keterangan' => $cells[6] ?? null,
                ];
                continue;
            }
            $rows[] = [
                'tanggal' => $day, ($type === 'nr' ? 'ditujukan' : 'pihakkedua') => $cells[1], 'perihal' => $cells[2],
                'pic' => $cells[3], 'lampiran' => $cells[4] ?? null, 'keterangan' => $cells[5] ?? null,
            ];
        }
        if (!$rows) {
            throw new \DomainException('Data Excel Kosong');
        }
        usort($rows, static fn ($a, $b) => $a['tanggal'] <=> $b['tanggal']);
        return $rows;
    }

    private function amount(string $value): string
    {
        $digits = preg_replace('/[^0-9]/', '', $value);
        if ($digits === '') {
            throw new \DomainException('Nominal pembayaran harus berisi angka');
        }
        return $digits;
    }
}
