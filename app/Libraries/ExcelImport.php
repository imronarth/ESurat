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
            if (count($cells) < $required || in_array(null, array_slice($cells, 0, $required), true)) {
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
