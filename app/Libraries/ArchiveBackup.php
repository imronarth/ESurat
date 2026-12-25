<?php

namespace App\Libraries;

use CodeIgniter\I18n\Time;
use Config\Documents;

final class ArchiveBackup
{
    // Legacy spelling varies by document type and is part of the filename.
    private const NAMES = [
        'smit/ba' => 'Dokumen BA Sr. Manager IT-',
        'itprgs/ba' => 'Dokumen BA Manager IT PRGS-',
        'itbusol/ba' => 'Dokumen BA Manager IT Bussines Solution-',
        'itprgs/nr' => 'Dokumen NR Manager IT PRGS-',
        'itbusol/nr' => 'Dokumen NR Manager IT Bussines Solution-',
        'smit/nr' => 'Dokumen NR Sr. Manager IT-',
        'smit/sp3' => 'Dokumen SP3 Sr. Manager IT-',
        'itprgs/sp3' => 'Dokumen SP3 Manager IT PRGS-',
        'itbusol/sp3' => 'Dokumen SP3 Manager IT Busol-',
        'smit/spk' => 'Dokumen SPK Sr. Manager IT-',
        'itprgs/spk' => 'Dokumen SPK Manager IT PRGS-',
        'itbusol/spk' => 'Dokumen SPK Manager IT Busol-',
        'smit/wo' => 'Dokumen WO Senior Manager IT-',
        'itprgs/wo' => 'Dokumen WO Manager IT PRGS-',
        'itbusol/wo' => 'Dokumen WO Manager IT Busol-',
        'smit/pc' => 'Dokumen PC Senior Manager IT-',
        'itprgs/pc' => 'Dokumen PC Manager IT PRGS-',
        'itbusol/pc' => 'Dokumen PC Manager IT Busol-',
        'smit/pks' => 'Dokumen PKS Senior Manager IT-',
        'itprgs/pks' => 'Dokumen PKS Manager IT PRGS-',
        'itbusol/pks' => 'Dokumen PKS Manager IT Busol-',
        'smit/fpsti' => 'Dokumen FPSTI Senior Manager IT-',
        'itprgs/fpsti' => 'Dokumen FPSTI Manager IT PRGS-',
        'itbusol/fpsti' => 'Dokumen FPSTI Manager IT Busol-',
        'smit' => 'Dokumen Sr. Manager IT-',
        'itprgs' => 'Dokumen Manager IT PRGS-',
        'itbusol' => 'Dokumen Manager IT Bussiness Solution-',
        '' => 'Dokumen Semua Manager-',
    ];

    public function filename(string $division, string $type): string
    {
        $time = new Time('now');
        return self::NAMES[Documents::folder($division, $type)]
            . $time->toLocalizedString('dMyyyy') . '-' . $time->toLocalizedString('Hms') . '.zip';
    }

    public function build(iterable $files): ?string
    {
        $path = tempnam(WRITEPATH, 'zip');
        $zip = new \ZipArchive();
        try {
            if (!$path || $zip->open($path, \ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Gagal membuat ZIP');
            }
            foreach ($files as $name => $source) {
                if (!$zip->addFile($source, $name)) {
                    throw new \RuntimeException('Gagal menambahkan dokumen');
                }
            }
            $empty = $zip->numFiles === 0;
            if (!$zip->close()) {
                throw new \RuntimeException('Gagal menyimpan ZIP');
            }
            return $empty ? null : file_get_contents($path);
        } finally {
            if ($path && is_file($path)) {
                unlink($path);
            }
        }
    }
}
