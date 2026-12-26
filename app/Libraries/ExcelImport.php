<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

final class ExcelImport
{
    public function read(\CodeIgniter\HTTP\Files\UploadedFile $file, ?string $minimum, string $type = 'ba'): array
    {
        $reader = strtolower($file->getClientExtension()) === 'xls' ? new Xls() : new Xlsx();
        $book = $reader->load($file->getTempName());
        $sheet = $book->getActiveSheet();
        $data = $sheet->toArray();
        foreach ($data as $index => $values) {
            if ($type === 'sp') {
                $hardcopy = $sheet->getCell('K' . ($index + 1));
                if (Date::isDateTime($hardcopy) && is_numeric($hardcopy->getCalculatedValue())) {
                    $data[$index][10] = Date::excelToDateTimeObject($hardcopy->getCalculatedValue())->format('d/m/Y');
                }
            }
            $cell = $sheet->getCell('A' . ($index + 1));
            if (Date::isDateTime($cell)) {
                $data[$index][0] = Date::excelToDateTimeObject($cell->getCalculatedValue())->format('d/m/Y');
            }
        }
        $book->disconnectWorksheets();
        array_shift($data);
        $required = $type === 'spk' ? 5 : 4;
        $rows = [];
        foreach ($data as $cells) {
            $mandatory = $type === 'sp' ? [0, 1, 3, 4, 6, 7, 8, 11] : range(0, $required - 1);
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
                    'tot_sp3' => preg_replace('/[^0-9]/', '', $cells[8]),
                    'currency' => stripos($cells[8], 'USD') !== false ? 'USD' : 'IDR',
                    'lampiran' => $cells[9], 'hc_give' => $given ? $given->format('Y-m-d') : null,
                    'pic' => $cells[11], 'keterangan' => $cells[12] ?? null,
                ];
                continue;
            }
            if ($type === 'spk') {
                $rows[] = [
                    'tanggal' => $day, 'ditujukan' => $cells[1], 'perihal' => $cells[2],
                    'nominal' => preg_replace('/[^0-9]/', '', $cells[3]),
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
}
