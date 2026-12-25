<?php

namespace App\Validation;

final class DocumentRequest
{
    public static function create(): array
    {
        return [
            'tanggal' => [
                'rules' => config('Validation')->date['rules'],
                'errors' => [
                    'required' => 'Tanggal Harus Diisi'
                ]
            ],
            'pihakkedua' => [
                'rules' => 'required|max_length[50]',
                'errors' => [
                    'required' => 'Pihak Kedua Harus Diisi'
                ]
            ],
            'perihal' => [
                'rules' => 'required|max_length[300]',
                'errors' => [
                    'required' => 'Perihal Harus Diisi'
                ]
            ],
            'pic' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => 'PIC Harus Diisi'
                ]
            ],
            'dokumen' => [
                'rules' => config('Validation')->pdf['rules'],
                'errors' => [
                    'ext_in' => 'Format file harus .pdf',
                    'mime_in' => 'Format file harus .pdf',
                    'max_size' => 'File tidak boleh diatas 6MB'
                ]
            ]
        ];
    }

    public static function export(): array
    {
        return [
            'tanggalawal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal Awal Harus Diisi'
                ]
            ],
            'tanggalakhir' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal Akhir Harus Diisi'
                ]
            ],
        ];
    }

    public static function update(): array
    {
        return [
            'no_surat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No Surat Harus Diisi'
                ]
            ],
        ] + self::create();
    }

    public static function renumber(): array
    {
        return [
            'no_surat' => [
                'rules' => 'required|is_unique[berita_acara.No_Surat]',
                'errors' => [
                    'required' => 'No Surat Harus Diisi',
                    'is_unique' => 'No Surat Sudah Ada'
                ]
            ],
        ] + self::create();
    }

    public static function multiple(): array
    {
        return [
            'lampiran' => [
                'rules' => config('Validation')->excel['rules'],
                'errors' => [
                    'uploaded' => 'Excel harus diupload terlebih dahulu',
                    'ext_in' => 'Format file harus .xls atau xlsx',
                ]
            ]
        ];
    }
}
