<section class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="box">
                <div class="box-header">
                    <a href="<?= site_url($prefix); ?>" class="fa fa-chevron-circle-left" style="font-size: 15px;"> Kembali</a>
                    <h4 class="card-title"><?= esc($label) ?> Nomor <?= esc($record[$key] ?? ''); ?></h4>
                    <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                </div>
                <div class="box-body">
                    <?php $tgl = new DateTime($record['tanggal']); ?>
                    <p class="card-text"><b>No Surat : </b><?= esc($record[$key] ?? ''); ?></p>
                    <p class="card-text"><b>Tanggal : </b><?= $tgl->format('d F Y'); ?></p>
                    <?php if ($type === 'sp') : ?>
                        <?php foreach (['dari_nama' => 'Dari', 'ditujukan_nama' => 'Ditujukan', 'gl_account' => 'GL Account',
                            'po' => 'PO', 'sa' => 'SA', 'cost_ctr' => 'Cost Center', 'no_kontrak' => 'No Kontrak',
                            'inf_byr' => 'Untuk Pembayaran', 'user_sp3' => 'Vendor', 'hc_give' => 'Hardcopy Diserahkan'] as $field => $caption) : ?>
                            <p class="card-text"><b><?= esc($caption) ?> : </b><?= esc($record[$field] ?? '') ?></p>
                        <?php endforeach ?>
                        <p class="card-text"><b>Jumlah : </b><?= esc($record['currency'] . ' ' . $record['tot_sp3']) ?></p>
                    <?php else : ?>
                        <p class="card-text"><b><?= esc($senderLabel) ?> : </b><?= esc($record[$sender] ?? ''); ?></p>
                        <p class="card-text"><b><?= esc($recipientLabel) ?> : </b><?= esc($record[$recipient] ?? ''); ?></p>
                        <p class="card-text"><b>Perihal : </b><?= esc($record['perihal'] ?? ''); ?></p>
                        <?php if ($type === 'spk') : ?>
                            <p class="card-text"><b>Nominal : </b><?= esc($record['currency'] . ' ' . $record['nominal']) ?></p>
                        <?php endif ?>
                    <?php endif ?>
                    <p class="card-text"><b>PIC : </b><?= esc($record['pic'] ?? ''); ?></p>
                    <p class="card-text"><b>Lampiran : </b><?= esc($record['lampiran'] ?? ''); ?></p>
                    <p class="card-text"><b>Keterangan : </b><?= esc($record['keterangan'] ?? ''); ?></p>
                    <p class="card-text"><b>Dokumen : </b><?= esc($record['dokumen'] ?? ''); ?></p>
                </div>
                <?php if (session('hak_akses') == 'Admin') : ?>
                    <div class="box-footer">
                        <div class="pull-left">
                            <a href="<?= site_url($prefix . '/edit/') . esc($record[$key], 'attr'); ?>" class="btn btn-warning">Edit Data</a>
                        </div>
                        <div class="pull-right">
                            <?php if ($record['dokumen'] != "") : ?>
                                <a href="<?= site_url($prefix . '/deldoc/') . esc($record[$key], 'attr'); ?>" class="btn bg-purple hapus-lampiran">Hapus Dokumen</a>
                            <?php endif; ?>
                            <a href="<?= site_url($prefix . '/delete/') . esc($record[$key], 'attr'); ?>" class="btn btn-danger tombol-hapus">Batal Nomor</a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (session('hak_akses') == 'User') : ?>
                    <div class="box-footer">
                        <div class="pull-left">
                            <a href="<?= site_url($prefix . '/edit/') . esc($record[$key], 'attr'); ?>" class="btn btn-warning">Edit Data</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-6">
            <?php if ($record['dokumen'] != "") : ?>
                <div class="box">
                    <div class="box-body">
                        <h4>Dokumen</h4>
                        <iframe src="<?= esc(base_url($folder . '/' . $record['dokumen']), 'attr'); ?>" height="480px" width="100%" title="Iframe Example"></iframe>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
