<?php

namespace App\Controllers;

use App\Validation\AuthRequest;

class Auth extends BaseController
{
    public function index()
    {
        $data = [
            'validation' => new \App\Libraries\FormErrors(),
        ];
        return view('v_login', $data);
    }
    public function loginProcess()
    {
        if (!$this->validateRequest(AuthRequest::login())) {
            return redirect()->to(site_url('/login'))->withInput();
        }
        $post = $this->request->getPost();
        $query = $this->db->table('users')->getWhere([
            'username' => $post['username'],
            'deleted_at' => null
        ]);
        $user = $query->getRowArray();
        if ($user) {
            if (password_verify($post['password'], $user['password_user'])) {
                $params = [
                    'id_user' => $user['id_user'],
                    'hak_akses' => $user['hak_akses']
                ];
                session()->regenerate(true);
                session()->set($params);
                return redirect()->to(site_url('/home'))->with('message', "Anda Berhasil Login " . userLogin()->nama_user . ", dengan Hak Akses sebagai " . userLogin()->hak_akses);
            } else {
                return redirect()->to(site_url('/login'))->withInput()->with('error', 'Password Tidak Sesuai');
            }
        } else {
            return redirect()->to(site_url('/login'))->with('error', 'Username atau Password Tidak Sesuai');
        }
    }
    public function logout()
    {
        session()->destroy();
        $_SESSION = [];
        return redirect()->to(site_url('/login'));
    }
}
