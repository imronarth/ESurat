<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Form Ubah User</b></h3>
                    <p class="help-block"><b>Input dengan tanda <span style="color: red;">*</span> wajib diisi</b></p>
                </div>
                <!-- form start -->
                <form action="/user/update/<?= $user['username']; ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    <?= csrf_field(); ?>
                    <!-- input text -->
                    <div class="box-body">
                        <!-- custom -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="custom" name="custom" value="<?= old('tanggal'); ?>">
                        </div>
                        <!-- id -->
                        <div class="form-group">
                            <label for="id_user" class="col-sm-2 col-form-label">Id User<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="40" type="text" class="form-control" id="id_user" name="id_user" value="<?= $user['id_user']; ?>" readonly>
                            </div>
                        </div>
                        <!-- hidden foto -->
                        <input type="hidden" class="form-control" name="namafoto" value="<?= $user['foto']; ?>">
                        <!-- nama -->
                        <div class="form-group <?= ($validation->hasError('nama')) ? 'has-error' : ''; ?>">
                            <label for="nama" class="col-sm-2 col-form-label">Nama<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" name="nama" value="<?= $user['nama_user']; ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('nama'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- username -->
                        <div class="form-group <?= $validation->getError('username') ? 'has-error' : ''; ?>">
                            <label for="username" class="col-sm-2 col-form-label">Username<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="username" name="username" value="<?= $user['username']; ?>">
                                <?php if ($validation->hasError('username')) : ?>
                                    <div class="invalid-feedback help-block">
                                        <?= $validation->getError('username'); ?>
                                    </div>
                                <?php else : ?>
                                    <p class="help-block">Username Minimal 5 Karakter</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- Hak Akses -->
                        <div class="form-group">
                            <label for="hakakses" class="col-sm-2 col-form-label">Hak Akses<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <select name="hakakses" id="hakakses" class="form-control">
                                    <?php foreach ($option as $o) : ?>
                                        <option <?= ($user['hak_akses'] == $o) ? 'selected' : '' ?> value="<?= $o; ?>"><?= $o; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback help-block">

                                </div>
                            </div>
                        </div>
                        <!-- foto -->
                        <div class="form-group <?= ($validation->hasError('foto')) ? 'has-error' : ''; ?>">
                            <label for="foto" class="col-sm-2 col-form-label">Foto</label>
                            <div class="col-sm-10">
                                <div id="viewfoto"></div>
                                <input class="form-control" type="file" id="foto" name="foto" accept="image/*">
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
                                <a href="/user" class="btn bg-maroon"><i class="fa fa-chevron-circle-left"></i> Kembali ke Daftar</a>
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