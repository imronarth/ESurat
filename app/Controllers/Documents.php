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
    private $type;
    private $label;
    private $recipient;
    private $key = 'No_Surat';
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
        $this->type = $doc['type'];
        $this->label = Registry::TYPES[$this->type][0];
        $this->recipient = in_array($this->type, ['nr', 'spk'], true) ? 'ditujukan' : 'pihakkedua';
        if ($this->type === 'sp') {
            $this->key = 'no_sp3';
        }
        $this->model = (new DocumentModel())->forType($this->type);
    }

    private function page(string $view, string $title, array $data = [])
    {
        $name = Registry::DIVISIONS[$this->division];
        return view('layout/v_wrapper', $data + [
            'key' => strtolower($this->key), 'columns' => Registry::columns($this->type),
            'type' => $this->type, 'label' => $this->label, 'recipient' => $this->recipient,
            'sender' => ['nr' => 'setuju_nama', 'spk' => 'menyetujui'][$this->type] ?? 'pihak_nama',
            'senderLabel' => in_array($this->type, ['nr', 'spk'], true) ? 'Menyetujui' : 'Pihak Pertama',
            'recipientLabel' => $this->recipient === 'ditujukan' ? 'Ditujukan' : 'Pihak Kedua',
            'headtitle' => $this->division === 'itbusol' ? $this->busolTitle() : $name,
            'title' => $title, 'title_view' => $name . ' | ' . $this->label,
            'isi' => 'documents/' . $view, 'url' => '/' . $this->prefix,
            'prefix' => $this->prefix, 'folder' => $this->folder,
            'validation' => new FormErrors(),
        ]);
    }

    public function index()
    {
        return $this->page('index', $this->label, [
            'tahun' => $this->model->division($this->id)->select('YEAR(tanggal) AS year')
                ->groupBy('YEAR(tanggal)')->orderBy('YEAR(tanggal)', 'DESC')->get()->getResultArray(),
            'min_date' => $this->model->limitDate($this->id, 'DESC'),
        ]);
    }

    private function form(bool $backdate)
    {
        $last = $this->model->limitDate($this->id, 'DESC');
        return $this->page('form', 'Tambah ' . $this->label . ($backdate ? ' Back Date' : ''), [
            'backdate' => $backdate,
            'payee' => $this->type === 'sp' ? $this->db->table('bagan_org')->getWhere(['id_bo' => 4])->getRowArray() : null,
            'organisation' => $this->db->table('bagan_org')->getWhere(['id_bo' => $this->id])->getRowArray(),
            'people' => $this->people(),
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
        if ($this->type === 'sp') {
            $data = $this->request->getPost(['tanggal', 'gl_account', 'po', 'sa', 'cost_ctr', 'no_kontrak',
                'inf_byr', 'pic', 'lampiran', 'keterangan']);
            $currency = $this->request->getPost('currency_jumlah');
            return $data + [
                'user_sp3' => $this->request->getPost('user'),
                'hc_give' => $this->request->getPost('hc_give') ?: null,
                'tot_sp3' => str_replace('.', '', $this->request->getPost('jumlah')),
                'currency' => ['1' => 'IDR', '2' => 'USD'][$currency] ?? $currency,
            ];
        }
        $data = $this->request->getPost(['tanggal', $this->recipient, 'perihal', 'pic', 'lampiran', 'keterangan']);
        if ($this->type === 'spk') {
            $data['nominal'] = str_replace('.', '', $this->request->getPost('jumlah'));
            $data['currency'] = $this->request->getPost('currency_jumlah');
        }
        return $data;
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
        if (!$this->validateForm(DocumentRequest::create($this->type))) {
            return redirect()->to($this->prefix . ($backdate ? '/createbd' : '/create'))->withInput();
        }
        $row = $this->fields();
        $row['dokumen'] = $this->upload();
        return $this->insertRows([$row], $backdate);
    }

    private function insertRows(array $rows, bool $backdate)
    {
        try {
            $numbers = (new DocumentNumber($this->db, $this->id, $this->type))->store($rows, $backdate);
        } catch (\Throwable $error) {
            $this->removeFile($rows[0]['dokumen'] ?? null);
            if ($error instanceof \DomainException) {
                return redirect()->to($this->prefix)->with('error', $error->getMessage());
            }
            throw $error;
        }
        $range = reset($numbers) . (count($numbers) > 1 ? ' - ' . end($numbers) : '');
        session()->setFlashdata('message', $this->label . ' Berhasil Tersimpan, No Surat Anda adalah ' . $range);
        return redirect()->to($this->prefix)->with('pesan', 'Data berhasil ditambahkan');
    }

    public function detail($a, $b, $c)
    {
        $number = "$a/$b/$c";
        return $this->page('detail', in_array($this->type, ['nr', 'spk'], true) ? "Detail $number" : ($this->type === 'sp' ? "Detail SP3 $number" : "Detail $this->label $number"), [
            'record' => $this->model->record($this->id, $number),
        ]);
    }

    public function edit($a, $b, $c)
    {
        return $this->page('form', 'Ubah ' . $this->label, [
            'record' => $this->model->record($this->id, "$a/$b/$c"), 'people' => $this->people(),
        ]);
    }

    public function update($a, $b, $c)
    {
        $number = "$a/$b/$c";
        $old = $this->model->record($this->id, $number);
        $new = $this->request->getPost(strtolower($this->key));
        $rules = $new === $number ? DocumentRequest::update($this->type) : DocumentRequest::renumber($this->type);
        if (!$this->validateForm($rules)) {
            return redirect()->to("$this->prefix/edit/$number")->withInput();
        }
        $data = $this->fields() + [$this->key => $new];
        $file = $this->upload();
        if ($file) {
            $data['dokumen'] = $file;
        }
        try {
            if (!$this->model->division($this->id)->where($this->key, $number)->update($data)) {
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
        $this->model->division($this->id)->where($this->key, $number)->update(['keterangan' => 'Nomor Batal Digunakan']);
        return redirect()->to($this->prefix)->with('pesan', 'Nomor Sudah di Set Batal');
    }

    public function deldoc($a, $b, $c)
    {
        $number = "$a/$b/$c";
        $row = $this->model->record($this->id, $number);
        if ($this->model->division($this->id)->where($this->key, $number)->update(['dokumen' => null])) {
            $this->removeFile($row['dokumen']);
        }
        return redirect()->to("$this->prefix/$number")->with('pesan', 'Dokumen berhasil dihapus');
    }

    public function multiple()
    {
        return $this->page('import', 'Tambah Banyak ' . $this->label);
    }

    public function save_multiple()
    {
        if (!$this->validateRequest(DocumentRequest::multiple())) {
            return redirect()->to($this->prefix . '/multiple')->withInput();
        }
        try {
            $last = $this->model->limitDate($this->id, 'DESC');
            $rows = (new ExcelImport())->read($this->request->getFile('lampiran'), $last['Tanggal'] ?? null, $this->type);
        } catch (\DomainException $error) {
            return redirect()->to($this->prefix . '/multiple')->with('error', $error->getMessage());
        }
        return $this->insertRows($rows, false);
    }

    private function busolTitle(): string
    {
        return in_array($this->type, ['wo', 'pc', 'pks', 'fpsti'], true)
            ? 'Manager IT Busol' : 'Manager IT Bussines Solution';
    }

    public function viewExcel()
    {
        $suffix = $this->division === 'itbusol' ? ($this->type === 'ba' ? '' : ' ' . $this->busolTitle()) : ' ' . Registry::DIVISIONS[$this->division];
        return $this->page('export', 'Download Excel ' . $this->label . (in_array($this->type, ['nr', 'spk', 'sp'], true) ? '' : $suffix));
    }

    public function excel()
    {
        $all = $this->request->getPost('OptionValue') === 'All';
        if (!$all && !$this->validateRequest(DocumentRequest::export())) {
            return redirect()->to($this->prefix . '/viewExcel')->withInput();
        }
        $rows = $this->model->export($this->id, $all ? null : $this->request->getPost('tanggalawal'),
            $all ? null : $this->request->getPost('tanggalakhir'));
        $filename = ExcelExport::filename($this->type, $this->division, $all);
        return $this->response->download($filename, (new ExcelExport())->build($rows, $this->division, $this->type, true));
    }

    public function template_excel()
    {
        return $this->response->download(Registry::WORKFLOWS[$this->type][1], (new ExcelExport())->template(userLogin()->nama_user, $this->type));
    }

    public function ajaxDataTables()
    {
        $table = DataTable::of($this->model->listing($this->id))
            ->add('action', function ($row) {
                $edit = '<a href="' . site_url($this->prefix . '/edit/') . esc($row->{$this->key} ?? '') . '" title="Edit" class="btn btn-info fa fa-edit" style="width: 38px; margin-right: 1px;"></a>';
                $del = '<a href="' . site_url($this->prefix . '/delete/') . esc($row->{$this->key} ?? '') . '" title="Batal Nomor" class="btn btn-danger fa fa-close" style="width: 38px; margin-right: 1px;"></a>';
                // ceklis
                if (empty($row->dokumen)) {
                    $detail = '<a style="width: 38px;" href="' . site_url($this->prefix . '/' . esc($row->{$this->key} ?? '')) . '" title="File Not Upload" class="btn bg-orange fa fa-info"></a>';
                } else {
                    $detail = '<a style="width: 38px;" href="' . site_url($this->prefix . '/' . esc($row->{$this->key} ?? '')) . '" title="File Uploaded" class="btn btn-success fa fa-check"></a>';
                }
                // hak akses
                return '<div style="text-align: center;">' . $edit . $del . $detail . '</div>';
            })
            ->filter(function ($builder, $request) {
                if (!empty($request->tanggal))
                    $builder->like('tanggal', $request->tanggal);
            });
        foreach (array_merge(array_keys(Registry::columns($this->type)), ['created_at']) as $field) {
            $table->edit($field, static function ($row) use ($field) {
                $value = $row->{$field} ?? '';
                if ($value && in_array($field, ['Tanggal', 'tanggal', 'hc_give', 'created_at'], true)) {
                    $date = Time::parse($value);
                    $value = $field !== 'created_at' ? $date->toLocalizedString('dd MMMM yyyy') : $date->format('d-m-Y | H:i');
                }
                if ($field === 'tot_sp3') {
                    $value = $row->currency . ' ' . number_format((float) $value, 0, ',', '.');
                }
                $text = esc((string) $value);
                if ($row->keterangan === 'Nomor Batal Digunakan') {
                    $text = '<strike>' . $text . '</strike>';
                }
                return $field === 'Perihal' ? $text : '<h5 style="text-align:center">' . $text . '</h5>';
            });
        }
        return $table->postQuery(static function ($builder) {
            $builder->orderBy('tanggal DESC, created_at DESC');
        })->toJson(true);
    }
}
