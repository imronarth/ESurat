<style>
    table>tbody>tr>td {
        text-align: center;
    }
</style>
<section class="content">
    <div class="row">
        <div class="col-xs-14">
            <div class="box">
                <div class="box-header">
                    <h2 class="pull-left"> Tabel Kode Bagian Organisasi</h2>
                    <div class="pull-right">
                        <h6 class="margin-r-5">Riwayat Perubahan</h6>
                        <button title="Riwayat Pergantian Nama" type="button" class="btn bg-maroon hnama"><i class="fa fa-flag"></i> Nama</button>
                        <button title="Riwayat Pergantian Kode" type="button" class="btn bg-maroon history"><i class="fa fa-flag"></i> Kode</button>
                    </div>
                    <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                </div>
                <hr style="margin-top: 0px; margin-bottom: 0px;width: 98%;">
                <!-- /.box-header -->
                <div class="box-body table-responsive">
                    <table id="kbo" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id Bagian</th>
                                <th>Nama Bagian</th>
                                <th>Kode Bagian</th>
                                <th>Updated At</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kbo as $k) : ?>
                                <tr>
                                    <?php
                                    $tgl_updated = new DateTime($k["updated_at"]);
                                    ?>
                                    <td><?= $k["id_bo"]; ?></td>
                                    <td><?= $k["nama_bagan"]; ?></td>
                                    <td><?= $k["kode_bagan"]; ?></td>
                                    <td><?= $tgl_updated->format('d F Y | h:i:s'); ?></td>
                                    <td>
                                        <button title="Edit" type="button" onclick="editKBO('<?= $k['id_bo']; ?>')" class="btn btn-warning" style="width: 38px; margin-right: 1px;"><i class="fa fa-edit"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- /.box-body -->
            </div>
            <!-- box -->
        </div>
        <!-- col -->
    </div>
    <!-- row -->
</section>
<!-- section -->
<!-- modal -->
<div class="viewmodalkbo" style="display: none;"></div>

<script>
    $(document).ready(function() {
        // datatables
        $('#kbo').DataTable({
            "columnDefs": [{
                "targets": [4],
                "orderable": false,
            }],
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
            "order": []
        });

        // click history kode
        $('.history').click(function(e) {
            e.preventDefault();
            $.ajax({
                url: "<?= site_url("baganorg/history"); ?>",
                dataType: "json",
                success: function(response) {
                    $('.viewmodalkbo').html(response.data).show();
                    $('#modalHistoryKBO').modal('show');
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                }
            });
        });
        // click history nama
        $('.hnama').click(function(e) {
            e.preventDefault();
            $.ajax({
                url: "<?= site_url("baganorg/names"); ?>",
                dataType: "json",
                success: function(response) {
                    $('.viewmodalkbo').html(response.data).show();
                    $('#modalNamesKBO').modal('show');
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                }
            });
        });
    });
</script>