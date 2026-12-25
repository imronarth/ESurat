<section class="content">
    <div class="row">
        <div class="box">
            <div class="box-header">

            </div>
            <div class="box-body">
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="box box-primary box-solid">
                        <div class="box-header with-border">
                            <div class="user-block">
                                <img class="img-circle" src="<?= base_url(); ?>/template/dist/img/user.png" alt="User Image">
                                <span class="username">Excel Sr. Manager IT</span>
                                <span class="description" style="color: white;">File Excel BA, NR, SP3, SPK</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/excel.png" alt="Photo">
                            <form action="<?= site_url('excel/smit') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">Download</button>
                            </form>
                        </div>
                        <!-- /.box-body -->
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="box box-primary box-solid">
                        <div class="box-header with-border">
                            <div class="user-block">
                                <img class="img-circle" src="<?= base_url(); ?>/template/dist/img/user.png" alt="User Image">
                                <span class="username">Excel Manager IT PRGS</span>
                                <span class="description" style="color: white;">File Excel BA, NR, SP3, SPK</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/excel.png" alt="Photo">
                            <form action="<?= site_url('excel/itprgs') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">Download</button>
                            </form>
                        </div>
                        <!-- /.box-body -->
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="box box-primary box-solid">
                        <div class="box-header with-border">
                            <div class="user-block">
                                <img class="img-circle" src="<?= base_url(); ?>/template/dist/img/user.png" alt="User Image">
                                <span class="username">Excel Manager IT Busol</span>
                                <span class="description" style="color: white;">File Excel BA, NR, SP3, SPK</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/excel.png" alt="Photo">
                            <form action="<?= site_url('excel/itbusol') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">Download</button>
                            </form>
                        </div>
                        <!-- /.box-body -->
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="box box-primary box-solid">
                        <div class="box-header with-border">
                            <div class="user-block">
                                <img class="img-circle" src="<?= base_url(); ?>/template/dist/img/usermulti.png" alt="User Image">
                                <span class="username">Semua Manager</span>
                                <span class="description" style="color: white;">File Excel BA, NR, SP3, SPK</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/zip.png" alt="Photo">
                            <form action="<?= site_url('excel/all') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">Download</button>
                            </form>
                        </div>
                        <!-- /.box-body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>