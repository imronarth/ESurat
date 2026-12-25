<?php

namespace App\Controllers;

use App\Models\HomeModel;

class Home extends BaseController
{
    protected $HomeModel;
    public function __construct()
    {
        $this->HomeModel = new HomeModel;
    }

    public function index()
    {
        // total surat
        $tot_surat = $this->HomeModel->totalDataTabel("berita_acara") + $this->HomeModel->totalDataTabel("notulen_rapat")
            + $this->HomeModel->totalDataTabel("sp3") + $this->HomeModel->totalDataTabel("spk") + $this->HomeModel->totalDataTabel("work_order")
            + $this->HomeModel->totalDataTabel("project_charter")  + $this->HomeModel->totalDataTabel("pks") + $this->HomeModel->totalDataTabel("fpsti");
        // surat upload
        $surat_up = $this->HomeModel->fileUp("berita_acara") + $this->HomeModel->fileUp("notulen_rapat")
            + $this->HomeModel->fileUp("spk") + $this->HomeModel->fileUp("sp3") + $this->HomeModel->fileUp("work_order")
            + $this->HomeModel->fileUp("project_charter") + $this->HomeModel->fileUp("pks") + $this->HomeModel->fileUp("fpsti");
        // jumlah user
        $user = $this->HomeModel->TotalUsers();
        // get data Smit
        $ba_smit = $this->db->table('berita_acara')->select('Lampiran')->where('PihakPertama', 1)->countAllResults();
        $nr_smit = $this->db->table('notulen_rapat')->select('Lampiran')->where('Menyetujui', 1)->countAllResults();
        $sp3_smit = $this->db->table('sp3')->select('dokumen')->where('dari', 1)->countAllResults();
        $spk_smit = $this->db->table('spk')->select('Lampiran')->where('id_menyetujui', 1)->countAllResults();
        $ba_smit_upl = $this->db->table('berita_acara')->select('dokumen')->where('PihakPertama', 1)->where('dokumen !=', '')->countAllResults();
        $nr_smit_upl = $this->db->table('notulen_rapat')->select('dokumen')->where('Menyetujui', 1)->where('dokumen !=', '')->countAllResults();
        $sp3_smit_upl = $this->db->table('sp3')->select('dokumen')->where('dari', 1)->where('dokumen !=', '')->countAllResults();
        $spk_smit_upl = $this->db->table('spk')->select('dokumen')->where('id_menyetujui', 1)->where('dokumen !=', '')->countAllResults();
        // get data smit 2
        $wo_smit = $this->db->table('work_order')->select('Lampiran')->where('PihakPertama', 1)->countAllResults();
        $wo_smit_upl = $this->db->table('work_order')->select('dokumen')->where('PihakPertama', 1)->where('dokumen !=', '')->countAllResults();
        $pc_smit = $this->db->table('project_charter')->select('Lampiran')->where('PihakPertama', 1)->countAllResults();
        $pc_smit_upl = $this->db->table('project_charter')->select('dokumen')->where('PihakPertama', 1)->where('dokumen !=', '')->countAllResults();
        $pks_smit = $this->db->table('pks')->select('Lampiran')->where('PihakPertama', 1)->countAllResults();
        $pks_smit_upl = $this->db->table('pks')->select('dokumen')->where('PihakPertama', 1)->where('dokumen !=', '')->countAllResults();
        $fpsti_smit = $this->db->table('fpsti')->select('Lampiran')->where('PihakPertama', 1)->countAllResults();
        $fpsti_smit_upl = $this->db->table('fpsti')->select('dokumen')->where('PihakPertama', 1)->where('dokumen !=', '')->countAllResults();
        $smp_smit = [$ba_smit, $nr_smit, $sp3_smit, $spk_smit, $wo_smit, $pc_smit, $pks_smit, $fpsti_smit];
        $upl_smit = [$ba_smit_upl, $nr_smit_upl, $sp3_smit_upl, $spk_smit_upl, $wo_smit_upl, $pc_smit_upl, $pks_smit_upl, $fpsti_smit_upl];

        // get data ITPRGS
        $ba_itprgs = $this->db->table('berita_acara')->select('Lampiran')->where('PihakPertama', 2)->countAllResults();
        $nr_itprgs = $this->db->table('notulen_rapat')->select('Lampiran')->where('Menyetujui', 2)->countAllResults();
        $sp3_itprgs = $this->db->table('sp3')->select('dokumen')->where('dari', 2)->countAllResults();
        $spk_itprgs = $this->db->table('spk')->select('Lampiran')->where('id_menyetujui', 2)->countAllResults();
        $ba_itprgs_upl = $this->db->table('berita_acara')->select('dokumen')->where('PihakPertama', 2)->where('dokumen !=', '')->countAllResults();
        $nr_itprgs_upl = $this->db->table('notulen_rapat')->select('dokumen')->where('Menyetujui', 2)->where('dokumen !=', '')->countAllResults();
        $sp3_itprgs_upl = $this->db->table('sp3')->select('dokumen')->where('dari', 2)->where('dokumen !=', '')->countAllResults();
        $spk_itprgs_upl = $this->db->table('spk')->select('dokumen')->where('id_menyetujui', 2)->where('dokumen !=', '')->countAllResults();
        // get data ITPRGS 2
        $wo_itprgs = $this->db->table('work_order')->select('Lampiran')->where('PihakPertama', 2)->countAllResults();
        $wo_itprgs_upl = $this->db->table('work_order')->select('dokumen')->where('PihakPertama', 2)->where('dokumen !=', '')->countAllResults();
        $pc_itprgs = $this->db->table('project_charter')->select('Lampiran')->where('PihakPertama', 2)->countAllResults();
        $pc_itprgs_upl = $this->db->table('project_charter')->select('dokumen')->where('PihakPertama', 2)->where('dokumen !=', '')->countAllResults();
        $pks_itprgs = $this->db->table('pks')->select('Lampiran')->where('PihakPertama', 2)->countAllResults();
        $pks_itprgs_upl = $this->db->table('pks')->select('dokumen')->where('PihakPertama', 2)->where('dokumen !=', '')->countAllResults();
        $fpsti_itprgs = $this->db->table('fpsti')->select('Lampiran')->where('PihakPertama', 2)->countAllResults();
        $fpsti_itprgs_upl = $this->db->table('fpsti')->select('dokumen')->where('PihakPertama', 2)->where('dokumen !=', '')->countAllResults();
        $smp_itprgs = [$ba_itprgs, $nr_itprgs, $sp3_itprgs, $spk_itprgs, $wo_itprgs, $pc_itprgs, $pks_itprgs, $fpsti_itprgs];
        $upl_itprgs = [$ba_itprgs_upl, $nr_itprgs_upl, $sp3_itprgs_upl, $spk_itprgs_upl, $wo_itprgs_upl, $pc_itprgs_upl, $pks_itprgs_upl, $fpsti_itprgs_upl];

        // get data IT Busol
        $ba_itbusol = $this->db->table('berita_acara')->select('Lampiran')->where('PihakPertama', 3)->countAllResults();
        $nr_itbusol = $this->db->table('notulen_rapat')->select('Lampiran')->where('Menyetujui', 3)->countAllResults();
        $sp3_itbusol = $this->db->table('sp3')->select('dokumen')->where('dari', 3)->countAllResults();
        $spk_itbusol = $this->db->table('spk')->select('Lampiran')->where('id_menyetujui', 3)->countAllResults();
        $ba_itbusol_upl = $this->db->table('berita_acara')->select('dokumen')->where('PihakPertama', 3)->where('dokumen !=', '')->countAllResults();
        $nr_itbusol_upl = $this->db->table('notulen_rapat')->select('dokumen')->where('Menyetujui', 3)->where('dokumen !=', '')->countAllResults();
        $sp3_itbusol_upl = $this->db->table('sp3')->select('dokumen')->where('dari', 3)->where('dokumen !=', '')->countAllResults();
        $spk_itbusol_upl = $this->db->table('spk')->select('dokumen')->where('id_menyetujui', 3)->where('dokumen !=', '')->countAllResults();
        // get data it busol 2
        $wo_itbusol = $this->db->table('work_order')->select('Lampiran')->where('PihakPertama', 3)->countAllResults();
        $wo_itbusol_upl = $this->db->table('work_order')->select('dokumen')->where('PihakPertama', 3)->where('dokumen !=', '')->countAllResults();
        $pc_itbusol = $this->db->table('project_charter')->select('Lampiran')->where('PihakPertama', 3)->countAllResults();
        $pc_itbusol_upl = $this->db->table('project_charter')->select('dokumen')->where('PihakPertama', 3)->where('dokumen !=', '')->countAllResults();
        $pks_itbusol = $this->db->table('pks')->select('Lampiran')->where('PihakPertama', 3)->countAllResults();
        $pks_itbusol_upl = $this->db->table('pks')->select('dokumen')->where('PihakPertama', 3)->where('dokumen !=', '')->countAllResults();
        $fpsti_itbusol = $this->db->table('fpsti')->select('Lampiran')->where('PihakPertama', 3)->countAllResults();
        $fpsti_itbusol_upl = $this->db->table('fpsti')->select('dokumen')->where('PihakPertama', 3)->where('dokumen !=', '')->countAllResults();
        $smp_itbusol = [$ba_itbusol, $nr_itbusol, $sp3_itbusol, $spk_itbusol, $wo_itbusol, $pc_itbusol, $pks_itbusol, $fpsti_itbusol];
        $upl_itbusol = [$ba_itbusol_upl, $nr_itbusol_upl, $sp3_itbusol_upl, $spk_itbusol_upl, $wo_itbusol_upl, $pc_itbusol_upl, $pks_itbusol_upl, $fpsti_itbusol_upl];

        $data = [
            'headtitle' => 'R3-Number',
            'title' => 'Home',
            'title_view' => 'Home',
            'tot_surat' => $tot_surat,
            'surat_up' => $surat_up,
            'users' => $user,
            'smp_smit' => $smp_smit,
            'upl_smit' => $upl_smit,
            'smp_itprgs' => $smp_itprgs,
            'upl_itprgs' => $upl_itprgs,
            'smp_itbusol' => $smp_itbusol,
            'upl_itbusol' => $upl_itbusol,
            'isi' => 'v_home',
            'url' => '/home'
        ];
        return view('layout/v_wrapper', $data);
    }
}
