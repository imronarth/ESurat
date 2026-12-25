<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Form Edit Profil</b></h3>
                    <p class="help-block"><b>Input dengan tanda <span style="color: red;">*</span> wajib diisi</b></p>
                    <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                </div>
                <!-- form start -->
                <form action="<?= site_url("profil/update/" . userLogin()->username); ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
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
                                <input maxlength="40" type="text" class="form-control" id="id_user" name="id_user" value="<?= userLogin()->id_user; ?>" readonly>
                            </div>
                        </div>
                        <!-- hidden foto -->
                        <input type="hidden" class="form-control" name="namafoto" value="<?= userLogin()->foto; ?>">
                        <!-- nama -->
                        <div class="form-group <?= ($validation->hasError('nama')) ? 'has-error' : ''; ?>">
                            <label for="nama" class="col-sm-2 col-form-label">Nama<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" name="nama" value="<?= userLogin()->nama_user; ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('nama'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- username -->
                        <div class="form-group <?= $validation->getError('username') ? 'has-error' : ''; ?>">
                            <label for="username" class="col-sm-2 col-form-label">Username<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="username" name="username" value="<?= userLogin()->username; ?>">
                                <div class="invalid-feedback help-block">
                                    <?= $validation->getError('username'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- Hak Akses -->
                        <div class="form-group">
                            <label for="hakakses" class="col-sm-2 col-form-label">Hak Akses<span style="color: red;">*</span></label>
                            <div class="col-sm-10">
                                <input maxlength="50" type="text" class="form-control" id="hakakses" name="hakakses" value="<?= userLogin()->hak_akses; ?>" readonly>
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
                                    <p class="help-block">
                                        <b>File ektensi .png/jpg/jpeg (max 2MB)</b>
                                        <b>| Foto Sebelumnya : </b> <a target="_blank" rel="noopener noreferrer" href="<?= base_url() . "/template/dist/img/" . userLogin()->foto; ?>"><?= userLogin()->foto; ?></a>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <div class="pull-left">
                                <button type="button" class="btn btn-warning btn-flat tombolubah">Ubah Password</button>
                            </div>
                            <div class="pull-right">
                                <a href="<?= site_url('home'); ?>" class="btn bg-maroon">Kembali</a>
                                <button type="submit" class="btn btn-primary" onclick="return confirm('Apakah Data yang Dimasukkan Sudah Benar?')">Ubah Data</button>
                            </div>
                        </div>
                </form>
            </div>
            <!-- /.box -->
        </div>
    </div>
</section>
<div class="viewModalUbah" style="display: none;"></div>


<script>
    $(document).ready(function() {
        $('.tombolubah').click(function(e) {
            e.preventDefault();
            $.ajax({
                url: "<?= site_url('profil/changepwd'); ?>",
                dataType: "json",
                success: function(response) {
                    $('.viewModalUbah').html(response.data).show();
                    $('#modalUbahProfil').modal('show');
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                }
            });
        });

    });
</script>