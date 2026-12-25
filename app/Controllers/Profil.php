<?php

namespace App\Controllers;

use App\Models\UserModel;
use DateTime;

class Profil extends BaseController
{
    protected $UserModel;
    public function __construct()
    {
        $this->UserModel = new UserModel();
    }
    public function current()
    {
        return $this->edit(userLogin()->username);
    }
    // edit profil
    public function edit($username)
    {
        $data = [
            'headtitle' => 'Profil',
            'title' => 'Edit Profil',
            'title_view' => 'Profil | Home',
            'isi' => 'user/v_profil_user',
            'validation' => \Config\Services::validation(),
            'url' => '/home',
        ];
        return view('layout/v_wrapper', $data);
    }
    // simpan edit profil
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
                return redirect()->to("/profil/edit/{$url}")->withInput();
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
                return redirect()->to("/profil/edit/{$url}")->withInput();
            }
        }
        // get foto
        $fileFoto = $this->request->getFile('foto');
        // cek defaul foto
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
        ];
        $this->UserModel->whereIn('username', [$url])
            ->set($dataUpd)
            ->update();
        return redirect()->to("/profil/edit/{$url}")->with('pesan', 'Data berhasil diubah');
    }
    // modal change pwd
    public function changepwd()
    {
        if ($this->request->isAJAX()) {
            $msg = [
                'data' => view('user/modalUbahProfil')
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
                    'sukses' => 'Password berhasil diubah'
                ];
            }
            echo json_encode($msg);
        } else {
            exit('Maaf, Tidak dapat diproses');
        }
    }
}
