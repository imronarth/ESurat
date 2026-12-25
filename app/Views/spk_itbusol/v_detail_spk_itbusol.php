<section class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="box">
                <div class="box-header">
                    <a href="<?= site_url(); ?>spk_itbusol" class="fa fa-chevron-circle-left" style="font-size: 15px;"> Kembali</a>
                    <h4 class="card-title">Surat Perintah Kerja Nomor <?= $spk['No_Surat']; ?></h4>
                    <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                </div>
                <div class="box-body">
                    <?php $tgl = new DateTime($spk['Tanggal']); ?>
                    <p class="card-text"><b>No Surat : </b><?= $spk['No_Surat']; ?></p>
                    <p class="card-text"><b>Tanggal : </b><?= $tgl->format('d F Y'); ?></p>
                    <p class="card-text"><b>Menyetujui : </b><?= $spk['Menyetujui']; ?></p>
                    <p class="card-text"><b>Ditujukan : </b><?= $spk['Ditujukan']; ?></p>
                    <p class="card-text"><b>Perihal : </b><?= $spk['Perihal']; ?></p>
                    <p class="card-text"><b>Nominal : </b><?= $spk['currency'] == 'USD' ? "$ " . number_format($spk['Nominal'], 0, '.', ',') : "Rp. " . number_format($spk['Nominal'], 2, ',', '.'); ?></p>
                    <p class="card-text"><b>PIC : </b><?= $spk['pic']; ?></p>
                    <p class="card-text"><b>Lampiran : </b><?= $spk['Lampiran']; ?></p>
                    <p class="card-text"><b>Keterangan : </b><?= $spk['Keterangan']; ?></p>
                    <p class="card-text"><b>Dokumen : </b><?= $spk['dokumen']; ?></p>
                </div>
                <?php if (session('hak_akses') == 'Admin') : ?>
                    <div class="box-footer">
                        <div class="pull-left">
                            <a href="<?= site_url('/spk_itbusol/edit/') . $spk['No_Surat']; ?>" class="btn btn-warning">Edit Data</a>
                        </div>
                        <div class="pull-right">
                            <?php if ($spk['dokumen'] != "") : ?>
                                <a href="<?= site_url('/spk_itbusol/deldoc/') . $spk['No_Surat']; ?>" class="btn bg-purple hapus-lampiran">Hapus Dokumen</a>
                            <?php endif; ?>
                            <a href="<?= site_url('/spk_itbusol/delete/') . $spk['No_Surat']; ?>" class="btn btn-danger tombol-hapus">Batal Nomor</a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (session('hak_akses') == 'User') : ?>
                    <div class="box-footer">
                        <div class="pull-left">
                            <a href="<?= site_url('/spk_itbusol/edit/') . $spk['No_Surat']; ?>" class="btn btn-warning">Edit Data</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-6">
            <?php if ($spk['dokumen'] != "") : ?>
                <div class="box">
                    <div class="box-body">
                        <h4>Dokumen</h4>
                        <iframe src="<?= base_url() . '/doc/itbusol/spk/' . $spk['dokumen']; ?>" height="480px" width="100%" title="Iframe Example"></iframe>
                    </div>
                </div>
            <?php endif; ?>
        </div>
</section>