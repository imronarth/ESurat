<section class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="box">
                <?php foreach ($fpsti as $b) : ?>
                    <div class="box-header">
                        <a href="<?= site_url(); ?>fpsti_itbusol" class="fa fa-chevron-circle-left" style="font-size: 15px;"> Kembali</a>
                        <h4 class="card-title">Permintaan Sarana TI Nomor <?= $b['No_Surat']; ?></h4>
                        <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                    </div>
                    <div class="box-body">
                        <?php $tgl = new DateTime($b['Tanggal']); ?>
                        <p class="card-text"><b>No Surat : </b><?= $b['No_Surat']; ?></p>
                        <p class="card-text"><b>Tanggal : </b><?= $tgl->format('d F Y'); ?></p>
                        <p class="card-text"><b>Pihak Pertama : </b><?= $b['pihak_nama']; ?></p>
                        <p class="card-text"><b>Pihak Kedua : </b><?= $b['PihakKedua']; ?></p>
                        <p class="card-text"><b>Perihal : </b><?= $b['Perihal']; ?></p>
                        <p class="card-text"><b>PIC : </b><?= $b['pic']; ?></p>
                        <p class="card-text"><b>Lampiran : </b><?= $b['Lampiran']; ?></p>
                        <p class="card-text"><b>Keterangan : </b><?= $b['Keterangan']; ?></p>
                        <p class="card-text"><b>Dokumen : </b><?= $b['dokumen']; ?></p>
                    </div>
                    <?php if (session('hak_akses') == 'Admin') : ?>
                        <div class="box-footer">
                            <div class="pull-left">
                                <a href="<?= site_url('/fpsti_itbusol/edit/') . $b['No_Surat']; ?>" class="btn btn-warning">Edit Data</a>
                            </div>
                            <div class="pull-right">
                                <?php if ($b['dokumen'] != "") : ?>
                                    <a href="<?= site_url('/fpsti_itbusol/deldoc/') . $b['No_Surat']; ?>" class="btn bg-purple hapus-lampiran">Hapus Dokumen</a>
                                <?php endif; ?>
                                <a href="<?= site_url('/fpsti_itbusol/delete/') . $b['No_Surat']; ?>" class="btn btn-danger tombol-hapus">Batal Nomor</a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (session('hak_akses') == 'User') : ?>
                        <div class="box-footer">
                            <div class="pull-left">
                                <a href="<?= site_url('/fpsti_itbusol/edit/') . $b['No_Surat']; ?>" class="btn btn-warning">Edit Data</a>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-6">
            <?php if ($b['dokumen'] != "") : ?>
                <div class="box">
                    <div class="box-body">
                        <h4>Dokumen</h4>
                        <iframe src="<?= base_url() . '/doc/itbusol/fpsti/' . $b['dokumen']; ?>" height="480px" width="100%" title="Iframe Example"></iframe>
                    </div>
                </div>
            <?php endif; ?>
        </div>
</section>