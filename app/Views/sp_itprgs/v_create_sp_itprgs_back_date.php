<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Form Tambah Surat Proses Permintaan Pembayaran Back Date</b></h3>
                    <p class="help-block"><b>Input dengan tanda <span style="color: red;">*</span> wajib diisi</b></p>
                </div>
                <?php if (!isset($bag_org[1])) : ?>
                    <div class="alert alert-warning">Bagan organisasi pengirim atau penerima SP3 belum tersedia. Hubungi administrator.</div>
                <?php else : ?>
                <!-- form start -->
                <form action="<?= site_url('sp_itprgs/savebd'); ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    <?= csrf_field(); ?>
                    <div class="box-body">
                        <!-- input hidden -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="custom" name="custom">
                        </div>
                        <!-- hidden -->
                        <input type="hidden" name="id_surat" value="3">
                        <input type="hidden" name="id_jns_srt" value="2">
                        <input type="hidden" name="dari" value="2">
                        <input type="hidden" name="ditujukan" value="4">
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
                        <!-- GL Acoount -->
                        <div class="form-group <?= ($validation->hasError('gl_account')) ? 'has-error' : ''; ?>">
                            <label for="gl_account" class="col-sm-2 col-form-label">GL Account<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="gl_account" name="gl_account" value="<?= old('gl_account'); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('gl_account'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- PO -->
                        <div class="form-group">
                            <label for="po" class="col-sm-2 col-form-label">Purchase Order</label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="po" name="po" value="<?= old('po'); ?>">
                            </div>
                        </div>
                        <!-- SA -->
                        <div class="form-group <?= ($validation->hasError('sa')) ? 'has-error' : ''; ?>">
                            <label for="sa" class="col-sm-2 col-form-label">SA<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="sa" name="sa" value="<?= old('sa'); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('sa'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- Cost Center -->
                        <div class="form-group <?= ($validation->hasError('cost_ctr')) ? 'has-error' : ''; ?>">
                            <label for="cost_ctr" class="col-sm-2 col-form-label">Cost Center<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="cost_ctr" name="cost_ctr" value="<?= old('cost_ctr'); ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('cost_ctr'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- No Kontrak -->
                        <div class="form-group">
                            <label for="no_kontrak" class="col-sm-2 col-form-label">No Kontrak</label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="no_kontrak" name="no_kontrak" value="<?= old('no_kontrak'); ?>">
                            </div>
                        </div>
                        <!-- Ditujukan -->
                        <div class="form-group">
                            <label for="ditujukantext" class="col-sm-2 col-form-label">Ditujukan<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="40" type="text" class="form-control" id="ditujukantext" name="ditujukantext" value="<?= $bag_org[1]['nama_bagan']; ?>" readonly>
                            </div>
                        </div>
                        <!-- Dari -->
                        <div class="form-group">
                            <label for="daritext" class="col-sm-2 col-form-label">Dari<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="40" type="text" class="form-control" id="daritext" name="daritext" value="<?= $bag_org[0]['nama_bagan']; ?>" readonly>
                            </div>
                        </div>
                        <!-- Untuk Pembayaran -->
                        <div class="form-group <?= $validation->getError('inf_byr') ? 'has-error' : ''; ?>">
                            <label for="inf_byr" class="col-sm-2 col-form-label">Untuk Pembayaran<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <textarea maxlength="400" name="inf_byr" id="inf_byr" cols="40" rows="5" class="form-control" style="resize:none"><?= old('inf_byr'); ?></textarea>
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('inf_byr'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- User -->
                        <div class="form-group <?= ($validation->hasError('user')) ? 'has-error' : ''; ?>">
                            <label for="user" class="col-sm-2 col-form-label">Vendor<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="100" type="text" class="form-control" id="user" name="user" value="<?= old('user'); ?>">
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
                                <input maxlength="255" type="text" class="form-control" id="pic" name="pic" autocomplete="off" list="val_pic" value="<?= old('pic', (session('hak_akses') == 'User') ? userLogin()->nama_user : ''); ?>">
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
                                <textarea maxlength="400" name="lampiran" id="lampiran" cols="40" rows="5" class="form-control" style="resize:none"><?= old('lampiran'); ?></textarea>
                            </div>
                        </div>
                        <!-- keterangan -->
                        <div class="form-group">
                            <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                            <div class="col-sm-10">
                                <textarea maxlength="400" name="keterangan" id="keterangan" cols="40" rows="3" class="form-control" style="resize:none"><?= old('keterangan'); ?></textarea>
                            </div>
                        </div>
                        <!-- tanggal diserahkan -->
                        <div class="form-group">
                            <label for="hc_give" class="col-sm-2 col-form-label">Tanggal Penyerahan</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" id="hc_give" name="hc_give" value="<?= old('hc_give'); ?>">
                            </div>
                            <div class="invalid-feedback help-block">
                                <?= $validation->getError('jumlah'); ?>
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
                            <a href="/sp_itprgs" class="btn bg-maroon"><i class="fa fa-chevron-circle-left"></i> Kembali ke Daftar</a>
                        </div>
                        <div class="pull-right">
                            <button type="submit" class="btn btn-primary" onclick="return confirm('Apakah Data yang Dimasukkan Sudah Benar?')">Tambah Data <i class="fa fa-save"></i></button>
                        </div>
                    </div>
                </form>
                <?php endif; ?>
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