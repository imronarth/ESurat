<?php

namespace App\Controllers;

use App\Models\HomeModel;

class Home extends BaseController
{
    public function index()
    {
        $data = (new HomeModel())->summary();
        foreach ($data as $key => $count) {
            if (is_array($count)) {
                $data[$key] = array_values($count);
            }
        }
        return view('layout/v_wrapper', $data + [
            'headtitle' => 'R3-Number',
            'title' => 'Home',
            'title_view' => 'Home',
            'users' => $this->db->table('users')->where('deleted_at', null)->countAllResults(),
            'isi' => 'v_home',
            'url' => '/home',
        ]);
    }
}
