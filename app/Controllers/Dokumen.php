<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;
use App\Controllers\BaseController;

class Dokumen extends BaseController
{
    protected $tmpwrite;
    public function __construct()
    {
        $this->tmpwrite = tmpwrite;
    }
    public function index()
    {
        $data = [
            'headtitle' => 'E-Surat',
            'title' => 'Backup Data Dokumen',
            'title_view' => 'Backup Data Dokumen',
            'isi' => 'backup/v_index_backup',
            'url' => "/dokumen"
        ];
        return view('layout/v_wrapper', $data);
    }
    public function basmit()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/smit/ba');
        $zipname = 'Dokumen BA Sr. Manager IT-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Berita Acara Sudah Kosong');
        }
    }
    public function baitprgs()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itprgs/ba');
        $zipname = 'Dokumen BA Manager IT PRGS-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Berita Acara Sudah Kosong');
        }
    }
    public function baitbusol()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itbusol/ba');
        $zipname = 'Dokumen BA Manager IT Bussines Solution-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Berita Acara Sudah Kosong');
        }
    }
    public function nritprgs()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itprgs/nr');
        $zipname = 'Dokumen NR Manager IT PRGS-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Notulen Rapat Sudah Kosong');
        }
    }
    public function nritbusol()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itbusol/nr');
        $zipname = 'Dokumen NR Manager IT Bussines Solution-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Notulen Rapat Sudah Kosong');
        }
    }
    public function nrsmit()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/smit/nr');
        $zipname = 'Dokumen NR Sr. Manager IT-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Notulen Rapat Sudah Kosong');
        }
    }
    public function spsmit()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/smit/sp3');
        $zipname = 'Dokumen SP3 Sr. Manager IT-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen SP3 Sudah Kosong');
        }
    }
    public function spitprgs()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itprgs/sp3');
        $zipname = 'Dokumen SP3 Manager IT PRGS-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen SP3 Sudah Kosong');
        }
    }
    public function spitbusol()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itbusol/sp3');
        $zipname = 'Dokumen SP3 Manager IT Busol-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen SP3 Sudah Kosong');
        }
    }
    public function spksmit()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/smit/spk');
        $zipname = 'Dokumen SPK Sr. Manager IT-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen SPK Sudah Kosong');
        }
    }
    public function spkitprgs()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itprgs/spk');
        $zipname = 'Dokumen SPK Manager IT PRGS-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen SPK Sudah Kosong');
        }
    }
    public function spkitbusol()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itbusol/spk');
        $zipname = 'Dokumen SPK Manager IT Busol-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen SPK Sudah Kosong');
        }
    }
    public function wosmit()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/smit/wo');
        $zipname = 'Dokumen WO Senior Manager IT-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Work Order Sudah Kosong');
        }
    }
    public function woitprgs()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itprgs/wo');
        $zipname = 'Dokumen WO Manager IT PRGS-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Work Order Sudah Kosong');
        }
    }
    public function woitbusol()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itbusol/wo');
        $zipname = 'Dokumen WO Manager IT Busol-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Work Order Sudah Kosong');
        }
    }
    public function pcsmit()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/smit/pc');
        $zipname = 'Dokumen PC Senior Manager IT-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Project Charter Sudah Kosong');
        }
    }
    public function pcitprgs()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itprgs/pc');
        $zipname = 'Dokumen PC Manager IT PRGS-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Project Charter Sudah Kosong');
        }
    }
    public function pcitbusol()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itbusol/pc');
        $zipname = 'Dokumen PC Manager IT Busol-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Project Charter Sudah Kosong');
        }
    }
    public function pkssmit()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/smit/pks');
        $zipname = 'Dokumen PKS Senior Manager IT-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Perjanjian Kerjasama Sudah Kosong');
        }
    }
    public function pksitprgs()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itprgs/pks');
        $zipname = 'Dokumen PKS Manager IT PRGS-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Perjanjian Kerjasama Sudah Kosong');
        }
    }
    public function pksitbusol()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itbusol/pks');
        $zipname = 'Dokumen PKS Manager IT Busol-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Perjanjian Kerjasama Sudah Kosong');
        }
    }
    public function fpstismit()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/smit/fpsti');
        $zipname = 'Dokumen FPSTI Senior Manager IT-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Permintaan Sarana TI Sudah Kosong');
        }
    }
    public function fpstiitprgs()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itprgs/fpsti');
        $zipname = 'Dokumen FPSTI Manager IT PRGS-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Permintaan Sarana TI Sudah Kosong');
        }
    }
    public function fpstiitbusol()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itbusol/fpsti');
        $zipname = 'Dokumen FPSTI Manager IT Busol-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Permintaan Sarana TI Sudah Kosong');
        }
    }
    public function smit()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/smit');
        $zipname = 'Dokumen Sr. Manager IT-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Sr. Manager IT Sudah Kosong');
        }
    }
    public function itprgs()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itprgs');
        $zipname = 'Dokumen Manager IT PRGS-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Manager IT PRGS Sudah Kosong');
        }
    }
    public function itbusol()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc/itbusol');
        $zipname = 'Dokumen Manager IT Bussiness Solution-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Manager IT Bussiness Solution Sudah Kosong');
        }
    }
    public function all()
    {
        // get time
        $myTime = new Time('now');
        $date = $myTime->toLocalizedString('dMyyyy');
        $time = $myTime->toLocalizedString('Hms');
        // Get real path for our folder
        $rootPath = realpath('doc');
        $zipname = 'Dokumen Semua Manager-' . $date . '-' . $time . ".zip";
        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($this->tmpwrite . $zipname, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($rootPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if (!$file->isDir()) {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                } else {
                    if ($relativePath !== false)
                        $zip->addEmptyDir($relativePath);
                }
            }
        }
        // Zip archive will be created only after closing object
        $zip->close();
        if (file_exists($this->tmpwrite . $zipname)) {
            $file_content = file_get_contents($this->tmpwrite . $zipname); // Read the file's contents
            unlink($this->tmpwrite . $zipname);
            return $this->response->download($zipname, $file_content);
        } else {
            return redirect()->to('/dokumen')->with('dokumen', 'Dokumen Semua Manager Sudah Kosong');
        }
    }
}
