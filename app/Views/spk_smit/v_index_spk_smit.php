<section class="content">
    <div class="row">
        <div class="col xs-14">
            <div class="box">
                <div class="box-header">
                    <div class="pull-left">
                        <a title="Tambah SPK" href="<?= site_url("spk_smit/create"); ?>" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Surat Perintah Kerja</a>
                        <a title="Tambah Banyak SPK" class="btn bg-aqua-active" href="<?= site_url("spk_smit/multiple"); ?>"><i class="fa fa-plus"></i> Tambah Banyak Data</a>
                        <?php if (!empty($min_date['Tanggal'])) : ?>
                            <a title="Tambah Data Back Date" class="btn bg-light-blue-gradient" href="<?= site_url("spk_smit/createbd"); ?>"><i class="fa fa-plus"></i> Tambah Data BackDate</a>
                        <?php endif; ?>
                    </div>
                    <?php if (session('hak_akses') == "Admin") : ?>
                        <div class="pull-right">
                            <a title="Download Excel" class="btn btn-success" href="<?= site_url('spk_smit/viewExcel'); ?>"><i class="fa fa-file-excel-o"></i> Excel</a>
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
                <div class="box-body table-responsive">
                    <p class="pull-right">
                        tanggal (yyyy-mm-dd)
                    </p>
                    <p>
                        Tahun:
                        <select name="years-select" id="years-select">
                            <option value="">Semua</option>
                            <?php foreach ($tahun as $t) : ?>
                                <option><?= $t['year']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <table class="table table-striped table-bordered" id="berita" style="width: 100%;">
                        <thead>
                            <tr class="table-primary">
                                <th scope="col" style="width: 140px;">No Surat</th>
                                <th scope="col" style="width: 100px;">Tanggal</th>
                                <th scope="col">Menyetujui</th>
                                <th scope="col">Ditujukan</th>
                                    <th scope="col">Perihal</th>
                                    <th scope="col">PIC</th>
                                    <th style="width: 130px;background-color: #FFAC1C;">Aksi</th>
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
<div class="viewModalExcel" style="display: none;"></div>

<script>
    $(document).ready(function() {
        table = $('#berita').DataTable({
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
            order: [],
            processing: true,
            serverSide: true,
            ajax: {
                url: '<?= site_url('spk_smit/ajaxDataTables'); ?>',
                data: function(d) {
                    d.tanggal = $('#years-select').val();
                }
            },
            columns: [{
                    data: 'No_Surat'
                },
                {
                    data: 'Tanggal'
                },
                {
                    data: 'Menyetujui'
                },
                {
                    data: 'Ditujukan',
                },
                {
                    data: 'Perihal',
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
        $('#years-select').change(function(event) {
            table.ajax.reload();
        });
    });
</script>