<?php

namespace App\Validation;

final class DocumentRequest
{
    public static function create(string $type = 'ba'): array
    {
        $rules = [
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
        if (in_array($type, ['nr', 'spk'], true)) {
            unset($rules['pihakkedua']);
            $rules['ditujukan'] = ['rules' => 'required', 'errors' => ['required' => 'Ditujukan Harus Diisi']];
        }
        if ($type === 'spk' || $type === 'sp') {
            $rules['jumlah'] = ['rules' => 'required|regex_match[/^[0-9]+(?:\.[0-9]{3})*$/]', 'errors' => ['required' => 'Nominal Harus Diisi']];
            $rules['currency_jumlah'] = ['rules' => 'required|in_list[IDR,USD]'];
        }
        if ($type === 'sp') {
            unset($rules['pihakkedua'], $rules['perihal']);
            foreach (['inf_byr', 'user', 'gl_account', 'sa', 'cost_ctr'] as $field) {
                $rules[$field] = 'required';
            }
            $rules['hc_give'] = 'permit_empty|valid_date[Y-m-d]';
            $rules['currency_jumlah'] = 'required|in_list[1,2,IDR,USD]';
        }
        return $rules;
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

    public static function update(string $type = 'ba'): array
    {
        return [($type === 'sp' ? 'no_sp3' : 'no_surat') => [
            'rules' => 'required',
            'errors' => ['required' => 'No Surat Harus Diisi'],
        ]] + self::create($type);
    }

    public static function renumber(string $type = 'ba'): array
    {
        $table = \Config\Documents::TYPES[$type][1];
        $rules = self::update($type);
        $key = $type === 'sp' ? 'no_sp3' : 'no_surat';
        $rules[$key]['rules'] .= "|is_unique[$table.$key]";
        $rules[$key]['errors']['is_unique'] = 'No Surat Sudah Ada';
        return $rules;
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
