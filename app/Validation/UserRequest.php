<?php

namespace App\Validation;

final class UserRequest
{
    public static function create(): array
    {
        return [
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
        ];
    }

    public static function update(): array
    {
        $rules = self::rename();
        $rules['username']['rules'] = 'required|min_length[5]';
        return $rules;
    }

    public static function rename(): array
    {
        $rules = self::create();
        unset($rules['password'], $rules['hakakses']);
        return $rules;
    }

    public static function password(): array
    {
        return [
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
        ];
    }
}
