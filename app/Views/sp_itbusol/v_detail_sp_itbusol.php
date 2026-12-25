<section class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="box">
                <div class="box-header">
                    <a href="<?= site_url('sp_itbusol'); ?>" class="fa fa-chevron-circle-left" style="font-size: 15px;"> Kembali</a>
                    <h4 class="card-title">Surat Proses Permintaan Pembayaran <?= $sp3['no_sp3']; ?></h4>
                    <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                </div>
                <div class="box-body">
                    <?php
                    $tgl = new DateTime($sp3['tanggal']);
                    if (!empty($sp3['hc_give'])) {
                        $tgl_serah = new DateTime($sp3['hc_give']);
                    }
                    ?>
                    <p class="card-text"><b>No SP3 : </b><?= $sp3['no_sp3']; ?></p>
                    <p class="Pcard-text"><b>Tanggal : </b><?= $tgl->format('d F Y'); ?></p>
                    <p class="card-text"><b>GL Account : </b><?= $sp3['gl_account']; ?></p>
                    <p class="card-text"><b>PO : </b><?= $sp3['po']; ?></p>
                    <p class="card-text"><b>SA : </b><?= $sp3['sa']; ?></p>
                    <p class="card-text"><b>Cost Center : </b><?= $sp3['cost_ctr']; ?></p>
                    <p class="card-text"><b>No Kontrak : </b><?= $sp3['no_kontrak']; ?></p>
                    <p class="card-text"><b>Ditujukan : </b><?= $sp3['ditujukan_nama']; ?></p>
                    <p class="card-text"><b>Dari : </b><?= $sp3['dari_nama']; ?></p>
                    <p class="card-text"><b>Untuk Pembayaran : </b><?= $sp3['inf_byr']; ?></p>
                    <p class="card-text"><b>Vendor : </b><?= $sp3['user_sp3']; ?></p>
                    <p class="card-text"><b>Jumlah Pembayaran : </b><?= $sp3['currency'] == 'USD' ? "$ " . number_format($sp3['tot_sp3'], 0, '.', ',') : "Rp. " . number_format($sp3['tot_sp3'], 2, ',', '.'); ?></p>
                    <p class="card-text"><b>PIC : </b><?= $sp3['pic']; ?></p>
                    <p class="card-text"><b>Lampiran : </b><?= $sp3['lampiran']; ?></p>
                    <p class="card-text"><b>Tanggal Hardcopy : </b><?= !empty($sp3['hc_give']) ? $tgl_serah->format('d F Y') : '' ?></p>
                    <p class="card-text"><b>Keterangan : </b><?= $sp3['keterangan']; ?></p>
                    <p class="card-text"><b>Dokumen : </b><?= $sp3['dokumen']; ?></p>
                </div>
                <?php if (session('hak_akses') == 'Admin') : ?>
                    <div class="box-footer">
                        <div class="pull-left">
                            <a href="<?= site_url('/sp_itbusol/edit/') . $sp3['no_sp3']; ?>" class="btn btn-warning">Edit Data</a>
                        </div>
                        <div class="pull-right">
                            <?php if ($sp3['dokumen'] != "") : ?>
                                <a href="<?= site_url('/sp_itbusol/deldoc/') . $sp3['no_sp3']; ?>" class="btn bg-purple hapus-lampiran">Hapus Dokumen</a>
                            <?php endif; ?>
                            <a href="<?= site_url('/sp_itbusol/delete/') . $sp3['no_sp3']; ?>" class="btn btn-danger tombol-hapus">Batal Nomor</a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (session('hak_akses') == 'User') : ?>
                    <div class="box-footer">
                        <div class="pull-left">
                            <a href="<?= site_url('/sp_itbusol/edit/') . $sp3['no_sp3']; ?>" class="btn btn-warning">Edit Data</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-6">
            <?php if ($sp3['dokumen'] != "") : ?>
                <div class="box">
                    <div class="box-body">
                        <h4>Dokumen</h4>
                        <iframe src="<?= base_url() . '/doc/itbusol/sp3/' . $sp3['dokumen']; ?>" height="540px" width="100%" title="Iframe Example"></iframe>
                    </div>
                </div>
            <?php endif; ?>
        </div>
</section>