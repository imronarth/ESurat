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
        $rows = [];
        foreach ($data as $cells) {
            if (count($cells) < 4 || in_array(null, array_slice($cells, 0, 4), true)) {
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
