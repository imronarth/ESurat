<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Form Tambah Permintaan Sarana TI Back Date</b></h3>
                    <p class="help-block"><b>Input dengan tanda <span style="color: red;">*</span> wajib diisi</b></p>
                </div>
                <!-- form start -->
                <form action="<?= site_url('fpsti_itbusol/savebd'); ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    <?= csrf_field(); ?>
                    <div class="box-body">
                        <!-- input hidden -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="custom" name="custom" value="">
                        </div>
                        <!-- hidden -->
                        <input type="hidden" name="id_surat" value="8">
                        <input type="hidden" name="id_jns_srt" value="1">
                        <input type="hidden" name="pihak1" value="3">
                        <!-- tanggal -->
                        <div class="form-group <?= ($validation->hasError('tanggal')) ? 'has-error' : ''; ?>">
                            <label for="tanggal" class="col-sm-2 col-form-label">Tanggal<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= old('tanggal'); ?>" min="<?= empty($min_date['Tanggal']) ? '' : $min_date['Tanggal']; ?>" max="<?= empty($max_date) ? '' : $max_date; ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('tanggal'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- pihak pertama -->
                        <div class="form-group">
                            <label for="pihakpertama" class="col-sm-2 col-form-label">Pihak Pertama<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="pihakpertama" name="pihakpertama" value="<?= $namapihak1['nama_bagan']; ?>" readonly>
                                <div class="invalid-feedback help-block">
                                </div>
                            </div>
                        </div>
                        <!-- pihak kedua -->
                        <div class="form-group <?= $validation->getError('pihakkedua') ? 'has-error' : ''; ?>">
                            <label for="pihakkedua" class="col-sm-2 col-form-label">Pihak Kedua<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="pihakkedua" name="pihakkedua" value="<?= old('pihakkedua'); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('pihakkedua'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- perihal -->
                        <div class="form-group <?= ($validation->hasError('perihal')) ? 'has-error' : ''; ?>">
                            <label for="perihal" class="col-sm-2 col-form-label">Perihal<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="300" type="text" class="form-control" id="perihal" name="perihal" value="<?= old('perihal'); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('perihal'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- pic -->
                        <div class="form-group <?= ($validation->hasError('pic')) ? 'has-error' : ''; ?>">
                            <label for="pic" class="col-sm-2 col-form-label">PIC<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="100" type="text" class="form-control" id="pic" name="pic" value="<?= old('pic', (session('hak_akses') == 'User') ? userLogin()->nama_user : ''); ?>" autocomplete="off" list="val_pic">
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
                        <!-- keterangan -->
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
                            <a href="/fpsti_itbusol" class="btn bg-maroon"><i class="fa fa-chevron-circle-left"></i> Kembali ke Daftar</a>
                        </div>
                        <div class="pull-right">
                            <button type="submit" class="btn btn-primary" onclick="return confirm('Apakah Data yang Dimasukkan Sudah Benar?')"><i class="fa fa-save"></i> Tambah Data</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.box -->
        </div>
    </div>
</section>