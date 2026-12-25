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
                    <h4 class="pull-left"> Tabel Kode Jenis Surat</h4>
                    <div class="pull-right">
                        <button title="Riwayat Pergantian Kode" type="button" class="btn bg-maroon history"><i class="fa fa-flag"></i> History</button>
                    </div>
                    <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                </div>
                <hr style="margin-top: 0px; margin-bottom: 0px;width: 98%;">
                <!-- /.box-header -->
                <div class="box-body table-responsive">
                    <table id="jenis" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Jenis Surat</th>
                                <th>Kode Jenis</th>
                                <th>Updated At</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jenis as $j) : ?>
                                <tr>
                                    <?php
                                    $tgl_updated = new DateTime($j["updated_at"]);
                                    ?>
                                    <td><?= $j["id_jns_srt"]; ?></td>
                                    <td><?= $j["nama_jenis"]; ?></td>
                                    <td><?= $j["kode_jenis"]; ?></td>
                                    <td><?= $tgl_updated->format('d F Y | h:i:s'); ?></td>
                                    <td>
                                        <button title="Edit" type="button" onclick="editjenis('<?= $j['id_jns_srt']; ?>')" class="btn btn-warning" style="width: 38px; margin-right: 1px;"><i class="fa fa-edit"></i></button>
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
<div class="viewmodaljenis" style="display: none;"></div>

<script>
    $(document).ready(function() {
        // datatables
        $('#jenis').DataTable({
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

        // click history
        $('.history').click(function(e) {
            e.preventDefault();
            $.ajax({
                url: "<?= site_url("jenissurat/history"); ?>",
                dataType: "json",
                success: function(response) {
                    $('.viewmodaljenis').html(response.data).show();
                    $('#modalHistoryJenis').modal('show');
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                }
            });
        });
    });

    
</script>