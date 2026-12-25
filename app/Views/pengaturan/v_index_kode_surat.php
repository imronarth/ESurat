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
                    <div class="pull-left">
                        <h4> Tabel Kode Surat</h4>
                    </div>
                    <div class="pull-right">
                        <button title="Riwayat Pergantian Kode" type="button" class="btn bg-maroon historysurat"><i class="fa fa-flag"></i> History</button>
                    </div>
                    <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                </div>
                <hr style="margin-top: 0px; margin-bottom: 0px;width: 98%;">
                <!-- /.box-header -->
                <div class="box-body table-responsive">
                    <table id="surat" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id Surat</th>
                                <th>Nama Surat</th>
                                <th>Kode Surat</th>
                                <th>Updated At</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kodesurat as $k) : ?>
                                <tr>
                                    <?php
                                    $tgl_updated = new DateTime($k["updated_at"]);
                                    ?>
                                    <td><?= $k["id_surat"]; ?></td>
                                    <td><?= $k["nama_surat"]; ?></td>
                                    <td><?= $k["kode_surat"]; ?></td>
                                    <td><?= $tgl_updated->format('d F Y | h:i:s'); ?></td>
                                    <td>
                                        <button title="Edit" type="button" onclick="editSurat('<?= $k['id_surat']; ?>')" class="btn btn-warning" style="width: 38px; margin-right: 1px;"><i class="fa fa-edit"></i></button>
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
<div class="viewmodalsurat" style="display: none;"></div>


<script>
    $(document).ready(function() {
        // datatables
        $('#surat').DataTable({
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
        $('.historysurat').click(function(e) {
            e.preventDefault();
            $.ajax({
                url: "<?= site_url("kodesurat/history"); ?>",
                dataType: "json",
                success: function(response) {
                    $('.viewmodalsurat').html(response.data).show();
                    $('#modalHistorySurat').modal('show');
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                }
            });
        });
    });
</script>