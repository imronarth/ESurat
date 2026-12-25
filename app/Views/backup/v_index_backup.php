<section class="content">
    <div class="row">
        <div class="box">
            <div class="box-header">
                <div class="flash_dokumen" data-flashdata="<?= session()->getFlashdata('dokumen'); ?>"></div>
            </div>
            <div class="box-body">
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="box box-primary box-solid">
                        <div class="box-header with-border">
                            <div class="user-block">
                                <img class="img-circle" src="<?= base_url(); ?>/template/dist/img/user.png" alt="User Image">
                                <span class="username">Sr. Manager IT</span>
                                <span class="description" style="color: white;">File Download ZIP</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/pdf.png" alt="Photo">
                            <form action="<?= site_url('dokumen/basmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block">Berita Acara</button>
                            </form>
                            <form action="<?= site_url('dokumen/nrsmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block">Notulen Rapat</button>
                            </form>
                            <form action="<?= site_url('dokumen/spsmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block">Surat Proses Permintaan Pembayaran</button>
                            </form>
                            <form action="<?= site_url('dokumen/spksmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">Surat Perintah Kerja</button>
                            </form>
                            <form action="<?= site_url('dokumen/wosmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block">Work Order</button>
                            </form>
                            <form action="<?= site_url('dokumen/pcsmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block">Project Charter</button>
                            </form>
                            <form action="<?= site_url('dokumen/pkssmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block">Perjanjian Kerjasama</button>
                            </form>
                            <form action="<?= site_url('dokumen/fpstismit') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">FPSTI</button>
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
                                <span class="username">Manager IT PRGS</span>
                                <span class="description" style="color: white;">File Download ZIP</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/pdf.png" alt="Photo">
                            <form action="<?= site_url('dokumen/baitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block">Berita Acara</button>
                            </form>
                            <form action="<?= site_url('dokumen/nritprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block">Notulen Rapat</button>
                            </form>
                            <form action="<?= site_url('dokumen/spitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block">Surat Proses Permintaan Pembayaran</button>
                            </form>
                            <form action="<?= site_url('dokumen/spkitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">Surat Perintah Kerja</button>
                            </form>
                            <form action="<?= site_url('dokumen/woitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block">Work Order</button>
                            </form>
                            <form action="<?= site_url('dokumen/pcitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block">Project Charter</button>
                            </form>
                            <form action="<?= site_url('dokumen/pksitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block">Perjanjian Kerjasama</button>
                            </form>
                            <form action="<?= site_url('dokumen/fpstiitprgs') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">FPSTI</button>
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
                                <span class="username">Manager IT Busol</span>
                                <span class="description" style="color: white;">File Download ZIP</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/pdf.png" alt="Photo">
                            <form action="<?= site_url('dokumen/baitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block">Berita Acara</button>
                            </form>
                            <form action="<?= site_url('dokumen/nritbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block">Notulen Rapat</button>
                            </form>
                            <form action="<?= site_url('dokumen/spitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block">Surat Proses Permintaan Pembayaran</button>
                            </form>
                            <form action="<?= site_url('dokumen/spkitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">Surat Perintah Kerja</button>
                            </form>
                            <form action="<?= site_url('dokumen/woitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block">Work Order</button>
                            </form>
                            <form action="<?= site_url('dokumen/pcitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block">Project Charter</button>
                            </form>
                            <form action="<?= site_url('dokumen/pksitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block">Perjanjian Kerjasama</button>
                            </form>
                            <form action="<?= site_url('dokumen/fpstiitbusol') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">FPSTI</button>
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
                                <span class="username">Semua Dokumen</span>
                                <span class="description" style="color: white;">File Download ZIP</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/zip.png" alt="Photo">
                            <form action="<?= site_url('dokumen/smit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block">Senior Manager IT</button>
                            </form>
                            <form action="<?= site_url('dokumen/itprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block">Manager IT PRGS</button>
                            </form>
                            <form action="<?= site_url('dokumen/itbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block">Manager IT Bussines Solutions</button>
                            </form>
                            <form action="<?= site_url('dokumen/all') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block">Semua Dokumen Manager</button>
                            </form>
                        </div>
                        <!-- /.box-body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>