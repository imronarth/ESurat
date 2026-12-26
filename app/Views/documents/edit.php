<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Form Ubah <?= esc($label) ?></b></h3>
                    <p class="help-block"><b>Input dengan tanda <span style="color: red;">*</span> wajib diisi</b></p>
                </div>
                <!-- form start -->
                <form action="<?= site_url($prefix . '/update/' . $berita[$key]); ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    <?= csrf_field(); ?>
                    <!-- input text -->
                    <div class="box-body">
                        <!-- custom -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="custom" name="custom" value="<?= old('tanggal'); ?>">
                        </div>
                        <!-- no surat -->
                        <div class="form-group <?= ($validation->hasError($key)) ? 'has-error' : ''; ?>">
                            <label for="<?= esc($key) ?>" class="col-sm-2 col-form-label">No Surat<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="40" type="text" class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= old($key, esc($berita[$key] ?? '')); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError($key); ?>
                                </div>
                            </div>
                        </div>
                        <!-- hidden nama pdf -->
                        <!-- tanggal -->
                        <div class="form-group <?= ($validation->hasError('tanggal')) ? 'has-error' : ''; ?>">
                            <label for="tanggal" class="col-sm-2 col-form-label">Tanggal<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= old('tanggal', esc($berita['tanggal'] ?? '')); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('tanggal'); ?>
                                </div>
                            </div>
                        </div>
                        <?php if ($type === 'sp') : ?>
                            <?= view('documents/payment') ?>
                        <?php else : ?>
                        <?= field_text('pihakpertama', ['label' => $senderLabel, 'readonly' => 'readonly',
                            'value' => $berita[$sender] ?? $namapihak1['nama_bagan'] ?? '']) ?>
                        <?= field_text($recipient, ['label' => $recipientLabel, 'maxlength' => 50, 'required' => true,
                            'value' => $berita[$recipient] ?? '']) ?>
                        <!-- perihal -->
                        <div class="form-group <?= ($validation->hasError('perihal')) ? 'has-error' : ''; ?>">
                            <label for="perihal" class="col-sm-2 col-form-label">Perihal<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="300" type="text" class="form-control" name="perihal" value="<?= old('perihal', esc($berita['perihal'] ?? '')); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('perihal'); ?>
                                </div>
                            </div>
                        </div>
                        <?php if ($type === 'spk') : ?>
                            <?= view('documents/amount') ?>
                        <?php endif ?>
                        <?php endif ?>
                        <!-- PIC -->
                        <div class="form-group <?= ($validation->hasError('pic')) ? 'has-error' : ''; ?>">
                            <label for="pic" class="col-sm-2 col-form-label">PIC<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="100" type="text" class="form-control" name="pic" value="<?= old('pic', esc($berita['pic'] ?? '')); ?>" autocomplete="off" list="val_pic">
                                <datalist id="val_pic">
                                    <?php foreach ($ket as $k) : ?>
                                        <option value="<?= $k["nama_user"]; ?>">
                                        <?php endforeach; ?>
                                </datalist>
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('pic'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- Lampiran -->
                        <div class="form-group">
                            <label for="lampiran" class="col-sm-2 col-form-label">Lampiran</label>
                            <div class="col-sm-10">
                                <textarea maxlength="400" name="lampiran" id="lampiran" cols="40" rows="3" class="form-control" style="resize:none"><?= old('lampiran', esc($berita['lampiran'] ?? '')); ?></textarea>
                            </div>
                        </div>
                        <!-- Keterangan -->
                        <div class="form-group">
                            <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                            <div class="col-sm-10">
                                <textarea maxlength="400" name="keterangan" id="keterangan" cols="40" rows="3" class="form-control" style="resize:none"><?= old('keterangan', esc($berita['keterangan'] ?? '')); ?></textarea>
                            </div>
                        </div>
                        <!-- dokumen -->
                        <div class="form-group <?= ($validation->hasError('dokumen')) ? 'has-error' : ''; ?>">
                            <label for="dokumen" class="col-sm-2 col-form-label">Dokumen</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="file" name="dokumen" accept="application/pdf">
                                <?php if ($validation->hasError('dokumen')) : ?>
                                    <div class="invalid-feedback help-block">
                                        <?= $validation->getError('dokumen'); ?>
                                    </div>
                                <?php else : ?>
                                    <p class="help-block">
                                        <b>File ektensi .pdf (max 6MB). </b>
                                        <?php if (!empty($berita['dokumen'])) : ?>
                                            <b>| File Sebelumnya : </b> <a target="_blank" rel="noopener noreferrer" href="<?= base_url() . '/' . $folder . '/' . $berita['dokumen']; ?>"><?= $berita['dokumen']; ?></a>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <div class="pull-left">
                            <a href="<?= site_url($prefix) ?>" class="btn bg-maroon"><i class="fa fa-chevron-circle-left"></i> Kembali ke Daftar</a>
                        </div>
                        <div class="pull-right">
                            <button type="submit" class="btn btn-primary" onclick="return confirm('Apakah Data yang Dimasukkan Sudah Benar?')">Simpan <i class="fa fa-save"></i></button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.box -->
        </div>
    </div>
</section>
