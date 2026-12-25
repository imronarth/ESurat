<?php

namespace App\Validation;

final class SettingRequest
{
    public static function kodeSurat(): array
    {
        return [
            'nama_surat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Surat harus diisi',
                ]
            ],
            'kode_surat' => [
                'rules' => 'customAlpha|permit_empty',
                'errors' => [
                    'customAlpha' =>'Kode tidak boleh berisi angka',
                ]
            ],
        ];
    }

    public static function baganOrg(): array
    {
        return [
            'nama_bagan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Bagan harus diisi',
                ]
            ],
        ];
    }

    public static function jenisSurat(): array
    {
        return [
            'nama_jenis' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Surat harus diisi',
                ]
            ],
            'kode_jenis' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kode Jenis harus diisi',
                ]
            ],
        ];
    }
}
