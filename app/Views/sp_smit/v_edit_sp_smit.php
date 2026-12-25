<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Form Ubah Surat Permintaan Proses Pembayaran</b></h3>
                    <p class="help-block"><b>Input dengan tanda <span style="color: red;">*</span> wajib diisi</b></p>
                </div>
                <!-- form start -->
                <form action="/sp_smit/update/<?= $sp3['no_sp3']; ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    <?= csrf_field(); ?>
                    <!-- input text -->
                    <div class="box-body">
                        <!-- input hidden -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="custom" name="custom">
                        </div>
                        <!-- no sp3 -->
                        <div class="form-group <?= ($validation->hasError('no_sp3')) ? 'has-error' : ''; ?>">
                            <label for="no_sp3" class="col-sm-2 col-form-label">No SP3<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="40" type="text" class="form-control" id="no_sp3" name="no_sp3" value="<?= old('no_sp3', $sp3['no_sp3']); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('no_sp3'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- hidden -->
                        <input type="hidden" name="namadokumen" value="<?= $sp3['dokumen']; ?>">
                        <input type="hidden" name="id" value="<?= $sp3['id']; ?>">
                        <!-- tanggal -->
                        <div class="form-group <?= ($validation->hasError('tanggal')) ? 'has-error' : ''; ?>">
                            <label for="tanggal" class="col-sm-2 col-form-label">Tanggal<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= old('tanggal', $sp3['tanggal']); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('tanggal'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- GL Acoount -->
                        <div class="form-group <?= ($validation->hasError('gl_account')) ? 'has-error' : ''; ?>">
                            <label for="gl_account" class="col-sm-2 col-form-label">GL Account<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="gl_account" name="gl_account" value="<?= old('gl_account', $sp3['gl_account']); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('gl_account'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- PO -->
                        <div class="form-group">
                            <label for="" class="col-sm-2 col-form-label">Purchase Order</label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="po" name="po" value="<?= old('po', $sp3['po']); ?>">
                            </div>
                        </div>
                        <!-- SA -->
                        <div class="form-group <?= ($validation->hasError('sa')) ? 'has-error' : ''; ?>">
                            <label for="sa" class="col-sm-2 col-form-label">SA<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="sa" name="sa" value="<?= old('sa', $sp3['sa']); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('sa'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- Cost Center -->
                        <div class="form-group <?= ($validation->hasError('cost_ctr')) ? 'has-error' : ''; ?>">
                            <label for="" class="col-sm-2 col-form-label">Cost Center<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="cost_ctr" name="cost_ctr" value="<?= old('cost_ctr', $sp3['cost_ctr']); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('cost_ctr'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- No Kontrak -->
                        <div class="form-group">
                            <label for="no_kontrak" class="col-sm-2 col-form-label">No Kontrak</label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="no_kontrak" name="no_kontrak" value="<?= old('no_kontrak', $sp3['no_kontrak']); ?>">
                            </div>
                        </div>
                        <!-- Ditujukan -->
                        <div class="form-group">
                            <label for="ditujukantext" class="col-sm-2 col-form-label">Ditujukan<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="40" type="text" class="form-control" id="ditujukantext" name="ditujukantext" value="<?= old('ditujukantext', $sp3['ditujukan_nama']); ?>" readonly>
                            </div>
                        </div>
                        <!-- Dari -->
                        <div class="form-group">
                            <label for="daritext" class="col-sm-2 col-form-label">Dari<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="40" type="text" class="form-control" id="daritext" name="daritext" value="<?= old('daritext', $sp3['dari_nama']); ?>" readonly>
                            </div>
                        </div>
                        <!-- Untuk Pembayaran -->
                        <div class="form-group <?= $validation->getError('inf_byr') ? 'has-error' : ''; ?>">
                            <label for="inf_byr" class="col-sm-2 col-form-label">Untuk Pembayaran<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <textarea maxlength="400" name="inf_byr" id="inf_byr" cols="40" rows="5" class="form-control" style="resize:none"><?= old('inf_byr', $sp3['inf_byr']); ?></textarea>
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('inf_byr'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- User -->
                        <div class="form-group <?= ($validation->hasError('user')) ? 'has-error' : ''; ?>">
                            <label for="user" class="col-sm-2 col-form-label">Vendor<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="100" type="text" class="form-control" id="user" name="user" value="<?= old('user', $sp3['user_sp3']); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('user'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- Jumlah -->
                        <div class="form-group <?= ($validation->hasError('jumlah')) ? 'has-error' : ''; ?>">
                            <label for="jumlah" class="col-sm-2 col-form-label">Jumlah Pembayaran<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <div class="input-group" style="width: 100%;">
                                    <div class=" input-group-btn" style="width: 15%;">
                                        <select class="form-control" name="currency_jumlah">
                                            <option value="IDR" <?= old('currency_jumlah', $sp3['currency']) == "IDR" ? 'selected' : ''; ?>>IDR</option>
                                            <option value="USD" <?= old('currency_jumlah', $sp3['currency']) == "USD" ? 'selected' : ''; ?>>USD</option>
                                        </select>
                                    </div>
                                    <input autocomplete="off" maxlength="100" type="text" class="form-control" id="jumlah" name="jumlah" value="<?= old('jumlah', $sp3['tot_sp3']); ?>">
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
                                <input maxlength="255" type="text" class="form-control" autocomplete="off" list="val_pic" id="pic" name="pic" value="<?= old('pic', $sp3['pic']); ?>">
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
                                <textarea maxlength="400" name="lampiran" id="lampiran" cols="40" rows="5" class="form-control" style="resize:none"><?= old('lampiran', $sp3['lampiran']); ?></textarea>
                            </div>
                        </div>
                        <!-- keterangan -->
                        <div class="form-group">
                            <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                            <div class="col-sm-10">
                                <textarea maxlength="400" name="keterangan" id="keterangan" cols="40" rows="3" class="form-control" style="resize:none"><?= old('keterangan', $sp3['keterangan']); ?></textarea>
                            </div>
                        </div>
                        <!-- tanggal diserahkan -->
                        <div class="form-group">
                            <label for="hc_give" class="col-sm-2 col-form-label">Tanggal Penyerahan</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" id="hc_give" name="hc_give" value="<?= old('hc_give', $sp3['hc_give']); ?>">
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
                                    <p class="help-block">
                                        <b>File ektensi .pdf (max 6MB). </b>
                                        <?php if (!empty($sp3['dokumen'])) : ?>
                                            <b>| File Sebelumnya : </b> <a target="_blank" rel="noopener noreferrer" href="<?= base_url() . '/doc/smit/sp3/' . $sp3['dokumen']; ?>"><?= $sp3['dokumen']; ?></a>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <div class="pull-left">
                            <a href="/sp_smit" class="btn bg-maroon"><i class="fa fa-chevron-circle-left"></i> Kembali ke Daftar</a>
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

<script>
    $(document).ready(function() {
        $('#jumlah').mask('#.##0', {
            reverse: true
        });
    });
</script>