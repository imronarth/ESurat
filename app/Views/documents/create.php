<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Form <?= esc($title) ?></b></h3>
                    <p class="help-block"><b>Input dengan tanda <span style="color: red;">*</span> wajib diisi</b></p>
                </div>
                <?php if ($type === 'sp' && (!$payee || !$namapihak1)) : ?>
                    <div class="alert alert-warning">Bagan organisasi pengirim atau penerima SP3 belum tersedia. Hubungi administrator.</div>
                <?php else : ?>
                <?= field_open($prefix . ($backdate ? '/savebd' : '/save'), ['files' => true]) ?>
                    <div class="box-body">
                        <!-- input hidden -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="custom" name="custom" value="">
                        </div>
                        <?= field_date('tanggal', [
                            'label' => 'Tanggal', 'required' => true,
                            'min' => $min_date['Tanggal'] ?? '', 'max' => $max_date,
                        ]) ?>
                        <?php if ($type === 'sp') : ?>
                            <?= view('documents/payment') ?>
                        <?php else : ?>
                        <?= field_text('pihakpertama', ['label' => $senderLabel, 'readonly' => 'readonly',
                            'value' => $berita[$sender] ?? $namapihak1['nama_bagan'] ?? '']) ?>
                        <?= field_text($recipient, ['label' => $recipientLabel, 'maxlength' => 50, 'required' => true,
                            'value' => $berita[$recipient] ?? '']) ?>
                        <!-- perihal -->
                        <?= field_text('perihal', ['label' => 'Perihal', 'maxlength' => 300, 'required' => true]) ?>
                        <?php if ($type === 'spk') : ?>
                            <?= view('documents/amount') ?>
                        <?php endif ?>
                        <?php endif ?>
                        <!-- PIC -->
                        <div class="form-group <?= ($validation->hasError('pic')) ? 'has-error' : ''; ?>">
                            <label for="pic" class="col-sm-2 col-form-label">PIC<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="100" type="text" class="form-control" id="pic" name="pic" value="<?= old('pic',(session('hak_akses') == 'User')?userLogin()->nama_user:''); ?>" autocomplete="off" list="val_pic">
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
                                <textarea maxlength="400" name="lampiran" id="lampiran" cols="40" rows="3" class="form-control" style="resize:none"><?= old('lampiran'); ?></textarea>
                            </div>
                        </div>
                        <!-- Keterangan -->
                        <div class="form-group">
                            <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                            <div class="col-sm-10">
                                <textarea maxlength="400" name="keterangan" id="keterangan" cols="40" rows="3" class="form-control" style="resize:none"><?= old('keterangan'); ?></textarea>
                            </div>
                        </div>
                        <!-- dokumen -->
                        <div class="form-group <?= ($validation->hasError('dokumen')) ? 'has-error' : ''; ?>">
                            <label for="dokumen" class="col-sm-2 col-form-label">Dokumen</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="file" id="dokumen" name="dokumen" accept="application/pdf">
                                <?php if ($validation->hasError('dokumen')) : ?>
                                    <div class="invalid-feedback help-block">
                                        <?= $validation->getError('dokumen'); ?>
                                    </div>
                                <?php else : ?>
                                    <p class="help-block"><b>File ektensi .pdf (max 6MB)</b></p>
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
                            <button type="submit" class="btn btn-primary" onclick="return confirm('Apakah Data yang Dimasukkan Sudah Benar?')"><i class="fa fa-save"></i> Tambah Data</button>
                        </div>
                    </div>
                </form>
                <?php endif ?>
            </div>
            <!-- /.box -->
        </div>
    </div>
</section>
