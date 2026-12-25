<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Form Multiple Add Surat Proses Permintaan Pembayaran</b></h3>
                    <p>Template Excel <a href="<?= site_url('sp_smit/template_excel'); ?>">Download disini</a></p>
                </div>
                <div class="flash-kosong" data-flashdata="<?= session()->getFlashdata('error'); ?>"></div>
                <!-- form start -->
                <form action="<?= site_url('sp_itbusol/save_multiple'); ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    <?= csrf_field(); ?>
                    <div class="box-body">
                        <!-- input hidden -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="custom" name="custom" value="">
                        </div>
                        <!-- hidden -->
                        <input type="hidden" name="id_surat" value="3">
                        <input type="hidden" name="id_jns_srt" value="2">
                        <input type="hidden" name="dari" value="3">
                        <input type="hidden" name="ditujukan" value="4">
                        <!-- lampiran -->
                        <div class="form-group <?= ($validation->hasError('lampiran')) ? 'has-error' : ''; ?>">
                            <label for="lampiran" class="col-sm-2 col-form-label">File Excel</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="file" id="lampiran" name="lampiran" accept="application/.csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                                <?php if ($validation->hasError('lampiran')) : ?>
                                    <div class="invalid-feedback help-block">
                                        <?= $validation->getError('lampiran'); ?>
                                    </div>
                                <?php else : ?>
                                    <p class="help-block"><b>Excel harus sesuai dengan template, pastikan kolom mandatory wajib diisi, dan ber-ektensi .xls atau .xlsx</b></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <div class="pull-left">
                            <a href="/sp_itbusol" class="btn bg-maroon"><i class="fa fa-chevron-circle-left"></i> Kembali ke Daftar</a>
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