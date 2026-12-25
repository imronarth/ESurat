<?php

namespace App\Libraries;

use Config\Documents;

final class DocumentFiles
{
    private $root;

    public function __construct(?string $root = null)
    {
        $this->root = $root ?? FCPATH . 'doc';
    }

    public function files(string $division, string $type): iterable
    {
        $folder = Documents::folder($division, $type);
        $base = $this->root;
        if (is_link($base)) {
            throw new \RuntimeException('Folder dokumen tidak valid');
        }
        foreach (array_filter(explode('/', $folder)) as $part) {
            $base .= '/' . $part;
            if (is_link($base)) {
                throw new \RuntimeException('Folder dokumen tidak valid');
            }
        }
        if (!is_dir($base)) {
            return;
        }
        $iterator = new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS);
        foreach (new \RecursiveIteratorIterator($iterator) as $file) {
            if (!$file->isLink() && $file->isFile()) {
                $path = $file->getPathname();
                yield substr($path, strlen($base) + 1) => $path;
            }
        }
    }

    public function deleteFolder(array $paths): int
    {
        $deleted = 0;
        $root = realpath($this->root);
        foreach ($paths as $path) {
            if ($root && strpos((string) realpath($path), $root . DIRECTORY_SEPARATOR) === 0
                && !is_link($path) && is_file($path) && @unlink($path)) {
                $deleted++;
            } else {
                log_message('error', 'Gagal menghapus dokumen {path}', ['path' => $path]);
            }
        }
        return $deleted;
    }
}
