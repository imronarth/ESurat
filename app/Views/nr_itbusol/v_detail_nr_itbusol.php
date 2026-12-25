<section class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="box">
                <?php foreach ($notulen as $n) : ?>
                    <div class="box-header">
                        <a href="<?= site_url(); ?>nr_itbusol" class="fa fa-chevron-circle-left" style="font-size: 15px;"> Kembali</a>
                        <h4 class="card-title">Notulen Rapat Nomor <?= $n['No_Surat']; ?></h4>
                        <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                    </div>
                    <div class="box-body">
                        <?php $tgl = new DateTime($n['Tanggal']); ?>
                        <p class="card-text"><b>No Surat : </b><?= $n['No_Surat']; ?></p>
                        <p class="card-text"><b>Tanggal : </b><?= $tgl->format('d F Y'); ?></p>
                        <p class="card-text"><b>Menyetujui : </b><?= $n['setuju_nama']; ?></p>
                        <p class="card-text"><b>Ditujukan : </b><?= $n['Ditujukan']; ?></p>
                        <p class="card-text"><b>PIC : </b><?= $n['pic']; ?></p>
                        <p class="card-text"><b>Perihal : </b><?= $n['Perihal']; ?></p>
                        <p class="card-text"><b>Keterangan : </b><?= $n['Keterangan']; ?></p>
                        <p class="card-text"><b>Lampiran : </b><?= $n['Lampiran']; ?></p>
                        <p class="card-text"><b>Dokumen : </b><?= $n['dokumen']; ?></p>
                    </div>
                    <?php if (session('hak_akses') == 'Admin') : ?>
                        <div class="box-footer">
                            <div class="pull-left">
                                <a href="<?= site_url('/nr_itbusol/edit/') . $n['No_Surat']; ?>" class="btn btn-warning">Edit Data</a>
                            </div>
                            <div class="pull-right">
                                <?php if ($n['dokumen'] != "") : ?>
                                    <a href="<?= site_url('/nr_itbusol/deldoc/') . $n['No_Surat']; ?>" class="btn bg-purple hapus-lampiran">Hapus Dokumen</a>
                                <?php endif; ?>
                                <a href="<?= site_url('/nr_itbusol/delete/') . $n['No_Surat']; ?>" class="btn btn-danger tombol-hapus">Batal Nomor</a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (session('hak_akses') == 'User') : ?>
                        <div class="box-footer">
                            <div class="pull-left">
                                <a href="<?= site_url('/nr_itbusol/edit/') . $n['No_Surat']; ?>" class="btn btn-warning">Edit Data</a>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-6">
            <?php if ($n['dokumen'] != "") : ?>
                <div class="box">
                    <div class="box-body">
                        <h4>Dokumen</h4>
                        <iframe src="<?= base_url() . '/doc/itbusol/nr/' . $n['dokumen']; ?>" height="480px" width="100%" title="Iframe Example"></iframe>
                    </div>
                </div>
            <?php endif; ?>
        </div>
</section>