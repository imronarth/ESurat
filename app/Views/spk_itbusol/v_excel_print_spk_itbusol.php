<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-7">
            <!-- general form elements -->
            <?php if ($validation->hasError('tanggalawal')) : ?>
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert"><b>x</b></button>
                        <?= $validation->getError('tanggalawal'); ?>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($validation->hasError('tanggalakhir')) : ?>
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert"><b>x</b></button>
                        <?= $validation->getError('tanggalakhir'); ?>
                    </div>
                </div>
            <?php endif; ?>
            <div class="box box-primary mt-0">
                <!-- /.box-header -->
                <div class="box-header with-border">
                    <h3 class="box-title"><b>Download Excel Surat Perintah Kerja Manager IT Bussines Solution</b></h3>
                </div>
                <!-- form start -->
                <form action="<?= site_url('spk_itbusol/excel'); ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    <?= csrf_field(); ?>
                    <div class="box-body">
                        <!-- input hidden -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="custom" name="custom" value="">
                        </div>
                        <!-- tanggal -->
                        <div class="form-group">
                            <label class="col-sm-4 col-form-label">
                                <input type="radio" name="OptionValue" id="AllData" value="All" checked>
                                &ensp;All Data
                            </label>
                            <label class="col-sm-4 col-form-label">
                                <input type="radio" name="OptionValue" id="Tanggal" value="Tanggal">
                                &ensp; Berdasarkan Tanggal
                            </label>
                        </div>
                        <!-- Tanggal -->
                        <div class="form-group" id="divtanggal" style="display: none;">
                            <label class="col-sm-1 col-form-label" for="tanggalawal">Dari &ensp;</label>
                            <input type="date" class="d-inline" id="tanggalawal" name="tanggalawal">
                            <label class="col-form-label" for="tanggalakhir">&ensp; Sampai &ensp;</label>
                            <input type="date" class="d-inline" id="tanggalakhir" name="tanggalakhir">
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <div class="pull-left">
                            <a href="/spk_itbusol" class="btn bg-maroon"><i class="fa fa-chevron-circle-left"></i> Kembali</a>
                        </div>
                        <div class="pull-right">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Download Excel</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.box -->
        </div>
    </div>
</section>

<script>
    $('input[type=radio][name=OptionValue]').change(function(e) {
        if (this.value == 'All') {
            $('#divtanggal').hide();
        } else if (this.value == 'Tanggal') {
            $('#divtanggal').show();
        }
    });
</script>