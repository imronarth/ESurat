<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use Hermawan\DataTables\DataTable;
use CodeIgniter\I18n\Time;

class User extends BaseController
{
    protected $UserModel;
    public function __construct()
    {
        $this->UserModel = new UserModel();
    }
    // index show table users
    public function index()
    {
        $id_user = session('id_user');
        $data = [
            'headtitle' => 'E-Surat',
            'title' => 'Tabel User',
            'title_view' => 'Tabel User',
            'isi' => 'user/v_user',
            'user' => $this->UserModel->where('id_user !=', $id_user)->orderBy('id_user')->findAll(),
            'url' => "/user"
        ];
        return view('layout/v_wrapper', $data);
    }
    // delete user
    public function destroy($username)
    {
        $data_delete = $this->UserModel->where('username', $username)->findAll(1);
        if ($data_delete[0]['foto'] !== 'user.png') {
            unlink('template/dist/img/' . $data_delete[0]['foto']);
            $this->UserModel->where('username', $username)
                ->set('foto', "user.png")
                ->update();
        }
        $this->UserModel->where('username', $username)->delete();
        return redirect()->to('/user')->with('pesan', 'Data User Berhasil Dihapus');
    }
    // create user
    public function create()
    {
        $option = [
            'Admin', 'User'
        ];
        $data = [
            'headtitle' => 'User',
            'title' => 'Tambah User',
            'title_view' => 'User | Tabel User',
            'isi' => 'user/v_create_user',
            'validation' => \Config\Services::validation(),
            'url' => '/user',
            'option' => $option,
        ];
        return view('layout/v_wrapper', $data);
    }
    // save
    public function save()
    {
        if (!$this->validate([
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Harus Diisi'
                ]
            ],
            'username' => [
                'rules' => 'required|is_unique[users.username]|min_length[5]',
                'errors' => [
                    'required' => 'Username Harus Diisi',
                    'is_unique' => 'Username Sudah Terpakai',
                    "min_length" => "Username Minimal 5 Karakter"
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[5]',
                'errors' => [
                    'required' => 'Password Harus Diisi',
                    "min_length" => "Password Minimal 5 Karakter"
                ]
            ],
            'hakakses' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Hak Akses Harus Diisi',
                ]
            ],
            'foto' => [
                'rules' => 'ext_in[foto,png,jpg,jpeg]|max_size[foto,2048]|mime_in[foto,image/png,image/jpg,image/jpeg]',
                'errors' => [
                    'ext_in' => 'Format file harus .png,jpg,jpeg',
                    'mime_in' => 'Format file harus .png,jpg,jpeg',
                    'max_size' => 'File tidak boleh diatas 2MB'
                ]
            ]
        ])) {
            return redirect()->to(site_url('user/create'))->withInput();
        }
        // hash password
        $hashPwd = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
        // jika file sudah di isi
        $filefoto = $this->request->getFile('foto');
        //validasi dan simpan jika foto tidak di isi
        if ($filefoto->getError() == 4) {
            $this->UserModel->insert([
                'nama_user' => $this->request->getPost('nama'),
                'username' => $this->request->getPost('username'),
                'password_user' => $hashPwd,
                'hak_akses' => $this->request->getPost('hakakses'),
                'foto' => "user.png",
            ]);
            return redirect()->to('/user')->with('pesan', 'Data berhasil ditambahkan');
        } else {
            // ganti nama pdf
            // pindah & ganti nama file pdf
            $newName = $filefoto->getRandomName();
            $filefoto->move('template/dist/img/', $newName);
            // save ke database
            $this->UserModel->insert([
                'nama_user' => $this->request->getPost('nama'),
                'username' => $this->request->getPost('username'),
                'password_user' => $hashPwd,
                'hak_akses' => $this->request->getPost('hakakses'),
                'foto' => $newName,
            ]);
            return redirect()->to('/user')->with('pesan', 'Data berhasil ditambahkan');
        }
    }
    // edit user
    public function edit($username)
    {
        $url = $username;
        $option = [
            'Admin', 'User'
        ];
        $data = [
            'headtitle' => 'User',
            'title' => 'Edit User',
            'title_view' => 'User | Tabel User',
            'isi' => 'user/v_edit_user',
            'user' => $this->UserModel->where(['username' => $url])->first(),
            'validation' => \Config\Services::validation(),
            'url' => '/user',
            'option' => $option,
        ];
        if (empty($data['user'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Username {$url} tidak ditemukan.");
        }
        return view('layout/v_wrapper', $data);
    }
    // edit user
    public function update($username)
    {
        $url = $username;
        if ($url == $this->request->getPost('username')) {
            if (!$this->validate([
                'nama' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nama Harus Diisi'
                    ]
                ],
                'username' => [
                    'rules' => 'required|min_length[5]',
                    'errors' => [
                        'required' => 'Username Harus Diisi',
                        "min_length" => "Username Minimal 5 Karakter"
                    ]
                ],
                'foto' => [
                    'rules' => 'ext_in[foto,png,jpg,jpeg]|max_size[foto,2048]|mime_in[foto,image/png,image/jpg,image/jpeg]',
                    'errors' => [
                        'ext_in' => 'Format file harus .png,jpg,jpeg',
                        'mime_in' => 'Format file harus .png,jpg,jpeg',
                        'max_size' => 'File tidak boleh diatas 2MB'
                    ]
                ],
            ])) {
                return redirect()->to("/user/edit/{$url}")->withInput();
            }
        } else {
            if (!$this->validate([
                'nama' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nama Harus Diisi'
                    ]
                ],
                'username' => [
                    'rules' => 'required|is_unique[users.username]|min_length[5]',
                    'errors' => [
                        'required' => 'Username Harus Diisi',
                        'is_unique' => 'Username Sudah Terpakai',
                        "min_length" => "Username Minimal 5 Karakter"
                    ]
                ],
                'foto' => [
                    'rules' => 'ext_in[foto,png,jpg,jpeg]|max_size[foto,2048]|mime_in[foto,image/png,image/jpg,image/jpeg]',
                    'errors' => [
                        'ext_in' => 'Format file harus .png,jpg,jpeg',
                        'mime_in' => 'Format file harus .png,jpg,jpeg',
                        'max_size' => 'File tidak boleh diatas 2MB'
                    ]
                ],
            ])) {
                return redirect()->to("/user/edit/{$url}")->withInput();
            }
        }
        // get foto
        $fileFoto = $this->request->getFile('foto');
        // cek default foto
        if ($fileFoto->getError() == 4) {
            $namafoto = $this->request->getPost('namafoto');
        } else {
            $namaFotoLama = $this->request->getPost('namafoto');
            if ($namaFotoLama !== 'user.png') {
                unlink("template/dist/img/{$namaFotoLama}");
            }
            $namafoto = $fileFoto->getRandomName();
            $fileFoto->move('template/dist/img', $namafoto);
        }
        $dataUpd = [
            'nama_user' => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'foto' => $namafoto,
            'hak_akses' => $this->request->getPost('hakakses'),
        ];
        $this->UserModel->whereIn('username', [$url])
            ->set($dataUpd)
            ->update();
        return redirect()->to('/user')->with('pesan', 'Data berhasil diubah');
    }
    public function editpwd()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            $row = $this->UserModel->find($id);
            $data = [
                'id' => $id,
                'username' => $row['username'],
            ];
            $msg = [
                'sukses' => view('user/modalEditUser', $data),
            ];

            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
    public function simpanpwd()
    {
        if ($this->request->isAJAX()) {
            $validation = \Config\Services::validation();
            $valid = $this->validate([
                'newpass' => [
                    'rules' => 'required|min_length[5]',
                    'errors' => [
                        'required' => 'Password harus diisi',
                        'min_length' => 'Password minimal 5 karakter'
                    ]
                ],
                'renewpass' => [
                    'rules' => 'required|matches[newpass]',
                    'errors' => [
                        'required' => 'Konfirmasi Password Harus Diisi',
                        'matches' => 'Password Tidak Match'
                    ]
                ],
            ]);
            if (!$valid) {
                $msg = [
                    "error" => [
                        "newpass" => $validation->getError('newpass'),
                        "renewpass" => $validation->getError('renewpass')
                    ]
                ];
            } else {
                $username = [$this->request->getPost('username')];
                $data = [
                    'password_user' => password_hash($this->request->getPost('newpass'), PASSWORD_BCRYPT),
                ];

                $this->UserModel->whereIn('username', $username)
                    ->set($data)
                    ->update();
                $msg = [
                    'sukses' => "Password {$username[0]} berhasil diubah"
                ];
            }
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
    // view riwayat delete user
    public function riwayat()
    {
        if ($this->request->isAJAX()) {

            $data = [];
            $msg = [
                'data' => view('user/modalRiwayat', $data)
            ];
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
    // datatables serverside modal
    public function ajaxModalRiwayat()
    {
        $builder = $this->db->table('users')->select('id_user, nama_user,username,hak_akses,deleted_at')
            ->where('deleted_at !=', '');

        return DataTable::of($builder)
            ->edit('deleted_at', function ($row) {
                $time = Time::parse($row->deleted_at);
                $tanggal = $time->toLocalizedString('dd MMM yyyy');
                $waktu = $time->toTimeString();
                return $tanggal . ' | ' . $waktu;
            })
            ->add('action', function ($row) {
                return '<button title="Kembalikan User" type="button" onclick="reDelete(\'' . $row->id_user . '\')" class="btn bg-green-active btn-sm"><i class="fa fa-refresh"></i> CallBack</button>';
            }, 'last')
            ->toJson();
    }

    public function callback()
    {
        if ($this->request->isAJAX()) {
            // get post dari parameter yg dipindah ke data post
            $id = $this->request->getPost('id_user');
            // get nama user
            $row = $this->db->table('users')
                ->select('nama_user')
                ->where('id_user', $id)
                ->get()->getRowArray();
            // update deleted at
            $this->db->table('users')
                ->set('deleted_at', null)->where('id_user', $id)
                ->update();
            // sending message
            $msg = [
                'sukses' => "Akun {$row['nama_user']} Berhasil Dikembalikan",
            ];
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
}
