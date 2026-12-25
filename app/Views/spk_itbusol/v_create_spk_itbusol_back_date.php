<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Form Tambah Surat Perintah Kerja Back Date</b></h3>
                    <p class="help-block"><b>Input dengan tanda <span style="color: red;">*</span> wajib diisi</b></p>
                </div>
                <!-- form start -->
                <form action="<?= site_url('spk_itbusol/savebd'); ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    <?= csrf_field(); ?>
                    <div class="box-body">
                        <!-- input hidden -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="custom" name="custom" value="">
                        </div>
                        <!-- hidden -->
                        <input type="hidden" name="id_surat" value="4">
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
                        <!-- Menyetujui -->
                        <div class="form-group">
                            <label for="menyetujui" class="col-sm-2 col-form-label">Menyetujui<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="menyetujui" name="menyetujui" value="<?= $namapihak1['nama_bagan']; ?>" readonly>
                                <div class="invalid-feedback help-block">
                                </div>
                            </div>
                        </div>
                        <!-- Ditujukan -->
                        <div class="form-group <?= ($validation->hasError('ditujukan')) ? 'has-error' : ''; ?>">
                            <label for="ditujukan" class="col-sm-2 col-form-label">Ditujukan<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="ditujukan" name="ditujukan" value="<?= old('ditujukan'); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('ditujukan'); ?>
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
                        <!-- Nominal -->
                        <div class="form-group <?= ($validation->hasError('jumlah')) ? 'has-error' : ''; ?>">
                            <label for="jumlah" class="col-sm-2 col-form-label">Nominal<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <div class="input-group" style="width: 100%;">
                                    <div class=" input-group-btn" style="width: 15%;">
                                        <select class="form-control" name="currency_jumlah">
                                            <option value="IDR" <?= old('currency_jumlah') == 'IDR' ? 'selected' : ''; ?>>IDR</option>
                                            <option value="USD" <?= old('currency_jumlah') == 'USD' ? 'selected' : ''; ?>>USD</option>
                                        </select>
                                    </div>
                                    <input autocomplete="off" maxlength="100" type="text" class="form-control" id="jumlah" name="jumlah" value="<?= old('jumlah'); ?>">
                                </div>
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('jumlah'); ?>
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
                            <a href="/spk_itbusol" class="btn bg-maroon"><i class="fa fa-chevron-circle-left"></i> Kembali ke Daftar</a>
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

<script>
    $(document).ready(function() {
        $('#jumlah').mask('#.##0', {
            reverse: true
        });
    });
</script>