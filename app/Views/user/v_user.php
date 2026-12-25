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
                        <a title="Tambah User" href="/user/create" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah User</a>
                    </div>
                    <div class="pull-right">
                        <button title="Riwayat User Dihapus" type="button" class="btn bg-maroon tombolriwayat"><i class="fa fa-trash"></i> Riwayat</button>
                    </div>
                    <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
                </div>
                <hr style="margin-top: 0px; margin-bottom: 0px;width: 98%;">
                <!-- /.box-header -->
                <div class="box-body table-responsive">
                    <table id="user" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Username</th>
                                <th scope="col">Hak Akses</th>
                                <th scope="col">Foto</th>
                                <th scope="col">Created At</th>
                                <th scope="col">Updated At</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user as $s) : ?>
                                <tr>
                                    <?php
                                    $tgl_create = new DateTime($s["created_at"]);
                                    if (!empty($s["update_at"])) {
                                        $tgl_update = new DateTime($s["update_at"]);
                                        $updated_at = $tgl_update->format('d F Y | h:i:s');
                                    } else {
                                        $updated_at = $s["update_at"];
                                    }
                                    ?>
                                    <td><?= $s["id_user"]; ?></td>
                                    <td><?= $s["nama_user"]; ?></td>
                                    <td><?= $s["username"]; ?></td>
                                    <td><?= $s["hak_akses"]; ?></td>
                                    <td><img src="<?= base_url() . "/template/dist/img/" . $s["foto"]; ?>" style='width:80px; height:80px;'></td>
                                    <td><?= $tgl_create->format('d F Y | h:i:s'); ?></td>
                                    <td><?= $updated_at; ?></td>
                                    <td style="width: 130px">
                                        <button type="button" title="Edit Password" onclick="edit('<?= $s['id_user']; ?>')" class="btn btn-warning fa fa-key" style="width: 38px; margin-right: 1px;"></button>
                                        <a title="Edit" href="<?= site_url("user/edit/{$s['username']}"); ?>" class="btn btn-info fa fa-edit" style="width: 38px; margin-right: 1px;"></a>
                                        <a title="Hapus" href="<?= site_url('user/destroy/' . $s['username']); ?>" class="btn btn-danger fa fa-trash tombol-hapus"></a>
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
<!-- modals -->
<div class="viewModal" style="display: none;"></div>

<script>
    $(document).ready(function() {
        // datatables
        $('#user').DataTable({
            "columnDefs": [{
                "targets": [7, 4],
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

    });
</script>