<section class="content">
    <div class="row">
        <div class="box">
            <div class="box-header">
                <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
            </div>
            <div class="box-body">
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="box box-danger box-solid">
                        <div class="box-header with-border">
                            <div class="user-block">
                                <img class="img-circle" src="<?= base_url(); ?>/template/dist/img/user.png" alt="User Image">
                                <span class="username">Data Sr. Manager IT</span>
                                <span class="description" style="color: white;">Hapus Semua Data</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/trash.png" alt="Photo">
                            <form action="<?= site_url('clear/basmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block" id="submitFormBASMIT">Berita Acara</button>
                            </form>
                            <form action="<?= site_url('clear/nrsmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block" id="submitFormNRSMIT">Notulen Rapat</button>
                            </form>
                            <form action="<?= site_url('clear/spsmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block" id="submitFormSPSMIT">Surat Proses Permintaan Pembayaran</button>
                            </form>
                            <form action="<?= site_url('clear/spksmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block" id="submitFormALLSMIT">Surat Perintah Kerja</button>
                            </form>
                            <form action="<?= site_url('clear/wosmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">Work Order</button>
                            </form>
                            <form action="<?= site_url('clear/pcsmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">Project Charter</button>
                            </form>
                            <form action="<?= site_url('clear/pkssmit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">Perjanjian Kerjasama</button>
                            </form>
                            <form action="<?= site_url('clear/fpstismit') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">FPSTI</button>
                            </form>

                        </div>
                        <!-- /.box-body -->
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="box box-danger box-solid">
                        <div class="box-header with-border">
                            <div class="user-block">
                                <img class="img-circle" src="<?= base_url(); ?>/template/dist/img/user.png" alt="User Image">
                                <span class="username">Data Manager IT PRGS</span>
                                <span class="description" style="color: white;">File Download ZIP</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/trash.png" alt="Photo">
                            <form action="<?= site_url('clear/baitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block" id="submitFormBAPRGS">Berita Acara</button>
                            </form>
                            <form action="<?= site_url('clear/nritprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block" id="submitFormNRPRGS">Notulen Rapat</button>
                            </form>
                            <form action="<?= site_url('clear/spitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block" id="submitFormSPPRGS">Surat Proses Permintaan Pembayaran</button>
                            </form>
                            <form action="<?= site_url('clear/spkitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block" id="submitFormALLITPRGS">Surat Perintah Kerja</button>
                            </form>
                            <form action="<?= site_url('clear/woitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">Work Order</button>
                            </form>
                            <form action="<?= site_url('clear/pcitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">Project Charter</button>
                            </form>
                            <form action="<?= site_url('clear/pksitprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">Perjanjian Kerjasama</button>
                            </form>
                            <form action="<?= site_url('clear/fpstiitprgs') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">FPSTI</button>
                            </form>
                        </div>
                        <!-- /.box-body -->
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="box box-danger box-solid">
                        <div class="box-header with-border">
                            <div class="user-block">
                                <img class="img-circle" src="<?= base_url(); ?>/template/dist/img/user.png" alt="User Image">
                                <span class="username">Data Manager IT Busol</span>
                                <span class="description" style="color: white;">File Download ZIP</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/trash.png" alt="Photo">
                            <form action="<?= site_url('clear/baitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block" id="submitFormBABusol">Berita Acara</button>
                            </form>
                            <form action="<?= site_url('clear/nritbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block" id="submitFormNRBusol">Notulen Rapat</button>
                            </form>
                            <form action="<?= site_url('clear/spitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block" id="submitFormSPBusol">Surat Proses Permintaan Pembayaran</button>
                            </form>
                            <form action="<?= site_url('clear/spitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block" id="submitFormALLITBUSOL">Surat Perintah Kerja</button>
                            </form>
                            <form action="<?= site_url('clear/woitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">Work Order</button>
                            </form>
                            <form action="<?= site_url('clear/pcitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">Project Charter</button>
                            </form>
                            <form action="<?= site_url('clear/pksitbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">Perjanjian Kerjasama</button>
                            </form>
                            <form action="<?= site_url('clear/fpstiitbusol') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block" onclick="return confirm('Apakah Anda Yakin Untuk Menghapus?')">FPSTI</button>
                            </form>
                        </div>
                        <!-- /.box-body -->
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="box box-danger box-solid">
                        <div class="box-header with-border">
                            <div class="user-block">
                                <img class="img-circle" src="<?= base_url(); ?>/template/dist/img/usermulti.png" alt="User Image">
                                <span class="username">Semua Data</span>
                                <span class="description" style="color: white;">File Download ZIP</span>
                            </div>
                            <!-- /.user-block -->
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <img class="img-responsive pad" src="<?= base_url(); ?>/template/dist/img/trash.png" alt="Photo">
                            <form action="<?= site_url('clear/smit') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-red-active btn-block" id="submitFormSMIT">Senior Manager IT</button>
                            </form>
                            <form action="<?= site_url('clear/itprgs') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-blue-gradient btn-block" id="submitFormPRGS">Manager IT PRGS</button>
                            </form>
                            <form action="<?= site_url('clear/itbusol') ?>" method="POST" style="margin-bottom: 5px;">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-olive btn-block" id="submitFormBusol">Manager IT Bussines Solutions</button>
                            </form>
                            <form action="<?= site_url('clear/all') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <button type="submit" class="btn bg-teal-active btn-block" id="submitFormALL">Semua Data Manager</button>
                            </form>
                        </div>
                        <!-- /.box-body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>