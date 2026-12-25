<?php

namespace App\Controllers;

use App\Libraries\ArchiveBackup;
use Config\Services;
use Config\Documents;

class Backup extends BaseController
{
    public function page(string $section)
    {
        if (session('hak_akses') !== 'Admin') {
            return redirect()->to('/home');
        }
        $titles = ['dokumen' => 'Backup Data Dokumen', 'excel' => 'Backup Data Surat', 'clear' => 'Hapus Data'];
        $title = $titles[$section];
        return view('layout/v_wrapper', [
            'headtitle' => 'E-Surat', 'title' => $title, 'title_view' => $title,
            'section' => $section, 'url' => '/' . $section, 'isi' => 'backup/form',
            'counts' => $section === 'clear' ? $this->counts() : [],
        ]);
    }

    private function counts(): array
    {
        $counts = (new \App\Models\HomeModel())->summary();
        // A registered upload may have gone missing, and folders may contain orphan files.
        $counts['surat_up'] = 0;
        foreach (Documents::IDS as $division => $id) {
            foreach (Documents::TYPES as $type => $definition) {
                $total = iterator_count(Services::documentFiles()->files($division, $type));
                $counts['upl_' . $division][$type] = $total;
                $counts['surat_up'] += $total;
            }
        }
        return $counts;
    }

    public function download(?string $division = null, ?string $type = null)
    {
        if (session('hak_akses') !== 'Admin' || $this->request->getMethod() !== 'post') {
            return $this->response->setStatusCode(403);
        }
        $division = $division ?? $this->request->getPost('division');
        $type = $type ?? $this->request->getPost('type');
        if (!Documents::validScope($division, $type)) {
            return $this->response->setStatusCode(400);
        }
        $archive = new ArchiveBackup();
        $contents = $archive->build(Services::documentFiles()->files($division, $type));
        if ($contents === null) {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Sudah Kosong');
        }
        return $this->response->download($archive->filename($division, $type), $contents);
    }
}
