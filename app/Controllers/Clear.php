<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Clear extends BaseController
{
    public function index()
    {
        $data = [
            'headtitle' => 'E-Surat',
            'title' => 'Hapus Data',
            'title_view' => 'Hapus Data',
            'isi' => 'backup/v_index_delete',
            'url' => "/clear"
        ];
        return view('layout/v_wrapper', $data);
    }
    public function basmit()
    {
        // query delete ba
        $this->db->table('berita_acara')
            ->where('PihakPertama', "1")
            ->delete();
        // delete
        $files = glob('doc/smit/ba/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Berita Acara Berhasil Dihapus');
    }
    public function nrsmit()
    {
        // query delete nr
        $this->db->table('notulen_rapat')
            ->where('Menyetujui', "1")
            ->delete();
        // delete
        $files = glob('doc/smit/nr/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Notulen Rapat Berhasil Dihapus');
    }
    public function spsmit()
    {
        // query delete sp3
        $this->db->table('sp3')
            ->where('dari', "1")
            ->delete();
        // delete
        $files = glob('doc/smit/sp3/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data SP3 Berhasil Dihapus');
    }
    public function spksmit()
    {
        // query delete spk
        $this->db->table('spk')
            ->where('id_menyetujui', "1")
            ->delete();
        // delete
        $files = glob('doc/smit/spk/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data SPK Berhasil Dihapus');
    }
    public function wosmit()
    {
        // query delete wo
        $this->db->table('work_order')
            ->where('PihakPertama', "1")
            ->delete();
        // delete
        $files = glob('doc/smit/wo/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Work Order Berhasil Dihapus');
    }

    public function pcsmit()
    {
        // query delete pc
        $this->db->table('project_charter')
            ->where('PihakPertama', "1")
            ->delete();
        // delete
        $files = glob('doc/smit/pc/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Project Charter Berhasil Dihapus');
    }
    public function pkssmit()
    {
        // query delete pks
        $this->db->table('pks')
            ->where('PihakPertama', "1")
            ->delete();
        // delete
        $files = glob('doc/smit/pks/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Perjanjian Kerjasama Berhasil Dihapus');
    }
    public function fpstismit()
    {
        // query delete fpsti
        $this->db->table('fpsti')
            ->where('PihakPertama', "1")
            ->delete();
        // delete
        $files = glob('doc/smit/fpsti/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data FPSTI Berhasil Dihapus');
    }
    public function smit()
    {
        $surat = ['ba', 'nr', 'sp3', 'spk', 'wo', 'pc', 'pks', 'fpsti'];
        // all files
        foreach ($surat as $value) {
            $files = glob('doc/smit/' . $value  . '/*'); // get all file names
            foreach ($files as $file) { // iterate files
                if (is_file($file)) {
                    unlink($file); // delete file
                }
            }
        }
        // query delete nr
        $this->db->table('notulen_rapat')
            ->where('Menyetujui', "1")
            ->delete();
        // query delete sp3
        $this->db->table('sp3')
            ->where('dari', "1")
            ->delete();
        // query delete sp3
        $this->db->table('spk')
            ->where('id_menyetujui', "1")
            ->delete();
        $arr_table = ['berita_acara', 'work_order', 'project_charter', 'pks', 'fpsti'];
        // query delete ba, wo, pc, pks, fpsti
        foreach ($arr_table as $value) {
            $this->db->table($value)
                ->where('PihakPertama', "1")
                ->delete();
        }
        return redirect()->to('/clear')->with('pesan', 'Data Sr. Manager IT Berhasil Dihapus');
    }
    public function baitprgs()
    {
        // query delete
        $this->db->table('berita_acara')
            ->where('PihakPertama', "2")
            ->delete();
        // delete
        $files = glob('doc/itprgs/ba/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Berita Acara Berhasil Dihapus');
    }
    // nr it prgs
    public function nritprgs()
    {
        // query delete nr
        $this->db->table('notulen_rapat')
            ->where('Menyetujui', "2")
            ->delete();
        // delete
        $files = glob('doc/itprgs/nr/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Notulen Rapat Berhasil Dihapus');
    }
    public function spitprgs()
    {
        // query delete sp3
        $this->db->table('sp3')
            ->where('dari', "2")
            ->delete();
        // delete
        $files = glob('doc/itprgs/sp3/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data SP3 Berhasil Dihapus');
    }
    public function spkitprgs()
    {
        // query delete sp3
        $this->db->table('spk')
            ->where('id_menyetujui', "2")
            ->delete();
        // delete
        $files = glob('doc/itprgs/spk/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data SPK Berhasil Dihapus');
    }
    public function woitprgs()
    {
        // query delete
        $this->db->table('work_order')
            ->where('PihakPertama', "2")
            ->delete();
        // delete
        $files = glob('doc/itprgs/wo/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Work Order Berhasil Dihapus');
    }
    public function pcitprgs()
    {
        // query delete
        $this->db->table('project_charter')
            ->where('PihakPertama', "2")
            ->delete();
        // delete
        $files = glob('doc/itprgs/pc/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Project Charter Berhasil Dihapus');
    }
    public function pksitprgs()
    {
        // query delete
        $this->db->table('pks')
            ->where('PihakPertama', "2")
            ->delete();
        // delete
        $files = glob('doc/itprgs/pks/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Perjanjian Kerjasama Berhasil Dihapus');
    }
    public function fpstiitprgs()
    {
        // query delete
        $this->db->table('fpsti')
            ->where('PihakPertama', "2")
            ->delete();
        // delete
        $files = glob('doc/itprgs/fpsti/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data FPSTI Berhasil Dihapus');
    }
    public function itprgs()
    {
        $surat = ['ba', 'nr', 'sp3', 'spk', 'wo', 'pc', 'pks', 'fpsti'];
        // all files
        foreach ($surat as $value) {
            $files = glob('doc/itprgs/' . $value  . '/*'); // get all file names
            foreach ($files as $file) { // iterate files
                if (is_file($file)) {
                    unlink($file); // delete file
                }
            }
        }
        // query delete nr
        $this->db->table('notulen_rapat')
            ->where('Menyetujui', "2")
            ->delete();
        // query delete sp3
        $this->db->table('sp3')
            ->where('dari', "2")
            ->delete();
        // query delete spk
        $this->db->table('spk')
            ->where('id_menyetujui', "2")
            ->delete();
        $arr_table = ['berita_acara', 'work_order', 'project_charter', 'pks', 'fpsti'];
        // query delete ba, wo, pc, pks, fpsti
        foreach ($arr_table as $value) {
            $this->db->table($value)
                ->where('PihakPertama', "2")
                ->delete();
        }
        return redirect()->to('/clear')->with('pesan', 'Data Manager IT PRGS Berhasil Dihapus');
    }

    public function baitbusol()
    {
        // query delete
        $this->db->table('berita_acara')
            ->where('PihakPertama', "3")
            ->delete();
        // delete
        $files = glob('doc/itbusol/ba/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Berita Acara Berhasil Dihapus');
    }
    // nr it prgs
    public function nritbusol()
    {
        // query delete nr
        $this->db->table('notulen_rapat')
            ->where('Menyetujui', "3")
            ->delete();
        // delete
        $files = glob('doc/itbusol/nr/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Notulen Rapat Berhasil Dihapus');
    }
    public function spitbusol()
    {
        // query delete sp3
        $this->db->table('sp3')
            ->where('dari', "3")
            ->delete();
        // delete
        $files = glob('doc/itbusol/sp3/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data SP3 Berhasil Dihapus');
    }
    public function spkitbusol()
    {
        // query delete sp3
        $this->db->table('spk')
            ->where('id_menyetujui', "3")
            ->delete();
        // delete
        $files = glob('doc/itbusol/spk/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data SPK Berhasil Dihapus');
    }
    public function woitbusol()
    {
        // query delete
        $this->db->table('work_order')
            ->where('PihakPertama', "3")
            ->delete();
        // delete
        $files = glob('doc/itbusol/wo/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Work Order Berhasil Dihapus');
    }
    public function pcitbusol()
    {
        // query delete
        $this->db->table('project_charter')
            ->where('PihakPertama', "3")
            ->delete();
        // delete
        $files = glob('doc/itbusol/pc/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Project Charter Berhasil Dihapus');
    }
    public function pksitbusol()
    {
        // query delete
        $this->db->table('pks')
            ->where('PihakPertama', "3")
            ->delete();
        // delete
        $files = glob('doc/itbusol/pks/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data Perjanjian Kerjasama Berhasil Dihapus');
    }
    public function fpstiitbusol()
    {
        // query delete
        $this->db->table('fpsti')
            ->where('PihakPertama', "3")
            ->delete();
        // delete
        $files = glob('doc/itbusol/fpsti/*'); // get all file names
        foreach ($files as $file) { // iterate files
            if (is_file($file)) {
                unlink($file); // delete file
            }
        }
        return redirect()->to('/clear')->with('pesan', 'Data FPSTI Berhasil Dihapus');
    }
    public function itbusol()
    {
        $surat = ['ba', 'nr', 'sp3', 'spk', 'wo', 'pc', 'pks', 'fpsti'];
        // all files
        foreach ($surat as $value) {
            $files = glob('doc/itbusol/' . $value  . '/*'); // get all file names
            foreach ($files as $file) { // iterate files
                if (is_file($file)) {
                    unlink($file); // delete file
                }
            }
        }
        // query delete nr
        $this->db->table('notulen_rapat')
            ->where('Menyetujui', "3")
            ->delete();
        // query delete sp3
        $this->db->table('sp3')
            ->where('dari', "3")
            ->delete();
        // query delete spk
        $this->db->table('spk')
            ->where('id_menyetujui', "3")
            ->delete();
        $arr_table = ['berita_acara', 'work_order', 'project_charter', 'pks', 'fpsti'];
        // query delete ba, wo, pc, pks, fpsti
        foreach ($arr_table as $value) {
            $this->db->table($value)
                ->where('PihakPertama', "3")
                ->delete();
        }

        return redirect()->to('/clear')->with('pesan', 'Data Manager IT Bussines Solution Berhasil Dihapus');
    }
    public function all()
    {
        // smit
        $surat = ['ba', 'nr', 'sp3', 'spk', 'wo', 'pc', 'pks', 'fpsti'];
        // all files
        foreach ($surat as $value) {
            $files = glob('doc/smit/' . $value  . '/*'); // get all file names
            foreach ($files as $file) { // iterate files
                if (is_file($file)) {
                    unlink($file); // delete file
                }
            }
        }
        // it prgs
        // all files
        foreach ($surat as $value) {
            $files = glob('doc/itprgs/' . $value  . '/*'); // get all file names
            foreach ($files as $file) { // iterate files
                if (is_file($file)) {
                    unlink($file); // delete file
                }
            }
        }
        // it busol
        // all files
        foreach ($surat as $value) {
            $files = glob('doc/itbusol/' . $value  . '/*'); // get all file names
            foreach ($files as $file) { // iterate files
                if (is_file($file)) {
                    unlink($file); // delete file
                }
            }
        }
        // truncate all data
        $this->db->table('berita_acara')->truncate();
        $this->db->table('notulen_rapat')->truncate();
        $this->db->table('sp3')->truncate();
        $this->db->table('spk')->truncate();
        $this->db->table('work_order')->truncate();
        $this->db->table('project_charter')->truncate();
        $this->db->table('pks')->truncate();
        $this->db->table('fpsti')->truncate();
        return redirect()->to('/clear')->with('pesan', 'Semua Data Manager Berhasil Dihapus');
    }
}
