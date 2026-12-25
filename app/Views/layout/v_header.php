<body class="hold-transition skin-blue sidebar-mini">
    <script src="<?= base_url(); ?>/template/datatables/jquery-3.5.1.js"></script>
    <!-- Site wrapper -->
    <div class="wrapper">

        <header class="main-header">
            <!-- Logo -->
            <a href="<?= site_url('/'); ?>" class="logo">
                <!-- mini logo for sidebar mini 50x50 pixels -->
                <span class="logo-mini"><b>R3N</b></span>
                <!-- logo for regular state and mobile devices -->
                <span class="logo-lg"><b>R3-</b>Number</span>~
            </a>
            <!-- Header Navbar: style can be found in header.less -->
            <nav class="navbar navbar-static-top">
                <!-- Sidebar toggle button-->
                <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </a>

                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        <!-- User Account: style can be found in dropdown.less -->
                        <li class="dropdown user user-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <img src="<?= base_url() . "/template/dist/img/" . userLogin()->foto; ?>" class="user-image" alt="User Image">
                                <span class="hidden-xs"><?= userLogin()->nama_user; ?></span>
                            </a>
                            <ul class="dropdown-menu">
                                <!-- User image -->
                                <li class="user-header">
                                    <img src="<?= base_url() . "/template/dist/img/" . userLogin()->foto; ?>" class="img-circle" alt="User Image">
                                    <p>
                                        <?= userLogin()->nama_user; ?>
                                        <small><?= userLogin()->hak_akses; ?></small>
                                    </p>
                                </li>
                                <!-- Menu Footer-->
                                <li class="user-footer" style="background-color: #4c4c4c;">
                                    <div class="pull-left">
                                        <a style="background-color: white;" href="<?= site_url("profil/edit/" . userLogin()->username); ?>" class="btn btn-default btn-flat">Edit</a>
                                    </div>
                                    <div class="pull-right">
                                        <a style="background-color: white;" href="<?= site_url('auth/logout'); ?>" class="btn btn-default btn-flat">Log out</a>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <!-- Control Sidebar Toggle Button -->
                        <!-- <li>
                            <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                        </li> -->
                    </ul>
                </div>
            </nav>
        </header>