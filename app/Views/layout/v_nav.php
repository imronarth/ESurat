        <!-- Left side column. contains the sidebar -->
        <aside class="main-sidebar">
            <!-- sidebar: style can be found in sidebar.less -->
            <section class="sidebar">
                <!-- Sidebar user panel -->
                <div class="user-panel">
                    <div class="pull-left image">
                        <img src="<?= base_url() . "/template/dist/img/" . userLogin()->foto; ?>" class="img-circle" alt="User Image">
                    </div>
                    <div class="pull-left info">
                        <p><?= userLogin()->nama_user; ?></p>
                        <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                    </div>
                </div>
                <!-- sidebar menu: : style can be found in sidebar.less -->
                <ul class="sidebar-menu" data-widget="tree">
                    <li class="header">Main Navigation</li>
                    <!-- home -->
                    <li>
                        <a href="<?= site_url('/home'); ?>">
                            <i class="fa fa-home"></i> <span>Home</span>
                        </a>
                    </li>
                    <!-- SMIT -->
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-archive"></i> <span>Senior Manager IT</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="<?= site_url('ba_smit'); ?>"><i class="fa fa-envelope"></i> Berita Acara</a></li>
                            <li><a href="<?= site_url('nr_smit'); ?>"><i class="fa fa-envelope"></i> Notulen Rapat</a></li>
                            <li><a href="<?= site_url('sp_smit'); ?>"><i class="fa fa-envelope"></i> SP3</a></li>
                            <li><a href="<?= site_url('spk_smit'); ?>"><i class="fa fa-envelope"></i> SPK</a></li>
                            <li><a href="<?= site_url('wo_smit'); ?>"><i class="fa fa-map"></i> Work Order</a></li>
                            <li><a href="<?= site_url('pc_smit'); ?>"><i class="fa fa-map"></i> Project Charter</a></li>
                            <li><a href="<?= site_url('pks_smit'); ?>"><i class="fa fa-map"></i> Perjanjian Kerjasama</a></li>
                            <li><a href="<?= site_url('fpsti_smit'); ?>"><i class="fa fa-map"></i> FPSTI</a></li>
                        </ul>
                    </li>
                    <!-- ITPRGS -->
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-archive"></i> <span>Manager IT PRGS</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="<?= site_url('ba_itprgs'); ?>"><i class="fa fa-envelope"></i> Berita Acara</a></li>
                            <li><a href="<?= site_url('nr_itprgs'); ?>"><i class="fa fa-envelope"></i> Notulen Rapat</a></li>
                            <li><a href="<?= site_url('sp_itprgs'); ?>"><i class="fa fa-envelope"></i> SP3</a></li>
                            <li><a href="<?= site_url('spk_itprgs'); ?>"><i class="fa fa-envelope"></i> SPK</a></li>
                            <li><a href="<?= site_url('wo_itprgs'); ?>"><i class="fa fa-map"></i> Work Order</a></li>
                            <li><a href="<?= site_url('pc_itprgs'); ?>"><i class="fa fa-map"></i> Project Charter</a></li>
                            <li><a href="<?= site_url('pks_itprgs'); ?>"><i class="fa fa-map"></i> Perjanjian Kerjasama</a></li>
                            <li><a href="<?= site_url('fpsti_itprgs'); ?>"><i class="fa fa-map"></i> FPSTI</a></li>
                        </ul>
                    </li>
                    <!-- IT Bussines Solution -->
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-archive"></i> <span>Manager IT Busol</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="<?= site_url('ba_itbusol'); ?>"><i class="fa fa-envelope"></i> Berita Acara</a></li>
                            <li><a href="<?= site_url('nr_itbusol'); ?>"><i class="fa fa-envelope"></i> Notulen Rapat</a></li>
                            <li><a href="<?= site_url('sp_itbusol'); ?>"><i class="fa fa-envelope"></i> SP3</a></li>
                            <li><a href="<?= site_url('spk_itbusol'); ?>"><i class="fa fa-envelope"></i> SPK</a></li>
                            <li><a href="<?= site_url('wo_itbusol'); ?>"><i class="fa fa-map"></i> Work Order</a></li>
                            <li><a href="<?= site_url('pc_itbusol'); ?>"><i class="fa fa-map"></i> Project Charter</a></li>
                            <li><a href="<?= site_url('pks_itbusol'); ?>"><i class="fa fa-map"></i> Perjanjian Kerjasama</a></li>
                            <li><a href="<?= site_url('fpsti_itbusol'); ?>"><i class="fa fa-map"></i> FPSTI</a></li>
                        </ul>
                    </li>
                    <!-- /Buat User -->
                    <!-- Admin Nav -->
                    <?php if (session('hak_akses') == 'Admin') : ?>
                        <li class="header">Admin Navigation</li>
                        <!-- pengaturan -->
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-cogs"></i> <span>Pengaturan</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li><a href="<?= site_url('kodesurat'); ?>"><i class="fa fa-envelope-o"></i> Kode Surat</a></li>
                                <li><a href="<?= site_url('baganorg'); ?>"><i class="fa fa-users"></i> Kode Bagian Organisasi</a></li>
                                <li><a href="<?= site_url('jenissurat'); ?>"><i class="fa fa-envelope-square"></i> Kode Jenis Surat</a></li>
                                <li><a href="<?= site_url('user'); ?>"><i class="fa fa-user-plus"></i> Tambah User</a></li>
                            </ul>
                        </li>
                        <!-- Backup Data -->
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-database"></i> <span>Backup Data</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li><a href="<?= site_url('dokumen'); ?>"><i class="fa  fa-file-pdf-o"></i> Dokumen PDF</a></li>
                                <li><a href="<?= site_url('excel'); ?>"><i class="fa fa-file-excel-o"></i> Data Surat</a></li>
                            </ul>
                        </li>
                        <!-- Hapus Data -->
                        <li>
                            <a href="<?= site_url('clear'); ?>">
                                <i class="fa fa-trash"></i> <span> Hapus Data</span>
                            </a>
                        </li>

                    <?php endif; ?>
                    <!-- <li class="treeview">
                        <a href="#">
                            <i class="fa fa-files-o"></i>
                            <span>Layout Options</span>
                            <span class="pull-right-container">
                                <span class="label label-primary pull-right">4</span>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="../layout/top-nav.html"><i class="fa fa-circle-o"></i> Top Navigation</a></li>
                            <li><a href="../layout/boxed.html"><i class="fa fa-circle-o"></i> Boxed</a></li>
                            <li><a href="../layout/fixed.html"><i class="fa fa-circle-o"></i> Fixed</a></li>
                            <li><a href="../layout/collapsed-sidebar.html"><i class="fa fa-circle-o"></i> Collapsed Sidebar</a></li>
                        </ul>
                    </li> -->
                </ul>
            </section>
            <!-- /.sidebar -->
        </aside>

        <!-- =============================================== -->

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    <?= $headtitle . " | " . $title; ?>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="/home/index"><i class="fa fa-home"></i> R3-Number</a></li>
                    <li><a href="<?= site_url($url); ?>"> <?= $title_view; ?></a></li>
                </ol>
            </section>

            <!-- Main content -->
            <section class="content">