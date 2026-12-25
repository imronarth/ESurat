<?php

namespace App\Controllers;

use App\Libraries\DocumentNumber;
use App\Libraries\ExcelExport;
use App\Libraries\ExcelImport;
use App\Libraries\FormErrors;
use App\Models\DocumentModel;
use App\Validation\DocumentRequest;
use CodeIgniter\I18n\Time;
use Config\Documents as Registry;
use Hermawan\DataTables\DataTable;

class Documents extends BaseController
{
    private $division;
    private $id;
    private $prefix;
    private $folder;
    private $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->prefix = explode('/', trim($request->getPath(), '/'))[0];
        $doc = config('Documents')->prefixes[$this->prefix];
        $this->division = $doc['division'];
        $this->id = Registry::IDS[$this->division];
        $this->folder = 'doc/' . Registry::folder($this->division, $doc['type']);
        $this->model = new DocumentModel();
    }

    private function page(string $view, string $title, array $data = [])
    {
        $name = Registry::DIVISIONS[$this->division];
        return view('layout/v_wrapper', $data + [
            'headtitle' => $this->division === 'itbusol' ? 'Manager IT Bussines Solution' : $name,
            'title' => $title, 'title_view' => $name . ' | Berita Acara',
            'isi' => 'documents/' . $view, 'url' => '/' . $this->prefix,
            'prefix' => $this->prefix, 'folder' => $this->folder,
            'validation' => new FormErrors(),
        ]);
    }

    public function index()
    {
        return $this->page('index', 'Berita Acara', [
            'tahun' => $this->model->division($this->id)->select('YEAR(tanggal) AS year')
                ->groupBy('YEAR(tanggal)')->orderBy('YEAR(tanggal)', 'DESC')->get()->getResultArray(),
            'min_date' => $this->model->limitDate($this->id, 'DESC'),
        ]);
    }

    private function form(bool $backdate)
    {
        $last = $this->model->limitDate($this->id, 'DESC');
        return $this->page('create', $backdate ? 'Tambah Berita Acara Back Date' : 'Tambah Berita Acara', [
            'backdate' => $backdate,
            'namapihak1' => $this->db->table('bagan_org')->getWhere(['id_bo' => $this->id])->getRowArray(),
            'ket' => $this->people(),
            'min_date' => $backdate ? $this->model->limitDate($this->id, 'ASC') : $last,
            'max_date' => $backdate && $last ? (new Time($last['Tanggal']))->subDays(1)->toDateString() : '',
        ]);
    }

    private function people(): array
    {
        return $this->db->table('users')->select('nama_user')->where('deleted_at', null)
            ->orderBy('id_user')->get()->getResultArray();
    }

    public function create()
    {
        return $this->form(false);
    }

    public function createbd()
    {
        return $this->form(true);
    }

    public function save()
    {
        return $this->store(false);
    }

    public function savebd()
    {
        return $this->store(true);
    }

    private function fields(): array
    {
        return $this->request->getPost(['tanggal', 'pihakkedua', 'perihal', 'pic', 'lampiran', 'keterangan']);
    }

    private function validateForm(array $rules): bool
    {
        if (!$this->request->getFile('dokumen')) {
            unset($rules['dokumen']);
        }
        return $this->validateRequest($rules);
    }

    private function upload(): ?string
    {
        $file = $this->request->getFile('dokumen');
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $name = $file->getRandomName();
        $file->move(FCPATH . $this->folder, $name);
        return $name;
    }

    private function removeFile(?string $name): void
    {
        if (!$name) {
            return;
        }
        $path = FCPATH . $this->folder . '/' . $name;
        if (basename($name) !== $name || is_link($path) || (is_file($path) && !@unlink($path))) {
            log_message('error', 'Gagal menghapus dokumen {name}', ['name' => $name]);
        }
    }

    private function store(bool $backdate)
    {
        if (!$this->validateForm(DocumentRequest::create())) {
            return redirect()->to($this->prefix . ($backdate ? '/createbd' : '/create'))->withInput();
        }
        $row = $this->fields();
        $row['dokumen'] = $this->upload();
        return $this->insertRows([$row], $backdate);
    }

    private function insertRows(array $rows, bool $backdate)
    {
        try {
            $numbers = (new DocumentNumber($this->db, $this->id))->store($rows, $backdate);
        } catch (\Throwable $error) {
            $this->removeFile($rows[0]['dokumen'] ?? null);
            if ($error instanceof \DomainException) {
                return redirect()->to($this->prefix)->with('error', $error->getMessage());
            }
            throw $error;
        }
        $range = reset($numbers) . (count($numbers) > 1 ? ' - ' . end($numbers) : '');
        session()->setFlashdata('message', 'Berita Acara Berhasil Tersimpan, No Surat Anda adalah ' . $range);
        return redirect()->to($this->prefix)->with('pesan', 'Data berhasil ditambahkan');
    }

    public function detail($a, $b, $c)
    {
        $number = "$a/$b/$c";
        return $this->page('detail', "Detail Berita Acara $number", [
            'berita' => [$this->model->record($this->id, $number)],
        ]);
    }

    public function edit($a, $b, $c)
    {
        return $this->page('edit', 'Ubah Berita Acara', [
            'berita' => $this->model->record($this->id, "$a/$b/$c"), 'ket' => $this->people(),
        ]);
    }

    public function update($a, $b, $c)
    {
        $number = "$a/$b/$c";
        $old = $this->model->record($this->id, $number);
        $new = $this->request->getPost('no_surat');
        $rules = $new === $number ? DocumentRequest::update() : DocumentRequest::renumber();
        if (!$this->validateForm($rules)) {
            return redirect()->to("$this->prefix/edit/$number")->withInput();
        }
        $data = $this->fields() + ['No_Surat' => $new];
        $file = $this->upload();
        if ($file) {
            $data['dokumen'] = $file;
        }
        try {
            if (!$this->model->division($this->id)->where('No_Surat', $number)->update($data)) {
                throw new \RuntimeException('Perubahan gagal');
            }
        } catch (\Throwable $error) {
            $this->removeFile($file);
            throw $error;
        }
        if ($file) {
            $this->removeFile($old['dokumen']);
        }
        return redirect()->to($this->prefix)->with('pesan', 'Data berhasil diubah');
    }

    public function delete($a, $b, $c)
    {
        $number = "$a/$b/$c";
        $this->model->record($this->id, $number);
        $this->model->division($this->id)->where('No_Surat', $number)->update(['keterangan' => 'Nomor Batal Digunakan']);
        return redirect()->to($this->prefix)->with('pesan', 'Nomor Sudah di Set Batal');
    }

    public function deldoc($a, $b, $c)
    {
        $number = "$a/$b/$c";
        $row = $this->model->record($this->id, $number);
        if ($this->model->division($this->id)->where('No_Surat', $number)->update(['dokumen' => null])) {
            $this->removeFile($row['dokumen']);
        }
        return redirect()->to("$this->prefix/$number")->with('pesan', 'Dokumen berhasil dihapus');
    }

    public function multiple()
    {
        return $this->page('import', 'Tambah Banyak Berita Acara');
    }

    public function save_multiple()
    {
        if (!$this->validateRequest(DocumentRequest::multiple())) {
            return redirect()->to($this->prefix . '/multiple')->withInput();
        }
        try {
            $last = $this->model->limitDate($this->id, 'DESC');
            $rows = (new ExcelImport())->read($this->request->getFile('lampiran'), $last['Tanggal'] ?? null);
        } catch (\DomainException $error) {
            return redirect()->to($this->prefix . '/multiple')->with('error', $error->getMessage());
        }
        return $this->insertRows($rows, false);
    }

    public function viewExcel()
    {
        $suffix = $this->division === 'itbusol' ? '' : ' ' . Registry::DIVISIONS[$this->division];
        return $this->page('export', 'Download Excel Berita Acara' . $suffix);
    }

    public function excel()
    {
        $all = $this->request->getPost('OptionValue') === 'All';
        if (!$all && !$this->validateRequest(DocumentRequest::export())) {
            return redirect()->to($this->prefix . '/viewExcel')->withInput();
        }
        $rows = $this->model->export($this->id, $all ? null : $this->request->getPost('tanggalawal'),
            $all ? null : $this->request->getPost('tanggalakhir'));
        $filename = ($all ? 'Data All BA ' : 'Data BA ') . Registry::DIVISIONS[$this->division] . '.xlsx';
        return $this->response->download($filename, (new ExcelExport())->build($rows, $this->division));
    }

    public function template_excel()
    {
        return $this->response->download('TemplateBeritaAcara.xlsx', (new ExcelExport())->template(userLogin()->nama_user));
    }

    public function ajaxDataTables()
    {
        $builder = $this->db->table('berita_acara')->select('No_Surat, tanggal AS Tanggal, pihak_nama, pihakkedua AS PihakKedua, perihal AS Perihal, created_at, dokumen, keterangan AS keterangan, pic')
            ->where('PihakPertama', $this->id);

        return DataTable::of($builder)
            ->add('action', function ($row) {
                $edit = '<a href="' . site_url($this->prefix . '/edit/') . esc($row->No_Surat ?? '') . '" title="Edit" class="btn btn-info fa fa-edit" style="width: 38px; margin-right: 1px;"></a>';
                $del = '<a href="' . site_url($this->prefix . '/delete/') . esc($row->No_Surat ?? '') . '" title="Batal Nomor" class="btn btn-danger fa fa-close" style="width: 38px; margin-right: 1px;"></a>';
                // ceklis
                if (empty($row->dokumen)) {
                    $detail = '<a style="width: 38px;" href="' . site_url($this->prefix . '/' . esc($row->No_Surat ?? '')) . '" title="File Not Upload" class="btn bg-orange fa fa-info"></a>';
                } else {
                    $detail = '<a style="width: 38px;" href="' . site_url($this->prefix . '/' . esc($row->No_Surat ?? '')) . '" title="File Uploaded" class="btn btn-success fa fa-check"></a>';
                }
                // hak akses
                return '<div style="text-align: center;">' . $edit . $del . $detail . '</div>';
            })
            ->filter(function ($builder, $request) {
                if (!empty($request->tanggal))
                    $builder->like('tanggal', $request->tanggal);
            })
            ->edit('No_Surat', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . esc($row->No_Surat ?? '') . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . esc($row->No_Surat ?? '') . "</h5>";
            })
            ->edit('pic', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . esc($row->pic ?? '') . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . esc($row->pic ?? '') . "</h5>";
            })
            ->edit('pihak_nama', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . esc($row->pihak_nama ?? '') . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . esc($row->pihak_nama ?? '') . "</h5>";
            })
            ->edit('Perihal', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<strike>' . esc($row->Perihal ?? '') . "</strike>";
                }
                return esc($row->Perihal ?? '');
            })
            ->edit('PihakKedua', function ($row) {
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . esc($row->PihakKedua ?? '') . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . esc($row->PihakKedua ?? '') . "</h5>";
            })
            ->edit('Tanggal', function ($row) {
                $time = Time::parse($row->Tanggal);
                $tanggal = $time->toLocalizedString('dd MMMM yyyy');
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<h5 style="text-align: center;"><strike>' . $tanggal . "</strike></h5>";
                }
                return '<h5 style="text-align: center;">' . $tanggal . "</h5>";
            })
            ->edit('created_at', function ($row) {
                $time = Time::parse($row->created_at);
                $tanggal = $time->toLocalizedString('dd-MM-yyyy');
                $waktu = $time->format('H:i');
                if ($row->keterangan == "Nomor Batal Digunakan") {
                    return '<div style="text-align: center;"><strike>' . $tanggal . ' | ' . $waktu . '</strike></div>';
                }
                return '<div style="text-align: center;">' . $tanggal . ' | ' . $waktu . '</div>';
            })
            ->postQuery(function ($builder) {
                $builder->orderBy('tanggal DESC, created_at DESC');
            })
            ->toJson(true);
    }
}
