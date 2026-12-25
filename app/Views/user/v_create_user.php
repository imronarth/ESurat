<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Form Tambah User</b></h3>
                    <p class="help-block"><b>Input dengan tanda <span style="color: red;">*</span> wajib diisi</b></p>
                </div>
                <!-- form start -->
                <form action="<?= site_url('user/save'); ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    <?= csrf_field(); ?>
                    <div class="box-body">
                        <!-- input hidden -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="custom" name="custom">
                        </div>
                        <!-- nama -->
                        <div class="form-group <?= ($validation->hasError('nama')) ? 'has-error' : ''; ?>">
                            <label for="nama" class="col-sm-2 col-form-label">Nama<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input type="text" input maxlength="100" class="form-control" id="nama" name="nama" value="<?= old('nama'); ?>" autocomplete="off">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('nama'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- username -->
                        <div class="form-group <?= ($validation->hasError('username')) ? 'has-error' : ''; ?>">
                            <label for="username" class="col-sm-2 col-form-label">Username<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="20" type="text" class="form-control" id="username" name="username" value="<?= old('username'); ?>" autocomplete="off">
                                <?php if ($validation->hasError('username')) : ?>
                                    <div class="invalid-feedback help-block">
                                        <?= $validation->getError('username'); ?>
                                    </div>
                                <?php else : ?>
                                    <p class="help-block">Username Minimal 4 Karakter</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- password -->
                        <div class="form-group <?= $validation->getError('password') ? 'has-error' : ''; ?>">
                            <label for="password" class="col-sm-2 col-form-label">Password<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input type="password" class="form-control" id="password" name="password" value="<?= old('password'); ?>">
                                <?php if ($validation->hasError('password')) : ?>
                                    <div class="invalid-feedback help-block">
                                        <?= $validation->getError('password'); ?>
                                    </div>
                                <?php else : ?>
                                    <p class="help-block">Password Minimal 5 Karakter</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- Hak Akses -->
                        <div class="form-group <?= ($validation->hasError('hakakses')) ? 'has-error' : ''; ?>">
                            <label for="hakakses" class="col-sm-2 col-form-label">Hak Akses<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <select name="hakakses" id="hakakses" class="form-control">
                                    <option value="" disabled selected>Pilih Hak Akses</option>
                                    <?php foreach ($option as $o) : ?>
                                        <option value="<?= $o; ?>"><?= $o; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('hakakses'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- foto -->
                        <div class="form-group <?= ($validation->hasError('foto')) ? 'has-error' : ''; ?>">
                            <label for="foto" class="col-sm-2 col-form-label">Foto</label>
                            <div class="col-sm-10">
                                <div id="viewfoto"></div>
                                <input class="form-control" type="file" id="foto" name="foto">
                                <?php if ($validation->hasError('foto')) : ?>
                                    <div class="invalid-feedback help-block">
                                        <?= $validation->getError('foto'); ?>
                                    </div>
                                <?php else : ?>
                                    <p class="help-block"><b>File ektensi .png/jpg/jpeg (max 2MB)</b></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <div class="pull-left">
                                <a href="<?= site_url('user'); ?>" class="btn bg-maroon"><i class="fa fa-chevron-circle-left"></i> Kembali ke Daftar</a>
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