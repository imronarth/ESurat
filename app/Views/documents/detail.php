<section class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="box">
                <?php foreach ($berita as $b) : ?>
                    <div class="box-header">
                        <a href="<?= site_url($prefix); ?>" class="fa fa-chevron-circle-left" style="font-size: 15px;"> Kembali</a>
                        <h4 class="card-title"><?= esc($label) ?> Nomor <?= esc($b[$key] ?? ''); ?></h4>
                        <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                    </div>
                    <div class="box-body">
                        <?php $tgl = new DateTime($b['tanggal']); ?>
                        <p class="card-text"><b>No Surat : </b><?= esc($b[$key] ?? ''); ?></p>
                        <p class="card-text"><b>Tanggal : </b><?= $tgl->format('d F Y'); ?></p>
                        <?php if ($type === 'sp') : ?>
                            <?php foreach (['dari_nama' => 'Dari', 'ditujukan_nama' => 'Ditujukan', 'gl_account' => 'GL Account',
                                'po' => 'PO', 'sa' => 'SA', 'cost_ctr' => 'Cost Center', 'no_kontrak' => 'No Kontrak',
                                'inf_byr' => 'Untuk Pembayaran', 'user_sp3' => 'Vendor', 'hc_give' => 'Hardcopy Diserahkan'] as $field => $caption) : ?>
                                <p class="card-text"><b><?= esc($caption) ?> : </b><?= esc($b[$field] ?? '') ?></p>
                            <?php endforeach ?>
                            <p class="card-text"><b>Jumlah : </b><?= esc($b['currency'] . ' ' . $b['tot_sp3']) ?></p>
                        <?php else : ?>
                        <p class="card-text"><b><?= esc($senderLabel) ?> : </b><?= esc($b[$sender] ?? ''); ?></p>
                        <p class="card-text"><b><?= esc($recipientLabel) ?> : </b><?= esc($b[$recipient] ?? ''); ?></p>
                        <p class="card-text"><b>Perihal : </b><?= esc($b['perihal'] ?? ''); ?></p>
                        <?php if ($type === 'spk') : ?>
                            <p class="card-text"><b>Nominal : </b><?= esc($b['currency'] . ' ' . $b['nominal']) ?></p>
                        <?php endif ?>
                        <?php endif ?>
                        <p class="card-text"><b>PIC : </b><?= esc($b['pic'] ?? ''); ?></p>
                        <p class="card-text"><b>Lampiran : </b><?= esc($b['lampiran'] ?? ''); ?></p>
                        <p class="card-text"><b>Keterangan : </b><?= esc($b['keterangan'] ?? ''); ?></p>
                        <p class="card-text"><b>Dokumen : </b><?= esc($b['dokumen'] ?? ''); ?></p>
                    </div>
                    <?php if (session('hak_akses') == 'Admin') : ?>
                        <div class="box-footer">
                            <div class="pull-left">
                                <a href="<?= site_url($prefix . '/edit/') . $b[$key]; ?>" class="btn btn-warning">Edit Data</a>
                            </div>
                            <div class="pull-right">
                                <?php if ($b['dokumen'] != "") : ?>
                                    <a href="<?= site_url($prefix . '/deldoc/') . $b[$key]; ?>" class="btn bg-purple hapus-lampiran">Hapus Dokumen</a>
                                <?php endif; ?>
                                <a href="<?= site_url($prefix . '/delete/') . $b[$key]; ?>" class="btn btn-danger tombol-hapus">Batal Nomor</a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (session('hak_akses') == 'User') : ?>
                        <div class="box-footer">
                            <div class="pull-left">
                                <a href="<?= site_url($prefix . '/edit/') . $b[$key]; ?>" class="btn btn-warning">Edit Data</a>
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
