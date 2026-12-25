<?php

namespace App\Controllers;

use App\Libraries\ExcelExport;
use App\Models\DocumentModel;
use CodeIgniter\I18n\Time;
use Config\Documents;

class Excel extends BaseController
{
    private const NAMES = [
        'smit' => 'Excel Sr Manager IT',
        'itprgs' => 'Excel Manager IT PRGS',
        'itbusol' => 'Excel Manager IT Bussines Solution',
        'all' => 'Excel All Manager',
    ];

    public function download(?string $division = null)
    {
        $division = $division ?? $this->request->getPost('division');
        if (!Documents::validScope($division, 'all')) {
            return $this->response->setStatusCode(400);
        }
        $model = new DocumentModel();
        $archive = (new ExcelExport())->archive($division, [$model, 'backupRows']);
        $time = new Time('now');
        $filename = self::NAMES[$division] . '-' . $time->toLocalizedString('dMyyyy')
            . '-' . $time->toLocalizedString('Hms') . '.zip';
        return $this->response->download($filename, $archive);
    }
}
