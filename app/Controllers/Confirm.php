<?php

namespace App\Controllers;

class Confirm extends BaseController
{
    public function user(string $username)
    {
        return $this->page('user', 'Hapus pengguna', $username);
    }

    public function document(string $prefix, string $method, string $a, string $b, string $c)
    {
        $title = $method === 'delete' ? 'Batalkan nomor surat' : 'Hapus file dokumen';
        return $this->page($prefix, $title, "$a/$b/$c");
    }

    private function page(string $prefix, string $title, string $item)
    {
        return view('layout/v_wrapper', [
            'headtitle' => 'E-Surat', 'title' => $title, 'title_view' => $title,
            'isi' => 'documents/confirm', 'url' => '/' . $prefix, 'item' => $item,
        ]);
    }
}
