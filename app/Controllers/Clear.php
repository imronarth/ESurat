<?php

namespace App\Controllers;

use Config\Services;
use Config\Documents;

class Clear extends BaseController
{
    public function delete(?string $division = null, ?string $type = null)
    {
        if ($this->request->getMethod() !== 'post') {
            return $this->response->setStatusCode(405);
        }
        $division = $division ?? $this->request->getPost('division');
        $type = $type ?? $this->request->getPost('type');
        if (!Documents::validScope($division, $type)) {
            return $this->response->setStatusCode(400);
        }

        $files = Services::documentFiles();
        $paths = [];
        $tables = $type === 'all' ? Documents::TYPES : [$type => Documents::TYPES[$type]];
        foreach ($tables as $kind => $definition) {
            foreach (Documents::IDS as $key => $id) {
                if ($division === 'all' || $division === $key) {
                    foreach ($files->files($key, $kind) as $path) {
                        $paths[] = $path;
                    }
                }
            }
        }

        $rows = 0;
        if (!$this->db->transBegin()) {
            throw new \RuntimeException('Transaksi gagal');
        }
        try {
            foreach ($tables as [, $table, $column]) {
                $builder = $this->db->table($table);
                $ok = $division === 'all' ? $builder->emptyTable()
                    : $builder->where($column, Documents::IDS[$division])->delete();
                if (!$ok) {
                    throw new \RuntimeException('Penghapusan gagal');
                }
                $rows += $this->db->affectedRows();
            }
            if (!$this->db->transStatus() || !$this->db->transCommit()) {
                throw new \RuntimeException('Transaksi gagal');
            }
        } catch (\Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }

        $deleted = $files->deleteFolder($paths);
        $failed = count($paths) - $deleted;
        log_message('warning', 'Hapus Data user={user} division={division} type={type} rows={rows} files={deleted} failed={failed}',
            compact('division', 'type', 'rows', 'deleted', 'failed') + ['user' => session('id_user')]);
        $message = "$rows surat dan $deleted file dihapus.";
        if ($failed) {
            $message .= " $failed file gagal dihapus.";
        }
        return redirect()->to('/clear')->with('pesan', $message);
    }
}
