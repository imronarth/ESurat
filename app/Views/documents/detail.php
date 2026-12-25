<section class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="box">
                <?php foreach ($berita as $b) : ?>
                    <div class="box-header">
                        <a href="<?= site_url($prefix); ?>" class="fa fa-chevron-circle-left" style="font-size: 15px;"> Kembali</a>
                        <h4 class="card-title">Berita Acara Nomor <?= esc($b['No_Surat'] ?? ''); ?></h4>
                        <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                    </div>
                    <div class="box-body">
                        <?php $tgl = new DateTime($b['Tanggal']); ?>
                        <p class="card-text"><b>No Surat : </b><?= esc($b['No_Surat'] ?? ''); ?></p>
                        <p class="card-text"><b>Tanggal : </b><?= $tgl->format('d F Y'); ?></p>
                        <p class="card-text"><b>Pihak Pertama : </b><?= esc($b['pihak_nama'] ?? ''); ?></p>
                        <p class="card-text"><b>Pihak Kedua : </b><?= esc($b['PihakKedua'] ?? ''); ?></p>
                        <p class="card-text"><b>Perihal : </b><?= esc($b['Perihal'] ?? ''); ?></p>
                        <p class="card-text"><b>PIC : </b><?= esc($b['pic'] ?? ''); ?></p>
                        <p class="card-text"><b>Lampiran : </b><?= esc($b['Lampiran'] ?? ''); ?></p>
                        <p class="card-text"><b>Keterangan : </b><?= esc($b['Keterangan'] ?? ''); ?></p>
                        <p class="card-text"><b>Dokumen : </b><?= esc($b['dokumen'] ?? ''); ?></p>
                    </div>
                    <?php if (session('hak_akses') == 'Admin') : ?>
                        <div class="box-footer">
                            <div class="pull-left">
                                <a href="<?= site_url($prefix . '/edit/') . $b['No_Surat']; ?>" class="btn btn-warning">Edit Data</a>
                            </div>
                            <div class="pull-right">
                                <?php if ($b['dokumen'] != "") : ?>
                                    <a href="<?= site_url($prefix . '/deldoc/') . $b['No_Surat']; ?>" class="btn bg-purple hapus-lampiran">Hapus Dokumen</a>
                                <?php endif; ?>
                                <a href="<?= site_url($prefix . '/delete/') . $b['No_Surat']; ?>" class="btn btn-danger tombol-hapus">Batal Nomor</a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (session('hak_akses') == 'User') : ?>
                        <div class="box-footer">
                            <div class="pull-left">
                                <a href="<?= site_url($prefix . '/edit/') . $b['No_Surat']; ?>" class="btn btn-warning">Edit Data</a>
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
                        <iframe src="<?= base_url() . '/' . $folder . '/' . $b['dokumen']; ?>" height="480px" width="100%" title="Iframe Example"></iframe>
                    </div>
                </div>
            <?php endif; ?>
        </div>
</section>
