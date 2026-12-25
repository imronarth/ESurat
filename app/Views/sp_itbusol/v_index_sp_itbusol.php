<style>
    td {
        white-space: nowrap;
    }
    td.wrapok {
        white-space: normal;
    }
</style>
<section class="content">
    <div class="row">
        <div class="col xs-14">
            <div class="box">
                <div class="box-header">
                    <div class="pull-left">
                        <a title="Tambah SP3" href="<?= site_url("sp_itbusol/create"); ?>" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah SP3</a>
                        <a title="Tambah Banyak Notulen Rapat" class="btn bg-aqua-active" href="<?= site_url("sp_itbusol/multiple"); ?>"><i class="fa fa-plus"></i> Tambah Banyak Data</a>
                        <?php if (!empty($min_date['Tanggal'])) : ?>
                            <a title="Tambah Data Back Date" class="btn bg-light-blue-gradient" href="<?= site_url("sp_itbusol/createbd"); ?>"><i class="fa fa-plus"></i> Tambah Data BackDate</a>
                        <?php endif ?>
                    </div>
                    <?php if (session('hak_akses') == "Admin") : ?>
                        <div class="pull-right">
                            <a title="Download Excel" class="btn btn-success" href="<?= site_url('sp_itbusol/viewExcel'); ?>"><i class="fa fa-file-excel-o"></i> Excel</a>
                        </div>
                    <?php endif ?>
                    <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                    <div class="flash-error" data-flashdata="<?= session()->getFlashdata('error'); ?>"></div>
                </div>
                <?php if (session()->getFlashdata('message')) : ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert"><b>x</b></button>
                            <?= session()->getFlashdata('message'); ?>
                        </div>
                    </div>
                <?php endif; ?>
                <hr style="margin-top: 0px; margin-bottom: 0px;width: 98%;">
                <div class="box-body">
                    <p class="pull-right">
                        tanggal (yyyy-mm-dd)
                    </p>
                    <p>
                        Tahun:
                        <select name="tanggal" id="tanggal">
                            <option value="">Semua</option>
                            <?php foreach ($tahun as $t) : ?>
                                <option><?= $t['year']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <table class="table table-striped table-bordered" id="table" style="width: 100px;">
                        <thead>
                            <tr class="table-primary">
                                <th style="width: 120px;">No SP3</th>
                                <th style="width: 70px;">Tanggal</th>
                                <th style="width: 400px;">Untuk Pembayaran</th>
                                <th>Vendor</th>
                                <th>Jumlah Pembayaran</th>
                                <th>SA</th>
                                <th>Dari</th>
                                <th>Ditujukan</th>
                                <th style="width: 200px;">Lampiran</th>
                                <th>Tanggal Hardcopy</th>
                                <th style="width: 200px;">Keterangan</th>
                                <th>PIC</th>
                                <th style="background-color: #FFAC1C;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        table = $('#table').DataTable({
            fixedColumns: {
                left: 0,
                right: 1,
            },
            columnDefs: [{
                targets: [2,8,10],
                class: "wrapok"
            }],
            scrollCollapse: true,
            "order": [],
            "pagingType": "simple_numbers",
            "scrollX": true,
            "language": {
                "search": "Cari",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Maaf, data tidak ditemukan",
                "info": "Menampilkan _PAGE_ halaman dari _PAGES_",
                "infoEmpty": "Tidak ada data untuk ditampilkan",
                "infoFiltered": "(Memproses _MAX_ data)",
                "paginate": {
                    "previous": "<",
                    "next": ">"
                }
            },
            processing: true,
            serverSide: true,
            ajax: {
                url: '<?= site_url('sp_itbusol/ajaxDatatables'); ?>',
                data: function(d) {
                    d.tanggal = $('#tanggal').val();
                }
            },
            columns: [{
                    data: 'no_sp3'
                },
                {
                    data: 'tanggal'
                },
                {
                    data: 'inf_byr'
                },
                {
                    data: 'user_sp3'
                },
                {
                    data: 'tot_sp3'
                },
                {
                    data: 'sa'
                },
                {
                    data: 'dari',
                },
                {
                    data: 'ditujukan',
                },
                {
                    data: 'lampiran'
                },
                {
                    data: 'hc_give'
                },
                {
                    data: 'keterangan'
                },
                {
                    data: 'pic',
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false,
                },
            ]
        });
        $('#tanggal').change(function(event) {
            table.ajax.reload();
        });
    });
</script>